<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AttendanceBackfillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();
        $oneYearAgo = $now->copy()->subYear();
        
        $members = DB::table('users')->where('role', 'Member')->get();
        $this->command->info("Optimized backfilling attendance for " . $members->count() . " members...");

        foreach ($members as $member) {
            $attendances = [];
            
            // Fetch existing dates once per member to avoid 365k queries
            $existingDates = DB::table('attendances')
                ->where('user_id', $member->id)
                ->pluck('date')
                ->map(fn($d) => (string)$d)
                ->toArray();

            $startDate = Carbon::parse($member->created_at)->isBefore($oneYearAgo) ? $oneYearAgo->copy() : Carbon::parse($member->created_at);
            $daysCount = $startDate->diffInDays($now);
            
            for ($i = 0; $i <= $daysCount; $i++) {
                $currentDate = $startDate->copy()->addDays($i);
                $dateString = $currentDate->toDateString();
                
                // Skip Sundays or if already exists
                if ($currentDate->dayOfWeek === Carbon::SUNDAY || in_array($dateString, $existingDates)) {
                    continue;
                }

                $attendances[] = [
                    'user_id' => $member->id,
                    'date' => $dateString,
                    'punch_in' => $currentDate->copy()->setTime(rand(6, 10), rand(0, 59), 0),
                    'punch_out' => null,
                    'created_at' => $currentDate,
                    'updated_at' => $currentDate,
                ];

                if (count($attendances) >= 500) {
                    DB::table('attendances')->insert($attendances);
                    $attendances = [];
                }
            }

            if (!empty($attendances)) {
                DB::table('attendances')->insert($attendances);
            }
        }

        $this->command->info("Attendance backfill completed successfully!");
    }
}

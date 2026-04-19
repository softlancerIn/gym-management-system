<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Faker\Factory as Faker;

class ScalabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        $userCount = 1000;
        $now = Carbon::now();

        $this->command->info("Cleaning up old fake data...");
        DB::table('users')->where('email', 'like', 'fake_%@example.com')->delete();

        $this->command->info("Generating {$userCount} members...");
        $password = Hash::make('password');
        $users = [];
        for ($i = 0; $i < $userCount; $i++) {
            $users[] = [
                'name' => $faker->name,
                'phone' => '8' . str_pad($i, 9, '0', STR_PAD_LEFT),
                'email' => "fake_{$i}@example.com",
                'password' => $password,
                'role' => 'Member',
                'status' => 'Active',
                'address' => $faker->address,
                'experience' => '1-2 Years',
                'dob' => '1995-01-01',
                'created_at' => $now->copy()->subYear(),
                'updated_at' => $now->copy()->subYear(),
            ];
            
            if (count($users) >= 500) {
                DB::table('users')->insert($users);
                $users = [];
            }
        }
        if (!empty($users)) DB::table('users')->insert($users);

        $memberIds = DB::table('users')->where('email', 'like', 'fake_%@example.com')->pluck('id')->toArray();
        $plan = DB::table('plans')->first();
        if (!$plan) {
            $planId = DB::table('plans')->insertGetId([
                'name' => 'Monthly Pro', 'price' => 1500, 'duration' => 30, 'duration_type' => 'days', 'description' => 'Test', 'created_at' => $now, 'updated_at' => $now
            ]);
        } else {
            $planId = $plan->id;
        }

        $this->command->info("Generating 12,000 subscriptions and 12,000 payments...");
        foreach ($memberIds as $userId) {
            $subs = [];
            $payments = [];
            for ($m = 0; $m < 12; $m++) {
                $startDate = $now->copy()->subMonths($m)->startOfMonth();
                $expiryDate = $startDate->copy()->addDays(30);
                $status = ($m === 0) ? 'Active' : 'Expired';

                $subId = DB::table('subscriptions')->insertGetId([
                    'user_id' => $userId,
                    'plan_id' => $planId,
                    'start_date' => $startDate,
                    'expiry_date' => $expiryDate,
                    'status' => $status,
                    'created_at' => $startDate,
                    'updated_at' => $startDate,
                ]);

                $payments[] = [
                    'user_id' => $userId,
                    'subscription_id' => $subId,
                    'amount' => 1500,
                    'payment_mode' => 'UPI',
                    'payment_date' => $startDate,
                    'created_at' => $startDate,
                    'updated_at' => $startDate,
                ];
            }
            DB::table('payments')->insert($payments);
        }

        $this->command->info("Generating ~280,000 attendance records...");
        $dates = [];
        for ($d = 0; $d < 365; $d++) {
            $date = $now->copy()->subDays($d);
            if ($date->dayOfWeek !== Carbon::SUNDAY && rand(1, 10) <= 8) {
                $dates[] = $date;
            }
        }

        foreach ($memberIds as $userId) {
            $attendances = [];
            foreach ($dates as $date) {
                $attendances[] = [
                    'user_id' => $userId,
                    'date' => $date->toDateString(),
                    'punch_in' => $date->copy()->setTime(rand(6, 10), rand(0, 59), 0),
                    'punch_out' => null,
                    'created_at' => $date,
                    'updated_at' => $date,
                ];

                if (count($attendances) >= 500) { // Batch per user
                    DB::table('attendances')->insert($attendances);
                    $attendances = [];
                }
            }
            if (!empty($attendances)) DB::table('attendances')->insert($attendances);
        }

        $this->command->info("Scalability seeding completed!");
    }
}

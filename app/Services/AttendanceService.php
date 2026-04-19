<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    /**
     * Punch in a user.
     */
    public function punchIn(User $user)
    {
        // Check if already punched in today without punching out
        $today = Carbon::now()->toDateString();
        $existing = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->whereNull('punch_out')
            ->first();

        if ($existing) {
            throw ValidationException::withMessages([
                'attendance' => 'You are already punched in.',
            ]);
        }

        return Attendance::create([
            'user_id' => $user->id,
            'punch_in' => Carbon::now(),
            'date' => $today,
        ]);
    }

    /**
     * Punch out a user.
     */
    public function punchOut(User $user)
    {
        $today = Carbon::now()->toDateString();
        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->whereNull('punch_out')
            ->latest()
            ->first();

        if (!$attendance) {
            throw ValidationException::withMessages([
                'attendance' => 'No active punch-in found for today.',
            ]);
        }

        $attendance->update([
            'punch_out' => Carbon::now(),
        ]);

        return $attendance;
    }

    /**
     * Get today's attendance for a user.
     */
    public function getTodayAttendance(User $user)
    {
        return Attendance::where('user_id', $user->id)
            ->where('date', Carbon::now()->toDateString())
            ->first();
    }
}

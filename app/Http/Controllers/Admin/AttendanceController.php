<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Displays the daily attendance dashboard.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'Member');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        $members = $query->paginate(20);
        return view('admin.attendance.index', compact('members'));
    }

    /**
     * Records a new entry (Punch In) for a member.
     */
    public function punch(User $user)
    {
        Attendance::create([
            'user_id' => $user->id,
            'date' => Carbon::today()->toDateString(),
            'punch_in' => Carbon::now(),
            'punch_out' => null
        ]);

        return back()->with('success', "Member entry (Punch In) recorded.");
    }
}

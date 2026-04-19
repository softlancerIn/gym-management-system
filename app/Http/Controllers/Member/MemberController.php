<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Services\AttendanceService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    protected $attendanceService;
    protected $notificationService;

    public function __construct(AttendanceService $attendanceService, NotificationService $notificationService)
    {
        $this->attendanceService = $attendanceService;
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $user = Auth::guard('member')->user();
        $user->load(['notifications' => function($q) {
            $q->latest()->limit(5);
        }]);

        $attendance = $this->attendanceService->getTodayAttendance($user);
        $subscription = $user->activeSubscription();

        return view('member.dashboard', compact('user', 'attendance', 'subscription'));
    }

    public function punch(Request $request)
    {
        $user = Auth::guard('member')->user();
        $attendance = $this->attendanceService->getTodayAttendance($user);

        if (!$attendance || ($attendance && $attendance->punch_in && $attendance->punch_out)) {
            $this->attendanceService->punchIn($user);
            return back()->with('success', 'Successfully punched in for today!');
        } else {
            $this->attendanceService->punchOut($user);
            return back()->with('success', 'Successfully punched out!');
        }
    }

    public function history(Request $request)
    {
        $query = Auth::guard('member')->user()->attendances()->latest();
        
        if ($request->has('date') && $request->date) {
            $query->whereDate('date', $request->date);
        }

        $attendances = $query->paginate(20);
        return view('member.history', compact('attendances'));
    }

    public function payments()
    {
        $user = Auth::guard('member')->user();
        $payments = $user->payments()->latest()->get();
        $subscription = $user->activeSubscription();
        return view('member.payments', compact('payments', 'subscription'));
    }

    public function profile()
    {
        $user = Auth::guard('member')->user();
        return view('member.profile', compact('user'));
    }

    public function notifications()
    {
        $user = Auth::guard('member')->user();
        $notifications = $user->notifications()->latest()->get();
        $this->notificationService->markAsRead($user);
        return view('member.notifications', compact('notifications'));
    }

    public function saveFcmToken(Request $request)
    {
        $request->validate(['token' => 'required|string']);
        
        Auth::guard('member')->user()->update([
            'fcm_token' => $request->token
        ]);

        return response()->json(['success' => true]);
    }
}

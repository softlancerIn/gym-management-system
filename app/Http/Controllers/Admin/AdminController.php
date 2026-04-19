<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Payment;
use App\Models\Subscription;
use App\Repositories\PaymentRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    protected $paymentRepository;

    public function __construct(PaymentRepository $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'Member')->count(),
            'active_users' => User::where('role', 'Member')->where('status', 'Active')->count(),
            'expired_users' => User::where('role', 'Member')->where('status', 'Expired')->count(),
            'payments_today' => Payment::whereDate('payment_date', \Carbon\Carbon::today())->count(),
            'revenue_today' => $this->paymentRepository->getDailyRevenue(),
        ];

        $recent_payments = $this->paymentRepository->getRecentPayments(5);
        $chart_data = $this->paymentRepository->getRevenueDataForChart();

        return view('admin.dashboard', compact('stats', 'recent_payments', 'chart_data'));
    }

    /**
     * Display or Download the Admission QR Code.
     */
    public function admissionQR()
    {
        $url = route('public.join');
        return view('admin.qr.admission', compact('url'));
    }

    /**
     * Show Admin Profile Edit Page.
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update Admin Profile.
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->hasFile('profile_photo')) {
            $fileName = time() . '.' . $request->profile_photo->extension();
            $request->profile_photo->move(public_path('uploads/profiles'), $fileName);
            $data['profile_photo'] = 'uploads/profiles/' . $fileName;
        }

        $admin->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Update Admin Password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|confirmed|min:8',
        ]);

        Auth::guard('admin')->user()->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}

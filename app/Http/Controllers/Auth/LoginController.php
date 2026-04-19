<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('member')->check()) {
            return redirect()->route('member.dashboard');
        }
        return view('auth.login'); // Member Login
    }

    public function showAdminLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.admin-login'); // Admin Login
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            $user = Auth::guard('admin')->user();

            if ($user->role !== 'Admin') {
                Auth::guard('admin')->logout();
                throw ValidationException::withMessages([
                    'email' => 'This login is for administrators only.',
                ]);
            }

            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    public function memberLogin(Request $request)
    {
        // For members, we primarily use the OTP flow (sendOtp -> verifyOtp)
        // This route can act as a fallback or a way to handle regular logins if enabled.
        return redirect()->route('login')->with('info', 'Please use the OTP login provided.');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['phone' => 'required|string']);

        $user = \App\Models\User::where('phone', $request->phone)->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Mobile number not registered.'], 404);
        }

        if ($user->status === 'Inactive') {
            return response()->json(['success' => false, 'message' => 'Account is inactive. Contact admin.'], 403);
        }

        $otp = rand(100000, 999999);
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(10)
        ]);

        // Simulating SMS - In a real app, use an SMS gateway here
        // We will pass it back in the response for demo purposes, but in production, this is a security risk.
        return response()->json([
            'success' => true, 
            'message' => 'OTP sent successfully.',
            'demo_otp' => $otp // REMOVE IN PRODUCTION
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string'
        ]);

        $user = \App\Models\User::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('otp_expires_at', '>', now())
            ->first();

        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.'], 422);
        }

        // Clear OTP after success
        $user->update(['otp' => null, 'otp_expires_at' => null]);

        Auth::guard('member')->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'redirect' => route('member.dashboard')
        ]);
    }

    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('member')->check()) {
            Auth::guard('member')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    protected function redirectPath()
    {
        $user = Auth::user();
        if ($user->role === 'Admin') {
            return route('admin.dashboard');
        }
        return route('member.dashboard');
    }
}

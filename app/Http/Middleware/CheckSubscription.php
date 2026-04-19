<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CheckSubscription
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->role === 'Member') {
            $subscription = $user->activeSubscription();
            $graceDays = (int) Setting::get('grace_period_days', 3);

            if (!$subscription) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'You do not have an active subscription. Please contact administration.');
            }

            $expiryWithGrace = Carbon::parse($subscription->expiry_date)->addDays($graceDays);

            if (Carbon::now()->gt($expiryWithGrace)) {
                // If it's a member panel request, redirect to a specific message or logout
                if ($request->is('member/*') && !$request->is('member/payments')) {
                    return redirect()->route('member.payments')->with('error', 'Your subscription and grace period have expired. Please renew to continue.');
                }
            }
        }

        return $next($request);
    }
}

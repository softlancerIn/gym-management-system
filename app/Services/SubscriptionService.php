<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    protected $fingerprintService;

    public function __construct(FingerprintService $fingerprintService)
    {
        $this->fingerprintService = $fingerprintService;
    }

    /**
     * Create or renew a subscription for a user.
     */
    public function subscribe(User $user, Plan $plan, $paymentMode = 'Cash')
    {
        return DB::transaction(function () use ($user, $plan, $paymentMode) {
            $startDate = Carbon::now();
            $expiryDate = $startDate->copy()->addMonths($plan->duration_months);

            // Deactivate old subscriptions
            $user->subscriptions()->update(['status' => 'Expired']);

            // Create new subscription
            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'start_date' => $startDate->toDateString(),
                'expiry_date' => $expiryDate->toDateString(),
                'status' => 'Active',
            ]);

            // Record Payment
            $user->payments()->create([
                'subscription_id' => $subscription->id,
                'amount' => $plan->price,
                'payment_date' => Carbon::now()->toDateString(),
                'payment_mode' => $paymentMode,
            ]);

            // Update user status and enable fingerprint
            $user->update(['status' => 'Active']);
            $this->fingerprintService->enableUser($user);

            return $subscription;
        });
    }

    /**
     * Check for expired users beyond grace period and disable them.
     */
    public function checkAndDisableExpiredUsers()
    {
        $graceDays = (int) Setting::get('grace_period_days', 3);
        $today = Carbon::now()->toDateString();
        $cutoffDate = Carbon::now()->subDays($graceDays)->toDateString();

        // Find users whose subscription expired more than $graceDays ago
        $expiredSubscriptions = Subscription::where('status', 'Active')
            ->where('expiry_date', '<', $cutoffDate)
            ->get();

        foreach ($expiredSubscriptions as $sub) {
            $user = $sub->user;
            
            DB::transaction(function () use ($user, $sub) {
                $sub->update(['status' => 'Expired']);
                $user->update(['status' => 'Expired']);
                $this->fingerprintService->disableUser($user);
            });
        }

        return $expiredSubscriptions->count();
    }
}

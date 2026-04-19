<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Subscription;
use App\Models\Setting;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(NotificationService $notificationService)
    {
        Log::info("Running ProcessRemindersJob...");

        $beforeDays = (int) Setting::get('reminder_days_before', 2);
        $afterDays = (int) Setting::get('reminder_days_after', 2);
        $today = Carbon::now()->toDateString();

        // 1. Remind before expiry
        $targetDateBefore = Carbon::now()->addDays($beforeDays)->toDateString();
        $subsExpiringSoon = Subscription::where('status', 'Active')
            ->where('expiry_date', $targetDateBefore)
            ->get();

        foreach ($subsExpiringSoon as $sub) {
            $notificationService->notify(
                $sub->user,
                "Subscription Expiring Soon!",
                "Your {$sub->plan->name} plan will expire on " . Carbon::parse($sub->expiry_date)->format('d M') . ". Please renew to continue access."
            );
        }

        // 2. Remind on expiry day
        $subsExpiredToday = Subscription::where('status', 'Active')
            ->where('expiry_date', $today)
            ->get();

        foreach ($subsExpiredToday as $sub) {
            $notificationService->notify(
                $sub->user,
                "Subscription Expired Today!",
                "Your plan has expired today. Please renew your subscription to avoid access disruption."
            );
        }

        // 3. Remind after expiry
        $targetDateAfter = Carbon::now()->subDays($afterDays)->toDateString();
        $subsExpiredRecently = Subscription::where('status', 'Expired')
            ->where('expiry_date', $targetDateAfter)
            ->get();

        foreach ($subsExpiredRecently as $sub) {
            $notificationService->notify(
                $sub->user,
                "Subscription Renewal Pending",
                "It's been {$afterDays} days since your plan expired. We'd love to have you back! Visit the gym to renew."
            );
        }

        Log::info("ProcessRemindersJob completed.");
    }
}

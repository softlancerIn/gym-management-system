<?php

namespace App\Jobs;

use App\Services\SubscriptionService;
use App\Services\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CheckExpiryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(SubscriptionService $subscriptionService)
    {
        Log::info("Running CheckExpiryJob...");
        
        $disabledCount = $subscriptionService->checkAndDisableExpiredUsers();
        
        Log::info("CheckExpiryJob completed. Disabled {$disabledCount} users.");
    }
}

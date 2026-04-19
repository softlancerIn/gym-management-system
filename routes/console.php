<?php

use App\Jobs\CheckExpiryJob;
use App\Jobs\ProcessRemindersJob;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Illuminate\Foundation\Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Sync memberships daily
Schedule::job(new CheckExpiryJob)->dailyAt('00:01');
Schedule::job(new ProcessRemindersJob)->dailyAt('08:00');

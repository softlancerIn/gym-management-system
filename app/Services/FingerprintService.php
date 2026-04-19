<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class FingerprintService
{
    /**
     * Enable user fingerprint access on the machine.
     */
    public function enableUser(User $user)
    {
        Log::info("Enabling fingerprint for User ID: {$user->id}, Fingerprint ID: {$user->fingerprint_id}");
        
        // Simulation of API Call
        // $response = Http::post(config('services.fingerprint.api_url') . '/enable', [
        //     'fingerprint_id' => $user->fingerprint_id,
        //     'api_key' => config('services.fingerprint.api_key'),
        // ]);

        return true;
    }

    /**
     * Disable user fingerprint access on the machine.
     */
    public function disableUser(User $user)
    {
        Log::info("Disabling fingerprint for User ID: {$user->id}, Fingerprint ID: {$user->fingerprint_id}");
        
        // Simulation of API Call
        // $response = Http::post(config('services.fingerprint.api_url') . '/disable', [
        //     'fingerprint_id' => $user->fingerprint_id,
        //     'api_key' => config('services.fingerprint.api_key'),
        // ]);

        return true;
    }

    /**
     * Mock method to sync attendance from machine.
     */
    public function syncAttendance()
    {
        Log::info("Syncing attendance from fingerprint machine...");
        return true;
    }
}

<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gym.com',
            'phone' => '1234567890',
            'password' => Hash::make('password'),
            'role' => 'Admin',
            'status' => 'Active',
        ]);

        // Sample Plans
        Plan::create([
            'name' => 'Monthly',
            'duration_months' => 1,
            'price' => 500,
            'description' => 'Best for starters',
        ]);

        Plan::create([
            'name' => 'Quarterly',
            'duration_months' => 3,
            'price' => 1300,
            'description' => 'Most popular',
        ]);

        Plan::create([
            'name' => 'Yearly',
            'duration_months' => 12,
            'price' => 4500,
            'description' => 'Best value',
        ]);

        // Default Settings
        Setting::set('grace_period_days', '3');
        Setting::set('reminder_days_before', '2');
        Setting::set('reminder_days_after', '2');
        Setting::set('fingerprint_machine_api', 'https://mock-fingerprint-api.test');
        Setting::set('notification_enabled', 'true');
        Setting::set('upi_id', 'gym@upi');
    }
}

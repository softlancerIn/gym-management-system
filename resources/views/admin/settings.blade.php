@extends('layouts.admin')

@section('header', 'System Settings')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="glass-card">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            
            <h4 style="margin-bottom: 2rem; color: var(--primary);">Subscription Logic</h4>

            <div class="input-group">
                <label for="upi_id">UPI ID (for Payment QR)</label>
                <input type="text" id="upi_id" name="upi_id" value="{{ $settings['upi_id'] ?? '' }}" placeholder="e.g. gym@upi" required>
                <p style="font-size: 0.75rem; color: var(--text-dim); margin-top: 0.5rem;">This will be used to generate payment QR codes for memberships.</p>
            </div>

            <div class="input-group">
                <label for="grace_period_days">Grace Period (Days)</label>
                <input type="number" id="grace_period_days" name="grace_period_days" value="{{ $settings['grace_period_days'] ?? 3 }}" min="0" required>
                <p style="font-size: 0.75rem; color: var(--text-dim); margin-top: 0.5rem;">Number of days users can access after plan expiry before being blocked.</p>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="input-group">
                    <label for="reminder_days_before">Remind Before (Days)</label>
                    <input type="number" id="reminder_days_before" name="reminder_days_before" value="{{ $settings['reminder_days_before'] ?? 2 }}" min="1">
                </div>
                <div class="input-group">
                    <label for="reminder_days_after">Remind After (Days)</label>
                    <input type="number" id="reminder_days_after" name="reminder_days_after" value="{{ $settings['reminder_days_after'] ?? 2 }}" min="1">
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 2rem 0;">

            <h4 style="margin-bottom: 2rem; color: var(--primary);">Integration Config</h4>

            <div class="input-group">
                <label for="fingerprint_machine_api">Fingerprint Machine API URL</label>
                <input type="text" id="fingerprint_machine_api" name="fingerprint_machine_api" value="{{ $settings['fingerprint_machine_api'] ?? '' }}" placeholder="https://api.machine.local">
            </div>

            <div class="input-group">
                <label for="sms_api_key">SMS API Key (Optional)</label>
                <input type="password" id="sms_api_key" name="sms_api_key" value="{{ $settings['sms_api_key'] ?? '' }}" placeholder="••••••••••••••••">
            </div>

            <div style="margin-top: 3rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-primary" style="width: 100%;">
                    Save Configuration
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

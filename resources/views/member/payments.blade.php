@extends('layouts.member')

@section('content')
<div style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">My Subscriptions</h2>
    <p style="color: var(--text-dim); font-size: 0.9rem;">View your current plan and payment history.</p>
</div>

<!-- Current Plan Summary -->
<div class="glass-card" style="margin-bottom: 2rem; border-left: 4px solid var(--primary);">
    @if($subscription)
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
            <div>
                <h3 style="font-size: 1.25rem; font-weight: 700;">{{ $subscription->plan->name }}</h3>
                <p style="color: var(--text-dim); font-size: 0.85rem;">Price: ₹{{ number_format($subscription->plan->price, 2) }}</p>
            </div>
            <span class="badge badge-success">Active</span>
        </div>
        
        <div style="display: flex; gap: 1.5rem;">
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Started</p>
                <p style="font-weight: 600;">{{ \Carbon\Carbon::parse($subscription->start_date)->format('d M') }}</p>
            </div>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Expires</p>
                <p style="font-weight: 600; color: #facc15;">{{ \Carbon\Carbon::parse($subscription->expiry_date)->format('d M') }}</p>
            </div>
        </div>
    @else
        <p style="text-align: center; color: var(--text-dim);">No active subscription found.</p>
    @endif
</div>

<h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">Payment History</h3>

@forelse($payments as $pay)
    <div class="glass-card" style="padding: 1rem; margin-bottom: 0.75rem; display: flex; justify-content: space-between; align-items: center;">
        <div style="display: flex; align-items: center; gap: 1rem;">
            <div style="width: 40px; height: 40px; border-radius: 10px; background: rgba(34, 197, 94, 0.1); color: #4ade80; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <p style="font-weight: 600; font-size: 0.95rem;">₹{{ number_format($pay->amount, 2) }}</p>
                <p style="font-size: 0.75rem; color: var(--text-dim);">{{ $pay->payment_mode }} payment</p>
            </div>
        </div>
        <p style="font-size: 0.8rem; color: var(--text-dim);">{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M, Y') }}</p>
    </div>
@empty
    <p style="text-align: center; color: var(--text-dim); padding: 2rem;">No payment records found.</p>
@endforelse

<div style="margin-top: 2rem; text-align: center;">
    <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 1rem;">Need a different plan or renewal?</p>
    <a href="#" class="btn-primary" style="width: 100%;" onclick="alert('Please visit the gym reception to renew or change your plan.')">
        Renew at Reception
    </a>
</div>
@endsection

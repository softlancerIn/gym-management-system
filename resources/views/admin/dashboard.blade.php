@extends('layouts.admin')

@section('header', 'Admin Dashboard')

@section('content')
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="glass-card" style="padding: 1.5rem;">
        <p style="color: var(--text-dim); font-size: 0.9rem;">Total Members</p>
        <h3 style="font-size: 2rem; font-weight: 700;">{{ $stats['total_users'] }}</h3>
        <p style="font-size: 0.8rem; color: #4ade80; margin-top: 0.5rem;"><i class="fa-solid fa-arrow-up"></i> Lifetime</p>
    </div>
    
    <div class="glass-card" style="padding: 1.5rem;">
        <p style="color: var(--text-dim); font-size: 0.9rem;">Active Members</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #4ade80;">{{ $stats['active_users'] }}</h3>
        <p style="font-size: 0.8rem; color: var(--text-dim); margin-top: 0.5rem;">Currently subbed</p>
    </div>

    <div class="glass-card" style="padding: 1.5rem;">
        <p style="color: var(--text-dim); font-size: 0.9rem;">Expired Members</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: #f87171;">{{ $stats['expired_users'] }}</h3>
        <p style="font-size: 0.8rem; color: var(--text-dim); margin-top: 0.5rem;">Action required</p>
    </div>

    <div class="glass-card" style="padding: 1.5rem;">
        <p style="color: var(--text-dim); font-size: 0.9rem;">Revenue (Today)</p>
        <h3 style="font-size: 2rem; font-weight: 700; color: var(--primary);">₹{{ number_format($stats['revenue_today'] ?? 0, 2) }}</h3>
        <p style="font-size: 0.8rem; color: var(--text-dim); margin-top: 0.5rem;">{{ now()->format('d M, Y') }}</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- Recent Activity -->
    <div class="glass-card" style="padding: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h4 style="font-weight: 600;">Recent Payments</h4>
            <a href="{{ route('admin.payments.index') }}" style="color: var(--primary); text-decoration: none; font-size: 0.8rem;">View All</a>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_payments as $payment)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <div style="width: 30px; height: 30px; border-radius: 8px; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; font-size: 0.7rem;">
                                        {{ substr($payment->user->name ?? '?', 0, 1) }}
                                    </div>
                                    {{ $payment->user->name ?? 'Deleted User' }}
                                </div>
                            </td>
                            <td>{{ $payment->subscription->plan->name }}</td>
                            <td>₹{{ number_format($payment->amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-dim);">No recent payments</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Actions / Metrics -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="glass-card" style="padding: 1.5rem; background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(236, 72, 153, 0.2));">
            <h4 style="font-weight: 600; margin-bottom: 1rem;">Admission Quick Links</h4>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="{{ route('admin.users.create') }}" class="btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-plus"></i> Manual Admission
                </a>
                <a href="{{ route('admin.qr.admission') }}" class="btn-primary" style="width: 100%; background: var(--glass); color: white;">
                    <i class="fa-solid fa-qrcode"></i> Show Admission QR
                </a>
            </div>
        </div>

        <div class="glass-card" style="padding: 1.5rem;">
            <h4 style="font-weight: 600; margin-bottom: 1rem;">Quick Management</h4>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                <a href="{{ route('admin.plans.index') }}" class="btn-primary" style="width: 100%; background: var(--glass); color: white; justify-content: flex-start;">
                    <i class="fa-solid fa-list-check"></i> Membership Plans
                </a>
                <a href="{{ route('admin.settings.index') }}" class="btn-primary" style="width: 100%; background: var(--glass); color: white; justify-content: flex-start;">
                    <i class="fa-solid fa-gear"></i> System Settings
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

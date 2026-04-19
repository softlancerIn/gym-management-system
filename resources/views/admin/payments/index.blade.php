@extends('layouts.admin')

@section('header', 'Payment History')

@section('content')
<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <div style="display: flex; gap: 1rem; align-items: center;">
        <span class="badge" style="background: rgba(34, 197, 94, 0.1); color: #4ade80;">
            <i class="fa-solid fa-receipt"></i> Total Records: {{ \App\Models\Payment::count() }}
        </span>
    </div>
    
    <form action="{{ route('admin.payments.index') }}" method="GET" style="display: flex; gap: 0.5rem;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or phone..." 
               style="background: var(--glass); border: 1px solid var(--glass-border); padding: 0.6rem 1rem; border-radius: 12px; color: white; width: 300px;">
        <button type="submit" class="btn-primary">Search</button>
    </form>
</div>

<div class="glass-card" style="padding: 0;">
    <div class="table-container" style="border: none; border-radius: 20px;">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Plan</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Method</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--glass); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                    {{ substr($payment->user->name ?? '?', 0, 1) }}
                                </div>
                                <div>
                                    <p style="font-weight: 600; margin: 0;">{{ $payment->user->name ?? 'Deleted User' }}</p>
                                    <p style="font-size: 0.75rem; color: var(--text-dim); margin: 0;">{{ $payment->user->phone ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $payment->subscription->plan->name ?? 'Custom Plan' }}</td>
                        <td style="font-weight: 700; color: #4ade80;">₹{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y') }}</td>
                        <td>
                            <span class="badge" style="background: rgba(139, 92, 246, 0.1); color: var(--primary); font-size: 0.7rem;">
                                {{ strtoupper($payment->payment_method ?? 'CASH') }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-dim);">
                            No payment records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-container">
    {{ $payments->links() }}
</div>
@endsection

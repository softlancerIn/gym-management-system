@extends('layouts.admin')

@section('header', 'Member Profile')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Profile Card -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="glass-card" style="text-align: center; padding: 2rem;">
            <div style="width: 120px; height: 120px; border-radius: 24px; overflow: hidden; margin: 0 auto 1.5rem; background: var(--glass); border: 2px solid var(--primary);">
                @if($user->profile_photo)
                    <img src="{{ asset($user->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; color: var(--primary);">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <h3 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.25rem;">{{ $user->name }}</h3>
            <p style="color: var(--text-dim); margin-bottom: 1.5rem;">{{ $user->phone }}</p>
            
            <span class="badge {{ $user->status === 'Active' ? 'badge-success' : 'badge-danger' }}" style="font-size: 0.9rem; padding: 0.5rem 1.5rem;">
                {{ $user->status }}
            </span>

            <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 0.75rem;">
                <form action="{{ route('admin.users.attendance.punch', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary" style="width: 100%; background: rgba(34, 197, 94, 0.1); color: #4ade80;">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Punch Member In
                    </button>
                </form>
                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary" style="width: 100%; background: var(--glass);">
                        <i class="fa-solid {{ $user->status === 'Active' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                        {{ $user->status === 'Active' ? 'Deactivate Account' : 'Activate Account' }}
                    </button>
                </form>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-primary" style="width: 100%; background: var(--glass);">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Profile
                </a>
            </div>
        </div>

        <div class="glass-card" style="padding: 1.5rem;">
            <h4 style="margin-bottom: 1rem; color: var(--text-dim); font-size: 0.9rem; text-transform: uppercase;">Subscription Info</h4>
            @php $sub = $user->activeSubscription(); @endphp
            @if($sub)
                <p style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem;">{{ $sub->plan->name }} Plan</p>
                <p style="color: var(--text-dim); font-size: 0.9rem;">Expires on: <span style="color: white; font-weight: 600;">{{ \Carbon\Carbon::parse($sub->expiry_date)->format('d M, Y') }}</span></p>
                <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--glass-border);">
                    <p style="font-size: 0.8rem; color: var(--text-dim);">Days remaining: <span style="color: #4ade80; font-weight: 700;">{{ max(0, \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($sub->expiry_date), false)) }}</span></p>
                </div>
            @else
                <p style="color: var(--text-dim);">No active subscription.</p>
            @endif
        </div>
    </div>

    <!-- History Tabs -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <div class="glass-card" style="padding: 0;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border);">
                <h4 style="font-weight: 600;">Attendance History</h4>
            </div>
            <div class="table-container" style="border: none; border-radius: 0;">
                <table style="font-size: 0.9rem;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Entry Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->attendances()->latest()->limit(10)->get() as $att)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($att->date)->format('d M, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($att->punch_in)->format('h:i A') }}</td>
                                <td><span class="badge badge-success">Present</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-dim); padding: 2rem;">No logs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="glass-card" style="padding: 0;">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--glass-border); display: flex; justify-content: space-between; align-items: center;">
                <h4 style="font-weight: 600;">Payment History</h4>
                <button onclick="document.getElementById('renew-modal').style.display='flex'" class="btn-primary" style="font-size: 0.8rem; padding: 0.5rem 1rem;">
                    <i class="fa-solid fa-plus"></i> Renew/Add
                </button>
            </div>
            <div class="table-container" style="border: none; border-radius: 0;">
                <table style="font-size: 0.9rem;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Plan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->payments()->latest()->get() as $pay)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($pay->payment_date)->format('d M, Y') }}</td>
                                <td>₹{{ number_format($pay->amount, 2) }}</td>
                                <td>{{ $pay->payment_mode }}</td>
                                <td>{{ $pay->subscription->plan->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-dim); padding: 2rem;">No payments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Simple Renew Modal Mock -->
<div id="renew-modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.8); z-index:1000; align-items:center; justify-content:center;">
    <div class="glass-card" style="width: 400px; padding: 2rem;">
        <h4 style="margin-bottom: 1.5rem;">Renew Subscription</h4>
        <form action="{{ route('admin.users.renew', $user->id) }}" method="POST">
            @csrf
            <div class="input-group">
                <label>Select Plan</label>
                <select name="plan_id" style="width: 100%; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem; color: white;">
                    @foreach(\App\Models\Plan::all() as $plan)
                        <option value="{{ $plan->id }}">{{ $plan->name }} (₹{{ $plan->price }})</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label>Payment Mode</label>
                <select name="payment_mode" style="width: 100%; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem; color: white;">
                    <option value="Cash">Cash</option>
                    <option value="UPI">UPI</option>
                    <option value="Online">Online</option>
                </select>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="document.getElementById('renew-modal').style.display='none'" class="btn-primary" style="flex: 1; background: var(--glass);">Cancel</button>
                <button type="submit" class="btn-primary" style="flex: 1;">Confirm Renew</button>
            </div>
        </form>
    </div>
</div>
@endsection

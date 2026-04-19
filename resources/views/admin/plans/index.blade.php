@extends('layouts.admin')

@section('header', 'Membership Plans')

@section('content')
<div class="glass-card" style="margin-bottom: 2rem; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
    <div>
        <p style="color: var(--text-dim); font-size: 0.9rem;">Manage gym membership durations and pricing.</p>
    </div>
    <a href="{{ route('admin.plans.create') }}" class="btn-primary">
        <i class="fa-solid fa-plus"></i> Create New Plan
    </a>
</div>

<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Plan Name</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                    <tr>
                        <td><strong style="font-weight: 600;">{{ $plan->name }}</strong></td>
                        <td>{{ $plan->duration_months }} Months</td>
                        <td>₹{{ number_format($plan->price, 2) }}</td>
                        <td style="color: var(--text-dim); font-size: 0.9rem;">{{ Str::limit($plan->description, 50) }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.plans.edit', $plan->id) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: var(--glass);">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.plans.destroy', $plan->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this plan?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(255,255,255,0.1);">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-dim);">No plans configured yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

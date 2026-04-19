@extends('layouts.member')

@section('content')
<div style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">Punch History</h2>
    <p style="color: var(--text-dim); font-size: 0.9rem;">Track your daily gym attendance logs.</p>
</div>

<div class="glass-card" style="margin-bottom: 1.5rem; padding: 1rem;">
    <form action="{{ route('member.history') }}" method="GET" style="display: flex; gap: 0.75rem;">
        <input type="date" name="date" value="{{ request('date') }}" style="flex: 1; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 10px; padding: 0.5rem; color: white; font-size: 0.85rem;">
        <button type="submit" class="btn-primary" style="padding: 0.5rem 1rem; border-radius: 10px;">
            <i class="fa-solid fa-filter"></i>
        </button>
        @if(request('date'))
            <a href="{{ route('member.history') }}" class="btn-primary" style="background: var(--glass); color: white; padding: 0.5rem 1rem; border-radius: 10px;">
                <i class="fa-solid fa-xmark"></i>
            </a>
        @endif
    </form>
</div>

@forelse($attendances as $att)
    <div class="glass-card" style="padding: 1.25rem; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p style="font-weight: 600; font-size: 1.1rem; margin-bottom: 0.25rem;">{{ \Carbon\Carbon::parse($att->date)->format('d M, Y') }}</p>
            <p style="color: var(--text-dim); font-size: 0.8rem;">{{ \Carbon\Carbon::parse($att->date)->format('l') }}</p>
        </div>
        <div style="text-align: right;">
            <p style="font-size: 0.9rem; font-weight: 600; color: #4ade80;">{{ \Carbon\Carbon::parse($att->punch_in)->format('h:i A') }}</p>
            <p style="font-size: 0.9rem; color: var(--text-dim);">{{ $att->punch_out ? \Carbon\Carbon::parse($att->punch_out)->format('h:i A') : '--:--' }}</p>
        </div>
    </div>
@empty
    <div style="text-align: center; padding: 4rem 2rem;">
        <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; color: var(--glass-border); margin-bottom: 1.5rem;"></i>
        <p style="color: var(--text-dim);">No attendance records found yet.</p>
    </div>
@endforelse

<div style="margin-top: 2rem;">
    {{ $attendances->links() }}
</div>
@endsection

@extends('layouts.member')

@section('content')
<div style="margin-bottom: 2rem;">
    <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">Notifications</h2>
    <p style="color: var(--text-dim); font-size: 0.9rem;">Important updates and payment reminders.</p>
</div>

@forelse($notifications as $notif)
    <div class="glass-card" style="padding: 1.25rem; margin-bottom: 1rem; border-left: 4px solid {{ $notif->is_read ? 'var(--glass-border)' : 'var(--primary)' }}; position: relative;">
        @if(!$notif->is_read)
            <span style="position: absolute; top: 1.25rem; right: 1.25rem; width: 10px; height: 10px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 10px var(--primary-glow);"></span>
        @endif
        
        <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; color: {{ $notif->is_read ? 'var(--text-dim)' : 'white' }}">
            {{ $notif->title }}
        </h3>
        <p style="color: var(--text-dim); font-size: 0.9rem; line-height: 1.5; margin-bottom: 1rem;">
            {{ $notif->message }}
        </p>
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <p style="font-size: 0.75rem; color: var(--text-dim);">
                <i class="fa-regular fa-clock"></i> {{ $notif->created_at->diffForHumans() }}
            </p>
            @if(!$notif->is_read)
                <span style="font-size: 0.75rem; color: var(--primary); font-weight: 600;">NEW</span>
            @endif
        </div>
    </div>
@empty
    <div style="text-align: center; padding: 4rem 2rem;">
        <i class="fa-regular fa-bell-slash" style="font-size: 3rem; color: var(--glass-border); margin-bottom: 1.5rem;"></i>
        <p style="color: var(--text-dim);">No notifications yet.</p>
    </div>
@endforelse

<div style="margin-top: 2rem; text-align: center;">
    <p style="font-size: 0.8rem; color: var(--text-dim);">You're all caught up!</p>
</div>
@endsection

@extends('layouts.member')

@section('content')
    <div style="text-align: center; margin-bottom: 2rem;">
        <div
            style="width: 100px; height: 100px; border-radius: 24px; overflow: hidden; margin: 0 auto 1rem; border: 2px solid var(--primary); background: var(--glass);">
            @if ($user->profile_photo)
                <img src="{{ asset($user->profile_photo) }}" alt=""
                    style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div
                    style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; color: var(--primary);">
                    {{ substr($user->name, 0, 1) }}
                </div>
            @endif
        </div>
        <h2 style="font-size: 1.5rem; font-weight: 700;">{{ $user->name }}</h2>
        <p style="color: var(--text-dim);">Member ID: #{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <div class="glass-card" style="padding: 0; overflow: hidden;">
        <div
            style="padding: 1.25rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-phone" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Phone Number</p>
                <p style="font-weight: 600;">{{ $user->phone }}</p>
            </div>
        </div>
        <div
            style="padding: 1.25rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-envelope" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Email Address</p>
                <p style="font-weight: 600;">{{ $user->email ?? 'Not provided' }}</p>
            </div>
        </div>
        <div
            style="padding: 1.25rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-cake-candles" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Date of Birth</p>
                <p style="font-weight: 600;">
                    {{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M, Y') : 'Not provided' }}</p>
            </div>
        </div>
        <div
            style="padding: 1.25rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-dumbbell" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Gym Experience</p>
                <p style="font-weight: 600;">{{ $user->experience ?? 'Fresher' }}</p>
            </div>
        </div>
        <div
            style="padding: 1.25rem; border-bottom: 1px solid var(--glass-border); display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-location-dot" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Current Address</p>
                <p style="font-weight: 600;">{{ $user->address ?? 'Not provided' }}</p>
            </div>
        </div>
        <div style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem;">
            <i class="fa-solid fa-fingerprint" style="color: var(--primary);"></i>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Fingerprint Status</p>
                <p style="font-weight: 600; color: {{ $user->fingerprint_id ? '#4ade80' : '#f87171' }}">
                    {{ $user->fingerprint_id ? 'Authenticated (ID: ' . $user->fingerprint_id . ')' : 'Not Set' }}
                </p>
            </div>
        </div>
    </div>

    <div class="glass-card" style="margin-top: 1.5rem; padding: 1.25rem; text-align: center;">
        <p style="font-size: 0.85rem; color: var(--text-dim); margin-bottom: 1rem;">Account actions</p>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            {{-- <button class="btn-primary" style="background: var(--glass);" onclick="alert('Password reset link has been requested from Admin.')">
            Change Password
        </button> --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary"
                    style="width: 100%; border: 1px solid rgba(239, 68, 68, 0.2); background: rgba(239, 68, 68, 0.1); color: #f87171;">
                    Sign Out
                </button>
            </form>
        </div>
    </div>
@endsection

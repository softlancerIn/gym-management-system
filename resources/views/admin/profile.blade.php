@extends('layouts.admin')

@section('header', 'Admin Profile Settings')

@section('content')
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
    <!-- Profile Card -->
    <div class="glass-card">
        <h4 style="margin-bottom: 2rem; color: var(--primary);">General Information</h4>
        <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 120px; height: 120px; border-radius: 24px; overflow: hidden; margin: 0 auto 1.5rem; border: 2px solid var(--primary); background: var(--glass);">
                    @if($admin->profile_photo)
                        <img src="{{ asset($admin->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; color: var(--primary);">
                            {{ substr($admin->name, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="input-group" style="text-align: left;">
                    <label for="profile_photo">Change Photo</label>
                    <input type="file" id="profile_photo" name="profile_photo" style="font-size: 0.8rem;">
                </div>
            </div>

            <div class="input-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem;">
                Save Changes
            </button>
        </form>
    </div>

    <!-- Password Card -->
    <div class="glass-card">
        <h4 style="margin-bottom: 2rem; color: var(--primary);">Security & Password</h4>
        <form action="{{ route('admin.profile.password') }}" method="POST">
            @csrf
            
            <div class="input-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>

            <div class="input-group">
                <label for="password">New Password</label>
                <input type="password" id="password" name="password" required>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Minimum 8 characters.</p>
            </div>

            <div class="input-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; margin-top: 1rem; background: var(--glass);">
                Update Password
            </button>
        </form>
    </div>
</div>
@endsection

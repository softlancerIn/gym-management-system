@extends('layouts.admin')

@section('header', 'Edit Member Profile')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="glass-card">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <div class="input-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>
                        <div class="input-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="{{ old('dob', $user->dob) }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">
                        </div>
                        <div class="input-group">
                            <label for="experience">Experience</label>
                            <select id="experience" name="experience" style="width: 100%; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">
                                <option value="Fresher" {{ old('experience', $user->experience) == 'Fresher' ? 'selected' : '' }}>Fresher</option>
                                <option value="Experienced" {{ old('experience', $user->experience) == 'Experienced' ? 'selected' : '' }}>Experienced</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="status">Membership Status</label>
                        <select id="status" name="status" style="width: 100%; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">
                            <option value="Active" {{ $user->status === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ $user->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="Expired" {{ $user->status === 'Expired' ? 'selected' : '' }}>Expired</option>
                        </select>
                    </div>
                </div>

                <div>
                    <div class="input-group">
                        <label for="address">Current Address</label>
                        <textarea id="address" name="address" rows="3" style="width: 100%; background: var(--dark); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">{{ old('address', $user->address) }}</textarea>
                    </div>

                    <div class="input-group">
                        <label for="fingerprint_id">Fingerprint ID (Machine Sync)</label>
                        <input type="text" id="fingerprint_id" name="fingerprint_id" value="{{ old('fingerprint_id', $user->fingerprint_id) }}" placeholder="e.g. 101">
                    </div>

                    <div class="input-group">
                        <label for="profile_photo">Profile Photo</label>
                        <div style="display: flex; gap: 1rem; align-items: center; margin-bottom: 0.5rem;">
                            @if($user->profile_photo)
                                <img src="{{ asset($user->profile_photo) }}" alt="" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover;">
                            @endif
                            <input type="file" id="profile_photo" name="profile_photo" style="font-size: 0.8rem;">
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn-primary" style="flex: 1;">
                    Update Member
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-primary" style="background: var(--glass); color: white; text-align: center;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

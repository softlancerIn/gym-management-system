@extends('layouts.admin')

@section('header', 'Add New Member')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="glass-card">
        <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <!-- Left Column -->
                <div>
                    <h4 style="margin-bottom: 1.5rem; color: var(--primary);">Personal Details</h4>
                    
                    <div class="input-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. John Doe" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="e.g. 9876543210" maxlength="10" pattern="[0-9]{10}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                        </div>
                        <div class="input-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob" value="{{ old('dob') }}">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="input-group">
                            <label for="email">Email (Optional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com">
                        </div>
                        <div class="input-group">
                            <label for="experience">Experience</label>
                            <select id="experience" name="experience" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">
                                <option value="Fresher" {{ old('experience') == 'Fresher' ? 'selected' : '' }}>Fresher</option>
                                <option value="Experienced" {{ old('experience') == 'Experienced' ? 'selected' : '' }}>Experienced</option>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label for="address">Current Address</label>
                        <textarea id="address" name="address" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none; height: 100px;">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <h4 style="margin-bottom: 1.5rem; color: var(--primary);">Gym Membership</h4>

                    <div class="input-group">
                        <label for="plan_id">Select Plan</label>
                        <select id="plan_id" name="plan_id" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;" required>
                            <option value="">Select a plan</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->name }} - ₹{{ $plan->price }} ({{ $plan->duration_months }} Months)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group">
                        <label for="fingerprint_id">Fingerprint ID (From Machine)</label>
                        <input type="text" id="fingerprint_id" name="fingerprint_id" value="{{ old('fingerprint_id') }}" placeholder="Enter machine ID">
                    </div>

                    <div class="input-group">
                        <label for="profile_photo">Profile Photo</label>
                        <input type="file" id="profile_photo" name="profile_photo" accept="image/*" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;">
                    </div>

                    <div style="background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.2); padding: 1rem; border-radius: 12px; margin-top: 2rem;">
                        <p style="font-size: 0.8rem; color: var(--text-dim); line-height: 1.5;">
                            <strong>Note:</strong> Subscription will start from today. The default password for the member panel will be their mobile number.
                        </p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.users.index') }}" class="btn-primary" style="background: var(--glass); color: white;">Cancel</a>
                <button type="submit" class="btn-primary">Complete Admission</button>
            </div>
        </form>
    </div>
</div>
@endsection

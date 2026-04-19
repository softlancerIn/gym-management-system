@extends('layouts.auth')

@section('title', 'Join Zym Gym')

@section('content')
<div class="glass-card animate-fade-in" style="width: 100%; max-width: 500px;">
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 class="text-gradient" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Join the Tribe.</h1>
        <p style="color: var(--text-dim);">Fill in your details to get started with your gym journey.</p>
    </div>

    @if ($errors->any())
        <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; color: #f87171; font-size: 0.9rem;">
            <ul style="list-style: none; margin: 0; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('public.store') }}" method="POST">
        @csrf
        <input type="hidden" name="ref" value="{{ $ref ?? '' }}">
        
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
                <input type="date" id="dob" name="dob" value="{{ old('dob') }}" required>
            </div>
        </div>

        <div class="input-group">
            <label for="email">Email Address (Optional)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com">
        </div>

        <div class="input-group">
            <label for="address">Current Address</label>
            <textarea id="address" name="address" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none; height: 80px;" required>{{ old('address') }}</textarea>
        </div>

        <div class="input-group">
            <label for="experience">Gym Experience</label>
            <select id="experience" name="experience" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;" required>
                <option value="Fresher" {{ old('experience') == 'Fresher' ? 'selected' : '' }}>Fresher</option>
                <option value="Experienced" {{ old('experience') == 'Experienced' ? 'selected' : '' }}>Experienced</option>
            </select>
        </div>

        <div class="input-group">
            <label for="plan_id">Select Plan</label>
            <select id="plan_id" name="plan_id" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;" required>
                <option value="">Choose a membership</option>
                @foreach($plans as $plan)
                    <option value="{{ $plan->id }}">{{ $plan->name }} - ₹{{ number_format($plan->price, 0) }} ({{ $plan->duration_months }} mo)</option>
                @endforeach
            </select>
        </div>

        <div style="background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.2); padding: 1rem; border-radius: 12px; margin: 1.5rem 0; font-size: 0.8rem; color: var(--text-dim);">
            <p>By joining, you agree to our terms. After submission, you'll reach the payment page.</p>
        </div>

        <button type="submit" class="btn-primary" style="width: 100%; padding: 1rem;">
            Continue to Payment
        </button>
    </form>
</div>
@endsection

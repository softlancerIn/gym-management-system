@extends('layouts.auth')

@section('title', 'Member Login')

@section('content')
<div class="glass-card animate-fade-in" style="width: 100%; max-width: 450px;">
    <!-- Brand / Header -->
    <div style="text-align: center; margin-bottom: 2rem;">
        <h1 class="text-gradient" style="font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem;">Zym. Gym</h1>
        <p style="color: var(--text-dim);">Member Access</p>
    </div>

    <!-- Error Messages -->
    <div id="error-container" style="display: none; background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; color: #f87171; font-size: 0.9rem;">
    </div>

    @if(session('info'))
        <div style="background: rgba(139, 92, 246, 0.1); border: 1px solid rgba(139, 92, 246, 0.2); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; color: var(--primary); font-size: 0.9rem;">
            {{ session('info') }}
        </div>
    @endif

    <!-- Member Login Flow -->
    <div id="member-flow">
        <!-- Step 1: Phone -->
        <div id="step-phone">
            <div class="input-group">
                <label for="phone">Registered Mobile Number</label>
                <input type="text" id="phone" placeholder="e.g. 9876543210" required autofocus>
            </div>
            <button onclick="sendOtp()" class="btn-primary" style="width: 100%; padding: 1rem;">
                Send OTP
            </button>
        </div>

        <!-- Step 2: OTP (Hidden by default) -->
        <div id="step-otp" style="display: none;">
            <div style="margin-bottom: 1.5rem; text-align: center;">
                <p style="color: var(--text-dim); font-size: 0.9rem;">OTP sent to <span id="display-phone" style="color: white; font-weight: 600;"></span></p>
                <button onclick="resendPhone()" style="background: none; border: none; color: var(--primary); font-size: 0.8rem; cursor: pointer; margin-top: 0.5rem;">Edit Number</button>
            </div>
            <div class="input-group">
                <label for="otp">Enter 6-Digit OTP</label>
                <input type="text" id="otp" placeholder="••••••" maxlength="6" style="text-align: center; letter-spacing: 0.5rem; font-size: 1.5rem;">
            </div>
            <button onclick="verifyOtp()" class="btn-primary" style="width: 100%; padding: 1rem;">
                Verify & Login
            </button>
        </div>
    </div>

    <div style="text-align: center; margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid var(--glass-border);">
        <p style="color: var(--text-dim); font-size: 0.9rem;">
            New to Zym? 
            <a href="{{ route('public.join') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">Join the Gym</a>
        </p>
    </div>
</div>

<script>
    function showError(message) {
        const container = document.getElementById('error-container');
        container.innerHTML = message;
        container.style.display = 'block';
    }

    async function sendOtp() {
        const phone = document.getElementById('phone').value;
        if (!phone) return showError('Please enter your phone number.');

        try {
            const response = await fetch('{{ route('otp.send') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone })
            });

            const data = await response.json();

            if (data.success) {
                document.getElementById('step-phone').style.display = 'none';
                document.getElementById('step-otp').style.display = 'block';
                document.getElementById('display-phone').innerText = phone;
                document.getElementById('error-container').style.display = 'none';
                
                // DEMO ONLY: Show OTP in alert
                alert('DEMO MODE: Your OTP is ' + data.demo_otp);
            } else {
                showError(data.message);
            }
        } catch (e) {
            showError('Something went wrong. Please try again.');
        }
    }

    function resendPhone() {
        document.getElementById('step-phone').style.display = 'block';
        document.getElementById('step-otp').style.display = 'none';
    }

    async function verifyOtp() {
        const phone = document.getElementById('phone').value;
        const otp = document.getElementById('otp').value;

        if (!otp) return showError('Please enter the OTP.');

        try {
            const response = await fetch('{{ route('otp.verify') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone, otp })
            });

            const data = await response.json();

            if (data.success) {
                window.location.href = data.redirect;
            } else {
                showError(data.message);
            }
        } catch (e) {
            showError('Invalid OTP. Please try again.');
        }
    }
</script>
@endsection

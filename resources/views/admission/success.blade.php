@extends('layouts.auth')

@section('title', 'Admission Successful')

@section('content')
<div class="glass-card animate-fade-in" style="width: 100%; max-width: 500px; text-align: center;">
    <div style="margin-bottom: 2rem;">
        <div style="width: 80px; height: 80px; background: rgba(34, 197, 94, 0.1); color: #4ade80; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2.5rem;">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <h1 class="text-gradient" style="font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem;">Almost There!</h1>
        <p style="color: var(--text-dim);">Please complete your payment to activate your membership.</p>
    </div>

    <div style="background: white; padding: 1.5rem; border-radius: 20px; display: inline-block; margin-bottom: 1.5rem;">
        {{-- Display as <img> instead of SVG for better mobile "long-press" support and gallery recognition --}}
        <img src="data:image/png;base64,{{ base64_encode(QrCode::format('png')->size(300)->margin(2)->generate($upiUrl)) }}" alt="Payment QR" style="max-width: 100%; height: auto;">
    </div>

    <div style="margin-bottom: 2rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem;">Total Amount: ₹{{ number_format($plan->price, 2) }}</h3>
        <p style="font-size: 0.9rem; color: var(--text-dim);">Scan this QR using GPay, PhonePe, or any UPI app.</p>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <a href="data:image/png;base64,{{ base64_encode(QrCode::format('png')->size(800)->margin(4)->generate($upiUrl)) }}" download="gym-payment-qr.png" class="btn-primary" style="width: 100%;">
            <i class="fa-solid fa-download"></i> Download QR for Gallery Upload
        </a>
    </div>

    <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--glass-border);">
        <p style="font-size: 0.85rem; color: var(--text-dim);">
            After payment, please show the screenshot to the gym administrator to activate your fingerprint and account.
        </p>
        <a href="{{ route('login') }}" style="display: inline-block; margin-top: 1rem; color: var(--primary); text-decoration: none; font-weight: 600;">
            Back to Login
        </a>
    </div>
</div>
@endsection

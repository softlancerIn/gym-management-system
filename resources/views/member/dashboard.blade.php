@extends('layouts.member')

@section('content')
<!-- Top Section: Status Pill & Profile Summary -->
<div class="glass-card" style="padding: 1.5rem; text-align: center; background: linear-gradient(135deg, rgba(139, 92, 246, 0.15), rgba(236, 72, 153, 0.15)); border: 1px solid var(--glass-border);">
    <div style="width: 80px; height: 80px; border-radius: 20px; overflow: hidden; margin: 0 auto 1.25rem; border: 2px solid var(--primary); background: var(--glass);">
        @if($user->profile_photo)
            <img src="{{ asset($user->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
        @else
            <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; color: var(--primary);">
                {{ substr($user->name, 0, 1) }}
            </div>
        @endif
    </div>
    
    <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.25rem;">{{ $user->name }}</h2>
    
    <div style="display: flex; justify-content: center; gap: 0.75rem; align-items: center; margin-bottom: 1.5rem;">
        <span class="badge {{ $user->status === 'Active' ? 'badge-success' : 'badge-danger' }}" style="font-size: 0.7rem; padding: 0.4rem 1rem;">
            {{ $user->status }}
        </span>
        @if($subscription)
            <span class="badge" style="background: rgba(255,255,255,0.1); color: white; font-size: 0.7rem; padding: 0.4rem 1rem;">
                {{ $subscription->plan->name }}
            </span>
        @endif
    </div>

    @if($subscription)
        <div style="background: rgba(15, 23, 42, 0.3); padding: 1rem; border-radius: 15px; display: flex; justify-content: space-around; align-items: center;">
            <div style="text-align: left;">
                <p style="font-size: 0.7rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px;">Expires On</p>
                <p style="font-weight: 600; font-size: 0.9rem;">{{ \Carbon\Carbon::parse($subscription->expiry_date)->format('d M, Y') }}</p>
            </div>
            <div style="width: 1px; height: 30px; background: var(--glass-border);"></div>
            <div style="text-align: right;">
                <p style="font-size: 0.7rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 0.5px;">Days Left</p>
                <p style="font-weight: 700; font-size: 0.9rem; color: #4ade80;">
                    {{ max(0, \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($subscription->expiry_date), false)) }} Days
                </p>
            </div>
        </div>
    @else
        <div style="padding: 1rem; color: #f87171; font-size: 0.9rem; font-weight: 600;">
            <i class="fa-solid fa-triangle-exclamation"></i> No Active Subscription
        </div>
    @endif
</div>

<!-- Attendance Status (Read-Only) -->
<div style="text-align: center; margin: 3rem 0;">
    <div class="punch-btn" style="cursor: default; opacity: 0.8; background: var(--glass); box-shadow: none; border-color: var(--glass-border);">
        <i class="fa-solid fa-fingerprint" style="font-size: 2.5rem; margin-bottom: 0.5rem; color: var(--text-dim);"></i>
        <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-dim);">Entry Machine Only</span>
    </div>

    <div style="display: flex; justify-content: center; gap: 3rem; margin-top: 1.5rem;">
        <div>
            <p style="font-size: 0.75rem; color: var(--text-dim);">Latest Entry Time</p>
            <p style="font-weight: 600; font-size: 1rem;">{{ ($attendance && $attendance->punch_in) ? \Carbon\Carbon::parse($attendance->punch_in)->format('h:i A') : '--:--' }}</p>
        </div>
    </div>

    <div style="margin-top: 2rem;">
        <button onclick="document.getElementById('personal-qr').style.display='block'" style="background: none; border: 1px solid var(--glass-border); color: var(--text-dim); padding: 0.5rem 1rem; border-radius: 12px; font-size: 0.8rem; cursor: pointer;">
            <i class="fa-solid fa-qrcode"></i> Show Backup QR
        </button>
    </div>
</div>

<!-- Personal QR Modal -->
<div id="personal-qr" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.9); z-index:2000; align-items:center; justify-content:center; flex-direction:column; padding: 2rem;">
    <div class="glass-card" style="padding: 2rem; text-align: center; width: 100%; max-width: 350px;">
        <h3 style="margin-bottom: 1.5rem;">My Gym Pass</h3>
        <div style="background: white; padding: 1rem; border-radius: 15px; display: inline-block; margin-bottom: 1.5rem;">
            {!! QrCode::size(250)->generate($user->phone) !!}
        </div>
        <p style="color: var(--text-dim); font-size: 0.85rem; margin-bottom: 1.5rem;">Show this to the manager if your fingerprint is not working.</p>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            @php
                $pngData = QrCode::format('png')->size(512)->margin(1)->generate($user->phone);
                $img = imagecreatefromstring($pngData);
                ob_start();
                imagejpeg($img, null, 90);
                $jpgData = ob_get_clean();
                imagedestroy($img);
            @endphp
            <a href="data:image/jpeg;base64,{{ base64_encode($jpgData) }}" download="gym-pass-qr.jpg" class="btn-primary" style="font-size: 0.9rem;">
                <i class="fa-solid fa-download"></i> Download JPG
            </a>
            <button onclick="document.getElementById('personal-qr').style.display='none'" class="btn-primary" style="width: 100%; background: var(--glass); color: white;">Close</button>
        </div>
    </div>
</div>

<!-- Referral System -->
<div class="glass-card" style="margin-top: 2rem; padding: 1.5rem; background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(139, 92, 246, 0.1)); border: 1px solid rgba(255,255,255,0.05); text-align: center;">
    <h3 style="font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem;"><i class="fa-solid fa-gift" style="color: #4ade80;"></i> Refer & Earn</h3>
    <p style="font-size: 0.8rem; color: var(--text-dim); margin-bottom: 1.25rem;">Share your code and get exclusive gym rewards!</p>
    
    <div style="background: rgba(15, 23, 42, 0.5); padding: 0.75rem; border-radius: 12px; border: 1px dashed var(--glass-border); margin-bottom: 1.25rem; display: flex; align-items: center; justify-content: center; gap: 1rem;">
        <span style="font-weight: 700; letter-spacing: 1px; color: var(--primary);">{{ $user->referral_code }}</span>
        <button onclick="copyReferralLink()" style="background: var(--primary); border: none; padding: 0.4rem 0.8rem; border-radius: 8px; color: white; font-size: 0.75rem; cursor: pointer;">
            <i class="fa-solid fa-copy"></i> Copy Link
        </button>
    </div>

    <div style="display: flex; gap: 0.75rem;">
        <a href="https://wa.me/?text={{ urlencode('Join Zym Gym using my link and get special rewards! ' . route('public.join', ['ref' => $user->referral_code])) }}" target="_blank" class="btn-primary" style="flex: 1; background: #25d366; border: none; font-size: 0.85rem;">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
        </a>
    </div>
</div>

<script>
    function copyReferralLink() {
        const link = "{{ route('public.join', ['ref' => $user->referral_code]) }}";
        navigator.clipboard.writeText(link).then(() => {
            alert('Referral link copied to clipboard!');
        });
    }
</script>

<!-- Recent Notifications Preview -->
<div style="margin-top: 2.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
        <h3 style="font-size: 1.1rem; font-weight: 600;">Recent Alerts</h3>
        <a href="{{ route('member.notifications') }}" style="color: var(--primary); text-decoration: none; font-size: 0.8rem; font-weight: 600;">View All</a>
    </div>

    @forelse($user->notifications as $notif)
        <div class="glass-card" style="padding: 1rem; margin-bottom: 0.75rem; border-left: 4px solid {{ $notif->is_read ? 'var(--glass-border)' : 'var(--primary)' }}; position: relative;">
            <h4 style="font-size: 0.95rem; margin-bottom: 0.25rem; font-weight: 600;">{{ $notif->title }}</h4>
            <p style="font-size: 0.8rem; color: var(--text-dim); line-height: 1.5; margin-bottom: 0.5rem;">{{ $notif->message }}</p>
            <p style="font-size: 0.65rem; color: var(--text-dim);">{{ $notif->created_at->diffForHumans() }}</p>
        </div>
    @empty
        <div style="text-align: center; padding: 2rem; background: var(--glass); border-radius: 20px; border: 1px dashed var(--glass-border);">
            <p style="color: var(--text-dim); font-size: 0.85rem;">No recent alerts.</p>
        </div>
    @endforelse
</div>
@endsection

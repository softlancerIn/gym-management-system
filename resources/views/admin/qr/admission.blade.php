@extends('layouts.admin')

@section('header', 'Admission QR Code')

@section('content')
<div style="max-width: 600px; margin: 0 auto; text-align: center;">
    <div class="glass-card" style="padding: 3rem;">
        <h4 style="margin-bottom: 2rem;">Scan to Open Admission Form</h4>
        
        <div style="background: white; padding: 2rem; border-radius: 20px; display: inline-block; margin-bottom: 2rem;">
            {!! QrCode::size(300)->generate($url) !!}
        </div>

        <p style="color: var(--text-dim); margin-bottom: 2rem; font-size: 0.9rem;">
            Point your mobile camera at this code to open the self-admission registration form.
        </p>

        <div style="display: flex; gap: 1rem; justify-content: center;">
            @php
                $pngData = QrCode::format('png')->size(512)->margin(1)->generate($url);
                $img = imagecreatefromstring($pngData);
                ob_start();
                imagejpeg($img, null, 90);
                $jpgData = ob_get_clean();
                imagedestroy($img);
            @endphp
            <a href="data:image/jpeg;base64,{{ base64_encode($jpgData) }}" download="admission-qr.jpg" class="btn-primary">
                <i class="fa-solid fa-download"></i> Download JPG
            </a>
            <a href="{{ $url }}" target="_blank" class="btn-primary" style="background: var(--glass); color: white;">
                <i class="fa-solid fa-up-right-from-square"></i> Open Link
            </a>
        </div>
    </div>
</div>
@endsection

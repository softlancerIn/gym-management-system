<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ config('app.name') }} - Member</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#8b5cf6">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background: #0f172a;
            padding-bottom: 80px; /* Space for bottom nav */
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-top: 1px solid var(--glass-border);
            display: flex;
            justify-content: space-around;
            padding: 1rem 0;
            z-index: 1000;
        }

        .nav-item {
            color: var(--text-dim);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.75rem;
            transition: var(--transition);
        }

        .nav-item.active {
            color: var(--primary);
        }

        .nav-item i {
            font-size: 1.25rem;
        }

        .header-bar {
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(10px);
            z-index: 900;
        }

        .punch-btn {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: 8px solid rgba(255,255,255,0.1);
            color: white;
            font-size: 1.25rem;
            font-weight: 700;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin: 2rem auto;
            position: relative;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 0 30px var(--primary-glow);
        }

        .punch-btn:active {
            transform: scale(0.95);
        }

        .punch-btn.punched {
            background: linear-gradient(135deg, #f87171, #ef4444);
            box-shadow: 0 0 30px rgba(239, 68, 68, 0.4);
        }

        .status-card {
            background: var(--glass);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--glass-border);
        }

        .notif-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #f87171;
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #0f172a;
        }
    </style>
</head>
<body>
    <header class="header-bar">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                @if(auth('member')->user()->profile_photo)
                    <img src="{{ asset(auth('member')->user()->profile_photo) }}" alt="" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                @else
                    {{ substr(auth('member')->user()->name, 0, 1) }}
                @endif
            </div>
            <div>
                <p style="font-size: 0.75rem; color: var(--text-dim);">Zym Member</p>
                <p style="font-weight: 600;">{{ auth('member')->user()->name }}</p>
            </div>
        </div>
        
        <div style="display: flex; align-items: center; gap: 1.25rem;">
            <a href="{{ route('member.notifications') }}" style="position: relative; color: white; text-decoration: none; font-size: 1.25rem;">
                <i class="fa-regular fa-bell"></i>
                @php $newNotifs = auth('member')->user()->notifications()->where('is_read', false)->count(); @endphp
                @if($newNotifs > 0)
                    <span class="notif-badge">{{ $newNotifs }}</span>
                @endif
            </a>

    </header>

    <main style="padding: 1.5rem;">
        @if(session('success'))
            <div class="animate-fade-in" style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; color: #4ade80; font-size: 0.9rem;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <nav class="bottom-nav">
        <a href="{{ route('member.dashboard') }}" class="nav-item {{ request()->is('member/dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            Home
        </a>
        <a href="{{ route('member.history') }}" class="nav-item {{ request()->is('member/history') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-days"></i>
            History
        </a>
        <a href="{{ route('member.payments') }}" class="nav-item {{ request()->is('member/payments') ? 'active' : '' }}">
            <i class="fa-solid fa-credit-card"></i>
            Plans
        </a>
        <a href="{{ route('member.profile') }}" class="nav-item {{ request()->is('member/profile') ? 'active' : '' }}">
            <i class="fa-solid fa-user"></i>
            Profile
        </a>
    </nav>
    @stack('scripts')
    
    <!-- FCM Registration Script -->
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.0.0/firebase-messaging-compat.js"></script>
    <script>
        const firebaseConfig = {
            apiKey: "{{ \App\Models\Setting::get('fcm_api_key', 'YOUR_API_KEY') }}",
            projectId: "{{ \App\Models\Setting::get('fcm_project_id', 'YOUR_PROJECT_ID') }}",
            messagingSenderId: "{{ \App\Models\Setting::get('fcm_sender_id', 'YOUR_SENDER_ID') }}",
            appId: "{{ \App\Models\Setting::get('fcm_app_id', 'YOUR_APP_ID') }}"
        };

        if (firebaseConfig.apiKey !== 'YOUR_API_KEY') {
            firebase.initializeApp(firebaseConfig);
            const messaging = firebase.messaging();

            function requestPermission() {
                console.log('Requesting permission...');
                Notification.requestPermission().then((permission) => {
                    if (permission === 'granted') {
                        console.log('Notification permission granted.');
                        messaging.getToken({ vapidKey: "{{ \App\Models\Setting::get('fcm_vapid_key') }}" }).then((currentToken) => {
                            if (currentToken) {
                                saveToken(currentToken);
                            } else {
                                console.log('No registration token available. Request permission to generate one.');
                            }
                        }).catch((err) => {
                            console.log('An error occurred while retrieving token. ', err);
                        });
                    }
                });
            }

            function saveToken(token) {
                fetch('{{ route('member.save_fcm') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ token: token })
                });
            }

            // Auto-request on first load if supported
            if ('Notification' in window) {
                requestPermission();
            }
        }
    </script>
</body>
</html>

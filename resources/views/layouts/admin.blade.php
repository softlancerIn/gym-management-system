<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - {{ config('app.name') }}</title>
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
        :root {
            --sidebar-width: 260px;
        }

        body {
            display: flex;
            background: #0a0f1d;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--glass-border);
            padding: 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            padding: 2rem;
            min-height: 100vh;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            color: var(--text-dim);
            text-decoration: none;
            border-radius: 12px;
            transition: var(--transition);
            margin-bottom: 0.5rem;
        }

        .nav-link:hover,
        .nav-link.active {
            background: var(--glass);
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .nav-link.active i {
            color: var(--primary);
        }

        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(34, 197, 94, 0.1);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .badge-warning {
            background: rgba(234, 179, 8, 0.1);
            color: #facc15;
            border: 1px solid rgba(234, 179, 8, 0.2);
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            background: var(--glass);
            border: 1px solid var(--glass-border);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 1rem;
            color: var(--text-dim);
            font-weight: 600;
            border-bottom: 1px solid var(--glass-border);
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid var(--glass-border);
            color: var(--text-main);
        }

        /* Pagination Final Fix */
        .pagination-container {
            margin-top: 2rem;
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(10px);
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

        .pagination-container nav {
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            gap: 2rem;
            width: 100%;
            justify-content: space-between;
        }

        .pagination {
            display: flex !important;
            flex-wrap: wrap;
            gap: 0.4rem;
            list-style: none !important;
            padding-left: 0;
            margin-bottom: 0;
        }

        .pagination .page-item .page-link {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--glass-border);
            color: white !important;
            border-radius: 8px;
            padding: 0.5rem 0.9rem;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.9rem;
            display: block;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;
            border: none !important;
            box-shadow: 0 0 15px var(--primary-glow);
            color: white !important;
        }

        .pagination .page-item.disabled .page-link {
            background: transparent;
            color: var(--text-dim) !important;
            border-color: rgba(255,255,255,0.05);
            opacity: 0.5;
        }

        .pagination .page-item .page-link:hover:not(.active) {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .pagination .d-none, 
        .pagination nav div:first-child { 
            display: none !important; 
        }

        @media (min-width: 576px) {
            .pagination .d-sm-flex { 
                display: flex !important; 
            }
        }

        @media (max-width: 768px) {
            .pagination-container nav {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div style="margin-bottom: 3rem;">
            <a href="{{ route('admin.dashboard') }}">
                <h1 class="text-gradient" style="font-size: 2rem; font-weight: 700;">Zym. Admin</h1>
            </a>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-line"></i> Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Members
        </a>
        <a href="{{ route('admin.attendance.index') }}" class="nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
            <i class="fa-solid fa-clock-rotate-left"></i> Attendance
        </a>
        <a href="{{ route('admin.plans.index') }}" class="nav-link {{ request()->is('admin/plans*') ? 'active' : '' }}">
            <i class="fa-solid fa-list-check"></i> Plans
        </a>
        <a href="{{ route('admin.notifications.index') }}" class="nav-link {{ request()->is('admin/notifications*') ? 'active' : '' }}">
            <i class="fa-solid fa-bullhorn"></i> Notifications
        </a>
        <a href="{{ route('admin.settings.index') }}"
            class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}">
            <i class="fa-solid fa-gear"></i> Settings
        </a>

        <div style="margin-top: auto;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link"
                    style="width: 100%; border: none; background: none; cursor: pointer;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <main class="main-content">
        <div class="top-nav">
            <h2 style="font-weight: 600;">@yield('header', 'Overview')</h2>
            <div style="display: flex; align-items: center; gap: 1rem;">
                <a href="{{ route('admin.profile') }}"
                    style="display: flex; align-items: center; gap: 1rem; text-decoration: none; color: inherit;">
                    <div style="text-align: right;">
                        <p style="font-weight: 600;">{{ auth('admin')->user()->name }}</p>
                        <p style="font-size: 0.8rem; color: var(--text-dim);">Administrator</p>
                    </div>
                    <div
                        style="width: 45px; height: 45px; border-radius: 12px; background: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 700; color: white;">
                        @if (auth('admin')->user()->profile_photo)
                            <img src="{{ asset(auth('admin')->user()->profile_photo) }}" alt=""
                                style="width: 100%; height: 100%; border-radius: 12px; object-fit: cover;">
                        @else
                            {{ substr(auth('admin')->user()->name, 0, 1) }}
                        @endif
                    </div>
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="animate-fade-in"
                style="background: rgba(34, 197, 94, 0.1); border: 1px solid rgba(34, 197, 94, 0.2); padding: 1rem; border-radius: 12px; margin-bottom: 2rem; color: #4ade80;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>

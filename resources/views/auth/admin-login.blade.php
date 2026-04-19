@extends('layouts.auth')

@section('title', 'Admin Login')

@section('content')
<style>
    .login-wrapper {
        display: flex;
        width: 100%;
        max-width: 1000px;
        min-height: 600px;
        background: #0f1116;
        border-radius: 30px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    .brand-side {
        flex: 1;
        background: url('{{ asset('assets/images/admin_login_bg.png') }}') no-repeat center center;
        background-size: cover;
        position: relative;
        padding: 3rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .brand-side::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, #0f1116, transparent);
    }

    .brand-content {
        position: relative;
        z-index: 2;
    }

    .form-side {
        flex: 1;
        padding: 4rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .welcome-text {
        color: #ff7a3d;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 700;
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
    }

    .main-heading {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 2rem;
        color: white;
    }

    .input-box {
        background: #1a1d24;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        margin-bottom: 1.5rem;
        padding: 0 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.3s ease;
    }

    .input-box:focus-within {
        border-color: #ff7a3d;
        box-shadow: 0 0 15px rgba(255, 122, 61, 0.2);
    }

    .input-box i {
        color: #4b5563;
        font-size: 1.1rem;
    }

    .input-box input {
        width: 100%;
        background: transparent;
        border: none;
        padding: 1.2rem 0;
        color: white;
        outline: none;
        font-size: 0.95rem;
    }

    .btn-login {
        background: #ff7a3d;
        color: white;
        border: none;
        padding: 1.2rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px -5px rgba(255, 122, 61, 0.4);
    }

    .btn-login:hover {
        background: #ff8c57;
        transform: translateY(-2px);
    }

    @media (max-width: 850px) {
        .login-wrapper {
            flex-direction: column;
            max-width: 450px;
        }
        .brand-side {
            min-height: 300px;
        }
    }
</style>

<div class="login-wrapper animate-fade-in">
    <!-- Brand Side -->
    <div class="brand-side">
        <div class="brand-content">
            <div style="background: rgba(255, 122, 61, 0.2); width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #ff7a3d; margin-bottom: 1.5rem;">SF</div>
            <p style="text-transform: uppercase; color: #ff7a3d; font-size: 0.7rem; font-weight: 700; letter-spacing: 3px; margin-bottom: 1rem;">SPINE FITNESS</p>
            <h2 style="font-size: 3rem; font-weight: 800; color: white; line-height: 1;">UNLEASH YOUR<br><span style="color: #ff7a3d;">STRENGTH.</span></h2>
            <p style="color: #94a3b8; font-size: 0.85rem; margin-top: 1.5rem; line-height: 1.6;">Track workouts, manage memberships and keep your gym running at peak performance — all from one dashboard.</p>
        </div>
    </div>

    <!-- Form Side -->
    <div class="form-side">
        <p class="welcome-text">Welcome Back</p>
        <h1 class="main-heading">LOGIN TO CONTINUE</h1>
        
        <p style="color: #64748b; font-size: 0.85rem; margin-bottom: 2rem;">Sign in to your SPINE FITNESS dashboard.</p>

        <!-- Error Messages -->
        @if ($errors->any())
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 12px; padding: 1rem; margin-bottom: 2rem; color: #f87171; font-size: 0.85rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            
            <p style="font-size: 0.7rem; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 0.5rem; text-transform: uppercase;">Username</p>
            <div class="input-box">
                <i class="fa-solid fa-user"></i>
                <input type="email" name="email" placeholder="Enter your username" value="{{ old('email') }}" required autofocus>
            </div>

            <p style="font-size: 0.7rem; font-weight: 700; color: #64748b; letter-spacing: 1px; margin-bottom: 0.5rem; text-transform: uppercase;">Password</p>
            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; color: #64748b; font-size: 0.8rem; cursor: pointer;">
                    <input type="checkbox" name="remember" style="accent-color: #ff7a3d;"> Remember me
                </label>
                <a href="#" style="color: #64748b; font-size: 0.8rem; text-decoration: none;">Forgot password?</a>
            </div>

            <button type="submit" class="btn-login">
                <i class="fa-solid fa-dumbbell"></i> LOGIN
            </button>
        </form>

        <div style="margin-top: 3rem; text-align: center;">
            <p style="font-size: 0.65rem; color: #4b5563; text-transform: uppercase; letter-spacing: 2px;">Secure Access</p>
            <div style="display: flex; justify-content: center; gap: 2rem; margin-top: 1.5rem; color: #4b5563; font-size: 0.7rem;">
                <span>Powered by Lakshya Tyagi</span>
                <span>© 2026 SPINE FITNESS</span>
            </div>
        </div>
    </div>
</div>
@endsection

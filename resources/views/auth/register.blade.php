@extends('layouts.app')

@section('title', 'Register - AstroVerse')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .register-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0a0e1a;
        position: relative;
        overflow: hidden;
        padding: 2rem;
    }

    .register-page .stars {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .register-page .stars span {
        position: absolute;
        width: 2px;
        height: 2px;
        background: #fff;
        border-radius: 50%;
        animation: twinkle 2s ease-in-out infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.2; }
        50% { opacity: 1; }
    }

    .register-card {
        position: relative;
        z-index: 1;
        background: rgba(10, 20, 40, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(79, 195, 247, 0.15);
        border-radius: 20px;
        padding: 2.5rem 2.8rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(79, 195, 247, 0.1);
    }

    .register-card .logo {
        text-align: center;
        margin-bottom: 1.8rem;
    }

    .register-card .logo .brand {
        font-size: 1.5rem;
        font-weight: 700;
        color: #c0c8e0;
        letter-spacing: 3px;
    }

    .register-card .logo .brand span {
        color: #4fc3f7;
    }

    .register-card .logo .sub {
        font-size: 0.7rem;
        color: #667799;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 0.2rem;
    }

    .register-card .title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        text-align: center;
        margin-bottom: 1.5rem;
        letter-spacing: 0.5px;
    }

    .register-card .form-group {
        margin-bottom: 1.2rem;
        position: relative;
    }

    .register-card .form-group label {
        display: block;
        color: #8899bb;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-bottom: 0.4rem;
        font-weight: 500;
    }

    .register-card .form-group input {
        width: 100%;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 10px;
        padding: 0.8rem 1rem;
        color: #fff;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        outline: none;
        padding-right: 3rem;
    }

    .register-card .form-group input:focus {
        border-color: rgba(79, 195, 247, 0.4);
        background: rgba(255, 255, 255, 0.06);
        box-shadow: 0 0 0 3px rgba(79, 195, 247, 0.05);
    }

    .register-card .form-group input::placeholder {
        color: #445566;
        font-size: 0.85rem;
    }

    /* ===== TOGGLE PASSWORD ===== */
    .register-card .form-group .toggle-password {
        position: absolute;
        right: 1rem;
        bottom: 0.8rem;
        background: none;
        border: none;
        color: #667799;
        cursor: pointer;
        font-size: 1.1rem;
        transition: 0.3s;
        padding: 0;
    }

    .register-card .form-group .toggle-password:hover {
        color: #4fc3f7;
    }

    .register-card .btn-register {
        width: 100%;
        padding: 0.85rem;
        background: linear-gradient(135deg, #4fc3f7, #2196f3);
        border: none;
        border-radius: 10px;
        color: #000;
        font-weight: 700;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 20px rgba(79, 195, 247, 0.2);
    }

    .register-card .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 35px rgba(79, 195, 247, 0.35);
    }

    .register-card .error-msg {
        background: rgba(255, 50, 50, 0.1);
        border: 1px solid rgba(255, 50, 50, 0.2);
        color: #ff6b6b;
        padding: 0.6rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .register-card .footer-links {
        text-align: center;
        margin-top: 1.2rem;
    }

    .register-card .footer-links a {
        color: #667799;
        font-size: 0.7rem;
        text-decoration: none;
        transition: 0.3s;
        letter-spacing: 0.5px;
    }

    .register-card .footer-links a:hover {
        color: #4fc3f7;
    }

    .register-card .footer-links .login-link {
        color: #4fc3f7;
        font-weight: 600;
    }

    .register-card .footer-links .login-link:hover {
        color: #fff;
    }

    @media (max-width: 480px) {
        .register-card {
            padding: 1.8rem 1.5rem;
        }

        .register-card .logo .brand {
            font-size: 1.2rem;
        }
    }
</style>

<div class="register-page">
    <div class="stars" id="starsContainer"></div>

    <div class="register-card">
        <div class="logo">
            <div class="brand">✦ <span>ASTRO</span>VERSE</div>
            <div class="sub">Eksplorasi Tanpa Batas</div>
        </div>

        <div class="title">REGISTER</div>

        @if($errors->any())
        <div class="error-msg">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
        @csrf

            <div class="form-group">
                <label>Your name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Fida" required>
            </div>

            <div class="form-group">
                <label>Your e-mail</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required>
            </div>

            <div class="form-group">
                <label>Your password</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <div class="form-group">
                <label>Confirm password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
                <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation', this)">
                    <i class="fas fa-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn-register">REGISTER</button>

            <div class="footer-links">
                <a href="{{ route('login') }}" class="login-link">LOGIN</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // ===== BINTANG BACKGROUND =====
    const starsContainer = document.getElementById('starsContainer');
    for (let i = 0; i < 100; i++) {
        const star = document.createElement('span');
        const x = Math.random() * 100;
        const y = Math.random() * 100;
        const delay = Math.random() * 3;
        const size = Math.random() * 2 + 1;
        star.style.left = x + '%';
        star.style.top = y + '%';
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.animationDelay = delay + 's';
        star.style.animationDuration = (Math.random() * 2 + 1.5) + 's';
        starsContainer.appendChild(star);
    }

    // ===== TOGGLE PASSWORD =====
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endpush
@endsection
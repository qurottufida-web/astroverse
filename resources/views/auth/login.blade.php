@extends('layouts.app')

@section('title', 'Login - AstroVerse')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .login-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0a0e1a;
        position: relative;
        overflow: hidden;
        padding: 2rem;
    }

    .login-page .stars {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 0;
    }

    .login-page .stars span {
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

    .login-card {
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

    .login-card .logo {
        text-align: center;
        margin-bottom: 1.8rem;
    }

    .login-card .logo .brand {
        font-size: 1.5rem;
        font-weight: 700;
        color: #c0c8e0;
        letter-spacing: 3px;
    }

    .login-card .logo .brand span {
        color: #4fc3f7;
    }

    .login-card .logo .sub {
        font-size: 0.7rem;
        color: #667799;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-top: 0.2rem;
    }

    .login-card .title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        text-align: center;
        margin-bottom: 1.5rem;
        letter-spacing: 0.5px;
    }

    .login-card .form-group {
        margin-bottom: 1.2rem;
        position: relative;
    }

    .login-card .form-group label {
        display: block;
        color: #8899bb;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        margin-bottom: 0.4rem;
        font-weight: 500;
    }

    .login-card .form-group input {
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

    .login-card .form-group input:focus {
        border-color: rgba(79, 195, 247, 0.4);
        background: rgba(255, 255, 255, 0.06);
        box-shadow: 0 0 0 3px rgba(79, 195, 247, 0.05);
    }

    .login-card .form-group input::placeholder {
        color: #445566;
        font-size: 0.85rem;
    }

    /* ===== TOGGLE PASSWORD ===== */
    .login-card .form-group .toggle-password {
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

    .login-card .form-group .toggle-password:hover {
        color: #4fc3f7;
    }

    .login-card .remember-group {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 1.5rem;
    }

    .login-card .remember-group input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #4fc3f7;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 4px;
        cursor: pointer;
    }

    .login-card .remember-group label {
        color: #8899bb;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        cursor: pointer;
    }

    .login-card .btn-login {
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

    .login-card .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 35px rgba(79, 195, 247, 0.35);
    }

    .login-card .error-msg {
        background: rgba(255, 50, 50, 0.1);
        border: 1px solid rgba(255, 50, 50, 0.2);
        color: #ff6b6b;
        padding: 0.6rem 1rem;
        border-radius: 8px;
        font-size: 0.8rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .login-card .footer-links {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.2rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .login-card .footer-links a {
        color: #667799;
        font-size: 0.7rem;
        text-decoration: none;
        transition: 0.3s;
        letter-spacing: 0.5px;
    }

    .login-card .footer-links a:hover {
        color: #4fc3f7;
    }

    .login-card .footer-links .register-link {
        color: #4fc3f7;
        font-weight: 600;
    }

    .login-card .footer-links .register-link:hover {
        color: #fff;
    }

    @media (max-width: 480px) {
        .login-card {
            padding: 1.8rem 1.5rem;
        }

        .login-card .logo .brand {
            font-size: 1.2rem;
        }

        .login-card .footer-links {
            flex-direction: column;
            text-align: center;
            gap: 0.3rem;
        }
    }
</style>

<div class="login-page">
    <div class="stars" id="starsContainer"></div>

    <div class="login-card">
        <div class="logo">
            <div class="brand">✦ <span>ASTRO</span>VERSE</div>
            <div class="sub">Eksplorasi Tanpa Batas</div>
        </div>

        <div class="title">LOGIN</div>

        @if($errors->any())
        <div class="error-msg">
            {{ $errors->first() }}
        </div>
        @endif

            <form method="POST" action="{{ route('login.post') }}">
                 @csrf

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

            <div class="remember-group">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">remember login</label>
            </div>

            <button type="submit" class="btn-login">LOGIN</button>

            <div class="footer-links">
                <span style="color:#445566;font-size:0.7rem;">&nbsp;</span>
                <a href="{{ route('register') }}" class="register-link">REGISTER</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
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
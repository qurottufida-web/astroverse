<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AstroVerse')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ================================================================ */
        /* RESET & BASE */
        /* ================================================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
            background: #0a0e1a;
            color: #fff;
            overflow-x: hidden;
            padding-top: 70px;
        }

        /* ================================================================ */
        /* NAVBAR */
        /* ================================================================ */
        .navbar-custom {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(10, 14, 26, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(79, 195, 247, 0.08);
            padding: 0.6rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        /* ===== BRAND / LOGO ===== */
        .navbar-custom .navbar-brand {
            color: #c0c8e0;
            font-weight: 700;
            letter-spacing: 2px;
            font-size: 1.1rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-custom .navbar-brand:hover {
            color: #4fc3f7;
            transform: scale(1.02);
        }

        .navbar-custom .navbar-brand span {
            color: #4fc3f7;
        }

        /* ===== NAV MENU ===== */
        .navbar-custom .nav-menu {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .navbar-custom .nav-menu .nav-item {
            list-style: none;
        }

        .navbar-custom .nav-menu .nav-link {
            color: #8899bb;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.4rem 0.9rem;
            transition: all 0.3s ease;
            border-radius: 4px;
            font-weight: 400;
            text-decoration: none;
            display: inline-block;
        }

        .navbar-custom .nav-menu .nav-link:hover {
            color: #4fc3f7;
            background: rgba(79, 195, 247, 0.08);
            transform: translateY(-1px);
        }

        .navbar-custom .nav-menu .nav-link.active {
            color: #4fc3f7;
            background: rgba(79, 195, 247, 0.12);
        }

        /* ===== NAV ACTIONS ===== */
        .navbar-custom .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .navbar-custom .nav-actions .nav-item {
            list-style: none;
        }

        .navbar-custom .nav-actions .nav-link {
            color: #8899bb;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.4rem 0.9rem;
            transition: all 0.3s ease;
            border-radius: 4px;
            font-weight: 400;
            text-decoration: none;
            display: inline-block;
        }

        .navbar-custom .nav-actions .nav-link:hover {
            color: #4fc3f7;
            background: rgba(79, 195, 247, 0.08);
        }

        /* ===== USER GREETING ===== */
        .navbar-custom .user-greeting {
            color: #4fc3f7;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 0.3rem 0.8rem;
            background: rgba(79, 195, 247, 0.08);
            border-radius: 20px;
            border: 1px solid rgba(79, 195, 247, 0.1);
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .navbar-custom .user-greeting span {
            color: #fff;
            font-weight: 700;
        }

        /* ===== BUTTON LOGIN ===== */
        .navbar-custom .btn-login {
            color: #4fc3f7;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.4rem 0.9rem;
            text-decoration: none;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .navbar-custom .btn-login:hover {
            background: rgba(79, 195, 247, 0.08);
        }

        /* ===== BUTTON REGISTER ===== */
        .navbar-custom .btn-register {
            color: #fff;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.4rem 0.9rem;
            background: rgba(79, 195, 247, 0.15);
            border-radius: 4px;
            text-decoration: none;
            border: 1px solid rgba(79, 195, 247, 0.2);
            transition: all 0.3s ease;
        }

        .navbar-custom .btn-register:hover {
            background: rgba(79, 195, 247, 0.25);
            transform: translateY(-1px);
        }

        /* ===== BUTTON LOGOUT ===== */
        .navbar-custom .btn-logout {
            background: transparent;
            border: none;
            color: #ff6b6b;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 0.4rem 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        .navbar-custom .btn-logout:hover {
            background: rgba(255, 107, 107, 0.1);
            color: #ff8a8a;
        }

        /* ================================================================ */
        /* RESPONSIVE NAVBAR */
        /* ================================================================ */
        @media (max-width: 768px) {
            body {
                padding-top: 110px;
            }

            .navbar-custom {
                flex-direction: column;
                align-items: stretch;
                padding: 0.6rem 1rem;
                gap: 0.3rem;
            }

            .navbar-custom .navbar-brand {
                text-align: center;
                font-size: 1rem;
            }

            .navbar-custom .nav-menu {
                justify-content: center;
                gap: 0.2rem;
            }

            .navbar-custom .nav-menu .nav-link,
            .navbar-custom .nav-actions .nav-link,
            .navbar-custom .btn-login,
            .navbar-custom .btn-register,
            .navbar-custom .btn-logout,
            .navbar-custom .user-greeting {
                font-size: 0.6rem;
                padding: 0.3rem 0.6rem;
            }

            .navbar-custom .nav-actions {
                justify-content: center;
                margin-top: 0.2rem;
            }
        }

        @media (max-width: 400px) {
            body {
                padding-top: 130px;
            }

            .navbar-custom .nav-menu .nav-link,
            .navbar-custom .nav-actions .nav-link,
            .navbar-custom .btn-login,
            .navbar-custom .btn-register,
            .navbar-custom .btn-logout,
            .navbar-custom .user-greeting {
                font-size: 0.5rem;
                padding: 0.2rem 0.4rem;
            }

            .navbar-custom .navbar-brand {
                font-size: 0.85rem;
            }
        }

        /* ================================================================ */
        /* SCROLLBAR */
        /* ================================================================ */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0e1a;
        }
        ::-webkit-scrollbar-thumb {
            background: #1a2a44;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2a3a5a;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ============================================================ -->
<!-- NAVBAR -->
<!-- ============================================================ -->
<nav class="navbar-custom">
    <a class="navbar-brand" href="{{ route('home') }}">
        ✦ <span>ASTRO</span>VERSE
    </a>

    <ul class="nav-menu">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">BERANDA</a>
        </li>
        @auth
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('planets.*') ? 'active' : '' }}" href="{{ route('planets.index') }}">JELAJAH</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('quiz.*') ? 'active' : '' }}" href="{{ route('quiz.index') }}">KUIS</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('videos.*') ? 'active' : '' }}" href="{{ route('videos.index') }}">REELS</a>
        </li>
        @else
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">JELAJAH</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">KUIS</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">REELS</a>
        </li>
        @endauth
    </ul>

    <ul class="nav-actions">
        @auth
        <li class="nav-item">
            <span class="user-greeting">
                ⭐ Halo, <span>{{ Auth::user()->name }}</span>
            </span>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">LOGOUT</button>
            </form>
        </li>
        @else
        <li class="nav-item">
            <a class="btn-login" href="{{ route('login') }}">LOGIN</a>
        </li>
        <li class="nav-item">
            <a class="btn-register" href="{{ route('register') }}">REGISTER</a>
        </li>
        @endguest
    </ul>
</nav>

<!-- ============================================================ -->
<!-- MAIN CONTENT -->
<!-- ============================================================ -->
<main>
    @yield('content')
</main>

@stack('scripts')
</body>
</html>
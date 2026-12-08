@extends('layouts.app')

@section('title', 'AstroVerse - Tata Surya Interaktif')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        background: #0a0a0a;
        color: #fff;
        overflow-x: hidden;
    }

    #video-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -2;
    }

    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: -1;
    }

    .hero {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 6rem 2rem 3rem;
        position: relative;
        z-index: 1;
    }

    .hero .subtitle {
        font-size: clamp(0.7rem, 1vw, 0.9rem);
        color: #8ab4f8;
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 0.5rem;
        font-weight: 300;
    }

    .hero h1 {
        font-size: clamp(2.5rem, 7vw, 5rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.5rem;
        letter-spacing: 2px;
        text-shadow: 0 0 60px rgba(0, 100, 255, 0.2);
    }

    .hero h1 span {
        color: #4fc3f7;
    }

    .hero .description {
        font-size: clamp(0.9rem, 1.3vw, 1.2rem);
        color: #b0b0b0;
        max-width: 600px;
        margin: 0.5rem auto 2rem;
        line-height: 1.6;
        font-weight: 300;
        letter-spacing: 0.5px;
    }

    .btn-octagon {
        display: inline-block;
        padding: 0.8rem 2.8rem;
        font-size: 0.95rem;
        font-weight: 600;
        color: #fff;
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.25);
        text-decoration: none;
        transition: all 0.4s ease;
        cursor: pointer;
        clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .btn-octagon:hover {
        background: rgba(255, 255, 255, 0.08);
        border-color: #4fc3f7;
        transform: scale(1.05);
        box-shadow: 0 0 40px rgba(79, 195, 247, 0.15);
    }

    .btn-octagon-primary {
        border-color: #4fc3f7;
        background: rgba(79, 195, 247, 0.08);
    }

    .btn-octagon-primary:hover {
        background: rgba(79, 195, 247, 0.2);
    }

    .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 1.2rem;
        justify-content: center;
        margin-top: 0.5rem;
    }

    .quote {
        max-width: 650px;
        margin: 2.5rem auto 1rem;
        padding: 1.5rem 2rem;
        border-left: 3px solid rgba(79, 195, 247, 0.3);
        background: rgba(255, 255, 255, 0.02);
        border-radius: 4px;
    }

    .quote p {
        font-size: clamp(0.85rem, 1.1vw, 1rem);
        color: #999;
        font-style: italic;
        line-height: 1.7;
        letter-spacing: 0.3px;
    }

    .quote .author {
        font-style: normal;
        color: #666;
        font-size: 0.8rem;
        margin-top: 0.5rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .explore-section {
        padding: 3rem 2rem 4rem;
        background: #0a0a0a;
        position: relative;
        z-index: 1;
    }

    .explore-section .header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .explore-section .header h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #fff;
        letter-spacing: 1px;
    }

    .explore-section .header h2 span {
        color: #4fc3f7;
    }

    .explore-section .header p {
        color: #888;
        font-size: clamp(0.9rem, 1.2vw, 1.1rem);
        margin-top: 0.5rem;
        letter-spacing: 0.5px;
    }

    .planet-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.8rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .planet-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 20px;
        padding: 1.8rem 1.2rem;
        text-align: center;
        transition: all 0.4s ease;
        text-decoration: none;
        color: #fff;
        display: block;
        position: relative;
        overflow: hidden;
    }

    .planet-card:hover {
        transform: translateY(-8px);
        border-color: rgba(79, 195, 247, 0.25);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        background: rgba(255, 255, 255, 0.06);
    }

    .planet-circle {
        width: 75px;
        height: 75px;
        border-radius: 50%;
        margin: 0 auto 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        transition: transform 0.4s ease;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .planet-card:hover .planet-circle {
        transform: scale(1.1) rotate(5deg);
    }

    .planet-card .name {
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.5px;
    }

    .planet-card .name-id {
        font-size: 0.8rem;
        color: #888;
        font-weight: 300;
        margin-top: 0.1rem;
    }

    .planet-card .short-desc {
        font-size: 0.75rem;
        color: #999;
        margin-top: 0.5rem;
        line-height: 1.4;
        opacity: 0.8;
    }

    .planet-card .type-badge {
        display: inline-block;
        font-size: 0.55rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 0.2rem 0.8rem;
        border-radius: 20px;
        margin-top: 0.6rem;
        background: rgba(255, 255, 255, 0.04);
        color: #666;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .footer-scope {
        padding: 2rem 2rem 5rem;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        font-size: 0.7rem;
        color: #555;
        text-transform: uppercase;
        letter-spacing: 1px;
        background: #0a0a0a;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .footer-scope a {
        color: #777;
        text-decoration: none;
        transition: 0.3s;
        margin: 0 0.6rem;
    }

    .footer-scope a:hover {
        color: #fff;
    }

    .footer-scope .brand {
        font-weight: 700;
        color: #888;
        font-size: 0.85rem;
        letter-spacing: 2px;
    }

    .footer-scope .brand span {
        color: #4fc3f7;
    }

    .cookie-banner {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: rgba(10, 10, 10, 0.95);
        backdrop-filter: blur(8px);
        padding: 0.7rem 2rem;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        z-index: 999;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        font-size: 0.75rem;
        color: #888;
    }

    .cookie-banner button {
        background: transparent;
        color: #fff;
        border: 1px solid #444;
        padding: 0.3rem 1.5rem;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .cookie-banner button:hover {
        background: #fff;
        color: #000;
    }

    @media (max-width: 768px) {
        .hero { padding: 5rem 1rem 2rem; }
        .explore-section { padding: 2rem 1rem 2rem; }
        .planet-grid { grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; }
        .planet-card { padding: 1.2rem 0.8rem; }
        .planet-circle { width: 55px; height: 55px; font-size: 1.5rem; }
        .planet-card .name { font-size: 0.95rem; }
        .planet-card .short-desc { font-size: 0.65rem; }
        .quote { padding: 1rem 1.2rem; margin: 1.5rem 0.5rem; }
        .footer-scope { flex-direction: column; gap: 0.8rem; text-align: center; padding: 1.5rem 1rem 4.5rem; }
        .cookie-banner { flex-direction: column; gap: 0.6rem; text-align: center; padding: 0.6rem 1rem; }
        .btn-octagon { padding: 0.6rem 1.8rem; font-size: 0.8rem; }
        .btn-group { gap: 0.8rem; }
    }

    @media (max-width: 400px) {
        .planet-grid { grid-template-columns: repeat(2, 1fr); gap: 0.6rem; }
        .planet-card { padding: 0.8rem 0.4rem; }
        .planet-circle { width: 45px; height: 45px; font-size: 1.2rem; }
        .planet-card .name { font-size: 0.8rem; }
        .planet-card .short-desc { font-size: 0.55rem; }
        .planet-card .type-badge { font-size: 0.45rem; padding: 0.1rem 0.5rem; }
    }

    .planet-card {
        opacity: 0;
        transform: translateY(30px);
        animation: fadeUp 0.6s ease forwards;
    }
    .planet-card:nth-child(1) { animation-delay: 0.05s; }
    .planet-card:nth-child(2) { animation-delay: 0.10s; }
    .planet-card:nth-child(3) { animation-delay: 0.15s; }
    .planet-card:nth-child(4) { animation-delay: 0.20s; }
    .planet-card:nth-child(5) { animation-delay: 0.25s; }
    .planet-card:nth-child(6) { animation-delay: 0.30s; }
    .planet-card:nth-child(7) { animation-delay: 0.35s; }
    .planet-card:nth-child(8) { animation-delay: 0.40s; }
    .planet-card:nth-child(9) { animation-delay: 0.45s; }

    @keyframes fadeUp {
        to { opacity: 1; transform: translateY(0); }
    }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #0a0a0a; }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #555; }
</style>

<video id="video-bg" autoplay muted loop playsinline>
    <source src="{{ asset('videos/space-bg.mp4') }}" type="video/mp4">
    <img src="{{ asset('images/space-bg.jpg') }}" alt="Space Background">
</video>
<div class="overlay"></div>

<!-- ===== HERO ===== -->
<section class="hero">
    <p class="subtitle">✦ Eksplorasi Tanpa Batas</p>
    <h1>TATA SURYA <span>INTERAKTIF</span></h1>
    <p class="description">
        Jelajahi planet, ikuti kuis, dan tonton video edukasi<br>
        tentang keajaiban alam semesta.
    </p>

    <div class="btn-group">
        <a href="#explore" class="btn-octagon btn-octagon-primary">
            <i class="fas fa-rocket" style="margin-right:8px;"></i> Mulai Jelajah
        </a>
        <a href="{{ route('quiz.index') }}" class="btn-octagon">
            <i class="fas fa-brain" style="margin-right:8px;"></i> Ikuti Kuis
        </a>
        <a href="{{ route('videos.index') }}" class="btn-octagon">
            <i class="fas fa-video" style="margin-right:8px;"></i> Tonton Reels
        </a>
    </div>

    <div class="quote">
        <p>"Eksplorasi adalah bagian dari sifat alami kita. Kita bermula sebagai pengembara, dan kita masih tetap pengembara. Kita telah cukup lama berlama-lama di tepi samudra kosmik. Akhirnya kita siap berlayar menuju bintang-bintang."</p>
        <div class="author">— Carl Sagan</div>
    </div>

    @auth
    <div style="margin-top:1rem;display:flex;gap:2rem;flex-wrap:wrap;justify-content:center;font-size:0.85rem;color:#666;">
        <span>⭐ Poin: <strong style="color:#4fc3f7;">{{ Auth::user()->points ?? 0 }}</strong></span>
        <span>📊 Level: <strong style="color:#4fc3f7;">{{ Auth::user()->level ?? 1 }}</strong></span>
        <span>🪐 Planet: <strong style="color:#4fc3f7;">{{ \App\Models\Planet::count() }}</strong></span>
    </div>
    @endauth
</section>

<!-- ===== EXPLORE ===== -->
<section class="explore-section" id="explore">
    <div class="header">
        <h2>🌌 JELAJAH <span>PLANET</span></h2>
        <p>Klik planet untuk mengetahui fakta menariknya</p>
    </div>

    <div class="planet-grid">
        @foreach($planets as $planet)
        <a href="{{ route('planets.show', $planet->id) }}" class="planet-card">
            <div class="planet-circle" style="background: radial-gradient(circle at 30% 30%, {{ $planet->color }}44, {{ $planet->color }}22); border-color: {{ $planet->color }}44;">
                @if($planet->name == 'Sun') ☀️
                @elseif($planet->name == 'Mercury') ☿
                @elseif($planet->name == 'Venus') ♀
                @elseif($planet->name == 'Earth') 🌍
                @elseif($planet->name == 'Mars') ♂
                @elseif($planet->name == 'Jupiter') ♃
                @elseif($planet->name == 'Saturn') ♄
                @elseif($planet->name == 'Uranus') ♅
                @elseif($planet->name == 'Neptune') ♆
                @else 🪐
                @endif
            </div>
            <div class="name">{{ $planet->name }}</div>
            <div class="name-id">{{ $planet->name_id ?? '' }}</div>
            <div class="short-desc">
                @if($planet->type == 'star') ⭐ Bintang pusat tata surya
                @elseif($planet->type == 'rocky') 🪨 Planet berbatu
                @elseif($planet->type == 'gas') 🌀 Raksasa gas
                @elseif($planet->type == 'ice') ❄️ Planet es
                @else 🌍 Planet
                @endif
            </div>
            <span class="type-badge">{{ ucfirst($planet->type) }}</span>
        </a>
        @endforeach
    </div>
</section>

<!-- ===== FOOTER ===== -->
<div class="footer-scope">
    <div>
        <a href="#">CONTACT US</a>
        <a href="#">Facebook</a>
        <a href="#">Newsletter</a>
        <a href="#">Embed</a>
    </div>
    <div>
        <span class="brand">✦ <span>ASTRO</span>VERSE</span>
        <a href="#" style="margin-left:1.5rem;">DOWNLOAD APP</a>
        <a href="#">ONLINE MODEL</a>
    </div>
</div>

<!-- ===== COOKIE ===== -->
<div class="cookie-banner" id="cookieBanner">
    <span>🌐 Situs ini menggunakan cookie untuk pengalaman terbaik.</span>
    <button onclick="document.getElementById('cookieBanner').style.display='none'">Mengerti</button>
</div>

@push('scripts')
<script>
    console.log('🚀 AstroVerse - Tata Surya Interaktif');
</script>
@endpush
@endsection
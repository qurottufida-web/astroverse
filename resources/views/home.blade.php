@extends('layouts.app')

@section('title', 'AstroVerse - Tata Surya Interaktif')

@section('content')
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #0a0e1a; color: #fff; overflow-x: hidden; }

    /* ===== HERO ===== */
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
        background: rgba(0, 0, 20, 0.6);
        z-index: -1;
    }

    .section-hero {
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

    .section-hero .subtitle {
        font-size: clamp(0.8rem, 1.2vw, 1.2rem);
        color: #8ab4f8;
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 0.5rem;
        font-weight: 300;
    }

    .section-hero h1 {
        font-size: clamp(2.5rem, 7vw, 5.5rem);
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.5rem;
        letter-spacing: 2px;
        text-shadow: 0 0 60px rgba(0, 100, 255, 0.2);
    }

    .section-hero h1 span { color: #4fc3f7; }

    .section-hero .description {
        font-size: clamp(0.9rem, 1.4vw, 1.3rem);
        color: #c0c8e0;
        max-width: 600px;
        margin: 0.5rem auto 2rem;
        line-height: 1.5;
        font-weight: 300;
        letter-spacing: 1px;
    }

    .btn-octagon {
        display: inline-block;
        padding: 0.8rem 2.8rem;
        font-size: 1rem;
        font-weight: 600;
        color: #fff;
        background: transparent;
        border: 2px solid rgba(255, 255, 255, 0.3);
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        clip-path: polygon(30% 0%, 70% 0%, 100% 30%, 100% 70%, 70% 100%, 30% 100%, 0% 70%, 0% 30%);
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .btn-octagon:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: #4fc3f7;
        transform: scale(1.05);
        box-shadow: 0 0 40px rgba(79, 195, 247, 0.2);
    }

    .btn-octagon-primary { border-color: #4fc3f7; background: rgba(79, 195, 247, 0.15); }
    .btn-octagon-primary:hover { background: rgba(79, 195, 247, 0.3); }

    .btn-group { display: flex; flex-wrap: wrap; gap: 1.5rem; justify-content: center; margin-top: 0.5rem; }

    /* ===== SECTION 2: QUOTE ===== */
    .section-quote {
        padding: 5rem 2rem;
        background: linear-gradient(180deg, #0d1a2d 0%, #0a0e1a 100%);
        position: relative;
        z-index: 1;
        border-top: 1px solid rgba(79, 195, 247, 0.08);
        border-bottom: 1px solid rgba(79, 195, 247, 0.08);
    }

    .section-quote .quote-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2.5rem;
        align-items: center;
    }

    .section-quote .quote-container {
        padding: 2.5rem 3rem;
        background: rgba(10, 20, 40, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(79, 195, 247, 0.15);
        border-radius: 16px;
        position: relative;
        overflow: hidden;
    }

    .section-quote .quote-container .quote-icon {
        font-size: 2.5rem;
        color: rgba(79, 195, 247, 0.3);
        margin-bottom: 0.5rem;
        font-family: Georgia, serif;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    .section-quote .quote-container .quote-text {
        font-size: clamp(1rem, 1.4vw, 1.3rem);
        color: #d0d8ee;
        font-style: italic;
        line-height: 1.9;
        letter-spacing: 0.5px;
        position: relative;
        z-index: 1;
        min-height: 80px;
        transition: opacity 0.5s ease;
    }

    .section-quote .quote-container .quote-text.fade {
        opacity: 0;
        transform: translateY(10px);
    }

    .section-quote .quote-container .quote-text.show {
        opacity: 1;
        transform: translateY(0);
    }

    .section-quote .quote-container .quote-author {
        font-style: normal;
        color: #8ab4f8;
        font-size: 0.9rem;
        margin-top: 1rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 300;
        position: relative;
        z-index: 1;
    }

    .section-quote .quote-container .quote-actions {
        display: flex;
        gap: 1.5rem;
        margin-top: 1.5rem;
        justify-content: flex-start;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .section-quote .quote-container .quote-actions .btn-quote {
        padding: 0.5rem 2rem;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 30px;
        background: rgba(255, 255, 255, 0.03);
        color: #aab4d0;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .section-quote .quote-container .quote-actions .btn-quote:hover {
        background: rgba(79, 195, 247, 0.15);
        border-color: rgba(79, 195, 247, 0.3);
        color: #fff;
        transform: translateY(-2px);
    }

    .section-quote .quote-container .quote-actions .btn-quote.like {
        color: #ff6b8a;
        border-color: rgba(255, 107, 138, 0.2);
        min-width: 120px;
        justify-content: center;
    }

    .section-quote .quote-container .quote-actions .btn-quote.like:hover {
        background: rgba(255, 107, 138, 0.15);
        border-color: rgba(255, 107, 138, 0.3);
    }

    .section-quote .quote-container .quote-actions .btn-quote.like .like-count {
        background: rgba(255, 107, 138, 0.15);
        padding: 0.1rem 0.6rem;
        border-radius: 20px;
        font-size: 0.7rem;
        min-width: 24px;
        text-align: center;
    }

    .quote-counter {
        text-align: left;
        color: #667799;
        font-size: 0.7rem;
        letter-spacing: 2px;
        margin-top: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .section-quote .quote-gif {
        display: flex;
        justify-content: center;
        align-items: center;
        background: rgba(10, 20, 40, 0.4);
        border-radius: 16px;
        border: 1px solid rgba(79, 195, 247, 0.08);
        padding: 1rem;
        min-height: 280px;
    }

    .section-quote .quote-gif img {
        width: 100%;
        max-width: 300px;
        height: auto;
        animation: floatGif 3s ease-in-out infinite;
    }

    @keyframes floatGif {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-15px); }
    }

    /* ===== SECTION 3: 9 PLANET SPOILER ===== */
    .section-planets {
        padding: 4rem 2rem;
        background: linear-gradient(180deg, #0a0e1a 0%, #0d1a2d 50%, #0a0e1a 100%);
        position: relative;
        z-index: 1;
        border-top: 1px solid rgba(79, 195, 247, 0.05);
        border-bottom: 1px solid rgba(79, 195, 247, 0.05);
    }

    .section-planets .section-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .section-planets .section-header h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #fff;
        letter-spacing: 1px;
    }

    .section-planets .section-header h2 span { color: #4fc3f7; }
    .section-planets .section-header p { color: #8899bb; font-size: clamp(0.9rem, 1.2vw, 1.1rem); }

    .planets-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.8rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    .planet-item {
        background: rgba(10, 20, 40, 0.5);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 1.8rem 1.5rem;
        transition: all 0.4s ease;
        cursor: pointer;
        text-decoration: none;
        color: #fff;
        display: block;
    }

    .planet-item:hover {
        transform: translateY(-6px);
        border-color: rgba(79, 195, 247, 0.2);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.4);
        background: rgba(20, 40, 70, 0.5);
    }

    .planet-item .planet-icon { font-size: 2.2rem; display: block; margin-bottom: 0.5rem; }
    .planet-item .planet-name { font-size: 1.1rem; font-weight: 700; color: #fff; }
    .planet-item .planet-name span { color: #4fc3f7; font-weight: 300; font-size: 0.8rem; }
    .planet-item .planet-desc { font-size: 0.85rem; color: #8899bb; line-height: 1.6; margin-top: 0.3rem; }
    .planet-item .planet-fact {
        display: inline-block;
        margin-top: 0.8rem;
        font-size: 0.7rem;
        color: #4fc3f7;
        letter-spacing: 0.5px;
        border: 1px solid rgba(79, 195, 247, 0.15);
        padding: 0.2rem 1rem;
        border-radius: 20px;
        background: rgba(79, 195, 247, 0.05);
    }

    .click-to-login {
        text-align: center;
        margin-top: 2rem;
        color: #667799;
        font-size: 0.9rem;
    }

    .click-to-login a {
        color: #4fc3f7;
        text-decoration: none;
        font-weight: 600;
    }

    .click-to-login a:hover { text-decoration: underline; }

    /* ===== SECTION 4: FOOTER ===== */
    .section-footer {
        padding: 4rem 2rem 3rem;
        position: relative;
        z-index: 1;
        background: #0a0e1a;
        border-top: 1px solid rgba(79, 195, 247, 0.05);
        overflow: hidden;
        width: 100%;
    }

    .section-footer .moon-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.15;
        pointer-events: none;
        z-index: 0;
    }

    .section-footer .moon-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .section-footer .content-wrapper {
        position: relative;
        z-index: 1;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    .section-footer .header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .section-footer .header h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 700;
        color: #fff;
        letter-spacing: 1px;
    }

    .section-footer .header h2 span { color: #4fc3f7; }

    .section-footer .welcome-text {
        max-width: 800px;
        margin: 0 auto 3rem;
        padding: 2rem 2.5rem;
        background: rgba(10, 20, 40, 0.5);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(79, 195, 247, 0.08);
        border-radius: 16px;
        text-align: center;
        color: #b0bcdd;
        font-size: clamp(0.95rem, 1.2vw, 1.1rem);
        line-height: 1.8;
    }

    .section-footer .welcome-text strong { color: #4fc3f7; }
    .section-footer .welcome-text .welcome-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.5rem;
        display: block;
    }

    /* ===== FOOTER BOTTOM ===== */
    .footer-content {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        max-width: 900px;
        margin: 0 auto;
        width: 100%;
        padding: 0 1rem;
        gap: 1rem;
        border-top: 1px solid rgba(79, 195, 247, 0.08);
        padding-top: 1.5rem;
    }

    .footer-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.5rem 1.8rem;
        width: 100%;
        border-bottom: 1px solid rgba(79, 195, 247, 0.08);
        padding-bottom: 0.8rem;
    }

    .footer-nav a {
        color: #8899bb;
        text-decoration: none;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        transition: 0.3s;
        padding: 0.2rem 0;
    }

    .footer-nav a:hover { color: #4fc3f7; }

    .footer-brand { text-align: center; padding: 0.2rem 0; }
    .footer-brand .brand {
        font-weight: 700;
        color: #c0c8e0;
        font-size: 1.1rem;
        letter-spacing: 4px;
        text-transform: uppercase;
    }

    .footer-brand .brand span { color: #4fc3f7; }
    .footer-brand .credit {
        margin-top: 0.1rem;
        font-size: 0.6rem;
        color: #667799;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .footer-links {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.5rem 1.8rem;
        width: 100%;
        border-top: 1px solid rgba(79, 195, 247, 0.08);
        padding-top: 0.8rem;
    }

    .footer-links a {
        color: #7788aa;
        text-decoration: none;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        transition: 0.3s;
    }

    .footer-links a:hover { color: #fff; }
    .footer-contact { text-align: center; padding: 0.2rem 0; }
    .footer-contact .email { color: #4fc3f7; font-weight: 400; font-size: 0.8rem; letter-spacing: 0.5px; }
    .footer-cookie {
        text-align: center;
        font-size: 0.6rem;
        color: #667799;
        border-top: 1px solid rgba(79, 195, 247, 0.05);
        padding-top: 0.8rem;
        width: 100%;
    }

    .footer-cookie .got-it { color: #4fc3f7; font-weight: 600; cursor: pointer; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .section-quote .quote-wrapper {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .section-quote .quote-container { padding: 1.5rem; }
        .section-quote .quote-gif { min-height: 150px; padding: 0.5rem; order: -1; }
        .section-quote .quote-gif img { max-width: 150px; }
        .planets-grid { grid-template-columns: 1fr; max-width: 500px; margin: 0 auto; }
        .section-footer .welcome-text { padding: 1.5rem; margin: 0 0.5rem 2rem; }
    }

    @media (max-width: 400px) {
        .planets-grid { padding: 0 0.5rem; }
        .planet-item { padding: 1.2rem 1rem; }
        .planet-item .planet-desc { font-size: 0.75rem; }
        .section-footer .welcome-text { padding: 1rem; }
        .section-footer .welcome-text .welcome-title { font-size: 1rem; }
        .section-footer .welcome-text p { font-size: 0.85rem; }
    }
</style>

<!-- ===== VIDEO BACKGROUND ===== -->
<video id="video-bg" autoplay muted loop playsinline>
    <source src="{{ asset('media/space-bg.mp4') }}" type="video/mp4">
</video>
<div class="overlay"></div>

<!-- ============================================================ -->
<!-- SECTION 1: HERO -->
<!-- ============================================================ -->
<div class="section-hero" id="home">
    <p class="subtitle">✦ Eksplorasi Tanpa Batas</p>
    <h1>TATA SURYA <span>INTERAKTIF</span></h1>
    <p class="description">
        Jelajahi planet, ikuti kuis, dan tonton video edukasi<br>
        tentang keajaiban alam semesta.
    </p>

    <div class="btn-group">
        @auth
        <a href="{{ route('planets.index') }}" class="btn-octagon btn-octagon-primary"> Mulai Jelajah</a>
        <a href="{{ route('quiz.index') }}" class="btn-octagon"> Ikuti Kuis</a>
        <a href="{{ route('videos.index') }}" class="btn-octagon">Tonton Reels</a>
        @else
        <a href="{{ route('login') }}" class="btn-octagon btn-octagon-primary"> Mulai Jelajah</a>
        <a href="{{ route('login') }}" class="btn-octagon">Ikuti Kuis</a>
        <a href="{{ route('login') }}" class="btn-octagon"> Tonton Reels</a>
        @endauth
    </div>
</div>

<!-- ============================================================ -->
<!-- SECTION 2: QUOTE + LIKE + 5 QUOTE -->
<!-- ============================================================ -->
<div class="section-quote" id="quote">
    <div class="quote-wrapper">
        <div class="quote-container">
            <div class="quote-icon">"</div>
            <div class="quote-text show" id="quoteText">
                "Masa hidup manusia diukur dalam hitungan dekade, sedangkan masa hidup Matahari ratusan juta kali lebih lama. Dibandingkan dengan sebuah bintang, kita seperti lalat sehari (mayflies), makhluk fana yang cepat berlalu yang menjalani seluruh hidup mereka dalam kurun waktu satu hari saja."
            </div>
            <div class="quote-author" id="quoteAuthor">— Carl Sagan</div>

            <div class="quote-actions">
                <a href="#" class="btn-quote like" id="likeBtn">
                    ❤️ SUKA <span class="like-count" id="likeCount">0</span>
                </a>
                <a href="#" class="btn-quote" id="nextQuoteBtn">➜ KUTIPAN BERIKUTNYA</a>
            </div>
            <div class="quote-counter" id="quoteCounter">1 / 5</div>
        </div>

        <div class="quote-gif">
            <img src="{{ asset('media/astronot.gif') }}" alt="Astronot Animasi">
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- SECTION 3: 9 PLANET SPOILER -->
<!-- ============================================================ -->
<div class="section-planets" id="planets">
    <div class="section-header">
        <h2>☀️ <span>9</span> OBJEK TATA SURYA</h2>
        <p>Fakta singkat yang bikin kamu penasaran</p>
    </div>

    <div class="planets-grid">
        @php
        $planetData = [
            ['name' => 'Matahari', 'icon' => '☀️', 'desc' => 'Bintang terdekat dengan Bumi yang menjadi pusat tata surya. Suhu permukaannya mencapai 5.500°C.', 'fact' => '🔥 99,86% massa tata surya'],
            ['name' => 'Merkurius', 'icon' => '☿', 'desc' => 'Planet terkecil dan terdekat dengan Matahari. Suhu siang 430°C, malam -180°C!', 'fact' => '🔥 Perbedaan suhu ekstrim'],
            ['name' => 'Venus', 'icon' => '♀', 'desc' => 'Planet terpanas dengan suhu 465°C. Arah rotasinya berlawanan dengan planet lain.', 'fact' => '🌡️ Planet terpanas'],
            ['name' => 'Bumi', 'icon' => '🌍', 'desc' => 'Satu-satunya planet yang diketahui memiliki kehidupan. 71% permukaannya tertutup air.', 'fact' => '🌊 Satu-satunya planet berkehidupan'],
            ['name' => 'Mars', 'icon' => '♂', 'desc' => 'Rumah bagi gunung tertinggi di tata surya, Olympus Mons, setinggi 21.9 km.', 'fact' => '🏔️ Gunung tertinggi di tata surya'],
            ['name' => 'Jupiter', 'icon' => '♃', 'desc' => 'Planet terbesar dengan diameter 139.820 km. Bintik Merah Raksasa badai 400 tahun.', 'fact' => '🌀 Badai selama 400 tahun'],
            ['name' => 'Saturnus', 'icon' => '♄', 'desc' => 'Dikenal karena sistem cincinnya yang terdiri dari es dan batu. Lebih ringan dari air!', 'fact' => '💧 Lebih ringan dari air'],
            ['name' => 'Uranus', 'icon' => '♅', 'desc' => 'Rotasi menyamping dengan kemiringan 98°. Berwarna biru kehijauan karena metana.', 'fact' => '🌀 Rotasi menyamping'],
            ['name' => 'Neptunus', 'icon' => '♆', 'desc' => 'Planet terjauh dengan kecepatan angin 2.100 km/jam, tercepat di tata surya.', 'fact' => '💨 Angin tercepat di tata surya'],
        ];
        @endphp

        @foreach($planetData as $p)
        @auth
        <a href="{{ route('planets.index') }}" class="planet-item">
        @else
        <a href="{{ route('login') }}" class="planet-item">
        @endauth
            <span class="planet-icon">{{ $p['icon'] }}</span>
            <div class="planet-name">{{ $p['name'] }} <span>Klik untuk lihat</span></div>
            <div class="planet-desc">{{ $p['desc'] }}</div>
            <span class="planet-fact">{{ $p['fact'] }}</span>
        </a>
        @endforeach
    </div>

    <div class="click-to-login">
        @auth
        <a href="{{ route('planets.index') }}"> Lihat Semua Planet di Ensiklopedia</a>
        @else
         <a href="{{ route('login') }}">Login</a> atau <a href="{{ route('register') }}">Register</a> untuk akses ensiklopedia lengkap!
        @endauth
    </div>
</div>

<!-- ============================================================ -->
<!-- SECTION 4: FOOTER -->
<!-- ============================================================ -->
<div class="section-footer">
    <div class="moon-bg">
        <img src="{{ asset('images/moon-bg.png') }}" alt="Bulan">
    </div>

    <div class="content-wrapper">
        <div class="header">
            <h2> JELAJAH <span>PLANET</span></h2>
        </div>

        <div class="welcome-text">
            <span class="welcome-title"> Selamat datang penjelajah luar angkasa!</span>
            <p>
                AstroVerse adalah model Tata Surya, Langit Malam, dan Luar Angkasa<br>
                secara realtime, dengan posisi objek yang akurat dan banyak fakta menarik.<br>
                Kami harap Anda akan menikmati penjelajahan alam semesta dengan aplikasi kami<br>
                sama seperti kami saat membuatnya :)
            </p>
            <div style="margin-top:1.5rem;">
                @auth
                <a href="{{ route('planets.index') }}" class="btn-octagon btn-octagon-primary" style="display:inline-block;">🌍 Lihat Daftar Planet</a>
                @else
                <a href="{{ route('login') }}" class="btn-octagon btn-octagon-primary" style="display:inline-block;">🌍 Login untuk Jelajah</a>
                @endauth
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer-content">
            <div class="footer-nav">
                <a href="{{ route('home') }}">BERANDA</a>
                @auth
                <a href="{{ route('planets.index') }}">JELAJAH</a>
                <a href="{{ route('quiz.index') }}">KUIS</a>
                <a href="{{ route('videos.index') }}">REELS</a>
                @else
                <a href="{{ route('login') }}">JELAJAH</a>
                <a href="{{ route('login') }}">KUIS</a>
                <a href="{{ route('login') }}">REELS</a>
                @endauth
                <a href="{{ route('login') }}">LOGIN</a>
                <a href="{{ route('register') }}">REGISTER</a>
            </div>

            <div class="footer-brand">
                <div class="brand">✦ <span>ASTRO</span>VERSE</div>
                <div class="credit">DICIPTAKAN DAN DIKEMBANGKAN OLEH <span>INOVE</span></div>
            </div>

            <div class="footer-links">
                <a href="#">HUBUNGI KAMI</a>
                <a href="#">KARAKTERISTIK ORBITAL DAN ROTASI</a>
                <a href="#">RUANG LINGKUP</a>
            </div>

            <div class="footer-contact">
                <span class="email">contact@astroversespace.com</span>
            </div>

            <div class="footer-cookie">
                <span>Situs AstroVerse menggunakan Cookie</span>
                <span class="got-it">Saya Mengerti!</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ================================================================
    // SCROLL REVEAL
    // ================================================================
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.planet-item, .quote-container, .welcome-text').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(40px)';
        el.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
        observer.observe(el);
    });

    // ================================================================
    // QUOTE SYSTEM
    // ================================================================
    const quotes = [
        {
            text: '"Masa hidup manusia diukur dalam hitungan dekade, sedangkan masa hidup Matahari ratusan juta kali lebih lama. Dibandingkan dengan sebuah bintang, kita seperti lalat sehari (mayflies), makhluk fana yang cepat berlalu yang menjalani seluruh hidup mereka dalam kurun waktu satu hari saja."',
            author: '— Carl Sagan'
        },
        {
            text: '"Sesuatu yang luar biasa sedang menunggu untuk diketahui."',
            author: '— Carl Sagan'
        },
        {
            text: '"Kita semua berada di selokan, tetapi beberapa dari kita melihat ke arah bintang-bintang."',
            author: '— Oscar Wilde'
        },
        {
            text: '"Alam semesta ada di dalam diri kita. Kita terbentuk dari materi bintang. Kita adalah sarana bagi alam semesta untuk memahami dirinya sendiri."',
            author: '— Carl Sagan'
        },
        {
            text: '"Melihat bintang-bintang selalu membuatku bermimpi."',
            author: '— Vincent van Gogh'
        }
    ];

    let currentQuoteIndex = 0;
    let likeCount = 0;

    const quoteText = document.getElementById('quoteText');
    const quoteAuthor = document.getElementById('quoteAuthor');
    const quoteCounter = document.getElementById('quoteCounter');
    const likeCountEl = document.getElementById('likeCount');
    const likeBtn = document.getElementById('likeBtn');
    const nextBtn = document.getElementById('nextQuoteBtn');

    function updateQuote(index) {
        const quote = quotes[index];
        quoteText.classList.remove('show');
        quoteText.classList.add('fade');

        setTimeout(() => {
            quoteText.textContent = quote.text;
            quoteAuthor.textContent = quote.author;
            quoteCounter.textContent = `${index + 1} / ${quotes.length}`;
            quoteText.classList.remove('fade');
            quoteText.classList.add('show');
        }, 300);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
            e.preventDefault();
            currentQuoteIndex = (currentQuoteIndex + 1) % quotes.length;
            updateQuote(currentQuoteIndex);
        });
    }

    if (likeBtn) {
        likeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            likeCount++;
            likeCountEl.textContent = likeCount;

            likeBtn.style.transform = 'scale(1.2)';
            setTimeout(() => {
                likeBtn.style.transform = 'scale(1)';
            }, 200);
        });
    }

    console.log(' AstroVerse - Tata Surya Interaktif');
</script>
@endpush
@endsection
@extends('layouts.app')

@section('title', 'Pilih Tingkat - Kuis Astronot')

@section('content')
<style>
    .levels-page {
        min-height: 100vh;
        background: #0a0e1a;
        padding: 7rem 2rem 3rem;
        position: relative;
        overflow: hidden;
    }

    .stars-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .star {
        position: absolute;
        background: #fff;
        border-radius: 50%;
        animation: twinkle var(--duration) ease-in-out infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.2; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    .levels-container {
        position: relative;
        z-index: 1;
        max-width: 1000px;
        margin: 0 auto;
    }

    .levels-header { text-align: center; margin-bottom: 2.5rem; }

    .levels-header h1 {
        font-size: clamp(1.7rem, 3.2vw, 2.6rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
    }

    .levels-header h1 span { color: #4fc3f7; }
    .levels-header h1 i { color: #4fc3f7; font-size: 0.85em; }

    .levels-header p {
        color: #8899bb;
        margin-top: 0.5rem;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
    }

    .levels-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    .level-card {
        background: rgba(10, 20, 40, 0.7);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(79, 195, 247, 0.08);
        border-radius: 24px;
        padding: 2rem 1.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .level-card:hover {
        transform: translateY(-8px);
        border-color: rgba(79, 195, 247, 0.25);
        box-shadow: 0 25px 70px rgba(79, 195, 247, 0.1);
    }

    .level-card.featured {
        border-color: rgba(255, 138, 101, 0.2);
    }

    .level-card.featured:hover {
        border-color: rgba(255, 138, 101, 0.4);
        box-shadow: 0 25px 70px rgba(255, 138, 101, 0.1);
    }

    .level-card .astro-gif {
        width: 88px;
        height: 88px;
        object-fit: contain;
        margin: 0 auto 0.5rem;
        filter: drop-shadow(0 0 20px rgba(79, 195, 247, 0.2));
        animation: floatChar 3s ease-in-out infinite;
    }

    @keyframes floatChar {
        0%, 100% { transform: translateY(0) rotate(-3deg); }
        50% { transform: translateY(-8px) rotate(3deg); }
    }

    .level-card .level-num {
        color: #4fc3f7;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: uppercase;
        margin-bottom: 0.3rem;
    }

    .level-card.featured .level-num { color: #ff8a65; }

    .level-card .level-name {
        color: #fff;
        font-size: 1.3rem;
        font-weight: 800;
        margin-bottom: 1.2rem;
    }

    .level-card .level-info {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
    }

    .level-card .level-info li {
        color: #aab4d0;
        font-size: 0.83rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 10px;
        padding: 0.5rem 0.8rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
    }

    .level-card .level-info li i { color: #4fc3f7; width: 14px; }
    .level-card.featured .level-info li i { color: #ff8a65; }
    .level-card .level-info li strong { color: #fff; }

    .btn-level {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 30px;
        background: linear-gradient(135deg, #4fc3f7, #2196f3);
        color: #04101f;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-level:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(79, 195, 247, 0.3);
        color: #04101f;
    }

    .level-card.featured .btn-level {
        background: linear-gradient(135deg, #ff8a65, #ff5252);
        color: #fff;
    }

    .level-card.featured .btn-level:hover {
        box-shadow: 0 10px 30px rgba(255, 138, 101, 0.3);
        color: #fff;
    }

    @media (max-width: 768px) {
        .levels-page { padding: 6rem 1rem 2rem; }
        .levels-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="stars-bg" id="starsBg"></div>

<div class="levels-page">
    <div class="levels-container">
        <div class="levels-header">
            <h1><i class="fas fa-rocket"></i> KUIS <span>ASTRONOT</span></h1>
            <p>Pilih tingkat kesulitan sebelum memulai petualangan. Setiap kali dimainkan, soalnya selalu diacak!</p>
        </div>

        <div class="levels-grid">
            <!-- TINGKAT 1 -->
            <div class="level-card">
                <img class="astro-gif" src="{{ asset('media/Nice astronaut landing on the moon.gif') }}" alt="Astronot">
                <div class="level-num">Tingkat 1</div>
                <div class="level-name">Penjelajah Pemula</div>
                <ul class="level-info">
                    <li><i class="fas fa-list-ol"></i> <strong>10</strong> Soal Acak</li>
                    <li><i class="fas fa-clock"></i> Tanpa Batas Waktu</li>
                    <li><i class="fas fa-heart"></i> <strong>3</strong> Nyawa</li>
                </ul>
                <a href="{{ route('quiz.play', 1) }}" class="btn-level"><i class="fas fa-play"></i> Mulai Tingkat 1</a>
            </div>

            <!-- TINGKAT 2 -->
            <div class="level-card">
                <img class="astro-gif" src="{{ asset('media/Nice astronaut landing on the moon.gif') }}" alt="Astronot">
                <div class="level-num">Tingkat 2</div>
                <div class="level-name">Kadet Luar Angkasa</div>
                <ul class="level-info">
                    <li><i class="fas fa-list-ol"></i> <strong>15</strong> Soal Acak</li>
                    <li><i class="fas fa-clock"></i> Tanpa Batas Waktu</li>
                    <li><i class="fas fa-heart"></i> <strong>3</strong> Nyawa</li>
                </ul>
                <a href="{{ route('quiz.play', 2) }}" class="btn-level"><i class="fas fa-play"></i> Mulai Tingkat 2</a>
            </div>

            <!-- TINGKAT 3 -->
            <div class="level-card featured">
                <img class="astro-gif" src="{{ asset('media/Nice astronaut landing on the moon.gif') }}" alt="Astronot">
                <div class="level-num">Tingkat 3</div>
                <div class="level-name">Master Antariksa</div>
                <ul class="level-info">
                    <li><i class="fas fa-list-ol"></i> <strong>20</strong> Soal Acak</li>
                    <li><i class="fas fa-clock"></i> <strong>30 Detik</strong> / Soal</li>
                    <li><i class="fas fa-heart"></i> <strong>3</strong> Nyawa</li>
                </ul>
                <a href="{{ route('quiz.play', 3) }}" class="btn-level"><i class="fas fa-play"></i> Mulai Tingkat 3</a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function createStars() {
        const container = document.getElementById('starsBg');
        for (let i = 0; i < 100; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            const size = Math.random() * 3 + 1;
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.setProperty('--duration', (Math.random() * 3 + 2) + 's');
            star.style.animationDelay = (Math.random() * 3) + 's';
            container.appendChild(star);
        }
    })();
</script>
@endpush
@endsectionphp artisan server
@extends('layouts.app')

@section('title', 'Jelajah Planet - AstroVerse')

@section('content')
<style>
    /* ================================================================ */
    /* PLANETS PAGE */
    /* ================================================================ */
    .planets-page {
        min-height: 100vh;
        background: #0a0e1a;
        padding: 7rem 2rem 3rem;
        position: relative;
        overflow: hidden;
    }

    /* ===== BACKGROUND BINTANG KELAP-KELIP ===== */
    .stars-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .stars-bg .star {
        position: absolute;
        background: #fff;
        border-radius: 50%;
        animation: twinkle var(--duration) ease-in-out infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.2; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    .shooting-star {
        position: absolute;
        width: 3px;
        height: 3px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 0 20px 5px rgba(79, 195, 247, 0.3);
        animation: shoot 4s ease-in-out infinite;
    }

    .shooting-star::after {
        content: '';
        position: absolute;
        top: 50%;
        right: 100%;
        width: 100px;
        height: 2px;
        background: linear-gradient(to left, rgba(79, 195, 247, 0.4), transparent);
        transform: translateY(-50%);
    }

    @keyframes shoot {
        0% { transform: translate(0, 0) rotate(-45deg); opacity: 0; }
        10% { opacity: 1; }
        30% { opacity: 1; }
        50% { opacity: 0; transform: translate(-500px, 500px) rotate(-45deg); }
        100% { opacity: 0; }
    }

    /* ===== HEADER ===== */
    .planets-header {
        position: relative;
        z-index: 1;
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .planets-header h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: 2px;
    }

    .planets-header h1 span {
        color: #4fc3f7;
    }

    .planets-header .sub {
        color: #8899bb;
        font-size: clamp(0.85rem, 1vw, 1rem);
        margin-top: 0.3rem;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .planets-header .search-box {
        margin-top: 1.2rem;
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .planets-header .search-box input {
        padding: 0.7rem 1.5rem;
        border-radius: 30px;
        border: 1px solid rgba(79, 195, 247, 0.15);
        background: rgba(255, 255, 255, 0.04);
        color: #fff;
        font-size: 0.85rem;
        min-width: 280px;
        outline: none;
        transition: 0.3s;
    }

    .planets-header .search-box input:focus {
        border-color: #4fc3f7;
        box-shadow: 0 0 30px rgba(79, 195, 247, 0.08);
    }

    .planets-header .search-box input::placeholder {
        color: #445566;
    }

    /* ===== PLANET GRID ===== */
    .planet-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1.8rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* ===== PLANET CARD ===== */
    .planet-card {
        background: rgba(10, 20, 40, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        text-decoration: none;
        color: #fff;
        display: flex;
        flex-direction: column;
        animation: cardFadeIn 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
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

    @keyframes cardFadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .planet-card:hover {
        transform: translateY(-10px) scale(1.01);
        border-color: rgba(79, 195, 247, 0.2);
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.5);
    }

    /* ===== IMAGE SECTION (SETENGAH CARD) ===== */
    .planet-card .planet-image {
        width: 100%;
        padding-top: 56.25%;
        position: relative;
        background: radial-gradient(circle at 30% 30%, rgba(79, 195, 247, 0.05), rgba(10, 14, 26, 0.8));
        overflow: hidden;
        flex-shrink: 0;
    }

    .planet-card .planet-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 0.5rem;
        transition: transform 0.5s ease;
    }

    .planet-card:hover .planet-image img {
        transform: scale(1.05);
    }

    .planet-card .planet-image .planet-icon-overlay {
        position: absolute;
        bottom: 0.5rem;
        right: 0.5rem;
        font-size: 1.5rem;
        opacity: 0.3;
    }

    /* ===== INFO SECTION (SETENGAH CARD) ===== */
    .planet-card .planet-info {
        padding: 1.2rem 1.5rem 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .planet-card .planet-info .planet-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #fff;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .planet-card .planet-info .planet-name-id {
        font-size: 0.8rem;
        color: #667799;
        font-weight: 300;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-top: 0.1rem;
    }

    .planet-card .planet-info .planet-desc {
        font-size: 0.8rem;
        color: #8899bb;
        line-height: 1.6;
        margin-top: 0.5rem;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .planet-card .planet-info .planet-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.8rem;
        padding-top: 0.8rem;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .planet-card .planet-info .planet-meta .type-badge {
        font-size: 0.55rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        padding: 0.2rem 1rem;
        border-radius: 20px;
        background: rgba(79, 195, 247, 0.08);
        color: #4fc3f7;
        border: 1px solid rgba(79, 195, 247, 0.06);
        font-weight: 600;
    }

    .planet-card .planet-info .planet-meta .moons {
        font-size: 0.65rem;
        color: #667799;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .planet-card .planet-info .planet-meta .moons strong {
        color: #4fc3f7;
        font-weight: 600;
    }

    /* ================================================================ */
    /* RESPONSIVE */
    /* ================================================================ */
    @media (max-width: 768px) {
        .planets-page {
            padding: 6rem 1rem 2rem;
        }

        .planet-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.2rem;
        }

        .planets-header .search-box input {
            min-width: 100%;
        }

        .planet-card .planet-info .planet-name {
            font-size: 1rem;
        }

        .planet-card .planet-info .planet-desc {
            font-size: 0.75rem;
        }
    }

    @media (max-width: 400px) {
        .planet-grid {
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
        }

        .planet-card .planet-info {
            padding: 0.8rem 1rem 1rem;
        }

        .planet-card .planet-info .planet-name {
            font-size: 0.8rem;
        }

        .planet-card .planet-info .planet-name-id {
            font-size: 0.6rem;
        }

        .planet-card .planet-info .planet-desc {
            font-size: 0.65rem;
            -webkit-line-clamp: 1;
        }

        .planet-card .planet-info .planet-meta .type-badge {
            font-size: 0.45rem;
            padding: 0.1rem 0.6rem;
        }

        .planet-card .planet-info .planet-meta .moons {
            font-size: 0.5rem;
        }

        .planet-card .planet-image {
            padding-top: 50%;
        }

        .planets-header h1 {
            font-size: 1.5rem;
        }
    }
</style>

<!-- ============================================================ -->
<!-- BACKGROUND BINTANG -->
<!-- ============================================================ -->
<div class="stars-bg" id="starsBg"></div>

<!-- ============================================================ -->
<!-- PLANETS PAGE -->
<!-- ============================================================ -->
<div class="planets-page">
    <div class="planets-header">
        <h1>🌌 JELAJAH <span>PLANET</span></h1>
        <div class="sub">✦ SOLAR SYSTEM ENCYCLOPEDIA ✦</div>
        <div class="search-box">
            <input type="text" id="searchPlanet" placeholder="🔍 Telusuri planet... (Matahari, Bumi, Mars...)">
        </div>
    </div>

    <div class="planet-grid" id="planetGrid">
        @foreach($planets as $planet)
        @php
            // Mapping nama planet ke nama file gambar
            $imageMap = [
                'sun' => 'matahari',
                'mercury' => 'merkurius',
                'venus' => 'venus',
                'earth' => 'bumi',
                'mars' => 'mars',
                'jupiter' => 'jupiter',
                'saturn' => 'saturnus',
                'uranus' => 'uranus',
                'neptune' => 'neptunus',
            ];
            
            $planetName = strtolower($planet->name);
            $imageName = $imageMap[$planetName] ?? $planetName;
            $imagePath = asset('images/' . $imageName . '.png');
            
            // Ikon fallback
            $iconMap = [
                'sun' => '☀️',
                'mercury' => '☿',
                'venus' => '♀',
                'earth' => '🌍',
                'mars' => '♂',
                'jupiter' => '♃',
                'saturn' => '♄',
                'uranus' => '♅',
                'neptune' => '♆',
            ];
            $icon = $iconMap[$planetName] ?? '🪐';

            // Type badge
            $typeMap = [
                'star' => '⭐ BINTANG',
                'rocky' => '🪨 PLANET',
                'gas' => '🌀 PLANET',
                'ice' => '❄️ PLANET',
            ];
            $typeLabel = $typeMap[$planet->type] ?? 'PLANET';
            $typeColor = [
                'star' => '#ffd54f',
                'rocky' => '#81c784',
                'gas' => '#4fc3f7',
                'ice' => '#4dd0e1',
            ];
            $badgeColor = $typeColor[$planet->type] ?? '#4fc3f7';
        @endphp
        <a href="{{ route('planets.show', $planet->id) }}" class="planet-card" data-name="{{ strtolower($planet->name) }}" data-name-id="{{ strtolower($planet->name_id ?? '') }}">
            <div class="planet-image">
                <img src="{{ $imagePath }}" 
                     alt="{{ $planet->name }}" 
                     onerror="this.style.display='none'; this.parentElement.innerHTML='<div style=\'display:flex;align-items:center;justify-content:center;width:100%;height:100%;font-size:4rem;\'>{{ $icon }}</div>'">
                <span class="planet-icon-overlay">{{ $icon }}</span>
            </div>
            <div class="planet-info">
                <div class="planet-name">{{ $planet->name }}</div>
                <div class="planet-name-id">{{ $planet->name_id ?? '' }}</div>
                <div class="planet-desc">{{ $planet->short_description ?? 'Jelajahi planet ini!' }}</div>
                <div class="planet-meta">
                    <span class="type-badge" style="color:{{ $badgeColor }};border-color:{{ $badgeColor }}33;">
                        {{ $typeLabel }}
                    </span>
                    @if($planet->moons_count !== null && $planet->moons_count > 0)
                    <span class="moons">🌙 <strong>{{ $planet->moons_count }}</strong> Bulan</span>
                    @endif
                </div>
            </div>
        </a>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    // ================================================================
    // STARS BACKGROUND
    // ================================================================
    function createStars() {
        const container = document.getElementById('starsBg');
        for (let i = 0; i < 120; i++) {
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

        // Shooting stars
        for (let i = 0; i < 3; i++) {
            const shoot = document.createElement('div');
            shoot.className = 'shooting-star';
            shoot.style.left = (Math.random() * 60 + 20) + '%';
            shoot.style.top = (Math.random() * 40 + 10) + '%';
            shoot.style.animationDelay = (i * 4 + Math.random() * 2) + 's';
            container.appendChild(shoot);
        }
    }
    createStars();

    // ================================================================
    // SEARCH PLANET
    // ================================================================
    const searchInput = document.getElementById('searchPlanet');
    const cards = document.querySelectorAll('.planet-card');

    searchInput.addEventListener('keyup', function() {
        const query = this.value.toLowerCase().trim();

        cards.forEach(card => {
            const name = card.dataset.name || '';
            const nameId = card.dataset.nameId || '';

            if (name.includes(query) || nameId.includes(query)) {
                card.style.display = '';
                card.style.animation = 'cardFadeIn 0.6s ease forwards';
            } else {
                card.style.display = 'none';
            }
        });
    });

    console.log('🌍 AstroVerse - Ensiklopedia Planet');
</script>
@endpush
@endsection
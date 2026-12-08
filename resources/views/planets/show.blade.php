@extends('layouts.app')

@section('title', $planet->name . ' - AstroVerse')

@section('content')
<style>
    .planet-detail {
        min-height: 100vh;
        background: #0a0e1a;
        padding: 7rem 2rem 3rem;
        position: relative;
        overflow: hidden;
    }

    /* ===== BACK BUTTON ===== */
    .planet-detail .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #667799;
        text-decoration: none;
        font-size: 0.8rem;
        transition: 0.3s;
        margin-bottom: 1.5rem;
        letter-spacing: 0.5px;
    }

    .planet-detail .back-btn:hover {
        color: #4fc3f7;
        transform: translateX(-4px);
    }

    /* ===== LAYOUT 2 KOLOM ===== */
    .planet-detail .detail-wrapper {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 2.5rem;
        max-width: 1200px;
        margin: 0 auto;
        align-items: start;
    }

    /* ===== KOLOM KIRI: INFO SINGKAT ===== */
    .planet-detail .left-col {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        position: sticky;
        top: 7rem;
        backdrop-filter: blur(6px);
    }

    .planet-detail .left-col .icon {
        font-size: 4.5rem;
        display: block;
        margin-bottom: 0.5rem;
        animation: floatIcon 4s ease-in-out infinite;
    }

    @keyframes floatIcon {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .planet-detail .left-col .name {
        font-size: 2rem;
        font-weight: 700;
        color: #fff;
    }

    .planet-detail .left-col .name-id {
        font-size: 1rem;
        color: #667799;
        font-weight: 300;
    }

    .planet-detail .left-col .type-badge {
        display: inline-block;
        margin-top: 0.5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 0.3rem 1.5rem;
        border-radius: 20px;
        background: rgba(79, 195, 247, 0.1);
        color: #4fc3f7;
        border: 1px solid rgba(79, 195, 247, 0.15);
    }

    .planet-detail .left-col .quick-info {
        margin-top: 1.5rem;
        text-align: left;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
        padding-top: 1.5rem;
    }

    .planet-detail .left-col .quick-info .info-item {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        font-size: 0.85rem;
    }

    .planet-detail .left-col .quick-info .info-item .label {
        color: #667799;
        font-weight: 400;
    }

    .planet-detail .left-col .quick-info .info-item .value {
        color: #c0c8e0;
        font-weight: 500;
    }

    /* ===== KOLOM KANAN: ENSIKLOPEDIA ===== */
    .planet-detail .right-col {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 16px;
        padding: 2rem;
        backdrop-filter: blur(6px);
    }

    .planet-detail .right-col .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #4fc3f7;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 0.8rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(79, 195, 247, 0.1);
    }

    .planet-detail .right-col .section-title .icon {
        margin-right: 0.5rem;
    }

    .planet-detail .right-col .description {
        color: #b0bcdd;
        font-size: clamp(0.95rem, 1.1vw, 1.05rem);
        line-height: 1.9;
        letter-spacing: 0.3px;
        margin-bottom: 1.5rem;
    }

    .planet-detail .right-col .description strong {
        color: #4fc3f7;
        font-weight: 500;
    }

    /* ===== STRUKTUR ===== */
    .planet-detail .right-col .structure-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-top: 0.5rem;
    }

    .planet-detail .right-col .structure-grid .layer {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 12px;
        padding: 1.2rem 1rem;
        text-align: center;
        transition: 0.3s;
    }

    .planet-detail .right-col .structure-grid .layer:hover {
        background: rgba(79, 195, 247, 0.05);
        border-color: rgba(79, 195, 247, 0.15);
        transform: translateY(-3px);
    }

    .planet-detail .right-col .structure-grid .layer .layer-name {
        font-size: 0.9rem;
        font-weight: 700;
        color: #4fc3f7;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .planet-detail .right-col .structure-grid .layer .layer-desc {
        font-size: 0.75rem;
        color: #8899bb;
        margin-top: 0.3rem;
        line-height: 1.5;
    }

    .planet-detail .right-col .structure-grid .layer .layer-thick {
        font-size: 0.6rem;
        color: #667799;
        margin-top: 0.3rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    /* ===== VISUAL STRUKTUR BAR ===== */
    .planet-detail .right-col .structure-visual {
        margin-top: 1.5rem;
        padding: 1.2rem 1.5rem;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 12px;
        border: 1px solid rgba(79, 195, 247, 0.04);
    }

    .planet-detail .right-col .structure-visual .visual-label {
        font-size: 0.65rem;
        color: #667799;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.8rem;
        text-align: center;
    }

    .planet-detail .right-col .structure-visual .layers-bar {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        max-width: 400px;
        margin: 0 auto;
    }

    .planet-detail .right-col .structure-visual .layers-bar .bar-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .planet-detail .right-col .structure-visual .layers-bar .bar-item .bar-label {
        font-size: 0.6rem;
        color: #8899bb;
        min-width: 70px;
        text-align: right;
        font-weight: 500;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }

    .planet-detail .right-col .structure-visual .layers-bar .bar-item .bar {
        height: 24px;
        border-radius: 6px;
        flex: 1;
        transition: width 0.6s ease;
        position: relative;
        min-width: 20px;
    }

    .planet-detail .right-col .structure-visual .layers-bar .bar-item .bar-percent {
        font-size: 0.6rem;
        color: #667799;
        min-width: 35px;
        text-align: left;
    }

    /* ===== FAKTA MENARIK ===== */
    .planet-detail .right-col .fun-facts {
        margin-top: 1.5rem;
        padding: 1.2rem 1.5rem;
        background: rgba(79, 195, 247, 0.04);
        border-radius: 12px;
        border: 1px solid rgba(79, 195, 247, 0.06);
    }

    .planet-detail .right-col .fun-facts h4 {
        color: #4fc3f7;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 0.8rem;
    }

    .planet-detail .right-col .fun-facts ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .planet-detail .right-col .fun-facts ul li {
        padding: 0.4rem 0;
        color: #b0bcdd;
        font-size: 0.9rem;
        line-height: 1.6;
        border-bottom: 1px solid rgba(79, 195, 247, 0.04);
    }

    .planet-detail .right-col .fun-facts ul li:last-child {
        border-bottom: none;
    }

    .planet-detail .right-col .fun-facts ul li .emoji {
        margin-right: 0.5rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .planet-detail .detail-wrapper {
            grid-template-columns: 1fr 1.2fr;
            gap: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .planet-detail {
            padding: 6rem 1rem 2rem;
        }

        .planet-detail .detail-wrapper {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .planet-detail .left-col {
            position: relative;
            top: 0;
            padding: 1.5rem;
        }

        .planet-detail .left-col .icon {
            font-size: 3.5rem;
        }

        .planet-detail .left-col .name {
            font-size: 1.6rem;
        }

        .planet-detail .right-col {
            padding: 1.5rem;
        }

        .planet-detail .right-col .structure-grid {
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        }
    }

    @media (max-width: 400px) {
        .planet-detail .left-col .quick-info .info-item {
            font-size: 0.75rem;
            flex-direction: column;
            align-items: center;
            gap: 0.1rem;
        }

        .planet-detail .right-col .structure-grid {
            grid-template-columns: 1fr;
        }

        .planet-detail .right-col .structure-visual .layers-bar .bar-item {
            flex-wrap: wrap;
            gap: 0.2rem;
        }

        .planet-detail .right-col .structure-visual .layers-bar .bar-item .bar-label {
            min-width: 100%;
            text-align: center;
            font-size: 0.55rem;
        }

        .planet-detail .right-col .structure-visual .layers-bar .bar-item .bar {
            height: 18px;
        }

        .planet-detail .right-col .fun-facts {
            padding: 1rem;
        }
    }
</style>

<div class="planet-detail">
    <div class="detail-wrapper">
        <!-- BACK BUTTON -->
        <a href="{{ route('planets.index') }}" class="back-btn" style="grid-column: 1 / -1;">
            ⬅ Kembali ke Daftar Planet
        </a>

        <!-- ===== KOLOM KIRI ===== -->
        <div class="left-col">
            <span class="icon">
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
            </span>
            <div class="name">{{ $planet->name }}</div>
            <div class="name-id">{{ $planet->name_id ?? '' }}</div>
            <span class="type-badge">
                @if($planet->type == 'star') ⭐ Bintang
                @elseif($planet->type == 'rocky') 🪨 Planet Berbatu
                @elseif($planet->type == 'gas') 🌀 Raksasa Gas
                @elseif($planet->type == 'ice') ❄️ Planet Es
                @else 🌍 Planet
                @endif
            </span>

            <div class="quick-info">
                @if($planet->equatorial_diameter)
                <div class="info-item">
                    <span class="label">📏 Diameter</span>
                    <span class="value">{{ number_format($planet->equatorial_diameter, 0) }} km</span>
                </div>
                @endif

                @if($planet->distance_from_sun)
                <div class="info-item">
                    <span class="label">🌞 Jarak dari Matahari</span>
                    <span class="value">{{ number_format($planet->distance_from_sun, 2) }} juta km</span>
                </div>
                @endif

                @if($planet->orbital_period)
                <div class="info-item">
                    <span class="label">🌍 Periode Orbit</span>
                    <span class="value">{{ number_format($planet->orbital_period, 0) }} hari</span>
                </div>
                @endif

                @if($planet->rotation_period)
                <div class="info-item">
                    <span class="label">🔄 Periode Rotasi</span>
                    <span class="value">{{ number_format($planet->rotation_period, 0) }} jam</span>
                </div>
                @endif

                @if($planet->surface_temperature)
                <div class="info-item">
                    <span class="label">🌡️ Suhu Rata-rata</span>
                    <span class="value">{{ number_format($planet->surface_temperature, 0) }} °C</span>
                </div>
                @endif

                @if($planet->moons_count !== null)
                <div class="info-item">
                    <span class="label">🌙 Jumlah Bulan</span>
                    <span class="value">{{ $planet->moons_count }}</span>
                </div>
                @endif

                @if($planet->mass)
                <div class="info-item">
                    <span class="label">⚖️ Massa</span>
                    <span class="value">{{ number_format($planet->mass, 2) }} × 10²⁴ kg</span>
                </div>
                @endif
            </div>
        </div>

        <!-- ===== KOLOM KANAN ===== -->
        <div class="right-col">
            <div class="section-title">
                <span class="icon">📖</span> ENSIKLOPEDIA
            </div>
            <div class="description">
                {!! nl2br(e($planet->description ?? 'Deskripsi lengkap tentang planet ini akan segera hadir.')) !!}
            </div>

            <!-- ===== FAKTA MENARIK ===== -->
            @if($planet->fun_fact_1 || $planet->fun_fact_2 || $planet->fun_fact_3)
            <div class="fun-facts">
                <h4>✨ Fakta Menarik</h4>
                <ul>
                    @if($planet->fun_fact_1)
                    <li><span class="emoji">🔹</span> {{ $planet->fun_fact_1 }}</li>
                    @endif
                    @if($planet->fun_fact_2)
                    <li><span class="emoji">🔹</span> {{ $planet->fun_fact_2 }}</li>
                    @endif
                    @if($planet->fun_fact_3)
                    <li><span class="emoji">🔹</span> {{ $planet->fun_fact_3 }}</li>
                    @endif
                </ul>
            </div>
            @endif

            <!-- ===== STRUKTUR ===== -->
            <div class="section-title" style="margin-top:1.5rem;">
                <span class="icon">🏗️</span> STRUKTUR
            </div>

            @php
                // Ambil struktur dari database (JSON) atau fallback
                $structures = [];
                if($planet->structure) {
                    $structures = json_decode($planet->structure, true);
                }

                // Fallback jika struktur kosong
                if(empty($structures)) {
                    if($planet->type == 'gas') {
                        $structures = [
                            ['name' => 'Atmosfer', 'description' => 'Lapisan gas tebal yang mengelilingi planet.', 'thickness' => '~1.000 km'],
                            ['name' => 'Lapisan Hidrogen', 'description' => 'Lapisan dalam yang terdiri dari hidrogen dan helium.', 'thickness' => '~10.000 km'],
                            ['name' => 'Inti', 'description' => 'Inti planet yang sangat padat dan panas.', 'thickness' => '~5.000 km'],
                        ];
                    } elseif($planet->type == 'ice') {
                        $structures = [
                            ['name' => 'Atmosfer', 'description' => 'Lapisan gas tipis di permukaan planet es.', 'thickness' => '~100 km'],
                            ['name' => 'Lapisan Es', 'description' => 'Lapisan es yang sangat tebal dan keras.', 'thickness' => '~2.000 km'],
                            ['name' => 'Inti', 'description' => 'Inti planet yang terdiri dari batu dan logam.', 'thickness' => '~3.000 km'],
                        ];
                    } elseif($planet->name == 'Sun') {
                        $structures = [
                            ['name' => 'Inti', 'description' => 'Tempat terjadinya reaksi fusi nuklir (15 juta °C).', 'thickness' => '~25% radius'],
                            ['name' => 'Zona Radiatif', 'description' => 'Energi merambat melalui radiasi.', 'thickness' => '~45% radius'],
                            ['name' => 'Zona Konvektif', 'description' => 'Energi merambat melalui konveksi.', 'thickness' => '~30% radius'],
                            ['name' => 'Fotosfer', 'description' => 'Permukaan Matahari yang terlihat (5.500 °C).', 'thickness' => '~500 km'],
                        ];
                    } else {
                        $structures = [
                            ['name' => 'Kerak', 'description' => 'Lapisan terluar planet yang padat dan berbatu.', 'thickness' => '~30 km'],
                            ['name' => 'Mantel', 'description' => 'Lapisan di bawah kerak yang sangat panas dan kental.', 'thickness' => '~2.800 km'],
                            ['name' => 'Inti Luar', 'description' => 'Lapisan cair yang terbuat dari logam berat.', 'thickness' => '~2.200 km'],
                            ['name' => 'Inti Dalam', 'description' => 'Inti planet yang sangat padat dan panas.', 'thickness' => '~1.200 km'],
                        ];
                    }
                }
            @endphp

            <div class="structure-grid">
                @foreach($structures as $struktur)
                <div class="layer">
                    <div class="layer-name">{{ $struktur['name'] ?? 'Lapisan' }}</div>
                    <div class="layer-desc">{{ $struktur['description'] ?? 'Deskripsi lapisan' }}</div>
                    @if(isset($struktur['thickness']))
                    <div class="layer-thick">📏 {{ $struktur['thickness'] }}</div>
                    @endif
                </div>
                @endforeach
            </div>

            <!-- ===== VISUAL STRUKTUR ===== -->
            @if(count($structures) > 1)
            <div class="structure-visual">
                <div class="visual-label">⬆ Visualisasi Lapisan (Dari Luar ke Dalam)</div>
                <div class="layers-bar">
                    @php
                        $colors = ['#4fc3f7', '#ffb74d', '#81c784', '#ff8a65', '#ce93d8', '#4dd0e1', '#ffd54f', '#ef5350'];
                        $total = count($structures);
                    @endphp
                    @foreach($structures as $index => $struktur)
                    <div class="bar-item">
                        <span class="bar-label">{{ $struktur['name'] ?? 'Lapisan' }}</span>
                        <div class="bar" style="width: {{ 100 - ($index * (90 / $total)) }}%; background: {{ $colors[$index % count($colors)] }}; height: {{ 28 - ($index * 2) }}px; opacity: {{ 1 - ($index * 0.08) }};"></div>
                        <span class="bar-percent">{{ round(100 - ($index * (90 / $total))) }}%</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
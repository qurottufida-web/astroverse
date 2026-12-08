@extends('layouts.app')

@section('title', 'Reels - AstroVerse')

@section('content')
<style>
    /* ================================================================ */
    /* REELS PAGE */
    /* ================================================================ */
    .reels-page {
        min-height: 100vh;
        background: #0a0e1a;
        padding: 7rem 2rem 3rem;
        position: relative;
        overflow: hidden;
    }

    /* ===== BACKGROUND STARS ===== */
    .reels-page .stars-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .reels-page .stars-bg .star {
        position: absolute;
        background: #fff;
        border-radius: 50%;
        animation: twinkle var(--duration) ease-in-out infinite;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.2; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    /* ===== HEADER ===== */
    .reels-header {
        position: relative;
        z-index: 1;
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .reels-header h1 {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.8rem;
        flex-wrap: wrap;
    }

    .reels-header h1 span {
        color: #4fc3f7;
    }

    .reels-header .sub {
        color: #8899bb;
        font-size: clamp(0.85rem, 1vw, 1rem);
        margin-top: 0.3rem;
        letter-spacing: 2px;
    }

    /* ===== FILTER / DROPDOWN ===== */
    .filter-section {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 2rem;
        padding: 0.8rem 1.5rem;
        background: rgba(10, 20, 40, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(79, 195, 247, 0.06);
        border-radius: 16px;
    }

    .filter-section .filter-label {
        color: #667799;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-section .filter-label i {
        color: #4fc3f7;
    }

    .filter-section .filter-dropdown {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .filter-section .filter-btn {
        padding: 0.4rem 1.2rem;
        border: 1px solid rgba(255, 255, 255, 0.06);
        border-radius: 30px;
        background: rgba(255, 255, 255, 0.02);
        color: #8899bb;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .filter-section .filter-btn:hover {
        background: rgba(79, 195, 247, 0.06);
        color: #fff;
    }

    .filter-section .filter-btn.active {
        background: rgba(79, 195, 247, 0.12);
        border-color: rgba(79, 195, 247, 0.2);
        color: #4fc3f7;
    }

    .filter-section .video-count {
        color: #667799;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .filter-section .video-count strong {
        color: #4fc3f7;
        font-weight: 700;
    }

    /* ===== VIDEO GRID ===== */
    .video-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
        margin-top: 0.5rem;
    }

    /* ===== VIDEO CARD ===== */
    .video-card {
        background: rgba(10, 20, 40, 0.5);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.04);
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        position: relative;
        animation: cardFadeIn 0.6s ease forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .video-card:hover {
        transform: translateY(-8px) scale(1.01);
        border-color: rgba(79, 195, 247, 0.15);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    }

    .video-card:nth-child(1) { animation-delay: 0.05s; }
    .video-card:nth-child(2) { animation-delay: 0.10s; }
    .video-card:nth-child(3) { animation-delay: 0.15s; }
    .video-card:nth-child(4) { animation-delay: 0.20s; }
    .video-card:nth-child(5) { animation-delay: 0.25s; }
    .video-card:nth-child(6) { animation-delay: 0.30s; }

    @keyframes cardFadeIn {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .video-card .thumbnail {
        position: relative;
        width: 100%;
        padding-top: 56.25%; /* 16:9 */
        background: #0a0a0a;
        overflow: hidden;
    }

    .video-card .thumbnail video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .video-card:hover .thumbnail video {
        transform: scale(1.05);
    }

    .video-card .thumbnail .play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .video-card:hover .thumbnail .play-overlay {
        opacity: 1;
    }

    .video-card .thumbnail .play-overlay .play-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(79, 195, 247, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #000;
        transition: transform 0.3s ease;
        box-shadow: 0 0 40px rgba(79, 195, 247, 0.2);
    }

    .video-card:hover .thumbnail .play-overlay .play-icon {
        transform: scale(1.1);
    }

    .video-card .thumbnail .duration {
        position: absolute;
        bottom: 0.5rem;
        right: 0.5rem;
        padding: 0.15rem 0.6rem;
        background: rgba(0, 0, 0, 0.7);
        border-radius: 4px;
        font-size: 0.65rem;
        color: #fff;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    .video-card .video-info {
        padding: 1.2rem 1.2rem 1rem;
    }

    .video-card .video-info .title {
        font-size: 0.95rem;
        font-weight: 600;
        color: #fff;
        line-height: 1.4;
        margin-bottom: 0.3rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .video-card .video-info .meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
        padding-top: 0.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
    }

    .video-card .video-info .meta .category {
        font-size: 0.6rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #4fc3f7;
        background: rgba(79, 195, 247, 0.08);
        padding: 0.15rem 0.8rem;
        border-radius: 20px;
        border: 1px solid rgba(79, 195, 247, 0.06);
    }

    .video-card .video-info .meta .views {
        font-size: 0.6rem;
        color: #667799;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .video-card .video-info .meta .views i {
        color: #4fc3f7;
    }

    /* ===== MODAL / POPUP ===== */
    .video-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.92);
        backdrop-filter: blur(20px);
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        animation: modalFadeIn 0.4s ease;
    }

    .video-modal.show {
        display: flex;
    }

    @keyframes modalFadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .video-modal .modal-content {
        position: relative;
        width: 100%;
        max-width: 900px;
        background: #0a0e1a;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(79, 195, 247, 0.08);
        box-shadow: 0 40px 100px rgba(0, 0, 0, 0.8);
    }

    .video-modal .modal-content .modal-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 10;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: #fff;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .video-modal .modal-content .modal-close:hover {
        background: rgba(255, 50, 50, 0.3);
        border-color: rgba(255, 50, 50, 0.3);
        transform: rotate(90deg);
    }

    .video-modal .modal-content .modal-video-wrap {
        position: relative;
        width: 100%;
        padding-top: 56.25%;
        background: #000;
    }

    .video-modal .modal-content .modal-video-wrap video {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #000;
    }

    .video-modal .modal-content .modal-info {
        padding: 1.5rem 2rem;
    }

    .video-modal .modal-content .modal-info .modal-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #fff;
        margin-bottom: 0.3rem;
    }

    .video-modal .modal-content .modal-info .modal-meta {
        display: flex;
        gap: 1.5rem;
        font-size: 0.8rem;
        color: #667799;
        flex-wrap: wrap;
    }

    .video-modal .modal-content .modal-info .modal-meta span {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .video-modal .modal-content .modal-info .modal-meta i {
        color: #4fc3f7;
    }

    /* ================================================================ */
    /* EMPTY STATE */
    /* ================================================================ */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #667799;
        grid-column: 1 / -1;
    }

    .empty-state .icon {
        font-size: 4rem;
        display: block;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: #8899bb;
        font-weight: 400;
        font-size: 1.2rem;
    }

    .empty-state p {
        font-size: 0.9rem;
        margin-top: 0.3rem;
    }

    /* ================================================================ */
    /* RESPONSIVE */
    /* ================================================================ */
    @media (max-width: 768px) {
        .reels-page {
            padding: 6rem 1rem 2rem;
        }

        .filter-section {
            flex-direction: column;
            align-items: stretch;
            gap: 0.8rem;
            padding: 1rem;
        }

        .filter-section .filter-dropdown {
            justify-content: center;
        }

        .filter-section .filter-btn {
            font-size: 0.6rem;
            padding: 0.3rem 0.8rem;
        }

        .video-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }

        .video-modal .modal-content .modal-info {
            padding: 1rem 1.2rem;
        }

        .video-modal .modal-content .modal-info .modal-title {
            font-size: 0.95rem;
        }

        .video-modal .modal-content .modal-close {
            top: 0.5rem;
            right: 0.5rem;
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 400px) {
        .video-grid {
            grid-template-columns: 1fr 1fr;
            gap: 0.7rem;
        }

        .video-card .video-info {
            padding: 0.8rem;
        }

        .video-card .video-info .title {
            font-size: 0.75rem;
        }

        .video-card .video-info .meta .category {
            font-size: 0.5rem;
            padding: 0.1rem 0.5rem;
        }

        .video-card .video-info .meta .views {
            font-size: 0.5rem;
        }

        .filter-section .filter-btn {
            font-size: 0.5rem;
            padding: 0.2rem 0.6rem;
        }

        .reels-header h1 {
            font-size: 1.5rem;
        }
    }
</style>

<!-- ============================================================ -->
<!-- BACKGROUND STARS -->
<!-- ============================================================ -->
<div class="stars-bg" id="starsBg"></div>

<!-- ============================================================ -->
<!-- REELS PAGE -->
<!-- ============================================================ -->
<div class="reels-page">
    <div class="reels-header">
        <h1>
            🎬 <span>REELS</span> SPACE
        </h1>
        <div class="sub">✦ Tonton video menarik tentang luar angkasa ✦</div>
    </div>

    <!-- ===== FILTER SECTION ===== -->
    <div class="filter-section">
        <div class="filter-label">
            <i class="fas fa-filter"></i> Filter Kategori:
        </div>
        <div class="filter-dropdown" id="filterDropdown">
            <button class="filter-btn active" data-filter="all"> Semua</button>
            <button class="filter-btn" data-filter="planet"> Planet</button>
            <button class="filter-btn" data-filter="moon"> Bulan</button>
            <button class="filter-btn" data-filter="space"> Luar Angkasa</button>
            <button class="filter-btn" data-filter="education"> Edukasi</button>
            <button class="filter-btn" data-filter="fun">🎵 Fun</button>
        </div>
        <div class="video-count">
            <strong id="videoCount">0</strong> video
        </div>
    </div>

    <!-- ===== VIDEO GRID ===== -->
    <div class="video-grid" id="videoGrid">
        @forelse($videos as $video)
        <div class="video-card" data-category="{{ $video->category ?? 'space' }}" data-id="{{ $video->id }}">
            <div class="thumbnail">
                <video muted preload="metadata" playsinline>
<source src="{{ asset($video->video_path ?? 'media/space-bg.mp4') }}" type="video/mp4">                </video>
                <div class="play-overlay">
                    <div class="play-icon">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <span class="duration">{{ $video->duration ?? '02:30' }}</span>
            </div>
            <div class="video-info">
                <div class="title">{{ $video->title }}</div>
                <div class="meta">
                    <span class="category">{{ $video->category ?? 'Luar Angkasa' }}</span>
                    <span class="views">
                        <i class="fas fa-eye"></i> {{ number_format($video->views ?? 0) }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <span class="icon">📹</span>
            <h3>Belum ada video</h3>
            <p>Silakan tambahkan video ke folder <strong>public/videos</strong></p>
        </div>
        @endforelse
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL / POPUP VIDEO -->
<!-- ============================================================ -->
<div class="video-modal" id="videoModal">
    <div class="modal-content">
        <button class="modal-close" id="modalClose">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-video-wrap">
            <video id="modalVideo" controls playsinline>
                <source src="" type="video/mp4">
            </video>
        </div>
        <div class="modal-info">
            <div class="modal-title" id="modalTitle">Judul Video</div>
            <div class="modal-meta">
                <span><i class="fas fa-tag"></i> <span id="modalCategory">Kategori</span></span>
                <span><i class="fas fa-eye"></i> <span id="modalViews">0</span> views</span>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // ================================================================
    // STARS BACKGROUND
    // ================================================================
    function createStars() {
        const container = document.getElementById('starsBg');
        for (let i = 0; i < 80; i++) {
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
    }
    createStars();

    // ================================================================
    // FILTER SYSTEM
    // ================================================================
    const filterBtns = document.querySelectorAll('.filter-btn');
    const videoCards = document.querySelectorAll('.video-card');
    const videoCount = document.getElementById('videoCount');

    function updateVideoCount() {
        const visible = document.querySelectorAll('.video-card:not([style*="display: none"])').length;
        videoCount.textContent = visible;
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active from all
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.filter;

            videoCards.forEach(card => {
                const category = card.dataset.category || 'space';
                if (filter === 'all' || category === filter) {
                    card.style.display = '';
                    card.style.animation = 'cardFadeIn 0.6s ease forwards';
                } else {
                    card.style.display = 'none';
                }
            });

            updateVideoCount();
        });
    });

    // Initial count
    updateVideoCount();

    // ================================================================
    // MODAL / POPUP VIDEO
    // ================================================================
    const modal = document.getElementById('videoModal');
    const modalVideo = document.getElementById('modalVideo');
    const modalTitle = document.getElementById('modalTitle');
    const modalCategory = document.getElementById('modalCategory');
    const modalViews = document.getElementById('modalViews');
    const modalClose = document.getElementById('modalClose');

    videoCards.forEach(card => {
        card.addEventListener('click', function() {
            const video = this.querySelector('video');
            const title = this.querySelector('.title').textContent;
            const category = this.querySelector('.category').textContent;
            const views = this.querySelector('.views').textContent.trim();

            if (video) {
                const src = video.querySelector('source')?.src || video.src;
                modalVideo.querySelector('source').src = src;
                modalVideo.load();
            }

            modalTitle.textContent = title;
            modalCategory.textContent = category;
            modalViews.textContent = views.replace(/[^0-9]/g, '') || '0';

            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Play video when modal opens
            setTimeout(() => {
                modalVideo.play().catch(() => {});
            }, 300);
        });
    });

    // Close modal
    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        modalVideo.pause();
    }

    modalClose.addEventListener('click', closeModal);

    // Click outside video to close
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal();
        }
    });

    // ESC key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

    // ================================================================
    // RESPONSIVE VIDEO LOADING - Prevent auto-play on mobile
    // ================================================================
    document.querySelectorAll('.thumbnail video').forEach(v => {
        v.addEventListener('loadedmetadata', function() {
            this.currentTime = 2; // Show thumbnail at 2 seconds
        });
    });

    console.log('🎬 AstroVerse - Reels Space');
    console.log(`📹 Total video: ${videoCards.length}`);
</script>
@endpush
@endsection
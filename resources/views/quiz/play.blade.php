@extends('layouts.app')

@section('title', 'Kuis Astronot - AstroVerse')

@section('content')
<style>
    /* ================================================================ */
    /* QUIZ PLAY PAGE - VERSION 5.0 (Modal Penjelasan + Icon + Suara Khas) */
    /* ================================================================ */
    .quiz-page {
        min-height: 100vh;
        background: #0a0e1a;
        padding: 7rem 1.5rem 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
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

    .shooting-star {
        position: absolute;
        width: 3px; height: 3px;
        background: #fff;
        border-radius: 50%;
        box-shadow: 0 0 20px 5px rgba(79, 195, 247, 0.3);
        animation: shoot 3s ease-in-out infinite;
    }

    .shooting-star::after {
        content: '';
        position: absolute;
        top: 50%; right: 100%;
        width: 80px; height: 2px;
        background: linear-gradient(to left, rgba(79, 195, 247, 0.4), transparent);
        transform: translateY(-50%);
    }

    @keyframes shoot {
        0% { transform: translate(0, 0) rotate(-45deg); opacity: 0; }
        10% { opacity: 1; }
        30% { opacity: 1; }
        50% { opacity: 0; transform: translate(-400px, 400px) rotate(-45deg); }
        100% { opacity: 0; }
    }

    .quiz-container {
        position: relative;
        z-index: 1;
        max-width: 820px;
        width: 100%;
        margin: 0 auto;
    }

    .quiz-header { text-align: center; margin-bottom: 1.5rem; }

    .quiz-header h1 {
        font-size: clamp(1.6rem, 3.2vw, 2.5rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.7rem;
        flex-wrap: wrap;
    }

    .quiz-header h1 span { color: #4fc3f7; }
    .quiz-header h1 .icon-header { color: #4fc3f7; font-size: 0.85em; }

    .quiz-header .sub-header {
        color: #8899bb;
        font-size: clamp(0.8rem, 1vw, 0.95rem);
        margin-top: 0.2rem;
        letter-spacing: 1.5px;
    }

    .quiz-header .stage-badge {
        display: inline-block;
        margin-top: 0.6rem;
        padding: 0.25rem 1rem;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        border: 1px solid rgba(124, 77, 255, 0.25);
        background: rgba(124, 77, 255, 0.08);
        color: #b388ff;
    }

    .level-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.3rem 1.2rem;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 1rem;
        border: 1px solid rgba(79, 195, 247, 0.2);
        background: rgba(79, 195, 247, 0.05);
        color: #4fc3f7;
    }

    .level-badge .level-icon { font-size: 0.9rem; }

    .progress-bar-wrap {
        width: 100%;
        height: 8px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 10px;
        overflow: hidden;
        margin-bottom: 1.5rem;
        position: relative;
    }

    .progress-bar-wrap .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #4fc3f7, #2196f3, #7c4dff);
        border-radius: 10px;
        transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        width: 0%;
        position: relative;
    }

    .progress-bar-wrap .progress-fill::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    .quiz-card {
        background: rgba(10, 20, 40, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(79, 195, 247, 0.08);
        border-radius: 24px;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        min-height: 420px;
        transition: all 0.3s ease;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    }

    .quiz-card::before {
        content: '';
        position: absolute;
        top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(ellipse at 70% 30%, rgba(79, 195, 247, 0.04), transparent 60%);
        pointer-events: none;
    }

    .quiz-card .card-glow {
        position: absolute;
        top: -100px; right: -100px;
        width: 300px; height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(79, 195, 247, 0.05), transparent 70%);
        pointer-events: none;
    }

    .astronot-char {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 0.8rem 1.2rem;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .astro-gif {
        display: block;
        object-fit: contain;
        filter: drop-shadow(0 0 20px rgba(79, 195, 247, 0.25));
        animation: floatChar 3s ease-in-out infinite;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .astronot-char .astro-gif { width: 52px; height: 52px; }

    @keyframes floatChar {
        0%, 100% { transform: translateY(0) rotate(-3deg); }
        50% { transform: translateY(-8px) rotate(3deg); }
    }

    .astronot-char .speech { font-size: 0.85rem; color: #aab4d0; line-height: 1.5; }
    .astronot-char .speech strong { color: #4fc3f7; }

    .quiz-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .quiz-info .counter {
        color: #667799;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .quiz-info .counter .num { color: #4fc3f7; font-weight: 700; font-size: 1.1rem; }
    .quiz-info .counter .total { color: #667799; }

    .quiz-info .stats { display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; }

    .quiz-info .stats .stat-item {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.8rem;
        color: #8899bb;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.03);
    }

    .quiz-info .stats .stat-item .icon { font-size: 0.85rem; }
    .quiz-info .stats .stat-item .value { color: #fff; font-weight: 700; }
    .quiz-info .stats .stat-item .value.points { color: #ffd54f; }
    .quiz-info .stats .stat-item .value.score { color: #4fc3f7; }

    /* ===== TIMER (Tingkat 3) ===== */
    .stat-item.timer-item {
        border-color: rgba(255, 138, 101, 0.15);
        background: rgba(255, 138, 101, 0.05);
    }

    .stat-item.timer-item .icon { color: #ff8a65; }
    .stat-item.timer-item .value.time { color: #ff8a65; }

    .stat-item.timer-item.danger {
        background: rgba(244, 67, 54, 0.12);
        border-color: rgba(244, 67, 54, 0.3);
        animation: timerPulse 0.6s ease infinite;
    }

    .stat-item.timer-item.danger .icon,
    .stat-item.timer-item.danger .value.time { color: #f44336; }

    @keyframes timerPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.08); }
    }

    /* ===== NYAWA (LIVES) ===== */
    .lives-wrap {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        background: rgba(244, 67, 54, 0.05);
        border: 1px solid rgba(244, 67, 54, 0.1);
    }

    .lives-wrap .heart {
        font-size: 0.95rem;
        color: #f44336;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        filter: drop-shadow(0 0 4px rgba(244, 67, 54, 0.4));
    }

    .lives-wrap .heart.lost {
        color: #454f66;
        filter: none;
        transform: scale(0.85);
    }

    .lives-wrap .heart.pulse { animation: heartPulse 0.5s ease; }

    @keyframes heartPulse {
        0% { transform: scale(1); }
        30% { transform: scale(1.5) rotate(-15deg); }
        60% { transform: scale(0.7) rotate(10deg); }
        100% { transform: scale(0.85); }
    }

    /* ===== MEDIA SOAL (GAMBAR / VIDEO) ===== */
    /* Dibuat "bleed" melewati padding kartu supaya terasa lebih lebar/lega */
    .question-media-wrap {
        display: none;
        width: calc(100% + 5rem);
        margin-left: -2.5rem;
        margin-right: -2.5rem;
        max-height: 320px;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 1.4rem;
        border: 1px solid rgba(79, 195, 247, 0.1);
        background: #000;
        position: relative;
    }

    .question-media-wrap.show { display: block; }

    .question-media { display: block; width: 100%; max-height: 320px; object-fit: contain; background: #000; margin: 0 auto; }
    .question-media-wrap img.question-media { object-fit: cover; }

    .question-text {
        font-size: clamp(1.05rem, 1.5vw, 1.35rem);
        color: #fff;
        font-weight: 600;
        line-height: 1.7;
        margin-bottom: 1.8rem;
        min-height: 70px;
        padding: 0.5rem 1rem;
        border-left: 3px solid rgba(79, 195, 247, 0.2);
        padding-left: 1.2rem;
    }

    .question-text .q-number {
        color: #4fc3f7;
        font-weight: 400;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 3px;
        display: block;
        margin-bottom: 0.5rem;
    }

    .options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; }

    .option-btn {
        padding: 1rem 1.2rem;
        border: 2px solid rgba(255, 255, 255, 0.06);
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.02);
        color: #c0c8e0;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-align: left;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        font-weight: 500;
        position: relative;
        overflow: hidden;
    }

    .option-btn::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(79, 195, 247, 0.05), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .option-btn:hover:not(:disabled)::before { opacity: 1; }

    .option-btn:hover:not(:disabled) {
        background: rgba(79, 195, 247, 0.06);
        border-color: rgba(79, 195, 247, 0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }

    .option-btn .label {
        color: #4fc3f7;
        font-weight: 700;
        font-size: 0.8rem;
        min-width: 28px;
        text-transform: uppercase;
        background: rgba(79, 195, 247, 0.06);
        padding: 0.1rem 0.5rem;
        border-radius: 6px;
        text-align: center;
        flex-shrink: 0;
    }

    .option-btn:disabled { cursor: not-allowed; }

    .option-btn .result-icon { margin-left: auto; font-size: 1rem; flex-shrink: 0; display: none; }

    .option-btn.correct {
        background: rgba(76, 175, 80, 0.15);
        border-color: #4caf50;
        color: #81c784;
        transform: scale(1.02);
        box-shadow: 0 0 30px rgba(76, 175, 80, 0.1);
    }

    .option-btn.correct .label { background: rgba(76, 175, 80, 0.2); color: #81c784; }
    .option-btn.correct .result-icon { display: inline-block; color: #4caf50; }

    .option-btn.wrong {
        background: rgba(244, 67, 54, 0.15);
        border-color: #f44336;
        color: #ef9a9a;
        animation: shake 0.5s ease;
    }

    .option-btn.wrong .label { background: rgba(244, 67, 54, 0.2); color: #ef9a9a; }
    .option-btn.wrong .result-icon { display: inline-block; color: #f44336; }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-10px); }
        40% { transform: translateX(10px); }
        60% { transform: translateX(-6px); }
        80% { transform: translateX(6px); }
    }

    .option-btn.reveal { background: rgba(255, 255, 255, 0.02); border-color: rgba(255, 255, 255, 0.04); opacity: 0.5; }

    /* ================================================================ */
    /* MODAL PENJELASAN JAWABAN (muncul setiap kali dijawab) */
    /* ================================================================ */
    .answer-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(4, 8, 18, 0.72);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 9500;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .answer-modal-overlay.show { display: flex; }

    .answer-modal {
        width: 100%;
        max-width: 460px;
        background: rgba(14, 22, 42, 0.96);
        border-radius: 22px;
        padding: 2rem;
        text-align: center;
        position: relative;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
        animation: modalPop 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    @keyframes modalPop {
        0% { opacity: 0; transform: scale(0.85) translateY(20px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    .answer-modal.is-correct { border-color: rgba(76, 175, 80, 0.35); }
    .answer-modal.is-wrong { border-color: rgba(244, 67, 54, 0.35); }

    .answer-modal-icon {
        width: 64px; height: 64px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.8rem;
    }

    .answer-modal.is-correct .answer-modal-icon { background: rgba(76, 175, 80, 0.15); color: #4caf50; }
    .answer-modal.is-wrong .answer-modal-icon { background: rgba(244, 67, 54, 0.15); color: #f44336; }

    .answer-modal-title { font-size: 1.3rem; font-weight: 800; color: #fff; margin-bottom: 0.3rem; }
    .answer-modal.is-correct .answer-modal-title { color: #81c784; }
    .answer-modal.is-wrong .answer-modal-title { color: #ef9a9a; }

    .answer-modal-points {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 700;
        color: #ffd54f;
        background: rgba(255, 213, 79, 0.1);
        border: 1px solid rgba(255, 213, 79, 0.2);
        padding: 0.2rem 0.9rem;
        border-radius: 20px;
        margin-bottom: 1rem;
    }

    .answer-modal-explanation {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 14px;
        padding: 1rem 1.2rem;
        color: #c0c8e0;
        font-size: 0.9rem;
        line-height: 1.6;
        text-align: left;
        margin-bottom: 1.5rem;
    }

    .answer-modal-explanation .label-correct {
        display: block;
        color: #4fc3f7;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-bottom: 0.4rem;
    }

    .btn-modal-continue {
        width: 100%;
        padding: 0.85rem 1.5rem;
        border: none;
        border-radius: 30px;
        background: linear-gradient(135deg, #4fc3f7, #2196f3);
        color: #04101f;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-modal-continue:hover { transform: translateY(-2px); box-shadow: 0 10px 30px rgba(79, 195, 247, 0.3); }

    .answer-modal.is-wrong .btn-modal-continue {
        background: linear-gradient(135deg, #ef5350, #e53935);
        color: #fff;
    }

    .intro-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: #0a0e1a;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .intro-overlay .intro-bg-stars {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none;
        overflow: hidden;
    }

    .intro-overlay.hide { opacity: 0; transform: scale(1.05); pointer-events: none; }
    .intro-overlay .intro-content { position: relative; z-index: 1; max-width: 480px; }

    .intro-overlay .astro-gif.intro-char {
        width: 150px;
        height: 150px;
        margin: 0 auto 0.5rem;
        animation: floatIntro 3s ease-in-out infinite;
        filter: drop-shadow(0 0 40px rgba(79, 195, 247, 0.25));
    }

    @keyframes floatIntro {
        0%, 100% { transform: translateY(0) rotate(-5deg); }
        50% { transform: translateY(-25px) rotate(5deg); }
    }

    .intro-overlay .intro-title {
        font-size: clamp(2rem, 6vw, 3.6rem);
        font-weight: 800;
        color: #fff;
        letter-spacing: 2px;
        background: linear-gradient(135deg, #fff, #4fc3f7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .intro-overlay .intro-title .star-icon { -webkit-text-fill-color: #4fc3f7; font-size: 0.7em; }

    .intro-overlay .intro-sub {
        color: #8899bb;
        font-size: clamp(0.9rem, 1.5vw, 1.05rem);
        margin-top: 0.3rem;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .intro-overlay .intro-rules {
        margin-top: 2rem;
        display: flex;
        gap: 1.2rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .intro-overlay .intro-rules .rule-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.4rem;
        padding: 0.8rem 1.3rem;
        background: rgba(255, 255, 255, 0.02);
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.04);
        min-width: 90px;
    }

    .intro-overlay .intro-rules .rule-item .rule-icon { font-size: 1.3rem; color: #4fc3f7; }
    .intro-overlay .intro-rules .rule-item .rule-text { color: #aab4d0; font-size: 0.78rem; font-weight: 500; }
    .intro-overlay .intro-rules .rule-item .rule-text strong { color: #4fc3f7; }

    .intro-overlay .btn-start {
        margin-top: 2.5rem;
        padding: 1rem 3rem;
        border: none;
        border-radius: 50px;
        background: linear-gradient(135deg, #4fc3f7, #2196f3, #7c4dff);
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 2.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 0 60px rgba(79, 195, 247, 0.15);
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        gap: 0.7rem;
    }

    .intro-overlay .btn-start:hover {
        transform: scale(1.05);
        box-shadow: 0 0 80px rgba(79, 195, 247, 0.3);
    }

    .intro-overlay .btn-start .btn-glow {
        position: absolute;
        top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1), transparent 60%);
        animation: glowPulse 2s ease-in-out infinite;
    }

    @keyframes glowPulse {
        0%, 100% { opacity: 0.3; transform: scale(0.8); }
        50% { opacity: 1; transform: scale(1.2); }
    }

    #resultContainer { display: none; margin-top: 2rem; animation: resultPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1); }

    @keyframes resultPop {
        0% { opacity: 0; transform: scale(0.9) translateY(30px); }
        100% { opacity: 1; transform: scale(1) translateY(0); }
    }

    .result-card {
        background: rgba(10, 20, 40, 0.7);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(79, 195, 247, 0.08);
        border-radius: 24px;
        padding: 2.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .result-card.game-over { border: 1px solid rgba(244, 67, 54, 0.25); box-shadow: 0 0 60px rgba(244, 67, 54, 0.08); }

    .result-card .astro-gif.result-char {
        width: 110px; height: 110px;
        margin: 0 auto;
        animation: floatChar 3s ease-in-out infinite;
    }

    .result-card.game-over .astro-gif.result-char { filter: grayscale(0.5); }

    .result-card .result-icon-badge {
        width: 56px; height: 56px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.8rem;
        font-size: 1.6rem;
    }

    .result-card:not(.game-over) .result-icon-badge { background: rgba(79, 195, 247, 0.12); color: #4fc3f7; }
    .result-card.game-over .result-icon-badge { background: rgba(244, 67, 54, 0.12); color: #f44336; }

    .result-card .result-title { font-size: 1.8rem; font-weight: 700; color: #fff; margin-top: 0.5rem; }
    .result-card.game-over .result-title { color: #ef9a9a; }

    .result-card .result-level {
        display: inline-block;
        padding: 0.3rem 1.5rem;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin: 1rem auto;
    }

    .result-card .result-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        max-width: 450px;
        margin: 1.5rem auto;
    }

    .result-card .result-stats .stat-box {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 12px;
        padding: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.04);
    }

    .result-card .result-stats .stat-box .stat-label {
        color: #667799;
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.3rem;
    }

    .result-card .result-stats .stat-box .stat-value { font-size: 1.4rem; font-weight: 700; color: #fff; margin-top: 0.2rem; }
    .result-card .result-stats .stat-box .stat-value.gold { color: #ffd54f; }
    .result-card .result-stats .stat-box .stat-value.blue { color: #4fc3f7; }
    .result-card .result-stats .stat-box .stat-value.green { color: #81c784; }
    .result-card .result-stats .stat-box .stat-value.red { color: #ef9a9a; }

    .result-card .result-message {
        color: #8899bb;
        font-size: 0.9rem;
        max-width: 400px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .result-card .result-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .result-card .result-actions .btn-result {
        padding: 0.7rem 1.8rem;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .result-card .result-actions .btn-result:hover { transform: translateY(-3px); }

    .btn-result.primary { background: linear-gradient(135deg, #4fc3f7, #2196f3); color: #04101f; }
    .btn-result.secondary { background: rgba(255, 255, 255, 0.06); color: #fff; border: 1px solid rgba(255, 255, 255, 0.06); }
    .btn-result.purple { background: rgba(124, 77, 255, 0.15); color: #b388ff; border: 1px solid rgba(124, 77, 255, 0.1); }

    .gameover-popup {
        position: fixed;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(20, 5, 10, 0.95);
        backdrop-filter: blur(20px);
        border: 2px solid rgba(244, 67, 54, 0.35);
        border-radius: 24px;
        padding: 2.2rem 3rem;
        text-align: center;
        z-index: 10000;
        animation: popIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: none;
        box-shadow: 0 0 80px rgba(244, 67, 54, 0.15);
        max-width: 90vw;
    }

    @keyframes popIn {
        0% { opacity: 0; transform: translate(-50%, -50%) scale(0.5); }
        100% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
    }

    .gameover-popup .go-icon { font-size: 2.8rem; color: #f44336; animation: shake 0.6s ease infinite; }

    .gameover-popup .go-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #ef9a9a;
        margin: 0.5rem 0;
        letter-spacing: 1.5px;
        text-transform: uppercase;
    }

    .gameover-popup .go-sub { color: #aab4d0; font-size: 0.9rem; }

    @media (max-width: 768px) {
        .quiz-page { padding: 6rem 1rem 2rem; }
        .quiz-card { padding: 1.5rem; }
        .options-grid { grid-template-columns: 1fr; gap: 0.6rem; }
        .option-btn { padding: 0.8rem 1rem; font-size: 0.85rem; }
        .quiz-info { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
        .quiz-info .stats { gap: 0.6rem; }
        .quiz-info .stats .stat-item { padding: 0.2rem 0.6rem; font-size: 0.7rem; }
        .intro-overlay .intro-rules { gap: 0.8rem; }
        .intro-overlay .intro-rules .rule-item { padding: 0.6rem 1rem; min-width: 76px; }
        .result-card { padding: 1.5rem; }
        .result-card .result-stats { grid-template-columns: 1fr 1fr; }
        .astronot-char .astro-gif { width: 42px; height: 42px; }
        .astronot-char .speech { font-size: 0.75rem; }
        .intro-overlay .astro-gif.intro-char { width: 110px; height: 110px; }
        .answer-modal { padding: 1.5rem; }
        .question-media-wrap { width: calc(100% + 3rem); margin-left: -1.5rem; margin-right: -1.5rem; max-height: 220px; }
        .question-media { max-height: 220px; }
    }

    @media (max-width: 400px) {
        .quiz-card { padding: 1rem; }
        .option-btn { padding: 0.6rem 0.8rem; font-size: 0.75rem; }
        .option-btn .label { min-width: 22px; font-size: 0.65rem; }
        .question-text { font-size: 0.95rem; padding-left: 0.8rem; }
        .intro-overlay .astro-gif.intro-char { width: 90px; height: 90px; }
        .intro-overlay .intro-title { font-size: 1.7rem; }
        .result-card .astro-gif.result-char { width: 76px; height: 76px; }
        .result-card .result-title { font-size: 1.4rem; }
        .result-card .result-stats { grid-template-columns: 1fr; }
        .gameover-popup { padding: 1.5rem 1.6rem; margin: 1rem; }
        .question-media-wrap { width: calc(100% + 2rem); margin-left: -1rem; margin-right: -1rem; max-height: 160px; border-radius: 10px; }
        .question-media { max-height: 160px; }
        .answer-modal-icon { width: 52px; height: 52px; font-size: 1.5rem; }
        .answer-modal-title { font-size: 1.1rem; }
    }
</style>

<div class="stars-bg" id="starsBg"></div>

<div class="intro-overlay" id="introOverlay">
    <div class="intro-bg-stars" id="introStars"></div>
    <div class="intro-content">
        <img class="astro-gif intro-char" src="{{ asset('media/Nice astronaut landing on the moon.gif') }}" alt="Astronot">
        <div class="intro-title"><i class="fas fa-rocket star-icon"></i> KUIS ASTRONOT</div>
        <div class="intro-sub">Tingkat {{ $level }}</div>

        <div class="intro-rules">
            <div class="rule-item">
                <span class="rule-icon"><i class="fas fa-list-ol"></i></span>
                <span class="rule-text"><strong>{{ $totalQuestions }}</strong> Pertanyaan</span>
            </div>
            <div class="rule-item">
                <span class="rule-icon"><i class="fas fa-star"></i></span>
                <span class="rule-text"><strong>+10</strong> Poin/benar</span>
            </div>
            <div class="rule-item">
                <span class="rule-icon"><i class="fas fa-heart"></i></span>
                <span class="rule-text"><strong>3</strong> Nyawa</span>
            </div>
            @if($timerSeconds)
            <div class="rule-item">
                <span class="rule-icon"><i class="fas fa-clock"></i></span>
                <span class="rule-text"><strong>{{ $timerSeconds }}</strong> Detik/Soal</span>
            </div>
            @endif
        </div>

        <button class="btn-start" id="btnStartQuiz">
            <span class="btn-glow"></span>
            <i class="fas fa-play"></i> Mulai Petualangan
        </button>
    </div>
</div>

<div class="gameover-popup" id="gameOverPopup">
    <div class="go-icon" id="gameOverIcon"><i class="fas fa-heart-crack"></i></div>
    <div class="go-title" id="gameOverTitle">Nyawa Habis!</div>
    <div class="go-sub" id="gameOverSub">Astronotmu kehabisan oksigen sebelum menyelesaikan misi.</div>
</div>

<!-- MODAL PENJELASAN JAWABAN -->
<div class="answer-modal-overlay" id="answerModalOverlay">
    <div class="answer-modal" id="answerModal">
        <div class="answer-modal-icon" id="answerModalIcon"><i class="fas fa-check"></i></div>
        <div class="answer-modal-title" id="answerModalTitle">Jawaban Benar!</div>
        <div class="answer-modal-points" id="answerModalPoints" style="display:none;">+10 Poin</div>
        <div class="answer-modal-explanation" id="answerModalExplanation" style="display:none;">
            <span class="label-correct"><i class="fas fa-lightbulb"></i> Penjelasan</span>
            <span id="answerModalExplanationText"></span>
        </div>
        <button class="btn-modal-continue" id="btnModalContinue">
            <span id="btnModalContinueText">Lanjut</span> <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</div>

<div class="quiz-page">
    <div class="quiz-container">
        <div class="quiz-header">
            <h1><i class="fas fa-rocket icon-header"></i> KUIS <span>ASTRONOT</span></h1>
            <div class="sub-header">Jelajahi pengetahuan tata surya</div>
            <div class="stage-badge">Tingkat {{ $level }}</div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.8rem;margin-top:1rem;">
            <div class="level-badge">
                <span class="level-icon"><i class="fas fa-trophy"></i></span>
                Level Akun: <span id="levelDisplay">{{ Auth::user()->level ?? 1 }}</span>
            </div>
            <div class="level-badge" style="border-color:rgba(255,215,0,0.2);background:rgba(255,215,0,0.05);color:#ffd54f;">
                <span class="level-icon"><i class="fas fa-star"></i></span>
                Poin: <span id="pointsDisplay">{{ Auth::user()->points ?? 0 }}</span>
            </div>
        </div>

        <div class="progress-bar-wrap"><div class="progress-fill" id="progressFill"></div></div>

        <div class="quiz-card" id="quizCard">
            <div class="card-glow"></div>

            <div class="astronot-char">
                <img class="astro-gif" src="{{ asset('media/Nice astronaut landing on the moon.gif') }}" alt="Astronot">
                <span class="speech" id="charSpeech">Ayo jawab pertanyaan ini dengan <strong>cermat</strong>!</span>
            </div>

            <div class="quiz-info">
                <span class="counter">
                    <i class="fas fa-circle-question" style="color:#4fc3f7;"></i>
                    Soal <span class="num" id="currentNum">1</span>
                    <span class="total">/ {{ $totalQuestions }}</span>
                </span>
                <div class="stats">
                    <span class="stat-item">
                        <span class="icon"><i class="fas fa-star" style="color:#ffd54f;"></i></span>
                        <span class="value points" id="scoreDisplay">{{ Auth::user()->quiz_score ?? 0 }}</span>
                    </span>
                    <span class="stat-item">
                        <span class="icon"><i class="fas fa-circle-check" style="color:#4fc3f7;"></i></span>
                        <span class="value score" id="correctDisplay">0</span>
                    </span>
                    @if($timerSeconds)
                    <span class="stat-item timer-item" id="timerItem">
                        <span class="icon"><i class="fas fa-clock"></i></span>
                        <span class="value time" id="timerValue">{{ $timerSeconds }}</span>
                    </span>
                    @endif
                    <span class="lives-wrap" id="livesWrap">
                        <span class="heart" data-life="1"><i class="fas fa-heart"></i></span>
                        <span class="heart" data-life="2"><i class="fas fa-heart"></i></span>
                        <span class="heart" data-life="3"><i class="fas fa-heart"></i></span>
                    </span>
                </div>
            </div>

            <div class="question-media-wrap" id="questionMediaWrap">
                <div id="questionMedia"></div>
            </div>

            <div class="question-text" id="questionText">
                <span class="q-number" id="qNumber">PERTANYAAN 1</span>
                <span id="questionContent">Memuat soal...</span>
            </div>

            <div class="options-grid" id="optionsContainer"></div>
        </div>

        <div id="resultContainer"></div>
    </div>
</div>

@push('scripts')
<script>
    // ================================================================
    // DATA DARI SERVER
    // ================================================================
    const questions = @json($questions);
    const totalQuestions = {{ $totalQuestions }};
    const currentLevelStage = {{ $level }};
    const timerSeconds = {{ $timerSeconds ?? 'null' }}; // null = tanpa batas waktu
    const MAX_LIVES = 3;

    const replayUrl = "{{ route('quiz.play', $level) }}";
    const levelsUrl = "{{ route('quiz.index') }}";

    // ================================================================
    // STATE
    // ================================================================
    let currentIndex = 0;
    let score = {{ Auth::user()->quiz_score ?? 0 }};
    let points = {{ Auth::user()->points ?? 0 }};
    let answered = false;
    let correctAnswers = 0;
    let isTransitioning = false;
    let lives = MAX_LIVES;
    let isGameOver = false;
    let timerInterval = null;
    let timeLeft = timerSeconds;

    const speechMessages = [
        'Ayo jawab pertanyaan ini dengan <strong>cermat</strong>!',
        'Pikirkan baik-baik sebelum menjawab.',
        'Semangat, kamu pasti bisa!',
        'Teruslah belajar, penjelajah luar angkasa.',
        'Yakin dengan jawabanmu? Ayo pilih.',
        'Ingat kembali materi tentang tata surya.',
        'Gunakan pengetahuanmu sebaik mungkin.',
        'Fokus dan pilih jawaban terbaik.'
    ];

    // ================================================================
    // DOM ELEMENTS
    // ================================================================
    const questionContent = document.getElementById('questionContent');
    const qNumber = document.getElementById('qNumber');
    const optionsContainer = document.getElementById('optionsContainer');
    const pointsDisplay = document.getElementById('pointsDisplay');
    const scoreDisplay = document.getElementById('scoreDisplay');
    const correctDisplay = document.getElementById('correctDisplay');
    const currentNum = document.getElementById('currentNum');
    const progressFill = document.getElementById('progressFill');
    const levelDisplay = document.getElementById('levelDisplay');
    const resultContainer = document.getElementById('resultContainer');
    const quizCard = document.getElementById('quizCard');
    const charSpeech = document.getElementById('charSpeech');
    const questionMediaWrap = document.getElementById('questionMediaWrap');
    const questionMedia = document.getElementById('questionMedia');
    const livesWrap = document.getElementById('livesWrap');
    const timerItem = document.getElementById('timerItem');
    const timerValue = document.getElementById('timerValue');

    const introOverlay = document.getElementById('introOverlay');
    const btnStart = document.getElementById('btnStartQuiz');
    const gameOverPopup = document.getElementById('gameOverPopup');

    const answerModalOverlay = document.getElementById('answerModalOverlay');
    const answerModal = document.getElementById('answerModal');
    const answerModalIcon = document.getElementById('answerModalIcon');
    const answerModalTitle = document.getElementById('answerModalTitle');
    const answerModalPoints = document.getElementById('answerModalPoints');
    const answerModalExplanation = document.getElementById('answerModalExplanation');
    const answerModalExplanationText = document.getElementById('answerModalExplanationText');
    const btnModalContinue = document.getElementById('btnModalContinue');
    const btnModalContinueText = document.getElementById('btnModalContinueText');

    // ================================================================
    // BINTANG BACKGROUND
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
        for (let i = 0; i < 3; i++) {
            const shoot = document.createElement('div');
            shoot.className = 'shooting-star';
            shoot.style.left = (Math.random() * 60 + 20) + '%';
            shoot.style.top = (Math.random() * 40 + 10) + '%';
            shoot.style.animationDelay = (i * 4 + Math.random() * 2) + 's';
            shoot.style.animationDuration = (2 + Math.random() * 2) + 's';
            container.appendChild(shoot);
        }
    }
    createStars();

    function createIntroStars() {
        const container = document.getElementById('introStars');
        for (let i = 0; i < 80; i++) {
            const star = document.createElement('div');
            star.className = 'star';
            const size = Math.random() * 2 + 1;
            star.style.width = size + 'px';
            star.style.height = size + 'px';
            star.style.left = Math.random() * 100 + '%';
            star.style.top = Math.random() * 100 + '%';
            star.style.setProperty('--duration', (Math.random() * 3 + 2) + 's');
            star.style.animationDelay = (Math.random() * 3) + 's';
            container.appendChild(star);
        }
    }
    createIntroStars();

    btnStart.addEventListener('click', function() {
        introOverlay.classList.add('hide');
        setTimeout(() => { introOverlay.style.display = 'none'; }, 800);
        setTimeout(() => { loadQuestion(0); }, 400);
        playSound('start');
    });

    // ================================================================
    // AUDIO — tiap event punya karakter suara sendiri
    // (waveform & pola nada dibedakan supaya mudah dikenali kupingnya)
    // ================================================================
    let audioCtx = null;
    function initAudio() {
        if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }

    function tone(freq, start, duration, type, gainValue) {
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = type;
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.frequency.setValueAtTime(freq, audioCtx.currentTime + start);
        gain.gain.setValueAtTime(gainValue, audioCtx.currentTime + start);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + start + duration);
        osc.start(audioCtx.currentTime + start);
        osc.stop(audioCtx.currentTime + start + duration);
    }

    function playSound(type) {
        try {
            initAudio();
            if (type === 'start') {
                // Nada pendek melengking naik — triangle, terasa ringan
                tone(392, 0, 0.12, 'triangle', 0.25);
                tone(523, 0.1, 0.12, 'triangle', 0.25);
                tone(659, 0.2, 0.25, 'triangle', 0.25);
            } else if (type === 'correct') {
                // Arpeggio mayor naik, sine — ceria & bersih
                tone(659, 0, 0.14, 'sine', 0.25);
                tone(784, 0.1, 0.14, 'sine', 0.25);
                tone(988, 0.2, 0.3, 'sine', 0.25);
            } else if (type === 'wrong') {
                // Dua nada turun, square — terasa "buzz" tegas tanpa ganggu
                tone(311, 0, 0.16, 'square', 0.15);
                tone(233, 0.13, 0.28, 'square', 0.15);
            } else if (type === 'timeout') {
                // Sapuan turun, sawtooth — khas "waktu habis"
                tone(700, 0, 0.1, 'sawtooth', 0.12);
                tone(500, 0.08, 0.1, 'sawtooth', 0.12);
                tone(300, 0.16, 0.25, 'sawtooth', 0.14);
            } else if (type === 'levelup') {
                // Fanfare 4 nada naik, triangle
                [523, 659, 784, 1047].forEach((freq, i) => {
                    tone(freq, i * 0.14, 0.28, 'triangle', 0.2);
                });
            } else if (type === 'gameover') {
                // Progresi turun rendah & panjang, sawtooth — dramatis
                [392, 349, 293, 220].forEach((freq, i) => {
                    tone(freq, i * 0.2, 0.4, 'sawtooth', 0.18);
                });
            } else if (type === 'complete') {
                // Fanfare naik-turun penuh, sine — kesan "selesai dengan sukses"
                [523, 659, 784, 1047, 784, 659, 523].forEach((freq, i) => {
                    tone(freq, i * 0.11, 0.22, 'sine', 0.18);
                });
            }
        } catch (e) { /* silent fail: audio tidak wajib untuk fungsi kuis */ }
    }

    // ================================================================
    // LEVEL AKUN (gamifikasi, beda dari Tingkat kuis)
    // ================================================================
    const LEVELS = [
        { min: 0, name: 'Pemula', icon: 'fa-seedling' },
        { min: 3, name: 'Penjelajah', icon: 'fa-meteor' },
        { min: 6, name: 'Astronot Muda', icon: 'fa-rocket' },
        { min: 10, name: 'Astronot Hebat', icon: 'fa-star' },
        { min: 15, name: 'Ahli Antariksa', icon: 'fa-trophy' },
        { min: 20, name: 'Legenda Luar Angkasa', icon: 'fa-crown' }
    ];

    function getLevel(correctCount) {
        let current = LEVELS[0];
        for (const lvl of LEVELS) if (correctCount >= lvl.min) current = lvl;
        return current;
    }

    let previousLevel = getLevel(correctAnswers);
    let pendingLevelUp = null;

    function checkLevelUp() {
        const newLevel = getLevel(correctAnswers);
        if (newLevel.name !== previousLevel.name && correctAnswers > 0) {
            previousLevel = newLevel;
            const levelNum = LEVELS.findIndex(l => l.name === newLevel.name) + 1;
            pendingLevelUp = { levelNum, levelName: newLevel.name, icon: newLevel.icon };
            updateLevel(levelNum);
            return true;
        }
        return false;
    }

    function updateLevel(newLevel) {
        fetch('{{ route("quiz.update-level") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ level: newLevel })
        }).catch(err => console.error('Error updating level:', err));
    }

    // ================================================================
    // NYAWA
    // ================================================================
    function loseLife() {
        if (lives <= 0) return;
        const hearts = livesWrap.querySelectorAll('.heart');
        const target = hearts[lives - 1];
        lives--;
        if (target) {
            target.classList.add('pulse');
            setTimeout(() => {
                target.classList.remove('pulse');
                target.classList.add('lost');
            }, 250);
        }
        if (lives <= 0) isGameOver = true;
    }

    // ================================================================
    // MEDIA SOAL
    // ================================================================
    function renderQuestionMedia(q) {
        questionMedia.innerHTML = '';
        if (q.video_url) {
            questionMedia.innerHTML = `<video class="question-media" src="${q.video_url}" controls playsinline></video>`;
            questionMediaWrap.classList.add('show');
        } else if (q.image_url) {
            questionMedia.innerHTML = `<img class="question-media" src="${q.image_url}" alt="Gambar soal">`;
            questionMediaWrap.classList.add('show');
        } else {
            questionMediaWrap.classList.remove('show');
        }
    }

    // ================================================================
    // TIMER (khusus Tingkat 3 / kapan pun timerSeconds diisi server)
    // ================================================================
    function startTimer() {
        if (timerSeconds === null || !timerItem) return;
        clearInterval(timerInterval);
        timeLeft = timerSeconds;
        timerItem.classList.remove('danger');
        timerValue.textContent = timeLeft;

        timerInterval = setInterval(() => {
            timeLeft--;
            timerValue.textContent = timeLeft;
            if (timeLeft <= 10) timerItem.classList.add('danger');
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                handleTimeUp();
            }
        }, 1000);
    }

    function stopTimer() {
        clearInterval(timerInterval);
    }

    function handleTimeUp() {
        if (answered || isTransitioning) return;
        answered = true;
        isTransitioning = true;

        const q = questions[currentIndex];

        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.disabled = true;
            if (btn.dataset.value === q.correct_answer) {
                btn.className = 'option-btn correct';
            } else {
                btn.className = 'option-btn reveal';
            }
        });

        loseLife();
        playSound('timeout');
        charSpeech.innerHTML = `Waktu habis. Jawaban yang benar adalah <strong>${q.correct_answer.toUpperCase()}</strong>.`;

        updateScore(false);
        openAnswerModal(false, q, true);
    }

    // ================================================================
    // LOAD QUESTION
    // ================================================================
    function loadQuestion(index) {
        if (index >= totalQuestions) { showResult(); return; }

        isTransitioning = false;
        const q = questions[index];

        questionContent.textContent = q.question;
        qNumber.textContent = `PERTANYAAN ${index + 1}`;
        currentNum.textContent = index + 1;
        progressFill.style.width = ((index) / totalQuestions * 100) + '%';

        renderQuestionMedia(q);

        const msg = speechMessages[Math.floor(Math.random() * speechMessages.length)];
        charSpeech.innerHTML = msg;

        const options = [
            { label: 'A', value: 'a', text: q.option_a },
            { label: 'B', value: 'b', text: q.option_b },
            { label: 'C', value: 'c', text: q.option_c },
            { label: 'D', value: 'd', text: q.option_d }
        ];

        optionsContainer.innerHTML = '';
        options.forEach((opt, i) => {
            const btn = document.createElement('button');
            btn.className = 'option-btn';
            btn.dataset.value = opt.value;
            btn.innerHTML = `<span class="label">${opt.label}</span> <span class="opt-text">${opt.text}</span> <i class="fas result-icon"></i>`;
            btn.addEventListener('click', () => selectAnswer(opt.value, btn));
            btn.dataset.key = i + 1;
            optionsContainer.appendChild(btn);
        });

        answered = false;

        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.disabled = false;
            btn.className = 'option-btn';
        });

        quizCard.style.animation = 'none';
        setTimeout(() => {
            quizCard.style.animation = 'feedbackPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1)';
        }, 10);

        startTimer();
    }

    // ================================================================
    // SELECT ANSWER
    // ================================================================
    function selectAnswer(value, selectedBtn) {
        if (answered || isTransitioning) return;
        answered = true;
        isTransitioning = true;
        stopTimer();

        const q = questions[currentIndex];
        const isCorrect = value === q.correct_answer;

        document.querySelectorAll('.option-btn').forEach(btn => {
            btn.disabled = true;
            const icon = btn.querySelector('.result-icon');
            if (btn.dataset.value === q.correct_answer) {
                btn.className = 'option-btn correct';
                if (icon) icon.className = 'fas fa-check result-icon';
            } else if (btn.dataset.value === value && !isCorrect) {
                btn.className = 'option-btn wrong';
                if (icon) icon.className = 'fas fa-xmark result-icon';
            } else {
                btn.className = 'option-btn reveal';
            }
        });

        if (isCorrect) {
            points += 10;
            score += 1;
            correctAnswers++;
            correctDisplay.textContent = correctAnswers;
            playSound('correct');
            charSpeech.innerHTML = '<strong>Tepat sekali!</strong> Jawabanmu benar.';
        } else {
            playSound('wrong');
            charSpeech.innerHTML = `Jawaban yang benar adalah <strong>${q.correct_answer.toUpperCase()}</strong>. Jangan menyerah!`;
            loseLife();
        }

        if (isCorrect) checkLevelUp();

        updateScore(isCorrect);
        openAnswerModal(isCorrect, q, false);
    }

    // ================================================================
    // MODAL PENJELASAN JAWABAN
    // ================================================================
    function openAnswerModal(isCorrect, q, wasTimeout) {
        answerModal.className = 'answer-modal ' + (isCorrect ? 'is-correct' : 'is-wrong');
        pointsDisplay.textContent = points;
        scoreDisplay.textContent = score;

        if (isCorrect) {
            answerModalIcon.innerHTML = '<i class="fas fa-check"></i>';
            answerModalTitle.textContent = 'Jawaban Benar!';
            answerModalPoints.style.display = 'inline-block';
            answerModalPoints.textContent = '+10 Poin';
            answerModalExplanation.style.display = 'none';
        } else {
            answerModalIcon.innerHTML = wasTimeout ? '<i class="fas fa-hourglass-end"></i>' : '<i class="fas fa-xmark"></i>';
            answerModalTitle.textContent = wasTimeout ? 'Waktu Habis!' : 'Jawaban Kurang Tepat';
            answerModalPoints.style.display = 'none';
            answerModalExplanation.style.display = 'block';
            answerModalExplanationText.textContent = q.explanation || `Jawaban yang benar adalah opsi ${q.correct_answer.toUpperCase()}.`;
        }

        btnModalContinueText.textContent = isGameOver ? 'Lihat Hasil' : 'Lanjut';
        answerModalOverlay.classList.add('show');
    }

    function closeAnswerModal() {
        answerModalOverlay.classList.remove('show');
    }

    btnModalContinue.addEventListener('click', () => {
        closeAnswerModal();

        if (isGameOver) {
            showGameOver();
            return;
        }

        if (pendingLevelUp) {
            const lvl = pendingLevelUp;
            pendingLevelUp = null;
            playSound('levelup');
            levelDisplay.textContent = lvl.levelNum;
        }

        currentIndex++;
        if (currentIndex < totalQuestions) {
            loadQuestion(currentIndex);
        } else {
            showResult();
        }
    });

    // ================================================================
    // KEYBOARD SUPPORT
    // ================================================================
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && answerModalOverlay.classList.contains('show')) {
            btnModalContinue.click();
            return;
        }
        const num = parseInt(e.key);
        if (num >= 1 && num <= 4 && !answered) {
            const btns = document.querySelectorAll('.option-btn:not(:disabled)');
            if (btns[num - 1]) btns[num - 1].click();
        }
    });

    // ================================================================
    // UPDATE SCORE
    // ================================================================
    function updateScore(isCorrect) {
        fetch('{{ route("quiz.answer") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({
                quiz_id: questions[currentIndex].id,
                answer: isCorrect ? questions[currentIndex].correct_answer : 'wrong'
            })
        })
        .then(response => response.json())
        .then(data => {
            points = data.points;
            score = data.score;
            pointsDisplay.textContent = points;
            scoreDisplay.textContent = score;
        })
        .catch(err => console.error('Error:', err));
    }

    // ================================================================
    // GAME OVER (nyawa habis)
    // ================================================================
    function showGameOver() {
        gameOverPopup.style.display = 'block';
        playSound('gameover');
        setTimeout(() => {
            gameOverPopup.style.display = 'none';
            renderFinalCard(true);
        }, 1700);
    }

    function showResult() {
        stopTimer();
        playSound('complete');
        renderFinalCard(false);
    }

    function renderFinalCard(isGameOverFlow) {
        stopTimer();
        progressFill.style.width = '100%';
        document.getElementById('quizCard').style.display = 'none';
        resultContainer.style.display = 'block';

        const percentage = Math.round((correctAnswers / totalQuestions) * 100);
        const userLevel = getLevel(correctAnswers);
        const levelNum = LEVELS.findIndex(l => l.name === userLevel.name) + 1;
        const astroGif = "{{ asset('media/Nice astronaut landing on the moon.gif') }}";

        let color;
        if (percentage >= 80) color = '#4fc3f7';
        else if (percentage >= 60) color = '#ffd54f';
        else if (percentage >= 40) color = '#81c784';
        else color = '#ff8a65';

        const title = isGameOverFlow ? 'Misi Berakhir' : 'Kuis Selesai!';
        const badgeIcon = isGameOverFlow ? 'fa-heart-crack' : 'fa-flag-checkered';
        const message = isGameOverFlow
            ? `Nyawamu habis di Tingkat ${currentLevelStage} sebelum menyelesaikan semua soal. Coba lagi, penjelajah!`
            : (percentage >= 80 ? 'Luar biasa! Kamu benar-benar ahli tata surya.' :
               percentage >= 60 ? 'Bagus sekali! Terus belajar dan eksplorasi.' :
               percentage >= 40 ? 'Kamu sudah mulai bagus, jangan menyerah!' :
               'Terus berlatih ya, kamu pasti bisa lebih baik lagi.');

        resultContainer.innerHTML = `
            <div class="result-card ${isGameOverFlow ? 'game-over' : ''}">
                <div class="result-icon-badge"><i class="fas ${badgeIcon}"></i></div>
                <img class="astro-gif result-char" src="${astroGif}" alt="Astronot">
                <div class="result-title">${title}</div>
                ${!isGameOverFlow ? `
                <div class="result-level" style="background:rgba(79,195,247,0.1);color:${color};border:1px solid ${color}33;">
                    <i class="fas ${userLevel.icon}"></i> ${userLevel.name} - Level ${levelNum}
                </div>` : `
                <div class="result-level" style="background:rgba(244,67,54,0.08);color:#ef9a9a;border:1px solid rgba(244,67,54,0.2);">
                    Tingkat ${currentLevelStage}
                </div>`}
                <div class="result-stats">
                    <div class="stat-box">
                        <div class="stat-label"><i class="fas fa-circle-check"></i> Jawaban Benar</div>
                        <div class="stat-value gold">${correctAnswers}/${totalQuestions}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label"><i class="fas fa-star"></i> Total Poin</div>
                        <div class="stat-value blue">${points}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">${isGameOverFlow ? '<i class="fas fa-heart-crack"></i> Nyawa' : '<i class="fas fa-percent"></i> Persentase'}</div>
                        <div class="stat-value ${isGameOverFlow ? 'red' : 'green'}">${isGameOverFlow ? '0/3' : percentage + '%'}</div>
                    </div>
                </div>
                <div class="result-message">${message}</div>
                <div class="result-actions">
                    <a href="${replayUrl}" class="btn-result primary"><i class="fas fa-rotate-right"></i> ${isGameOverFlow ? 'Coba Lagi' : 'Main Lagi'}</a>
                    <a href="${levelsUrl}" class="btn-result secondary"><i class="fas fa-layer-group"></i> Ganti Tingkat</a>
                    <a href="{{ route('home') }}" class="btn-result purple"><i class="fas fa-house"></i> Home</a>
                </div>
            </div>
        `;

        resultContainer.style.animation = 'resultPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1)';
    }

    // ================================================================
    // INIT
    // ================================================================
    console.log('AstroVerse - Kuis Astronot v5.0 (Modal Penjelasan + Suara Khas)');
    console.log(`Tingkat ${currentLevelStage} — ${totalQuestions} soal — timer: ${timerSeconds ?? 'tanpa batas'}`);
</script>
@endpush
@endsection
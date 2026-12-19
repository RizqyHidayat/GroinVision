@extends('layouts.app')

@section('title', 'GroinVision — Intelligent Coastal Infrastructure Inspection')

@section('content')
@php
    /*
     * =========================================================================
     * KONFIGURASI ASET MEDIA LOKAL & IDENTITAS AKADEMIK (OPSIONAL)
     * - Jika Anda menaruh video drone laut/groin di folder public/videos/
     *   atau gambar aerial di public/images/, sistem otomatis menampilkannya.
     * - Isi nama universitas / program studi / path logo kampus di bawah ini
     *   (atau lewat file .env) tanpa perlu mengubah struktur HTML.
     * =========================================================================
     */
    $videoCandidates = [
        'videos/groin-aerial.mp4',
        'videos/ocean-aerial.mp4',
        'videos/ocean.mp4',
        'videos/hero.mp4',
    ];
    $imageCandidates = [
        'images/groin-aerial.webp',
        'images/groin-aerial.jpg',
        'images/groin-aerial.png',
        'images/ocean-hero.jpg',
    ];

    $localHeroVideo = null;
    foreach ($videoCandidates as $candidate) {
        if (file_exists(public_path($candidate))) {
            $localHeroVideo = asset($candidate);
            break;
        }
    }

    $localHeroImage = null;
    if (!$localHeroVideo) {
        foreach ($imageCandidates as $candidate) {
            if (file_exists(public_path($candidate))) {
                $localHeroImage = asset($candidate);
                break;
            }
        }
    }

    $academicIdentity = [
        'logo'       => env('GROIN_INSTITUTION_LOGO', ''), // Contoh: 'images/logo-universitas.png'
        'university' => env('GROIN_UNIVERSITY_NAME', ''),  // Contoh: 'Nama Universitas'
        'program'    => env('GROIN_STUDY_PROGRAM', ''),    // Contoh: 'Program Studi Teknik Sipil / Teknik Kelautan'
        'research'   => env('GROIN_RESEARCH_TITLE', 'Coastal Infrastructure AI Research — YOLOv11s & LLM'),
        'year'       => env('GROIN_DEV_YEAR', '2026'),
    ];

    $hasInstitutionLogo = !empty($academicIdentity['logo']) && file_exists(public_path($academicIdentity['logo']));

    $brandLogoCandidates = ['images/groinvision-logo.svg', 'images/groinvision-logo.png', 'images/logo.svg', 'images/logo.png'];
    $customBrandLogo = null;
    foreach ($brandLogoCandidates as $candidate) {
        if (file_exists(public_path($candidate))) {
            $customBrandLogo = asset($candidate);
            break;
        }
    }
@endphp

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .gv-home {
        --gvh-abyss: #020814;
        --gvh-deep: #051327;
        --gvh-navy: #092342;
        --gvh-electric: #0ea5e9;
        --gvh-cobalt: #0284c7;
        --gvh-cyan: #38bdf8;
        --gvh-aqua: #5eead4;
        --gvh-ice: #e0f2fe;
        --gvh-text: #f8fafc;
        --gvh-muted: #94a3b8;
        --gvh-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --gvh-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        --spot-x: 50%;
        --spot-y: 44%;
        --px-x: 0px;
        --px-y: 0px;

        position: relative;
        min-height: 100vh;
        min-height: 100svh;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: center;
        padding: clamp(5.5rem, 11vh, 7.5rem) 1.5rem clamp(1.35rem, 3.2vh, 2.25rem);
        background-color: var(--gvh-abyss);
        color: var(--gvh-text);
        font-family: var(--gvh-sans);
        overflow: hidden;
        isolation: isolate;
        transition: opacity 240ms ease, transform 260ms ease;
    }

    .gv-home.is-leaving {
        opacity: 0;
        transform: scale(0.992);
    }

    /* ========== KEYFRAME CHOREOGRAPHY ========== */
    @keyframes gvhBgReveal {
        from { opacity: 0; transform: scale(1.045); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes gvhLogoEnter {
        from { opacity: 0; transform: scale(0.84) translateY(12px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    @keyframes gvhLogoFloat {
        0%, 100% { transform: translate3d(0, 0, 0); }
        50% { transform: translate3d(0, -6px, 0); }
    }

    @keyframes gvhAuraBreath {
        0%, 100% { opacity: 0.42; transform: scale(1); }
        50% { opacity: 0.78; transform: scale(1.12); }
    }

    @keyframes gvhStaggerFade {
        from { opacity: 0; transform: translate3d(0, 14px, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes gvhMaskRise {
        from { opacity: 0; transform: translate3d(0, 102%, 0); }
        to { opacity: 1; transform: translate3d(0, 0, 0); }
    }

    @keyframes gvhVisionFlow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes gvhWaveDrift {
        0%, 100% { transform: translate3d(0, 0, 0); }
        50% { transform: translate3d(-2.5%, 4px, 0); }
    }

    @keyframes gvhContourDash {
        from { stroke-dashoffset: 0; }
        to { stroke-dashoffset: -160; }
    }

    @keyframes gvhParticleRise {
        0% { transform: translate3d(0, 18px, 0) scale(0.8); opacity: 0; }
        25% { opacity: var(--p-alpha, 0.45); }
        75% { opacity: var(--p-alpha, 0.45); }
        100% { transform: translate3d(var(--p-drift, 16px), -68px, 0) scale(1.1); opacity: 0; }
    }

    /* ========== CINEMATIC OCEAN & AERIAL BACKGROUND ========== */
    .gvh-backdrop {
        position: absolute;
        inset: 0;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
        animation: gvhBgReveal 1.1s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .gvh-media-layer {
        position: absolute;
        inset: -3%;
        width: 106%;
        height: 106%;
        object-fit: cover;
        filter: saturate(1.08) contrast(1.05) brightness(0.52);
        transform: translate3d(calc(var(--px-x) * -0.5), calc(var(--px-y) * -0.5), 0);
        will-change: transform;
    }

    /* Deep Ocean Depth Base */
    .gvh-ocean-base {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(110% 80% at 50% 16%, rgba(14, 165, 233, 0.19) 0%, rgba(9, 35, 66, 0.45) 42%, rgba(2, 8, 20, 0.96) 100%),
            linear-gradient(180deg, #030b1a 0%, #061830 48%, #020814 100%);
    }

    .gvh-ocean-base.has-media {
        background:
            radial-gradient(95% 75% at 50% 36%, rgba(5, 19, 39, 0.56) 0%, rgba(2, 8, 20, 0.9) 100%),
            linear-gradient(180deg, rgba(2, 8, 20, 0.72) 0%, rgba(5, 19, 39, 0.45) 50%, rgba(2, 8, 20, 0.92) 100%);
    }

    /* Subtle Telemetry Survey Grid */
    .gvh-survey-grid {
        position: absolute;
        inset: -4%;
        background-image:
            linear-gradient(to right, rgba(56, 189, 248, 0.045) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(56, 189, 248, 0.045) 1px, transparent 1px);
        background-size: 64px 64px;
        mask-image: radial-gradient(ellipse 68% 60% at 50% 48%, #000 20%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 68% 60% at 50% 48%, #000 20%, transparent 100%);
        transform: translate3d(calc(var(--px-x) * 0.45), calc(var(--px-y) * 0.45), 0);
        will-change: transform;
    }

    /* Aerial Bathymetry & Coastal Groin Vector Layer */
    .gvh-aerial-svg-wrap {
        position: absolute;
        inset: -3%;
        display: flex;
        align-items: center;
        justify-content: center;
        transform: translate3d(var(--px-x), var(--px-y), 0);
        will-change: transform;
    }

    .gvh-aerial-svg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.78;
    }

    .gvh-refraction-line {
        stroke-dasharray: 18 14;
        animation: gvhContourDash 16s linear infinite;
    }

    /* Ambient Breathing AI Glow & Mouse-Follow Spotlight */
    .gvh-ambient-glow {
        position: absolute;
        width: min(760px, 86vw);
        height: min(460px, 56vh);
        left: 50%;
        top: 45%;
        translate: -50% -50%;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.16) 0%, rgba(45, 212, 191, 0.06) 45%, transparent 72%);
        filter: blur(48px);
        animation: gvhAuraBreath 7s ease-in-out infinite;
    }

    .gvh-spotlight {
        position: absolute;
        inset: 0;
        background: radial-gradient(560px circle at var(--spot-x) var(--spot-y), rgba(56, 189, 248, 0.11), transparent 70%);
        transition: opacity 300ms ease;
    }

    /* Animated Ocean Wave Lines at Horizon/Bottom */
    .gvh-waves-horizon {
        position: absolute;
        left: -4%;
        right: -4%;
        bottom: 0;
        height: clamp(130px, 22vh, 230px);
        opacity: 0.72;
    }

    .gvh-waves-horizon svg {
        width: 108%;
        height: 100%;
        display: block;
        animation: gvhWaveDrift 11s ease-in-out infinite;
    }

    /* Limited Floating Digital Particles */
    .gvh-particles {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .gvh-particle {
        position: absolute;
        width: var(--p-size, 3px);
        height: var(--p-size, 3px);
        left: var(--p-x, 50%);
        top: var(--p-y, 65%);
        border-radius: 50%;
        background: var(--p-color, #7dd3fc);
        box-shadow: 0 0 10px var(--p-color, #38bdf8);
        opacity: 0;
        animation: gvhParticleRise var(--p-dur, 9s) ease-in-out var(--p-delay, 0s) infinite;
    }

    /* Dark Vignette Guard for Maximum Text Readability */
    .gvh-vignette {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 62% 54% at 50% 47%, rgba(2, 8, 20, 0.34) 0%, rgba(2, 8, 20, 0.76) 100%),
            linear-gradient(180deg, rgba(2, 8, 20, 0.55) 0%, transparent 24%, transparent 76%, rgba(2, 8, 20, 0.85) 100%);
    }

    /* ========== CENTERED HERO COMPOSITION ========== */
    .gvh-spacer-top {
        height: 0.25rem;
        flex-shrink: 0;
    }

    .gvh-stage {
        position: relative;
        z-index: 2;
        max-width: 880px;
        width: 100%;
        margin: auto;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* 1. Brand Emblem / Logo */
    .gvh-logo-shell {
        position: relative;
        margin-bottom: clamp(1.15rem, 2.4vh, 1.65rem);
        animation: gvhLogoEnter 680ms cubic-bezier(0.16, 1, 0.3, 1) 100ms both;
    }

    .gvh-logo-halo {
        position: absolute;
        inset: -14px;
        border-radius: 26px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.38) 0%, rgba(14, 165, 233, 0) 72%);
        filter: blur(10px);
        animation: gvhAuraBreath 4.8s ease-in-out infinite;
        pointer-events: none;
    }

    .gvh-logo-badge {
        position: relative;
        width: clamp(58px, 6.4vw, 68px);
        height: clamp(58px, 6.4vw, 68px);
        border-radius: 18px;
        background: linear-gradient(145deg, rgba(14, 165, 233, 0.24) 0%, rgba(5, 19, 39, 0.86) 100%);
        border: 1px solid rgba(125, 211, 252, 0.42);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.22),
            0 16px 36px -10px rgba(2, 8, 20, 0.8),
            0 0 24px -6px rgba(14, 165, 233, 0.45);
        backdrop-filter: blur(12px);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #f8fafc;
        animation: gvhLogoFloat 5.6s ease-in-out 800ms infinite;
    }

    .gvh-logo-badge img {
        width: 64%;
        height: 64%;
        object-fit: contain;
    }

    /* 2. Eyebrow Text (Staggered Reveal) */
    .gvh-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.6rem;
        margin-bottom: clamp(0.8rem, 1.8vh, 1.15rem);
        font-family: var(--gvh-mono);
        font-size: clamp(0.66rem, 1.05vw, 0.79rem);
        font-weight: 600;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #bae6fd;
    }

    .gvh-eyebrow-line {
        width: 26px;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(125, 211, 252, 0.65));
        animation: gvhStaggerFade 540ms cubic-bezier(0.22, 1, 0.36, 1) 200ms both;
    }

    .gvh-eyebrow-line.is-right {
        background: linear-gradient(90deg, rgba(125, 211, 252, 0.65), transparent);
    }

    .gvh-eyebrow-part {
        display: inline-block;
        animation: gvhStaggerFade 540ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .gvh-eyebrow-part.p1 { animation-delay: 220ms; }
    .gvh-eyebrow-part.p2 { color: var(--gvh-cyan); animation-delay: 290ms; letter-spacing: 0; }
    .gvh-eyebrow-part.p3 { animation-delay: 360ms; }

    /* 3. Main Display Title: GroinVision */
    .gvh-title-mask {
        overflow: hidden;
        padding: 0.06em 0.12em 0.14em;
        margin: -0.06em 0 clamp(0.55rem, 1.4vh, 0.9rem);
    }

    .gvh-title {
        margin: 0;
        font-size: clamp(3.15rem, 8.2vw, 6.6rem);
        font-weight: 800;
        line-height: 1.02;
        letter-spacing: -0.042em;
        color: #ffffff;
        text-shadow: 0 12px 42px rgba(2, 8, 20, 0.55);
        animation: gvhMaskRise 760ms cubic-bezier(0.16, 1, 0.3, 1) 340ms both;
    }

    .gvh-title-vision {
        background: linear-gradient(110deg, #38bdf8 0%, #bae6fd 32%, #5eead4 64%, #0ea5e9 100%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: gvhVisionFlow 8s ease-in-out infinite;
    }

    /* 4. Tagline */
    .gvh-tagline {
        margin: 0 0 clamp(0.65rem, 1.5vh, 0.95rem);
        font-size: clamp(1.05rem, 1.95vw, 1.42rem);
        font-weight: 600;
        letter-spacing: -0.012em;
        color: var(--gvh-ice);
        animation: gvhStaggerFade 620ms cubic-bezier(0.22, 1, 0.36, 1) 480ms both;
    }

    /* 5. Short Description (Max 2 Lines on Desktop) */
    .gvh-desc {
        margin: 0 auto clamp(1.75rem, 3.8vh, 2.45rem);
        max-width: 54ch;
        font-size: clamp(0.92rem, 1.15vw, 1.04rem);
        line-height: 1.62;
        color: #94a3b8;
        text-wrap: balance;
        animation: gvhStaggerFade 620ms cubic-bezier(0.22, 1, 0.36, 1) 580ms both;
    }

    /* 6. Navigation CTA Buttons */
    .gvh-cta-group {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.95rem;
        animation: gvhStaggerFade 640ms cubic-bezier(0.22, 1, 0.36, 1) 680ms both;
    }

    .gvh-btn {
        --mag-x: 0px;
        --mag-y: 0px;
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.62rem;
        padding: 0.92rem 1.65rem;
        border-radius: 12px;
        font-family: var(--gvh-sans);
        font-size: 0.94rem;
        font-weight: 700;
        letter-spacing: -0.005em;
        text-decoration: none;
        transform: translate3d(var(--mag-x), var(--mag-y), 0);
        transition:
            transform 200ms cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 240ms ease,
            border-color 220ms ease,
            background-color 220ms ease;
        will-change: transform;
    }

    /* Subtle Diagonal Shine Effect */
    .gvh-btn::after {
        content: "";
        position: absolute;
        top: -50%;
        left: -120%;
        width: 65%;
        height: 200%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.24), transparent);
        transform: skewX(-22deg);
        transition: left 560ms cubic-bezier(0.22, 1, 0.36, 1);
        pointer-events: none;
    }

    .gvh-btn:hover::after {
        left: 155%;
    }

    .gvh-btn-primary {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 55%, #0369a1 100%);
        color: #ffffff;
        border: 1px solid rgba(125, 211, 252, 0.52);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.25),
            0 12px 30px -8px rgba(14, 165, 233, 0.55);
    }

    .gvh-btn-primary:hover {
        border-color: #bae6fd;
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.35),
            0 16px 36px -6px rgba(56, 189, 248, 0.68);
    }

    .gvh-btn-arrow {
        transition: transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gvh-btn-primary:hover .gvh-btn-arrow {
        transform: translateX(4px);
    }

    .gvh-btn-secondary {
        background: rgba(9, 30, 56, 0.52);
        color: #e2e8f0;
        border: 1px solid rgba(148, 163, 184, 0.32);
        box-shadow: 0 10px 26px -10px rgba(2, 8, 20, 0.65);
        backdrop-filter: blur(12px);
    }

    .gvh-btn-secondary:hover {
        background: rgba(14, 48, 86, 0.68);
        color: #ffffff;
        border-color: rgba(125, 211, 252, 0.52);
        box-shadow: 0 14px 32px -10px rgba(14, 165, 233, 0.28);
    }

    .gvh-btn-scan {
        color: var(--gvh-cyan);
        transition: transform 220ms ease;
    }

    .gvh-btn-secondary:hover .gvh-btn-scan {
        transform: scale(1.08);
    }

    .gvh-btn:focus-visible {
        outline: 2px solid var(--gvh-cyan);
        outline-offset: 3px;
    }

    /* ========== 5. MINIMAL ACADEMIC IDENTITY FOOTER ========== */
    .gvh-academic-bar {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 980px;
        padding-top: 0.9rem;
        border-top: 1px solid rgba(125, 211, 252, 0.11);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.55rem 0.95rem;
        font-size: 0.76rem;
        color: rgba(148, 163, 184, 0.86);
        text-align: center;
        animation: gvhStaggerFade 640ms cubic-bezier(0.22, 1, 0.36, 1) 820ms both;
    }

    .gvh-acad-logo {
        height: 22px;
        width: auto;
        object-fit: contain;
        opacity: 0.9;
    }

    .gvh-acad-item {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        letter-spacing: 0.01em;
    }

    .gvh-acad-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: var(--gvh-cyan);
        box-shadow: 0 0 8px var(--gvh-cyan);
    }

    .gvh-acad-sep {
        color: rgba(125, 211, 252, 0.28);
        user-select: none;
    }

    .gvh-acad-year {
        font-family: var(--gvh-mono);
        font-size: 0.73rem;
        color: rgba(186, 230, 253, 0.82);
    }

    /* ========== RESPONSIVE & REDUCED MOTION ========== */
    @media screen and (max-width: 768px) {
        .gv-home {
            padding: 5.25rem 1.25rem 1.35rem;
        }

        .gvh-eyebrow-line {
            display: none;
        }

        .gvh-eyebrow {
            letter-spacing: 0.14em;
            gap: 0.38rem;
        }

        .gvh-particle.is-desktop-only {
            display: none;
        }

        .gvh-spotlight {
            display: none;
        }
    }

    @media screen and (max-width: 520px) {
        .gvh-cta-group {
            flex-direction: column;
            width: 100%;
            max-width: 320px;
        }

        .gvh-btn {
            width: 100%;
        }

        .gvh-acad-sep {
            display: none;
        }

        .gvh-academic-bar {
            flex-direction: column;
            gap: 0.3rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .gvh-backdrop,
        .gvh-logo-shell,
        .gvh-logo-halo,
        .gvh-logo-badge,
        .gvh-eyebrow-line,
        .gvh-eyebrow-part,
        .gvh-title,
        .gvh-title-vision,
        .gvh-tagline,
        .gvh-desc,
        .gvh-cta-group,
        .gvh-academic-bar,
        .gvh-ambient-glow,
        .gvh-refraction-line,
        .gvh-waves-horizon svg,
        .gvh-particle {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>
@endpush

<section class="gv-home" id="gvHomeRoot">
    {{-- LAYERED CINEMATIC OCEAN & AERIAL DRONE BACKDROP --}}
    <div class="gvh-backdrop" aria-hidden="true">
        @if($localHeroVideo)
            <video class="gvh-media-layer" autoplay muted loop playsinline preload="metadata">
                <source src="{{ $localHeroVideo }}" type="video/mp4">
            </video>
        @elseif($localHeroImage)
            <img class="gvh-media-layer" src="{{ $localHeroImage }}" alt="">
        @endif

        <div class="gvh-ocean-base {{ ($localHeroVideo || $localHeroImage) ? 'has-media' : '' }}"></div>
        <div class="gvh-survey-grid"></div>

        {{-- Aerial Hydrographic Contours & Minimalist Coastal Groin Telemetry SVG --}}
        <div class="gvh-aerial-svg-wrap">
            <svg class="gvh-aerial-svg" viewBox="0 0 1600 900" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <linearGradient id="gvhIsoLine" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#38bdf8" stop-opacity="0.04"/>
                        <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.2"/>
                        <stop offset="100%" stop-color="#2dd4bf" stop-opacity="0.04"/>
                    </linearGradient>
                    <linearGradient id="gvhGroinStruct" x1="0%" y1="100%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#0f2947" stop-opacity="0.55"/>
                        <stop offset="100%" stop-color="#38bdf8" stop-opacity="0.22"/>
                    </linearGradient>
                </defs>

                {{-- Bathymetric Depth Contours (Aerial Coastal Survey) --}}
                <path d="M-120 740 C 180 650, 420 790, 760 670 C 1100 550, 1340 640, 1720 510" stroke="url(#gvhIsoLine)" stroke-width="1.1"/>
                <path d="M-100 640 C 220 540, 510 690, 830 570 C 1150 450, 1380 540, 1720 410" stroke="url(#gvhIsoLine)" stroke-width="1"/>
                <path d="M-80 520 C 250 420, 560 575, 900 460 C 1210 355, 1420 430, 1720 315" stroke="url(#gvhIsoLine)" stroke-width="0.9"/>
                <path class="gvh-refraction-line" d="M-60 400 C 290 310, 620 455, 960 350 C 1260 258, 1450 320, 1700 220" stroke="url(#gvhIsoLine)" stroke-width="1.1"/>
                <path class="gvh-refraction-line" d="M80 260 C 410 185, 730 315, 1060 220 C 1320 145, 1490 195, 1710 120" stroke="url(#gvhIsoLine)" stroke-width="0.85"/>

                {{-- Stylized Aerial Perspective Groin Structure (Left-Bottom Extending Seaward) --}}
                <g opacity="0.45">
                    <polygon points="80,910 385,610 422,632 158,910" fill="url(#gvhGroinStruct)" stroke="#38bdf8" stroke-opacity="0.24" stroke-width="1"/>
                    {{-- Subtle AI Detection Reticle Brackets on Groin Head --}}
                    <path d="M352 606 V592 H366 M436 592 H450 V606 M450 652 V666 H436 M366 666 H352 V652" stroke="#38bdf8" stroke-opacity="0.38" stroke-width="1.4" stroke-linecap="round"/>
                    <circle cx="401" cy="629" r="3" fill="#5eead4" fill-opacity="0.55"/>
                </g>

                {{-- Secondary Distant Groin Silhouette (Right-Top Horizon) --}}
                <g opacity="0.26">
                    <polygon points="1220,255 1480,95 1502,110 1252,272" fill="url(#gvhGroinStruct)" stroke="#38bdf8" stroke-opacity="0.2" stroke-width="0.9"/>
                    <path d="M1198 250 V240 H1208 M1264 240 H1274 V250 M1274 282 V292 H1264 M1208 292 H1198 V282" stroke="#7dd3fc" stroke-opacity="0.32" stroke-width="1.2"/>
                </g>

                {{-- Subtle Aerial Telemetry Crosshairs --}}
                <g stroke="#7dd3fc" stroke-opacity="0.18" stroke-width="1">
                    <path d="M260 210 H272 M266 204 V216"/>
                    <path d="M1330 620 H1342 M1336 614 V626"/>
                    <path d="M1140 380 H1150 M1145 375 V385"/>
                </g>
            </svg>
        </div>

        <div class="gvh-ambient-glow"></div>
        <div class="gvh-spotlight"></div>

        {{-- Animated Ocean Wave Horizon --}}
        <div class="gvh-waves-horizon">
            <svg viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,128 C260,188 520,66 820,126 C1080,178 1280,98 1440,132 L1440,220 L0,220 Z" fill="rgba(14, 165, 233, 0.06)"/>
                <path d="M0,158 C310,104 610,196 940,146 C1180,110 1330,162 1440,150 L1440,220 L0,220 Z" fill="rgba(56, 189, 248, 0.07)"/>
                <path d="M0,142 C290,192 580,88 890,142 C1150,188 1310,118 1440,140" fill="none" stroke="rgba(125, 211, 252, 0.18)" stroke-width="1.2"/>
            </svg>
        </div>

        {{-- Limited Floating Digital Particles (14 Total, 7 on Mobile) --}}
        <div class="gvh-particles">
            <span class="gvh-particle" style="--p-x:14%; --p-y:74%; --p-size:2.5px; --p-dur:10s; --p-delay:0.4s; --p-drift:14px; --p-alpha:0.42;"></span>
            <span class="gvh-particle" style="--p-x:26%; --p-y:62%; --p-size:3px; --p-dur:12s; --p-delay:2.1s; --p-drift:-18px; --p-alpha:0.35;"></span>
            <span class="gvh-particle" style="--p-x:38%; --p-y:80%; --p-size:2px; --p-dur:9s; --p-delay:1.2s; --p-drift:12px; --p-alpha:0.4;"></span>
            <span class="gvh-particle" style="--p-x:63%; --p-y:76%; --p-size:3px; --p-dur:11s; --p-delay:0.8s; --p-drift:-14px; --p-alpha:0.45; --p-color:#5eead4;"></span>
            <span class="gvh-particle" style="--p-x:77%; --p-y:66%; --p-size:2.5px; --p-dur:10.5s; --p-delay:2.8s; --p-drift:16px; --p-alpha:0.38;"></span>
            <span class="gvh-particle" style="--p-x:86%; --p-y:72%; --p-size:2px; --p-dur:9.5s; --p-delay:1.7s; --p-drift:-10px; --p-alpha:0.36;"></span>
            <span class="gvh-particle" style="--p-x:51%; --p-y:84%; --p-size:2.5px; --p-dur:11.5s; --p-delay:3.4s; --p-drift:10px; --p-alpha:0.34;"></span>

            <span class="gvh-particle is-desktop-only" style="--p-x:19%; --p-y:42%; --p-size:2px; --p-dur:13s; --p-delay:1.5s; --p-drift:20px; --p-alpha:0.28;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:32%; --p-y:34%; --p-size:2.5px; --p-dur:10s; --p-delay:4.1s; --p-drift:-12px; --p-alpha:0.3; --p-color:#5eead4;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:46%; --p-y:28%; --p-size:2px; --p-dur:12.5s; --p-delay:2.4s; --p-drift:15px; --p-alpha:0.25;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:58%; --p-y:33%; --p-size:2.5px; --p-dur:11s; --p-delay:3.8s; --p-drift:-16px; --p-alpha:0.3;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:71%; --p-y:40%; --p-size:2px; --p-dur:12s; --p-delay:0.9s; --p-drift:14px; --p-alpha:0.28;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:83%; --p-y:36%; --p-size:3px; --p-dur:13.5s; --p-delay:2.9s; --p-drift:-18px; --p-alpha:0.32; --p-color:#5eead4;"></span>
            <span class="gvh-particle is-desktop-only" style="--p-x:10%; --p-y:54%; --p-size:2px; --p-dur:11s; --p-delay:3.2s; --p-drift:12px; --p-alpha:0.26;"></span>
        </div>

        <div class="gvh-vignette"></div>
    </div>

    <div class="gvh-spacer-top" aria-hidden="true"></div>

    {{-- MAIN CENTERED HERO CONTENT --}}
    <div class="gvh-stage">
        {{-- Project Logo --}}
        <div class="gvh-logo-shell">
            <div class="gvh-logo-halo" aria-hidden="true"></div>
            <div class="gvh-logo-badge" aria-label="Logo GroinVision">
                @if($customBrandLogo)
                    <img src="{{ $customBrandLogo }}" alt="GroinVision">
                @else
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 17L10 11L14 15L20 7" />
                        <path d="M16 7H20V11" />
                    </svg>
                @endif
            </div>
        </div>

        {{-- Eyebrow --}}
        <div class="gvh-eyebrow">
            <span class="gvh-eyebrow-line" aria-hidden="true"></span>
            <span class="gvh-eyebrow-part p1">COASTAL ENGINEERING</span>
            <span class="gvh-eyebrow-part p2" aria-hidden="true">&times;</span>
            <span class="gvh-eyebrow-part p3">ARTIFICIAL INTELLIGENCE</span>
            <span class="gvh-eyebrow-line is-right" aria-hidden="true"></span>
        </div>

        {{-- Display Title --}}
        <div class="gvh-title-mask">
            <h1 class="gvh-title">
                Groin<span class="gvh-title-vision">Vision</span>
            </h1>
        </div>

        {{-- Tagline --}}
        <p class="gvh-tagline">
            Intelligent Coastal Infrastructure Inspection
        </p>

        {{-- Concise 2-Line Description --}}
        <p class="gvh-desc">
            Inovasi inspeksi kerusakan struktur groin melalui integrasi teknik pantai dan kecerdasan buatan.
        </p>

        {{-- Primary & Secondary Navigation Buttons --}}
        <div class="gvh-cta-group">
            <a href="{{ route('landing') }}" class="gvh-btn gvh-btn-primary" data-magnetic data-transition-link>
                <span>Explore GroinVision</span>
                <svg class="gvh-btn-arrow" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14"/>
                    <path d="m13 6 6 6-6 6"/>
                </svg>
            </a>

            <a href="{{ route('scanner') }}" class="gvh-btn gvh-btn-secondary" data-magnetic data-transition-link>
                <svg class="gvh-btn-scan" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 7V5a2 2 0 0 1 2-2h2"/>
                    <path d="M17 3h2a2 2 0 0 1 2 2v2"/>
                    <path d="M21 17v2a2 2 0 0 1-2 2h-2"/>
                    <path d="M7 21H5a2 2 0 0 1-2-2v-2"/>
                    <line x1="7" y1="12" x2="17" y2="12"/>
                </svg>
                <span>Start AI Inspection</span>
            </a>
        </div>
    </div>

    {{-- MINIMALIST ACADEMIC & RESEARCH IDENTITY BAR --}}
    <footer class="gvh-academic-bar" aria-label="Identitas penelitian">
        @if($hasInstitutionLogo)
            <img src="{{ asset($academicIdentity['logo']) }}" alt="Logo Institusi" class="gvh-acad-logo">
            <span class="gvh-acad-sep" aria-hidden="true">&bull;</span>
        @endif

        @if(!empty($academicIdentity['university']))
            <span class="gvh-acad-item" style="color: #e2e8f0; font-weight: 600;">
                {{ $academicIdentity['university'] }}
            </span>
            <span class="gvh-acad-sep" aria-hidden="true">&bull;</span>
        @endif

        @if(!empty($academicIdentity['program']))
            <span class="gvh-acad-item">
                {{ $academicIdentity['program'] }}
            </span>
            <span class="gvh-acad-sep" aria-hidden="true">&bull;</span>
        @endif

        @if(!empty($academicIdentity['research']))
            <span class="gvh-acad-item">
                <span class="gvh-acad-dot" aria-hidden="true"></span>
                <span>{{ $academicIdentity['research'] }}</span>
            </span>
        @endif

        @if(!empty($academicIdentity['year']))
            <span class="gvh-acad-sep" aria-hidden="true">&bull;</span>
            <span class="gvh-acad-year">{{ $academicIdentity['year'] }}</span>
        @endif
    </footer>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const root = document.getElementById('gvHomeRoot');
    if (!root) return;

    const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;
    const hasFinePointer = window.matchMedia?.('(hover: hover) and (pointer: fine)')?.matches ?? false;

    // Reset transition state if returning via browser Back/Forward cache
    window.addEventListener('pageshow', () => {
        root.classList.remove('is-leaving');
    });

    // 1. Smooth Ambient Spotlight & Subtle Background Parallax (Desktop Only)
    if (!prefersReducedMotion && hasFinePointer) {
        let targetX = 0.5;
        let targetY = 0.44;
        let currentX = 0.5;
        let currentY = 0.44;
        let rafId = null;

        const tick = () => {
            currentX += (targetX - currentX) * 0.08;
            currentY += (targetY - currentY) * 0.08;

            const offsetX = (currentX - 0.5) * -22;
            const offsetY = (currentY - 0.5) * -16;

            root.style.setProperty('--spot-x', `${(currentX * 100).toFixed(2)}%`);
            root.style.setProperty('--spot-y', `${(currentY * 100).toFixed(2)}%`);
            root.style.setProperty('--px-x', `${offsetX.toFixed(2)}px`);
            root.style.setProperty('--px-y', `${offsetY.toFixed(2)}px`);

            if (Math.abs(targetX - currentX) > 0.0005 || Math.abs(targetY - currentY) > 0.0005) {
                rafId = requestAnimationFrame(tick);
            } else {
                rafId = null;
            }
        };

        window.addEventListener('mousemove', (e) => {
            targetX = e.clientX / Math.max(1, window.innerWidth);
            targetY = e.clientY / Math.max(1, window.innerHeight);
            if (!rafId) {
                rafId = requestAnimationFrame(tick);
            }
        }, { passive: true });

        // 2. Subtle Magnetic Button Hover Effect
        root.querySelectorAll('[data-magnetic]').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const relX = e.clientX - (rect.left + rect.width / 2);
                const relY = e.clientY - (rect.top + rect.height / 2);
                btn.style.setProperty('--mag-x', `${(relX * 0.14).toFixed(2)}px`);
                btn.style.setProperty('--mag-y', `${(relY * 0.18).toFixed(2)}px`);
            });

            btn.addEventListener('mouseleave', () => {
                btn.style.setProperty('--mag-x', '0px');
                btn.style.setProperty('--mag-y', '0px');
            });
        });
    }

    // 3. Smooth Page Transition to Technology / AI Scanner
    document.querySelectorAll('[data-transition-link], .site-header .nav-link').forEach((link) => {
        link.addEventListener('click', (e) => {
            if (
                prefersReducedMotion ||
                e.defaultPrevented ||
                e.button !== 0 ||
                e.metaKey ||
                e.ctrlKey ||
                e.shiftKey ||
                e.altKey
            ) {
                return;
            }

            const href = link.getAttribute('href');
            if (!href || href.startsWith('#') || link.target === '_blank') return;

            const destUrl = new URL(href, window.location.origin);
            if (destUrl.origin !== window.location.origin) return;
            if (destUrl.pathname === window.location.pathname && destUrl.hash) return;

            e.preventDefault();
            root.classList.add('is-leaving');
            setTimeout(() => {
                window.location.href = destUrl.href;
            }, 190);
        });
    });
})();
</script>
@endpush
@extends('layouts.app')

@section('title', 'GroinVision — Deteksi Kerusakan Groin Pantai dengan AI')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    html {
        scroll-behavior: smooth;
    }

    body {
        background-color: #d6eaf8;
    }

    .gv-landing {
        --gv-ocean-950: #051322;
        --gv-ocean-900: #0a233f;
        --gv-ocean-800: #0e375d;
        --gv-cyan: #0284c7;
        --gv-cyan-bright: #38bdf8;
        --gv-teal: #0d9488;
        --gv-ink: #0f172a;
        --gv-muted: #334155;
        --gv-soft: #475569;
        --gv-danger: #dc2626;
        --gv-danger-bg: #fee2e2;
        --gv-danger-border: #fca5a5;
        --gv-success: #15803d;
        --gv-success-bg: #dcfce7;
        --gv-success-border: #86efac;
        --gv-amber: #d97706;
        --gv-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --gv-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-family: var(--gv-sans);
        color: var(--gv-ink);
        overflow-x: hidden;
    }

    /* ========== KEYFRAME ANIMATIONS ========== */
    @keyframes gvCausticDrift {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(28px, -18px, 0) scale(1.08); }
    }

    @keyframes gvCardFloat {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-6px); }
    }

    @keyframes gvScanSweep {
        0% { top: 5%; opacity: 0.2; }
        12% { opacity: 0.95; }
        50% { top: 90%; opacity: 0.95; }
        88% { opacity: 0.95; }
        100% { top: 5%; opacity: 0.2; }
    }

    @keyframes gvDangerPing {
        0% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.65); }
        70% { box-shadow: 0 0 0 8px rgba(220, 38, 38, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
    }

    @keyframes gvSuccessPing {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.65); }
        70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }

    @keyframes gvHudSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes gvRadarPulse {
        0% { transform: scale(0.84); opacity: 0.85; }
        70% { transform: scale(1.22); opacity: 0.12; }
        100% { transform: scale(0.84); opacity: 0.85; }
    }

    @keyframes gvWaterRipple {
        0% { stroke-dashoffset: 0; }
        100% { stroke-dashoffset: -48; }
    }

    @keyframes gvFoamSway {
        0%, 100% { transform: translateX(0px); opacity: 0.45; }
        50% { transform: translateX(-5px); opacity: 0.82; }
    }

    @keyframes gvWaveSlide {
        0% { transform: translateX(0); }
        50% { transform: translateX(-3.5%); }
        100% { transform: translateX(0); }
    }

    @keyframes gvStepShimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    /* ========== 1. HERO SECTION ========== */
    .gv-hero {
        position: relative;
        padding: 3.25rem 0 6.5rem;
        background: linear-gradient(135deg, var(--gv-ocean-950) 0%, var(--gv-ocean-900) 52%, var(--gv-ocean-800) 100%);
        color: #f8fafc;
        overflow: hidden;
    }

    .gv-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(rgba(56, 189, 248, 0.13) 1px, transparent 1px),
            linear-gradient(to right, rgba(56, 189, 248, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
        background-size: 28px 28px, 56px 56px, 56px 56px;
        pointer-events: none;
        z-index: 0;
    }

    .gv-ambient-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(65px);
        pointer-events: none;
        z-index: 0;
        animation: gvCausticDrift 9s ease-in-out infinite;
    }

    .gv-orb-1 {
        width: 380px;
        height: 380px;
        top: -90px;
        left: -80px;
        background: rgba(14, 165, 233, 0.24);
    }

    .gv-orb-2 {
        width: 420px;
        height: 420px;
        bottom: -110px;
        right: -70px;
        background: rgba(20, 184, 166, 0.22);
        animation-delay: -4.5s;
    }

    .gv-hero .container,
    .gv-section .container {
        position: relative;
        z-index: 2;
    }

    .gv-hero-grid {
        display: grid;
        grid-template-columns: 1.02fr 0.98fr;
        gap: 2.75rem;
        align-items: center;
    }

    /* Top Badges Row (System Kicker + Live FastAPI Status) */
    .gv-badge-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 1.25rem;
    }

    .gv-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.36rem 0.8rem;
        background: rgba(14, 165, 233, 0.16);
        color: #7dd3fc;
        border: 1px solid rgba(56, 189, 248, 0.35);
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        backdrop-filter: blur(6px);
    }

    .gv-engine-status {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.36rem 0.78rem;
        border-radius: 8px;
        font-family: var(--gv-mono);
        font-variant-numeric: tabular-nums;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(15, 23, 42, 0.65);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.35);
        cursor: pointer;
        transition: border-color 150ms ease, background-color 150ms ease;
    }

    .gv-engine-status:hover {
        background: rgba(15, 23, 42, 0.88);
        border-color: rgba(125, 211, 252, 0.55);
    }

    .gv-engine-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f59e0b;
    }

    .gv-engine-status.is-online {
        background: rgba(20, 83, 45, 0.45);
        color: #bbf7d0;
        border-color: rgba(74, 222, 128, 0.45);
    }

    .gv-engine-status.is-online .gv-engine-dot {
        background: #22c55e;
        animation: gvSuccessPing 2s infinite;
    }

    .gv-engine-status.is-offline {
        background: rgba(127, 29, 29, 0.42);
        color: #fecaca;
        border-color: rgba(248, 113, 113, 0.45);
    }

    .gv-engine-status.is-offline .gv-engine-dot {
        background: #ef4444;
    }

    .gv-title {
        font-size: clamp(2rem, 3.5vw, 2.85rem);
        line-height: 1.15;
        letter-spacing: -0.025em;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 1.05rem;
    }

    .gv-title-accent {
        background: linear-gradient(90deg, #7dd3fc 0%, #5eead4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .gv-lead {
        font-size: 1.04rem;
        line-height: 1.65;
        color: #cbd5e1;
        margin: 0 0 1.75rem;
        max-width: 58ch;
    }

    .gv-lead strong {
        color: #f8fafc;
    }

    .gv-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.8rem;
        margin-bottom: 2rem;
    }

    .gv-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 0.82rem 1.4rem;
        border-radius: 10px;
        font-size: 0.925rem;
        font-weight: 700;
        text-decoration: none;
        transition: transform 160ms ease, box-shadow 160ms ease, background-color 160ms ease;
        cursor: pointer;
    }

    .gv-btn svg {
        transition: transform 160ms ease;
    }

    .gv-btn:hover svg {
        transform: translateX(3px);
    }

    .gv-btn-primary {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: #ffffff;
        border: 1px solid rgba(125, 211, 252, 0.45);
        box-shadow: 0 10px 24px -6px rgba(14, 165, 233, 0.5);
    }

    .gv-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px -6px rgba(14, 165, 233, 0.65);
    }

    .gv-btn-secondary {
        background: rgba(255, 255, 255, 0.1);
        color: #f8fafc;
        border: 1px solid rgba(148, 163, 184, 0.35);
        backdrop-filter: blur(8px);
    }

    .gv-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-2px);
    }

    .gv-highlights {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.95rem;
        padding-top: 1.4rem;
        border-top: 1px solid rgba(148, 163, 184, 0.22);
    }

    .gv-highlight-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #e0f2fe;
        margin-bottom: 0.2rem;
    }

    .gv-highlight-desc {
        font-size: 0.8rem;
        line-height: 1.45;
        color: #94a3b8;
        margin: 0;
    }

    /* ========== INTERACTIVE BEFORE/AFTER & SCENARIO CARD ========== */
    .gv-preview-card {
        background: linear-gradient(180deg, #eff8ff 0%, #e1effc 100%);
        border: 1px solid rgba(125, 211, 252, 0.6);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 24px 48px -12px rgba(2, 12, 27, 0.65);
        animation: gvCardFloat 6.5s ease-in-out infinite;
    }

    .gv-preview-card:hover {
        animation-play-state: paused;
    }

    .gv-preview-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.6rem;
        padding: 0.8rem 1.1rem;
        background: rgba(224, 242, 254, 0.9);
        border-bottom: 1px solid #bae6fd;
    }

    /* Scenario Tabs */
    .gv-scenario-tabs {
        display: inline-flex;
        padding: 0.22rem;
        border-radius: 8px;
        background: #cfe8fc;
        border: 1px solid #93c5fd;
        gap: 0.2rem;
    }

    .gv-scenario-btn {
        border: none;
        background: transparent;
        color: #1e3a8a;
        font-family: var(--gv-sans);
        font-size: 0.76rem;
        font-weight: 700;
        padding: 0.32rem 0.68rem;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 150ms ease, color 150ms ease;
    }

    .gv-scenario-btn.is-active {
        background: var(--gv-ocean-900);
        color: #ffffff;
    }

    .gv-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.28rem 0.72rem;
        border-radius: 9999px;
        font-size: 0.73rem;
        font-weight: 700;
        font-family: var(--gv-mono);
        background: var(--gv-danger-bg);
        color: var(--gv-danger);
        border: 1px solid var(--gv-danger-border);
    }

    .gv-status-pill.is-safe {
        background: var(--gv-success-bg);
        color: var(--gv-success);
        border-color: var(--gv-success-border);
    }

    .gv-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        animation: gvDangerPing 1.8s infinite;
    }

    .gv-status-pill.is-safe .gv-status-dot {
        animation: gvSuccessPing 2s infinite;
    }

    /* Before/After Comparison Stage */
    .gv-compare-stage {
        --gv-split: 26%;
        position: relative;
        background: #082f49;
        overflow: hidden;
        user-select: none;
    }

    .gv-compare-stage svg {
        display: block;
        width: 100%;
        height: auto;
    }

    .gv-layer-after {
        position: absolute;
        inset: 0;
        clip-path: inset(0 0 0 var(--gv-split));
        pointer-events: none;
        z-index: 2;
    }

    .gv-scan-beam {
        position: absolute;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent 0%, #38bdf8 20%, #e0f2fe 50%, #38bdf8 80%, transparent 100%);
        box-shadow: 0 0 14px 3px rgba(56, 189, 248, 0.8);
        animation: gvScanSweep 4.4s ease-in-out infinite;
    }

    .gv-compare-divider {
        position: absolute;
        top: 0;
        bottom: 0;
        left: var(--gv-split);
        width: 2px;
        background: #ffffff;
        box-shadow: 0 0 10px rgba(15, 23, 42, 0.7);
        transform: translateX(-50%);
        pointer-events: none;
        z-index: 4;
    }

    .gv-compare-handle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--gv-ocean-900);
        border: 2px solid #0284c7;
        box-shadow: 0 4px 14px rgba(2, 12, 27, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .gv-compare-range {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        margin: 0;
        opacity: 0;
        cursor: ew-resize;
        z-index: 5;
    }

    .gv-compare-hint {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.42rem 1.1rem;
        background: #0c2b47;
        color: #bae6fd;
        font-size: 0.74rem;
        font-family: var(--gv-mono);
        border-bottom: 1px solid #1e4976;
    }

    /* Animasi SVG */
    .gv-svg-hud-ring {
        transform-box: fill-box;
        transform-origin: center;
        animation: gvHudSpin 18s linear infinite;
    }

    .gv-svg-radar-pulse {
        transform-box: fill-box;
        transform-origin: center;
        animation: gvRadarPulse 2.4s ease-in-out infinite;
    }

    .gv-svg-wave-line {
        stroke-dasharray: 14 10;
        animation: gvWaterRipple 3.2s linear infinite;
    }

    .gv-svg-foam {
        animation: gvFoamSway 3s ease-in-out infinite;
    }

    .gv-is-hidden {
        display: none;
    }

    /* Preview Body + Confidence Bar */
    .gv-preview-body {
        padding: 1.05rem 1.15rem 1.15rem;
        background: linear-gradient(180deg, #eff8ff 0%, #e3f0fc 100%);
    }

    .gv-count-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.65rem;
        margin-bottom: 0.75rem;
    }

    .gv-count-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.58rem 0.85rem;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .gv-count-danger {
        background: var(--gv-danger-bg);
        color: #b91c1c;
        border: 1px solid var(--gv-danger-border);
    }

    .gv-count-success {
        background: var(--gv-success-bg);
        color: #166534;
        border: 1px solid var(--gv-success-border);
    }

    .gv-mono-num {
        font-family: var(--gv-mono);
        font-variant-numeric: tabular-nums;
        font-weight: 700;
    }

    .gv-conf-bar-wrap {
        margin-bottom: 0.8rem;
        padding: 0.6rem 0.85rem;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.7);
        border: 1px solid #bae6fd;
    }

    .gv-conf-bar-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--gv-muted);
        margin-bottom: 0.38rem;
    }

    .gv-conf-track {
        height: 7px;
        border-radius: 9999px;
        background: #cbd5e1;
        overflow: hidden;
    }

    .gv-conf-fill {
        height: 100%;
        width: 89%;
        border-radius: 9999px;
        background: linear-gradient(90deg, #dc2626, #ef4444);
        transition: width 300ms ease, background 300ms ease;
    }

    .gv-conf-fill.is-safe {
        background: linear-gradient(90deg, #16a34a, #22c55e);
    }

    .gv-ai-note {
        padding: 0.82rem 0.95rem;
        background: rgba(255, 255, 255, 0.78);
        border: 1px solid #bae6fd;
        border-radius: 10px;
        font-size: 0.825rem;
        line-height: 1.55;
        color: var(--gv-muted);
    }

    .gv-ai-note-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        font-weight: 700;
        color: var(--gv-ink);
        margin-bottom: 0.28rem;
    }

    .gv-mini-link {
        font-size: 0.74rem;
        color: var(--gv-cyan);
        text-decoration: none;
        font-weight: 700;
    }

    .gv-mini-link:hover {
        text-decoration: underline;
    }

    /* Wave Divider */
    .gv-wave-divider {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 1;
        pointer-events: none;
    }

    .gv-wave-divider svg {
        display: block;
        width: 108%;
        height: 58px;
        animation: gvWaveSlide 7s ease-in-out infinite;
    }

    /* ========== COLORED SECTIONS ========== */
    .gv-section {
        position: relative;
        padding: 4.5rem 0;
    }

    .gv-section-steps {
        background: linear-gradient(180deg, #dbf0fd 0%, #d1ebe8 100%);
        border-bottom: 1px solid #b5dbe7;
    }

    .gv-section-tech {
        background: linear-gradient(135deg, #cde5fb 0%, #dcf1f9 52%, #ceeee6 100%);
        border-bottom: 1px solid #b2d6ea;
    }

    .gv-section-about {
        background: linear-gradient(180deg, #d6eaf9 0%, #c1ddf3 100%);
    }

    .gv-section-header {
        max-width: 66ch;
        margin-bottom: 2.35rem;
    }

    .gv-section-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.28rem 0.72rem;
        border-radius: 6px;
        background: rgba(3, 105, 161, 0.12);
        border: 1px solid rgba(2, 132, 199, 0.26);
        font-size: 0.79rem;
        font-weight: 700;
        color: #0369a1;
        margin-bottom: 0.6rem;
    }

    .gv-section-title {
        font-size: clamp(1.5rem, 2.5vw, 2.05rem);
        line-height: 1.25;
        letter-spacing: -0.02em;
        font-weight: 800;
        color: var(--gv-ink);
        margin: 0 0 0.7rem;
    }

    .gv-section-desc {
        font-size: 0.98rem;
        line-height: 1.65;
        color: var(--gv-muted);
        margin: 0;
    }

    /* ========== GRIDS & CARDS ========== */
    .gv-steps-grid,
    .gv-tech-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.25rem;
    }

    .gv-photo-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.1rem;
    }

    .gv-legend-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.35rem;
    }

    .gv-step-card,
    .gv-legend-card,
    .gv-info-card,
    .gv-photo-card,
    .gv-team-card {
        background: rgba(244, 250, 255, 0.8);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(148, 197, 233, 0.78);
        border-radius: 14px;
        padding: 1.4rem;
        box-shadow: 0 10px 24px -14px rgba(12, 74, 110, 0.22);
        transition: transform 200ms ease, box-shadow 200ms ease, border-color 200ms ease, background-color 200ms ease;
    }

    .gv-step-card:hover,
    .gv-legend-card:hover,
    .gv-info-card:hover,
    .gv-photo-card:hover,
    .gv-team-card:hover {
        transform: translateY(-4px);
        background: rgba(250, 253, 255, 0.95);
        border-color: #38bdf8;
        box-shadow: 0 18px 32px -14px rgba(2, 132, 199, 0.28);
    }

    .gv-step-card {
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        position: relative;
        overflow: hidden;
    }

    .gv-step-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #0284c7, #2dd4bf, #38bdf8, #0284c7);
        background-size: 200% 100%;
        animation: gvStepShimmer 4.5s linear infinite;
    }

    .gv-step-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gv-step-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.28rem 0.68rem;
        border-radius: 6px;
        background: var(--gv-ocean-900);
        color: #e0f2fe;
        font-family: var(--gv-mono);
        font-size: 0.74rem;
        font-weight: 700;
    }

    .gv-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: linear-gradient(135deg, #e0f2fe, #ccfbf1);
        border: 1px solid #7dd3fc;
        color: #0369a1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gv-step-card h3,
    .gv-info-card h3,
    .gv-legend-card h3,
    .gv-photo-card h4,
    .gv-team-card h3 {
        font-size: 1.02rem;
        font-weight: 700;
        margin: 0;
        color: var(--gv-ink);
    }

    .gv-info-card h3,
    .gv-photo-card h4 {
        margin-bottom: 0.45rem;
    }

    .gv-step-card p,
    .gv-info-card p,
    .gv-legend-card p,
    .gv-photo-card p,
    .gv-team-card p {
        font-size: 0.89rem;
        line-height: 1.6;
        color: var(--gv-muted);
        margin: 0;
    }

    /* Sub-block: Photo Guide */
    .gv-subblock {
        margin-top: 2.5rem;
        padding-top: 2.25rem;
        border-top: 1px solid rgba(2, 132, 199, 0.2);
    }

    .gv-subblock-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.35rem;
    }

    .gv-subblock-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--gv-ink);
        margin: 0 0 0.25rem;
    }

    .gv-subblock-sub {
        font-size: 0.9rem;
        color: var(--gv-muted);
        margin: 0;
    }

    .gv-spec-chip {
        font-family: var(--gv-mono);
        font-size: 0.76rem;
        font-weight: 700;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        background: var(--gv-ocean-900);
        color: #7dd3fc;
    }

    .gv-photo-card-top {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 0.65rem;
    }

    /* Legend & Damage Traits */
    .gv-legend-card-danger {
        background: linear-gradient(135deg, rgba(254, 242, 242, 0.92), rgba(254, 226, 226, 0.8));
        border-color: #fca5a5;
    }

    .gv-legend-card-success {
        background: linear-gradient(135deg, rgba(240, 253, 244, 0.92), rgba(220, 252, 231, 0.8));
        border-color: #86efac;
    }

    .gv-legend-head {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 0.55rem;
    }

    .gv-dot-danger,
    .gv-dot-success {
        width: 12px;
        height: 12px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    .gv-dot-danger {
        background: var(--gv-danger);
        animation: gvDangerPing 2s infinite;
    }

    .gv-dot-success {
        background: var(--gv-success);
    }

    .gv-trait-list {
        margin: 0.75rem 0 0;
        padding: 0.75rem 0 0;
        list-style: none;
        border-top: 1px solid rgba(15, 23, 42, 0.1);
        display: grid;
        gap: 0.4rem;
        font-size: 0.84rem;
        color: var(--gv-ink);
    }

    .gv-trait-list li {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .gv-info-meta {
        font-family: var(--gv-mono);
        font-variant-numeric: tabular-nums;
        font-size: 0.74rem;
        font-weight: 700;
        color: #0369a1;
        margin-bottom: 0.45rem;
    }

    /* Disclaimer Banner */
    .gv-disclaimer {
        margin-top: 1.4rem;
        padding: 1.05rem 1.25rem;
        border-radius: 12px;
        background: rgba(12, 74, 110, 0.09);
        border: 1px solid rgba(2, 132, 199, 0.32);
        display: flex;
        align-items: flex-start;
        gap: 0.85rem;
        font-size: 0.86rem;
        line-height: 1.6;
        color: var(--gv-ink);
    }

    .gv-disclaimer svg {
        flex-shrink: 0;
        margin-top: 0.15rem;
        color: #0369a1;
    }

    /* Team Cards */
    .gv-team-role {
        display: inline-block;
        font-family: var(--gv-mono);
        font-size: 0.73rem;
        font-weight: 700;
        color: #0369a1;
        background: rgba(2, 132, 199, 0.12);
        padding: 0.22rem 0.58rem;
        border-radius: 6px;
        margin-bottom: 0.65rem;
    }

    .gv-team-sub {
        font-size: 0.81rem;
        font-weight: 600;
        color: var(--gv-soft);
        margin: 0.2rem 0 0.6rem !important;
    }

    /* Interactive FAQ Accordion */
    .gv-faq-wrap {
        margin-top: 2.75rem;
        display: grid;
        grid-template-columns: 0.85fr 1.15fr;
        gap: 2rem;
        align-items: start;
    }

    .gv-faq-list {
        display: grid;
        gap: 0.75rem;
    }

    .gv-faq-item {
        background: rgba(245, 251, 255, 0.86);
        border: 1px solid rgba(148, 197, 233, 0.85);
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 160ms ease, background-color 160ms ease;
    }

    .gv-faq-item.is-open {
        background: #ffffff;
        border-color: #0284c7;
    }

    .gv-faq-btn {
        width: 100%;
        border: none;
        background: transparent;
        padding: 1.05rem 1.2rem;
        text-align: left;
        font-family: var(--gv-sans);
        font-size: 0.94rem;
        font-weight: 700;
        color: var(--gv-ink);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        cursor: pointer;
    }

    .gv-faq-chevron {
        flex-shrink: 0;
        color: #0284c7;
        transition: transform 200ms ease;
    }

    .gv-faq-item.is-open .gv-faq-chevron {
        transform: rotate(180deg);
    }

    .gv-faq-panel {
        display: none;
        padding: 0 1.2rem 1.1rem;
        font-size: 0.885rem;
        line-height: 1.65;
        color: var(--gv-muted);
    }

    .gv-faq-item.is-open .gv-faq-panel {
        display: block;
    }

    /* CTA Box */
    .gv-cta-box {
        position: relative;
        overflow: hidden;
        margin-top: 2.75rem;
        padding: 2.15rem 2.35rem;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--gv-ocean-950) 0%, var(--gv-ocean-800) 58%, #0f766e 100%);
        border: 1px solid rgba(56, 189, 248, 0.42);
        box-shadow: 0 20px 40px -15px rgba(5, 19, 34, 0.45);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .gv-cta-box h3 {
        font-size: 1.35rem;
        font-weight: 800;
        margin: 0 0 0.35rem;
        color: #ffffff;
    }

    .gv-cta-box p {
        font-size: 0.925rem;
        color: #cbd5e1;
        margin: 0;
        max-width: 56ch;
    }

    .gv-btn-light {
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: var(--gv-ocean-950);
        border: 1px solid #7dd3fc;
        flex-shrink: 0;
    }

    .gv-btn-light:hover {
        background: #ffffff;
        transform: translateY(-2px);
    }

    /* Scroll Reveal */
    .gv-js-ready .gv-reveal {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity 520ms cubic-bezier(0.22, 1, 0.36, 1), transform 520ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gv-js-ready .gv-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        .gv-ambient-orb,
        .gv-preview-card,
        .gv-scan-beam,
        .gv-svg-hud-ring,
        .gv-svg-radar-pulse,
        .gv-svg-wave-line,
        .gv-svg-foam,
        .gv-wave-divider svg,
        .gv-step-card::before,
        .gv-status-dot,
        .gv-engine-dot,
        .gv-dot-danger {
            animation: none !important;
        }
        .gv-js-ready .gv-reveal {
            opacity: 1;
            transform: none;
        }
    }

    @media screen and (max-width: 980px) {
        .gv-hero-grid,
        .gv-faq-wrap {
            grid-template-columns: 1fr;
            gap: 2.2rem;
        }

        .gv-steps-grid,
        .gv-tech-grid,
        .gv-legend-grid {
            grid-template-columns: 1fr;
        }

        .gv-photo-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media screen and (max-width: 640px) {
        .gv-hero {
            padding: 2.25rem 0 5.25rem;
        }

        .gv-highlights,
        .gv-count-row,
        .gv-photo-grid {
            grid-template-columns: 1fr;
        }

        .gv-cta-box {
            padding: 1.55rem;
        }
    }
</style>

<div class="gv-landing" id="gv-landing-root" data-ai-url="{{ config('services.fastapi.url') ?? config('services.groin_ai.url') ?? 'http://127.0.0.1:8001' }}">

    {{-- SVG Definitions Reused by Before & After Comparison Layers --}}
    <svg width="0" height="0" style="position:absolute; width:0; height:0; overflow:hidden;" aria-hidden="true">
        <defs>
            <linearGradient id="gvOceanGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#0284c7" />
                <stop offset="45%" stop-color="#0369a1" />
                <stop offset="100%" stop-color="#082f49" />
            </linearGradient>
            <linearGradient id="gvSandGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="0%" stop-color="#dec9a4"/>
                <stop offset="65%" stop-color="#efe1c6"/>
                <stop offset="100%" stop-color="#e5d3b3"/>
            </linearGradient>
            <linearGradient id="gvFoamGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.72"/>
                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.12"/>
            </linearGradient>
            <radialGradient id="gvDangerGlow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#ef4444" stop-opacity="0.32"/>
                <stop offset="100%" stop-color="#ef4444" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="gvSafeGlow" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#22c55e" stop-opacity="0.28"/>
                <stop offset="100%" stop-color="#22c55e" stop-opacity="0"/>
            </radialGradient>

            {{-- Base Coastal Environment + Groin Trunk --}}
            <g id="gv-coastal-base">
                <rect width="520" height="270" fill="url(#gvOceanGrad)"/>
                <path class="gv-svg-wave-line" d="M135 40 C 230 24, 345 50, 495 34" fill="none" stroke="#7dd3fc" stroke-width="1.6" stroke-opacity="0.45"/>
                <path class="gv-svg-wave-line" d="M165 76 C 265 64, 380 88, 500 72" fill="none" stroke="#38bdf8" stroke-width="1.3" stroke-opacity="0.4"/>
                <path class="gv-svg-wave-line" d="M165 202 C 275 188, 395 214, 505 194" fill="none" stroke="#38bdf8" stroke-width="1.3" stroke-opacity="0.4"/>
                <path class="gv-svg-wave-line" d="M140 238 C 255 220, 365 248, 500 228" fill="none" stroke="#7dd3fc" stroke-width="1.6" stroke-opacity="0.45"/>

                <path d="M0 0 H126 C132 60, 118 138, 124 206 C129 245, 134 270, 134 270 H0 Z" fill="url(#gvSandGrad)"/>
                <path class="gv-svg-foam" d="M126 6 C136 72, 122 152, 130 264" fill="none" stroke="url(#gvFoamGrad)" stroke-width="7" stroke-linecap="round"/>

                {{-- Pangkal & Badan Groin (Utuh) --}}
                <g fill="#475569" stroke="#1e293b" stroke-width="1.2">
                    <rect x="120" y="102" width="28" height="20" rx="5" fill="#334155"/>
                    <rect x="146" y="99" width="30" height="22" rx="6"/>
                    <rect x="174" y="101" width="32" height="22" rx="5" fill="#516075"/>
                    <rect x="204" y="99" width="28" height="21" rx="5"/>
                    <rect x="230" y="102" width="30" height="22" rx="5"/>
                    <rect x="258" y="100" width="28" height="21" rx="5" fill="#334155"/>

                    <rect x="122" y="122" width="28" height="21" rx="5"/>
                    <rect x="148" y="121" width="32" height="22" rx="6" fill="#516075"/>
                    <rect x="178" y="122" width="28" height="20" rx="5"/>
                    <rect x="204" y="120" width="30" height="22" rx="5"/>
                    <rect x="232" y="123" width="26" height="20" rx="4" fill="#334155"/>
                    <rect x="256" y="121" width="30" height="22" rx="5"/>

                    <rect x="124" y="142" width="26" height="20" rx="4"/>
                    <rect x="148" y="143" width="30" height="21" rx="5"/>
                    <rect x="176" y="142" width="32" height="22" rx="6" fill="#334155"/>
                    <rect x="206" y="142" width="28" height="20" rx="5"/>
                    <rect x="232" y="143" width="28" height="22" rx="5" fill="#516075"/>
                    <rect x="258" y="141" width="28" height="20" rx="5"/>
                </g>
            </g>

            {{-- Ujung Groin Skenario 1: RUSAK --}}
            <g id="gv-head-damaged">
                <g fill="#64748b" stroke="#1e293b" stroke-width="1.2">
                    <rect x="306" y="92" width="26" height="18" rx="4" transform="rotate(-15 319 101)"/>
                    <rect x="342" y="102" width="24" height="18" rx="4" transform="rotate(22 354 111)" fill="#475569"/>
                    <rect x="374" y="86" width="22" height="16" rx="4" transform="rotate(-25 385 94)"/>
                    <rect x="398" y="110" width="20" height="16" rx="3" transform="rotate(12 408 118)" fill="#334155"/>

                    <rect x="298" y="130" width="28" height="20" rx="5" transform="rotate(8 312 140)"/>
                    <rect x="340" y="136" width="24" height="18" rx="4" transform="rotate(-18 352 145)"/>
                    <rect x="372" y="128" width="26" height="18" rx="4" transform="rotate(30 385 137)" fill="#475569"/>

                    <rect x="302" y="159" width="24" height="18" rx="4" transform="rotate(-10 314 168)"/>
                    <rect x="338" y="162" width="26" height="18" rx="4" transform="rotate(15 351 171)"/>
                    <rect x="378" y="155" width="22" height="16" rx="3" transform="rotate(-12 389 163)"/>
                </g>
                <g class="gv-svg-foam">
                    <path d="M318 88 Q 350 76, 392 98 M 338 159 Q 370 173, 412 157 M 380 122 Q 412 132, 432 112" fill="none" stroke="#ffffff" stroke-width="2.3" stroke-linecap="round"/>
                    <circle cx="365" cy="116" r="5.5" fill="#ffffff" fill-opacity="0.35"/>
                    <circle cx="390" cy="140" r="4.5" fill="#ffffff" fill-opacity="0.35"/>
                </g>
            </g>

            {{-- Ujung Groin Skenario 2: UTUH / RAPAT --}}
            <g id="gv-head-intact">
                <g fill="#475569" stroke="#1e293b" stroke-width="1.2">
                    <rect x="288" y="101" width="29" height="21" rx="5"/>
                    <rect x="315" y="100" width="30" height="22" rx="6" fill="#516075"/>
                    <rect x="343" y="102" width="28" height="20" rx="5" fill="#334155"/>
                    <rect x="369" y="104" width="26" height="20" rx="6"/>
                    <rect x="393" y="108" width="22" height="18" rx="6" fill="#516075"/>

                    <rect x="288" y="122" width="30" height="21" rx="5" fill="#334155"/>
                    <rect x="316" y="122" width="29" height="21" rx="5"/>
                    <rect x="343" y="122" width="28" height="21" rx="5" fill="#516075"/>
                    <rect x="369" y="123" width="27" height="20" rx="5" fill="#334155"/>
                    <rect x="394" y="124" width="24" height="19" rx="7"/>

                    <rect x="288" y="142" width="28" height="20" rx="5" fill="#516075"/>
                    <rect x="314" y="142" width="30" height="20" rx="5"/>
                    <rect x="342" y="142" width="28" height="20" rx="5" fill="#334155"/>
                    <rect x="368" y="141" width="26" height="19" rx="6"/>
                    <rect x="392" y="139" width="21" height="17" rx="6" fill="#516075"/>
                </g>
            </g>
        </defs>
    </svg>

    {{-- 1. HERO SECTION --}}
    <section class="gv-hero">
        <div class="gv-ambient-orb gv-orb-1" aria-hidden="true"></div>
        <div class="gv-ambient-orb gv-orb-2" aria-hidden="true"></div>

        <div class="container">
            <div class="gv-hero-grid">
                {{-- Kolom Kiri --}}
                <div>
                    <div class="gv-badge-row">
                        <div class="gv-kicker">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Inspeksi Bangunan Pantai Berbasis AI</span>
                        </div>

                        <button type="button" id="gv-engine-badge" class="gv-engine-status" title="Klik untuk mengecek ulang koneksi server FastAPI YOLOv11s">
                            <span class="gv-engine-dot" aria-hidden="true"></span>
                            <span id="gv-engine-text">Mengecek FastAPI (:8001)...</span>
                        </button>
                    </div>

                    <h1 class="gv-title">
                        Deteksi kerusakan <span class="gv-title-accent">Groin pantai</span> cukup dari satu foto
                    </h1>

                    <p class="gv-lead">
                        Unggah foto struktur Groin pantai (<em>groin</em>) dari kamera HP atau drone. Sistem otomatis menandai bagian batu pelindung yang <strong>rusak</strong> maupun <strong>masih utuh</strong>, lalu menyusun kesimpulan kondisi beserta rekomendasi penanganannya.
                    </p>

                    <div class="gv-actions">
                        <a href="{{ route('scanner') }}" class="gv-btn gv-btn-primary">
                            <span>Mulai Inspeksi Foto</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="#panduan-foto" class="gv-btn gv-btn-secondary">
                            <span>Kriteria Foto &amp; Cara Kerja</span>
                        </a>
                    </div>

                    <div class="gv-highlights">
                        <div>
                            <div class="gv-highlight-title">Slider Sebelum / Sesudah</div>
                            <p class="gv-highlight-desc">Geser kartu di samping untuk melihat cara AI memetakan foto.</p>
                        </div>
                        <div>
                            <div class="gv-highlight-title">2 Kelas Terukur</div>
                            <p class="gv-highlight-desc">Memisahkan titik <em>rusak</em> &amp; <em>tidak rusak</em> lengkap dengan skor keyakinan.</p>
                        </div>
                        <div>
                            <div class="gv-highlight-title">Rekomendasi Teknis</div>
                            <p class="gv-highlight-desc">Ulasan risiko abrasi &amp; saran perbaikan otomatis dari LLM.</p>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Interactive Before/After Slider + Scenario Switcher --}}
                <div class="gv-preview-card" aria-label="Simulasi interaktif perbandingan foto asli dan hasil deteksi AI">
                    <div class="gv-preview-topbar">
                        <div class="gv-scenario-tabs" role="tablist" aria-label="Pilih contoh skenario kondisi Groin">
                            <button type="button" class="gv-scenario-btn is-active" data-scenario="damaged" role="tab" aria-selected="true">
                                Sampel 1: Ujung Rusak
                            </button>
                            <button type="button" class="gv-scenario-btn" data-scenario="intact" role="tab" aria-selected="false">
                                Sampel 2: Struktur Utuh
                            </button>
                        </div>

                        <span id="gv-sim-status" class="gv-status-pill">
                            <span class="gv-status-dot"></span>
                            <span id="gv-sim-status-text">PERLU PERBAIKAN</span>
                        </span>
                    </div>

                    {{-- Before / After Slider Canvas --}}
                    <div class="gv-compare-stage" id="gv-compare-stage">
                        {{-- LAYER 1 (KIRI): FOTO MENTAH / ASLI --}}
                        <svg viewBox="0 0 520 270" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Foto udara asli struktur Groin pantai sebelum deteksi">
                            <use href="#gv-coastal-base"/>
                            <use href="#gv-head-damaged" class="gv-scene-damaged"/>
                            <use href="#gv-head-intact" class="gv-scene-intact gv-is-hidden"/>

                            <rect x="12" y="12" width="84" height="22" rx="5" fill="rgba(15, 23, 42, 0.72)"/>
                            <text x="21" y="27" fill="#f8fafc" font-size="10" font-weight="700" font-family="monospace">FOTO ASLI</text>
                        </svg>

                        {{-- LAYER 2 (KANAN): OVERLAY DETEKSI YOLOv11s --}}
                        <div class="gv-layer-after" id="gv-layer-after">
                            <div class="gv-scan-beam" aria-hidden="true"></div>
                            <svg viewBox="0 0 520 270" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <use href="#gv-coastal-base"/>
                                <use href="#gv-head-damaged" class="gv-scene-damaged"/>
                                <use href="#gv-head-intact" class="gv-scene-intact gv-is-hidden"/>

                                {{-- Grid Tipis Mode Vision --}}
                                <rect width="520" height="270" fill="rgba(8, 47, 73, 0.14)"/>

                                {{-- Deteksi Skenario 1: RUSAK --}}
                                <g class="gv-scene-damaged">
                                    <circle class="gv-svg-radar-pulse" cx="358" cy="133" r="64" fill="url(#gvDangerGlow)"/>
                                    <circle class="gv-svg-hud-ring" cx="358" cy="133" r="73" fill="none" stroke="#fca5a5" stroke-width="1.3" stroke-dasharray="10 8" stroke-opacity="0.75"/>

                                    <rect x="115" y="90" width="176" height="83" rx="6" fill="rgba(22, 163, 74, 0.17)" stroke="#22c55e" stroke-width="2.2"/>
                                    <rect x="115" y="67" width="118" height="23" rx="4" fill="#16a34a"/>
                                    <text x="123" y="83" fill="#ffffff" font-size="10.5" font-weight="700" font-family="monospace">tidak rusak 94%</text>

                                    <rect x="294" y="80" width="128" height="105" rx="6" fill="rgba(239, 68, 68, 0.2)" stroke="#ef4444" stroke-width="2.2"/>
                                    <rect x="294" y="57" width="88" height="23" rx="4" fill="#dc2626"/>
                                    <text x="302" y="73" fill="#ffffff" font-size="10.5" font-weight="700" font-family="monospace">rusak 89%</text>
                                </g>

                                {{-- Deteksi Skenario 2: UTUH --}}
                                <g class="gv-scene-intact gv-is-hidden">
                                    <circle class="gv-svg-radar-pulse" cx="352" cy="131" r="60" fill="url(#gvSafeGlow)"/>
                                    <circle class="gv-svg-hud-ring" cx="352" cy="131" r="70" fill="none" stroke="#86efac" stroke-width="1.3" stroke-dasharray="10 8" stroke-opacity="0.75"/>

                                    <rect x="115" y="90" width="168" height="83" rx="6" fill="rgba(22, 163, 74, 0.17)" stroke="#22c55e" stroke-width="2.2"/>
                                    <rect x="115" y="67" width="118" height="23" rx="4" fill="#16a34a"/>
                                    <text x="123" y="83" fill="#ffffff" font-size="10.5" font-weight="700" font-family="monospace">tidak rusak 96%</text>

                                    <rect x="286" y="90" width="136" height="83" rx="6" fill="rgba(22, 163, 74, 0.17)" stroke="#22c55e" stroke-width="2.2"/>
                                    <rect x="286" y="67" width="118" height="23" rx="4" fill="#16a34a"/>
                                    <text x="294" y="83" fill="#ffffff" font-size="10.5" font-weight="700" font-family="monospace">tidak rusak 92%</text>
                                </g>

                                <rect x="396" y="12" width="112" height="22" rx="5" fill="rgba(2, 132, 199, 0.88)"/>
                                <text x="405" y="27" fill="#ffffff" font-size="10" font-weight="700" font-family="monospace">DETEKSI YOLOv11</text>
                            </svg>
                        </div>

                        {{-- Garis Pembatas & Handle Geser --}}
                        <div class="gv-compare-divider" aria-hidden="true">
                            <div class="gv-compare-handle">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                                    <path d="M15 18l6-6-6-6M9 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>

                        <input type="range" min="0" max="100" value="26" id="gv-compare-input" class="gv-compare-range" aria-label="Geser untuk membandingkan foto asli dengan hasil deteksi YOLOv11">
                    </div>

                    <div class="gv-compare-hint">
                        <span>&larr; Geser slider untuk membandingkan</span>
                        <span>YOLOv11s ONNX (512px)</span>
                    </div>

                    <div class="gv-preview-body">
                        <div class="gv-count-row">
                            <div class="gv-count-box gv-count-danger">
                                <span>Area Rusak</span>
                                <span id="gv-sim-damaged-count" class="gv-mono-num">1 titik</span>
                            </div>
                            <div class="gv-count-box gv-count-success">
                                <span>Area Utuh</span>
                                <span id="gv-sim-intact-count" class="gv-mono-num">1 titik</span>
                            </div>
                        </div>

                        <div class="gv-conf-bar-wrap">
                            <div class="gv-conf-bar-top">
                                <span id="gv-sim-conf-label">Skor Keyakinan Deteksi Utama</span>
                                <span id="gv-sim-conf-val" class="gv-mono-num">89%</span>
                            </div>
                            <div class="gv-conf-track">
                                <div id="gv-sim-conf-fill" class="gv-conf-fill"></div>
                            </div>
                        </div>

                        <div class="gv-ai-note">
                            <div class="gv-ai-note-head">
                                <span style="display:inline-flex; align-items:center; gap:0.35rem;">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#0284c7;">
                                        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                                    </svg>
                                    Ringkasan Analisis LLM
                                </span>
                                <a href="{{ route('scanner') }}" class="gv-mini-link">Uji Foto Anda &rarr;</a>
                            </div>
                            <span id="gv-sim-llm-text">
                                Terdeteksi pergeseran batu pelindung (armor stone) di ujung Groin pantai dengan keyakinan 89%. Disarankan penyusunan ulang batu pelindung pada bagian ujung agar hempasan gelombang tidak memperlebar gerusan.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pembatas Gelombang Bergerak --}}
        <div class="gv-wave-divider" aria-hidden="true">
            <svg viewBox="0 0 1440 90" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,38 C240,84 480,4 720,42 C960,80 1200,12 1440,44 L1440,90 L0,90 Z" fill="rgba(56, 189, 248, 0.22)"/>
                <path d="M0,54 C280,18 520,86 780,48 C1040,10 1260,76 1440,52 L1440,90 L0,90 Z" fill="#dbf0fd"/>
            </svg>
        </div>
    </section>

    {{-- 2. CARA KERJA & PANDUAN FOTO IDEAL --}}
    <section id="cara-kerja" class="gv-section gv-section-steps">
        <div class="container">
            <div class="gv-section-header gv-reveal">
                <span class="gv-section-tag">Alur Pemakaian</span>
                <h2 class="gv-section-title">Cara menggunakan GroinVision dalam 3 langkah</h2>
                <p class="gv-section-desc">
                    Tanpa pengaturan parameter teknis yang rumit. Siapkan foto struktur Groin pantai, lalu ikuti urutan berikut.
                </p>
            </div>

            <div class="gv-steps-grid">
                <article class="gv-step-card gv-reveal">
                    <div class="gv-step-top">
                        <span class="gv-step-badge">LANGKAH 1</span>
                        <span class="gv-icon-box" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <h3>Unggah Foto Groin Pantai</h3>
                    <p>
                        Buka halaman <strong>Scanner</strong>, lalu pilih foto struktur Groin pantai dari kamera HP, kamera digital, atau drone survei.
                    </p>
                </article>

                <article class="gv-step-card gv-reveal">
                    <div class="gv-step-top">
                        <span class="gv-step-badge">LANGKAH 2</span>
                        <span class="gv-icon-box" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 7V5a1 1 0 011-1h2M20 7V5a1 1 0 00-1-1h-2M4 17v2a1 1 0 001 1h2M20 17v2a1 1 0 01-1 1h-2" stroke-linecap="round"/>
                                <rect x="7" y="7" width="10" height="10" rx="2"/>
                            </svg>
                        </span>
                    </div>
                    <h3>Pemindaian Visual YOLOv11s</h3>
                    <p>
                        Layanan FastAPI ONNX memindai citra dan menggambar kotak koordinat pada area <strong>rusak</strong> maupun <strong>tidak rusak</strong>.
                    </p>
                </article>

                <article class="gv-step-card gv-reveal">
                    <div class="gv-step-top">
                        <span class="gv-step-badge">LANGKAH 3</span>
                        <span class="gv-icon-box" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 11l3 3L22 4" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2h11" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                    </div>
                    <h3>Baca Status &amp; Rekomendasi AI</h3>
                    <p>
                        Dapatkan kesimpulan status struktur (<strong>Baik</strong> / <strong>Perlu Perbaikan</strong>) beserta saran penanganan teknis dari model LLM.
                    </p>
                </article>
            </div>

            {{-- Panduan Kriteria Foto Ideal --}}
            <div id="panduan-foto" class="gv-subblock gv-reveal">
                <div class="gv-subblock-head">
                    <div>
                        <h3 class="gv-subblock-title">Kriteria Foto yang Ideal agar Deteksi Akurat</h3>
                        <p class="gv-subblock-sub">Pastikan foto memenuhi panduan berikut sebelum diunggah ke halaman Scanner.</p>
                    </div>
                    <span class="gv-spec-chip">JPG · PNG · WEBP (Maks. 12 MB)</span>
                </div>

                <div class="gv-photo-grid">
                    <div class="gv-photo-card">
                        <div class="gv-photo-card-top">
                            <span class="gv-icon-box" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/>
                                </svg>
                            </span>
                            <h4>Sudut Pandang Jelas</h4>
                        </div>
                        <p>Gunakan foto tampak atas (drone) atau serong menyamping yang memperlihatkan susunan batu/beton Groin secara jelas.</p>
                    </div>

                    <div class="gv-photo-card">
                        <div class="gv-photo-card-top">
                            <span class="gv-icon-box" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                                </svg>
                            </span>
                            <h4>Pencahayaan Cukup</h4>
                        </div>
                        <p>Ambil foto pada siang/pagi hari. Hindari foto malam, kabut tebal, atau pantulan cahaya matahari berlebih di permukaan air.</p>
                    </div>

                    <div class="gv-photo-card">
                        <div class="gv-photo-card-top">
                            <span class="gv-icon-box" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                                </svg>
                            </span>
                            <h4>Objek Tidak Terpotong</h4>
                        </div>
                        <p>Usahakan badan atau ujung Groin masuk utuh di dalam bingkai foto dan tidak terendam pasang tinggi seluruhnya.</p>
                    </div>

                    <div class="gv-photo-card">
                        <div class="gv-photo-card-top">
                            <span class="gv-icon-box" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M12 18v-6M9 15l3-3 3 3"/>
                                </svg>
                            </span>
                            <h4>Resolusi Memadai</h4>
                        </div>
                        <p>Disarankan resolusi minimal <strong>512 &times; 512 piksel</strong> tanpa blur berlebih agar tekstur celah batu dapat dikenali model.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. TECHNOLOGY: ARTI HASIL DETEKSI, CIRI KERUSAKAN & SPESIFIKASI MODEL --}}
    <section id="technology" class="gv-section gv-section-tech">
        <div class="container">
            <div class="gv-section-header gv-reveal">
                <span class="gv-section-tag">Cara Membaca Hasil &amp; Teknologi</span>
                <h2 class="gv-section-title">Ciri kerusakan yang dikenali &amp; spesifikasi model AI</h2>
                <p class="gv-section-desc">
                    Sistem memadukan deteksi visual <strong>YOLOv11s ONNX</strong> dengan interpretasi <strong>OpenRouter LLM</strong> agar hasil pemindaian akurat sekaligus mudah dipahami.
                </p>
            </div>

            <div class="gv-legend-grid">
                <div class="gv-legend-card gv-legend-card-danger gv-reveal">
                    <div class="gv-legend-head">
                        <span class="gv-dot-danger" aria-hidden="true"></span>
                        <h3>Kotak Merah — Kelas "Rusak" (Perlu Perbaikan)</h3>
                    </div>
                    <p>
                        Menunjukkan bagian struktur Groin pantai mengalami degradasi fisik. Bila satu atau lebih kotak merah muncul, status inspeksi ditetapkan <strong>PERLU PERBAIKAN</strong>.
                    </p>
                    <ul class="gv-trait-list">
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            <span><strong>Pergeseran Batu Armor:</strong> Batu pelindung terlepas atau berpindah dari susunan inti.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            <span><strong>Gerusan Ujung Groin:</strong> Runtuhnya bagian ujung (<em>groin head</em>) akibat hantaman ombak.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2"><path d="M12 9v4M12 17h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                            <span><strong>Amblas / Celah Terbuka:</strong> Penurunan elevasi atau retakan lebar pada badan Groin.</span>
                        </li>
                    </ul>
                </div>

                <div class="gv-legend-card gv-legend-card-success gv-reveal">
                    <div class="gv-legend-head">
                        <span class="gv-dot-success" aria-hidden="true"></span>
                        <h3>Kotak Hijau — Kelas "Tidak Rusak" (Kondisi Baik)</h3>
                    </div>
                    <p>
                        Menunjukkan segmen Groin pantai masih tersusun rapat, terkunci stabil, dan belum mengalami perubahan geometri yang membahayakan fungsi pelindung pantai.
                    </p>
                    <ul class="gv-trait-list">
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2.2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span><strong>Susunan Rapat &amp; Terkunci:</strong> Batu armor atau blok beton masih saling mengunci di posisinya.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2.2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span><strong>Garis Struktur Utuh:</strong> Alinyemen Groin dari pangkal pantai ke laut tidak terputus.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2.2"><path d="M20 6L9 17l-5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span><strong>Pemantauan Rutin:</strong> Cukup dilakukan inspeksi berkala pasca-gelombang pasang.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="gv-tech-grid">
                <article class="gv-info-card gv-reveal">
                    <div class="gv-info-meta">YOLOv11s ONNX · 512px · 58.2% mAP@50</div>
                    <h3>Model &amp; Pelatihan Dataset</h3>
                    <p>
                        Dilatih menggunakan dataset citra Groin pantai (84 citra / 117 anotasi objek) dengan <em>Group-Aware Split</em> bebas kebocoran data, optimizer AdamW, serta augmentasi rotasi &plusmn;25&deg; dan kecerahan pesisir.
                    </p>
                </article>

                <article class="gv-info-card gv-reveal">
                    <div class="gv-info-meta">OpenRouter LLM Engineering Insight</div>
                    <h3>Interpretasi Risiko Hidrodinamik</h3>
                    <p>
                        Menerjemahkan koordinat deteksi, jumlah titik rusak, dan skor keyakinan menjadi ringkasan kondisi, potensi dampak abrasi, serta prioritas tindakan perbaikan lapangan.
                    </p>
                </article>

                <article class="gv-info-card gv-reveal">
                    <div class="gv-info-meta">Laravel 12 + FastAPI ONNX Runtime</div>
                    <h3>Arsitektur Microservice Ringan</h3>
                    <p>
                        Inferensi berjalan di FastAPI menggunakan ONNX Runtime tanpa beban library training berat, sementara Laravel menangani antarmuka pengguna dan integrasi API LLM.
                    </p>
                </article>
            </div>

            <div class="gv-disclaimer gv-reveal" role="note">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01" stroke-linecap="round"/>
                </svg>
                <div>
                    <strong>Catatan Teknis Penggunaan (Pre-Screening):</strong>
                    Hasil deteksi GroinVision dirancang sebagai <em>penyaringan awal berbasis citra</em> untuk mempercepat pemetaan titik rawan di lapangan, bukan pengganti pengukuran batimetri atau audit struktural menyeluruh oleh tenaga ahli teknik pantai.
                </div>
            </div>
        </div>
    </section>

    {{-- 4. PROFIL TIM, FAQ INTERAKTIF & CTA --}}
    <section id="about-team" class="gv-section gv-section-about">
        <div class="container">
            <div class="gv-section-header gv-reveal">
                <span class="gv-section-tag">Tentang Proyek &amp; Tim Pengembang</span>
                <h2 class="gv-section-title">Dikembangkan untuk pemantauan infrastruktur pesisir yang lebih cepat</h2>
                <p class="gv-section-desc">
                    Mengintegrasikan pemodelan <em>computer vision</em> pada bangunan pelindung pantai (Groin/<em>groin</em>) dengan aplikasi web yang siap digunakan untuk survei lapangan maupun riset akademik.
                </p>
            </div>

            {{-- Ubah nama anggota, NIM, atau institusi sesuai data tim kamu di bawah ini --}}
            <div class="gv-tech-grid">
                <article class="gv-team-card gv-reveal">
                    <span class="gv-team-role">COMPUTER VISION &amp; MODELING</span>
                    <h3>Riset Dataset &amp; YOLOv11s</h3>
                    <p class="gv-team-sub">Pelatihan Model &amp; Konversi ONNX</p>
                    <p>
                        Bertanggung jawab atas kurasi anotasi citra Groin pantai, strategi augmentasi pencahayaan/rotasi, validasi bebas <em>data leakage</em>, dan ekspor model ONNX.
                    </p>
                </article>

                <article class="gv-team-card gv-reveal">
                    <span class="gv-team-role">BACKEND &amp; AI INTEGRATION</span>
                    <h3>FastAPI &amp; OpenRouter LLM</h3>
                    <p class="gv-team-sub">Arsitektur Layanan &amp; Prompt Teknis</p>
                    <p>
                        Mengembangkan layanan inferensi cepat berbasis Python FastAPI di port 8001 serta perancangan <em>prompt</em> analisis risiko teknik pantai melalui OpenRouter.
                    </p>
                </article>

                <article class="gv-team-card gv-reveal">
                    <span class="gv-team-role">WEB INTERFACE &amp; SURVEY UX</span>
                    <h3>Aplikasi Web Laravel</h3>
                    <p class="gv-team-sub">Antarmuka Inspeksi &amp; Visualisasi</p>
                    <p>
                        Menyusun alur unggah citra, visualisasi kotak penanda kerusakan interaktif, serta penyajian laporan inspeksi yang mudah dipahami pengguna lapangan.
                    </p>
                </article>
            </div>

            {{-- FAQ Interaktif (Accordion) --}}
            <div id="faq" class="gv-faq-wrap gv-reveal">
                <div>
                    <span class="gv-section-tag">Pertanyaan Umum (FAQ)</span>
                    <h3 class="gv-section-title" style="font-size:1.55rem;">Hal yang sering ditanyakan sebelum memindai foto</h3>
                    <p class="gv-section-desc" style="font-size:0.92rem;">
                        Klik pertanyaan di samping untuk melihat penjelasan teknis singkat mengenai penggunaan foto, koneksi layanan AI, dan pembacaan hasil.
                    </p>
                </div>

                <div class="gv-faq-list">
                    <div class="gv-faq-item is-open">
                        <button type="button" class="gv-faq-btn" aria-expanded="true">
                            <span>Apakah harus memakai foto drone, atau bisa dengan kamera HP biasa?</span>
                            <svg class="gv-faq-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="gv-faq-panel">
                            Bisa keduanya. Foto drone tampak atas memberikan cakupan struktur paling menyeluruh, tetapi foto dari kamera HP juga tetap dapat dipindai selama diambil dari sudut yang memperlihatkan susunan batu/beton Groin dengan jelas dan tidak terhalang objek lain.
                        </div>
                    </div>

                    <div class="gv-faq-item">
                        <button type="button" class="gv-faq-btn" aria-expanded="false">
                            <span>Mengapa proses pemindaian dan ringkasan AI memerlukan beberapa detik?</span>
                            <svg class="gv-faq-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="gv-faq-panel">
                            Deteksi gambar di FastAPI ONNX sebenarnya berlangsung dalam hitungan milidetik, kemudian dilanjutkan oleh pengiriman data deteksi ke OpenRouter LLM untuk menyusun analisis risiko dan rekomendasi perbaikan berbahasa Indonesia secara mendalam.
                        </div>
                    </div>

                    <div class="gv-faq-item">
                        <button type="button" class="gv-faq-btn" aria-expanded="false">
                            <span>Apa arti nilai Confidence Score pada hasil deteksi?</span>
                            <svg class="gv-faq-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="gv-faq-panel">
                            Confidence Score merupakan nilai tingkat keyakinan model terhadap prediksi objek yang terdeteksi. Semakin tinggi nilainya, semakin tinggi keyakinan model terhadap prediksi tersebut. Namun, nilai confidence bukan ukuran tingkat keparahan kerusakan maupun jaminan bahwa hasil deteksi sepenuhnya benar.
                        </div>
                    </div>

                    <div class="gv-faq-item">
                        <button type="button" class="gv-faq-btn" aria-expanded="false">
                            <span>Bagaimana jika objek kerusakan tidak terdeteksi?</span>
                            <svg class="gv-faq-chevron" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="gv-faq-panel">
                            Hal tersebut umumnya terjadi jika posisi kamera terlalu jauh, gambar terlalu gelap, atau struktur Groin tertutup buih ombak penuh. Coba unggah foto dengan jarak lebih dekat atau turunkan ambang batas <em>confidence threshold</em> bila opsi tersedia di halaman Scanner.
                        </div>
                    </div>
                </div>
            </div>

            {{-- CTA Banner --}}
            <div id="contact" class="gv-cta-box gv-reveal">
                <div>
                    <h3>Siap menguji deteksi kerusakan Groin pantai?</h3>
                    <p>
                        Buka halaman YOLOv11 Scanner sekarang untuk mengunggah foto, memeriksa kotak hasil deteksi, dan mendapatkan rekomendasi teknis otomatis.
                    </p>
                </div>
                <a href="{{ route('scanner') }}" class="gv-btn gv-btn-light">
                    <span>Buka Halaman Scanner</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var root = document.getElementById('gv-landing-root');
        if (!root) return;

        /* 1. Interactive Before / After Comparison Slider */
        var stage = document.getElementById('gv-compare-stage');
        var rangeInput = document.getElementById('gv-compare-input');
        if (stage && rangeInput) {
            var updateSplit = function (val) {
                stage.style.setProperty('--gv-split', val + '%');
            };
            rangeInput.addEventListener('input', function (e) {
                updateSplit(e.target.value);
            });
            updateSplit(rangeInput.value);
        }

        /* 2. Interactive Sample Scenario Switcher (Damaged vs Intact) */
        var scenarioBtns = root.querySelectorAll('.gv-scenario-btn');
        var damagedNodes = root.querySelectorAll('.gv-scene-damaged');
        var intactNodes = root.querySelectorAll('.gv-scene-intact');
        var statusPill = document.getElementById('gv-sim-status');
        var statusText = document.getElementById('gv-sim-status-text');
        var damagedCount = document.getElementById('gv-sim-damaged-count');
        var intactCount = document.getElementById('gv-sim-intact-count');
        var confVal = document.getElementById('gv-sim-conf-val');
        var confFill = document.getElementById('gv-sim-conf-fill');
        var llmText = document.getElementById('gv-sim-llm-text');

        var scenarios = {
            damaged: {
                isSafe: false,
                status: 'PERLU PERBAIKAN',
                damaged: '1 titik',
                intact: '1 titik',
                conf: '89%',
                llm: 'Terdeteksi pergeseran batu pelindung (armor stone) di ujung Groin pantai dengan keyakinan 89%. Disarankan penyusunan ulang batu pelindung pada bagian ujung agar hempasan gelombang tidak memperlebar gerusan.'
            },
            intact: {
                isSafe: true,
                status: 'KONDISI BAIK',
                damaged: '0 titik',
                intact: '2 titik',
                conf: '94%',
                llm: 'Seluruh susunan batu pelindung dari pangkal hingga ujung Groin terdeteksi rapat dan stabil. Tidak diperlukan perbaikan struktural saat ini; cukup lakukan pemantauan berkala pasca-musim gelombang tinggi.'
            }
        };

        scenarioBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var key = btn.getAttribute('data-scenario');
                var data = scenarios[key];
                if (!data) return;

                scenarioBtns.forEach(function (b) {
                    var active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });

                damagedNodes.forEach(function (n) { n.classList.toggle('gv-is-hidden', data.isSafe); });
                intactNodes.forEach(function (n) { n.classList.toggle('gv-is-hidden', !data.isSafe); });

                if (statusPill) statusPill.classList.toggle('is-safe', data.isSafe);
                if (statusText) statusText.textContent = data.status;
                if (damagedCount) damagedCount.textContent = data.damaged;
                if (intactCount) intactCount.textContent = data.intact;
                if (confVal) confVal.textContent = data.conf;
                if (confFill) {
                    confFill.style.width = data.conf;
                    confFill.classList.toggle('is-safe', data.isSafe);
                }
                if (llmText) llmText.textContent = data.llm;
            });
        });

        /* 3. Live FastAPI Engine Health Check (:8001) */
        var engineBadge = document.getElementById('gv-engine-badge');
        var engineText = document.getElementById('gv-engine-text');
        var baseUrl = (root.getAttribute('data-ai-url') || 'http://127.0.0.1:8001').replace(/\/+$/, '');

        var checkFastApi = function () {
            if (!engineBadge || !engineText) return;
            engineBadge.classList.remove('is-online', 'is-offline');
            engineText.textContent = 'Mengecek FastAPI (:8001)...';

            var tryEndpoint = function (path, fallbackPath) {
                var controller = new AbortController();
                var timer = setTimeout(function () { controller.abort(); }, 2500);

                fetch(baseUrl + path, { method: 'GET', signal: controller.signal })
                    .then(function (res) {
                        clearTimeout(timer);
                        if (res.ok) {
                            engineBadge.classList.add('is-online');
                            engineText.textContent = 'AI Engine Aktif (:8001)';
                        } else if (fallbackPath) {
                            tryEndpoint(fallbackPath, null);
                        } else {
                            throw new Error('Status ' + res.status);
                        }
                    })
                    .catch(function () {
                        clearTimeout(timer);
                        if (fallbackPath) {
                            tryEndpoint(fallbackPath, null);
                        } else {
                            engineBadge.classList.add('is-offline');
                            engineText.textContent = 'FastAPI Belum Aktif (:8001)';
                        }
                    });
            };

            tryEndpoint('/api/health', '/health');
        };

        checkFastApi();
        if (engineBadge) {
            engineBadge.addEventListener('click', checkFastApi);
        }

        /* 4. Interactive FAQ Accordion */
        var faqItems = root.querySelectorAll('.gv-faq-item');
        faqItems.forEach(function (item) {
            var btn = item.querySelector('.gv-faq-btn');
            if (!btn) return;
            btn.addEventListener('click', function () {
                var willOpen = !item.classList.contains('is-open');
                faqItems.forEach(function (other) {
                    other.classList.remove('is-open');
                    var otherBtn = other.querySelector('.gv-faq-btn');
                    if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                });
                if (willOpen) {
                    item.classList.add('is-open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });
        });

        /* 5. Scroll Reveal Animation */
        if ('IntersectionObserver' in window) {
            root.classList.add('gv-js-ready');
            var reveals = root.querySelectorAll('.gv-reveal');
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -25px 0px' });

            reveals.forEach(function (el, idx) {
                el.style.transitionDelay = ((idx % 3) * 75) + 'ms';
                observer.observe(el);
            });
        }
    });
</script>
@endsection
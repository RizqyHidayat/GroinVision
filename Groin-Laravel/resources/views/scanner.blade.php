@extends('layouts.app')

@section('title', 'Inspeksi Kerusakan Groin Berbasis AI — GroinVision')

@section('content')
@php
    $isFastApiReady = !empty($aiHealth['ready']);
    $isLlmConfigured = !empty($llmStatus['configured']);
    $activeModelName = $llmStatus['model'] ?? 'Belum dikonfigurasi';

    if (!$isFastApiReady) {
        $systemStateClass = 'is-err';
        $systemStateLabel = 'Layanan Deteksi Mengalami Gangguan';
    } elseif (!$isLlmConfigured) {
        $systemStateClass = 'is-warn';
        $systemStateLabel = 'Deteksi Siap · LLM Belum Terhubung';
    } else {
        $systemStateClass = 'is-ok';
        $systemStateLabel = 'Sistem Siap Digunakan';
    }
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .gv-scanner-page {
        --gvs-navy-950: #051322;
        --gvs-navy-900: #0a233f;
        --gvs-navy-800: #0e375d;
        --gvs-blue-600: #0284c7;
        --gvs-blue-500: #0ea5e9;
        --gvs-cyan-400: #38bdf8;
        --gvs-teal-600: #0d9488;
        --gvs-ink: #0f172a;
        --gvs-slate-700: #334155;
        --gvs-slate-500: #64748b;
        --gvs-slate-400: #94a3b8;
        --gvs-card-bg: rgba(255, 255, 255, 0.93);
        --gvs-card-border: rgba(148, 197, 233, 0.82);
        --gvs-surface-soft: #f0f7fe;
        --gvs-ok: #15803d;
        --gvs-ok-bg: #dcfce7;
        --gvs-ok-border: #86efac;
        --gvs-warn: #b45309;
        --gvs-warn-bg: #fef3c7;
        --gvs-warn-border: #fcd34d;
        --gvs-err: #dc2626;
        --gvs-err-bg: #fee2e2;
        --gvs-err-border: #fca5a5;
        --gvs-neutral: #475569;
        --gvs-neutral-bg: #f1f5f9;
        --gvs-neutral-border: #cbd5e1;
        --gvs-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        --gvs-mono: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;

        font-family: var(--gvs-sans);
        color: var(--gvs-ink);
        min-height: calc(100vh - 70px);
        background: linear-gradient(180deg, #dbf0fd 0%, #e7f4fd 48%, #d2e9f8 100%);
        position: relative;
        overflow-x: hidden;
        padding-bottom: 4.5rem;
    }

    /* Pola Grid Halus khas Engineering Dashboard */
    .gv-scanner-page::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(to right, rgba(2, 132, 199, 0.055) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(2, 132, 199, 0.055) 1px, transparent 1px);
        background-size: 32px 32px;
        pointer-events: none;
        z-index: 0;
    }

    /* ========== KEYFRAMES ========== */
    @keyframes gvsFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes gvsOrbDrift {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(24px, -14px, 0) scale(1.06); }
    }

    @keyframes gvsPulseOk {
        0% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }

    @keyframes gvsPulseWarn {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }

    @keyframes gvsPulseErr {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    @keyframes gvsFloatIcon {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    @keyframes gvsDashMarch {
        to { background-position: 24px 0, -24px 100%, 0 -24px, 100% 24px; }
    }

    @keyframes gvsLaserSweep {
        0% { top: 2%; opacity: 0.25; }
        12% { opacity: 1; }
        50% { top: 94%; opacity: 1; }
        88% { opacity: 1; }
        100% { top: 2%; opacity: 0.25; }
    }

    @keyframes gvsSpin {
        to { transform: rotate(360deg); }
    }

    @keyframes gvsShimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    @keyframes gvsBtnGradient {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes gvsRippleEffect {
        to { transform: scale(3.5); opacity: 0; }
    }

    @keyframes gvsCheckPop {
        0% { transform: scale(0.6); opacity: 0; }
        70% { transform: scale(1.12); opacity: 1; }
        100% { transform: scale(1); opacity: 1; }
    }

    @keyframes gvsAiGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.28), 0 4px 12px rgba(2, 132, 199, 0.2); }
        50% { box-shadow: 0 0 0 6px rgba(56, 189, 248, 0.12), 0 6px 16px rgba(56, 189, 248, 0.36); }
    }

    .gvs-anim-in {
        animation: gvsFadeUp 360ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    .gvs-delay-1 { animation-delay: 60ms; }
    .gvs-delay-2 { animation-delay: 120ms; }
    .gvs-delay-3 { animation-delay: 180ms; }
    .gvs-delay-4 { animation-delay: 240ms; }

    /* ========== 1. HEADER BANNER (DEEP OCEAN NAVY) ========== */
    .gvs-hero-header {
        position: relative;
        background: linear-gradient(135deg, var(--gvs-navy-950) 0%, var(--gvs-navy-900) 54%, var(--gvs-navy-800) 100%);
        color: #f8fafc;
        padding: 2.6rem 0 4.4rem;
        overflow: hidden;
        z-index: 2;
    }

    .gvs-hero-header::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            radial-gradient(rgba(56, 189, 248, 0.14) 1px, transparent 1px),
            linear-gradient(to right, rgba(56, 189, 248, 0.05) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
        background-size: 28px 28px, 56px 56px, 56px 56px;
        pointer-events: none;
    }

    .gvs-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(64px);
        pointer-events: none;
        animation: gvsOrbDrift 9s ease-in-out infinite;
    }

    .gvs-orb-left {
        width: 320px;
        height: 320px;
        top: -110px;
        left: -60px;
        background: rgba(14, 165, 233, 0.24);
    }

    .gvs-orb-right {
        width: 350px;
        height: 350px;
        bottom: -130px;
        right: -50px;
        background: rgba(13, 148, 136, 0.22);
        animation-delay: -4s;
    }

    .gvs-header-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .gvs-tech-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.9rem;
    }

    .gvs-tech-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.72rem;
        border-radius: 9999px;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.01em;
        background: rgba(14, 165, 233, 0.16);
        color: #7dd3fc;
        border: 1px solid rgba(56, 189, 248, 0.34);
        backdrop-filter: blur(6px);
    }

    .gvs-tech-chip-subtle {
        background: rgba(255, 255, 255, 0.08);
        color: #e2e8f0;
        border-color: rgba(148, 163, 184, 0.28);
    }

    .gvs-page-title {
        font-size: clamp(1.75rem, 3vw, 2.4rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        color: #ffffff;
        margin: 0 0 0.65rem;
    }

    .gvs-page-title span {
        background: linear-gradient(90deg, #7dd3fc 0%, #5eead4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .gvs-page-desc {
        font-size: 0.98rem;
        line-height: 1.62;
        color: #cbd5e1;
        margin: 0;
        max-width: 60ch;
    }

    /* Unified System Status + Technical Detail Popover */
    .gvs-status-cluster {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.55rem;
    }

    .gvs-unified-status {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.55rem 0.95rem;
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid rgba(148, 163, 184, 0.32);
        backdrop-filter: blur(10px);
        color: #f8fafc;
        font-size: 0.83rem;
        font-weight: 600;
    }

    .gvs-pulse-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .gvs-unified-status.is-ok {
        border-color: rgba(74, 222, 128, 0.42);
        background: rgba(20, 83, 45, 0.42);
    }
    .gvs-unified-status.is-ok .gvs-pulse-dot {
        background: #22c55e;
        animation: gvsPulseOk 2s infinite;
    }

    .gvs-unified-status.is-warn {
        border-color: rgba(251, 191, 36, 0.45);
        background: rgba(120, 53, 15, 0.42);
    }
    .gvs-unified-status.is-warn .gvs-pulse-dot {
        background: #f59e0b;
        animation: gvsPulseWarn 2s infinite;
    }

    .gvs-unified-status.is-err {
        border-color: rgba(248, 113, 113, 0.48);
        background: rgba(127, 29, 29, 0.46);
    }
    .gvs-unified-status.is-err .gvs-pulse-dot {
        background: #ef4444;
        animation: gvsPulseErr 2s infinite;
    }

    .gvs-sysdetail-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(148, 163, 184, 0.28);
        color: #bae6fd;
        padding: 0.32rem 0.7rem;
        border-radius: 8px;
        font-family: var(--gvs-sans);
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 200ms ease, border-color 200ms ease;
    }

    .gvs-sysdetail-toggle:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(125, 211, 252, 0.5);
    }

    .gvs-sysdetail-drawer {
        position: absolute;
        top: calc(100% + 0.5rem);
        right: 0;
        width: 310px;
        padding: 0.9rem 1rem;
        border-radius: 12px;
        background: rgba(10, 35, 63, 0.97);
        border: 1px solid rgba(56, 189, 248, 0.4);
        box-shadow: 0 18px 36px -10px rgba(2, 12, 27, 0.65);
        backdrop-filter: blur(12px);
        z-index: 30;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px);
        transition: opacity 200ms ease, transform 200ms ease, visibility 200ms ease;
    }

    .gvs-status-cluster:hover .gvs-sysdetail-drawer,
    .gvs-status-cluster.is-open .gvs-sysdetail-drawer {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .gvs-sysdetail-title {
        font-size: 0.74rem;
        font-weight: 700;
        color: #7dd3fc;
        margin-bottom: 0.55rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .gvs-tech-pills-stack {
        display: grid;
        gap: 0.45rem;
    }

    .gvs-tech-pill {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.42rem 0.65rem;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid rgba(148, 163, 184, 0.24);
        font-size: 0.75rem;
        color: #cbd5e1;
    }

    .gvs-tech-pill-left {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }

    .gvs-tech-pill .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #94a3b8;
    }
    .gvs-tech-pill.is-ok .status-dot { background: #22c55e; }
    .gvs-tech-pill.is-warn .status-dot { background: #f59e0b; }
    .gvs-tech-pill.is-err .status-dot { background: #ef4444; }

    .gvs-tech-pill strong {
        font-family: var(--gvs-mono);
        font-size: 0.72rem;
        color: #f8fafc;
        max-width: 145px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .gvs-header-wave {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        line-height: 0;
        pointer-events: none;
    }

    .gvs-header-wave svg {
        display: block;
        width: 100%;
        height: 36px;
    }

    /* ========== MAIN CONTAINER & STEPPER ========== */
    .gvs-main-wrap {
        position: relative;
        z-index: 3;
        margin-top: -1.65rem;
    }

    .gvs-stepper-card {
        background: var(--gvs-card-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--gvs-card-border);
        border-radius: 16px;
        padding: 1.15rem 1.35rem;
        box-shadow: 0 14px 32px -14px rgba(10, 35, 63, 0.16);
        margin-bottom: 1.35rem;
    }

    .gvs-stepper-track {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.85rem;
        position: relative;
    }

    .gvs-step-item {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.65rem 0.8rem;
        border-radius: 12px;
        background: rgba(241, 245, 249, 0.65);
        border: 1px solid transparent;
        transition: background-color 260ms ease, border-color 260ms ease, transform 220ms ease, box-shadow 260ms ease;
        cursor: pointer;
        text-align: left;
    }

    .gvs-step-item:hover {
        transform: translateY(-2px);
        background: #f8fbff;
    }

    .gvs-step-icon-wrap {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #e2e8f0;
        color: var(--gvs-slate-500);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: background-color 260ms ease, color 260ms ease, box-shadow 260ms ease;
    }

    .gvs-step-check {
        display: none;
    }

    .gvs-step-meta {
        min-width: 0;
        flex: 1;
    }

    .gvs-step-num {
        font-family: var(--gvs-mono);
        font-size: 0.68rem;
        font-weight: 700;
        color: var(--gvs-slate-500);
        letter-spacing: 0.02em;
    }

    .gvs-step-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--gvs-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gvs-step-desc {
        font-size: 0.73rem;
        color: var(--gvs-slate-500);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gvs-step-bar {
        position: absolute;
        left: 10px;
        right: 10px;
        bottom: 0;
        height: 2.5px;
        border-radius: 999px;
        background: transparent;
        overflow: hidden;
    }

    .gvs-step-bar-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, var(--gvs-blue-600), var(--gvs-cyan-400));
        transition: width 320ms ease;
    }

    /* Step Active */
    .gvs-step-item.is-active {
        background: #eff8ff;
        border-color: #7dd3fc;
        box-shadow: 0 8px 20px -12px rgba(2, 132, 199, 0.35);
    }

    .gvs-step-item.is-active .gvs-step-icon-wrap {
        background: linear-gradient(135deg, var(--gvs-blue-600), var(--gvs-blue-500));
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(2, 132, 199, 0.45);
    }

    .gvs-step-item.is-active .gvs-step-num {
        color: var(--gvs-blue-600);
    }

    .gvs-step-item.is-active .gvs-step-bar-fill {
        width: 65%;
    }

    .gvs-step-item.is-processing .gvs-step-bar-fill {
        width: 100%;
        background: linear-gradient(90deg, var(--gvs-blue-600), var(--gvs-cyan-400), var(--gvs-blue-600));
        background-size: 200% 100%;
        animation: gvsShimmer 1.6s linear infinite;
    }

    /* Step Completed */
    .gvs-step-item.is-done {
        background: rgba(240, 253, 244, 0.82);
        border-color: #bbf7d0;
    }

    .gvs-step-item.is-done .gvs-step-icon-wrap {
        background: var(--gvs-ok);
        color: #ffffff;
    }

    .gvs-step-item.is-done .gvs-step-default-icon {
        display: none;
    }

    .gvs-step-item.is-done .gvs-step-check {
        display: block;
        animation: gvsCheckPop 280ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .gvs-step-item.is-done .gvs-step-num {
        color: var(--gvs-ok);
    }

    .gvs-step-item.is-done .gvs-step-bar-fill {
        width: 100%;
        background: var(--gvs-ok);
    }

    /* Global Alert Box */
    .gvs-alert-banner {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 0.9rem 1.15rem;
        border-radius: 12px;
        margin-bottom: 1.25rem;
        background: var(--gvs-err-bg);
        border: 1px solid var(--gvs-err-border);
        color: #991b1b;
        font-size: 0.875rem;
        font-weight: 600;
        box-shadow: 0 8px 20px -12px rgba(220, 38, 38, 0.25);
    }

    /* ========== 2-COLUMN WORKSPACE GRID ========== */
    .gvs-workspace-grid {
        display: grid;
        grid-template-columns: 1.02fr 0.98fr;
        gap: 1.4rem;
        align-items: start;
    }

    .gvs-card {
        background: var(--gvs-card-bg);
        backdrop-filter: blur(12px);
        border: 1px solid var(--gvs-card-border);
        border-radius: 16px;
        padding: 1.4rem;
        box-shadow: 0 12px 30px -14px rgba(10, 35, 63, 0.14);
        transition: transform 240ms ease, box-shadow 240ms ease, border-color 240ms ease;
    }

    .gvs-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 36px -14px rgba(2, 132, 199, 0.2);
        border-color: #7dd3fc;
    }

    .gvs-results-col {
        display: grid;
        gap: 1.4rem;
    }

    .gvs-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        flex-wrap: wrap;
        margin-bottom: 1.15rem;
    }

    .gvs-card-title-group {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .gvs-card-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: linear-gradient(135deg, #e0f2fe, #dbeafe);
        border: 1px solid #bae6fd;
        color: var(--gvs-blue-600);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gvs-card-icon-ai {
        background: linear-gradient(135deg, var(--gvs-navy-900), var(--gvs-blue-600));
        border-color: #38bdf8;
        color: #e0f2fe;
        animation: gvsAiGlow 3.2s ease-in-out infinite;
    }

    .gvs-card-title {
        font-size: 1.06rem;
        font-weight: 800;
        color: var(--gvs-ink);
        margin: 0;
        line-height: 1.25;
    }

    .gvs-card-subtitle {
        font-size: 0.77rem;
        color: var(--gvs-slate-500);
        margin: 0.15rem 0 0;
    }

    /* Modern Toggle Switch */
    .gvs-switch-label {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        cursor: pointer;
        user-select: none;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--gvs-slate-700);
        padding: 0.32rem 0.6rem;
        border-radius: 8px;
        background: var(--gvs-surface-soft);
        border: 1px solid #dbeafe;
    }

    .gvs-switch-input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }

    .gvs-switch-track {
        position: relative;
        width: 36px;
        height: 20px;
        background: #cbd5e1;
        border-radius: 999px;
        transition: background-color 200ms ease;
        flex-shrink: 0;
    }

    .gvs-switch-track::after {
        content: "";
        position: absolute;
        top: 2px;
        left: 2px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.25);
        transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gvs-switch-input:checked + .gvs-switch-track {
        background: var(--gvs-blue-600);
    }

    .gvs-switch-input:checked + .gvs-switch-track::after {
        transform: translateX(16px);
    }

    .gvs-switch-input:focus-visible + .gvs-switch-track {
        outline: 2px solid var(--gvs-blue-500);
        outline-offset: 2px;
    }

    /* ========== 4. UPLOAD & PREVIEW ZONE ========== */
    .gvs-dropzone {
        position: relative;
        min-height: 295px;
        border-radius: 14px;
        background:
            linear-gradient(90deg, var(--gvs-blue-500) 50%, transparent 50%) 0 0 / 14px 2px repeat-x,
            linear-gradient(90deg, var(--gvs-blue-500) 50%, transparent 50%) 0 100% / 14px 2px repeat-x,
            linear-gradient(0deg, var(--gvs-blue-500) 50%, transparent 50%) 0 0 / 2px 14px repeat-y,
            linear-gradient(0deg, var(--gvs-blue-500) 50%, transparent 50%) 100% 0 / 2px 14px repeat-y,
            linear-gradient(180deg, #f4faff 0%, #eaf4fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        cursor: pointer;
        overflow: hidden;
        transition: background-color 220ms ease, box-shadow 220ms ease, transform 200ms ease;
    }

    .gvs-dropzone:hover,
    .gvs-dropzone.is-dragover {
        animation: gvsDashMarch 0.85s linear infinite;
        box-shadow: inset 0 0 0 1px rgba(14, 165, 233, 0.25), 0 10px 26px -12px rgba(2, 132, 199, 0.28);
    }

    .gvs-dropzone.is-dragover {
        background-color: #e0f2fe;
        transform: scale(1.008);
    }

    .gvs-dropzone.has-image {
        background: #07192e;
        padding: 0.85rem;
        cursor: default;
        animation: none;
        border: 1px solid #1e3a5f;
    }

    .gvs-dropzone-placeholder {
        text-align: center;
        max-width: 390px;
    }

    .gvs-upload-icon-orb {
        width: 60px;
        height: 60px;
        margin: 0 auto 0.95rem;
        border-radius: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #e0f2fe 100%);
        border: 1px solid #7dd3fc;
        color: var(--gvs-blue-600);
        box-shadow: 0 10px 22px -8px rgba(2, 132, 199, 0.32);
        display: flex;
        align-items: center;
        justify-content: center;
        animation: gvsFloatIcon 3.2s ease-in-out infinite;
    }

    .gvs-dropzone-placeholder h3 {
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--gvs-ink);
        margin: 0 0 0.35rem;
    }

    .gvs-dropzone-placeholder p {
        font-size: 0.82rem;
        color: var(--gvs-slate-500);
        margin: 0 0 0.9rem;
        line-height: 1.5;
    }

    .gvs-format-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.7rem;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid #bae6fd;
        font-family: var(--gvs-mono);
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--gvs-blue-600);
    }

    /* Preview Stage + Bounding Box Alignment + Laser Scanner */
    .gvs-preview-stage {
        display: none;
        width: 100%;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .gvs-preview-stage.is-visible {
        display: flex;
    }

    .gvs-preview-frame {
        position: relative;
        display: inline-block;
        max-width: 100%;
        line-height: 0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
    }

    #previewImage {
        display: block;
        max-width: 100%;
        max-height: 430px;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    #bboxCanvas {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 2;
    }

    /* 5. AI Scanning Overlay */
    .gvs-scan-overlay {
        position: absolute;
        inset: 0;
        z-index: 4;
        pointer-events: none;
        opacity: 0;
        visibility: hidden;
        transition: opacity 220ms ease, visibility 220ms ease;
        background-image:
            linear-gradient(to right, rgba(56, 189, 248, 0.14) 1px, transparent 1px),
            linear-gradient(to bottom, rgba(56, 189, 248, 0.14) 1px, transparent 1px);
        background-size: 24px 24px;
        background-color: rgba(5, 19, 34, 0.28);
    }

    .gvs-preview-stage.is-scanning .gvs-scan-overlay {
        opacity: 1;
        visibility: visible;
    }

    .gvs-laser-line {
        position: absolute;
        left: 0;
        right: 0;
        height: 2.5px;
        background: linear-gradient(90deg, transparent 0%, #38bdf8 18%, #ffffff 50%, #38bdf8 82%, transparent 100%);
        box-shadow: 0 0 16px 4px rgba(56, 189, 248, 0.85);
        animation: gvsLaserSweep 2.6s ease-in-out infinite;
    }

    .gvs-hud-corner {
        position: absolute;
        width: 18px;
        height: 18px;
        border-color: #38bdf8;
        border-style: solid;
    }
    .gvs-hud-tl { top: 10px; left: 10px; border-width: 2.5px 0 0 2.5px; border-top-left-radius: 4px; }
    .gvs-hud-tr { top: 10px; right: 10px; border-width: 2.5px 2.5px 0 0; border-top-right-radius: 4px; }
    .gvs-hud-bl { bottom: 10px; left: 10px; border-width: 0 0 2.5px 2.5px; border-bottom-left-radius: 4px; }
    .gvs-hud-br { bottom: 10px; right: 10px; border-width: 0 2.5px 2.5px 0; border-bottom-right-radius: 4px; }

    .gvs-scan-live-pill {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.42rem 0.88rem;
        border-radius: 999px;
        background: rgba(5, 19, 34, 0.88);
        border: 1px solid rgba(56, 189, 248, 0.55);
        color: #e0f2fe;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
        backdrop-filter: blur(8px);
    }

    .gvs-mini-spinner {
        width: 13px;
        height: 13px;
        border: 2px solid rgba(125, 211, 252, 0.3);
        border-top-color: #38bdf8;
        border-radius: 50%;
        animation: gvsSpin 0.8s linear infinite;
    }

    /* File Info Card + Change/Remove Actions */
    .gvs-file-card {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.85rem;
        padding: 0.7rem 0.9rem;
        border-radius: 11px;
        background: var(--gvs-surface-soft);
        border: 1px solid #bae6fd;
    }

    .gvs-file-card.is-visible {
        display: flex;
    }

    .gvs-file-details {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        min-width: 0;
    }

    .gvs-file-badge-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #bae6fd;
        color: var(--gvs-blue-600);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .gvs-file-name {
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--gvs-ink);
        max-width: 220px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .gvs-file-sub {
        font-family: var(--gvs-mono);
        font-size: 0.72rem;
        color: var(--gvs-slate-500);
    }

    .gvs-file-actions {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .gvs-mini-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.36rem 0.68rem;
        border-radius: 8px;
        font-family: var(--gvs-sans);
        font-size: 0.76rem;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: var(--gvs-slate-700);
        cursor: pointer;
        transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease;
    }

    .gvs-mini-btn:hover:not(:disabled) {
        background: #f8fafc;
        border-color: #94a3b8;
    }

    .gvs-mini-btn-danger:hover:not(:disabled) {
        background: var(--gvs-err-bg);
        border-color: var(--gvs-err-border);
        color: var(--gvs-err);
    }

    /* Photo Tips Strip */
    .gvs-photo-tips {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        margin-top: 0.85rem;
        padding: 0.65rem 0.85rem;
        border-radius: 10px;
        background: rgba(224, 242, 254, 0.55);
        border: 1px solid rgba(125, 211, 252, 0.55);
        font-size: 0.78rem;
        line-height: 1.5;
        color: var(--gvs-slate-700);
    }

    .gvs-photo-tips svg {
        color: var(--gvs-blue-600);
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Controls & Primary CTA */
    .gvs-controls-area {
        margin-top: 1.1rem;
        padding-top: 1.1rem;
        border-top: 1px solid #e2e8f0;
        display: grid;
        gap: 1rem;
    }

    .gvs-fields-grid {
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 0.9rem;
    }

    .gvs-field-box {
        background: #f8fbff;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        padding: 0.72rem 0.88rem;
    }

    .gvs-field-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--gvs-slate-700);
        margin-bottom: 0.45rem;
    }

    .gvs-conf-pill {
        font-family: var(--gvs-mono);
        font-size: 0.74rem;
        font-weight: 700;
        padding: 0.12rem 0.48rem;
        border-radius: 6px;
        background: #e0f2fe;
        color: var(--gvs-blue-600);
    }

    .gvs-range {
        width: 100%;
        accent-color: var(--gvs-blue-600);
        cursor: pointer;
    }

    .gvs-field-hint {
        font-size: 0.71rem;
        color: var(--gvs-slate-500);
        margin-top: 0.25rem;
    }

    .gvs-text-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0.5rem 0.72rem;
        font-family: var(--gvs-sans);
        font-size: 0.82rem;
        color: var(--gvs-ink);
        background: #ffffff;
        transition: border-color 180ms ease, box-shadow 180ms ease;
    }

    .gvs-text-input:focus {
        outline: none;
        border-color: var(--gvs-blue-500);
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.16);
    }

    .gvs-action-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .gvs-btn {
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        padding: 0.82rem 1.25rem;
        border-radius: 11px;
        font-family: var(--gvs-sans);
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: transform 180ms ease, box-shadow 200ms ease, background-color 200ms ease, opacity 180ms ease;
    }

    .gvs-btn:active:not(:disabled) {
        transform: scale(0.985);
    }

    .gvs-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    .gvs-btn-secondary {
        background: #ffffff;
        color: var(--gvs-slate-700);
        border: 1px solid #cbd5e1;
    }

    .gvs-btn-secondary:hover:not(:disabled) {
        background: #f8fafc;
        border-color: #94a3b8;
        transform: translateY(-1px);
    }

    .gvs-btn-primary {
        flex: 1;
        border: 1px solid rgba(125, 211, 252, 0.45);
        color: #ffffff;
        background: linear-gradient(120deg, #0369a1 0%, #0ea5e9 50%, #0284c7 100%);
        background-size: 200% 200%;
        animation: gvsBtnGradient 5s ease infinite;
        box-shadow: 0 10px 22px -6px rgba(2, 132, 199, 0.5);
    }

    .gvs-btn-primary:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px -6px rgba(2, 132, 199, 0.65);
    }

    .gvs-ripple-wave {
        position: absolute;
        border-radius: 50%;
        transform: scale(0);
        background: rgba(255, 255, 255, 0.38);
        pointer-events: none;
        animation: gvsRippleEffect 520ms ease-out forwards;
    }

    .gvs-spinner {
        width: 17px;
        height: 17px;
        border: 2.2px solid rgba(255, 255, 255, 0.35);
        border-top-color: #ffffff;
        border-radius: 50%;
        animation: gvsSpin 0.75s linear infinite;
    }

    /* ========== STATUS BADGES (CONSISTENT 4-COLOR SEMANTICS) ========== */
    .status-banner {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.32rem 0.78rem;
        border-radius: 999px;
        font-family: var(--gvs-mono);
        font-size: 0.73rem;
        font-weight: 700;
        letter-spacing: 0.01em;
    }

    .status-banner::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-ok {
        background: var(--gvs-ok-bg);
        color: var(--gvs-ok);
        border: 1px solid var(--gvs-ok-border);
    }

    .status-warn {
        background: var(--gvs-warn-bg);
        color: var(--gvs-warn);
        border: 1px solid var(--gvs-warn-border);
    }

    .status-danger {
        background: var(--gvs-err-bg);
        color: var(--gvs-err);
        border: 1px solid var(--gvs-err-border);
    }

    .status-neutral {
        background: var(--gvs-neutral-bg);
        color: var(--gvs-neutral);
        border: 1px solid var(--gvs-neutral-border);
    }

    /* ========== EMPTY STATES & SKELETON SHIMMER ========== */
    .gvs-empty-box {
        text-align: center;
        padding: 1.9rem 1.25rem;
        border-radius: 13px;
        background: linear-gradient(180deg, #f8fbff 0%, #eff7fe 100%);
        border: 1px dashed #bae6fd;
    }

    .gvs-empty-illus {
        width: 58px;
        height: 58px;
        margin: 0 auto 0.85rem;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #bae6fd;
        color: var(--gvs-blue-600);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 18px -10px rgba(2, 132, 199, 0.3);
    }

    .gvs-empty-box h3 {
        font-size: 0.94rem;
        font-weight: 800;
        color: var(--gvs-ink);
        margin: 0 0 0.35rem;
    }

    .gvs-empty-box p {
        font-size: 0.82rem;
        line-height: 1.55;
        color: var(--gvs-slate-500);
        margin: 0 auto;
        max-width: 44ch;
    }

    .gvs-skeleton-wrap {
        display: none;
        gap: 0.8rem;
    }

    .gvs-skeleton-wrap.is-active {
        display: grid;
    }

    .gvs-skel-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.65rem;
    }

    .gvs-skel-block {
        border-radius: 10px;
        background: linear-gradient(90deg, #e2eef8 25%, #f1f7fd 50%, #e2eef8 75%);
        background-size: 200% 100%;
        animation: gvsShimmer 1.4s ease-in-out infinite;
    }

    /* ========== 6. YOLOv11 INSPECTION DASHBOARD ========== */
    .gvs-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.65rem;
        margin-bottom: 0.95rem;
    }

    .gvs-stat-card {
        background: #f8fbff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 0.75rem 0.8rem;
        transition: transform 180ms ease, border-color 180ms ease;
    }

    .gvs-stat-card:hover {
        transform: translateY(-2px);
        border-color: #7dd3fc;
    }

    .gvs-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--gvs-slate-500);
        margin-bottom: 0.35rem;
    }

    .gvs-stat-val {
        font-family: var(--gvs-mono);
        font-variant-numeric: tabular-nums;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--gvs-ink);
        line-height: 1.15;
    }

    .gvs-stat-card.is-danger-tint {
        background: #fef2f2;
        border-color: #fecaca;
    }
    .gvs-stat-card.is-danger-tint .gvs-stat-val { color: var(--gvs-err); }

    .gvs-stat-card.is-ok-tint {
        background: #f0fdf4;
        border-color: #bbf7d0;
    }
    .gvs-stat-card.is-ok-tint .gvs-stat-val { color: var(--gvs-ok); }

    /* Confidence Summary + Class Tags */
    .gvs-conf-summary {
        background: var(--gvs-surface-soft);
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        margin-bottom: 0.95rem;
    }

    .gvs-conf-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.79rem;
        font-weight: 700;
        color: var(--gvs-slate-700);
        margin-bottom: 0.45rem;
    }

    .gvs-conf-val {
        font-family: var(--gvs-mono);
        font-variant-numeric: tabular-nums;
        color: var(--gvs-blue-600);
    }

    .gvs-progress-track {
        height: 8px;
        border-radius: 999px;
        background: #dbeafe;
        overflow: hidden;
    }

    .gvs-progress-fill {
        height: 100%;
        width: 0%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--gvs-blue-600), var(--gvs-cyan-400));
        transition: width 420ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gvs-findings-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.65rem;
        padding-top: 0.6rem;
        border-top: 1px solid rgba(148, 197, 233, 0.45);
        font-size: 0.75rem;
        color: var(--gvs-slate-500);
    }

    .gvs-class-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.38rem;
    }

    .gvs-class-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.18rem 0.55rem;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .gvs-class-chip.is-rusak {
        background: var(--gvs-err-bg);
        color: #b91c1c;
        border: 1px solid var(--gvs-err-border);
    }

    .gvs-class-chip.is-baik {
        background: var(--gvs-ok-bg);
        color: #166534;
        border: 1px solid var(--gvs-ok-border);
    }

    /* Annotated Result Snapshot inside Dashboard */
    .gvs-snapshot-card {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #07192e;
        margin-bottom: 0.95rem;
    }

    .gvs-snapshot-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.55rem 0.85rem;
        background: #f8fbff;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--gvs-slate-700);
    }

    .gvs-snapshot-img-wrap {
        max-height: 210px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        cursor: zoom-in;
    }

    .gvs-snapshot-img-wrap img {
        display: block;
        max-width: 100%;
        max-height: 210px;
        width: auto;
        height: auto;
        object-fit: contain;
    }

    /* Detection Item List */
    .gvs-detection-list {
        display: grid;
        gap: 0.55rem;
        max-height: 250px;
        overflow-y: auto;
        padding-right: 2px;
    }

    .gvs-det-item {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 0.65rem;
        align-items: center;
        padding: 0.68rem 0.85rem;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: border-color 180ms ease, background-color 180ms ease, transform 180ms ease;
        animation: gvsFadeUp 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .gvs-det-item:hover {
        border-color: #38bdf8;
        background: #f4faff;
        transform: translateX(2px);
    }

    .gvs-det-tag {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.83rem;
        font-weight: 700;
        color: var(--gvs-ink);
    }

    .gvs-swatch {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        flex-shrink: 0;
    }
    .gvs-swatch.rusak { background: #ef4444; }
    .gvs-swatch.baik { background: #10b981; }

    .gvs-det-bar {
        margin-top: 0.35rem;
        height: 5px;
        width: 100%;
        max-width: 180px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .gvs-det-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 380ms ease;
    }
    .gvs-det-bar-fill.rusak { background: #ef4444; }
    .gvs-det-bar-fill.baik { background: #10b981; }

    .gvs-det-right {
        text-align: right;
        font-family: var(--gvs-mono);
        font-variant-numeric: tabular-nums;
    }

    .gvs-det-pct {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--gvs-ink);
    }

    .gvs-det-coords {
        font-size: 0.7rem;
        color: var(--gvs-slate-500);
    }

    /* ========== 7. ANALISIS TEKNIS AI (ACCORDION) ========== */
    .gvs-refresh-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.45rem 0.85rem;
        border-radius: 9px;
        font-family: var(--gvs-sans);
        font-size: 0.78rem;
        font-weight: 700;
        background: #ffffff;
        color: var(--gvs-slate-700);
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease;
    }

    .gvs-refresh-btn:hover:not(:disabled) {
        background: #eff8ff;
        border-color: #7dd3fc;
        color: var(--gvs-blue-600);
    }

    .gvs-refresh-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .gvs-refresh-btn.is-loading svg {
        animation: gvsSpin 0.85s linear infinite;
    }

    .gvs-analysis-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.9rem;
        flex-wrap: wrap;
        margin-bottom: 0.95rem;
        padding: 0.85rem 0.95rem;
        border: 1px solid #cfe5f7;
        border-radius: 12px;
        background: linear-gradient(115deg, #f4faff 0%, #edf7ff 58%, #f0fdfa 100%);
    }

    .gvs-analysis-intro-copy {
        flex: 1 1 250px;
        min-width: 0;
    }

    .gvs-analysis-kicker {
        display: block;
        margin-bottom: 0.22rem;
        color: var(--gvs-blue-600);
        font-size: 0.66rem;
        font-weight: 800;
        letter-spacing: 0.09em;
        text-transform: uppercase;
    }

    .gvs-analysis-intro-copy p {
        margin: 0;
        color: var(--gvs-slate-700);
        font-size: 0.78rem;
        line-height: 1.55;
    }

    .gvs-analysis-intro-copy strong {
        color: var(--gvs-ink);
    }

    .gvs-analysis-flow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.38rem;
    }

    .gvs-analysis-step {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.34rem 0.55rem;
        border: 1px solid #d5e7f6;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.82);
        color: var(--gvs-slate-700);
        font-size: 0.69rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .gvs-analysis-step b {
        color: var(--gvs-blue-600);
        font-family: var(--gvs-mono);
        font-size: 0.66rem;
    }

    .gvs-llm-warning {
        display: none;
        padding: 0.9rem 1.05rem;
        border-radius: 12px;
        background: var(--gvs-warn-bg);
        border: 1px solid var(--gvs-warn-border);
        color: #92400e;
        font-size: 0.83rem;
        line-height: 1.55;
    }

    .gvs-llm-warning.is-info {
        background: #eff6ff;
        border-color: #bfdbfe;
        color: #1e40af;
    }

    .gvs-llm-warning strong {
        display: block;
        margin-bottom: 0.2rem;
    }

    .gvs-llm-warning small {
        display: block;
        margin-top: 0.35rem;
        color: inherit;
        opacity: 0.82;
        font-size: 0.73rem;
    }

    .gvs-evidence-card {
        padding: 0.9rem 1rem;
        border: 1px solid #cfe3f7;
        border-radius: 12px;
        background: #f8fbff;
    }

    .gvs-evidence-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        flex-wrap: wrap;
        margin-bottom: 0.72rem;
    }

    .gvs-evidence-title {
        color: var(--gvs-ink);
        font-size: 0.82rem;
        font-weight: 800;
    }

    .gvs-evidence-source {
        display: inline-flex;
        align-items: center;
        padding: 0.2rem 0.5rem;
        border-radius: 999px;
        background: #e0f2fe;
        border: 1px solid #bae6fd;
        color: #0369a1;
        font-size: 0.65rem;
        font-weight: 800;
    }

    .gvs-evidence-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.55rem;
    }

    .gvs-evidence-metric {
        min-width: 0;
        padding: 0.62rem 0.7rem;
        border: 1px solid #e1edf8;
        border-radius: 9px;
        background: #ffffff;
    }

    .gvs-evidence-value {
        display: block;
        color: var(--gvs-ink);
        font-family: var(--gvs-mono);
        font-size: 1.05rem;
        font-weight: 800;
        line-height: 1.25;
    }

    .gvs-evidence-label {
        display: block;
        margin-top: 0.18rem;
        color: var(--gvs-slate-500);
        font-size: 0.68rem;
        line-height: 1.35;
    }

    .gvs-evidence-note,
    .gvs-llm-source-note {
        margin: 0.7rem 0 0;
        padding-top: 0.65rem;
        border-top: 1px solid #e1edf8;
        color: var(--gvs-slate-500);
        font-size: 0.73rem;
        line-height: 1.55;
    }

    .gvs-llm-placeholder {
        padding: 0.85rem 0.95rem;
        border: 1px dashed #bfdbfe;
        border-radius: 11px;
        background: #ffffff;
        color: var(--gvs-slate-700);
        font-size: 0.79rem;
        line-height: 1.55;
    }

    .gvs-llm-placeholder strong {
        display: block;
        margin-bottom: 0.2rem;
        color: var(--gvs-ink);
    }

    .gvs-llm-stack {
        display: none;
        flex-direction: column;
        gap: 0.68rem;
    }

    .gvs-prio-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.7rem 0.95rem;
        border-radius: 11px;
        background: var(--gvs-surface-soft);
        border: 1px solid #bae6fd;
    }

    .gvs-acc-card {
        border: 1px solid #dbeafe;
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
        transition: border-color 200ms ease, box-shadow 200ms ease;
        animation: gvsFadeUp 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .gvs-acc-card.is-open {
        border-color: #93c5fd;
        box-shadow: 0 6px 16px -10px rgba(2, 132, 199, 0.18);
    }

    .gvs-acc-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.82rem 1rem;
        border: none;
        background: #f8fbff;
        color: var(--gvs-ink);
        font-family: var(--gvs-sans);
        font-size: 0.86rem;
        font-weight: 700;
        text-align: left;
        cursor: pointer;
        transition: background-color 180ms ease;
    }

    .gvs-acc-trigger:hover {
        background: #eff8ff;
    }

    .gvs-acc-title-left {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
    }

    .gvs-acc-title-left svg {
        color: var(--gvs-blue-600);
        flex-shrink: 0;
    }

    .gvs-acc-chevron {
        color: var(--gvs-slate-500);
        transition: transform 240ms ease;
        flex-shrink: 0;
    }

    .gvs-acc-card.is-open .gvs-acc-chevron {
        transform: rotate(180deg);
        color: var(--gvs-blue-600);
    }

    .gvs-acc-grid {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows 250ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .gvs-acc-card.is-open .gvs-acc-grid {
        grid-template-rows: 1fr;
    }

    .gvs-acc-inner {
        overflow: hidden;
    }

    .gvs-acc-content {
        padding: 0.85rem 1rem 1rem;
        border-top: 1px solid #eef4fb;
        font-size: 0.855rem;
        line-height: 1.65;
        color: var(--gvs-slate-700);
    }

    .gvs-acc-content p {
        margin: 0;
    }

    .gvs-action-list {
        margin: 0;
        padding-left: 1.15rem;
        display: grid;
        gap: 0.42rem;
    }

    .gvs-disclaimer-note {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        margin-top: 1rem;
        padding: 0.72rem 0.9rem;
        border-radius: 10px;
        background: #f1f7fd;
        border: 1px solid #cfe3f7;
        font-size: 0.76rem;
        line-height: 1.5;
        color: var(--gvs-slate-500);
    }

    .gvs-disclaimer-note svg {
        color: var(--gvs-blue-600);
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Fullscreen Lightbox Modal for Annotated Result */
    .gvs-lightbox {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(5, 19, 34, 0.86);
        backdrop-filter: blur(8px);
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }

    .gvs-lightbox.is-open {
        display: flex;
    }

    .gvs-lightbox-inner {
        position: relative;
        max-width: 92vw;
        max-height: 90vh;
        background: #07192e;
        border: 1px solid rgba(125, 211, 252, 0.4);
        border-radius: 14px;
        padding: 0.75rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
    }

    .gvs-lightbox-inner img {
        display: block;
        max-width: 88vw;
        max-height: 80vh;
        object-fit: contain;
        border-radius: 8px;
    }

    .gvs-lightbox-close {
        position: absolute;
        top: -14px;
        right: -14px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid #7dd3fc;
        background: var(--gvs-navy-900);
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
/* ========== 8. PANEL REKOMENDASI PENANGANAN STRUKTUR ========== */
    .gvs-remediation-card {
        margin-top: 1.4rem;
    }

    .gvs-card-icon-rem {
        background: linear-gradient(135deg, #ccfbf1, #e0f2fe);
        border-color: #99f6e4;
        color: var(--gvs-teal-600);
    }

    .gvs-rem-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.05rem;
    }

    .gvs-rem-kpi {
        padding: 0.78rem 0.9rem;
        border-radius: 12px;
        background: #f8fbff;
        border: 1px solid #dbeafe;
    }

    .gvs-rem-kpi-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--gvs-slate-500);
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 0.25rem;
    }

    .gvs-rem-kpi-value {
        display: block;
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--gvs-ink);
        line-height: 1.35;
    }

    .gvs-rem-columns {
        display: grid;
        grid-template-columns: 1.25fr 1fr;
        gap: 1rem;
    }

    .gvs-rem-box {
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 1rem 1.1rem;
    }

    .gvs-rem-box-head {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.86rem;
        font-weight: 800;
        color: var(--gvs-ink);
        margin: 0 0 0.7rem;
    }

    .gvs-rem-box-head svg {
        color: var(--gvs-blue-600);
        flex-shrink: 0;
    }

    .gvs-rem-steps {
        margin: 0;
        padding-left: 1.15rem;
        display: grid;
        gap: 0.5rem;
        font-size: 0.84rem;
        line-height: 1.6;
        color: var(--gvs-slate-700);
    }

    .gvs-rem-bullets {
        margin: 0;
        padding-left: 1.1rem;
        display: grid;
        gap: 0.45rem;
        font-size: 0.82rem;
        line-height: 1.55;
        color: var(--gvs-slate-700);
    }

    .gvs-rem-divider {
        height: 1px;
        background: #e2e8f0;
        margin: 0.85rem 0;
    }

    .gvs-rem-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.05rem;
        padding-top: 0.95rem;
        border-top: 1px solid #e2e8f0;
    }

    .gvs-rem-source-tag {
        font-size: 0.75rem;
        color: var(--gvs-slate-500);
    }

    .gvs-rem-actions {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        flex-wrap: wrap;
    }

    .gvs-rem-link-btn {
        text-decoration: none;
        padding: 0.58rem 1rem;
        font-size: 0.82rem;
    }

    @media screen and (max-width: 1024px) {
        .gvs-rem-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .gvs-rem-columns {
            grid-template-columns: 1fr;
        }
    }

    @media screen and (max-width: 640px) {
        .gvs-rem-summary-grid {
            grid-template-columns: 1fr;
        }
    }
    /* ========== ACCESSIBILITY & RESPONSIVE ========== */
    @media (prefers-reduced-motion: reduce) {
        .gvs-anim-in,
        .gvs-orb,
        .gvs-pulse-dot,
        .gvs-upload-icon-orb,
        .gvs-laser-line,
        .gvs-btn-primary,
        .gvs-card-icon-ai,
        .gvs-skel-block,
        .gvs-det-item,
        .gvs-acc-card {
            animation: none !important;
            transition: none !important;
        }
    }

    @media screen and (max-width: 1024px) {
        .gvs-workspace-grid {
            grid-template-columns: 1fr;
        }
        .gvs-stepper-track {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media screen and (max-width: 640px) {
        .gvs-hero-header {
            padding: 2rem 0 3.8rem;
        }
        .gvs-status-cluster {
            align-items: flex-start;
            width: 100%;
        }
        .gvs-sysdetail-drawer {
            left: 0;
            right: auto;
            width: 100%;
        }
        .gvs-stepper-track,
        .gvs-fields-grid {
            grid-template-columns: 1fr;
        }
        .gvs-stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .gvs-evidence-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .gvs-analysis-flow {
            width: 100%;
        }
        .gvs-action-row {
            flex-direction: column;
        }
        .gvs-action-row .gvs-btn {
            width: 100%;
        }
    }
</style>

<section class="gv-scanner-page">
    {{-- 1. HEADER SECTION --}}
    <header class="gvs-hero-header">
        <div class="gvs-orb gvs-orb-left" aria-hidden="true"></div>
        <div class="gvs-orb gvs-orb-right" aria-hidden="true"></div>

        <div class="container">
            <div class="gvs-header-inner gvs-anim-in">
                <div>
                    <div class="gvs-tech-badges">
                        <span class="gvs-tech-chip">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="2"/>
                            </svg>
                            YOLOv11s
                        </span>
                        <span class="gvs-tech-chip gvs-tech-chip-subtle">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v3m0 12v3M3 12h3m12 0h3m-2.6-6.4-2.1 2.1M7.7 16.3l-2.1 2.1m0-12.8 2.1 2.1m8.6 8.6 2.1 2.1"/>
                            </svg>
                            AI-Powered Inspection
                        </span>
                    </div>

                    <h1 class="gvs-page-title">
                        Inspeksi Kerusakan <span>Groin</span> Berbasis AI
                    </h1>
                    <p class="gvs-page-desc">
                        Identifikasi kerusakan struktur pelindung pantai secara otomatis melalui analisis citra berbasis kecerdasan buatan.
                    </p>
                </div>

                {{-- Unified System Status + Technical Detail Tooltip/Drawer --}}
                <div class="gvs-status-cluster" id="systemStatusCluster">
                    <div id="unifiedSystemPill" class="gvs-unified-status {{ $systemStateClass }}">
                        <span class="gvs-pulse-dot" aria-hidden="true"></span>
                        <span id="unifiedSystemText">{{ $systemStateLabel }}</span>
                    </div>

                    <button type="button" id="sysDetailToggleBtn" class="gvs-sysdetail-toggle" aria-expanded="false" title="Lihat detail layanan teknis sistem">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                        </svg>
                        <span>Detail Layanan Sistem</span>
                    </button>

                    <div class="gvs-sysdetail-drawer" role="region" aria-label="Detail teknis layanan AI">
                        <div class="gvs-sysdetail-title">
                            <span>Status Komponen Teknis</span>
                            <span style="font-family: var(--gvs-mono); opacity: 0.8;">ONNX + LLM</span>
                        </div>
                        <div class="gvs-tech-pills-stack">
                            <div id="fastapiStatusPill" class="gvs-tech-pill status-pill {{ $isFastApiReady ? 'is-ok' : 'is-err' }}">
                                <span class="gvs-tech-pill-left">
                                    <span class="status-dot"></span>
                                    <span>Deteksi Objek (FastAPI)</span>
                                </span>
                                <strong id="fastapiStatusText">{{ $isFastApiReady ? 'Ready' : 'Offline' }}</strong>
                            </div>

                            <div id="llmStatusPill" class="gvs-tech-pill status-pill {{ $isLlmConfigured ? 'is-ok' : 'is-warn' }}">
                                <span class="gvs-tech-pill-left">
                                    <span class="status-dot"></span>
                                    <span>Analisis AI (OpenRouter)</span>
                                </span>
                                <strong id="llmStatusText">{{ $isLlmConfigured ? $activeModelName : 'LLM belum terhubung' }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="gvs-header-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 54" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,26 C320,58 640,0 960,28 C1180,46 1330,18 1440,26 L1440,54 L0,54 Z" fill="#dbf0fd"/>
            </svg>
        </div>
    </header>

    <div class="container gvs-main-wrap">
        {{-- 2. INTERACTIVE 4-STAGE HORIZONTAL STEPPER --}}
        <nav class="gvs-stepper-card gvs-anim-in gvs-delay-1" aria-label="Tahapan inspeksi kerusakan groin">
            <div class="gvs-stepper-track" id="inspectionStepper">
                <button type="button" class="gvs-step-item is-active" data-step="1" data-target="uploadPanelCard">
                    <div class="gvs-step-icon-wrap">
                        <svg class="gvs-step-default-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                        </svg>
                        <svg class="gvs-step-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="gvs-step-meta">
                        <div class="gvs-step-num">LANGKAH 01</div>
                        <div class="gvs-step-title">Unggah Foto</div>
                        <div class="gvs-step-desc">Pilih citra struktur groin</div>
                    </div>
                    <div class="gvs-step-bar"><div class="gvs-step-bar-fill"></div></div>
                </button>

                <button type="button" class="gvs-step-item" data-step="2" data-target="uploadPanelCard">
                    <div class="gvs-step-icon-wrap">
                        <svg class="gvs-step-default-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="gvs-step-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="gvs-step-meta">
                        <div class="gvs-step-num">LANGKAH 02</div>
                        <div class="gvs-step-title">Deteksi Kerusakan</div>
                        <div class="gvs-step-desc">Pemindaian objek YOLOv11s</div>
                    </div>
                    <div class="gvs-step-bar"><div class="gvs-step-bar-fill"></div></div>
                </button>

                <button type="button" class="gvs-step-item" data-step="3" data-target="llmPanelCard">
                    <div class="gvs-step-icon-wrap">
                        <svg class="gvs-step-default-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2a4 4 0 0 1 4 4v1a3 3 0 0 1 3 3v2a3 3 0 0 1-3 3v1a4 4 0 0 1-8 0v-1a3 3 0 0 1-3-3v-2a3 3 0 0 1 3-3V6a4 4 0 0 1 4-4Z"/><path d="M9 12h6"/>
                        </svg>
                        <svg class="gvs-step-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="gvs-step-meta">
                        <div class="gvs-step-num">LANGKAH 03</div>
                        <div class="gvs-step-title">Analisis AI</div>
                        <div class="gvs-step-desc">Evaluasi teknis &amp; rekomendasi</div>
                    </div>
                    <div class="gvs-step-bar"><div class="gvs-step-bar-fill"></div></div>
                </button>

                <button type="button" class="gvs-step-item" data-step="4" data-target="yoloPanelCard">
                    <div class="gvs-step-icon-wrap">
                        <svg class="gvs-step-default-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><path d="m9 15 2 2 4-4"/>
                        </svg>
                        <svg class="gvs-step-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <div class="gvs-step-meta">
                        <div class="gvs-step-num">LANGKAH 04</div>
                        <div class="gvs-step-title">Hasil Inspeksi</div>
                        <div class="gvs-step-desc">Laporan visual &amp; kesimpulan</div>
                    </div>
                    <div class="gvs-step-bar"><div class="gvs-step-bar-fill"></div></div>
                </button>
            </div>
        </nav>

        {{-- Global Error Alert --}}
        <div id="globalErrorBox" class="gvs-alert-banner" role="alert"></div>

        {{-- 3. TWO-COLUMN MAIN DASHBOARD --}}
        <div class="gvs-workspace-grid">
            {{-- LEFT COLUMN: UPLOAD, PREVIEW & CONTROLS --}}
            <div id="uploadPanelCard" class="gvs-card gvs-anim-in gvs-delay-2">
                <div class="gvs-card-head">
                    <div class="gvs-card-title-group">
                        <span class="gvs-card-icon" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                            </svg>
                        </span>
                        <div>
                            <h2 class="gvs-card-title">Unggah Citra Inspeksi</h2>
                            <p class="gvs-card-subtitle">Pratinjau struktur groin &amp; penanda area deteksi</p>
                        </div>
                    </div>

                    <label class="gvs-switch-label" for="toggleBoxes" title="Tampilkan atau sembunyikan kotak penanda deteksi pada foto">
                        <input type="checkbox" id="toggleBoxes" class="gvs-switch-input" checked>
                        <span class="gvs-switch-track" aria-hidden="true"></span>
                        <span>Kotak Deteksi</span>
                    </label>
                </div>

                {{-- Drag & Drop Zone --}}
                <div id="dropzone" class="gvs-dropzone" tabindex="0" role="button" aria-label="Area unggah foto struktur groin">
                    <div id="dropzonePlaceholder" class="gvs-dropzone-placeholder">
                        <div class="gvs-upload-icon-orb" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                            </svg>
                        </div>
                        <h3>Pilih atau tarik foto groin ke area ini</h3>
                        <p>Klik area ini atau seret foto langsung dari perangkat Anda untuk memulai pemeriksaan visual.</p>
                        <span class="gvs-format-badge">JPG · JPEG · PNG · WEBP (Maks. 12 MB)</span>
                    </div>

                    <div id="previewStage" class="gvs-preview-stage">
                        <div class="gvs-preview-frame">
                            <img id="previewImage" alt="Pratinjau gambar inspeksi groin">
                            <canvas id="bboxCanvas"></canvas>

                            {{-- Active AI Scanning Laser & Grid Overlay --}}
                            <div id="scanOverlay" class="gvs-scan-overlay" aria-hidden="true">
                                <div class="gvs-laser-line"></div>
                                <span class="gvs-hud-corner gvs-hud-tl"></span>
                                <span class="gvs-hud-corner gvs-hud-tr"></span>
                                <span class="gvs-hud-corner gvs-hud-bl"></span>
                                <span class="gvs-hud-corner gvs-hud-br"></span>
                                <div class="gvs-scan-live-pill">
                                    <span class="gvs-mini-spinner"></span>
                                    <span id="liveScanStatusText">Memindai struktur groin...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="file" id="imageInput" accept="image/jpeg,image/png,image/webp" hidden>

                {{-- Selected File Metadata + Change / Remove --}}
                <div id="fileMetaCard" class="gvs-file-card">
                    <div class="gvs-file-details">
                        <span class="gvs-file-badge-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/>
                            </svg>
                        </span>
                        <div style="min-width: 0;">
                            <div id="fileNameDisplay" class="gvs-file-name">-</div>
                            <div id="fileMeta" class="gvs-file-sub"></div>
                        </div>
                    </div>

                    <div class="gvs-file-actions">
                        <button type="button" id="changeFileBtn" class="gvs-mini-btn">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                            </svg>
                            Ganti
                        </button>
                        <button type="button" id="removeFileBtn" class="gvs-mini-btn gvs-mini-btn-danger">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                            </svg>
                            Hapus
                        </button>
                    </div>
                </div>

                {{-- Concise Photo Suitability Hint --}}
                <div class="gvs-photo-tips">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                    </svg>
                    <span>
                        <strong>Tips Foto Ideal:</strong> Gunakan foto struktur groin tampak atas (drone) atau menyamping dengan pencahayaan siang yang jelas serta tidak tertutup buih ombak penuh.
                    </span>
                </div>

                {{-- Scanner Controls --}}
                <div class="gvs-controls-area">
                    <div class="gvs-fields-grid">
                        <div class="gvs-field-box">
                            <label class="gvs-field-label" for="confInput">
                                <span>Batas Keyakinan Deteksi</span>
                                <span id="confValueLabel" class="gvs-conf-pill">0.25</span>
                            </label>
                            <input type="range" id="confInput" class="gvs-range" min="0.05" max="0.95" step="0.05" value="0.25">
                            <div class="gvs-field-hint">Nilai rendah lebih sensitif menangkap objek kecil.</div>
                        </div>

                        <div class="gvs-field-box">
                            <label class="gvs-field-label" for="notesInput">
                                <span>Catatan Lokasi / Sektor (Opsional)</span>
                            </label>
                            <input type="text" id="notesInput" class="gvs-text-input" maxlength="500" placeholder="Contoh: Groin Sektor Utara, kondisi surut">
                        </div>
                    </div>

                    <div class="gvs-action-row">
                        <button type="button" id="uploadBtn" class="gvs-btn gvs-btn-secondary gvs-ripple-target">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>
                            </svg>
                            <span>Pilih Foto</span>
                        </button>

                        <button type="button" id="analyzeBtn" class="gvs-btn gvs-btn-primary gvs-ripple-target" disabled>
                            <span id="analyzeSpinner" class="gvs-spinner" style="display: none;"></span>
                            <svg id="analyzeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><line x1="7" x2="17" y1="12" y2="12"/>
                            </svg>
                            <span id="analyzeBtnText">Mulai Analisis</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN: DETECTION DASHBOARD & ANALISIS TEKNIS AI --}}
            <div class="gvs-results-col" id="resultsColumnAnchor">
                {{-- 6. PANEL HASIL DETEKSI YOLOv11 --}}
                <div id="yoloPanelCard" class="gvs-card gvs-anim-in gvs-delay-3">
                    <div class="gvs-card-head">
                        <div class="gvs-card-title-group">
                            <span class="gvs-card-icon" aria-hidden="true">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="gvs-card-title">Hasil Deteksi Visual</h2>
                                <p class="gvs-card-subtitle">Pemetaan kondisi struktur berbasis YOLOv11s</p>
                            </div>
                        </div>

                        <span id="yoloStatusBadge" class="status-banner status-neutral">Menunggu Analisis</span>
                    </div>

                    {{-- Skeleton Loading --}}
                    <div id="yoloSkeleton" class="gvs-skeleton-wrap" aria-hidden="true">
                        <div class="gvs-skel-row">
                            <div class="gvs-skel-block" style="height: 68px;"></div>
                            <div class="gvs-skel-block" style="height: 68px;"></div>
                            <div class="gvs-skel-block" style="height: 68px;"></div>
                            <div class="gvs-skel-block" style="height: 68px;"></div>
                        </div>
                        <div class="gvs-skel-block" style="height: 58px;"></div>
                        <div class="gvs-skel-block" style="height: 150px;"></div>
                    </div>

                    {{-- Empty State --}}
                    <div id="yoloEmptyState" class="gvs-empty-box">
                        <div class="gvs-empty-illus" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="2"/>
                            </svg>
                        </div>
                        <h3>Belum Ada Citra yang Dipindai</h3>
                        <p>
                            Unggah foto struktur groin pada panel kiri, lalu tekan tombol <strong>Mulai Analisis</strong> untuk melihat status kondisi, skor keyakinan, dan peta titik kerusakan.
                        </p>
                    </div>

                    {{-- Dashboard Results Body --}}
                    <div id="yoloResultsBody" style="display: none;">
                        <div class="gvs-stats-grid">
                            <div class="gvs-stat-card">
                                <div class="gvs-stat-top">
                                    <span>Objek</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/></svg>
                                </div>
                                <div class="gvs-stat-val" id="metricTotal">0</div>
                            </div>

                            <div class="gvs-stat-card is-danger-tint">
                                <div class="gvs-stat-top">
                                    <span>Rusak</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                                </div>
                                <div class="gvs-stat-val" id="metricRusak">0</div>
                            </div>

                            <div class="gvs-stat-card is-ok-tint">
                                <div class="gvs-stat-top">
                                    <span>Tidak Rusak</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#15803d" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                </div>
                                <div class="gvs-stat-val" id="metricBaik">0</div>
                            </div>

                            <div class="gvs-stat-card">
                                <div class="gvs-stat-top">
                                    <span>Inferensi</span>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                </div>
                                <div class="gvs-stat-val" id="metricMs">0 ms</div>
                            </div>
                        </div>

                        {{-- Confidence Progress Bar & Detected Types --}}
                        <div class="gvs-conf-summary">
                            <div class="gvs-conf-head">
                                <span>Tingkat Keyakinan Rata-Rata (Confidence)</span>
                                <span id="avgConfLabel" class="gvs-conf-val">0%</span>
                            </div>
                            <div class="gvs-progress-track">
                                <div id="avgConfBar" class="gvs-progress-fill"></div>
                            </div>
                            <div class="gvs-findings-meta">
                                <div id="detectedTypesWrap" class="gvs-class-chips"></div>
                                <div id="imageDimLabel" style="font-family: var(--gvs-mono); font-size: 0.72rem;"></div>
                            </div>
                        </div>

                        {{-- Annotated Image Result Card --}}
                        <div id="annotatedSnapshotCard" class="gvs-snapshot-card">
                            <div class="gvs-snapshot-bar">
                                <span>Citra Hasil Deteksi</span>
                                <div style="display: flex; gap: 0.4rem;">
                                    <button type="button" id="zoomSnapshotBtn" class="gvs-mini-btn" style="padding: 0.24rem 0.55rem; font-size: 0.72rem;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" x2="16.65" y1="21" y2="16.65"/><line x1="11" x2="11" y1="8" y2="14"/><line x1="8" x2="14" y1="11" y2="11"/></svg>
                                        Perbesar
                                    </button>
                                    <button type="button" id="downloadSnapshotBtn" class="gvs-mini-btn" style="padding: 0.24rem 0.55rem; font-size: 0.72rem;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                                        Unduh PNG
                                    </button>
                                </div>
                            </div>
                            <div id="snapshotImgTrigger" class="gvs-snapshot-img-wrap" title="Klik untuk memperbesar gambar hasil deteksi">
                                <img id="annotatedResultImg" alt="Gambar hasil deteksi dengan bounding box">
                            </div>
                        </div>

                        <div style="font-size: 0.78rem; font-weight: 700; color: var(--gvs-slate-700); margin-bottom: 0.5rem;">
                            Rincian Koordinat Objek (Arahkan kursor untuk menyorot pada gambar)
                        </div>
                        <div id="detectionList" class="gvs-detection-list"></div>
                    </div>
                </div>

                {{-- 7. PANEL ANALISIS TEKNIS AI (LLM) --}}
                <div id="llmPanelCard" class="gvs-card gvs-anim-in gvs-delay-4">
                    <div class="gvs-card-head">
                        <div class="gvs-card-title-group">
                            <span class="gvs-card-icon gvs-card-icon-ai" aria-hidden="true">
                                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3v3m0 12v3M3 12h3m12 0h3m-2.6-6.4-2.1 2.1M7.7 16.3l-2.1 2.1m0-12.8 2.1 2.1m8.6 8.6 2.1 2.1"/><circle cx="12" cy="12" r="3"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="gvs-card-title">Analisis Teknis AI</h2>
                                <p class="gvs-card-subtitle" title="LLM menafsirkan hasil deteksi YOLOv11s dan catatan inspeksi">
                                    Interpretasi hasil deteksi · <code id="llmActiveModel" style="font-family: var(--gvs-mono); font-size: 0.72rem; color: var(--gvs-blue-600);">{{ $activeModelName }}</code>
                                </p>
                            </div>
                        </div>

                        <button type="button" id="refreshInsightBtn" class="gvs-refresh-btn" disabled>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/>
                            </svg>
                            <span id="refreshInsightBtnText">Perbarui Analisis</span>
                        </button>
                    </div>

                    <div class="gvs-analysis-intro">
                        <div class="gvs-analysis-intro-copy">
                            <span class="gvs-analysis-kicker">Cara kerja analisis</span>
                            <p><strong>Deteksi visual dan interpretasi teknis adalah dua proses berbeda.</strong> YOLOv11s menemukan objek serta memberi kelas, confidence, dan koordinat. LLM kemudian menafsirkan data deteksi tersebut bersama catatan lokasi untuk menyusun ulasan awal.</p>
                        </div>
                        <div class="gvs-analysis-flow" aria-label="Tahapan analisis">
                            <span class="gvs-analysis-step"><b>01</b> Deteksi</span>
                            <span class="gvs-analysis-step"><b>02</b> Interpretasi</span>
                            <span class="gvs-analysis-step"><b>03</b> Verifikasi</span>
                        </div>
                    </div>

                    {{-- Skeleton Loading LLM --}}
                    <div id="llmSkeleton" class="gvs-skeleton-wrap" aria-hidden="true">
                        <div class="gvs-skel-block" style="height: 44px;"></div>
                        <div class="gvs-skel-block" style="height: 86px;"></div>
                        <div class="gvs-skel-block" style="height: 76px;"></div>
                    </div>

                    {{-- Empty State LLM --}}
                    <div id="llmEmptyState" class="gvs-empty-box">
                        <div class="gvs-empty-illus" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/>
                            </svg>
                        </div>
                        <h3>Menunggu Hasil Inspeksi</h3>
                        <p>
                            Unggah foto dan jalankan analisis. YOLOv11s akan menghasilkan temuan visual; jika layanan LLM aktif, sistem menyusun interpretasi teknis berdasarkan kelas deteksi, confidence, koordinat objek, dan catatan lokasi.
                        </p>
                    </div>

                    <div id="llmNoticeBox" class="gvs-llm-warning"></div>
                    <div id="llmBody" class="gvs-llm-stack"></div>

                    <div class="gvs-disclaimer-note">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v4"/><path d="M12 16h.01"/>
                        </svg>
                        <span>
                            <strong>Batasan Analisis:</strong> Interpretasi LLM disusun dari keluaran deteksi YOLOv11s dan catatan pengguna, bukan pengukuran langsung di lapangan. Confidence menunjukkan keyakinan model terhadap kelas deteksi, bukan tingkat keparahan atau keamanan struktur. Penyebab, dimensi kerusakan, kondisi internal, dan kelayakan struktur tetap harus diverifikasi oleh tenaga ahli teknik sipil atau teknik pantai.
                        </span>
                    </div>
                </div>
            </div>
        </div>{{-- 8. PANEL REKOMENDASI PENANGANAN STRUKTUR (FULL WIDTH) --}}
        <section id="remediationPanelCard" class="gvs-card gvs-remediation-card gvs-anim-in gvs-delay-4" aria-label="Rekomendasi penanganan struktur groin">
            <div class="gvs-card-head">
                <div class="gvs-card-title-group">
                    <span class="gvs-card-icon gvs-card-icon-rem" aria-hidden="true">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                        </svg>
                    </span>
                    <div>
                        <h2 class="gvs-card-title">Rekomendasi Penanganan Struktur</h2>
                        <p class="gvs-card-subtitle">Panduan tindak lanjut teknis, estimasi urgensi, dan daftar periksa lapangan berdasarkan hasil deteksi</p>
                    </div>
                </div>

                <span id="remediationPriorityBadge" class="status-banner status-neutral">Menunggu Analisis</span>
            </div>

            {{-- Skeleton Loading --}}
            <div id="remediationSkeleton" class="gvs-skeleton-wrap" aria-hidden="true">
                <div class="gvs-skel-row">
                    <div class="gvs-skel-block" style="height: 62px;"></div>
                    <div class="gvs-skel-block" style="height: 62px;"></div>
                    <div class="gvs-skel-block" style="height: 62px;"></div>
                    <div class="gvs-skel-block" style="height: 62px;"></div>
                </div>
                <div class="gvs-skel-block" style="height: 130px;"></div>
            </div>

            {{-- Empty State --}}
            <div id="remediationEmptyState" class="gvs-empty-box">
                <div class="gvs-empty-illus" aria-hidden="true">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </div>
                <h3>Rekomendasi Penanganan Belum Tersedia</h3>
                <p>
                    Setelah pemindaian YOLOv11s selesai, sistem akan menyusun prioritas tindakan, langkah penanganan teknis awal, dan daftar verifikasi lapangan secara otomatis.
                </p>
            </div>

            {{-- Hasil Rekomendasi --}}
            <div id="remediationBody" style="display: none;">
                <div class="gvs-rem-summary-grid">
                    <div class="gvs-rem-kpi">
                        <span class="gvs-rem-kpi-label">Strategi Penanganan</span>
                        <span class="gvs-rem-kpi-value" id="remActionTitle">-</span>
                    </div>
                    <div class="gvs-rem-kpi">
                        <span class="gvs-rem-kpi-label">Target Waktu Tanggap</span>
                        <span class="gvs-rem-kpi-value" id="remTimeline">-</span>
                    </div>
                    <div class="gvs-rem-kpi">
                        <span class="gvs-rem-kpi-label">Proporsi Temuan Rusak</span>
                        <span class="gvs-rem-kpi-value" id="remDamageRatio" style="font-family: var(--gvs-mono);">-</span>
                    </div>
                    <div class="gvs-rem-kpi">
                        <span class="gvs-rem-kpi-label">Dasar Penyusunan</span>
                        <span class="gvs-rem-kpi-value" id="remSource">-</span>
                    </div>
                </div>

                <div class="gvs-rem-columns">
                    <div class="gvs-rem-box">
                        <h3 class="gvs-rem-box-head">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>
                            <span>Langkah Penanganan Teknis Disarankan</span>
                        </h3>
                        <ol class="gvs-rem-steps" id="remStepsList"></ol>
                    </div>

                    <div class="gvs-rem-box">
                        <h3 class="gvs-rem-box-head">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            </svg>
                            <span>Kebutuhan Material &amp; Mitigasi</span>
                        </h3>
                        <ul class="gvs-rem-bullets" id="remMaterialList"></ul>

                        <div class="gvs-rem-divider"></div>

                        <h3 class="gvs-rem-box-head" style="margin-bottom: 0.55rem;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                            </svg>
                            <span>Checklist Verifikasi Lapangan</span>
                        </h3>
                        <ul class="gvs-rem-bullets" id="remFieldChecklist"></ul>
                    </div>
                </div>

                <div class="gvs-rem-footer">
                    <span class="gvs-rem-source-tag" id="remContextNote">
                        Rekomendasi awal disusun otomatis berdasarkan keluaran deteksi YOLOv11s.
                    </span>
                    <div class="gvs-rem-actions">
                        <button type="button" id="remCopyBtn" class="gvs-btn gvs-btn-secondary gvs-rem-link-btn">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                            </svg>
                            <span id="remCopyBtnText">Salin Rekomendasi</span>
                        </button>
                        <a href="{{ Route::has('report') ? route('report') : url('/report') }}" class="gvs-btn gvs-btn-primary gvs-rem-link-btn" style="flex: 0 0 auto;">
                            <span>Buka Halaman Report</span>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Lightbox Modal Zoom Gambar Hasil --}}
    <div id="snapshotLightbox" class="gvs-lightbox" role="dialog" aria-modal="true" aria-label="Tampilan penuh gambar hasil deteksi">
        <div class="gvs-lightbox-inner">
            <button type="button" id="closeLightboxBtn" class="gvs-lightbox-close" aria-label="Tutup tampilan penuh">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <img id="lightboxImg" alt="Tampilan penuh hasil deteksi groin">
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const analyzeUrl = @json(route('api.analyze'));
    const insightUrl = @json(route('api.insight'));
    const healthUrl = @json(route('api.health'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches ?? false;

    const dropzone = document.getElementById('dropzone');
    const dropzonePlaceholder = document.getElementById('dropzonePlaceholder');
    const previewStage = document.getElementById('previewStage');
    const previewImage = document.getElementById('previewImage');
    const bboxCanvas = document.getElementById('bboxCanvas');
    const liveScanStatusText = document.getElementById('liveScanStatusText');
    const imageInput = document.getElementById('imageInput');
    const uploadBtn = document.getElementById('uploadBtn');
    const changeFileBtn = document.getElementById('changeFileBtn');
    const removeFileBtn = document.getElementById('removeFileBtn');
    const analyzeBtn = document.getElementById('analyzeBtn');
    const analyzeSpinner = document.getElementById('analyzeSpinner');
    const analyzeIcon = document.getElementById('analyzeIcon');
    const analyzeBtnText = document.getElementById('analyzeBtnText');
    const confInput = document.getElementById('confInput');
    const confValueLabel = document.getElementById('confValueLabel');
    const notesInput = document.getElementById('notesInput');
    const toggleBoxes = document.getElementById('toggleBoxes');
    const fileMetaCard = document.getElementById('fileMetaCard');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const fileMeta = document.getElementById('fileMeta');
    const globalErrorBox = document.getElementById('globalErrorBox');

    const unifiedSystemPill = document.getElementById('unifiedSystemPill');
    const unifiedSystemText = document.getElementById('unifiedSystemText');
    const systemStatusCluster = document.getElementById('systemStatusCluster');
    const sysDetailToggleBtn = document.getElementById('sysDetailToggleBtn');

    const stepperItems = document.querySelectorAll('#inspectionStepper .gvs-step-item');
    const resultsColumnAnchor = document.getElementById('resultsColumnAnchor');

    const yoloStatusBadge = document.getElementById('yoloStatusBadge');
    const yoloSkeleton = document.getElementById('yoloSkeleton');
    const yoloEmptyState = document.getElementById('yoloEmptyState');
    const yoloResultsBody = document.getElementById('yoloResultsBody');
    const metricTotal = document.getElementById('metricTotal');
    const metricRusak = document.getElementById('metricRusak');
    const metricBaik = document.getElementById('metricBaik');
    const metricMs = document.getElementById('metricMs');
    const avgConfLabel = document.getElementById('avgConfLabel');
    const avgConfBar = document.getElementById('avgConfBar');
    const detectedTypesWrap = document.getElementById('detectedTypesWrap');
    const imageDimLabel = document.getElementById('imageDimLabel');
    const detectionList = document.getElementById('detectionList');
    const annotatedResultImg = document.getElementById('annotatedResultImg');
    const zoomSnapshotBtn = document.getElementById('zoomSnapshotBtn');
    const snapshotImgTrigger = document.getElementById('snapshotImgTrigger');
    const downloadSnapshotBtn = document.getElementById('downloadSnapshotBtn');
    const snapshotLightbox = document.getElementById('snapshotLightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const closeLightboxBtn = document.getElementById('closeLightboxBtn');

    const llmActiveModel = document.getElementById('llmActiveModel');
    const llmSkeleton = document.getElementById('llmSkeleton');
    const llmEmptyState = document.getElementById('llmEmptyState');
    const llmNoticeBox = document.getElementById('llmNoticeBox');
    const llmBody = document.getElementById('llmBody');
    const refreshInsightBtn = document.getElementById('refreshInsightBtn');
    const refreshInsightBtnText = document.getElementById('refreshInsightBtnText');

    let selectedFile = null;
    let lastYoloResult = null;
    let currentObjectUrl = null;
    let bboxAnimFrame = null;
    let highlightedDetIndex = -1;

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    /* Update Interactive 4-Stage Stepper */
    function updateStepper(stage) {
        // stage: 'idle' | 'uploaded' | 'scanning' | 'analyzing_llm' | 'completed'
        stepperItems.forEach((item) => {
            const step = Number(item.dataset.step);
            item.classList.remove('is-active', 'is-done', 'is-processing');

            if (stage === 'idle') {
                if (step === 1) item.classList.add('is-active');
            } else if (stage === 'uploaded') {
                if (step === 1) item.classList.add('is-done');
                if (step === 2) item.classList.add('is-active');
            } else if (stage === 'scanning') {
                if (step === 1) item.classList.add('is-done');
                if (step === 2) item.classList.add('is-active', 'is-processing');
                if (step === 3) item.classList.add('is-active');
            } else if (stage === 'analyzing_llm') {
                if (step <= 2) item.classList.add('is-done');
                if (step === 3) item.classList.add('is-active', 'is-processing');
            } else if (stage === 'completed') {
                item.classList.add('is-done');
            }
        });
    }

    stepperItems.forEach((item) => {
        item.addEventListener('click', () => {
            const targetId = item.dataset.target;
            const targetEl = targetId ? document.getElementById(targetId) : null;
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'nearest' });
            }
        });
    });

    /* Button Ripple Micro-Interaction */
    document.querySelectorAll('.gvs-ripple-target').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            if (prefersReducedMotion || this.disabled) return;
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'gvs-ripple-wave';
            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 540);
        });
    });

    /* System Detail Popover Toggle */
    if (sysDetailToggleBtn && systemStatusCluster) {
        sysDetailToggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = systemStatusCluster.classList.toggle('is-open');
            sysDetailToggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', (e) => {
            if (!systemStatusCluster.contains(e.target)) {
                systemStatusCluster.classList.remove('is-open');
                sysDetailToggleBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function showError(message) {
        if (!message) {
            globalErrorBox.style.display = 'none';
            globalErrorBox.innerHTML = '';
            return;
        }
        globalErrorBox.innerHTML = `
            <span style="display:inline-flex; align-items:center; gap:0.55rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                <span>${escapeHtml(message)}</span>
            </span>
        `;
        globalErrorBox.style.display = 'flex';
    }

    function setAnalyzingState(isLoading) {
        analyzeBtn.disabled = isLoading || !selectedFile;
        uploadBtn.disabled = isLoading;
        if (changeFileBtn) changeFileBtn.disabled = isLoading;
        if (removeFileBtn) removeFileBtn.disabled = isLoading;
        analyzeSpinner.style.display = isLoading ? 'inline-block' : 'none';
        analyzeIcon.style.display = isLoading ? 'none' : 'inline-block';
        analyzeBtnText.textContent = isLoading ? 'Memproses Analisis...' : 'Mulai Analisis';

        previewStage.classList.toggle('is-scanning', isLoading);
        yoloSkeleton.classList.toggle('is-active', isLoading);
        llmSkeleton.classList.toggle('is-active', isLoading);

        if (isLoading) {
            liveScanStatusText.textContent = 'Memindai objek YOLOv11s & menyusun analisis AI...';
            yoloEmptyState.style.display = 'none';
            yoloResultsBody.style.display = 'none';
            llmEmptyState.style.display = 'none';
            llmNoticeBox.style.display = 'none';
            llmBody.style.display = 'none';
            yoloStatusBadge.className = 'status-banner status-neutral';
            yoloStatusBadge.textContent = 'Memindai Citra...';
            updateStepper('scanning');
        }
        setRemediationLoading(isLoading);
    }

    function clearSelectedFile() {
        if (bboxAnimFrame) cancelAnimationFrame(bboxAnimFrame);
        selectedFile = null;
        lastYoloResult = null;
        highlightedDetIndex = -1;
        imageInput.value = '';
        refreshInsightBtn.disabled = true;
        analyzeBtn.disabled = true;

        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
            currentObjectUrl = null;
        }

        previewImage.removeAttribute('src');
        clearCanvas();
        previewStage.classList.remove('is-visible', 'is-scanning');
        dropzone.classList.remove('has-image');
        dropzonePlaceholder.style.display = 'block';
        fileMetaCard.classList.remove('is-visible');

        yoloStatusBadge.className = 'status-banner status-neutral';
        yoloStatusBadge.textContent = 'Menunggu Analisis';
        yoloSkeleton.classList.remove('is-active');
        yoloResultsBody.style.display = 'none';
        yoloEmptyState.style.display = 'block';

        llmSkeleton.classList.remove('is-active');
        llmNoticeBox.style.display = 'none';
        llmBody.style.display = 'none';
        llmEmptyState.style.display = 'block';

        showError('');
        resetRemediationPanel('idle');
        updateStepper('idle');
    }

    function handleSelectedFile(file) {
        if (!file) return;
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            showError('Format file tidak didukung. Gunakan gambar JPG, JPEG, PNG, atau WEBP.');
            return;
        }
        if (file.size > 12 * 1024 * 1024) {
            showError('Ukuran file melebihi batas maksimal 12 MB.');
            return;
        }

        showError('');
        if (bboxAnimFrame) cancelAnimationFrame(bboxAnimFrame);
        selectedFile = file;
        lastYoloResult = null;
        highlightedDetIndex = -1;
        refreshInsightBtn.disabled = true;

        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }
        currentObjectUrl = URL.createObjectURL(file);

        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        fileNameDisplay.textContent = file.name;
        fileMeta.textContent = `${sizeMb} MB`;
        fileMetaCard.classList.add('is-visible');

        previewImage.onload = () => {
            clearCanvas();
            if (previewImage.naturalWidth && previewImage.naturalHeight) {
                fileMeta.textContent = `${sizeMb} MB · ${previewImage.naturalWidth} × ${previewImage.naturalHeight} px`;
            }
        };
        previewImage.src = currentObjectUrl;

        dropzonePlaceholder.style.display = 'none';
        previewStage.classList.add('is-visible');
        dropzone.classList.add('has-image');
        analyzeBtn.disabled = false;

        yoloStatusBadge.className = 'status-banner status-neutral';
        yoloStatusBadge.textContent = 'Siap Dianalisis';
        yoloEmptyState.style.display = 'block';
        yoloResultsBody.style.display = 'none';
        llmEmptyState.style.display = 'block';
        llmNoticeBox.style.display = 'none';
        llmBody.style.display = 'none';
        resetRemediationPanel('ready');
        updateStepper('uploaded');
    }

    function clearCanvas() {
        const ctx = bboxCanvas.getContext('2d');
        bboxCanvas.width = previewImage.clientWidth || 0;
        bboxCanvas.height = previewImage.clientHeight || 0;
        ctx.clearRect(0, 0, bboxCanvas.width, bboxCanvas.height);
    }

    function paintBoxesOnContext(ctx, width, height, sourceW, sourceH, detections, progress = 1, activeIdx = -1) {
        const scaleX = width / sourceW;
        const scaleY = height / sourceH;
        const baseFont = Math.max(11, Math.round(Math.min(width, height) * 0.028));
        ctx.lineWidth = Math.max(2.2, Math.min(width, height) * 0.005);
        ctx.font = `700 ${baseFont}px "Plus Jakarta Sans", sans-serif`;

        const count = detections.length;
        detections.forEach((det, idx) => {
            const staggerStart = count > 1 ? (idx / count) * 0.45 : 0;
            const localRaw = Math.min(1, Math.max(0, (progress - staggerStart) / (1 - staggerStart)));
            const ease = 1 - Math.pow(1 - localRaw, 3);
            if (ease <= 0.01) return;

            const [x1, y1, x2, y2] = det.xyxy || [0, 0, 0, 0];
            const fullW = Math.max(0, (x2 - x1) * scaleX);
            const fullH = Math.max(0, (y2 - y1) * scaleY);
            const cx = (x1 * scaleX) + fullW / 2;
            const cy = (y1 * scaleY) + fullH / 2;

            const scaleAnim = 0.92 + (0.08 * ease);
            const rw = fullW * scaleAnim;
            const rh = fullH * scaleAnim;
            const rx = cx - rw / 2;
            const ry = cy - rh / 2;

            const isDamaged = det.class_id === 0 || String(det.class_name).toLowerCase() === 'rusak';
            const strokeColor = isDamaged ? '#ef4444' : '#10b981';
            const isDimmed = activeIdx !== -1 && activeIdx !== idx;
            const isFocused = activeIdx === idx;

            ctx.save();
            ctx.globalAlpha = ease * (isDimmed ? 0.35 : 1);

            ctx.fillStyle = isDamaged
                ? (isFocused ? 'rgba(239, 68, 68, 0.28)' : 'rgba(239, 68, 68, 0.15)')
                : (isFocused ? 'rgba(16, 185, 129, 0.28)' : 'rgba(16, 185, 129, 0.15)');
            ctx.fillRect(rx, ry, rw, rh);

            if (isFocused) {
                ctx.shadowColor = strokeColor;
                ctx.shadowBlur = 12;
                ctx.lineWidth *= 1.35;
            }
            ctx.strokeStyle = strokeColor;
            ctx.strokeRect(rx, ry, rw, rh);
            ctx.shadowBlur = 0;

            const pct = ((det.confidence || 0) * 100).toFixed(1);
            const label = `${det.class_name} ${pct}%`;
            const padX = Math.round(baseFont * 0.55);
            const badgeH = Math.round(baseFont * 1.65);
            const textWidth = ctx.measureText(label).width;
            const labelY = ry > (badgeH + 3) ? ry - badgeH : ry + 2;

            ctx.fillStyle = strokeColor;
            ctx.fillRect(rx, labelY, textWidth + padX * 2, badgeH);
            ctx.fillStyle = '#ffffff';
            ctx.textBaseline = 'middle';
            ctx.fillText(label, rx + padX, labelY + badgeH / 2);

            ctx.restore();
        });
    }

    function drawBoundingBoxes(yolo, progress = 1, activeIdx = highlightedDetIndex) {
        clearCanvas();
        if (!yolo || !toggleBoxes.checked || !previewImage.complete) {
            return;
        }

        const renderedW = previewImage.clientWidth;
        const renderedH = previewImage.clientHeight;
        const sourceW = yolo.width || previewImage.naturalWidth || renderedW;
        const sourceH = yolo.height || previewImage.naturalHeight || renderedH;
        if (!renderedW || !renderedH || !sourceW || !sourceH) {
            return;
        }

        bboxCanvas.width = renderedW;
        bboxCanvas.height = renderedH;
        bboxCanvas.style.width = `${renderedW}px`;
        bboxCanvas.style.height = `${renderedH}px`;

        const ctx = bboxCanvas.getContext('2d');
        paintBoxesOnContext(ctx, renderedW, renderedH, sourceW, sourceH, yolo.detections || [], progress, activeIdx);
    }

    function animateBoundingBoxes(yolo) {
        if (bboxAnimFrame) cancelAnimationFrame(bboxAnimFrame);
        const detections = yolo?.detections || [];
        if (prefersReducedMotion || detections.length === 0 || !toggleBoxes.checked) {
            drawBoundingBoxes(yolo, 1, -1);
            updateAnnotatedSnapshot(yolo);
            return;
        }

        const duration = Math.min(720, 340 + detections.length * 75);
        const start = performance.now();

        const step = (now) => {
            const p = Math.min(1, (now - start) / duration);
            drawBoundingBoxes(yolo, p, -1);
            if (p < 1) {
                bboxAnimFrame = requestAnimationFrame(step);
            } else {
                updateAnnotatedSnapshot(yolo);
            }
        };
        bboxAnimFrame = requestAnimationFrame(step);
    }

    function updateAnnotatedSnapshot(yolo) {
        if (!previewImage.complete || !previewImage.naturalWidth) return;
        try {
            const outCanvas = document.createElement('canvas');
            const w = previewImage.naturalWidth;
            const h = previewImage.naturalHeight;
            outCanvas.width = w;
            outCanvas.height = h;
            const ctx = outCanvas.getContext('2d');
            ctx.drawImage(previewImage, 0, 0, w, h);

            if (yolo && toggleBoxes.checked && (yolo.detections || []).length > 0) {
                const srcW = yolo.width || w;
                const srcH = yolo.height || h;
                paintBoxesOnContext(ctx, w, h, srcW, srcH, yolo.detections, 1, -1);
            }
            const dataUrl = outCanvas.toDataURL('image/png');
            annotatedResultImg.src = dataUrl;
            lightboxImg.src = dataUrl;
        } catch {
            annotatedResultImg.src = previewImage.src;
            lightboxImg.src = previewImage.src;
        }
    }

    function resolveStatusClass(statusText) {
        const s = String(statusText || '').toUpperCase();
        if (s.includes('KRITIS') || s.includes('DARURAT') || s.includes('SEGERA') ||
            s.includes('RUSAK') || s.includes('PERBAIKAN') || s.includes('SERIUS') ||
            s.includes('SANGAT TINGGI') || s.includes('TINGGI')) {
            return 'status-danger';
        }
        if (s.includes('PERHATIAN') || s.includes('WASPADA') || s.includes('SEDANG') || s.includes('PEMANTAUAN')) {
            return 'status-warn';
        }
        if (s.includes('BAIK') || s.includes('AMAN') || s.includes('UTUH') || s.includes('RENDAH')) {
            return 'status-ok';
        }
        return 'status-neutral';
    }

    function renderYoloResult(yolo) {
        lastYoloResult = yolo;
        highlightedDetIndex = -1;
        refreshInsightBtn.disabled = false;

        const summary = yolo.summary || {};
        const status = summary.status || 'TIDAK TERDETEKSI';
        const detections = yolo.detections || [];

        yoloStatusBadge.textContent = status;
        yoloStatusBadge.className = `status-banner ${resolveStatusClass(status)}`;

        metricTotal.textContent = summary.total_detections ?? detections.length;
        metricRusak.textContent = summary.rusak ?? 0;
        metricBaik.textContent = summary.tidak_rusak ?? 0;
        metricMs.textContent = `${yolo.inference_ms ?? 0} ms`;
        imageDimLabel.textContent = `${yolo.width || 0} × ${yolo.height || 0} px`;

        // Confidence score calculation from actual detections only
        if (detections.length > 0) {
            const avgConf = detections.reduce((acc, d) => acc + (Number(d.confidence) || 0), 0) / detections.length;
            const avgPct = (avgConf * 100).toFixed(1);
            avgConfLabel.textContent = `${avgPct}%`;
            requestAnimationFrame(() => {
                avgConfBar.style.width = `${avgPct}%`;
            });
        } else {
            avgConfLabel.textContent = '—';
            avgConfBar.style.width = '0%';
        }

        // Detected class summary tags
        detectedTypesWrap.innerHTML = '';
        const rusakCount = Number(summary.rusak ?? detections.filter((d) => d.class_id === 0 || String(d.class_name).toLowerCase() === 'rusak').length);
        const baikCount = Number(summary.tidak_rusak ?? detections.filter((d) => d.class_id !== 0 && String(d.class_name).toLowerCase() !== 'rusak').length);

        if (rusakCount > 0) {
            detectedTypesWrap.insertAdjacentHTML('beforeend', `<span class="gvs-class-chip is-rusak">Indikasi Rusak: ${rusakCount}</span>`);
        }
        if (baikCount > 0) {
            detectedTypesWrap.insertAdjacentHTML('beforeend', `<span class="gvs-class-chip is-baik">Struktur Utuh: ${baikCount}</span>`);
        }
        if (rusakCount === 0 && baikCount === 0) {
            detectedTypesWrap.insertAdjacentHTML('beforeend', `<span style="font-size:0.74rem;">Tidak ada objek melewati ambang batas</span>`);
        }

        detectionList.innerHTML = '';
        if (detections.length === 0) {
            detectionList.innerHTML = '<div class="gvs-empty-box" style="padding:1.1rem;"><p>Tidak ada objek groin yang melewati batas keyakinan deteksi saat ini.</p></div>';
        } else {
            detections.forEach((det, idx) => {
                const isDamaged = det.class_id === 0 || String(det.class_name).toLowerCase() === 'rusak';
                const pct = ((det.confidence || 0) * 100).toFixed(1);
                const coords = (det.xyxy || []).map((v) => Math.round(v)).join(', ');

                const item = document.createElement('div');
                item.className = 'gvs-det-item';
                item.style.animationDelay = `${Math.min(idx * 45, 250)}ms`;
                item.innerHTML = `
                    <div>
                        <div class="gvs-det-tag">
                            <span class="gvs-swatch ${isDamaged ? 'rusak' : 'baik'}"></span>
                            <span>#${idx + 1} ${escapeHtml(det.class_name)}</span>
                        </div>
                        <div class="gvs-det-bar">
                            <div class="gvs-det-bar-fill ${isDamaged ? 'rusak' : 'baik'}" style="width: ${pct}%;"></div>
                        </div>
                    </div>
                    <div class="gvs-det-right">
                        <div class="gvs-det-pct">${pct}%</div>
                        <div class="gvs-det-coords">[${escapeHtml(coords)}]</div>
                    </div>
                `;

                item.addEventListener('mouseenter', () => {
                    highlightedDetIndex = idx;
                    drawBoundingBoxes(lastYoloResult, 1, idx);
                });
                item.addEventListener('mouseleave', () => {
                    highlightedDetIndex = -1;
                    drawBoundingBoxes(lastYoloResult, 1, -1);
                });

                detectionList.appendChild(item);
            });
        }

        yoloEmptyState.style.display = 'none';
        yoloResultsBody.style.display = 'block';
        animateBoundingBoxes(yolo);
    }

    function createAccordionCard(title, iconSvg, bodyHtml, isOpen = true, delayMs = 0) {
        return `
            <div class="gvs-acc-card ${isOpen ? 'is-open' : ''}" style="animation-delay: ${delayMs}ms;">
                <button type="button" class="gvs-acc-trigger" aria-expanded="${isOpen ? 'true' : 'false'}">
                    <span class="gvs-acc-title-left">
                        ${iconSvg}
                        <span>${escapeHtml(title)}</span>
                    </span>
                    <svg class="gvs-acc-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </button>
                <div class="gvs-acc-grid">
                    <div class="gvs-acc-inner">
                        <div class="gvs-acc-content">${bodyHtml}</div>
                    </div>
                </div>
            </div>
        `;
    }

    function bindAccordionEvents(container) {
        container.querySelectorAll('.gvs-acc-card').forEach((card) => {
            const btn = card.querySelector('.gvs-acc-trigger');
            if (!btn) return;
            btn.addEventListener('click', () => {
                const open = card.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
    }

    function renderDetectionEvidence(yolo) {
        if (!yolo) return '';

        const summary = yolo.summary || {};
        const detections = Array.isArray(yolo.detections) ? yolo.detections : [];
        const isDamaged = (det) =>
            Number(det?.class_id) === 0 ||
            String(det?.class_name || '').trim().toLowerCase() === 'rusak';

        const detectedDamaged = detections.filter(isDamaged).length;
        const detectedOther = Math.max(0, detections.length - detectedDamaged);
        const rusakCount = Number(summary.rusak ?? detectedDamaged);
        const baikCount = Number(summary.tidak_rusak ?? detectedOther);
        const totalCount = Number(summary.total_detections ?? detections.length);
        const averageConfidence = detections.length
            ? detections.reduce((sum, det) => sum + (Number(det?.confidence) || 0), 0) / detections.length
            : null;
        const confidenceText = averageConfidence === null
            ? '—'
            : `${(averageConfidence * 100).toFixed(1)}%`;
        const threshold = Number(confInput?.value);
        const thresholdText = Number.isFinite(threshold)
            ? `${(threshold * 100).toFixed(0)}%`
            : 'tidak diketahui';

        const note = detections.length
            ? `Temuan ini berasal dari ${totalCount} kotak deteksi. Rata-rata confidence ${confidenceText} menunjukkan keyakinan model terhadap prediksi kelas, bukan ukuran tingkat kerusakan atau keamanan struktur.`
            : `Tidak ada objek yang melewati ambang confidence ${thresholdText}. Kondisi ini tidak otomatis berarti struktur dalam keadaan baik; periksa kualitas foto, sudut pengambilan, pencahayaan, dan ambang deteksi.`;

        return `
            <section class="gvs-evidence-card" aria-label="Ringkasan bukti deteksi YOLOv11s">
                <div class="gvs-evidence-head">
                    <span class="gvs-evidence-title">Temuan Visual dari YOLOv11s</span>
                    <span class="gvs-evidence-source">DATA DETEKSI</span>
                </div>
                <div class="gvs-evidence-grid">
                    <div class="gvs-evidence-metric">
                        <span class="gvs-evidence-value">${escapeHtml(totalCount)}</span>
                        <span class="gvs-evidence-label">Total objek terdeteksi</span>
                    </div>
                    <div class="gvs-evidence-metric">
                        <span class="gvs-evidence-value">${escapeHtml(rusakCount)}</span>
                        <span class="gvs-evidence-label">Kelas rusak</span>
                    </div>
                    <div class="gvs-evidence-metric">
                        <span class="gvs-evidence-value">${escapeHtml(baikCount)}</span>
                        <span class="gvs-evidence-label">Kelas tidak rusak</span>
                    </div>
                    <div class="gvs-evidence-metric">
                        <span class="gvs-evidence-value">${escapeHtml(confidenceText)}</span>
                        <span class="gvs-evidence-label">Rata-rata confidence</span>
                    </div>
                </div>
                <p class="gvs-evidence-note">${escapeHtml(note)}</p>
            </section>
        `;
    }

    function getLlmValue(value) {
        if (Array.isArray(value)) {
            return value.map((item) => String(item ?? '').trim()).filter(Boolean).join('\n');
        }
        if (value && typeof value === 'object') {
            return JSON.stringify(value, null, 2);
        }
        return String(value ?? '').trim();
    }

    function renderLlmResult(llm) {
        llmSkeleton.classList.remove('is-active');
        llmEmptyState.style.display = 'none';
        llmNoticeBox.style.display = 'none';
        llmNoticeBox.className = 'gvs-llm-warning';
        llmBody.style.display = 'none';
        llmBody.innerHTML = '';

        if (llm?.model && llmActiveModel) {
            llmActiveModel.textContent = llm.model;
        }

        /*
         * Jika LLM belum tersedia, hasil deteksi YOLO tetap ditampilkan.
         * Ringkasan fallback ini hanya merangkum data model deteksi,
         * bukan menggantikan interpretasi teknis dari LLM.
         */
        if (!llm || !llm.available) {
            const rawMessage = String(llm?.message || '');
            const isConfigurationIssue = /OPENROUTER|API.?KEY|MODEL.*(BELUM|NOT|MISSING)|NOT CONFIGURED|BELUM DIKONFIGURASI/i.test(rawMessage);
            const title = isConfigurationIssue
                ? 'Interpretasi LLM belum dikonfigurasi'
                : 'Interpretasi LLM belum tersedia';
            const explanation = isConfigurationIssue
                ? 'Deteksi visual YOLOv11s tetap dapat ditampilkan, tetapi penjelasan teknis otomatis belum dapat dibuat karena koneksi layanan LLM belum siap.'
                : 'Deteksi visual YOLOv11s tetap tersedia. Layanan interpretasi belum berhasil memberikan respons dan dapat dicoba kembali.';
            const adminHint = isConfigurationIssue
                ? '<small>Petunjuk administrator: periksa konfigurasi kredensial dan nama model OpenRouter pada environment server. Jangan menaruh API key di kode frontend.</small>'
                : '<small>Jika masalah berlanjut, periksa koneksi server, log aplikasi, dan respons layanan OpenRouter.</small>';

            llmNoticeBox.className = `gvs-llm-warning ${isConfigurationIssue ? 'is-info' : ''}`;
            llmNoticeBox.innerHTML = `
                <strong>${escapeHtml(title)}</strong>
                <span>${escapeHtml(explanation)}</span>
                ${adminHint}
            `;
            llmNoticeBox.style.display = 'block';

            if (lastYoloResult) {
                llmBody.innerHTML = `
                    ${renderDetectionEvidence(lastYoloResult)}
                    <div class="gvs-llm-placeholder">
                        <strong>Interpretasi teknis belum dihasilkan.</strong>
                        Ringkasan di atas hanya menampilkan keluaran YOLOv11s. Analisis kemungkinan penyebab, dampak, dan rekomendasi teknis baru akan muncul setelah layanan LLM berhasil terhubung.
                    </div>
                `;
                llmBody.style.display = 'flex';
            } else {
                llmEmptyState.style.display = 'block';
            }
            return;
        }

        let structured = llm.structured;
        if (typeof structured === 'string') {
            try {
                structured = JSON.parse(structured);
            } catch {
                structured = null;
            }
        }

        const icons = {
            summary: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>',
            damage: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>',
            cause: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12h6l3-9 3 18 3-9h5"/></svg>',
            impact: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
            action: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
            conclusion: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>',
        };

        const htmlParts = [];
        let hasLlmNarrative = false;
        if (lastYoloResult) {
            htmlParts.push(renderDetectionEvidence(lastYoloResult));
        }

        if (structured && typeof structured === 'object' && !Array.isArray(structured)) {
            if (structured.prioritas) {
                const priority = getLlmValue(structured.prioritas).toUpperCase();
                const priorityClass = resolveStatusClass(priority);
                htmlParts.push(`
                    <div class="gvs-prio-bar">
                        <div>
                            <span style="display:block; font-size:0.82rem; color:var(--gvs-slate-700); font-weight:800;">Prioritas Tindak Lanjut</span>
                            <span style="display:block; margin-top:0.15rem; font-size:0.7rem; color:var(--gvs-slate-500);">Indikasi awal untuk menentukan urutan pemeriksaan.</span>
                        </div>
                        <span class="status-banner ${priorityClass}">${escapeHtml(priority)}</span>
                    </div>
                `);
            }

            const sections = [];
            const addTextSection = (title, icon, value, open = true) => {
                const textValue = getLlmValue(value);
                if (!textValue) return;
                sections.push({
                    title,
                    icon,
                    html: `<p style="white-space:pre-line;">${escapeHtml(textValue)}</p>`,
                    open,
                });
            };

            addTextSection('Ringkasan Kondisi Struktur', icons.summary, structured.ringkasan_kondisi, true);
            addTextSection('Indikasi Kerusakan', icons.damage, structured.indikasi_kerusakan, true);
            addTextSection(
                'Hipotesis Penyebab (Perlu Verifikasi)',
                icons.cause,
                structured.kemungkinan_penyebab || structured.penyebab_kerusakan,
                false
            );
            addTextSection('Analisis Risiko', icons.impact, structured.analisis_risiko, true);
            addTextSection(
                'Potensi Dampak terhadap Fungsi Struktur',
                icons.impact,
                structured.potensi_dampak,
                false
            );

            const recommendations = structured.rekomendasi_tindakan || structured.rekomendasi_pemeriksaan;
            if (Array.isArray(recommendations) && recommendations.length > 0) {
                const listItems = recommendations
                    .map((step) => `<li>${escapeHtml(getLlmValue(step))}</li>`)
                    .join('');
                sections.push({
                    title: 'Rekomendasi Pemeriksaan',
                    icon: icons.action,
                    html: `<ol class="gvs-action-list">${listItems}</ol>`,
                    open: true,
                });
            } else {
                addTextSection('Rekomendasi Pemeriksaan', icons.action, recommendations, true);
            }

            addTextSection(
                'Batasan dan Data yang Perlu Dilengkapi',
                icons.summary,
                structured.batasan_analisis || structured.keterbatasan_data,
                false
            );
            addTextSection(
                'Kesimpulan Inspeksi Awal',
                icons.conclusion,
                structured.kesimpulan_inspeksi || structured.kesimpulan,
                true
            );

            if (sections.length > 0) {
                hasLlmNarrative = true;
                sections.forEach((section, index) => {
                    htmlParts.push(
                        createAccordionCard(
                            section.title,
                            section.icon,
                            section.html,
                            section.open,
                            index * 45
                        )
                    );
                });
            }
        }

        if (!hasLlmNarrative) {
            const raw = getLlmValue(llm.raw_text);
            if (raw) {
                hasLlmNarrative = true;
                htmlParts.push(
                    createAccordionCard(
                        'Ulasan Teknis AI',
                        icons.summary,
                        `<p style="white-space:pre-line;">${escapeHtml(raw)}</p>`,
                        true,
                        0
                    )
                );
            }
        }

        if (!hasLlmNarrative) {
            htmlParts.push(`
                <div class="gvs-llm-placeholder">
                    <strong>Respons LLM diterima, tetapi isi interpretasi belum tersedia.</strong>
                    Periksa format respons terstruktur pada layanan backend dan pastikan layanan mengirimkan ringkasan kondisi, indikasi kerusakan, analisis risiko, atau rekomendasi pemeriksaan.
                </div>
            `);
        }

        htmlParts.push(`
            <p class="gvs-llm-source-note">
                Interpretasi ini disusun dari keluaran deteksi YOLOv11s dan catatan inspeksi yang diberikan pengguna. Hasilnya merupakan indikasi awal, bukan pengganti pengukuran atau pemeriksaan kondisi fisik struktur.
            </p>
        `);

        llmBody.innerHTML = htmlParts.join('');
        bindAccordionEvents(llmBody);
        llmBody.style.display = 'flex';
    }
const remediationPriorityBadge = document.getElementById('remediationPriorityBadge');
    const remediationSkeleton = document.getElementById('remediationSkeleton');
    const remediationEmptyState = document.getElementById('remediationEmptyState');
    const remediationBody = document.getElementById('remediationBody');
    const remActionTitle = document.getElementById('remActionTitle');
    const remTimeline = document.getElementById('remTimeline');
    const remDamageRatio = document.getElementById('remDamageRatio');
    const remSource = document.getElementById('remSource');
    const remStepsList = document.getElementById('remStepsList');
    const remMaterialList = document.getElementById('remMaterialList');
    const remFieldChecklist = document.getElementById('remFieldChecklist');
    const remContextNote = document.getElementById('remContextNote');
    const remCopyBtn = document.getElementById('remCopyBtn');
    const remCopyBtnText = document.getElementById('remCopyBtnText');

    let latestRemediationPlainText = '';

    function setRemediationLoading(isLoading) {
        if (!remediationSkeleton) return;
        remediationSkeleton.classList.toggle('is-active', isLoading);
        if (isLoading) {
            remediationEmptyState.style.display = 'none';
            remediationBody.style.display = 'none';
            remediationPriorityBadge.className = 'status-banner status-neutral';
            remediationPriorityBadge.textContent = 'Menyusun Rekomendasi...';
        }
    }

    function resetRemediationPanel(state = 'idle') {
        if (!remediationBody) return;
        latestRemediationPlainText = '';
        remediationSkeleton.classList.remove('is-active');
        remediationBody.style.display = 'none';
        remediationEmptyState.style.display = 'block';
        remediationPriorityBadge.className = 'status-banner status-neutral';
        remediationPriorityBadge.textContent = state === 'ready' ? 'Siap Dianalisis' : 'Menunggu Analisis';
    }

    function renderRemediationPanel(yolo, llm) {
        if (!remediationBody || !yolo) return;

        remediationSkeleton.classList.remove('is-active');
        remediationEmptyState.style.display = 'none';

        const summary = yolo.summary || {};
        const detections = Array.isArray(yolo.detections) ? yolo.detections : [];
        const isDamagedDet = (d) =>
            Number(d?.class_id) === 0 || String(d?.class_name || '').trim().toLowerCase() === 'rusak';

        const damagedDets = detections.filter(isDamagedDet);
        const rusakCount = Number(summary.rusak ?? damagedDets.length);
        const baikCount = Number(summary.tidak_rusak ?? Math.max(0, detections.length - damagedDets.length));
        const totalCount = Number(summary.total_detections ?? detections.length);

        const damageRatioPct = totalCount > 0 ? Math.round((rusakCount / totalCount) * 100) : 0;
        const avgDamagedConf = damagedDets.length > 0
            ? (damagedDets.reduce((acc, d) => acc + (Number(d.confidence) || 0), 0) / damagedDets.length) * 100
            : 0;

        // Estimasi cakupan area bounding box rusak terhadap luas citra
        const imgArea = (Number(yolo.width) || 1) * (Number(yolo.height) || 1);
        const damagedAreaPct = damagedDets.reduce((acc, d) => {
            const [x1, y1, x2, y2] = d.xyxy || [0, 0, 0, 0];
            return acc + Math.max(0, (x2 - x1) * (y2 - y1));
        }, 0) / imgArea * 100;

        // Parse rekomendasi dari LLM jika tersedia
        let structured = llm?.available ? llm.structured : null;
        if (typeof structured === 'string') {
            try { structured = JSON.parse(structured); } catch { structured = null; }
        }
        const llmRecRaw = structured?.rekomendasi_tindakan || structured?.rekomendasi_pemeriksaan || null;
        const llmSteps = Array.isArray(llmRecRaw)
            ? llmRecRaw.map((s) => getLlmValue(s)).filter(Boolean)
            : (typeof llmRecRaw === 'string' && llmRecRaw.trim() ? [llmRecRaw.trim()] : []);

        // Tentukan skenario penanganan berdasarkan data deteksi YOLOv11s
        let badgeText = 'Prioritas Rendah · Pantau';
        let badgeClass = 'status-ok';
        let strategy = 'Pemeliharaan Preventif';
        let timeline = 'Berkala (3–6 Bulan)';
        let steps = [];
        let materials = [];
        let checklist = [];

        if (totalCount === 0) {
            badgeText = 'Perlu Verifikasi Citra';
            badgeClass = 'status-neutral';
            strategy = 'Pengambilan Ulang / Cek Visual Manual';
            timeline = 'Saat Survei Berikutnya';
            steps = [
                'Tidak ditemukan objek groin yang melampaui ambang confidence saat ini.',
                'Coba turunkan batas keyakinan deteksi (misal ke 0.15–0.20) atau unggah foto dari sudut pandang lebih jelas.',
                'Pastikan struktur groin terlihat utuh, tidak tertutup penuh oleh buih gelombang atau bayangan gelap.',
            ];
            materials = [
                'Belum ada kebutuhan material perbaikan yang teridentifikasi dari citra ini.',
            ];
            checklist = [
                'Verifikasi kondisi lapangan secara langsung saat air surut.',
                'Ambil minimal 2 sudut foto (tampak atas/drone dan sisi samping struktur).',
            ];
        } else if (rusakCount >= 3 || (rusakCount >= 2 && (damageRatioPct >= 60 || damagedAreaPct >= 18))) {
            badgeText = 'Prioritas 1 · Tindakan Segera';
            badgeClass = 'status-danger';
            strategy = 'Rehabilitasi Darurat & Penguatan Inti';
            timeline = 'Segera (1–14 Hari Kerja)';
            steps = [
                `Teridentifikasi ${rusakCount} area indikasi kerusakan (rata-rata confidence ${avgDamagedConf.toFixed(1)}%); segera jadwalkan inspeksi teknis lapangan oleh tim sipil/pantai.`,
                'Lakukan penataan ulang (re-positioning) unit batu pelindung (armor/tetrapod) yang bergeser atau terlepas agar kerusakan tidak merembet ke inti struktur.',
                'Perkuat bagian kaki struktur (toe protection) dan isi rongga akibat gerusan (scour) menggunakan lapisan batu pengisi (underlayer/rip-rap) dan geotekstil.',
                'Pasang penanda peringatan keselamatan di sekitar segmen groin yang tidak stabil serta dokumentasikan kondisi sebelum dan sesudah perbaikan.',
            ];
            materials = [
                'Unit armor pengganti (batu boulder / tetrapod sesuai berat desain gelombang setempat).',
                'Batu isian core/underlayer, lapisan filter geotekstil non-woven, dan mortar/beton tahan sulfat air laut (Tipe V) jika terdapat spalling.',
                'Dukungan alat berat (excavator/crane) untuk reposisi unit armor pada segmen rusak.',
            ];
            checklist = [
                'Ukur elevasi puncak groin (crest elevation) dan cek indikasi penurunan/amblas.',
                'Periksa kondisi dasar pantai di ujung dan sisi groin terhadap lubang gerusan (scour hole).',
                'Catat koordinat GPS tiap segmen rusak untuk berita acara penanganan BBWS/PUPR.',
            ];
        } else if (rusakCount >= 1) {
            badgeText = 'Prioritas 2 · Perbaikan Terjadwal';
            badgeClass = 'status-warn';
            strategy = 'Perbaikan Lokal & Stabilisasi Segmen';
            timeline = 'Jangka Pendek (2–4 Minggu)';
            steps = [
                `Terdeteksi ${rusakCount} titik indikasi kerusakan dari total ${totalCount} objek terdeteksi; jadwalkan pemeriksaan lanjutan untuk memastikan dimensi kerusakan.`,
                'Lakukan perbaikan lokal pada segmen terdampak: penguncian kembali susunan batu/armor yang renggang atau penambalan retak/spalling beton permukaan.',
                'Tambahkan batu pelindung pada celah gerusan ringan agar stabilitas tubuh groin tetap terjaga saat gelombang pasang.',
                'Lakukan pemantauan ulang (re-scan) pasca-perbaikan dan bandingkan progresnya di halaman Report.',
            ];
            materials = [
                'Batu pengisi celah / armor lokal untuk menutup rongga pada segmen terdampak.',
                'Epoxy grouting atau patching mortar tahan air laut untuk retakan beton ringan–sedang.',
            ];
            checklist = [
                'Konfirmasi apakah kerusakan hanya di lapisan permukaan atau sudah mengenai lapisan inti.',
                'Pantau perubahan garis pantai di sisi updrift dan downdrift groin.',
            ];
        } else {
            badgeText = 'Kondisi Terpantau Baik';
            badgeClass = 'status-ok';
            strategy = 'Pemeliharaan Rutin & Monitoring';
            timeline = 'Inspeksi Berkala (3–6 Bulan)';
            steps = [
                `Seluruh ${baikCount} objek groin yang terdeteksi berada pada kelas tidak rusak; tidak diperlukan tindakan rehabilitasi darurat saat ini.`,
                'Simpan hasil pemindaian sebagai data baseline periode ini untuk pemantauan degradasi jangka panjang.',
                'Jadwalkan pemindaian ulang secara rutin, terutama setelah kejadian gelombang badai atau pasang maksimum.',
            ];
            materials = [
                'Tidak diperlukan material perbaikan struktural saat ini; siapkan pemeliharaan ringan bila ditemukan lumut tebal atau endapan sampah.',
            ];
            checklist = [
                'Pastikan tidak ada gerusan tersembunyi di bawah permukaan air saat kondisi surut terendah.',
                'Lengkapi dokumentasi koordinat dan kondisi cuaca/pasang surut pada catatan laporan.',
            ];
        }

        // Jika LLM aktif dan mengirim rekomendasi serta prioritas, gabungkan agar lebih kaya
        const hasLlmRec = llmSteps.length > 0;
        if (structured?.prioritas) {
            const llmPrio = getLlmValue(structured.prioritas).toUpperCase();
            badgeText = `Prioritas ${llmPrio}`;
            badgeClass = resolveStatusClass(llmPrio);
        }
        const finalSteps = hasLlmRec
            ? [...llmSteps, ...steps.slice(0, 2)]
            : steps;

        const locationNote = notesInput?.value?.trim();
        remediationPriorityBadge.className = `status-banner ${badgeClass}`;
        remediationPriorityBadge.textContent = badgeText;
        remActionTitle.textContent = strategy;
        remTimeline.textContent = timeline;
        remDamageRatio.textContent = totalCount > 0 ? `${rusakCount}/${totalCount} (${damageRatioPct}%)` : '0/0 (0%)';
        remSource.textContent = hasLlmRec ? 'YOLOv11s + OpenRouter LLM' : 'YOLOv11s (Panduan Teknis)';

        remStepsList.innerHTML = finalSteps.map((s) => `<li>${escapeHtml(s)}</li>`).join('');
        remMaterialList.innerHTML = materials.map((m) => `<li>${escapeHtml(m)}</li>`).join('');
        remFieldChecklist.innerHTML = checklist.map((c) => `<li>${escapeHtml(c)}</li>`).join('');

        remContextNote.textContent = locationNote
            ? `Konteks lokasi: ${locationNote} · Verifikasi akhir tetap mengacu pada pemeriksaan tenaga ahli teknik pantai.`
            : 'Rekomendasi awal disusun otomatis berdasarkan hasil deteksi visual; verifikasi akhir tetap oleh tenaga ahli teknik pantai.';

        remediationBody.style.display = 'block';

        latestRemediationPlainText = [
            'REKOMENDASI PENANGANAN STRUKTUR GROIN — GROINVISION',
            locationNote ? `Lokasi/Catatan: ${locationNote}` : null,
            `Prioritas: ${badgeText}`,
            `Strategi Penanganan: ${strategy}`,
            `Target Waktu Tanggap: ${timeline}`,
            `Temuan Rusak: ${rusakCount} dari ${totalCount} objek (${damageRatioPct}%)`,
            '',
            'Langkah Penanganan Disarankan:',
            ...finalSteps.map((s, i) => `${i + 1}. ${s}`),
            '',
            'Kebutuhan Material & Mitigasi:',
            ...materials.map((m) => `- ${m}`),
            '',
            'Checklist Verifikasi Lapangan:',
            ...checklist.map((c) => `- ${c}`),
        ].filter((line) => line !== null).join('\n');
    }

    remCopyBtn?.addEventListener('click', async () => {
        if (!latestRemediationPlainText) return;
        try {
            await navigator.clipboard.writeText(latestRemediationPlainText);
            if (remCopyBtnText) {
                remCopyBtnText.textContent = 'Berhasil Disalin!';
                setTimeout(() => { remCopyBtnText.textContent = 'Salin Rekomendasi'; }, 1800);
            }
        } catch {
            showError('Gagal menyalin ke clipboard. Browser tidak mengizinkan akses clipboard.');
        }
    });
    async function runAnalyze() {
        if (!selectedFile) {
            showError('Silakan pilih foto struktur groin terlebih dahulu.');
            return;
        }

        showError('');
        setAnalyzingState(true);

        const formData = new FormData();
        formData.append('image', selectedFile);
        formData.append('conf', confInput.value);
        if (notesInput.value.trim() !== '') {
            formData.append('notes', notesInput.value.trim());
        }

        try {
            const response = await fetch(analyzeUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData,
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.success) {
                const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
                throw new Error(firstErr || data.message || 'Gagal menjalankan analisis gambar.');
            }

            renderYoloResult(data.yolo);
            renderLlmResult(data.llm);
            renderRemediationPanel(data.yolo, data.llm);
            updateStepper('completed');

            if (resultsColumnAnchor) {
                setTimeout(() => {
                    resultsColumnAnchor.scrollIntoView({
                        behavior: prefersReducedMotion ? 'auto' : 'smooth',
                        block: window.innerWidth <= 1024 ? 'start' : 'nearest',
                    });
                }, 120);
            }
        } catch (err) {
            showError(err.message || 'Terjadi kesalahan saat menghubungi layanan analisis.');
            yoloEmptyState.style.display = lastYoloResult ? 'none' : 'block';
            llmEmptyState.style.display = lastYoloResult ? 'none' : 'block';
            updateStepper(selectedFile ? 'uploaded' : 'idle');
        } finally {
            setAnalyzingState(false);
            refreshHealthPills();
        }
    }

    async function refreshInsightOnly() {
        if (!lastYoloResult) return;
        showError('');
        refreshInsightBtn.disabled = true;
        refreshInsightBtn.classList.add('is-loading');
        if (refreshInsightBtnText) refreshInsightBtnText.textContent = 'Memperbarui...';

        llmNoticeBox.style.display = 'none';
        llmBody.style.display = 'none';
        llmSkeleton.classList.add('is-active');
        updateStepper('analyzing_llm');

        try {
            const response = await fetch(insightUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    yolo: lastYoloResult,
                    notes: notesInput.value.trim() || null,
                }),
            });

            const data = await response.json().catch(() => ({}));
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal memperbarui analisis teknis AI.');
            }

            renderLlmResult(data.llm);
            renderRemediationPanel(lastYoloResult, data.llm);
            updateStepper('completed');
        } catch (err) {
            renderLlmResult({
                available: false,
                message: err?.message || 'Layanan interpretasi teknis belum dapat dihubungi.',
                model: llmActiveModel?.textContent || null,
            });
            updateStepper('completed');
        } finally {
            refreshInsightBtn.disabled = false;
            refreshInsightBtn.classList.remove('is-loading');
            if (refreshInsightBtnText) refreshInsightBtnText.textContent = 'Perbarui Analisis';
        }
    }

    async function refreshHealthPills() {
        try {
            const res = await fetch(healthUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            const fastapiReady = Boolean(data.fastapi?.ready);
            const llmReady = Boolean(data.openrouter?.configured);

            const fastapiPill = document.getElementById('fastapiStatusPill');
            const fastapiText = document.getElementById('fastapiStatusText');
            if (data.fastapi && fastapiPill && fastapiText) {
                fastapiPill.className = `gvs-tech-pill status-pill ${fastapiReady ? 'is-ok' : 'is-err'}`;
                fastapiText.textContent = fastapiReady ? 'Ready' : 'Offline';
            }

            const llmPill = document.getElementById('llmStatusPill');
            const llmText = document.getElementById('llmStatusText');
            if (data.openrouter && llmPill && llmText) {
                llmPill.className = `gvs-tech-pill status-pill ${llmReady ? 'is-ok' : 'is-warn'}`;
                llmText.textContent = llmReady
                    ? data.openrouter.model
                    : 'LLM belum terhubung';
                if (data.openrouter.model) {
                    llmActiveModel.textContent = data.openrouter.model;
                }
            }

            if (unifiedSystemPill && unifiedSystemText) {
                if (!fastapiReady) {
                    unifiedSystemPill.className = 'gvs-unified-status is-err';
                    unifiedSystemText.textContent = 'Layanan Deteksi Mengalami Gangguan';
                } else if (!llmReady) {
                    unifiedSystemPill.className = 'gvs-unified-status is-warn';
                    unifiedSystemText.textContent = 'Deteksi Siap · LLM Belum Terhubung';
                } else {
                    unifiedSystemPill.className = 'gvs-unified-status is-ok';
                    unifiedSystemText.textContent = 'Sistem Siap Digunakan';
                }
            }
        } catch {
            // Silent fail on background health check
        }
    }

    /* Lightbox & Download Handlers */
    function openLightbox() {
        if (!annotatedResultImg.getAttribute('src')) return;
        snapshotLightbox.classList.add('is-open');
    }

    function closeLightbox() {
        snapshotLightbox.classList.remove('is-open');
    }

    zoomSnapshotBtn?.addEventListener('click', openLightbox);
    snapshotImgTrigger?.addEventListener('click', openLightbox);
    closeLightboxBtn?.addEventListener('click', closeLightbox);
    snapshotLightbox?.addEventListener('click', (e) => {
        if (e.target === snapshotLightbox) closeLightbox();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && snapshotLightbox?.classList.contains('is-open')) {
            closeLightbox();
        }
    });

    downloadSnapshotBtn?.addEventListener('click', () => {
        const src = annotatedResultImg.getAttribute('src');
        if (!src) return;
        const link = document.createElement('a');
        const baseName = selectedFile ? selectedFile.name.replace(/\.[^.]+$/, '') : 'groin';
        link.download = `inspeksi-${baseName}.png`;
        link.href = src;
        link.click();
    });

    /* Upload & Drag-Drop Listeners */
    uploadBtn.addEventListener('click', () => imageInput.click());
    changeFileBtn?.addEventListener('click', () => imageInput.click());
    removeFileBtn?.addEventListener('click', clearSelectedFile);

    dropzone.addEventListener('click', () => {
        if (!selectedFile) imageInput.click();
    });

    dropzone.addEventListener('keydown', (e) => {
        if ((e.key === 'Enter' || e.key === ' ') && !selectedFile) {
            e.preventDefault();
            imageInput.click();
        }
    });

    imageInput.addEventListener('change', (e) => {
        if (e.target.files?.[0]) {
            handleSelectedFile(e.target.files[0]);
        }
    });

    ['dragenter', 'dragover'].forEach((evt) => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach((evt) => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const file = e.dataTransfer?.files?.[0];
        if (file) handleSelectedFile(file);
    });

    confInput.addEventListener('input', () => {
        confValueLabel.textContent = Number(confInput.value).toFixed(2);
    });

    toggleBoxes.addEventListener('change', () => {
        if (lastYoloResult) {
            drawBoundingBoxes(lastYoloResult, 1, highlightedDetIndex);
            updateAnnotatedSnapshot(lastYoloResult);
        }
    });

    window.addEventListener('resize', () => {
        if (lastYoloResult) drawBoundingBoxes(lastYoloResult, 1, highlightedDetIndex);
    });

    analyzeBtn.addEventListener('click', runAnalyze);
    refreshInsightBtn.addEventListener('click', refreshInsightOnly);
})();
</script>
@endpush
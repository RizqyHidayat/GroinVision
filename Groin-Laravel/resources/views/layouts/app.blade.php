<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'GroinVision — Coastal Infrastructure AI Inspector')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app-theme.css') }}">

    <style>
        /* ========== UPGRADED NAVBAR & ACTIVE INDICATOR ========== */
        .site-header {
            transition: background-color 240ms ease, border-color 240ms ease, box-shadow 240ms ease;
        }

        .site-header .nav-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.32rem;
            border-radius: 999px;
        }

        .site-header .nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            padding: 0.48rem 0.95rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 180ms ease, background-color 200ms ease, box-shadow 200ms ease, transform 180ms ease;
        }

        .site-header .nav-link:hover {
            transform: translateY(-1px);
        }

        .site-header .nav-link.active::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #0284c7;
            box-shadow: 0 0 8px rgba(14, 165, 233, 0.65);
            flex-shrink: 0;
        }

        /* Inner Pages (Technology, AI Scanner, Report) */
        body.gv-body-inner .site-header .nav-link.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08);
        }

        /* Fullscreen Home Page: Floating Transparent / Glassmorphism Navbar */
        body.gv-body-home {
            background-color: #020814;
        }

        body.gv-body-home .site-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 80;
            background: linear-gradient(180deg, rgba(2, 8, 20, 0.72) 0%, rgba(2, 8, 20, 0) 100%);
            border-bottom: 1px solid transparent;
            box-shadow: none;
            backdrop-filter: none;
        }

        body.gv-body-home .site-header .brand {
            color: #f8fafc;
        }

        body.gv-body-home .site-header .brand-mark {
            box-shadow: 0 0 18px rgba(14, 165, 233, 0.45);
        }

        body.gv-body-home .site-header .nav-pill {
            background: rgba(8, 25, 48, 0.56);
            border: 1px solid rgba(125, 211, 252, 0.2);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 12px 32px -10px rgba(2, 8, 20, 0.65);
        }

        body.gv-body-home .site-header .nav-link {
            color: rgba(226, 232, 240, 0.82);
        }

        body.gv-body-home .site-header .nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.07);
        }

        body.gv-body-home .site-header .nav-link.active {
            color: #ffffff;
            background: rgba(14, 165, 233, 0.2);
            border: 1px solid rgba(56, 189, 248, 0.38);
            box-shadow: 0 0 18px -4px rgba(14, 165, 233, 0.35);
        }

        body.gv-body-home .site-header .nav-link.active::before {
            background: #38bdf8;
            box-shadow: 0 0 10px #38bdf8;
        }

        body.gv-body-home .site-header .nav-toggle {
            background: rgba(8, 25, 48, 0.68);
            border: 1px solid rgba(125, 211, 252, 0.28);
            color: #f8fafc;
            border-radius: 10px;
            backdrop-filter: blur(12px);
        }

        /* Responsive Mobile Dropdown */
        @media screen and (max-width: 820px) {
            body.gv-body-home .site-header .nav-pill {
                border-radius: 16px;
                padding: 0.55rem;
                background: rgba(6, 20, 40, 0.94);
                border: 1px solid rgba(125, 211, 252, 0.26);
            }

            .site-header .nav-pill.is-open .nav-link {
                width: 100%;
                justify-content: flex-start;
                padding: 0.68rem 1rem;
                border-radius: 10px;
            }
        }
    </style>
    @stack('styles')
</head>
@php
    $isHomePage = request()->routeIs('home');
    $aboutUrl = \Illuminate\Support\Facades\Route::has('about')
        ? route('about')
        : route('landing') . '#about-team';
@endphp
<body class="{{ $isHomePage ? 'gv-body-home' : 'gv-body-inner' }}">
    <header class="site-header">
        <div class="container">
            <nav class="navbar" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 17L10 11L14 15L20 7" />
                            <path d="M16 7H20V11" />
                        </svg>
                    </span>
                    <span>GroinVision</span>
                </a>

                <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu navigasi" aria-expanded="false">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                    </svg>
                </button>

                <div class="nav-pill" id="navMenu">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('landing') }}" id="navLinkTech" class="nav-link {{ request()->routeIs('landing') ? 'active' : '' }}">
                        Technology
                    </a>
                    <a href="{{ route('scanner') }}" class="nav-link {{ request()->routeIs('scanner') ? 'active' : '' }}">
                        AI Scanner
                    </a>
                    <a href="{{ route('report') }}" class="nav-link {{ request()->routeIs('report') ? 'active' : '' }}">
                        Report
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    @unless($isHomePage)
        <footer class="site-footer">
            <div class="container footer-inner">
                <div>
                    <strong style="color: var(--ink);">GroinVision</strong> — Sistem Inspeksi Kerusakan Groin Pantai berbasis YOLOv11s ONNX &amp; OpenRouter LLM.
                </div>
                <div class="footer-links">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('landing') }}">Technology</a>
                    <a href="{{ route('scanner') }}">AI Scanner</a>
                    <a href="{{ route('report') }}">Report</a>
                </div>
            </div>
        </footer>
    @endunless

    <script>
        (() => {
            const navToggle = document.getElementById('navToggle');
            const navMenu = document.getElementById('navMenu');

            if (navToggle && navMenu) {
                navToggle.addEventListener('click', () => {
                    const isOpen = navMenu.classList.toggle('is-open');
                    navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });

                navMenu.querySelectorAll('a').forEach((link) => {
                    link.addEventListener('click', () => {
                        navMenu.classList.remove('is-open');
                        navToggle.setAttribute('aria-expanded', 'false');
                    });
                });
            }

            // Sinkronkan indikator aktif antara Technology dan About Team jika menggunakan anchor #about-team
            const techLink = document.getElementById('navLinkTech');
            const aboutLink = document.getElementById('navLinkAbout');
            const syncHashActive = () => {
                if (!techLink || !aboutLink) return;
                const isTechRoute = @json(request()->routeIs('landing'));
                if (!isTechRoute) return;

                if (window.location.hash === '#about-team') {
                    techLink.classList.remove('active');
                    aboutLink.classList.add('active');
                } else {
                    aboutLink.classList.remove('active');
                    techLink.classList.add('active');
                }
            };

            syncHashActive();
            window.addEventListener('hashchange', syncHashActive);
        })();
    </script>
    @stack('scripts')
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'VIBESHIELD') - VIBESHIELD</title>
    <link rel="stylesheet" href="{{ asset('css/vibeshield.css') }}">
</head>
<body>

<nav class="navbar">
    <div class="container navbar-inner">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </span>
            <span class="brand-text">VIBE<span>SHIELD</span></span>
        </a>

        <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka navigasi" aria-expanded="false">
            &#9776;
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('scans.index') }}" class="{{ request()->routeIs('scans.index', 'scans.show') ? 'active' : '' }}">Riwayat Scan</a></li>
            <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Layanan</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a></li>
            <li><a href="{{ route('scans.create') }}" class="nav-cta">Mulai VibeScan</a></li>
        </ul>
    </div>
</nav>

<main class="main-content">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <div>
            <strong>VIBESHIELD</strong> &mdash; Prototype Platform Pemeriksaan Keamanan Aplikasi Berbasis AI (Tugas Kewirausahaan).
        </div>
        <div>
            Mode Demo Simulasi &bull; Tidak melakukan pemindaian ke target eksternal.
        </div>
    </div>
</footer>

<script>
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }
</script>
</body>
</html>

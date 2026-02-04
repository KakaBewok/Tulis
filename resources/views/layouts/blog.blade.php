<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tulis - Blog</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    
    <!-- ========================================
         NAVBAR WITH MOBILE HAMBURGER
         ======================================== -->
    <nav class="nb-navbar" x-data="{ mobileOpen: false }">
        <div class="nb-container" style="display: flex; justify-content: space-between; align-items: center;">
            <!-- Brand -->
            <a href="{{ route('blog.index') }}" class="nb-navbar-brand">
                TULIS<span class="nb-navbar-brand-dot"></span>
            </a>

            <!-- Desktop Navigation -->
            <div class="desktop-nav" style="display: none;">
                <a href="{{ route('home') }}" class="nb-navbar-link">Home</a>
                <a href="{{ route('blog.index') }}" class="nb-navbar-link">Blog</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nb-navbar-link">Dashboard</a>
                    <a href="/admin" class="nb-navbar-link" style="background-color: #FFD600; color: #000;">Admin</a>
                @else
                    <a href="{{ route('login') }}" class="nb-navbar-link" style="background-color: #FFD600; color: #000; border-color: #FFD600;">Login</a>
                @endauth
            </div>

            <!-- Hamburger Button (Mobile) -->
            <button 
                class="hamburger-btn"
                @click="mobileOpen = !mobileOpen"
                :class="{ 'hamburger-active': mobileOpen }"
            >
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>

        <!-- Mobile Menu Overlay -->
        <div 
            class="mobile-menu"
            x-show="mobileOpen"
            x-transition:enter="menu-enter"
            x-transition:enter-start="menu-enter-start"
            x-transition:enter-end="menu-enter-end"
            x-transition:leave="menu-leave"
            x-transition:leave-start="menu-leave-start"
            x-transition:leave-end="menu-leave-end"
            @click.outside="mobileOpen = false"
            style="display: none;"
        >
            <a href="{{ route('home') }}" class="mobile-menu-link" @click="mobileOpen = false">Home</a>
            <a href="{{ route('blog.index') }}" class="mobile-menu-link" @click="mobileOpen = false">Blog</a>
            @auth
                <a href="{{ route('dashboard') }}" class="mobile-menu-link" @click="mobileOpen = false">Dashboard</a>
                <a href="/admin" class="mobile-menu-link mobile-menu-highlight" @click="mobileOpen = false">Admin</a>
            @else
                <a href="{{ route('login') }}" class="mobile-menu-link mobile-menu-highlight" @click="mobileOpen = false">Login</a>
            @endauth
        </div>
    </nav>

    <style>
    /* Desktop nav show on md+ */
    @media (min-width: 768px) {
        .desktop-nav {
            display: flex !important;
            gap: 0.5rem;
        }
        .hamburger-btn {
            display: none !important;
        }
    }

    /* Hamburger Button */
    .hamburger-btn {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 5px;
        width: 40px;
        height: 40px;
        background: #FFD600;
        border: 3px solid #000;
        cursor: pointer;
        padding: 8px;
    }

    .hamburger-line {
        display: block;
        width: 100%;
        height: 3px;
        background: #000;
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .hamburger-active .hamburger-line:nth-child(1) {
        transform: rotate(45deg) translate(5px, 6px);
    }
    .hamburger-active .hamburger-line:nth-child(2) {
        opacity: 0;
    }
    .hamburger-active .hamburger-line:nth-child(3) {
        transform: rotate(-45deg) translate(5px, -6px);
    }

    /* Mobile Menu */
    .mobile-menu {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: #000;
        border-top: 4px solid #FFD600;
        border-bottom: 4px solid #FFD600;
        padding: 1rem;
        z-index: 100;
    }

    .mobile-menu-link {
        display: block;
        padding: 1rem;
        color: #FFF;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        text-decoration: none;
        border-bottom: 2px solid #333;
        transition: background 0.15s ease;
    }

    .mobile-menu-link:last-child {
        border-bottom: none;
    }

    .mobile-menu-link:hover {
        background: #222;
    }

    .mobile-menu-highlight {
        background: #FFD600;
        color: #000;
    }

    .mobile-menu-highlight:hover {
        background: #E6C200;
    }

    /* Menu transitions */
    .menu-enter { transition: all 0.2s ease-out; }
    .menu-enter-start { opacity: 0; transform: translateY(-10px); }
    .menu-enter-end { opacity: 1; transform: translateY(0); }
    .menu-leave { transition: all 0.15s ease-in; }
    .menu-leave-start { opacity: 1; transform: translateY(0); }
    .menu-leave-end { opacity: 0; transform: translateY(-10px); }
    </style>

    <!-- ========================================
         MAIN CONTENT
         ======================================== -->
    <main class="nb-section">
        {{ $slot }}
    </main>

    <!-- ========================================
         FOOTER
         ======================================== -->
    <footer class="nb-footer">
        <div class="nb-container">
            <div style="text-align: center;">
                <!-- Brand -->
                <h4 class="nb-title-large" style="color: #FFFFFF; margin-bottom: 0.75rem; font-size: 1.5rem;">
                    TULIS
                </h4>
                <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; opacity: 0.7; margin-bottom: 1.5rem;">
                    Write. Share. Connect.
                </p>

                <!-- Contact Info -->
                <div style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
                    <a href="https://instagram.com/calarayaproject" target="_blank" style="display: flex; align-items: center; gap: 0.5rem; color: #FFD600; text-decoration: none; font-weight: 700; font-size: 0.85rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        @calarayaproject
                    </a>
                    <span style="display: flex; align-items: center; gap: 0.5rem; color: #FFF; font-weight: 700; font-size: 0.85rem; opacity: 0.8;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Bogor
                    </span>
                </div>

                <!-- Links -->
                <nav style="display: flex; justify-content: center; gap: 1.5rem; margin-bottom: 1rem;">
                    <a href="#">Privacy</a>
                    <a href="#">Terms</a>
                    <a href="#">Contact</a>
                </nav>

                <!-- Copyright -->
                <p style="font-size: 0.7rem; text-transform: uppercase; opacity: 0.5;">
                    &copy; {{ date('Y') }} Tulis. All Rights Reserved.
                </p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

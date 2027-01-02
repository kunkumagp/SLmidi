<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Discover Sinhala, English and Hindi MIDI music on SLmidi.')">
    <meta name="theme-color" content="#f8fafc">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <title>@yield('title', 'SLmidi — Discover. Play. Create.')</title>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}?v=2" sizes="any">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="public-site">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="site-header-inner">
            <button class="mobile-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="main-navigation" aria-label="Open navigation">☰</button>
            <nav class="main-nav" id="main-navigation" data-main-nav aria-label="Main navigation">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('music.index') }}" @class(['active' => request()->routeIs('music.*')]) @if(request()->routeIs('music.*')) aria-current="page" @endif>Songs</a>
                <a href="{{ route('genres.index') }}" @class(['active' => request()->routeIs('genres.*')]) @if(request()->routeIs('genres.*')) aria-current="page" @endif>Genres</a>
                <a href="{{ route('artists.index') }}" @class(['active' => request()->routeIs('artists.*')]) @if(request()->routeIs('artists.*')) aria-current="page" @endif>Artists</a>
                <span class="nav-logo-slot">
                    <a class="nav-logo-box" href="{{ route('home') }}" aria-label="SLmidi home">
                        <img class="nav-logo-light" src="{{ asset('images/logo-light.png') }}" alt="">
                        <img class="nav-logo-dark" src="{{ asset('images/logo-dark.png') }}" alt="">
                    </a>
                </span>
                <a href="{{ route('lyrics.index') }}" @class(['active' => request()->routeIs('lyrics.*')]) @if(request()->routeIs('lyrics.*')) aria-current="page" @endif>Lyrics</a>
                <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
                <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif>Contact Us</a>
            </nav>
            <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch to dark theme" aria-pressed="false">◐</button>
        </div>

        
    </header>
    <main id="main-content">@yield('content')</main>
    <footer class="site-footer">
        <div class="footer-inner">
            <div class="footer-top">
                <div><a href="{{ route('home') }}" class="site-brand"><span class="brand-note" aria-hidden="true">♫</span> SL<span>midi</span></a><p class="footer-tagline">Discover. Play. Create.</p></div>
                <nav class="footer-nav" aria-label="Footer navigation">
                    <a href="{{ route('music.index') }}">Songs</a>
                    <a href="{{ route('genres.index') }}">Genres</a>
                    <a href="{{ route('artists.index') }}">Artists</a>
                    <a href="{{ route('lyrics.index') }}">Lyrics</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('contact') }}">Contact Us</a>
                </nav>
            </div>
            <div class="footer-bottom"><span>© {{ date('Y') }} SLmidi. All rights reserved.</span><span>Sinhala · English · Hindi MIDI music</span></div>
        </div>
    </footer>
    <button class="back-to-top" type="button" data-back-to-top aria-label="Back to top" title="Back to top" aria-hidden="true" tabindex="-1">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 19V5m-7 7 7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" /></svg>
    </button>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Discover Sinhala, English and Hindi MIDI music on SLmidi.')">
    <meta name="theme-color" content="#0f172a">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <title>@yield('title', 'SLmidi — Music in MIDI')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="sticky top-0 z-40 border-b border-white/10 bg-slate-950/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="shrink-0 text-2xl font-black tracking-tight text-white" aria-label="SLmidi home">SL<span class="text-cyan-400">midi</span></a>
            <nav class="flex items-center gap-4 text-sm font-medium text-slate-300 sm:gap-7" aria-label="Main navigation">
                <a class="transition hover:text-cyan-300" href="{{ route('music.index') }}">Music library</a>
                <a class="hidden transition hover:text-cyan-300 sm:inline" href="{{ route('home') }}#languages">Languages</a>
                <a class="hidden transition hover:text-cyan-300 sm:inline" href="{{ route('home') }}#about">About</a>
            </nav>
            <span class="hidden rounded-full border border-cyan-400/30 px-3 py-1 text-xs font-semibold text-cyan-300 md:inline">SIN · ENG · HIN</span>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="mt-16 border-t border-white/10 bg-slate-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p>© {{ date('Y') }} SLmidi. Built for music lovers.</p>
            <p>Sinhala · English · Hindi</p>
        </div>
    </footer>
</body>
</html>

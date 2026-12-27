<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Discover Sinhala, English and Hindi MIDI music on SLmidi.')">
    <meta name="theme-color" content="#101827">
    <title>@yield('title', 'SLmidi — Music in MIDI')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-white/10 bg-slate-950/90">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
            <a href="{{ route('home') }}" class="text-2xl font-black tracking-tight text-white">SL<span class="text-cyan-400">midi</span></a>
            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-300 sm:flex" aria-label="Main navigation">
                <a class="transition hover:text-cyan-300" href="{{ route('home') }}#library">Music library</a>
                <a class="transition hover:text-cyan-300" href="{{ route('home') }}#languages">Languages</a>
                <a class="transition hover:text-cyan-300" href="{{ route('home') }}#about">About</a>
            </nav>
            <span class="rounded-full border border-cyan-400/30 px-3 py-1 text-xs font-semibold text-cyan-300">SIN · ENG · HIN</span>
        </div>
    </header>
    <main>@yield('content')</main>
    <footer class="border-t border-white/10 bg-slate-950">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-8 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} SLmidi. Built for music lovers.</p>
            <p>Sinhala · English · Hindi</p>
        </div>
    </footer>
</body>
</html>

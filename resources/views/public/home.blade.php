@extends('layouts.app')

@section('title', 'SLmidi — Discover Music in MIDI')
@section('meta_description', 'Explore a growing collection of Sinhala, English and Hindi MIDI music on SLmidi.')

@section('content')
<section class="relative isolate overflow-hidden">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_rgba(8,145,178,0.22),_transparent_55%)]"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 lg:grid-cols-[1.2fr_0.8fr] lg:py-32">
        <div>
            <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-cyan-200"><span class="h-2 w-2 rounded-full bg-cyan-400"></span>Music connects us</p>
            <h1 class="max-w-3xl text-5xl font-black leading-[1.08] tracking-tight text-white sm:text-6xl lg:text-7xl">Your music.<br><span class="text-cyan-300">Your language.</span></h1>
            <p class="mt-7 max-w-xl text-lg leading-8 text-slate-300">Discover MIDI music across Sinhala, English and Hindi. A music library made for curious listeners, creators and keyboard lovers.</p>
            <a href="#languages" class="mt-9 inline-flex items-center rounded-lg bg-cyan-400 px-6 py-3.5 font-bold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:bg-cyan-300">Explore the library <span class="ml-3" aria-hidden="true">→</span></a>
        </div>
        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute -inset-8 rounded-full bg-cyan-500/10 blur-3xl"></div>
            <div class="relative rounded-3xl border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-black/30">
                <div class="mb-8 flex items-center justify-between"><span class="text-sm font-semibold text-slate-300">THE SLmidi COLLECTION</span><span class="text-xs text-cyan-300">01 / 03</span></div>
                <div class="flex h-44 items-end justify-center gap-2" aria-hidden="true">
                    @foreach ([34, 58, 43, 78, 52, 94, 65, 40, 73, 50, 88, 57, 36, 69, 46, 82, 55, 32] as $height)
                        <span class="w-3 rounded-t-full bg-gradient-to-t from-cyan-600 to-cyan-300" style="height: {{ $height }}%"></span>
                    @endforeach
                </div>
                <div class="mt-8 grid grid-cols-3 gap-3 text-center">
                    <div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">සිං</p><p class="mt-1 text-xs text-slate-400">Sinhala</p></div>
                    <div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">A</p><p class="mt-1 text-xs text-slate-400">English</p></div>
                    <div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">हिं</p><p class="mt-1 text-xs text-slate-400">Hindi</p></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="languages" class="border-y border-white/10 bg-slate-900/60">
    <div class="mx-auto max-w-7xl px-6 py-20">
        <div class="max-w-2xl"><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">Three languages. One library.</p><h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">Find the music you love.</h2><p class="mt-4 leading-7 text-slate-400">Browse music by language and explore a collection that brings different musical cultures together.</p></div>
        <div id="library" class="mt-10 grid gap-5 md:grid-cols-3">
            <article class="rounded-2xl border border-white/10 bg-slate-950 p-7 transition hover:-translate-y-1 hover:border-cyan-400/40"><p class="text-4xl" aria-hidden="true">සිං</p><h3 class="mt-5 text-xl font-bold text-white">Sinhala MIDI</h3><p class="mt-2 text-sm leading-6 text-slate-400">Explore Sinhala songs and local musical traditions.</p><span class="mt-6 inline-block text-sm font-semibold text-cyan-300">Coming in the next phase</span></article>
            <article class="rounded-2xl border border-white/10 bg-slate-950 p-7 transition hover:-translate-y-1 hover:border-cyan-400/40"><p class="text-4xl font-black" aria-hidden="true">A</p><h3 class="mt-5 text-xl font-bold text-white">English MIDI</h3><p class="mt-2 text-sm leading-6 text-slate-400">Discover international pop, film and instrumental music.</p><span class="mt-6 inline-block text-sm font-semibold text-cyan-300">Coming in the next phase</span></article>
            <article class="rounded-2xl border border-white/10 bg-slate-950 p-7 transition hover:-translate-y-1 hover:border-cyan-400/40"><p class="text-4xl" aria-hidden="true">हिं</p><h3 class="mt-5 text-xl font-bold text-white">Hindi MIDI</h3><p class="mt-2 text-sm leading-6 text-slate-400">Explore Hindi film music and popular melodies.</p><span class="mt-6 inline-block text-sm font-semibold text-cyan-300">Coming in the next phase</span></article>
        </div>
    </div>
</section>
<section id="about" class="mx-auto max-w-7xl px-6 py-20"><div class="rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900 to-slate-900/30 p-8 sm:p-12"><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">About SLmidi</p><h2 class="mt-4 max-w-2xl text-3xl font-black text-white">A fresh home for music in MIDI format.</h2><p class="mt-5 max-w-3xl leading-7 text-slate-400">SLmidi is being built as a multilingual music discovery platform. The catalogue, search, downloads and more features will be introduced as development progresses.</p></div></section>
@endsection

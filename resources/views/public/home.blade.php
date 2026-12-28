@extends('layouts.app')

@section('title', 'SLmidi — Discover Sinhala, English & Hindi MIDI Music')
@section('meta_description', 'Discover, search and download authorized Sinhala, English and Hindi MIDI music. Explore the SLmidi music library.')

@section('content')
<section class="relative isolate overflow-hidden">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_rgba(8,145,178,0.22),_transparent_55%)]"></div>
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 sm:px-6 lg:grid-cols-[1.2fr_0.8fr] lg:py-28">
        <div>
            <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.2em] text-cyan-200"><span class="h-2 w-2 rounded-full bg-cyan-400"></span>Music connects us</p>
            <h1 class="max-w-3xl text-5xl font-black leading-[1.08] tracking-tight text-white sm:text-6xl lg:text-7xl">Your music.<br><span class="text-cyan-300">Your language.</span></h1>
            <p class="mt-7 max-w-xl text-lg leading-8 text-slate-300">Discover MIDI music across Sinhala, English and Hindi. Find your favourite tracks, explore new sounds and download authorized MIDI files.</p>
            <a href="{{ route('music.index') }}" class="mt-9 inline-flex items-center rounded-lg bg-cyan-400 px-6 py-3.5 font-bold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:bg-cyan-300">Explore music library <span class="ml-3" aria-hidden="true">→</span></a>
        </div>
        <div class="relative mx-auto w-full max-w-md"><div class="absolute -inset-8 rounded-full bg-cyan-500/10 blur-3xl"></div><div class="relative rounded-3xl border border-white/10 bg-slate-900/80 p-8 shadow-2xl shadow-black/30">
            <div class="mb-8 flex items-center justify-between"><span class="text-sm font-semibold text-slate-300">THE SLmidi COLLECTION</span><span class="text-xs text-cyan-300">SIN · ENG · HIN</span></div>
            <div class="flex h-44 items-end justify-center gap-2" aria-hidden="true">@foreach ([34,58,43,78,52,94,65,40,73,50,88,57,36,69,46,82,55,32] as $height)<span class="w-3 rounded-t-full bg-gradient-to-t from-cyan-600 to-cyan-300" style="height: {{ $height }}%"></span>@endforeach</div>
            <div class="mt-8 grid grid-cols-3 gap-3 text-center"><div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">සිං</p><p class="mt-1 text-xs text-slate-400">Sinhala</p></div><div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">A</p><p class="mt-1 text-xs text-slate-400">English</p></div><div class="rounded-xl bg-white/5 p-3"><p class="text-2xl font-black text-white">हिं</p><p class="mt-1 text-xs text-slate-400">Hindi</p></div></div>
        </div></div>
    </div>
</section>
<section id="languages" class="border-y border-white/10 bg-slate-900/60">
    <div class="mx-auto max-w-7xl px-5 py-16 sm:px-6"><div class="max-w-2xl"><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">Three languages. One library.</p><h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">Find the music you love.</h2><p class="mt-4 leading-7 text-slate-400">Explore Sinhala, English and Hindi MIDI music. Choose a language to start browsing.</p></div>
        <div class="mt-9 grid gap-5 md:grid-cols-3">
            @foreach ([['code'=>'si','symbol'=>'සිං','name'=>'Sinhala','description'=>'Explore Sinhala songs and local musical traditions.'],['code'=>'en','symbol'=>'A','name'=>'English','description'=>'Discover international pop, film and instrumental music.'],['code'=>'hi','symbol'=>'हिं','name'=>'Hindi','description'=>'Explore Hindi film music and popular melodies.']] as $language)
                <a href="{{ route('music.index', ['language' => $language['code']]) }}" class="rounded-2xl border border-white/10 bg-slate-950 p-7 transition hover:-translate-y-1 hover:border-cyan-400/40"><p class="text-4xl font-black text-white" aria-hidden="true">{{ $language['symbol'] }}</p><h3 class="mt-5 text-xl font-bold text-white">{{ $language['name'] }} MIDI</h3><p class="mt-2 text-sm leading-6 text-slate-400">{{ $language['description'] }}</p><span class="mt-6 inline-block text-sm font-semibold text-cyan-300">Browse {{ $language['name'] }} →</span></a>
            @endforeach
        </div>
    </div>
</section>
@if ($categories->isNotEmpty())
<section class="mx-auto max-w-7xl px-5 py-14 sm:px-6"><div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">Browse by style</p><h2 class="mt-2 text-2xl font-black text-white">Music categories</h2></div><a href="{{ route('music.index') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">All music →</a></div><div class="mt-6 flex flex-wrap gap-3">@foreach ($categories as $category)<a href="{{ route('music.index', ['category' => $category->slug]) }}" class="rounded-full border border-white/10 bg-slate-900 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/50 hover:text-cyan-300">{{ $category->name }}</a>@endforeach</div></section>
@endif
@if ($recent->isNotEmpty())
<section class="mx-auto max-w-7xl px-5 py-12 sm:px-6"><div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">Fresh additions</p><h2 class="mt-2 text-2xl font-black text-white">Recently added</h2></div><a href="{{ route('music.index') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">Browse library →</a></div><div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($recent as $item) @include('public.partials.music-card', ['item' => $item]) @endforeach</div></section>
@endif
@if ($popular->isNotEmpty())
<section class="border-y border-white/10 bg-slate-900/50"><div class="mx-auto max-w-7xl px-5 py-14 sm:px-6"><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">Listener favourites</p><h2 class="mt-2 text-2xl font-black text-white">Popular music</h2><div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($popular as $item) @include('public.partials.music-card', ['item' => $item]) @endforeach</div></div></section>
@endif
@if ($recent->isEmpty() && $popular->isEmpty())
<section class="mx-auto max-w-7xl px-5 py-14 sm:px-6"><div class="rounded-2xl border border-dashed border-white/15 bg-slate-900/50 px-6 py-12 text-center"><h2 class="text-xl font-bold text-white">The music collection is growing</h2><p class="mt-2 text-sm text-slate-400">There are no published MIDI tracks available just yet. Please check back soon.</p><a href="{{ route('music.index') }}" class="mt-5 inline-flex rounded-lg bg-cyan-400 px-4 py-2.5 text-sm font-bold text-slate-950">Explore the library</a></div></section>
@endif
<section id="about" class="mx-auto max-w-7xl px-5 py-16 sm:px-6"><div class="rounded-3xl border border-white/10 bg-gradient-to-br from-slate-900 to-slate-900/30 p-8 sm:p-12"><p class="text-sm font-bold uppercase tracking-[0.2em] text-cyan-300">About SLmidi</p><h2 class="mt-4 max-w-2xl text-3xl font-black text-white">A fresh home for music in MIDI format.</h2><p class="mt-5 max-w-3xl leading-7 text-slate-400">SLmidi brings Sinhala, English and Hindi MIDI music together in one easy-to-explore library. Downloads are provided only for files that have been confirmed for redistribution.</p></div></section>
@endsection

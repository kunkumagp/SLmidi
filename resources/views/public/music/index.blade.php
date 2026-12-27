@extends('layouts.app')

@section('title', 'Music Library — SLmidi')
@section('meta_description', 'Search and browse Sinhala, English and Hindi MIDI music by language and category on SLmidi.')

@section('content')
<section class="border-b border-white/10 bg-slate-900/50">
    <div class="mx-auto max-w-7xl px-5 py-14 sm:px-6">
        <p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">Explore the collection</p>
        <h1 class="mt-3 text-4xl font-black tracking-tight text-white sm:text-5xl">Music library</h1>
        <p class="mt-4 max-w-2xl leading-7 text-slate-400">Find MIDI music by title, language or category.</p>
        <form method="GET" action="{{ route('music.index') }}" class="mt-8 grid gap-3 rounded-2xl border border-white/10 bg-slate-950 p-4 sm:grid-cols-4">
            <label class="sm:col-span-2"><span class="sr-only">Search music</span><input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Search songs or descriptions…" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500 focus:border-cyan-400 focus:outline-none"></label>
            <label><span class="sr-only">Language</span><select name="language" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none"><option value="">All languages</option><option value="si" @selected(($filters['language'] ?? '') === 'si')>Sinhala</option><option value="en" @selected(($filters['language'] ?? '') === 'en')>English</option><option value="hi" @selected(($filters['language'] ?? '') === 'hi')>Hindi</option></select></label>
            <label><span class="sr-only">Category</span><select name="category" class="w-full rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white focus:border-cyan-400 focus:outline-none"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select></label>
            <div class="flex flex-wrap items-center gap-3 sm:col-span-4"><button class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300">Search music</button><a href="{{ route('music.index') }}" class="px-3 py-3 text-sm font-semibold text-slate-400 hover:text-white">Clear filters</a></div>
        </form>
        @if ($categories->isNotEmpty())
            <div class="mt-5 flex flex-wrap gap-2" aria-label="Browse categories">
                @foreach ($categories as $category)
                    <a href="{{ route('music.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}" class="rounded-full border border-white/10 px-3 py-1.5 text-xs text-slate-300 transition hover:border-cyan-400/50 hover:text-cyan-300">{{ $category->name }}</a>
                @endforeach
            </div>
        @endif
    </div>
</section>
<section class="mx-auto max-w-7xl px-5 py-12 sm:px-6">
    <div class="mb-7 flex flex-wrap items-end justify-between gap-3"><div><h2 class="text-2xl font-bold text-white">Browse music</h2><p class="mt-1 text-sm text-slate-500">{{ $music->total() }} matching {{ $music->total() === 1 ? 'track' : 'tracks' }}</p></div></div>
    @if ($music->isNotEmpty())
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@foreach ($music as $item) @include('public.partials.music-card', ['item' => $item]) @endforeach</div>
        <div class="mt-9">{{ $music->links() }}</div>
    @else
        <div class="rounded-2xl border border-dashed border-white/15 bg-slate-900/50 px-6 py-16 text-center"><p class="text-lg font-semibold text-white">No music found</p><p class="mt-2 text-sm text-slate-400">Try another search term or remove one of the filters.</p><a href="{{ route('music.index') }}" class="mt-5 inline-flex rounded-lg bg-cyan-400 px-4 py-2.5 text-sm font-bold text-slate-950">View all music</a></div>
    @endif
</section>
@endsection

@extends('layouts.app')

@section('title', $music->title.' — SLmidi')
@section('meta_description', $description)
@section('content')
<section class="mx-auto max-w-5xl px-5 py-12 sm:px-6 sm:py-16">
    <a href="{{ route('music.index') }}" class="text-sm font-semibold text-cyan-300 hover:text-cyan-200">← Back to music library</a>
    <article class="mt-7 overflow-hidden rounded-3xl border border-white/10 bg-slate-900">
        <div class="bg-gradient-to-br from-cyan-500/15 via-slate-900 to-slate-900 px-7 py-12 sm:px-12 sm:py-16">
            <span class="rounded-full bg-cyan-400/10 px-3 py-1.5 text-xs font-bold uppercase tracking-wide text-cyan-300">{{ ['si' => 'Sinhala', 'en' => 'English', 'hi' => 'Hindi'][$music->language] }} MIDI</span>
            <h1 class="mt-6 max-w-3xl text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl">{{ $music->title }}</h1>
            <div class="mt-5 flex flex-wrap gap-x-5 gap-y-2 text-sm text-slate-400">
                @if ($music->category)<span>Category: {{ $music->category->name }}</span>@endif
                <span>{{ number_format($music->download_count) }} downloads</span>
                @if ($music->published_at)<span>Published {{ $music->published_at->format('M j, Y') }}</span>@endif
            </div>
        </div>
        <div class="px-7 py-9 sm:px-12">
            <h2 class="text-lg font-bold text-white">About this track</h2>
            <div class="mt-4 whitespace-pre-line leading-8 text-slate-300">{{ $music->description ?: 'Explore this MIDI track from the SLmidi music collection.' }}</div>
            <div class="mt-9 flex flex-wrap items-center gap-4 border-t border-white/10 pt-8">
                <a href="{{ route('music.download', $music->slug) }}" class="inline-flex items-center rounded-xl bg-cyan-400 px-6 py-3.5 font-bold text-slate-950 transition hover:bg-cyan-300">Download MIDI <span class="ml-3" aria-hidden="true">↓</span></a>
                <span class="text-xs text-slate-500">Private, controlled download</span>
            </div>
        </div>
    </article>
</section>
@endsection

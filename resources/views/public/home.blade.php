@extends('layouts.app')

@section('title', 'SLmidi — Discover Sinhala, English & Hindi MIDI Music')
@section('meta_description', 'Discover and download authorized Sinhala, English and Hindi MIDI music. Search songs and artists on SLmidi.')

@section('content')
<section class="home-hero">
    <div class="hero-inner">
        <div class="hero-copy">
            <p class="eyebrow light">Your world of music</p>
            <h1>Discover.<br>Play. <span>Create.</span></h1>
            <p class="hero-description">Find MIDI tracks from Sinhala, English and Hindi music. Explore songs, discover artists and find your next musical inspiration.</p>
            <form method="GET" action="{{ route('music.index') }}" class="hero-search">
                <label class="sr-only" for="home-search">Search songs or artists</label>
                <input id="home-search" type="search" name="q" maxlength="100" placeholder="Search songs or artists…">
                <button type="submit">Search <span aria-hidden="true">→</span></button>
            </form>
            <div class="hero-languages"><span>සිං Sinhala</span><span>English</span><span>हिंदी Hindi</span></div>
            <a class="button button-light" href="{{ route('music.index') }}">Explore MIDI Tracks <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="hero-disc"><div class="disc-center">♫</div></div>
            <div class="floating-note note-one">♪</div><div class="floating-note note-two">♫</div>
            <div class="hero-art-caption"><span class="caption-dot"></span> A library for music lovers</div>
        </div>
    </div>
</section>

<section class="content-section language-section">
    <div class="section-heading"><div><p class="eyebrow">Explore by language</p><h2>Music speaks every language.</h2><p>Choose a language and discover the music you love.</p></div></div>
    <div class="language-grid">
        <a class="language-card" href="{{ route('music.index', ['language' => 'si']) }}"><span class="language-symbol">සිං</span><span><strong>Sinhala MIDI</strong><small>Discover Sinhala songs</small></span><b aria-hidden="true">→</b></a>
        <a class="language-card" href="{{ route('music.index', ['language' => 'en']) }}"><span class="language-symbol">A</span><span><strong>English MIDI</strong><small>Explore English music</small></span><b aria-hidden="true">→</b></a>
        <a class="language-card" href="{{ route('music.index', ['language' => 'hi']) }}"><span class="language-symbol">हिं</span><span><strong>Hindi MIDI</strong><small>Find Hindi melodies</small></span><b aria-hidden="true">→</b></a>
    </div>
</section>

@if ($categories->isNotEmpty())
<section class="content-section compact-section">
    <div class="section-heading inline-heading"><div><p class="eyebrow">Browse by style</p><h2>Music categories</h2></div><a class="text-link" href="{{ route('music.index') }}">All songs →</a></div>
    <div class="category-chips">@foreach ($categories as $category)<a href="{{ route('music.index', ['category' => $category->slug]) }}">{{ $category->name }} <span aria-hidden="true">↗</span></a>@endforeach</div>
</section>
@endif

@if ($recent->isNotEmpty())
<section class="content-section tinted-section">
    <div class="section-heading inline-heading"><div><p class="eyebrow">Fresh additions</p><h2>Latest MIDI Tracks</h2></div><a class="text-link" href="{{ route('music.index') }}">View all songs →</a></div>
    <div class="music-grid">@foreach ($recent as $item) @include('public.partials.music-card', ['item' => $item]) @endforeach</div>
</section>
@endif

@if ($artists->isNotEmpty())
<section class="content-section">
    <div class="section-heading inline-heading"><div><p class="eyebrow">Meet the musicians</p><h2>Discover Artists</h2></div><a class="text-link" href="{{ route('artists.index') }}">View all artists →</a></div>
    <div class="artist-grid">
        @foreach ($artists as $artist)
            <a class="artist-card" href="{{ route('music.index', ['q' => $artist]) }}"><span class="artist-avatar">{{ collect(explode(' ', $artist))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span><strong>{{ $artist }}</strong><small>Explore songs <span aria-hidden="true">→</span></small></a>
        @endforeach
    </div>
</section>
@endif

@if ($popular->isNotEmpty())
<section class="content-section tinted-section">
    <div class="section-heading"><p class="eyebrow">Listener favourites</p><h2>Popular MIDI Tracks</h2></div>
    <div class="music-grid">@foreach ($popular as $item) @include('public.partials.music-card', ['item' => $item]) @endforeach</div>
</section>
@endif

@if ($recent->isEmpty() && $popular->isEmpty())
<section class="content-section"><div class="empty-state"><span class="empty-icon">♫</span><h2>Your next favourite track is on its way.</h2><p>There are no published MIDI tracks available just yet. Please check back soon.</p><a class="button button-primary" href="{{ route('music.index') }}">Explore the library</a></div></section>
@endif

<section class="content-section about-strip">
    <div><p class="eyebrow light">About SLmidi</p><h2>A home for MIDI music.</h2><p>Discover Sinhala, English and Hindi music in one easy-to-explore library. Downloads are available only for MIDI files approved for redistribution.</p></div>
    <a class="button button-light" href="{{ route('about') }}">About Us <span aria-hidden="true">→</span></a>
</section>
@endsection

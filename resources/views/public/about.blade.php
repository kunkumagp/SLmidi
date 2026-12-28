@extends('layouts.app')

@section('title', 'About Us — SLmidi')
@section('meta_description', 'Learn about SLmidi, a multilingual discovery platform for authorized Sinhala, English and Hindi MIDI music.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner"><p class="eyebrow light">About SLmidi</p><h1>Music connects us.</h1><p>A simple place to discover MIDI music across languages.</p></div>
</section>
<section class="content-section about-page">
    <div class="about-feature"><span class="about-note" aria-hidden="true">♫</span><p class="eyebrow">Discover. Play. Create.</p><h2>One library. Three languages. A world of music.</h2><p>SLmidi brings Sinhala, English and Hindi MIDI tracks together in one easy-to-explore catalogue. Search for songs, discover artists and browse music by language or category.</p><a href="{{ route('music.index') }}" class="button button-primary">Explore MIDI Tracks <span aria-hidden="true">→</span></a></div>
    <div class="about-values">
        <article class="info-card"><span class="symbol">⌕</span><h2>Discover</h2><p>Find tracks by song name, artist, language and category.</p></article>
        <article class="info-card"><span class="symbol">♫</span><h2>Explore</h2><p>Browse Sinhala, English and Hindi music in one place.</p></article>
        <article class="info-card"><span class="symbol">↓</span><h2>Download</h2><p>Download MIDI files that have been confirmed for redistribution, through controlled download links.</p></article>
    </div>
    <div class="about-note-panel"><h2>Respect for music and creators</h2><p>SLmidi is designed to make authorized MIDI files easier to find. Only records with the required redistribution confirmation and an available private MIDI file are made public.</p></div>
</section>
@endsection

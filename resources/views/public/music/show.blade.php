@extends('layouts.app')

@section('title', $music->title.' — SLmidi')
@section('meta_description', $description)

@section('content')
<section class="content-section detail-section">
    <a href="{{ route('music.index') }}" class="back-link">← Back to MIDI Tracks</a>
    <article class="detail-card">
        <div class="detail-art"><span aria-hidden="true">♫</span><small>SLmidi MUSIC LIBRARY</small></div>
        <div class="detail-content">
            <span class="language-pill">{{ ['si' => 'Sinhala', 'en' => 'English', 'hi' => 'Hindi'][$music->language] }} MIDI</span>
            <h1>{{ $music->title }}</h1>
            @if ($music->artist)<p class="detail-artist">By <a href="{{ route('music.index', ['q' => $music->artist]) }}">{{ $music->artist }}</a></p>@endif
            <div class="detail-meta">@if ($music->category)<span>{{ $music->category->name }}</span>@endif<span>{{ number_format($music->download_count) }} downloads</span>@if ($music->published_at)<span>Published {{ $music->published_at->format('M j, Y') }}</span>@endif</div>
            <div class="detail-description"><h2>About this track</h2><p>{{ $music->description ?: 'Explore this MIDI track from the SLmidi music collection.' }}</p></div>
            <div class="detail-actions"><a href="{{ route('music.download', $music->slug) }}" class="button button-primary">Download MIDI <span aria-hidden="true">↓</span></a><span>Secure, controlled download</span></div>
        </div>
    </article>
</section>
@endsection

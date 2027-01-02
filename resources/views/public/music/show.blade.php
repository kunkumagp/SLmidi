@extends('layouts.app')

@section('title', $music->title.' — SLmidi')
@section('meta_description', $description)

@section('content')
<section class="content-section detail-section">
    <a href="{{ route('music.index') }}" class="back-link">← Back to MIDI Tracks</a>
    <article class="detail-card">
        <div class="detail-art">@include('public.partials.music-artwork', ['music' => $music])</div>
        <div class="detail-content">
            <span class="language-pill">{{ ['si' => 'Sinhala', 'en' => 'English', 'hi' => 'Hindi'][$music->language] }} MIDI</span>
            <h1>{{ $music->title }}</h1>
            @if ($music->artists->isNotEmpty())
                <p class="detail-artist">By
                    @foreach ($music->artists as $artist)
                        <a href="{{ route('artists.show', $artist) }}">{{ $artist->name }}</a>@if (!$loop->last), @endif
                    @endforeach
                </p>
            @elseif ($music->artist)
                <p class="detail-artist">By {{ $music->artist }}</p>
            @endif

            <div class="detail-meta">
                @foreach ($music->categories as $category)
                    <span>{{ $category->name }}</span>
                @endforeach
                @if ($music->categories->isEmpty() && $music->category)
                    <span>{{ $music->category->name }}</span>
                @endif
                <span>{{ number_format($music->download_count) }} downloads</span>
                @if ($music->published_at)
                    <span>Published {{ $music->published_at->format('M j, Y') }}</span>
                @endif
            </div>

            <div class="detail-description">
                <h2>About this track</h2>
                <p>{{ $music->description ?: 'Explore this MIDI track from the SLmidi music collection.' }}</p>
            </div>

            <div class="detail-description">
                <h2>Track information</h2>
                <p>Key: {{ $music->musical_key ?: $music->parsed_musical_key ?: 'Unknown' }} {{ $music->musical_mode ?: $music->parsed_musical_mode }}</p>
                <p>Tempo: {{ ($music->bpm ?: $music->parsed_bpm) ? number_format((float) ($music->bpm ?: $music->parsed_bpm), 2).' BPM' : 'Unknown' }}</p>
                <p>Duration: {{ ($music->duration_seconds ?: $music->parsed_duration_seconds) ? number_format((float) ($music->duration_seconds ?: $music->parsed_duration_seconds), 2).' seconds' : 'Unknown' }}</p>
                <p>Time signature: {{ $music->time_signature ?: $music->parsed_time_signature ?: 'Unknown' }}</p>
                <p>MIDI format: {{ $music->midi_format ?? 'Unknown' }}</p>
                <p>Tracks: {{ $music->track_count ?? 'Unknown' }} · Channels: {{ $music->channel_count ?? 'Unknown' }} · Notes: {{ $music->note_count ?? 'Unknown' }}</p>
                <p>Ticks per quarter note: {{ $music->ticks_per_quarter_note ?? 'Unknown' }}</p>
                @if ($music->parsed_tempo_changes)
                    <p class="mt-2">Tempo changes:</p>
                    <ul>
                        @foreach ($music->parsed_tempo_changes as $tempo)
                            <li>Tick {{ $tempo['tick'] }}: {{ number_format($tempo['bpm'], 2) }} BPM</li>
                        @endforeach
                    </ul>
                @endif
            </div>

                        @if ($publishedLyrics->isNotEmpty())
                <div class="detail-description">
                    <h2>Related lyrics</h2>
                    @foreach ($publishedLyrics as $lyric)
                        <p><a href="{{ route('lyrics.show', $lyric) }}">{{ $lyric->title }}</a></p>
                    @endforeach
                </div>
            @endif            @if ($music->status === 'published')
                <div class="detail-actions">
                    <a href="{{ route('music.download', $music->slug) }}" class="button button-primary">Download MIDI</a>
                    <span>Secure, controlled download</span>
                </div>
            @else
                <p class="detail-actions">This track is active. Its MIDI file is not available for download yet.</p>
            @endif
        </div>
    </article>
</section>
@endsection

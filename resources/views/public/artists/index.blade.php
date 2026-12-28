@extends('layouts.app')

@section('title', 'Artists — SLmidi')
@section('meta_description', 'Discover artists represented in the SLmidi Sinhala, English and Hindi MIDI collection.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner"><p class="eyebrow light">The people behind the music</p><h1>Artists</h1><p>Discover artists featured in our available MIDI collection.</p></div>
</section>
<section class="content-section">
    <form method="GET" action="{{ route('artists.index') }}" class="artist-search-panel">
        <label for="artist-search">Find an artist</label>
        <div><input id="artist-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Search artist name…"><button class="button button-primary" type="submit">Search <span aria-hidden="true">→</span></button></div>
    </form>
    @if ($artistCards->isNotEmpty())
        <div class="artist-grid artist-directory">
            @foreach ($artistCards as $artist)
                <a class="artist-card" href="{{ route('music.index', ['q' => $artist['name']]) }}">
                    <span class="artist-avatar">{{ collect(explode(' ', $artist['name']))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span>
                    <strong>{{ $artist['name'] }}</strong>
                    <small>{{ $artist['track_count'] }} {{ $artist['track_count'] === 1 ? 'available track' : 'available tracks' }} <span aria-hidden="true">→</span></small>
                </a>
            @endforeach
        </div>
        <div class="pagination-wrap">{{ $artistPage->links() }}</div>
    @else
        <div class="empty-state"><span class="empty-icon">♫</span><h2>No artists to show yet</h2><p>Artist listings appear when published MIDI tracks have artist details and an available file.</p><a href="{{ route('music.index') }}" class="button button-primary">Browse MIDI Tracks</a></div>
    @endif
</section>
@endsection

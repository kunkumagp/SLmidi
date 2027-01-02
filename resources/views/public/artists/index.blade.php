@extends('layouts.app')

@section('title', 'Artists â€” SLmidi')
@section('meta_description', 'Discover artists represented in the SLmidi music catalogue.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner"><p class="eyebrow light">The people behind the music</p><h1>Artists</h1><p>Discover artists featured in our collection.</p></div>
</section>
<section class="content-section">
    <form method="GET" class="artist-search-panel">
        <label for="artist-search">Find an artist</label>
        <div><input id="artist-search" name="q" value="{{ request('q') }}" placeholder="Search artist name"><button class="button button-primary">Search</button></div>
    </form>
    <div class="results-heading">
        <div><h2>Browse Artists</h2><p>{{ $artists->total() }} {{ $artists->total() === 1 ? 'artist' : 'artists' }}</p></div>
        <div class="view-switcher" data-view-switcher="artists" role="group" aria-label="Artist display view">
            <button type="button" data-view-value="grid" aria-pressed="true">Grid</button>
            <button type="button" data-view-value="list" aria-pressed="false">List</button>
        </div>
    </div>
    <div class="artist-grid artist-directory" data-view-content="artists" data-view-layout="grid">
        @forelse($artists as $artist)
            <a class="artist-card" href="{{ route('artists.show', $artist) }}">
                <span class="artist-avatar">{{ mb_substr($artist->name, 0, 1) }}</span>
                <strong>{{ $artist->name }}</strong>
                <small>{{ $artist->music_count }} songs <span aria-hidden="true">â†’</span></small>
            </a>
        @empty
            <p>No public artists yet.</p>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $artists->links() }}</div>
</section>
@endsection

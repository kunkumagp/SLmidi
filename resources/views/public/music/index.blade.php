@extends('layouts.app')

@section('title', 'Songs — Sinhala, English & Hindi MIDI Tracks | SLmidi')
@section('meta_description', 'Search MIDI songs by title or artist. Filter Sinhala, English and Hindi music and browse available tracks on SLmidi.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner"><p class="eyebrow light">Explore the collection</p><h1>MIDI Tracks</h1><p>Find your favourite songs. Search by song name or artist and filter by language.</p></div>
</section>
<section class="content-section songs-section">
    <form method="GET" action="{{ route('music.index') }}" class="filter-panel">
        <div class="filter-search"><label for="song-search">Search songs or artists</label><input id="song-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100" placeholder="Enter song name or artist…"></div>
        <div><label for="language-filter">Language</label><select id="language-filter" name="language"><option value="">All languages</option><option value="si" @selected(($filters['language'] ?? '') === 'si')>Sinhala</option><option value="en" @selected(($filters['language'] ?? '') === 'en')>English</option><option value="hi" @selected(($filters['language'] ?? '') === 'hi')>Hindi</option></select></div>
        <div><label for="category-filter">Category</label><select id="category-filter" name="category"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->slug }}" @selected(($filters['category'] ?? '') === $category->slug)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="filter-actions"><button class="button button-primary" type="submit">Search Tracks <span aria-hidden="true">→</span></button><a href="{{ route('music.index') }}" class="clear-link">Clear filters</a></div>
    </form>

    @if ($categories->isNotEmpty())
        <div class="category-chips filter-chips" aria-label="Browse categories">@foreach ($categories as $category)<a href="{{ route('music.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}">{{ $category->name }}</a>@endforeach</div>
    @endif

    <div class="results-heading">
        <div><h2>Browse Songs</h2><p>{{ $music->total() }} matching {{ $music->total() === 1 ? 'track' : 'tracks' }}</p></div>
        <div class="view-switcher" data-view-switcher="music" role="group" aria-label="Song display view">
            <button type="button" data-view-value="grid" aria-pressed="true">Grid</button>
            <button type="button" data-view-value="list" aria-pressed="false">List</button>
        </div>
    </div>
    @if ($music->isNotEmpty())
        <div class="music-grid catalogue-song-grid" data-view-content="music" data-view-layout="grid">@foreach ($music as $item) @include('public.partials.catalogue-song-tile', ['item' => $item]) @endforeach</div>
        <div class="pagination-wrap">{{ $music->links() }}</div>
    @else
        <div class="empty-state"><span class="empty-icon">♫</span><h2>No matching tracks found</h2><p>Try another song name, artist or language filter.</p><a href="{{ route('music.index') }}" class="button button-primary">Show all tracks</a></div>
    @endif
</section>
@endsection

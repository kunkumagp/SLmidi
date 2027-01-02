@extends('layouts.app')

@section('title', 'Browse Music Genres | SLmidi')
@section('meta_description', 'Browse established musical genres and regional styles in the SLmidi music catalogue.')

@section('content')
<section class="page-hero"><div class="page-hero-inner"><p class="eyebrow light">Explore by style</p><h1>Music genres</h1><p>Browse musical families, traditions and subgenres.</p></div></section>
<section class="content-section songs-section">
    <form method="GET" class="filter-panel"><div class="filter-search"><label for="genre-search">Search genres</label><input id="genre-search" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Genre, Sinhala or Hindi label"></div><div class="filter-actions"><button class="button button-primary" type="submit">Search genres <span aria-hidden="true">→</span></button><a href="{{ route('genres.index') }}" class="clear-link">Clear</a></div></form>
    <div class="category-chips filter-chips">@foreach($categories as $category)<a href="{{ route('genres.show',$category) }}">{{ $category->parent?->name ? $category->parent->name.' / ' : '' }}{{ $category->name }} <span>{{ $category->songs_count }} tracks</span></a>@endforeach</div>
    <div class="pagination-wrap">{{ $categories->links() }}</div>
</section>
@endsection

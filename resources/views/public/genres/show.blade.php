@extends('layouts.app')

@section('title', $category->name.' Music | SLmidi')
@section('meta_description', 'Browse '.$category->name.' MIDI tracks in the SLmidi catalogue.')

@section('content')
<section class="page-hero"><div class="page-hero-inner"><nav aria-label="Breadcrumb"><a href="{{ route('genres.index') }}">Music genres</a>@foreach($breadcrumbs as $ancestor)<span aria-hidden="true"> / </span><a href="{{ route('genres.show',$ancestor) }}">{{ $ancestor->name }}</a>@endforeach</nav><h1>{{ $category->name }}</h1><p>{{ $category->description ?: 'Browse tracks in this category and its subgenres.' }}</p></div></section>
<section class="content-section songs-section">
    @if($category->children()->where('is_active',true)->exists())<div class="category-chips filter-chips" aria-label="Subgenres">@foreach($category->children()->where('is_active',true)->orderBy('sort_order')->orderBy('name')->get() as $child)<a href="{{ route('genres.show',$child) }}">{{ $child->name }}</a>@endforeach</div>@endif
    <div class="results-heading"><div><h2>{{ $category->name }} songs</h2><p>{{ $music->total() }} matching tracks</p></div></div>
    @if($music->isNotEmpty())<div class="music-grid">@foreach($music as $item)@include('public.partials.music-card',['item'=>$item])@endforeach</div><div class="pagination-wrap">{{ $music->links() }}</div>@else<div class="empty-state"><h2>No available tracks yet</h2><p>More music in this category may be added later.</p><a href="{{ route('music.index') }}" class="button button-primary">Browse all tracks</a></div>@endif
</section>
@endsection

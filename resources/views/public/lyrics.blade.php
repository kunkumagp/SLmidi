@extends('layouts.app')

@section('title', 'Lyrics â€” SLmidi')
@section('meta_description', 'Explore song lyrics on SLmidi.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner">
        <p class="eyebrow light">Lyrics</p>
        <h1>Words behind the music.</h1>
        <p>Browse the SLmidi catalogue while we prepare the lyrics collection.</p>
    </div>
</section>
<section class="content-section">
    <div class="empty-state">
        <span class="empty-icon" aria-hidden="true">â™«</span>
        <h2>Lyrics are coming soon.</h2>
        <p>There are no lyrics published yet. Explore the music catalogue in the meantime.</p>
        <a class="button button-primary" href="{{ route('music.index') }}">Browse songs <span aria-hidden="true">â†’</span></a>
    </div>
</section>
@endsection

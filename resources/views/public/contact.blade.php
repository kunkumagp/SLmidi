@extends('layouts.app')

@section('title', 'Contact Us — SLmidi')
@section('meta_description', 'Contact information and feedback guidance for SLmidi.')

@section('content')
<section class="page-hero">
    <div class="page-hero-inner"><p class="eyebrow light">Contact SLmidi</p><h1>Let's talk music.</h1><p>Questions, feedback or MIDI track suggestions? We welcome your interest.</p></div>
</section>
<section class="content-section contact-page">
    <div class="contact-card">
        <span class="symbol">✉</span>
        <p class="eyebrow">Get in touch</p>
        <h2>We would love to hear from you.</h2>
        <p>SLmidi is currently an MVP and a public contact email or message-submission service has not yet been configured. We do not want to show a form that cannot reliably deliver your message.</p>
        <div class="contact-status"><span class="status-dot"></span> Public contact channel is not configured yet.</div>
        <a href="{{ route('music.index') }}" class="button button-primary">Browse MIDI Tracks <span aria-hidden="true">→</span></a>
    </div>
    <aside class="contact-side">
        <h2>Looking for a song?</h2>
        <p>Search the MIDI library by song title or artist name, or filter by Sinhala, English and Hindi.</p>
        <a class="text-link" href="{{ route('music.index') }}">Search MIDI Tracks →</a>
        <div class="contact-divider"></div>
        <h2>Want to discover artists?</h2>
        <p>Explore the artists represented in the currently available catalogue.</p>
        <a class="text-link" href="{{ route('artists.index') }}">Browse Artists →</a>
    </aside>
</section>
@endsection

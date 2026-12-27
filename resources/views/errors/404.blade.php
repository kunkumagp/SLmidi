@extends('layouts.app')

@section('title', 'Page not found — SLmidi')

@section('content')
<section class="mx-auto flex min-h-[65vh] max-w-3xl flex-col items-center justify-center px-6 py-20 text-center">
    <p class="text-sm font-bold uppercase tracking-[0.25em] text-cyan-300">Error 404</p>
    <h1 class="mt-5 text-5xl font-black text-white">This page is off the playlist.</h1>
    <p class="mt-5 max-w-lg leading-7 text-slate-400">We couldn't find the page you were looking for. It may have moved or may not exist yet.</p>
    <a href="{{ route('home') }}" class="mt-8 rounded-lg bg-cyan-400 px-6 py-3 font-bold text-slate-950 transition hover:bg-cyan-300">Back to SLmidi</a>
</section>
@endsection

@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-7xl px-5 py-12 sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-cyan-300">Administration</p>
        <h1 class="mt-3 text-3xl font-bold text-white sm:text-4xl">Welcome, {{ auth()->user()->name }}</h1>
        <p class="mt-3 max-w-2xl text-slate-400">Manage the catalogue and prepare authorized MIDI content for publication.</p>
        <section class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3" aria-label="Administration overview">
            <a href="{{ route('admin.categories.index') }}" class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:border-cyan-400/40">
                <div class="text-sm font-medium text-slate-400">Categories</div>
                <div class="mt-3 text-lg font-semibold text-white">Manage categories</div>
                <p class="mt-2 text-sm text-slate-500">Create and organize multilingual categories.</p>
            </a>
            <a href="{{ route('admin.music.index') }}" class="rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:border-cyan-400/40">
                <div class="text-sm font-medium text-slate-400">Music catalogue</div>
                <div class="mt-3 text-lg font-semibold text-white">Manage music</div>
                <p class="mt-2 text-sm text-slate-500">Edit metadata, language and draft status.</p>
            </a>
            <div class="rounded-2xl border border-white/10 bg-slate-900 p-6">
                <div class="text-sm font-medium text-slate-400">MIDI files</div>
                <div class="mt-3 text-lg font-semibold text-white">Phase 5</div>
                <p class="mt-2 text-sm text-slate-500">Secure upload and controlled downloads are next.</p>
            </div>
        </section>
    </main>
</div>
@endsection

@extends('layouts.admin')
@section('title', 'Edit music')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <a href="{{ route('admin.music.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200">← Back to music</a>
        <h1 class="mt-4 text-3xl font-bold text-white">Edit music</h1><p class="mt-2 text-sm text-slate-400">Upload or replace MIDI files, confirm redistribution rights, and control publication.</p>
        @include('admin.partials.flash')
        @include('admin.music._form', ['action' => route('admin.music.update', $music), 'method' => 'PUT'])
    </main>
</div>
@endsection

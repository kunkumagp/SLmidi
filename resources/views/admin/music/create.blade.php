@extends('layouts.admin')
@section('title', 'Add music')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <a href="{{ route('admin.music.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200">← Back to music</a>
        <h1 class="mt-4 text-3xl font-bold text-white">Add music</h1>
        <p class="mt-2 text-sm text-slate-400">Upload only MIDI content you own or are authorized to redistribute. New records remain drafts unless a valid file and rights confirmation are supplied.</p>
        @include('admin.partials.flash')
        @include('admin.music._form', ['action' => route('admin.music.store'), 'method' => 'POST'])
    </main>
</div>
@endsection

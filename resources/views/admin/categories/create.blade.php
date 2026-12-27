@extends('layouts.admin')
@section('title', 'Add category')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200">← Back to categories</a>
        <h1 class="mt-4 text-3xl font-bold text-white">Add category</h1>
        <p class="mt-2 text-sm text-slate-400">The URL slug is generated automatically from the main category name.</p>
        @include('admin.partials.flash')
        @include('admin.categories._form', ['action' => route('admin.categories.store'), 'method' => 'POST'])
    </main>
</div>
@endsection

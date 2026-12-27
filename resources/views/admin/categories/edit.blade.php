@extends('layouts.admin')
@section('title', 'Edit category')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-3xl px-5 py-10 sm:px-8">
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200">← Back to categories</a>
        <h1 class="mt-4 text-3xl font-bold text-white">Edit category</h1>
        @include('admin.partials.flash')
        @include('admin.categories._form', ['action' => route('admin.categories.update', $category), 'method' => 'PUT'])
    </main>
</div>
@endsection

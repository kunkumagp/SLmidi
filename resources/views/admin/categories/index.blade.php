@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        @include('admin.partials.flash')
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">Catalogue</p><h1 class="mt-2 text-3xl font-bold text-white">Categories</h1><p class="mt-2 text-sm text-slate-400">Organize music using Sinhala, English and Hindi labels.</p></div>
            <a href="{{ route('admin.categories.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300">Add category</a>
        </div>
        <form method="GET" class="mt-8 flex max-w-xl gap-3">
            <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search categories" class="min-w-0 flex-1 rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500">
            <button class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Search</button>
        </form>
        <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-slate-900">
            <div class="overflow-x-auto"><table class="w-full min-w-[680px] text-left text-sm">
                <thead class="bg-slate-800/70 text-xs uppercase tracking-wide text-slate-400"><tr><th class="px-5 py-4">Category</th><th class="px-5 py-4">Slug</th><th class="px-5 py-4">Music</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-white/5">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-5 py-4"><div class="font-semibold text-white">{{ $category->name }}</div><div class="mt-1 text-xs text-slate-500">{{ $category->name_si ?: '—' }} / {{ $category->name_en ?: '—' }} / {{ $category->name_hi ?: '—' }}</div></td>
                        <td class="px-5 py-4 text-slate-400">{{ $category->slug }}</td>
                        <td class="px-5 py-4 text-slate-300">{{ $category->music_count }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ $category->is_active ? 'bg-emerald-400/10 text-emerald-300' : 'bg-slate-700 text-slate-300' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="px-5 py-4"><div class="flex justify-end gap-3"><a class="text-cyan-300 hover:text-cyan-200" href="{{ route('admin.categories.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200" type="submit">Delete</button></form></div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-12 text-center text-slate-400">No categories found.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
        <div class="mt-6">{{ $categories->links() }}</div>
    </main>
</div>
@endsection

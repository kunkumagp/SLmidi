@extends('layouts.admin')
@section('title', 'Music catalogue')
@section('content')
<div class="min-h-screen">
    @include('admin.partials.navigation')
    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
        @include('admin.partials.flash')
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-300">Catalogue</p><h1 class="mt-2 text-3xl font-bold text-white">Music</h1><p class="mt-2 text-sm text-slate-400">Manage metadata, private MIDI files and publication readiness.</p></div>
            <a href="{{ route('admin.music.create') }}" class="rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 hover:bg-cyan-300">Add music</a>
        </div>
        <form method="GET" class="mt-8 grid gap-3 sm:grid-cols-4">
            <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Search titles or artists" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white placeholder:text-slate-500">
            <select name="language" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white"><option value="">All languages</option><option value="si" @selected(request('language') === 'si')>Sinhala</option><option value="en" @selected(request('language') === 'en')>English</option><option value="hi" @selected(request('language') === 'hi')>Hindi</option></select>
            <select name="status" class="rounded-xl border border-white/10 bg-slate-900 px-4 py-3 text-white"><option value="">All statuses</option><option value="draft" @selected(request('status') === 'draft')>Draft</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="published" @selected(request('status') === 'published')>Published</option></select>
            <button class="rounded-xl border border-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">Filter</button>
        </form>
        <div class="mt-6 overflow-hidden rounded-2xl border border-white/10 bg-slate-900"><div class="overflow-x-auto"><table class="w-full min-w-[820px] text-left text-sm">
            <thead class="bg-slate-800/70 text-xs uppercase tracking-wide text-slate-400"><tr><th class="px-5 py-4">Title</th><th class="px-5 py-4">Artist</th><th class="px-5 py-4">Language</th><th class="px-5 py-4">Category</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">File</th><th class="px-5 py-4">Downloads</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
            <tbody class="divide-y divide-white/5">
            @forelse ($music as $item)
                <tr>
                    <td class="px-5 py-4"><div class="font-semibold text-white">{{ $item->title }}</div><div class="mt-1 text-xs text-slate-500">{{ $item->slug }}</div></td>
                    <td class="px-5 py-4 text-slate-300">{{ $item->artists->pluck('name')->join(', ') ?: ($item->artist ?: '—') }}</td>
                    <td class="px-5 py-4 uppercase text-slate-300">{{ $item->language }}</td>
                    <td class="px-5 py-4 text-slate-300">{{ $item->category?->name ?? 'Uncategorized' }}</td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs {{ in_array($item->status, ['active', 'published'], true) ? 'bg-emerald-400/10 text-emerald-300' : 'bg-amber-400/10 text-amber-300' }}">{{ ucfirst($item->status) }}</span></td>
                    <td class="px-5 py-4 text-slate-300">{{ $item->midi_path ? 'Available' : 'Missing' }}</td>
                    <td class="px-5 py-4 text-slate-300">{{ number_format($item->download_count) }}</td>
                    <td class="px-5 py-4"><div class="flex justify-end gap-3"><a class="text-cyan-300 hover:text-cyan-200" href="{{ route('admin.music.edit', $item) }}">Edit</a><form method="POST" action="{{ route('admin.music.destroy', $item) }}" onsubmit="return confirm('Delete this music record?')">@csrf @method('DELETE')<button class="text-rose-300 hover:text-rose-200" type="submit">Delete</button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-5 py-12 text-center text-slate-400">No music records found.</td></tr>
            @endforelse
            </tbody>
        </table></div></div>
        <div class="mt-6">{{ $music->links() }}</div>
    </main>
</div>
@endsection

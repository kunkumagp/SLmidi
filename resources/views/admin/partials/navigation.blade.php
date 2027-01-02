<header class="border-b border-white/10 bg-slate-900/90">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-8">
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-black tracking-tight text-white">SL<span class="text-cyan-400">midi</span></a>
        <nav class="flex flex-wrap items-center gap-3 text-sm font-semibold" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}" class="text-slate-300 hover:text-white">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}" class="text-slate-300 hover:text-white">Categories</a>
            <a href="{{ route('admin.music.index') }}" class="text-slate-300 hover:text-white">Music</a>
            <a href="{{ route('admin.artists.index') }}" class="text-slate-300 hover:text-white">Artists</a>
            <a href="{{ route('admin.lyrics.index') }}" class="text-slate-300 hover:text-white">Lyrics</a>
            <a href="{{ route('admin.bulk-import.index') }}" class="text-slate-300 hover:text-white">Bulk MIDI Import</a>
        </nav>
        <div class="flex items-center gap-4">
            <span class="hidden text-sm text-slate-400 sm:inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
                <button type="submit" class="rounded-lg border border-white/10 px-4 py-2 text-sm font-semibold text-slate-200 hover:border-rose-400/50 hover:text-rose-300">Sign out</button>
            </form>
        </div>
    </div>
</header>

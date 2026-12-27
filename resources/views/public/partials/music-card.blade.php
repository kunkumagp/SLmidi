<article class="flex h-full flex-col rounded-2xl border border-white/10 bg-slate-900 p-6 transition hover:-translate-y-1 hover:border-cyan-400/40">
    <div class="flex items-start justify-between gap-3">
        <span class="rounded-full bg-cyan-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-300">{{ ['si' => 'Sinhala', 'en' => 'English', 'hi' => 'Hindi'][$item->language] }}</span>
        @if ($item->category)
            <span class="text-xs text-slate-500">{{ $item->category->name }}</span>
        @endif
    </div>
    <h3 class="mt-5 text-lg font-bold text-white"><a class="hover:text-cyan-300" href="{{ route('music.show', $item->slug) }}">{{ $item->title }}</a></h3>
    @if ($item->description)
        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-6 text-slate-400">{{ $item->description }}</p>
    @else
        <p class="mt-2 flex-1 text-sm text-slate-500">Discover this MIDI track in the SLmidi library.</p>
    @endif
    <div class="mt-6 flex items-center justify-between border-t border-white/5 pt-4">
        <span class="text-xs text-slate-500">{{ number_format($item->download_count) }} downloads</span>
        <a class="text-sm font-semibold text-cyan-300 hover:text-cyan-200" href="{{ route('music.show', $item->slug) }}">View details →</a>
    </div>
</article>

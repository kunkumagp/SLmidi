@php($artist = $item->artists->first())
<a class="catalogue-song-tile" href="{{ route('music.show', $item->slug) }}" aria-label="View details for {{ $item->title }}">
    <span class="catalogue-song-avatar" @if($artist) role="img" aria-label="{{ $artist->name }}" @else aria-hidden="true" @endif>{{ $artist ? mb_substr($artist->name, 0, 1) : '?' }}</span>
    <span class="catalogue-song-copy">
        <strong>{{ $item->title }}</strong>
        <small>{{ $item->artists->pluck('name')->join(', ') ?: 'Artist not listed' }}</small>
        <small class="catalogue-song-downloads">{{ number_format($item->download_count) }} downloads</small>
    </span>
    <span class="catalogue-song-action">View details <span aria-hidden="true">→</span></span>
</a>

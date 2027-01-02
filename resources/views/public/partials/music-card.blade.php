<article class="music-card">
    <div class="music-card-top">
        <span class="language-pill">{{ ['si' => 'Sinhala', 'en' => 'English', 'hi' => 'Hindi'][$item->language] }}</span>
        @if ($item->categories->isNotEmpty())<span class="card-category">{{ $item->categories->where('is_active', true)->pluck('name')->take(2)->join(' · ') }}</span>@endif
    </div>
    <a class="music-art" href="{{ route('music.show', $item->slug) }}" aria-label="View {{ $item->title }}">@include('public.partials.music-artwork', ['music' => $item])</a>
    <div class="music-card-content">
        <h3><a href="{{ route('music.show', $item->slug) }}">{{ $item->title }}</a></h3>
        @if ($item->artists->isNotEmpty())
            <p class="music-artist">@foreach ($item->artists as $artist)<a href="{{ route('artists.show', $artist) }}">{{ $artist->name }}</a>@if (!$loop->last), @endif @endforeach</p>
        @elseif ($item->artist)
            <p class="music-artist"><a href="{{ route('music.index', ['q' => $item->artist]) }}">{{ $item->artist }}</a></p>
        @else
            <p class="music-artist muted">Artist not listed</p>
        @endif
        @if ($item->description)<p class="music-description">{{ $item->description }}</p>@endif
        <div class="music-card-footer"><span>{{ number_format($item->download_count) }} downloads</span><a href="{{ route('music.show', $item->slug) }}">View details <span aria-hidden="true">→</span></a></div>
    </div>
</article>

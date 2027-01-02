@php
    $seed = hexdec(substr(hash('sha256', $music->slug), 0, 7));
    $hueA = $seed % 360;
    $hueB = ($hueA + 70 + (($seed >> 8) % 95)) % 360;
    $hueC = ($hueB + 115) % 360;
    $cx = 300 + (($seed >> 16) % 101) - 50;
    $cy = 195 + (($seed >> 23) % 71) - 35;
    $radius = 105 + (($seed >> 4) % 36);
    $artId = substr(hash('sha256', $music->slug), 0, 12);
    $artistName = $music->artists->first()?->name ?: $music->artist;
    $artistName = $artistName ? mb_strtoupper(mb_substr($artistName, 0, 34)) : 'ARTIST NOT LISTED';
    $artistInitial = mb_substr($artistName, 0, 1);
    $shortTitle = mb_strtoupper(mb_substr($music->title, 0, 27));
    $languageLabel = ['si' => 'SINHALA', 'en' => 'ENGLISH', 'hi' => 'HINDI'][$music->language] ?? strtoupper($music->language);
@endphp
<svg class="music-cover" viewBox="0 0 600 420" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Cover for {{ $music->title }} by {{ $artistName }}" xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="cover-bg-{{ $artId }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="hsl({{ $hueA }}, 70%, 24%)" />
            <stop offset=".56" stop-color="hsl({{ $hueB }}, 76%, 43%)" />
            <stop offset="1" stop-color="hsl({{ $hueC }}, 75%, 64%)" />
        </linearGradient>
        <radialGradient id="cover-glow-{{ $artId }}">
            <stop offset="0" stop-color="#fff" stop-opacity=".28" />
            <stop offset="1" stop-color="#fff" stop-opacity="0" />
        </radialGradient>
    </defs>
    <rect width="600" height="420" fill="url(#cover-bg-{{ $artId }})" />
    <circle cx="{{ 80 + (($seed >> 5) % 440) }}" cy="{{ 50 + (($seed >> 12) % 300) }}" r="230" fill="url(#cover-glow-{{ $artId }})" />
    <path d="M-20 {{ 300 + ($seed % 70) }} C 140 {{ 180 + (($seed >> 6) % 100) }}, 330 {{ 350 - (($seed >> 13) % 90) }}, 640 {{ 150 + (($seed >> 20) % 110) }}" fill="none" stroke="#fff" stroke-opacity=".24" stroke-width="2" />
    <path d="M-20 {{ 335 + ($seed % 40) }} C 160 {{ 220 + (($seed >> 7) % 80) }}, 390 {{ 340 - (($seed >> 14) % 100) }}, 640 {{ 205 + (($seed >> 21) % 90) }}" fill="none" stroke="#fff" stroke-opacity=".16" stroke-width="1.5" />
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $radius }}" fill="#17102a" fill-opacity=".74" stroke="#fff" stroke-opacity=".6" stroke-width="2" />
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $radius - 14 }}" fill="none" stroke="#fff" stroke-opacity=".17" stroke-width="2" />
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="{{ $radius - 30 }}" fill="none" stroke="#fff" stroke-opacity=".2" stroke-width="2" />
    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="36" fill="hsl({{ $hueC }}, 78%, 66%)" stroke="#fff" stroke-opacity=".82" stroke-width="2" />
    <path d="M{{ $cx - 8 }} {{ $cy + 12 }}V{{ $cy - 14 }}l23-5v25" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
    <circle cx="{{ $cx - 12 }}" cy="{{ $cy + 13 }}" r="6" fill="#fff" />
    <circle cx="{{ $cx + 11 }}" cy="{{ $cy + 7 }}" r="6" fill="#fff" />
    <text x="30" y="52" fill="#fff" fill-opacity=".78" font-family="ui-sans-serif, system-ui, sans-serif" font-size="13" font-weight="700" letter-spacing="3">{{ $languageLabel }} · SLMIDI</text>
    <rect x="18" y="288" width="564" height="118" rx="16" fill="#120b22" fill-opacity=".58" />
    <text x="34" y="330" fill="#fff" font-family="ui-sans-serif, system-ui, sans-serif" font-size="24" font-weight="800" letter-spacing=".8">{{ $shortTitle }}</text>
    <text x="34" y="365" fill="#fff" fill-opacity=".82" font-family="ui-sans-serif, system-ui, sans-serif" font-size="17" font-weight="600" letter-spacing=".5">{{ $artistName }}</text>
    <circle cx="540" cy="349" r="27" fill="hsl({{ $hueC }}, 78%, 66%)" fill-opacity=".9" stroke="#fff" stroke-opacity=".78" stroke-width="2" />
    <text x="540" y="357" text-anchor="middle" fill="#fff" font-family="ui-sans-serif, system-ui, sans-serif" font-size="23" font-weight="800">{{ $artistInitial }}</text>
</svg>

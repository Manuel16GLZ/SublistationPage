@props(['type' => 'mug', 'tone' => 'blue', 'base' => 'blanco'])
@php
    $uid = 'ca'.uniqid();
    $tones = [
        'pink'  => ['#DB2777', '#F59E0B'],
        'blue'  => ['#1E40AF', '#DB2777'],
        'amber' => ['#F59E0B', '#DB2777'],
        'dark'  => ['#1E40AF', '#DB2777'],
    ];
    [$c1, $c2] = $tones[$tone] ?? $tones['blue'];

    $bases = ['blanco' => '#FFFFFF', 'negro' => '#1A2036', 'mix' => '#FFD6E7', 'terracota' => '#C2693F'];
    $fill = $bases[$base] ?? '#FFFFFF';
    $isLight = in_array($base, ['blanco', 'mix'], true);
    $edge = $isLight ? '#C7CEE4' : 'transparent';
@endphp
<svg {{ $attributes->merge(['class' => 'h-full w-full']) }} viewBox="0 0 300 240" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $uid }}g" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="{{ $c1 }}"/>
            <stop offset="1" stop-color="{{ $c2 }}"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}m" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0" stop-color="#A5ADC7"/>
            <stop offset=".35" stop-color="#fff"/>
            <stop offset="1" stop-color="#C7CEE4"/>
        </linearGradient>
        <pattern id="{{ $uid }}p" width="22" height="22" patternUnits="userSpaceOnUse" patternTransform="rotate(20)">
            <circle cx="5" cy="5" r="3.2" fill="#fff" opacity=".55"/>
            <path d="M15 12l4.5 7.5h-9z" fill="#FDE68A" opacity=".85"/>
        </pattern>
    </defs>

    <ellipse cx="150" cy="214" rx="86" ry="9" fill="#0F172A" opacity=".13"/>

    @switch($type)
        @case('mug')
            <path d="M204 92c34-4 44 12 42 32-2 22-18 34-42 34" fill="none" stroke="{{ $isLight ? '#E3E7F8' : $fill }}" stroke-width="15" stroke-linecap="round"/>
            <rect x="92" y="62" width="112" height="124" rx="14" fill="{{ $fill }}" stroke="{{ $edge }}"/>
            <rect x="98" y="82" width="100" height="84" rx="10" fill="url(#{{ $uid }}g)"/>
            <rect x="98" y="82" width="100" height="84" rx="10" fill="url(#{{ $uid }}p)"/>
            <rect x="92" y="62" width="112" height="11" rx="5" fill="#fff" opacity=".4"/>
            <rect x="100" y="76" width="9" height="102" rx="4" fill="#fff" opacity=".3"/>
            @break

        @case('tumbler')
            <path d="M162 26c4-12 12-20 22-24" stroke="#DB2777" stroke-width="6" stroke-linecap="round" fill="none"/>
            <rect x="126" y="24" width="48" height="15" rx="5" fill="#0F172A"/>
            <rect x="122" y="38" width="56" height="172" rx="13" fill="{{ $base === 'blanco' ? 'url(#'.$uid.'m)' : $fill }}" stroke="{{ $edge }}"/>
            <rect x="122" y="72" width="56" height="106" fill="url(#{{ $uid }}g)"/>
            <rect x="122" y="72" width="56" height="106" fill="url(#{{ $uid }}p)"/>
            <rect x="129" y="44" width="8" height="160" rx="4" fill="#fff" opacity=".4"/>
            @break

        @case('tee')
            <path d="M104 54 52 84l22 44 26-14v92h100v-92l26 14 22-44-52-30c-8 20-24 28-46 28s-38-8-46-28Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
            <path d="M104 54c8 20 24 28 46 28s38-8 46-28" fill="none" stroke="#0F172A" stroke-opacity=".25" stroke-width="4"/>
            <rect x="116" y="100" width="68" height="70" rx="10" fill="url(#{{ $uid }}g)"/>
            <rect x="116" y="100" width="68" height="70" rx="10" fill="url(#{{ $uid }}p)"/>
            @break

        @case('hoodie')
            <path d="M92 78 54 106l16 72 30-8v36h100v-36l30 8 16-72-38-28c-20 20-96 20-116 0Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
            <path d="M112 76c0-34 16-52 38-52s38 18 38 52c-14 22-26 26-38 26s-24-4-38-26Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
            <path d="M112 76c0-34 16-52 38-52s38 18 38 52c-14 22-26 26-38 26s-24-4-38-26Z" fill="#0F172A" opacity=".1"/>
            <path d="M126 74c4-18 14-26 24-26s20 8 24 26c-8 14-16 18-24 18s-16-4-24-18Z" fill="#0F172A" opacity=".7"/>
            <path d="M140 98v26M160 98v26" stroke="{{ $isLight ? '#A5ADC7' : '#fff' }}" stroke-width="3" stroke-linecap="round"/>
            <rect x="118" y="130" width="64" height="30" rx="8" fill="url(#{{ $uid }}g)"/>
            <rect x="118" y="130" width="64" height="30" rx="8" fill="url(#{{ $uid }}p)"/>
            <path d="M112 168h76l8 38H104Z" fill="#0F172A" opacity=".1"/>
            @break

        @case('stickers')
            <g transform="rotate(-10 100 104)"><circle cx="100" cy="104" r="48" fill="#fff"/><circle cx="100" cy="104" r="42" fill="url(#{{ $uid }}g)"/><circle cx="100" cy="104" r="42" fill="url(#{{ $uid }}p)"/></g>
            <g transform="rotate(12 196 96)"><rect x="152" y="52" width="88" height="88" rx="18" fill="#fff"/><rect x="158" y="58" width="76" height="76" rx="14" fill="#F59E0B"/><path d="m196 70 8 18 20 2-15 13 5 20-18-10-18 10 5-20-15-13 20-2z" fill="#fff" opacity=".9"/></g>
            <g transform="rotate(6 140 166)"><rect x="88" y="136" width="104" height="60" rx="30" fill="#fff"/><rect x="94" y="142" width="92" height="48" rx="24" fill="{{ $c1 }}"/><path d="M114 166h52" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".85"/></g>
            <g transform="rotate(-14 222 176)"><path d="M222 140l34 20v34l-34 18-34-18v-34z" fill="#fff"/><path d="M222 148l27 16v26l-27 14-27-14v-26z" fill="{{ $c2 }}"/></g>
            @break

        @case('beer')
            <path d="M192 78h20c16 0 22 10 22 24v28c0 14-6 24-22 24h-20" fill="none" stroke="#C7CEE4" stroke-width="11" stroke-linecap="round"/>
            <rect x="94" y="50" width="100" height="138" rx="12" fill="#F1F4FF" stroke="#A5ADC7" stroke-width="2"/>
            <rect x="94" y="98" width="100" height="62" fill="url(#{{ $uid }}g)"/>
            <rect x="94" y="98" width="100" height="62" fill="url(#{{ $uid }}p)"/>
            <rect x="103" y="58" width="9" height="124" rx="4" fill="#fff" opacity=".7"/>
            <rect x="94" y="168" width="100" height="20" rx="8" fill="#fff" opacity=".45"/>
            @break

        @case('cap')
            <path d="M82 152C82 80 126 62 150 62s68 18 68 90Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
            <path d="M118 152c0-58 14-84 32-86s32 28 32 86Z" fill="url(#{{ $uid }}g)"/>
            <path d="M118 152c0-58 14-84 32-86s32 28 32 86Z" fill="url(#{{ $uid }}p)"/>
            <path d="M62 152c36-12 140-12 176 0 14 18-36 28-88 26s-102-8-88-26Z" fill="{{ $c1 }}"/>
            <circle cx="150" cy="62" r="6" fill="{{ $c1 }}"/>
            @break

        @case('phone')
            <rect x="96" y="20" width="108" height="196" rx="24" fill="url(#{{ $uid }}g)"/>
            <rect x="96" y="20" width="108" height="196" rx="24" fill="url(#{{ $uid }}p)"/>
            <rect x="106" y="30" width="44" height="44" rx="12" fill="#0F172A"/>
            <circle cx="120" cy="44" r="8" fill="#6F86F5"/><circle cx="136" cy="60" r="8" fill="#F59E0B"/>
            <rect x="96" y="20" width="108" height="196" rx="24" fill="none" stroke="#0F172A" stroke-opacity=".25" stroke-width="3"/>
            @break

        @case('tote')
            <path d="M118 90c0-52 64-52 64 0" fill="none" stroke="{{ $isLight ? '#C7CEE4' : $fill }}" stroke-width="9" stroke-linecap="round"/>
            <rect x="88" y="86" width="124" height="124" rx="6" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
            <rect x="110" y="112" width="80" height="76" rx="10" fill="url(#{{ $uid }}g)"/>
            <rect x="110" y="112" width="80" height="76" rx="10" fill="url(#{{ $uid }}p)"/>
            @break

        @default {{-- pad / mousepad --}}
            <rect x="34" y="62" width="232" height="116" rx="14" fill="{{ $fill }}" stroke="{{ $isLight ? '#C7CEE4' : '#0F172A' }}" stroke-width="2"/>
            <rect x="42" y="70" width="216" height="100" rx="9" fill="url(#{{ $uid }}g)"/>
            <rect x="42" y="70" width="216" height="100" rx="9" fill="url(#{{ $uid }}p)"/>
            <rect x="34" y="62" width="232" height="14" rx="7" fill="#fff" opacity=".25"/>
    @endswitch
</svg>

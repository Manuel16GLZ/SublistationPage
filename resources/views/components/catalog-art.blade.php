@props(['type' => 'mug', 'tone' => 'blue', 'base' => 'blanco', 'angle' => 'front'])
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

    @if ($angle === 'side')
        {{-- ===== VISTA LATERAL ===== --}}
        @switch($type)
            @case('mug')
                <path d="M104 92c-34-4-44 12-42 32 2 22 18 34 42 34" fill="none" stroke="{{ $isLight ? '#E3E7F8' : $fill }}" stroke-width="15" stroke-linecap="round"/>
                <rect x="104" y="62" width="102" height="124" rx="14" fill="{{ $fill }}" stroke="{{ $edge }}"/>
                <rect x="116" y="82" width="84" height="84" rx="10" fill="url(#{{ $uid }}g)"/>
                <rect x="116" y="82" width="84" height="84" rx="10" fill="url(#{{ $uid }}p)"/>
                <rect x="184" y="72" width="10" height="104" rx="5" fill="#fff" opacity=".35"/>
                @break
            @case('tumbler')
                <path d="M142 26c-4-12-12-20-22-24" stroke="#DB2777" stroke-width="6" stroke-linecap="round" fill="none"/>
                <rect x="128" y="24" width="44" height="15" rx="5" fill="#0F172A"/>
                <rect x="124" y="38" width="52" height="172" rx="13" fill="{{ $base === 'blanco' ? 'url(#'.$uid.'m)' : $fill }}" stroke="{{ $edge }}"/>
                <rect x="124" y="76" width="52" height="100" fill="url(#{{ $uid }}g)" opacity=".9"/>
                <rect x="124" y="76" width="52" height="100" fill="url(#{{ $uid }}p)"/>
                @break
            @case('tee')
                <path d="M126 50c12-6 34-6 48 0l24 22-14 48-16-8v94H120V50Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <rect x="134" y="96" width="38" height="72" rx="8" fill="url(#{{ $uid }}g)"/>
                <rect x="134" y="96" width="38" height="72" rx="8" fill="url(#{{ $uid }}p)"/>
                @break
            @case('hoodie')
                <path d="M120 42c16-18 40-18 52 8l28 32-16 66-20-6v62H112V68c0-10 3-19 8-26Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <path d="M116 56c16-14 34-10 42 8" fill="none" stroke="#0F172A" stroke-opacity=".2" stroke-width="4"/>
                <rect x="128" y="114" width="42" height="44" rx="8" fill="url(#{{ $uid }}g)"/>
                <rect x="128" y="114" width="42" height="44" rx="8" fill="url(#{{ $uid }}p)"/>
                @break
            @case('cap')
                <path d="M96 154c0-56 36-86 76-86 34 0 58 26 58 64v22Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <path d="M52 152c22-14 58-16 88-6l-8 16c-30-6-58-2-80-10Z" fill="{{ $c1 }}"/>
                <rect x="108" y="98" width="54" height="40" rx="8" fill="url(#{{ $uid }}g)"/>
                <rect x="108" y="98" width="54" height="40" rx="8" fill="url(#{{ $uid }}p)"/>
                @break
            @case('beer')
                <path d="M108 78H88c-16 0-22 10-22 24v28c0 14 6 24 22 24h20" fill="none" stroke="#C7CEE4" stroke-width="11" stroke-linecap="round"/>
                <rect x="108" y="50" width="96" height="138" rx="12" fill="#F1F4FF" stroke="#A5ADC7" stroke-width="2"/>
                <rect x="108" y="98" width="96" height="62" fill="url(#{{ $uid }}g)"/>
                <rect x="108" y="98" width="96" height="62" fill="url(#{{ $uid }}p)"/>
                @break
            @default
                <g transform="rotate(-12 150 120)">
                    <rect x="86" y="42" width="128" height="156" rx="16" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                    <rect x="98" y="56" width="104" height="128" rx="10" fill="url(#{{ $uid }}g)"/>
                    <rect x="98" y="56" width="104" height="128" rx="10" fill="url(#{{ $uid }}p)"/>
                </g>
        @endswitch
    @elseif ($angle === 'back')
        {{-- ===== VISTA TRASERA ===== --}}
        @switch($type)
            @case('mug')
                <rect x="94" y="62" width="112" height="124" rx="14" fill="{{ $fill }}" stroke="{{ $edge }}"/>
                <rect x="102" y="80" width="96" height="88" rx="10" fill="url(#{{ $uid }}g)"/>
                <rect x="102" y="80" width="96" height="88" rx="10" fill="url(#{{ $uid }}p)"/>
                <rect x="144" y="58" width="12" height="132" rx="6" fill="#0F172A" opacity=".08"/>
                @break
            @case('tee')
                <path d="M104 54 52 84l22 44 26-14v92h100v-92l26 14 22-44-52-30c-14 10-78 10-92 0Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <rect x="110" y="84" width="80" height="96" rx="10" fill="url(#{{ $uid }}g)"/>
                <rect x="110" y="84" width="80" height="96" rx="10" fill="url(#{{ $uid }}p)"/>
                @break
            @case('hoodie')
                <path d="M92 78 54 106l16 72 30-8v36h100v-36l30 8 16-72-38-28Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <path d="M114 78c0-32 16-48 36-48s36 16 36 48Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <rect x="112" y="98" width="76" height="80" rx="10" fill="url(#{{ $uid }}g)"/>
                <rect x="112" y="98" width="76" height="80" rx="10" fill="url(#{{ $uid }}p)"/>
                @break
            @case('cap')
                <path d="M82 156c0-72 44-94 68-94s68 22 68 94Z" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <path d="M118 156c0-26 14-40 32-40s32 14 32 40Z" fill="#0F172A" opacity=".15"/>
                <rect x="122" y="138" width="56" height="12" rx="6" fill="{{ $c1 }}"/>
                <circle cx="150" cy="62" r="6" fill="{{ $c1 }}"/>
                @break
            @default
                <rect x="86" y="42" width="128" height="156" rx="16" fill="{{ $fill }}" stroke="{{ $edge }}" stroke-width="2"/>
                <rect x="98" y="64" width="104" height="112" rx="12" fill="url(#{{ $uid }}g)" opacity=".92"/>
                <rect x="98" y="64" width="104" height="112" rx="12" fill="url(#{{ $uid }}p)"/>
        @endswitch
    @else
        {{-- ===== VISTA FRONTAL ===== --}}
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

            @default
                <rect x="34" y="62" width="232" height="116" rx="14" fill="{{ $fill }}" stroke="{{ $isLight ? '#C7CEE4' : '#0F172A' }}" stroke-width="2"/>
                <rect x="42" y="70" width="216" height="100" rx="9" fill="url(#{{ $uid }}g)"/>
                <rect x="42" y="70" width="216" height="100" rx="9" fill="url(#{{ $uid }}p)"/>
                <rect x="34" y="62" width="232" height="14" rx="7" fill="#fff" opacity=".25"/>
        @endswitch
    @endif
</svg>

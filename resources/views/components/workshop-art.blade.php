{{-- Ilustración del taller: impresora de gran formato + prensa térmica --}}
<svg {{ $attributes->merge(['class' => 'h-full w-full']) }} viewBox="0 0 480 240" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="wk-bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#17338C"/>
            <stop offset=".6" stop-color="#3B2A9C"/>
            <stop offset="1" stop-color="#96004F"/>
        </linearGradient>
        <linearGradient id="wk-cloth" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#F59E0B"/>
            <stop offset=".5" stop-color="#DB2777"/>
            <stop offset="1" stop-color="#6F86F5"/>
        </linearGradient>
        <pattern id="wk-dots" width="18" height="18" patternUnits="userSpaceOnUse" patternTransform="rotate(25)">
            <circle cx="5" cy="5" r="3" fill="#fff" opacity=".35"/>
            <path d="M13 11l4 6h-8z" fill="#FDE68A" opacity=".7"/>
        </pattern>
    </defs>
    <rect width="480" height="240" fill="url(#wk-bg)"/>

    {{-- ventana / luz --}}
    <rect x="28" y="22" width="110" height="74" rx="6" fill="#fff" opacity=".12"/>
    <path d="M83 22v74M28 59h110" stroke="#fff" stroke-opacity=".25" stroke-width="3"/>
    <rect x="360" y="26" width="80" height="60" rx="6" fill="#F59E0B" opacity=".25"/>

    {{-- estantes con rollos --}}
    <g opacity=".85">
        <rect x="372" y="40" width="22" height="30" rx="3" fill="#FDE68A"/>
        <rect x="398" y="46" width="22" height="24" rx="3" fill="#FF86B8"/>
        <rect x="424" y="38" width="14" height="32" rx="3" fill="#9FB0FF"/>
    </g>

    {{-- mesa --}}
    <rect x="0" y="190" width="480" height="50" fill="#0A1A52"/>
    <rect x="0" y="186" width="480" height="8" fill="#1A2036"/>

    {{-- impresora gran formato --}}
    <rect x="86" y="110" width="250" height="62" rx="12" fill="#E3E7F8"/>
    <rect x="86" y="110" width="250" height="14" rx="7" fill="#fff"/>
    <rect x="104" y="136" width="214" height="22" rx="4" fill="#0F172A"/>
    <circle cx="300" cy="147" r="5" fill="#F59E0B"/>
    <circle cx="282" cy="147" r="5" fill="#DB2777"/>
    <rect x="110" y="172" width="8" height="20" fill="#434B63"/>
    <rect x="304" y="172" width="8" height="20" fill="#434B63"/>

    {{-- tela impresa saliendo --}}
    <path d="M118 158c10 24 24 20 40 30 18 12 30 8 52 12 26 4 50 0 74-6l-4-30c-20 6-44 10-66 6-24-4-36-10-52-20z" fill="url(#wk-cloth)"/>
    <path d="M118 158c10 24 24 20 40 30 18 12 30 8 52 12 26 4 50 0 74-6l-4-30c-20 6-44 10-66 6-24-4-36-10-52-20z" fill="url(#wk-dots)"/>

    {{-- persona --}}
    <circle cx="378" cy="118" r="16" fill="#FFD6E7"/>
    <path d="M356 190c0-26 8-50 22-50s22 24 22 50z" fill="#0F172A"/>
    <path d="M362 112c2-12 10-18 18-16 8 2 12 8 12 14-6-6-18-8-30 2z" fill="#470026"/>
</svg>

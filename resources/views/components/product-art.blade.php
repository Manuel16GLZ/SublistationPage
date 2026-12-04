@props(['type' => 'mug'])

{{-- Ilustraciones de producto sublimado (SVG) con la paleta de la marca --}}
@php($uid = 'pa'.uniqid())
<svg {{ $attributes->merge(['class' => 'h-full w-full']) }} viewBox="0 0 320 240" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $uid }}a" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#F59E0B"/>
            <stop offset=".55" stop-color="#DB2777"/>
            <stop offset="1" stop-color="#1E40AF"/>
        </linearGradient>
        <linearGradient id="{{ $uid }}b" x1="0" y1="1" x2="1" y2="0">
            <stop offset="0" stop-color="#1E40AF"/>
            <stop offset="1" stop-color="#6F86F5"/>
        </linearGradient>
        <pattern id="{{ $uid }}p" width="26" height="26" patternUnits="userSpaceOnUse" patternTransform="rotate(20)">
            <circle cx="6" cy="6" r="4" fill="#FFD6E7" opacity=".85"/>
            <path d="M18 14 l5 8 h-10z" fill="#FDE68A" opacity=".9"/>
        </pattern>
        <radialGradient id="{{ $uid }}g" cx=".5" cy=".5" r=".5">
            <stop offset="0" stop-color="#fff" stop-opacity=".9"/>
            <stop offset="1" stop-color="#fff" stop-opacity="0"/>
        </radialGradient>
    </defs>

    <ellipse cx="160" cy="205" rx="105" ry="12" fill="#0F172A" opacity=".12"/>

    @if ($type === 'mug')
        {{-- Taza + termo --}}
        <path d="M205 80c40-6 52 12 50 34-2 26-22 40-48 40" fill="none" stroke="#fff" stroke-width="16" stroke-linecap="round"/>
        <rect x="78" y="62" width="140" height="132" rx="18" fill="#fff"/>
        <rect x="78" y="62" width="140" height="132" rx="18" fill="url(#{{ $uid }}a)"/>
        <rect x="78" y="62" width="140" height="132" rx="18" fill="url(#{{ $uid }}p)"/>
        <rect x="88" y="70" width="14" height="116" rx="7" fill="#fff" opacity=".35"/>
        <rect x="236" y="96" width="46" height="98" rx="14" fill="url(#{{ $uid }}b)" opacity=".95"/>
        <rect x="236" y="96" width="46" height="14" rx="6" fill="#0F172A" opacity=".85"/>
        <rect x="244" y="116" width="8" height="70" rx="4" fill="#fff" opacity=".35"/>
    @elseif ($type === 'shirt')
        {{-- Playera --}}
        <path d="M110 48l-58 28 20 46 26-12v100h124V110l26 12 20-46-58-28c-8 18-24 28-50 28s-42-10-50-28z" fill="#fff"/>
        <path d="M110 48l-58 28 20 46 26-12v100h124V110l26 12 20-46-58-28c-8 18-24 28-50 28s-42-10-50-28z" fill="url(#{{ $uid }}a)"/>
        <path d="M110 48l-58 28 20 46 26-12v100h124V110l26 12 20-46-58-28c-8 18-24 28-50 28s-42-10-50-28z" fill="url(#{{ $uid }}p)"/>
        <path d="M110 48c8 18 24 28 50 28s42-10 50-28" fill="none" stroke="#0F172A" stroke-opacity=".25" stroke-width="5"/>
        <rect x="104" y="150" width="112" height="14" rx="7" fill="#fff" opacity=".35"/>
    @elseif ($type === 'phone')
        {{-- Fundas / accesorios --}}
        <rect x="64" y="34" width="92" height="170" rx="20" fill="url(#{{ $uid }}b)"/>
        <rect x="64" y="34" width="92" height="170" rx="20" fill="url(#{{ $uid }}p)" opacity=".6"/>
        <rect x="74" y="44" width="38" height="38" rx="11" fill="#0F172A"/>
        <circle cx="86" cy="56" r="7" fill="#6F86F5"/><circle cx="100" cy="70" r="7" fill="#F59E0B"/>
        <rect x="140" y="82" width="124" height="104" rx="14" transform="rotate(-8 140 82)" fill="#1A2036"/>
        <rect x="146" y="88" width="112" height="92" rx="9" transform="rotate(-8 146 88)" fill="url(#{{ $uid }}a)"/>
        <rect x="146" y="88" width="112" height="92" rx="9" transform="rotate(-8 146 88)" fill="url(#{{ $uid }}p)" opacity=".7"/>
        <circle cx="236" cy="50" r="26" fill="#FDE68A"/><circle cx="236" cy="50" r="14" fill="#F59E0B"/>
    @else
        {{-- Decoración / paneles --}}
        <rect x="52" y="52" width="150" height="124" rx="10" fill="#0F172A"/>
        <rect x="60" y="60" width="134" height="108" rx="5" fill="#FFEFD1"/>
        <path d="M60 168V120l38-30 32 26 24-18 40 34v36z" fill="url(#{{ $uid }}b)"/>
        <circle cx="162" cy="86" r="14" fill="#F59E0B"/>
        <rect x="168" y="88" width="104" height="104" rx="10" transform="rotate(7 168 88)" fill="#fff"/>
        <rect x="176" y="96" width="88" height="88" rx="6" transform="rotate(7 176 96)" fill="url(#{{ $uid }}a)"/>
        <rect x="176" y="96" width="88" height="88" rx="6" transform="rotate(7 176 96)" fill="url(#{{ $uid }}p)"/>
    @endif

    <ellipse cx="110" cy="76" rx="50" ry="30" fill="url(#{{ $uid }}g)" opacity=".55"/>
</svg>

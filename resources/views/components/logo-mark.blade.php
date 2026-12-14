@php $id = 'lg'.substr(md5(uniqid('', true)), 0, 6); @endphp
<svg viewBox="0 0 48 48" {{ $attributes->merge(['class' => 'size-10']) }} role="img" aria-label="UniTip">
    <defs>
        <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#3b6ef6"/>
            <stop offset="1" stop-color="#0c1a4b"/>
        </linearGradient>
        <clipPath id="{{ $id }}c"><rect width="48" height="48" rx="13"/></clipPath>
    </defs>
    <rect width="48" height="48" rx="13" fill="url(#{{ $id }})"/>
    <circle cx="42" cy="6" r="15" fill="#fbbf24" opacity=".16" clip-path="url(#{{ $id }}c)"/>
    {{-- kardus --}}
    <path d="M12 24.5 24 30v11l-12-5.5z" fill="#fbbf24"/>
    <path d="M36 24.5 24 30v11l12-5.5z" fill="#f59e0b"/>
    <path d="M24 19 36 24.5 24 30 12 24.5z" fill="#fde68a"/>
    <path d="m18 21.75 12 5.5" stroke="#fff" stroke-opacity=".6" stroke-width="2.4" stroke-linecap="round"/>
    {{-- topi wisuda --}}
    <path d="M17.5 13.4v3.4c0 1.7 2.9 3 6.5 3s6.5-1.3 6.5-3v-3.4L24 16.3z" fill="#bfd5fe"/>
    <path d="M24 6.5 37 12l-13 5.5L11 12z" fill="#fff"/>
    <path d="M24 12 34.5 14.2v5.3" fill="none" stroke="#fbbf24" stroke-width="1.6" stroke-linecap="round"/>
    <circle cx="34.5" cy="20.4" r="1.9" fill="#fbbf24"/>
</svg>

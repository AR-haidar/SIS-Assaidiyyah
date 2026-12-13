@props(['name', 'size' => 20])

<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24"
    fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('receipt')
            <path d="M5 21h12a2 2 0 0 0 2-2V3l-2 1.5L15 3l-2 1.5L11 3 9 4.5 7 3v14H3v2a2 2 0 0 0 4 0v-2m3-9h6m-6 4h6" />
            @break
        @case('cash')
            <rect x="4" y="4" width="17" height="12" rx="2" />
            <path d="M2 8v10a2 2 0 0 0 2 2h13m-10-10h.01m11 0h.01" />
            <circle cx="12.5" cy="10" r="2" />
            @break
        @case('qris')
            <path d="M3 3h6v6H3zm12 0h6v6h-6zM3 15h6v6H3zm2.8-9h.4m11.6 0h.4M5.8 18h.4M12 3v3m0 3v3H9m-6 0h3m9 0h3v3h3m-9 0v6m3-6v3h3v3h3m0-9h.01" />
            @break
        @case('info')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5m0-8h.01" />
            @break
        @case('check')
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12 2.5 2.5 4.5-5" />
            @break
        @case('copy')
            <rect x="8" y="3" width="12" height="14" rx="2" />
            <path d="M16 21H6a2 2 0 0 1-2-2V7" />
            @break
    @endswitch
</svg>

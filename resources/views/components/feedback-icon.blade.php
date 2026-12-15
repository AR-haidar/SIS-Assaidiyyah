@props(['name'])

<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($name)
        @case('save')
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12l4 4v12a2 2 0 0 1-2 2ZM7 3v6h10V3m-5 11v3" />
            @break
        @case('edit')
            <path d="M10 4H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-5M9 15l1-4L18 3a2 2 0 1 1 3 3l-8 8Z" />
            @break
        @case('pencil')
            <path d="M3 21h4L21 7a2.8 2.8 0 0 0-4-4L3 17v4Zm12-16 4 4" />
            @break
        @case('delete')
            <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7" />
            @break
        @case('book')
            <path d="M12 6C9 4 5 4 2 6v13c4-2 7-2 10 0 3-2 6-2 10 0V6c-3-2-7-2-10 0v13" />
            @break
        @case('receipt')
            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2Zm3 10 6-6m-6 0h.01M15 13h.01" />
            @break
        @case('upload')
            <path d="M12 16V3m-5 5 5-5 5 5M3 15v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4" />
            @break
        @case('publish')
            <path d="M7 17H6a4 4 0 1 1 .7-7.9 6 6 0 0 1 11.7 1.2A3.4 3.4 0 0 1 18 17h-1m-5 4V11m-3 3 3-3 3 3" />
            @break
        @case('draft')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Zm0 0v6h6M8 13h8m-8 4h6" />
            @break
        @case('shield')
            <path d="M12 22s9-4 9-11V5l-9-3-9 3v6c0 7 9 11 9 11Zm-4-10 3 3 5-6" />
            @break
        @case('warning')
            <path d="m10.2 4-8 14A1.8 1.8 0 0 0 3.8 21h16.4a1.8 1.8 0 0 0 1.6-3l-8-14a2.1 2.1 0 0 0-3.6 0ZM12 9v4m0 4h.01" />
            @break
        @case('lock')
            <rect x="4" y="10" width="16" height="12" rx="2" />
            <path d="M8 10V6a4 4 0 0 1 8 0v4m-4 5v2" />
            @break
        @case('exit')
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4m7 4 5 5-5 5m5-5H9" />
            @break
        @case('error')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v6m0 4h.01" />
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="m8 12 3 3 5-6" />
    @endswitch
</svg>

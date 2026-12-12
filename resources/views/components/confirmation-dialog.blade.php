@props([
    'id',
    'title',
    'message',
    'confirmLabel' => 'Lanjutkan',
    'cancelLabel' => 'Batal',
    'tone' => 'primary',
    'icon' => 'save',
])

<dialog id="{{ $id }}" {{ $attributes->class(['confirmation-dialog', 'confirmation-dialog--'.$tone]) }}
    aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-message">
    <form method="dialog">
        <span class="confirmation-dialog__icon" aria-hidden="true">
            @isset($leadingIcon)
                {{ $leadingIcon }}
            @else
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    @switch($icon)
                        @case('trash')
                            <path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5"/>
                            @break
                        @case('logout')
                            <path d="M10 17v3H4V4h6v3m3 1 4 4-4 4m4-4H8"/>
                            @break
                        @case('warning')
                            <path d="M12 8v4m0 4h.01M10.3 4.9 3.2 17.5a1.5 1.5 0 0 0 1.3 2.2h15a1.5 1.5 0 0 0 1.3-2.2L13.7 4.9a2 2 0 0 0-3.4 0Z"/>
                            @break
                        @default
                            <path d="M5 4h12l3 3v13H4V4h1Zm3 0v5h8V4m-8 16v-7h8v7"/>
                    @endswitch
                </svg>
            @endisset
        </span>
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <p id="{{ $id }}-message">{{ $message }}</p>
        <div class="confirmation-dialog__actions">
            <button type="submit" value="cancel" class="action-button" autofocus>{{ $cancelLabel }}</button>
            <button type="submit" value="confirm" class="action-button">
                {{ $confirmLabel }}
            </button>
        </div>
    </form>
</dialog>

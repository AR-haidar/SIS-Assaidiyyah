@props(['message', 'tone' => 'success'])

@php($isError = $tone === 'error')

<div @class(['feedback-toast', 'feedback-toast--error' => $isError]) data-feedback-toast>
    <div class="feedback-toast__message" role="{{ $isError ? 'alert' : 'status' }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"/>
            @if ($isError)
                <path d="M12 8v4m0 4h.01"/>
            @else
                <path d="m8 12 2.5 2.5 5-5"/>
            @endif
        </svg>
        <span>{{ $message }}</span>
    </div>
    <button type="button" class="feedback-toast__close" aria-label="Tutup notifikasi" data-feedback-dismiss hidden>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17"/></svg>
    </button>
</div>

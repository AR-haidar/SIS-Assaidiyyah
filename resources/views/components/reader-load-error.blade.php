@props(['format', 'message' => 'Buku tidak dapat dimuat. Silakan coba kembali.'])

<div {{ $attributes->class('digital-reader-error') }} hidden>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M10.25 4.5 2.6 18a1.5 1.5 0 0 0 1.3 2.25h16.2A1.5 1.5 0 0 0 21.4 18L13.75 4.5a2 2 0 0 0-3.5 0ZM12 9v4m0 3h.01" />
    </svg>
    <div role="alert">
        <strong>Gagal memuat buku</strong>
        <p>{{ $message }}</p>
    </div>
    <button type="button" data-{{ $format }}-retry>Coba Lagi</button>
</div>

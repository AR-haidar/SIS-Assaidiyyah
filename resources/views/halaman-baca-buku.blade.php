@php($pdf = $buku->naskah->mime === 'application/pdf')
<x-public-library-layout :title="'Baca '.$buku->judul" stylesheet="resources/css/halaman-baca-buku.css" :reader="$pdf"
    :class="$pdf ? 'digital-reader-page digital-reader-pdf' : 'digital-reader-page'">
    <main id="konten-perpustakaan" class="digital-reader-shell" tabindex="-1" aria-label="Pembaca {{ $buku->judul }}"
        @if ($pdf) data-pdf-url="{{ route('publik.perpustakaan.buku.naskah', $buku->id) }}" @endif>
        <div class="digital-reader-topbar">
            <div class="landing-wrap digital-reader-bar">
                <a href="{{ route('publik.perpustakaan.buku.detail', $buku->id) }}" class="dlib-back" aria-label="Kembali ke Detail Buku">
                    <x-landing-icon name="arrow-left" :size="17" /> <span>Kembali<span class="digital-reader-back-detail"> ke Detail Buku</span></span>
                </a>
                @if ($pdf)
                    <span class="digital-reader-page-status" data-pdf-page aria-live="polite">Halaman —</span>
                @endif
            </div>
        </div>

        <div class="digital-reader-pdf-page" @if ($pdf) tabindex="0" aria-label="Area naskah PDF" @endif>
            @if ($pdf)
                <p class="digital-reader-paper digital-reader-message" data-pdf-status role="status">Memuat naskah PDF…</p>
                <div class="digital-reader-error" data-pdf-error hidden>
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10.25 4.5 2.6 18a1.5 1.5 0 0 0 1.3 2.25h16.2A1.5 1.5 0 0 0 21.4 18L13.75 4.5a2 2 0 0 0-3.5 0ZM12 9v4m0 3h.01" />
                    </svg>
                    <div role="alert">
                        <strong>Gagal memuat buku</strong>
                        <p>Buku tidak dapat dimuat. Silakan coba kembali.</p>
                    </div>
                    <button type="button" data-pdf-retry>Coba Lagi</button>
                </div>
                <canvas class="digital-reader-paper" data-pdf-canvas aria-label="Halaman PDF {{ $buku->judul }}" hidden></canvas>
            @else
                <div class="digital-reader-paper digital-reader-message">
                    <x-landing-icon name="book" :size="29" />
                    <p>Pembaca EPUB belum tersedia.</p>
                </div>
            @endif
        </div>

        @if ($pdf)
            <footer class="digital-reader-controls" aria-label="Kontrol pembaca PDF">
                <div class="landing-wrap digital-reader-control-row">
                    <div class="digital-reader-pagination">
                        <button class="landing-button dlib-button-quiet digital-reader-previous" type="button" aria-label="Halaman Sebelumnya" data-pdf-prev disabled>
                            <x-landing-icon name="chevron-left" :size="16" /> <span class="digital-reader-nav-label">Halaman Sebelumnya</span>
                        </button>
                        <form class="digital-reader-page-picker" data-pdf-picker novalidate>
                            <label for="nomor-halaman-pdf">Menuju</label>
                            <input id="nomor-halaman-pdf" type="number" min="1" step="1" inputmode="numeric" enterkeyhint="go"
                                title="Masukkan nomor halaman dan tekan Enter" value="1" data-pdf-target required disabled>
                            <button class="dlib-visually-hidden" type="submit">Buka nomor halaman</button>
                            <span>dari <strong data-pdf-total>—</strong></span>
                        </form>
                        <button class="landing-button digital-reader-next" type="button" aria-label="Halaman Berikutnya" data-pdf-next disabled>
                            <span class="digital-reader-nav-label">Halaman Berikutnya</span> <x-landing-icon name="chevron-right" :size="16" />
                        </button>
                    </div>
                    <div class="digital-reader-display-controls">
                        <div class="digital-reader-fit" role="group" aria-label="Mode tampilan PDF">
                            <button type="button" data-pdf-fit="width" aria-pressed="true" disabled>Lebar</button>
                            <button type="button" data-pdf-fit="page" aria-pressed="false" disabled>Satu halaman</button>
                        </div>
                        <div class="digital-reader-zoom" role="group" aria-label="Ukuran halaman">
                            <button class="landing-button dlib-button-quiet" type="button" data-pdf-zoom-out title="Perkecil halaman" aria-label="Perkecil halaman" disabled><x-landing-icon name="minus" :size="16" /></button>
                            <output data-pdf-zoom aria-label="Persentase ukuran">100%</output>
                            <button class="landing-button dlib-button-quiet" type="button" data-pdf-zoom-in title="Perbesar halaman" aria-label="Perbesar halaman" disabled><x-landing-icon name="plus" :size="16" /></button>
                        </div>
                    </div>
                </div>
            </footer>
        @endif
    </main>
</x-public-library-layout>

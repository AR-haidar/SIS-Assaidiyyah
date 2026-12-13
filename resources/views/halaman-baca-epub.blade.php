<x-public-library-layout :title="'Baca '.$buku->judul" stylesheet="resources/css/halaman-baca-buku.css"
    script="resources/js/pembaca-epub.js" class="digital-reader-page digital-reader-epub">
    <main id="konten-perpustakaan" class="digital-reader-shell" tabindex="-1" aria-label="Pembaca {{ $buku->judul }}"
        data-epub-url="{{ route('publik.perpustakaan.buku.naskah-epub', $buku->id) }}"
        data-epub-progress-key="{{ auth()->id() }}:{{ $buku->id }}">
        <div class="digital-reader-topbar">
            <div class="landing-wrap digital-reader-bar">
                <a href="{{ route('publik.perpustakaan.buku.detail', $buku->id) }}" class="dlib-back" aria-label="Kembali ke Detail Buku">
                    <x-landing-icon name="arrow-left" :size="17" /> <span>Kembali<span class="digital-reader-back-detail"> ke Detail Buku</span></span>
                </a>
                <span class="digital-reader-page-status" data-epub-chapter aria-live="polite">{{ $buku->judul }}</span>
            </div>
        </div>

        <div class="digital-reader-epub-area">
            <p class="digital-reader-paper digital-reader-message" data-epub-status role="status">Memuat naskah EPUB…</p>
            <x-reader-load-error format="epub" data-epub-error />
            <x-reader-load-error format="epub" data-epub-image-error message="Sebagian gambar tidak dapat dimuat. Kamu tetap dapat membaca teks buku." />
            <div class="digital-reader-paper digital-reader-epub-content" data-epub-content aria-label="Isi buku" aria-busy="true"></div>
        </div>

        <footer class="digital-reader-controls" aria-label="Kontrol pembaca EPUB">
            <div class="landing-wrap digital-reader-control-row">
                <div class="digital-reader-pagination">
                    <button class="landing-button dlib-button-quiet digital-reader-previous" type="button" aria-label="Bab Sebelumnya" data-epub-prev disabled>
                        <x-landing-icon name="chevron-left" :size="16" /> <span class="digital-reader-nav-label">Bab Sebelumnya</span>
                    </button>
                    <label for="daftar-isi-epub" class="dlib-visually-hidden">Daftar isi</label>
                    <select id="daftar-isi-epub" class="digital-reader-epub-toc" data-epub-toc disabled>
                        <option value="">Daftar isi</option>
                    </select>
                    <button class="landing-button digital-reader-next" type="button" aria-label="Bab Berikutnya" data-epub-next disabled>
                        <span class="digital-reader-nav-label">Bab Berikutnya</span> <x-landing-icon name="chevron-right" :size="16" />
                    </button>
                </div>
                <div class="digital-reader-display-controls">
                    <div class="digital-reader-zoom" role="group" aria-label="Ukuran huruf EPUB">
                        <button class="landing-button dlib-button-quiet" type="button" data-epub-smaller aria-label="Perkecil huruf" disabled><x-landing-icon name="minus" :size="16" /></button>
                        <output data-epub-font aria-label="Persentase ukuran huruf">100%</output>
                        <button class="landing-button dlib-button-quiet" type="button" data-epub-larger aria-label="Perbesar huruf" disabled><x-landing-icon name="plus" :size="16" /></button>
                    </div>
                </div>
            </div>
        </footer>
    </main>
</x-public-library-layout>

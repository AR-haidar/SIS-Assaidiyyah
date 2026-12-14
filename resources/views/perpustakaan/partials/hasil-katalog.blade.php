@if ($katalog->isNotEmpty())
    <div class="dlib-public-book-grid perpustakaan-dashboard-book-grid">
        @foreach ($katalog as $buku)
            <article class="dlib-panel dlib-public-book-card">
                <div class="dlib-public-cover" data-cover-preview>
                    <span data-cover-placeholder @if ($buku->sampul) hidden @endif>Sampul Buku (3:4)</span>
                    @if ($buku->sampul)
                        <img data-cover-image src="{{ route('pustakawan.data-buku.sampul', $buku) }}" alt="Sampul {{ $buku->judul }}" loading="lazy" decoding="async">
                    @endif
                    <small>E-Book {{ $buku->naskah?->mime === 'application/epub+zip' ? 'EPUB' : 'PDF' }}</small>
                </div>
                <div class="dlib-public-book-text">
                    <span class="perpustakaan-dashboard-category">Kategori: {{ $buku->kategori->pluck('nama')->join(', ') ?: '—' }}</span>
                    <h3>{{ $buku->judul }}</h3>
                    <p>Penulis: {{ $buku->penulis }}</p>
                </div>
                <footer>
                    <a class="action-button action-button--primary perpustakaan-dashboard-read" href="{{ route('publik.perpustakaan.buku.detail', ['buku' => $buku->id, 'dari' => 'dashboard', 'q' => $kataKunci !== '' ? $kataKunci : null]) }}" aria-label="Baca {{ $buku->judul }}">
                        <x-landing-icon name="eye" :size="16" /> Baca
                    </a>
                </footer>
            </article>
        @endforeach
    </div>
@elseif ($kataKunci !== '')
    <div class="perpustakaan-catalog-empty"><strong>Buku Tidak Ditemukan</strong><p>Coba kata kunci lain.</p></div>
@else
    <div class="perpustakaan-catalog-empty"><strong>Belum Ada Koleksi Buku Ditambahkan</strong><p>Katalog pustaka digital madrasah masih kosong.<br>Tambahkan judul dan berkas naskah buku digital pertama<br class="perpustakaan-desktop-break"> untuk dapat diakses oleh warga madrasah secara daring.</p><a href="{{ route('pustakawan.data-buku.create') }}" class="action-button action-button--primary"><x-perpustakaan.icon name="plus" size="14" />Tambah Buku Baru</a></div>
@endif

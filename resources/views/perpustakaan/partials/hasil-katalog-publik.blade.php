@forelse ($katalog as $buku)
    <article class="dlib-panel dlib-public-book-card">
        <div class="dlib-public-cover">
            @if ($buku->sampul)
                <img src="{{ route('publik.perpustakaan.buku.sampul', $buku->id) }}" alt="Sampul {{ $buku->judul }}" loading="lazy" decoding="async">
            @else
                <span>Sampul Buku (3:4)</span>
            @endif
            <small>E-Book {{ $buku->naskah->mime === 'application/epub+zip' ? 'EPUB' : 'PDF' }}</small>
        </div>
        <div class="dlib-public-book-text">
            <span class="landing-chip">Kategori: {{ $buku->kategori->pluck('nama')->join(', ') ?: '—' }}</span>
            <h3>{{ $buku->judul }}</h3>
            <p>Penulis: {{ $buku->penulis }}</p>
        </div>
        <footer>
            <a class="landing-button dlib-book-link" href="{{ route('publik.perpustakaan.buku.detail', ['buku' => $buku->id, 'q' => $filter['q'] ?? null, 'kategori' => $filter['kategori'] ?? null]) }}" aria-label="Baca {{ $buku->judul }}"><x-landing-icon name="eye" :size="16" /> Baca</a>
        </footer>
    </article>
@empty
    <div class="dlib-panel dlib-empty">
        <x-landing-icon name="book" :size="30" />
        @if (isset($filter['q']) || isset($filter['kategori']))
            <h3>Buku Tidak Ditemukan</h3>
            <p>Coba kata kunci atau kategori lain.</p>
            <a href="{{ route('publik.perpustakaan.index') }}" class="landing-button landing-button-soft"><x-landing-icon name="reset" :size="16" /> Atur Ulang</a>
        @else
            <h3>Belum Ada Koleksi Buku Ditambahkan</h3>
            <p>Buku yang telah diterbitkan akan muncul di sini.</p>
        @endif
    </div>
@endforelse

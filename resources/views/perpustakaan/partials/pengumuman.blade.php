<section id="pengumuman" class="perpustakaan-list perpustakaan-dashboard-announcements" aria-labelledby="judul-pengumuman">
    <header class="perpustakaan-collection-heading"><h2 id="judul-pengumuman">Pengumuman Madrasah</h2></header>
    <section class="perpustakaan-list-panel" aria-label="Daftar pengumuman">
        <form class="perpustakaan-list-toolbar perpustakaan-announcement-toolbar"
            method="GET" action="{{ route('pustakawan.dashboard') }}#pengumuman" role="search" aria-label="Pencarian pengumuman">
            @if ($kataKunci !== '')
                <input type="hidden" name="q" value="{{ $kataKunci }}">
            @endif
            <x-perpustakaan.search-field name="pengumuman_q" :value="$filterPengumuman['pengumuman_q'] ?? ''" :maxlength="200"
                placeholder="Cari judul atau isi pengumuman..." label="Cari pengumuman" />
            <label class="perpustakaan-list-select">
                <select name="pengumuman_kategori" aria-label="Filter kategori pengumuman">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriPengumuman as $kategori)
                        <option value="{{ $kategori->id }}" @selected(($filterPengumuman['pengumuman_kategori'] ?? null) == $kategori->id)>{{ $kategori->label }}</option>
                    @endforeach
                </select>
                <x-perpustakaan.icon name="chevron-down" size="14" />
            </label>
            <x-perpustakaan.filter-actions :reset-url="route('pustakawan.dashboard', ['q' => $kataKunci !== '' ? $kataKunci : null]).'#pengumuman'" />
        </form>

        @forelse ($daftarPengumuman as $item)
            <article class="perpustakaan-announcement">
                <small>{{ $item->kategori?->label ?? 'Informasi Umum' }}
                    @if ($item->tanggal_terbit)
                        &bull; <time datetime="{{ $item->tanggal_terbit->toDateString() }}">{{ $item->tanggal_terbit->translatedFormat('d M Y') }}</time>
                    @endif
                    @if ($item->disematkan)
                        &bull; Disematkan
                    @endif
                </small>
                <h2>{{ $item->judul }}</h2>
                <p>{{ trim(strip_tags($item->isi ?? '')) }}</p>
            </article>
        @empty
            <div class="shared-announcement-empty">
                <span class="shared-announcement-icon"><x-perpustakaan.icon name="announcement" size="23" /></span>
                @if ($adaPengumumanAktif)
                    <strong>Tidak ada pengumuman yang cocok</strong>
                    <p>Coba ubah kata pencarian atau kategori.</p>
                @else
                    <strong>Belum ada pengumuman aktif</strong>
                    <p>Pengumuman untuk Pustakawan akan tampil di sini.</p>
                @endif
            </div>
        @endforelse
    </section>
    @if ($daftarPengumuman->hasPages())
        <div class="mt-4">{{ $daftarPengumuman->links() }}</div>
    @endif
</section>

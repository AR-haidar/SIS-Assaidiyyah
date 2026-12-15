
<section id="pengumuman"
    class="perpustakaan-list perpustakaan-dashboard-announcements"
    aria-labelledby="judul-pengumuman"
    data-pustakawan-announcement-search>

    <header class="perpustakaan-collection-heading">
        <h2 id="judul-pengumuman">Pengumuman Madrasah</h2>
        <p>Informasi resmi madrasah</p>
    </header>

    <section class="perpustakaan-list-panel"
        aria-label="Daftar pengumuman">

        {{-- Pencarian dan filter kategori --}}
        <form
            class="perpustakaan-list-toolbar perpustakaan-announcement-toolbar"
            method="GET"
            action="{{ route('pustakawan.dashboard') }}#pengumuman"
            role="search"
            aria-label="Pencarian pengumuman"
            data-announcement-filter-form>

            <input type="hidden"
                name="q"
                value="{{ $kataKunci }}">

            <x-perpustakaan.search-field
                name="pengumuman_q"
                :value="$filterPengumuman['pengumuman_q'] ?? ''"
                :maxlength="200"
                placeholder="Cari pengumuman..."
                label="Cari pengumuman" />

            <label class="perpustakaan-list-select">

                <select name="pengumuman_kategori"
                    aria-label="Filter kategori pengumuman">

                    <option value="">Semua Kategori</option>

                    @foreach ($kategoriPengumuman as $kategori)
                        <option value="{{ $kategori->id }}"
                            @selected(($filterPengumuman['pengumuman_kategori'] ?? null) == $kategori->id)>
                            {{ $kategori->label }}
                        </option>
                    @endforeach

                </select>

                <x-perpustakaan.icon name="chevron-down" size="14" />

            </label>

            <div class="perpustakaan-announcement-actions">

                <button type="submit"
                    class="perpustakaan-list-filter-action action-button">

                    <x-perpustakaan.icon name="filter" />
                    Terapkan Filter

                </button>

                <a href="{{ route('pustakawan.dashboard', [
                        'q' => $kataKunci !== '' ? $kataKunci : null
                    ]) }}#pengumuman"
                    class="perpustakaan-list-filter-action action-button action-button--quiet"
                    data-announcement-reset>

                    <x-perpustakaan.icon name="reset" />
                    Reset

                </a>

            </div>

        </form>

        {{-- Pesan jika pencarian gagal --}}
        <p class="perpustakaan-announcement-feedback"
            data-announcement-feedback
            role="status"
            hidden>
        </p>

        {{-- Hasil pencarian pengumuman --}}
        <div id="hasil-pengumuman"
            data-pustakawan-announcement-results
            aria-live="polite"
            aria-busy="false">

            @if ($daftarPengumuman->isNotEmpty())

                <div class="perpustakaan-announcement-results-scroll">

                    <table class="guru-attendance-table guru-announcement-table perpustakaan-announcement-compact-table">

                        <thead>
                            <tr>
                                <th scope="col">Pengumuman</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($daftarPengumuman as $item)

                                <tr>

                                    <td>

                                        <strong class="perpustakaan-announcement-title">
                                            {{ $item->judul }}
                                        </strong>

                                        <div class="perpustakaan-announcement-meta">

                                            <span>
                                                {{ $item->kategori?->label ?? 'Informasi Umum' }}
                                            </span>

                                            <span>
                                                {{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}
                                            </span>

                                            @if ($item->disematkan)
                                                <span>Disematkan</span>
                                            @endif

                                        </div>

                                    </td>

                                    <td>

                                        <button type="button"
                                            class="guru-announcement-detail-button"
                                            data-announcement-detail="pustakawan-detail-{{ $item->id }}"
                                            aria-haspopup="dialog"
                                            aria-label="Lihat detail {{ $item->judul }}">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="14"
                                                height="14"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true">

                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                                                <circle cx="12" cy="12" r="3" />

                                            </svg>

                                            <span>Detail</span>

                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Modal detail pengumuman global --}}
                @foreach ($daftarPengumuman as $item)

                    @include('shared.modal-detail-pengumuman', [
                        'dialogId' => 'pustakawan-detail-'.$item->id,
                        'item' => $item,
                        'kategori' => $item->kategori?->label ?? 'Informasi Umum',
                    ])

                @endforeach

                {{-- Pagination --}}
                @if ($daftarPengumuman->hasPages())

                    <div class="perpustakaan-announcement-pagination"
                        data-announcement-pagination>

                        {{ $daftarPengumuman->links('pagination::simple-tailwind') }}

                    </div>

                @endif

            @else

                <div class="shared-announcement-empty">

                    <span class="shared-announcement-icon">
                        <x-perpustakaan.icon name="announcement" size="23" />
                    </span>

                    @if ($adaPengumumanAktif)

                        <strong>Tidak ada pengumuman yang cocok</strong>

                        <p>Coba ubah kata pencarian atau kategori.</p>

                    @else

                        <strong>Belum ada pengumuman aktif</strong>

                        <p>Pengumuman resmi madrasah akan ditampilkan di sini jika tersedia.</p>

                    @endif

                </div>

            @endif

        </div>

    </section>

</section>
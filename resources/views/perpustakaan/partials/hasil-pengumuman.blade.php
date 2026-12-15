
@if ($daftarPengumuman->isNotEmpty())

    <div class="perpustakaan-announcement-results-scroll">

        <table class="guru-attendance-table guru-announcement-table
            perpustakaan-announcement-compact-table">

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

                                <x-landing-icon name="eye" :size="14" />

                                <span>Detail</span>

                            </button>

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    @foreach ($daftarPengumuman as $item)

        @include('shared.modal-detail-pengumuman', [
            'dialogId' => 'pustakawan-detail-'.$item->id,
            'item' => $item,
            'kategori' => $item->kategori?->label ?? 'Informasi Umum',
        ])

    @endforeach

    @if ($daftarPengumuman->hasPages())

        <div class="perpustakaan-announcement-pagination"
            data-announcement-pagination>

            {{ $daftarPengumuman->links('pagination::simple-tailwind') }}

        </div>

    @endif

@else

    <div class="shared-announcement-empty">

        <span class="shared-announcement-icon">

            <x-perpustakaan.icon
                name="announcement"
                size="23" />

        </span>

        @if ($adaPengumumanAktif)

            <strong>Tidak ada pengumuman yang cocok</strong>

            <p>Coba ubah kata pencarian atau kategori.</p>

        @else

            <strong>Belum ada pengumuman aktif</strong>

            <p>Pengumuman resmi madrasah akan ditampilkan
                di sini jika tersedia.</p>

        @endif

    </div>

@endif
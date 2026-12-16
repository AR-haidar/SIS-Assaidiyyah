@if ($daftarPengumuman->isNotEmpty())

    <div class="perpustakaan-announcement-results-scroll">

        <div class="perpustakaan-news-list">

            @foreach ($daftarPengumuman as $item)

                @php
                    $isiRingkas = trim(
                        html_entity_decode(
                            strip_tags($item->isi ?? ''),
                            ENT_QUOTES | ENT_HTML5,
                            'UTF-8'
                        )
                    );
                @endphp

                <article class="perpustakaan-news-card">

                    {{-- Kategori, status dan tanggal --}}
                    <div class="perpustakaan-news-meta">

                        <span class="perpustakaan-news-category">

                            {{ $item->kategori?->label ?? 'Informasi Umum' }}

                        </span>

                        @if ($item->disematkan)

                            <span class="perpustakaan-news-pinned">
                                Disematkan
                            </span>

                        @endif

                        @if ($item->tanggal_terbit)

                            <time datetime="{{ $item->tanggal_terbit->toDateString() }}">

                                {{ $item->tanggal_terbit
                                    ->locale('id')
                                    ->translatedFormat('d M Y') }}

                            </time>

                        @endif

                    </div>

                    {{-- Judul --}}
                    <h3 class="perpustakaan-news-title">

                        {{ $item->judul }}

                    </h3>

                    {{-- Ringkasan isi --}}
                    <p class="perpustakaan-news-description">

                        {{ \Illuminate\Support\Str::limit(
                            $isiRingkas ?: 'Tidak ada rincian pengumuman.',
                            180
                        ) }}

                    </p>

                    {{-- Informasi sasaran dan lampiran --}}
                    <div class="perpustakaan-news-information">

                        <span>
                            {{ $item->untuk_semua_warga
                                ? 'Semua warga'
                                : 'Pustakawan' }}
                        </span>

                        <span aria-hidden="true">
                            &bull;
                        </span>

                        <span>
                            {{ $item->lampiran_count }} lampiran
                        </span>

                    </div>

                    {{-- Tombol detail --}}
                    <button type="button"
                        class="perpustakaan-news-detail"
                        data-announcement-detail="pustakawan-detail-{{ $item->id }}"
                        aria-haspopup="dialog"
                        aria-label="Lihat detail {{ $item->judul }}">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="16"
                            height="16"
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

                        <span>Lihat Detail</span>

                    </button>

                </article>

            @endforeach

        </div>

    </div>

    {{-- Modal detail global --}}
    @foreach ($daftarPengumuman as $item)

        @include('shared.modal-detail-pengumuman', [
            'dialogId' => 'pustakawan-detail-'.$item->id,
            'item' => $item,
            'kategori' => $item->kategori?->label
                ?? 'Informasi Umum',
        ])

    @endforeach

    {{-- Pagination --}}
    @if ($daftarPengumuman->hasPages())

        <div class="perpustakaan-announcement-pagination"
            data-announcement-pagination>

            {{ $daftarPengumuman->links(
                'pagination::simple-tailwind'
            ) }}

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

            <strong>
                Tidak ada pengumuman yang cocok
            </strong>

            <p>
                Coba ubah kata pencarian atau kategori.
            </p>

        @else

            <strong>
                Belum ada pengumuman aktif
            </strong>

            <p>
                Pengumuman resmi madrasah akan ditampilkan
                di sini jika tersedia.
            </p>

        @endif

    </div>

@endif
@if ($daftarPengumuman->isNotEmpty())
    <div class="shared-announcement-list">
        @foreach ($daftarPengumuman as $item)
            <article class="shared-announcement-item">
                <div>
                    <small>{{ $item->kategori?->label ?? 'Informasi Umum' }} &bull;
                        {{ $item->tanggal_terbit?->translatedFormat('d M Y') ?? '-' }}</small>
                    <h3>{{ $item->judul }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->isi ?? ''), 180) }}</p>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="shared-announcement-empty">
        <span class="shared-announcement-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="23"
                height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                <path d="M18 9a4 4 0 0 1 0 6" />
            </svg></span>
        @if ($adaPengumumanAktif)
            <strong>Tidak ada pengumuman yang cocok</strong>
            <p>Coba ubah kata pencarian atau kategori.</p>
        @else
            <strong>Belum ada pengumuman aktif</strong>
            <p>Pengumuman resmi madrasah akan ditampilkan di sini jika tersedia.</p>
        @endif
    </div>
@endif

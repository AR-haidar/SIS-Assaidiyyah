@extends('guru.layout')
@section('title', 'Dashboard Guru')
@section('page-class', 'guru-dashboard-page')
@section('content')
    @php
        $ringkasanPresensi = $ringkasanPresensi ?? ($ringkasan ?? []);
        $tingkatKehadiran = $tingkatKehadiran ?? $ringkasanPresensi['tingkat_kehadiran'] ?? null;
        $hariHadir = $hariHadir ?? $ringkasanPresensi['hadir'] ?? null;
        $hariIzin = $hariIzin ?? $ringkasanPresensi['izin'] ?? null;
        $hariSakit = $hariSakit ?? $ringkasanPresensi['sakit'] ?? null;

        $daftarPengumuman = $daftarPengumuman ?? collect();
        $statistikPengumuman = $statistikPengumuman ?? [
            'total' => $daftarPengumuman->count(),
            'active' => $daftarPengumuman->count(),
            'staff' => 0,
            'archive' => 0,
        ];
        $daftarKategori = $daftarKategori ?? ['Akademik', 'Guru & Staf', 'Kegiatan Madrasah', 'Informasi Umum'];

        $profileUrl = \Illuminate\Support\Facades\Route::has('guru.profil.edit')
            ? route('guru.profil.edit')
            : (\Illuminate\Support\Facades\Route::has('guru.profil.show')
                ? route('guru.profil.show')
                : url('/guru/profile'));

        $rekapAbsensiUrl = \Illuminate\Support\Facades\Route::has('guru.rekap_absensi.index')
            ? route('guru.rekap_absensi.index')
            : (\Illuminate\Support\Facades\Route::has('guru.rekap-absensi.index')
                ? route('guru.rekap-absensi.index')
                : url('/guru/rekap-absensi'));
    @endphp
    <header class="guru-page-heading">
        <h1>Dashboard Guru &amp; Staff</h1>
        <p>Rekapitulasi Presensi Pegawai</p>
    </header>

    <section class="guru-dashboard-stats" aria-label="Ringkasan presensi pegawai">
        <article><span>TINGKAT KEHADIRAN<br>KUMULATIF</span><strong>{{ $tingkatKehadiran ?? '-' }} %</strong></article>
        <article><span>TOTAL HARI HADIR KERJA</span><strong>{{ $hariHadir }} <small>Hari</small></strong></article>
        <article><span>IZIN &amp; DINAS LUAR<br>RESMI</span><strong>{{ $hariIzin }} <small>Hari</small></strong></article>
        <article><span>SAKIT / ALASAN MEDIS</span><strong>{{ $hariSakit }} <small>Hari</small></strong></article>
    </section>

    <section class="guru-shortcuts" aria-label="Fitur guru">
        <article class="guru-shortcut-card">
            <span class="guru-shortcut-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="12" cy="9" r="3" />
                    <path d="M7 19a5 5 0 0 1 10 0" />
                </svg></span>
            <h2>Profil Pendidik</h2>
            <p>Lihat data identitas kepegawaian, NIP, serta informasi kontak resmi yang terdaftar pada sistem madrasah.</p>
            <a href="{{ $profileUrl }}">Buka Data Profil <svg xmlns="http://www.w3.org/2000/svg" width="12"
                    height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg></a>
        </article>
        <article class="guru-shortcut-card">
            <span class="guru-shortcut-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg></span>
            <h2>Rekapitulasi Absensi Mandiri</h2>
            <p>Pantau rincian log kehadiran harian pegawai, status verifikasi mesin presensi, dan bukti dokumen per bulan.
            </p>
            <a href="{{ $rekapAbsensiUrl }}">Lihat Rekap Absensi <svg xmlns="http://www.w3.org/2000/svg" width="12"
                    height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg></a>
        </article>
    </section>

    <section class="dashboard-announcement-panel" aria-labelledby="guruAnnouncementsTitle">
        <h2 id="guruAnnouncementsTitle">Pengumuman Madrasah</h2>
        @include('guru.partials.announcement-controls', [
            'announcementStats' => [
                ['key' => 'total', 'label' => 'Total Pengumuman', 'value' => $statistikPengumuman['total'] ?? 0],
                ['key' => 'active', 'label' => 'Pengumuman Aktif', 'value' => $statistikPengumuman['active'] ?? 0],
                ['key' => 'staff', 'label' => 'Informasi Guru', 'value' => $statistikPengumuman['staff'] ?? 0],
                [
                    'key' => 'archive',
                    'label' => 'Arsip Pengumuman',
                    'value' => $statistikPengumuman['archive'] ?? 0,
                ],
            ],
            'announcementTabs' => [
                ['value' => 'all', 'label' => 'Semua Warta', 'count' => $statistikPengumuman['total'] ?? 0],
                ['value' => 'academic', 'label' => 'Akademik', 'count' => $statistikPengumuman['academic'] ?? 0],
                ['value' => 'staff', 'label' => 'Guru & Staf', 'count' => $statistikPengumuman['staff'] ?? 0],
                [
                    'value' => 'general',
                    'label' => 'Informasi Umum',
                    'count' => $statistikPengumuman['general'] ?? 0,
                ],
            ],
            'announcementCategories' => $daftarKategori,
            'announcementSearch' => 'Cari pengumuman untuk guru',
        ])

        @if ($daftarPengumuman->isNotEmpty())
            <div class="guru-table-scroll">
                <table class="guru-attendance-table guru-announcement-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Pengumuman</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPengumuman as $item)
                            @php
                                $detailId = 'guru-announcement-detail-'.$item->id;
                                $kategoriLabel = $item->kategori?->label ?? ($item->kategori?->nama ?? 'Informasi Umum');
                                $tanggalTerbit = !empty($item->tanggal_terbit)
                                    ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y')
                                    : '-';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $item->judul }}</strong></td>
                                <td>{{ $kategoriLabel }}</td>
                                <td>{{ $tanggalTerbit }}</td>
                                <td>
                                    <button type="button" class="guru-announcement-detail-button"
                                        data-announcement-detail="{{ $detailId }}" aria-haspopup="dialog"
                                        aria-label="Lihat detail pengumuman {{ $item->judul }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <span>Lihat Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @foreach ($daftarPengumuman as $item)
                @php
                    $detailId = 'guru-announcement-detail-'.$item->id;
                    $kategoriLabel = $item->kategori?->label ?? ($item->kategori?->nama ?? 'Informasi Umum');
                    $tanggalTerbit = !empty($item->tanggal_terbit)
                        ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y')
                        : '-';
                @endphp
                <dialog id="{{ $detailId }}" class="guru-announcement-dialog"
                    aria-labelledby="{{ $detailId }}-title">
                    <div class="guru-announcement-dialog__header">
                        <div>
                            <span class="guru-announcement-dialog__meta">{{ $kategoriLabel }} &bull; {{ $tanggalTerbit }}</span>
                            <h2 id="{{ $detailId }}-title">{{ $item->judul }}</h2>
                        </div>
                        <form method="dialog">
                            <button type="submit" class="guru-announcement-dialog__close">Tutup</button>
                        </form>
                    </div>
                    <div class="guru-announcement-dialog__body">
                        {!! nl2br(e(strip_tags((string) ($item->isi ?? 'Tidak ada deskripsi.')))) !!}
                    </div>
                </dialog>
            @endforeach
        @endif

        <div class="shared-announcement-empty" @if ($daftarPengumuman->isNotEmpty()) hidden @endif>
            <span class="shared-announcement-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="23"
                    height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                    <path d="M18 9a4 4 0 0 1 0 6" />
                </svg></span>
            <strong>Belum Ada Pengumuman Diterbitkan</strong>
            <p>Pengumuman resmi madrasah akan ditampilkan di sini jika tersedia.</p>
        </div>
    </section>
@endsection

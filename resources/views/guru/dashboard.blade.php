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

    <section class="dashboard-announcement-panel" aria-labelledby="guruAnnouncementsTitle" data-guru-announcement-search>
        <h2 id="guruAnnouncementsTitle">Pengumuman Madrasah</h2>
        @include('shared.announcement-controls', [
            'announcementTabs' => $tabPengumuman,
            'announcementActiveTab' => $tabAktif,
            'announcementCategories' => $daftarKategori,
            'announcementStatuses' => [['value' => 'terbit', 'label' => 'Terbit']],
            'announcementSearch' => 'Cari pengumuman untuk guru',
            'announcementSearchMax' => 200,
        ])

        <div data-guru-announcement-results>
            @include('guru.partials.hasil-pengumuman')
        </div>
    </section>
@endsection

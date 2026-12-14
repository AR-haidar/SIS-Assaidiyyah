@extends('siswa.layout')
@section('title', 'Data Diri Siswa')

@section('content')
    @php
        $siswa = $siswa ?? null;
        $namaLengkap = $siswa->nama_lengkap ?? (auth()->user()?->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa'));
        $nisn = $siswa->nisn ?? '-';
        $nik = $siswa->nik ?? '-';
        $alamat = $siswa->alamat ?? '-';
        $tempatLahir = $siswa->tempat_lahir ?? '-';
        $tanggalLahir = !empty($siswa?->tanggal_lahir)
            ? \Illuminate\Support\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d M Y')
            : '-';
        $ttl = $tempatLahir !== '-' || $tanggalLahir !== '-' ? "{$tempatLahir}, {$tanggalLahir}" : '—';
        $jenisKelamin = $siswa?->jenis_kelamin?->label() ?? '—';
        $agama = $siswa->agama ?? '—';
        $anakKe = $siswa->anak_ke ?? '—';
        $dariBersaudara = $siswa->jumlah_saudara ?? '—';

        $keanggotaan = $siswa?->keanggotaanRombel;
        $rombelAktif = ($keanggotaan?->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan?->first())?->rombel;
        $kelasNama = $kelasNama ?? ($rombelAktif->nama ?? 'Kelas -');
        $waliKelasNama = $waliKelasNama ?? ($rombelAktif?->waliKelas?->nama_lengkap ?? '—');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($rombelAktif?->tahunAjaran?->kode ?? ($rombelAktif?->tahunAjaran?->nama ?? '—'));
        $persentaseKehadiran = $persentaseKehadiran ?? '— %';
        $statusAktif =
            $statusAktif ??
            (is_object($siswa?->status_data ?? null) && method_exists($siswa->status_data, 'label')
                ? $siswa->status_data->label()
                : $siswa?->statusKesiswaan?->label ?? ($siswa?->statusKesiswaan?->nama ?? 'Aktif'));
        $pasfotoUrl = $pasfotoUrl ?? ($siswa->pasfoto_url ?? null);
        $berkasList = $siswa?->berkas?->keyBy('pivot.jenis') ?? collect();
        $jenisBerkas = \App\Enums\JenisBerkasSiswa::cases();

        $namaAyah = $siswa->nama_ayah ?? '—';
        $pekerjaanAyah = $siswa?->pekerjaanAyah?->label ?? '—';
        $namaIbu = $siswa->nama_ibu ?? '—';
        $pekerjaanIbu = $siswa->pekerjaan_ibu_nama ?? ($siswa->pekerjaanIbu?->nama ?? '—');
        $noWaOrangTua = $siswa->no_whatsapp_orang_tua ?? ($siswa->no_telepon_orang_tua ?? '—');
        $alamatOrangTua = $siswa->alamat_orang_tua ?? '—';

        $adaErrorOrangTua = $errors->orangTua->any();
        $bagianAwal = $adaErrorOrangTua ? 'orang-tua' : ($errors->permohonan->any() ? 'berkas' : 'identitas');

        $absensiUrl = \Illuminate\Support\Facades\Route::has('siswa.absensi.index')
            ? route('siswa.absensi.index')
            : url('/siswa/absensi');
    @endphp

    @push('styles')
        <style>
            .siswa-dd,
            .siswa-dd *,
            .siswa-dd *::before,
            .siswa-dd *::after {
                box-sizing: border-box;
            }

            .siswa-dd {
                display: flex;
                flex-direction: column;
                gap: 20px;
                width: 100%;
                max-width: 100%;
                min-width: 0;
                font-size: 14.5px;
                line-height: 1.55;
                color: #0f172a;
            }

            .siswa-dd .dd-header h1 {
                margin: 0;
                font-size: 26px;
                font-weight: 700;
                line-height: 1.2;
                color: #0f172a;
            }

            .siswa-dd .dd-header p {
                margin: 5px 0 0;
                font-size: 14px;
                font-weight: 400;
                line-height: 1.45;
                color: #64748b;
            }

            .siswa-dd .dd-mobile-nav {
                display: none;
            }

            .siswa-dd .dd-alert-status,
            .siswa-dd .dd-alert-error {
                padding: 12px 16px;
                border-radius: 10px;
                font-size: 13.5px;
                line-height: 1.5;
            }

            .siswa-dd .dd-alert-status {
                border: 1px solid #bbf7d0;
                background: #f0fdf4;
                color: #166534;
            }

            .siswa-dd .dd-alert-error {
                border: 1px solid #fecaca;
                background: #fef2f2;
                color: #991b1b;
            }

            .siswa-dd .dd-alert-error ul {
                margin: 0;
                padding-left: 18px;
            }

            .siswa-dd .dd-profile-card,
            .siswa-dd .dd-card,
            .siswa-dd .dd-bottom-note {
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
                min-width: 0;
            }

            .siswa-dd .dd-profile-card {
                display: grid;
                grid-template-columns: 132px minmax(0, 1fr);
                gap: 22px;
                align-items: center;
                padding: 20px 22px;
            }

            .siswa-dd .dd-pasfoto-wrap {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 6px;
            }

            .siswa-dd .dd-pasfoto-box {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 6px;
                width: 112px;
                height: 144px;
                border: 1px dashed #cbd5e1;
                border-radius: 12px;
                background: #f8fafc;
                color: #64748b;
                overflow: hidden;
            }

            .siswa-dd .dd-pasfoto-box img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .siswa-dd .dd-pasfoto-label {
                font-size: 12.5px;
                font-weight: 700;
                line-height: 1.3;
                color: #334155;
            }

            .siswa-dd .dd-pasfoto-size {
                font-size: 12px;
                font-weight: 500;
                line-height: 1.3;
                color: #64748b;
            }

            .siswa-dd .dd-profile-info {
                display: flex;
                flex-direction: column;
                gap: 10px;
                min-width: 0;
            }

            .siswa-dd .dd-profile-top {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 10px;
            }

            .siswa-dd .dd-status-badge {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 5px 12px;
                border: 1px solid #bbf7d0;
                border-radius: 999px;
                background: #ecfdf5;
                color: #047857;
                font-size: 12.5px;
                font-weight: 600;
                line-height: 1.25;
            }

            .siswa-dd .dd-status-dot {
                width: 7px;
                height: 7px;
                border-radius: 999px;
                background: #10b981;
            }

            .siswa-dd .dd-ta-label {
                font-size: 13px;
                font-weight: 600;
                line-height: 1.3;
                color: #64748b;
            }

            .siswa-dd .dd-profile-card .dd-profile-name {
                margin: 0;
                font-size: 21px;
                font-weight: 700;
                line-height: 1.3;
                color: #0f172a;
                overflow-wrap: anywhere;
            }

            .siswa-dd .dd-meta-row {
                display: flex;
                flex-wrap: wrap;
                gap: 8px 10px;
            }

            .siswa-dd .dd-meta-pill {
                display: inline-flex;
                align-items: center;
                padding: 6px 12px;
                border: 1px solid #e2e8f0;
                border-radius: 9px;
                background: #f8fafc;
                color: #334155;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.3;
            }

            .siswa-dd .dd-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
                align-items: start;
                width: 100%;
            }

            .siswa-dd .dd-col {
                display: flex;
                flex-direction: column;
                gap: 18px;
                min-width: 0;
            }

            .siswa-dd .dd-card {
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            .siswa-dd .dd-card-head {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 14px;
                padding: 16px 22px;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
            }

            .siswa-dd .dd-card > .dd-card-head h2 {
                margin: 0;
                font-size: 17px;
                font-weight: 700;
                line-height: 1.3;
                color: #0f172a;
            }

            .siswa-dd .dd-edit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 7px 14px;
                border: 1px solid #cbd5e1;
                border-radius: 9px;
                background: #ffffff;
                color: #1e293b;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.25;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            .siswa-dd .dd-edit-btn:hover {
                background: #eff6ff;
                border-color: #93c5fd;
                color: #1d4ed8;
            }

            .siswa-dd .dd-card-body {
                padding: 20px 22px;
                min-width: 0;
            }

            .siswa-dd .dd-field-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .siswa-dd .dd-field-item {
                display: flex;
                flex-direction: column;
                gap: 4px;
                min-width: 0;
                padding: 12px 14px;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #f8fafc;
            }

            .siswa-dd .dd-field-item.is-full {
                grid-column: 1 / -1;
            }

            .siswa-dd .dd-field-label {
                font-size: 12.5px;
                font-weight: 700;
                line-height: 1.35;
                color: #64748b;
            }

            .siswa-dd .dd-field-val {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                font-size: 14px;
                font-weight: 600;
                line-height: 1.45;
                color: #0f172a;
                overflow-wrap: anywhere;
            }

            .siswa-dd .dd-editor {
                margin-top: 16px;
                padding-top: 16px;
                border-top: 1px solid #e2e8f0;
            }

            .siswa-dd .dd-editor-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .siswa-dd .dd-editor label {
                display: flex;
                flex-direction: column;
                gap: 5px;
                font-size: 13px;
                font-weight: 700;
                line-height: 1.35;
                color: #334155;
            }

            .siswa-dd .dd-editor label.is-wide {
                grid-column: 1 / -1;
            }

            .siswa-dd .dd-editor input,
            .siswa-dd .dd-editor textarea,
            .siswa-dd .dd-form input[type="text"],
            .siswa-dd .dd-form input[type="file"] {
                width: 100%;
                padding: 9px 12px;
                border: 1px solid #cbd5e1;
                border-radius: 9px;
                background: #ffffff;
                color: #0f172a;
                font-size: 13.5px;
                line-height: 1.45;
            }

            .siswa-dd .dd-editor input:focus,
            .siswa-dd .dd-editor textarea:focus,
            .siswa-dd .dd-form input:focus {
                outline: 2px solid rgba(37, 99, 235, 0.25);
                border-color: #2563eb;
            }

            .siswa-dd .dd-editor-actions {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 10px;
                margin-top: 14px;
            }

            .siswa-dd .dd-btn-cancel {
                padding: 8px 14px;
                border: 1px solid #cbd5e1;
                border-radius: 9px;
                background: #ffffff;
                color: #334155;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
            }

            .siswa-dd .dd-btn-submit,
            .siswa-dd .dd-btn-primary {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 9px 16px;
                border: 0;
                border-radius: 9px;
                background: #2563eb;
                color: #ffffff;
                font-size: 13.5px;
                font-weight: 600;
                line-height: 1.25;
                cursor: pointer;
                transition: background-color 0.15s ease;
            }

            .siswa-dd .dd-btn-submit:hover,
            .siswa-dd .dd-btn-primary:hover {
                background: #1d4ed8;
            }

            .siswa-dd .dd-list-rows {
                display: flex;
                flex-direction: column;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #f8fafc;
                overflow: hidden;
            }

            .siswa-dd .dd-list-row {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 8px 14px;
                padding: 12px 15px;
                border-bottom: 1px solid #e2e8f0;
            }

            .siswa-dd .dd-list-row:last-child {
                border-bottom: 0;
            }

            .siswa-dd .dd-list-label {
                font-size: 13px;
                font-weight: 700;
                color: #64748b;
            }

            .siswa-dd .dd-list-val {
                font-size: 14px;
                font-weight: 700;
                color: #0f172a;
                overflow-wrap: anywhere;
            }

            .siswa-dd .dd-presensi-banner {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 14px;
                padding: 14px 16px;
                border: 1px solid #bfdbfe;
                border-radius: 12px;
                background: #eff6ff;
            }

            .siswa-dd .dd-presensi-left {
                display: flex;
                align-items: center;
                gap: 12px;
                min-width: 0;
            }

            .siswa-dd .dd-presensi-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                flex-shrink: 0;
                border-radius: 10px;
                background: #dbeafe;
                color: #1d4ed8;
            }

            .siswa-dd .dd-presensi-texts {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }

            .siswa-dd .dd-presensi-title {
                font-size: 14px;
                font-weight: 700;
                color: #0f172a;
            }

            .siswa-dd .dd-presensi-sub {
                font-size: 12.5px;
                color: #475569;
            }

            .siswa-dd .dd-presensi-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 7px 13px;
                border: 1px solid #93c5fd;
                border-radius: 9px;
                background: #ffffff;
                color: #1d4ed8;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                white-space: nowrap;
            }

            .siswa-dd .dd-presensi-link:hover {
                background: #dbeafe;
            }

            .siswa-dd .dd-berkas-list {
                display: flex;
                flex-direction: column;
                gap: 10px;
                margin-bottom: 16px;
            }

            .siswa-dd .dd-berkas-item {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 8px 12px;
                padding: 12px 14px;
                border: 1px solid #e2e8f0;
                border-radius: 10px;
                background: #f8fafc;
            }

            .siswa-dd .dd-berkas-name {
                font-size: 14px;
                font-weight: 700;
                color: #0f172a;
            }

            .siswa-dd .dd-berkas-format {
                font-size: 12.5px;
                font-weight: 600;
                color: #64748b;
            }

            .siswa-dd .dd-form {
                display: flex;
                flex-direction: column;
                gap: 12px;
            }

            .siswa-dd .dd-form label {
                display: flex;
                flex-direction: column;
                gap: 6px;
                font-size: 13px;
                font-weight: 700;
                color: #334155;
            }

            .siswa-dd .dd-bottom-note {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 14px 18px;
                padding: 16px 22px;
                background: #f8fafc;
            }

            .siswa-dd .dd-note-left {
                display: flex;
                align-items: flex-start;
                gap: 12px;
                flex: 1 1 320px;
                min-width: 0;
            }

            .siswa-dd .dd-note-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 36px;
                height: 36px;
                flex-shrink: 0;
                border-radius: 10px;
                background: #e0f2fe;
                color: #0369a1;
            }

            .siswa-dd .dd-note-text {
                font-size: 13.5px;
                line-height: 1.5;
                color: #334155;
            }

            .siswa-dd .dd-note-link {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 8px 14px;
                border: 1px solid #cbd5e1;
                border-radius: 9px;
                background: #ffffff;
                color: #1e293b;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                white-space: nowrap;
            }

            .siswa-dd .dd-note-link:hover {
                background: #eff6ff;
                border-color: #93c5fd;
                color: #1d4ed8;
            }

            @media (max-width: 1199px) {
                .siswa-dd .dd-grid {
                    gap: 16px;
                }

                .siswa-dd .dd-col {
                    gap: 16px;
                }
            }

            @media (max-width: 1024px) {
                .siswa-dd .dd-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 768px) {
                .siswa-dd .dd-mobile-nav {
                    display: flex;
                    align-items: center;
                    gap: 6px;
                    flex-wrap: wrap;
                    padding: 6px;
                    border: 1px solid #e2e8f0;
                    border-radius: 12px;
                    background: #f8fafc;
                }

                .siswa-dd .dd-mobile-nav .dd-mobile-nav-btn {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    flex: 0 0 auto;
                    min-height: 40px;
                    padding: 6px 12px;
                    border: 1px solid transparent !important;
                    border-radius: 8px !important;
                    background-color: transparent !important;
                    color: #475569 !important;
                    font-size: 13px;
                    font-weight: 600;
                    line-height: 1.25;
                    white-space: nowrap;
                    box-shadow: none !important;
                    cursor: pointer;
                    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
                }

                .siswa-dd .dd-mobile-nav .dd-mobile-nav-btn:hover {
                    background-color: #ffffff !important;
                    color: #0f172a !important;
                }

                .siswa-dd .dd-mobile-nav .dd-mobile-nav-btn.is-active {
                    background-color: #ffffff !important;
                    border-color: #cbd5e1 !important;
                    color: #1d4ed8 !important;
                    font-weight: 700;
                    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06) !important;
                }

                .siswa-dd .dd-field-grid,
                .siswa-dd .dd-editor-grid {
                    grid-template-columns: 1fr;
                }

                .siswa-dd .dd-profile-card {
                    grid-template-columns: 112px minmax(0, 1fr);
                    gap: 16px;
                    padding: 18px;
                }

                .siswa-dd .dd-pasfoto-box {
                    width: 98px;
                    height: 128px;
                }
            }

            @media (max-width: 640px) {
                .siswa-dd {
                    gap: 16px;
                }

                .siswa-dd .dd-header h1 {
                    font-size: 22px;
                }

                .siswa-dd .dd-mobile-nav .dd-mobile-nav-btn {
                    flex: 1 1 calc((100% - 6px) / 2);
                }

                .siswa-dd .dd-profile-card {
                    grid-template-columns: 1fr;
                    gap: 14px;
                    padding: 16px;
                    text-align: center;
                }

                .siswa-dd .dd-profile-top,
                .siswa-dd .dd-meta-row {
                    justify-content: center;
                }

                .siswa-dd .dd-card-head,
                .siswa-dd .dd-card-body,
                .siswa-dd .dd-bottom-note {
                    padding-left: 16px;
                    padding-right: 16px;
                }

                .siswa-dd :is(.dd-editor, .dd-form) :is(input, textarea) {
                    min-width: 0;
                    font-size: 16px;
                }

                .siswa-dd .dd-card-head .dd-edit-btn,
                .siswa-dd .dd-presensi-link,
                .siswa-dd .dd-note-link,
                .siswa-dd .dd-btn-primary,
                .siswa-dd .dd-btn-cancel,
                .siswa-dd .dd-btn-submit {
                    width: 100%;
                    min-height: 44px;
                    justify-content: center;
                }
            }

            @media (max-width: 400px) {
                .siswa-dd .dd-header h1 {
                    font-size: 20px;
                }

                .siswa-dd .dd-profile-name {
                    font-size: 18px;
                }

                .siswa-dd .dd-card-head,
                .siswa-dd .dd-card-body,
                .siswa-dd .dd-bottom-note {
                    padding-left: 14px;
                    padding-right: 14px;
                }
            }
        </style>
    @endpush

    <section class="siswa-dd" data-siswa-data-diri aria-labelledby="ddPageTitle">
        <header class="dd-header">
            <h1 id="ddPageTitle">Data Diri Siswa</h1>
            <p>Informasi biodata siswa{{ $semesterLabel ? ' • '.$semesterLabel : '' }}</p>
        </header>

        <nav class="dd-mobile-nav" aria-label="Pilih bagian data diri">
            <button type="button" class="dd-mobile-nav-btn is-active" data-dd-section-btn="identitas">Identitas</button>
            <button type="button" class="dd-mobile-nav-btn" data-dd-section-btn="orang-tua">Orang Tua</button>
            <button type="button" class="dd-mobile-nav-btn" data-dd-section-btn="akademik">Akademik</button>
            <button type="button" class="dd-mobile-nav-btn" data-dd-section-btn="berkas">Berkas</button>
        </nav>

        @if (session('status'))
            <div class="dd-alert-status" role="status">{{ session('status') }}</div>
        @endif

        @if ($adaErrorOrangTua || $errors->permohonan->any())
            <div class="dd-alert-error" role="alert">
                <ul>
                    @foreach (array_merge($errors->orangTua->all(), $errors->permohonan->all()) as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="dd-profile-card" data-dd-section-panel="identitas" aria-label="Ringkasan profil siswa">
            <div class="dd-pasfoto-wrap">
                <div class="dd-pasfoto-box">
                    @if (!empty($pasfotoUrl))
                        <img src="{{ $pasfotoUrl }}" alt="Pasfoto {{ $namaLengkap }}">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <circle cx="12" cy="10" r="3" />
                            <path d="M7 21v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                        </svg>
                    @endif
                </div>
                <span class="dd-pasfoto-label">Pasfoto Formal</span>
                <span class="dd-pasfoto-size">3 &times; 4 CM</span>
            </div>

            <div class="dd-profile-info">
                <div class="dd-profile-top">
                    <span class="dd-status-badge">
                        <span class="dd-status-dot" aria-hidden="true"></span>
                        <span>Status: {{ $statusAktif }}</span>
                    </span>
                    <span class="dd-ta-label">{{ $tahunAjaranLabel }}</span>
                </div>

                <h2 class="dd-profile-name">{{ $namaLengkap }}</h2>

                <div class="dd-meta-row">
                    <span class="dd-meta-pill">NISN: {{ $nisn }}</span>
                    <span class="dd-meta-pill">{{ $kelasNama }}</span>
                    <span class="dd-meta-pill">Kehadiran: {{ $persentaseKehadiran }}</span>
                </div>
            </div>
        </section>

        <div class="dd-grid">
            <div class="dd-col">
                <section class="dd-card" data-dd-section-panel="identitas" aria-labelledby="ddIdentityTitle">
                    <header class="dd-card-head">
                        <h2 id="ddIdentityTitle">Identitas Siswa</h2>
                    </header>
                    <div class="dd-card-body">
                        <div class="dd-field-grid">
                            <div class="dd-field-item">
                                <span class="dd-field-label">Nama Lengkap</span>
                                <span class="dd-field-val">{{ $namaLengkap }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Nomor Induk Kependudukan (NIK)</span>
                                <span class="dd-field-val">{{ $nik }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">NISN</span>
                                <span class="dd-field-val">{{ $nisn }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Jenis Kelamin</span>
                                <span class="dd-field-val">{{ $jenisKelamin }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Tempat, Tanggal Lahir</span>
                                <span class="dd-field-val">{{ $ttl }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Agama</span>
                                <span class="dd-field-val">{{ $agama }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Anak Ke- / Dari</span>
                                <span class="dd-field-val">{{ $anakKe }} / {{ $dariBersaudara }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Kelas Aktif</span>
                                <span class="dd-field-val">{{ $kelasNama }}</span>
                            </div>
                            <div class="dd-field-item is-full">
                                <span class="dd-field-label">Alamat Domisili Siswa</span>
                                <span class="dd-field-val">{{ $alamat }}</span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="dd-card" data-dd-section-panel="orang-tua" aria-labelledby="ddParentTitle">
                    <header class="dd-card-head">
                        <h2 id="ddParentTitle">Data Orang Tua / Wali Murid</h2>
                        @if ($siswa)
                            <button type="button" class="dd-edit-btn" data-parent-edit-toggle
                                aria-expanded="{{ $adaErrorOrangTua ? 'true' : 'false' }}" aria-controls="parentDataEditor">
                                {{ $adaErrorOrangTua ? 'Tutup Form Edit' : 'Edit Data Orang Tua' }}
                            </button>
                        @endif
                    </header>
                    <div class="dd-card-body">
                        <div class="dd-field-grid">
                            <div class="dd-field-item">
                                <span class="dd-field-label">Nama Ayah Kandung</span>
                                <span class="dd-field-val">{{ $namaAyah }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Pekerjaan Ayah</span>
                                <span class="dd-field-val">{{ $pekerjaanAyah }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Nama Ibu Kandung</span>
                                <span class="dd-field-val">{{ $namaIbu }}</span>
                            </div>
                            <div class="dd-field-item">
                                <span class="dd-field-label">Pekerjaan Ibu</span>
                                <span class="dd-field-val">{{ $pekerjaanIbu }}</span>
                            </div>
                            <div class="dd-field-item is-full">
                                <span class="dd-field-label">Nomor WhatsApp / HP Aktif</span>
                                <span class="dd-field-val">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" style="color:#64748b;"
                                        aria-hidden="true">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                                    </svg>
                                    <span>{{ $noWaOrangTua }}</span>
                                </span>
                            </div>
                            <div class="dd-field-item is-full">
                                <span class="dd-field-label">Alamat Domisili Orang Tua / Wali</span>
                                <span class="dd-field-val">{{ $alamatOrangTua }}</span>
                            </div>
                        </div>

                        @if ($siswa)
                            <form method="POST" action="{{ route('siswa.profil.orang-tua.store') }}" class="dd-editor"
                                id="parentDataEditor" data-parent-editor data-confirm-dialog="konfirmasi-orang-tua-siswa"
                                @if (!$adaErrorOrangTua) hidden @endif>
                                @csrf
                                <div class="dd-editor-grid">
                                    <label>
                                        <span>Nama Ayah Kandung</span>
                                        <input name="nama_ayah" type="text" autocomplete="name" maxlength="150"
                                            value="{{ old('nama_ayah', $namaAyah !== '—' ? $namaAyah : '') }}">
                                    </label>
                                    <label>
                                        <span>Pekerjaan Ayah</span>
                                        <input name="pekerjaan_ayah" type="text" maxlength="100"
                                            value="{{ old('pekerjaan_ayah', $pekerjaanAyah !== '—' ? $pekerjaanAyah : '') }}">
                                    </label>
                                    <label>
                                        <span>Nama Ibu Kandung</span>
                                        <input name="nama_ibu" type="text" autocomplete="name" maxlength="150"
                                            value="{{ old('nama_ibu', $namaIbu !== '—' ? $namaIbu : '') }}">
                                    </label>
                                    <label>
                                        <span>Pekerjaan Ibu</span>
                                        <input name="pekerjaan_ibu" type="text" maxlength="100"
                                            value="{{ old('pekerjaan_ibu', $pekerjaanIbu !== '—' ? $pekerjaanIbu : '') }}">
                                    </label>
                                    <label>
                                        <span>Nomor WhatsApp / HP Aktif</span>
                                        <input name="no_whatsapp_orang_tua" type="tel" autocomplete="tel"
                                            maxlength="20" pattern="\+?[0-9\(\) \-]{7,19}"
                                            data-invalid-message="Masukkan nomor WhatsApp atau HP yang valid."
                                            value="{{ old('no_whatsapp_orang_tua', $noWaOrangTua !== '—' ? $noWaOrangTua : '') }}">
                                    </label>
                                    <label class="is-wide">
                                        <span>Alamat Domisili Orang Tua / Wali</span>
                                        <textarea name="alamat_orang_tua" rows="2" autocomplete="street-address" maxlength="500">{{ old('alamat_orang_tua', $alamatOrangTua !== '—' ? $alamatOrangTua : '') }}</textarea>
                                    </label>
                                </div>
                                <div class="dd-editor-actions">
                                    <button type="button" class="dd-btn-cancel" data-parent-edit-cancel>Batal</button>
                                    <button type="submit" class="dd-btn-submit">Ajukan Perubahan</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </section>
            </div>

            <div class="dd-col">
                <section class="dd-card" data-dd-section-panel="akademik" aria-labelledby="ddAcademicTitle">
                    <header class="dd-card-head">
                        <h2 id="ddAcademicTitle">Informasi Akademik &amp; Kelas</h2>
                    </header>
                    <div class="dd-card-body">
                        <div class="dd-list-rows">
                            <div class="dd-list-row">
                                <span class="dd-list-label">Kelas</span>
                                <span class="dd-list-val">{{ $kelasNama }}</span>
                            </div>
                            <div class="dd-list-row">
                                <span class="dd-list-label">Wali Kelas</span>
                                <span class="dd-list-val">{{ $waliKelasNama }}</span>
                            </div>
                            <div class="dd-list-row">
                                <span class="dd-list-label">Tahun Ajaran</span>
                                <span class="dd-list-val">{{ $tahunAjaranLabel }}</span>
                            </div>
                            <div class="dd-list-row">
                                <span class="dd-list-label">Tingkat Kehadiran</span>
                                <span class="dd-list-val" style="color:#1d4ed8;">{{ $persentaseKehadiran }}</span>
                            </div>
                        </div>

                        <div class="dd-presensi-banner">
                            <div class="dd-presensi-left">
                                <div class="dd-presensi-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <rect width="18" height="18" x="3" y="3" rx="2" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                </div>
                                <div class="dd-presensi-texts">
                                    <span class="dd-presensi-title">Rekapitulasi Presensi</span>
                                    <span class="dd-presensi-sub">Data otomatis tersinkron setiap hari</span>
                                </div>
                            </div>
                            <a href="{{ $absensiUrl }}" class="dd-presensi-link">
                                <span>Detail</span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </section>

                <section class="dd-card" data-dd-section-panel="berkas" aria-labelledby="ddBerkasTitle">
                    <header class="dd-card-head">
                        <h2 id="ddBerkasTitle">Kelengkapan Berkas Administrasi</h2>
                    </header>
                    <div class="dd-card-body">
                        <div class="dd-berkas-list">
                            @foreach ($jenisBerkas as $jenis)
                                <div class="dd-berkas-item">
                                    <span class="dd-berkas-name">{{ $jenis->label() }}</span>
                                    <span class="dd-berkas-format">
                                        {{ $berkasList->has($jenis->value) ? 'Tercatat' : 'Belum tercatat' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        @if ($siswa)
                            <form method="POST" action="{{ route('siswa.permohonan.store') }}" class="dd-form"
                                data-confirm-dialog="konfirmasi-permohonan-siswa">
                                @csrf
                                <label>
                                    <span>Keterangan Permohonan Pembaruan Data</span>
                                    <input type="text" name="keterangan" maxlength="1000" required
                                        data-required-message="Isi keterangan permohonan pembaruan data."
                                        value="{{ old('keterangan') }}" placeholder="Contoh: Perbaikan penulisan nama">
                                </label>
                                <button type="submit" class="dd-btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="17 8 12 3 7 8" />
                                        <line x1="12" y1="3" x2="12" y2="15" />
                                    </svg>
                                    <span>Kirim Permohonan</span>
                                </button>
                            </form>
                        @endif

                        @if ($permohonanTerbaru->isNotEmpty())
                            <h3 class="dd-presensi-title">Permohonan Terbaru</h3>
                            <ul class="dd-berkas-list">
                                @foreach ($permohonanTerbaru as $permohonan)
                                    <li class="dd-berkas-item">
                                        <span class="dd-berkas-name">
                                            {{ \Illuminate\Support\Str::limit($permohonan->keterangan, 75) }}
                                        </span>
                                        <span class="dd-berkas-format">{{ $permohonan->status->label() }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>
        </div>

        <aside class="dd-bottom-note" aria-label="Catatan layanan administrasi">
            <div class="dd-note-left">
                <div class="dd-note-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="16" x2="12" y2="12" />
                        <line x1="12" y1="8" x2="12.01" y2="8" />
                    </svg>
                </div>
                <div class="dd-note-text">
                    <strong>Catatan:</strong> Apabila terdapat ketidaksesuaian data kependudukan atau NISN, silakan
                    kirim permohonan melalui formulir di atas. Serahkan dokumen pendukung ke Tata Usaha MI Assaidiyyah.
                </div>
            </div>
            <a href="{{ url('/#kontak') }}" class="dd-note-link">
                <span>Kontak Tata Usaha</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>
        </aside>
    </section>

    @if ($siswa)
        @push('dialogs')
            <x-confirmation-dialog
                id="konfirmasi-orang-tua-siswa"
                class="confirmation-dialog--compact"
                title="Ajukan perubahan data orang tua?"
                message="Perubahan data orang tua atau wali akan dikirim ke pihak sekolah untuk diperiksa."
                confirm-label="Ajukan Perubahan"
            />
            <x-confirmation-dialog
                id="konfirmasi-permohonan-siswa"
                class="confirmation-dialog--compact"
                title="Kirim permohonan pembaruan data?"
                message="Permohonan pembaruan data akan dikirim ke pihak sekolah untuk diperiksa."
                confirm-label="Kirim Permohonan"
            />
        @endpush
    @endif

    @push('scripts')
        <script>
            (function() {
                const parentEditor = document.querySelector('[data-parent-editor]');
                const parentEditToggle = document.querySelector('[data-parent-edit-toggle]');
                const parentCancelBtn = parentEditor?.querySelector('[data-parent-edit-cancel]');

                if (parentEditor && parentEditToggle) {
                    parentEditToggle.addEventListener('click', function() {
                        const open = parentEditor.hidden;
                        parentEditor.hidden = !open;
                        parentEditToggle.setAttribute('aria-expanded', String(open));
                        parentEditToggle.textContent = open ? 'Tutup Form Edit' : 'Edit Data Orang Tua';
                    });
                }

                if (parentCancelBtn && parentEditor && parentEditToggle) {
                    parentCancelBtn.addEventListener('click', function() {
                        parentEditor.hidden = true;
                        parentEditToggle.setAttribute('aria-expanded', 'false');
                        parentEditToggle.textContent = 'Edit Data Orang Tua';
                    });
                }

                const root = document.querySelector('[data-siswa-data-diri]');
                if (!root) {
                    return;
                }

                const btns = Array.from(root.querySelectorAll('[data-dd-section-btn]'));
                const panels = Array.from(root.querySelectorAll('[data-dd-section-panel]'));
                const mobileMq = window.matchMedia('(max-width: 768px)');

                function syncGridVisibility() {
                    root.querySelectorAll('.dd-grid, .dd-col').forEach(function(wrapper) {
                        const visiblePanels = Array.from(wrapper.querySelectorAll('[data-dd-section-panel]'))
                            .filter(function(el) {
                                return el.style.display !== 'none';
                            });
                        wrapper.style.display = mobileMq.matches && visiblePanels.length === 0 ? 'none' : '';
                    });
                }

                function applySection(target) {
                    btns.forEach(function(btn) {
                        btn.classList.toggle('is-active', btn.getAttribute('data-dd-section-btn') === target);
                    });

                    if (!mobileMq.matches) {
                        panels.forEach(function(panel) {
                            panel.style.display = '';
                        });
                        syncGridVisibility();
                        return;
                    }

                    panels.forEach(function(panel) {
                        panel.style.display = panel.getAttribute('data-dd-section-panel') === target ? '' : 'none';
                    });
                    syncGridVisibility();
                }

                btns.forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        applySection(btn.getAttribute('data-dd-section-btn') || 'identitas');
                    });
                });

                if (mobileMq.addEventListener) {
                    mobileMq.addEventListener('change', function() {
                        const active = btns.find(function(b) {
                            return b.classList.contains('is-active');
                        });
                        applySection(active ? active.getAttribute('data-dd-section-btn') : 'identitas');
                    });
                }

                applySection(@js($bagianAwal));
            })();
        </script>
    @endpush
@endsection

@extends('siswa.layout')
@section('title', 'Tagihan Siswa')

@section('content')
    @php
        $siswa = $siswa ?? null;
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $opsiMetodePembayaran = $opsiMetodePembayaran ?? collect();
        $daftarTagihan = $daftarTagihan ?? collect();
        $ringkasan = $ringkasan ?? [];
        $filter = $filter ?? [];

        $isPaginator = $daftarTagihan instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $rombelAktif = $siswa?->keanggotaanRombel?->sortByDesc('id')->first()?->rombel;
        $kelasNama = $rombelAktif?->nama ?? '—';
        $namaSiswa = $siswa?->nama_lengkap ?? (auth()->user()?->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa'));
        $nisnSiswa = $siswa?->nisn ?? '—';

        $tagihanActionUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.index')
            ? route('siswa.tagihan.index')
            : url('/siswa/tagihan-spp');

        $selectedStatus = (string) ($filter['status'] ?? request('status', ''));
        $selectedTa = (string) ($filter['tahun_ajaran_id'] ?? request('tahun_ajaran_id', ''));
        $selectedJenis = (string) ($filter['jenis_tagihan_id'] ?? request('jenis_tagihan_id', ''));

        $statusOptions = [
            '' => 'Semua',
            'belum' => 'Belum Bayar',
            'menunggu' => 'Menunggu',
            'disetujui' => 'Lunas',
            'ditolak' => 'Ditolak',
        ];
    @endphp

    @push('styles')
        <style>
            .siswa-spp,
            .siswa-spp *,
            .siswa-spp *::before,
            .siswa-spp *::after {
                box-sizing: border-box;
            }

            .siswa-spp {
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

            .siswa-spp .spp-header h1 {
                margin: 0;
                font-size: 26px;
                font-weight: 700;
                line-height: 1.2;
                color: #0f172a;
            }

            .siswa-spp .spp-header p {
                margin: 5px 0 0;
                font-size: 14px;
                font-weight: 400;
                line-height: 1.45;
                color: #64748b;
            }

            .siswa-spp .spp-alert-status,
            .siswa-spp .spp-alert-error {
                margin-top: 12px;
                padding: 12px 16px;
                border-radius: 10px;
                font-size: 13.5px;
                line-height: 1.5;
            }

            .siswa-spp .spp-alert-status {
                border: 1px solid #bbf7d0;
                background: #f0fdf4;
                color: #166534;
            }

            .siswa-spp .spp-alert-error {
                border: 1px solid #fecaca;
                background: #fef2f2;
                color: #991b1b;
            }

            .siswa-spp .spp-alert-error ul {
                margin: 6px 0 0;
                padding-left: 18px;
            }

            .siswa-spp .spp-student-banner,
            .siswa-spp .spp-filter-card,
            .siswa-spp .spp-table-card {
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
                min-width: 0;
            }

            .siswa-spp .spp-student-banner {
                display: flex;
                align-items: center;
                gap: 16px;
                padding: 18px 20px;
            }

            .siswa-spp .spp-student-avatar {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 44px;
                height: 44px;
                flex-shrink: 0;
                border-radius: 12px;
                background: #eff6ff;
                color: #1d4ed8;
            }

            .siswa-spp .spp-student-fields {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px 20px;
                flex: 1 1 auto;
                min-width: 0;
            }

            .siswa-spp .spp-banner-field {
                display: flex;
                flex-direction: column;
                gap: 3px;
                min-width: 0;
            }

            .siswa-spp .spp-banner-key {
                font-size: 12.5px;
                font-weight: 600;
                color: #64748b;
            }

            .siswa-spp .spp-banner-val {
                font-size: 14.5px;
                font-weight: 700;
                color: #0f172a;
                overflow-wrap: anywhere;
            }

            .siswa-spp .spp-summary-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
                width: 100%;
            }

            .siswa-spp .spp-summary-box {
                display: flex;
                flex-direction: column;
                gap: 6px;
                min-width: 0;
                padding: 18px 20px;
                border: 1px solid #e2e8f0;
                border-radius: 14px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            }

            .siswa-spp .spp-sum-label {
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1.3;
                color: #64748b;
                text-transform: uppercase;
            }

            .siswa-spp .spp-sum-amount {
                font-size: 22px;
                font-weight: 700;
                line-height: 1.2;
                color: #0f172a;
                overflow-wrap: anywhere;
            }

            .siswa-spp .spp-sum-amount.is-paid {
                color: #047857;
            }

            .siswa-spp .spp-sum-amount.is-unpaid {
                color: #b45309;
            }

            .siswa-spp .spp-filter-card {
                display: flex;
                flex-direction: column;
                gap: 14px;
                padding: 16px 20px;
            }

            .siswa-spp .spp-filter-top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
            }

            .siswa-spp .spp-filter-heading {
                font-size: 13px;
                font-weight: 700;
                color: #334155;
            }

            .siswa-spp .spp-filter-reset {
                font-size: 12.5px;
                font-weight: 600;
                color: #059669;
                text-decoration: none;
                white-space: nowrap;
            }

            .siswa-spp .spp-filter-reset:hover {
                text-decoration: underline;
            }

            .siswa-spp .spp-filter-row {
                display: flex;
                flex-direction: column;
                gap: 6px;
                min-width: 0;
            }

            .siswa-spp .spp-filter-caption {
                font-size: 12px;
                font-weight: 600;
                color: #64748b;
            }

            .siswa-spp .spp-select-wrapper {
                position: relative;
                display: flex;
                align-items: center;
                width: 100%;
                max-width: 320px;
            }

            .siswa-spp .spp-select-input {
                width: 100%;
                appearance: none;
                min-height: 38px;
                padding: 8px 36px 8px 12px;
                border: 1px solid #cbd5e1 !important;
                border-radius: 10px;
                background-color: #ffffff !important;
                color: #0f172a !important;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.35;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            .siswa-spp .spp-select-input:focus {
                outline: 2px solid rgba(5, 150, 105, 0.25);
                border-color: #059669 !important;
            }

            .siswa-spp .spp-select-input.is-active {
                background-color: #ecfdf5 !important;
                border-color: #059669 !important;
                color: #047857 !important;
            }

            .siswa-spp .spp-select-icon {
                pointer-events: none;
                position: absolute;
                right: 12px;
                display: inline-flex;
                color: #64748b;
            }

            .siswa-spp .spp-select-input.is-active+.spp-select-icon {
                color: #047857;
            }

            .siswa-spp .spp-chip-strip {
                display: flex;
                align-items: center;
                gap: 8px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
                padding-bottom: 2px;
            }

            .siswa-spp .spp-chip-strip::-webkit-scrollbar {
                display: none;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-height: 38px;
                padding: 7px 14px;
                border: 1px solid #cbd5e1 !important;
                border-radius: 999px !important;
                background-color: #ffffff !important;
                color: #334155 !important;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.25;
                white-space: nowrap;
                flex-shrink: 0;
                cursor: pointer;
                box-shadow: none !important;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip:hover {
                background-color: #f8fafc !important;
                border-color: #94a3b8 !important;
                color: #0f172a !important;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active {
                background-color: #059669 !important;
                border-color: #059669 !important;
                color: #ffffff !important;
                box-shadow: 0 1px 2px rgba(5, 150, 105, 0.25) !important;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active:hover {
                background-color: #047857 !important;
                border-color: #047857 !important;
                color: #ffffff !important;
            }

            .siswa-spp .spp-table-card {
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }

            .siswa-spp .spp-table-head {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 10px 16px;
                padding: 16px 22px;
                background: #f8fafc;
                border-bottom: 1px solid #e2e8f0;
            }

            .siswa-spp .spp-table-head h2 {
                margin: 0;
                font-size: 17px;
                font-weight: 700;
                line-height: 1.3;
                color: #0f172a;
            }

            .siswa-spp .spp-table-head p {
                margin: 3px 0 0;
                font-size: 13px;
                color: #64748b;
            }

            .siswa-spp .spp-table-wrap {
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .siswa-spp .spp-table {
                width: 100%;
                min-width: 780px;
                border-collapse: collapse;
                text-align: left;
            }

            .siswa-spp .spp-table th {
                padding: 12px 16px;
                border-bottom: 1px solid #e2e8f0;
                background: #f8fafc;
                font-size: 12px;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1.35;
                color: #64748b;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .siswa-spp .spp-table td {
                padding: 13px 16px;
                border-bottom: 1px solid #e2e8f0;
                font-size: 14px;
                font-weight: 500;
                line-height: 1.45;
                color: #0f172a;
                vertical-align: top;
            }

            .siswa-spp .spp-table tbody tr:last-child td {
                border-bottom: 0;
            }

            .siswa-spp .spp-table tbody tr:hover td {
                background: #f8fafc;
            }

            .siswa-spp .spp-item-title {
                font-weight: 700;
                color: #0f172a;
            }

            .siswa-spp .spp-item-sub {
                display: block;
                margin-top: 2px;
                font-size: 12.5px;
                color: #64748b;
            }

            .siswa-spp .spp-badge {
                display: inline-flex;
                align-items: center;
                padding: 4px 10px;
                border-radius: 999px;
                font-size: 12.5px;
                font-weight: 600;
                line-height: 1.25;
                white-space: nowrap;
            }

            .siswa-spp .spp-badge.is-paid {
                background: #ecfdf5;
                color: #047857;
            }

            .siswa-spp .spp-badge.is-pending {
                background: #fffbeb;
                color: #b45309;
            }

            .siswa-spp .spp-badge.is-rejected {
                background: #fef2f2;
                color: #b91c1c;
            }

            .siswa-spp .spp-badge.is-unpaid {
                background: #f1f5f9;
                color: #334155;
            }

            .siswa-spp .spp-reject-note {
                display: block;
                margin-top: 6px;
                max-width: 260px;
                font-size: 12.5px;
                color: #b91c1c;
            }

            .siswa-spp .spp-pay-form {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
                min-width: 280px;
            }

            .siswa-spp .spp-pay-form input[type="number"],
            .siswa-spp .spp-pay-form select {
                padding: 7px 10px;
                border: 1px solid #cbd5e1;
                border-radius: 8px;
                background: #ffffff;
                color: #0f172a;
                font-size: 13px;
            }

            .siswa-spp .spp-pay-form input[type="number"] {
                width: 118px;
            }

            .siswa-spp .spp-pay-form input[type="file"] {
                max-width: 190px;
                font-size: 12.5px;
                color: #475569;
            }

            .siswa-spp .spp-btn-pay {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 7px 14px;
                border: 0;
                border-radius: 8px;
                background: #059669;
                color: #ffffff;
                font-size: 13px;
                font-weight: 600;
                white-space: nowrap;
                cursor: pointer;
                transition: background-color 0.15s ease;
            }

            .siswa-spp .spp-btn-pay:hover {
                background: #047857;
            }

            .siswa-spp .spp-paid-summary {
                font-size: 13px;
                font-weight: 600;
                color: #475569;
                white-space: nowrap;
            }

            .siswa-spp .spp-empty {
                padding: 36px 20px;
                text-align: center;
                font-size: 14px;
                font-weight: 600;
                color: #64748b;
            }

            .siswa-spp .spp-pagination {
                padding: 12px 20px;
                border-top: 1px solid #e2e8f0;
                background: #f8fafc;
            }

            @media (max-width: 768px) {

                .siswa-spp .spp-summary-grid,
                .siswa-spp .spp-student-fields {
                    grid-template-columns: 1fr;
                }

                .siswa-spp .spp-student-banner {
                    flex-direction: column;
                    align-items: flex-start;
                }

                .siswa-spp .spp-select-wrapper {
                    max-width: none;
                }
            }

            @media (max-width: 640px) {
                .siswa-spp {
                    gap: 16px;
                }

                .siswa-spp .spp-header h1 {
                    font-size: 22px;
                }

                .siswa-spp .spp-sum-amount {
                    font-size: 20px;
                }

                .siswa-spp .spp-student-banner,
                .siswa-spp .spp-summary-box,
                .siswa-spp .spp-filter-card,
                .siswa-spp .spp-table-head {
                    padding: 16px;
                }

                .siswa-spp .spp-table th,
                .siswa-spp .spp-table td {
                    padding: 11px 14px;
                }

                .siswa-spp .spp-pay-form {
                    flex-direction: column;
                    align-items: stretch;
                    min-width: 220px;
                }

                .siswa-spp .spp-pay-form input[type="number"],
                .siswa-spp .spp-pay-form select,
                .siswa-spp .spp-pay-form input[type="file"],
                .siswa-spp .spp-btn-pay {
                    width: 100%;
                    max-width: none;
                }
            }

            @media (max-width: 400px) {
                .siswa-spp .spp-header h1 {
                    font-size: 20px;
                }

                .siswa-spp .spp-sum-amount {
                    font-size: 18px;
                }
            }
        </style>
    @endpush

    <section class="siswa-spp" aria-labelledby="sppPageTitle">
        <header class="spp-header">
            <h1 id="sppPageTitle">Tagihan</h1>
            <p>Informasi seluruh tagihan dan pengajuan bukti pembayaran siswa</p>

            @if (session('status'))
                <div class="spp-alert-status" role="status">
                    <strong>{{ session('status') }}</strong>
                </div>
            @endif

            @if ($errors->any())
                <div class="spp-alert-error" role="alert">
                    <strong>Pengajuan pembayaran gagal:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </header>

        <section class="spp-student-banner" aria-label="Profil ringkas siswa">
            <div class="spp-student-avatar" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="18" height="18" x="3" y="3" rx="2" />
                    <circle cx="12" cy="10" r="3" />
                    <path d="M7 21v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2" />
                </svg>
            </div>
            <div class="spp-student-fields">
                <div class="spp-banner-field">
                    <span class="spp-banner-key">Nama Siswa</span>
                    <span class="spp-banner-val">{{ $namaSiswa }}</span>
                </div>
                <div class="spp-banner-field">
                    <span class="spp-banner-key">Nomor Induk (NISN)</span>
                    <span class="spp-banner-val">{{ $nisnSiswa }}</span>
                </div>
                <div class="spp-banner-field">
                    <span class="spp-banner-key">Kelas</span>
                    <span class="spp-banner-val">{{ $kelasNama }}</span>
                </div>
            </div>
        </section>

        <section class="spp-summary-grid" aria-label="Ringkasan kewajiban keuangan">
            <div class="spp-summary-box">
                <span class="spp-sum-label">TOTAL KEWAJIBAN AKTIF</span>
                <span class="spp-sum-amount">Rp
                    {{ number_format((float) ($ringkasan['total_kewajiban'] ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="spp-summary-box">
                <span class="spp-sum-label">TERBAYAR / TERVERIFIKASI</span>
                <span class="spp-sum-amount is-paid">Rp
                    {{ number_format((float) ($ringkasan['terbayar'] ?? 0), 0, ',', '.') }}</span>
            </div>
            <div class="spp-summary-box">
                <span class="spp-sum-label">SISA TUNGGAKAN</span>
                <span class="spp-sum-amount is-unpaid">Rp
                    {{ number_format((float) ($ringkasan['sisa_tunggakan'] ?? 0), 0, ',', '.') }}</span>
            </div>
        </section>

        <form method="GET" action="{{ $tagihanActionUrl }}" class="spp-filter-card" data-spp-filter-form
            aria-label="Filter daftar tagihan">
            <input type="hidden" name="status" value="{{ $selectedStatus }}" data-filter-input="status">
            <input type="hidden" name="jenis_tagihan_id" value="{{ $selectedJenis }}"
                data-filter-input="jenis_tagihan_id">

            <div class="spp-filter-top">
                <span class="spp-filter-heading">Filter Tagihan</span>
                @if ($selectedStatus !== '' || $selectedTa !== '' || $selectedJenis !== '')
                    <a href="{{ $tagihanActionUrl }}" class="spp-filter-reset">Reset</a>
                @endif
            </div>

            <div class="spp-filter-row">
                <span class="spp-filter-caption">Status Pembayaran</span>
                <div class="spp-chip-strip" role="group" aria-label="Filter status pembayaran">
                    @foreach ($statusOptions as $val => $label)
                        @php $isActive = $selectedStatus === $val; @endphp
                        <button type="button" class="spp-filter-chip @if ($isActive) is-active @endif"
                            aria-pressed="{{ $isActive ? 'true' : 'false' }}" data-chip-group="status"
                            data-chip-value="{{ $val }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            @if ($daftarJenisTagihan->isNotEmpty())
                <div class="spp-filter-row">
                    <span class="spp-filter-caption">Jenis Tagihan</span>
                    <div class="spp-chip-strip" role="group" aria-label="Filter jenis tagihan">
                        @php $isAllJenis = $selectedJenis === ''; @endphp
                        <button type="button" class="spp-filter-chip @if ($isAllJenis) is-active @endif"
                            aria-pressed="{{ $isAllJenis ? 'true' : 'false' }}" data-chip-group="jenis_tagihan_id"
                            data-chip-value="">
                            Semua Jenis
                        </button>
                        @foreach ($daftarJenisTagihan as $jenis)
                            @php $isJenisActive = $selectedJenis === (string) $jenis->id; @endphp
                            <button type="button"
                                class="spp-filter-chip @if ($isJenisActive) is-active @endif"
                                aria-pressed="{{ $isJenisActive ? 'true' : 'false' }}" data-chip-group="jenis_tagihan_id"
                                data-chip-value="{{ $jenis->id }}">
                                {{ $jenis->nama }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($daftarTahunAjaran->isNotEmpty())
                <div class="spp-filter-row">
                    <label class="spp-filter-caption" for="filterTahunAjaran">Periode Akademik</label>
                    <div class="spp-select-wrapper">
                        <select id="filterTahunAjaran" name="tahun_ajaran_id"
                            class="spp-select-input @if ($selectedTa !== '') is-active @endif"
                            data-select-filter="tahun_ajaran_id">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach ($daftarTahunAjaran as $ta)
                                <option value="{{ $ta->id }}" @selected($selectedTa === (string) $ta->id)>
                                    {{ $ta->kode }}
                                </option>
                            @endforeach
                        </select>
                        <span class="spp-select-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </span>
                    </div>
                </div>
            @endif
        </form>

        <section id="daftar-tagihan" class="spp-table-card" aria-labelledby="sppTableTitle">
            <header class="spp-table-head">
                <div>
                    <h2 id="sppTableTitle">Daftar Tagihan &amp; Pembayaran</h2>
                    <p>Kelola kewajiban administrasi dan unggah bukti transfer/pembayaran</p>
                </div>
            </header>

            <div class="spp-table-wrap">
                <table class="spp-table">
                    <thead>
                        <tr>
                            <th>JENIS TAGIHAN</th>
                            <th>NOMINAL</th>
                            <th>JATUH TEMPO</th>
                            <th>STATUS</th>
                            <th>AJUKAN PEMBAYARAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTagihan as $tagihan)
                            @php
                                $pembayaran =
                                    $tagihan->pembayaran instanceof \Illuminate\Support\Collection
                                        ? $tagihan->pembayaran->sortByDesc('id')->first()
                                        : $tagihan->pembayaran;
                                $statusBayar = $pembayaran?->status_verifikasi?->value;
                                $ajukanUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.ajukan-pembayaran')
                                    ? route('siswa.tagihan.ajukan-pembayaran', $tagihan)
                                    : url("/siswa/tagihan-spp/{$tagihan->id}/ajukan-pembayaran");
                            @endphp
                            <tr>
                                <td>
                                    <span class="spp-item-title">{{ $tagihan->jenisTagihan?->nama ?? '—' }}</span>
                                    @if ($tagihan->periode_bulan)
                                        <span
                                            class="spp-item-sub">{{ $tagihan->periode_bulan->translatedFormat('F Y') }}</span>
                                    @endif
                                </td>
                                <td style="font-weight: 700; white-space: nowrap;">
                                    Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}
                                </td>
                                <td style="color: #475569; white-space: nowrap;">
                                    {{ $tagihan->jatuh_tempo?->format('d/m/Y') ?? '—' }}
                                </td>
                                <td style="white-space: nowrap;">
                                    @if ($statusBayar === 'disetujui')
                                        <span class="spp-badge is-paid">Disetujui / Lunas</span>
                                    @elseif ($statusBayar === 'menunggu')
                                        <span class="spp-badge is-pending">Menunggu Verifikasi</span>
                                    @elseif ($statusBayar === 'ditolak')
                                        <span class="spp-badge is-rejected">Ditolak</span>
                                        @if ($pembayaran?->alasan_penolakan)
                                            <span class="spp-reject-note">{{ $pembayaran->alasan_penolakan }}</span>
                                        @endif
                                    @else
                                        <span class="spp-badge is-unpaid">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!$pembayaran || $statusBayar === 'ditolak')
                                        <form method="POST" action="{{ $ajukanUrl }}" enctype="multipart/form-data"
                                            class="spp-pay-form">
                                            @csrf
                                            <input type="number" name="nominal" min="1" step="1"
                                                value="{{ (float) $tagihan->nominal }}" required
                                                aria-label="Nominal bayar">
                                            <select name="metode_pembayaran_id" required aria-label="Metode pembayaran">
                                                @foreach ($opsiMetodePembayaran as $metode)
                                                    <option value="{{ $metode->id }}">{{ $metode->label }}</option>
                                                @endforeach
                                            </select>
                                            <input type="file" name="bukti_berkas" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                                aria-label="Bukti transfer">
                                            <button type="submit" class="spp-btn-pay">Ajukan</button>
                                        </form>
                                    @else
                                        <span class="spp-paid-summary">
                                            {{ $pembayaran->metodePembayaran?->label ?? '—' }}
                                            &bull; Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="spp-empty">
                                    Belum ada tagihan yang tercatat untuk akun siswa ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($isPaginator && $daftarTagihan->hasPages())
                <div class="spp-pagination">
                    {{ $daftarTagihan->links() }}
                </div>
            @endif
        </section>
    </section>

    @push('scripts')
        <script>
            (function() {
                const form = document.querySelector('[data-spp-filter-form]');
                if (!form) {
                    return;
                }

                function submitFilterForm() {
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                }

                form.querySelectorAll('[data-chip-group]').forEach(function(btn) {
                    btn.addEventListener('click', function() {
                        const group = btn.getAttribute('data-chip-group');
                        const value = btn.getAttribute('data-chip-value') ?? '';
                        const hiddenInput = form.querySelector('[data-filter-input="' + group + '"]');

                        if (hiddenInput) {
                            hiddenInput.value = value;
                        }

                        form.querySelectorAll('[data-chip-group="' + group + '"]').forEach(function(peer) {
                            const active = peer === btn;
                            peer.classList.toggle('is-active', active);
                            peer.setAttribute('aria-pressed', active ? 'true' : 'false');
                        });

                        submitFilterForm();
                    });
                });

                form.querySelectorAll('[data-select-filter]').forEach(function(selectEl) {
                    selectEl.addEventListener('change', function() {
                        selectEl.classList.toggle('is-active', selectEl.value !== '');
                        submitFilterForm();
                    });
                });
            })();
        </script>
    @endpush
@endsection

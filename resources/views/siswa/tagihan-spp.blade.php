@extends('siswa.layout')
@section('title', 'Tagihan Siswa')

@section('content')
    @php
        $siswa = $siswa ?? null;
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $daftarTagihan = $daftarTagihan ?? collect();
        $ringkasan = $ringkasan ?? [];
        $filter = $filter ?? [];

        $parameterDaftar = request()->only(['status', 'jenis_tagihan_id', 'tahun_ajaran_id', 'page']);
        $isPaginator = $daftarTagihan instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $keanggotaan = $siswa?->keanggotaanRombel?->sortByDesc('id');
        $rombelAktif = ($keanggotaan?->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)
            ?? $keanggotaan?->first())?->rombel;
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
            'belum' => 'Belum Dibayar',
            'menunggu' => 'Menunggu Verifikasi',
            'disetujui' => 'Lunas',
            'ditolak' => 'Ditolak',
        ];
    @endphp

    @push('styles')
        @vite('resources/css/siswa/tagihan-spp.css')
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
            .siswa-spp .spp-filter-card {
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
                font-weight: 700;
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
                font-weight: 700;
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
                --spp-active-bg: #2168c6;
                --spp-active-hover-bg: #1959ad;
                --spp-active-shadow: rgba(33, 104, 198, 0.25);
                background-color: var(--spp-active-bg) !important;
                border-color: var(--spp-active-bg) !important;
                color: #ffffff !important;
                box-shadow: 0 1px 2px var(--spp-active-shadow) !important;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active:hover {
                background-color: var(--spp-active-hover-bg) !important;
                border-color: var(--spp-active-hover-bg) !important;
                color: #ffffff !important;
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active[data-chip-group="status"][data-chip-value="belum"] {
                --spp-active-bg: #64748b;
                --spp-active-hover-bg: #475569;
                --spp-active-shadow: rgba(71, 85, 105, 0.25);
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active[data-chip-group="status"][data-chip-value="menunggu"] {
                --spp-active-bg: #d97706;
                --spp-active-hover-bg: #b45309;
                --spp-active-shadow: rgba(217, 119, 6, 0.25);
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active[data-chip-group="status"][data-chip-value="disetujui"] {
                --spp-active-bg: #059669;
                --spp-active-hover-bg: #047857;
                --spp-active-shadow: rgba(5, 150, 105, 0.25);
            }

            .siswa-spp .spp-chip-strip .spp-filter-chip.is-active[data-chip-group="status"][data-chip-value="ditolak"] {
                --spp-active-bg: #dc2626;
                --spp-active-hover-bg: #b91c1c;
                --spp-active-shadow: rgba(220, 38, 38, 0.25);
            }

            @media (width < 900px), (1024px <= width < 1200px) {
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

                .siswa-spp .spp-summary-grid {
                    grid-template-columns: 1fr;
                    gap: 10px;
                }

                .siswa-spp .spp-chip-strip {
                    flex-wrap: wrap;
                    overflow: visible;
                }

                .siswa-spp .spp-chip-strip .spp-filter-chip,
                .siswa-spp .spp-select-input {
                    min-height: 44px;
                }

                .siswa-spp .spp-select-input {
                    font-size: 16px;
                }

                .siswa-spp .spp-student-banner,
                .siswa-spp .spp-summary-box,
                .siswa-spp .spp-filter-card {
                    padding: 16px;
                }
            }

            @media (max-width: 400px) {
                .siswa-spp .spp-header h1 {
                    font-size: 20px;
                }

                .siswa-spp .spp-sum-amount {
                    font-size: 18px;
                }

                .siswa-spp .tagihan-list header form {
                    width: 100%;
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

        <section id="daftar-tagihan" class="tagihan-card tagihan-list" aria-labelledby="sppTableTitle">
            <header>
                <div>
                    <h2 id="sppTableTitle">Daftar Tagihan</h2>
                    <p>Menampilkan tagihan terbaru</p>
                </div>

                <form method="GET" action="{{ $tagihanActionUrl }}#daftar-tagihan">
                    <input type="hidden" name="jenis_tagihan_id" value="{{ $selectedJenis }}">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $selectedTa }}">
                    <div class="spp-select-wrapper">
                        <select name="status" class="spp-select-input" aria-label="Status pembayaran"
                            data-select-filter="status">
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($selectedStatus === $value)>
                                    {{ $value === '' ? 'Semua Status' : $label }}
                                </option>
                            @endforeach
                        </select>
                        <span class="spp-select-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </span>
                    </div>
                    <noscript><button type="submit" class="tagihan-button">Terapkan</button></noscript>
                </form>
            </header>

            <div class="tagihan-table-scroll" role="region" aria-labelledby="sppTableTitle" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Periode<br>Tagihan</th>
                            <th scope="col">Jenis Tagihan</th>
                            <th scope="col">Nominal</th>
                            <th scope="col">Jatuh Tempo</th>
                            <th scope="col">Status Pembayaran</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTagihan as $tagihan)
                            @php
                                $statusBayar = $tagihan->pembayaranTerakhir?->status_verifikasi?->value ?? 'belum';
                                $bolehBayar = in_array($statusBayar, ['belum', 'ditolak'], true);
                            @endphp
                            <tr>
                                <th scope="row">
                                    {{ $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? $tagihan->tahunAjaran?->kode ?? '–' }}
                                </th>
                                <td data-label="Jenis Tagihan">{{ $tagihan->jenisTagihan?->nama ?? '–' }}</td>
                                <td class="tagihan-table-amount" data-label="Nominal">
                                    Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}
                                </td>
                                <td data-label="Jatuh Tempo">{{ $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '–' }}</td>
                                <td data-label="Status"><span class="tagihan-badge" data-status="{{ $statusBayar }}">{{ $statusOptions[$statusBayar] }}</span></td>
                                <td>
                                    <a href="{{ route('siswa.tagihan.show', ['tagihan' => $tagihan] + $parameterDaftar) }}"
                                        @class(['tagihan-button', 'tagihan-button-primary' => $bolehBayar])>
                                        {{ $bolehBayar ? 'Bayar' : 'Lihat Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="tagihan-empty">
                                    {{ $selectedStatus !== '' || $selectedTa !== '' || $selectedJenis !== ''
                                        ? 'Tidak ada tagihan yang cocok dengan filter.'
                                        : 'Belum ada tagihan yang tercatat untuk akun siswa ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($isPaginator)
                <footer>
                    <nav class="tagihan-pagination" aria-label="Halaman daftar tagihan">
                        @if ($daftarTagihan->onFirstPage())
                            <button type="button" disabled>Sebelumnya</button>
                        @else
                            <a rel="prev" href="{{ $daftarTagihan->previousPageUrl() }}#daftar-tagihan">Sebelumnya</a>
                        @endif

                        <span aria-current="page">{{ $daftarTagihan->currentPage() }}</span>

                        @if ($daftarTagihan->hasMorePages())
                            <a rel="next" href="{{ $daftarTagihan->nextPageUrl() }}#daftar-tagihan">Berikutnya</a>
                        @else
                            <button type="button" disabled>Berikutnya</button>
                        @endif
                    </nav>
                </footer>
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

                function submitFilterForm(form) {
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

                        submitFilterForm(form);
                    });
                });

                document.querySelectorAll('[data-select-filter]').forEach(function(selectEl) {
                    selectEl.addEventListener('change', function() {
                        submitFilterForm(selectEl.form);
                    });
                });
            })();
        </script>
    @endpush
@endsection

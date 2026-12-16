@extends('siswa.layout')
@section('title', 'Tagihan Siswa')

@section('content')
    @php
        $siswa = $siswa ?? null;
        $daftarTagihan = $daftarTagihan ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $ringkasan = $ringkasan ?? [];
        $filter = $filter ?? [];

        $parameterDaftar = request()->only(['status', 'jenis_tagihan_id', 'tahun_ajaran_id', 'page']);
        $isPaginator = $daftarTagihan instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $keanggotaan = $siswa?->keanggotaanRombel?->sortByDesc('id');
        $rombelAktif = (
            $keanggotaan?->first(fn($anggota) => $anggota->rombel?->tahunAjaran?->aktif) ?? $keanggotaan?->first()
        )?->rombel;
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
            '' => 'Semua Status',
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
                font-size: 14px;
                line-height: 1.55;
                color: #263b53;
            }

            .siswa-spp .spp-header h1 {
                margin: 0;
                font-size: clamp(22px, 2.2vw, 26px);
                font-weight: 700;
                line-height: 1.25;
                letter-spacing: -.35px;
                color: #173b66;
            }

            .siswa-spp .spp-header p {
                margin: 5px 0 0;
                font-size: 13px;
                font-weight: 400;
                line-height: 1.5;
                color: #60758d;
            }

            .siswa-spp .spp-alert-status,
            .siswa-spp .spp-alert-error {
                margin-top: 12px;
                padding: 12px 15px;
                border-radius: 9px;
                font-size: 14px;
                line-height: 1.5;
            }

            .siswa-spp .spp-alert-status {
                border: 1px solid #a7f3d0;
                background: #ecfdf5;
                color: #065f46;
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

            .siswa-spp .spp-student-banner {
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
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
                border-radius: 8px;
                background: #eaf2ff;
                color: #206bc7;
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
                font-size: 12px;
                font-weight: 600;
                color: #60758d;
            }

            .siswa-spp .spp-banner-val {
                font-size: 14px;
                font-weight: 700;
                color: #173b66;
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
                padding: 16px 18px;
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #ffffff;
                box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            }

            .siswa-spp .spp-sum-label {
                font-size: 11.5px;
                font-weight: 700;
                letter-spacing: 0.04em;
                line-height: 1.3;
                color: #60758d;
                text-transform: uppercase;
            }

            .siswa-spp .spp-sum-amount {
                font-size: 22px;
                font-weight: 700;
                line-height: 1.2;
                color: #173b66;
                overflow-wrap: anywhere;
            }

            .siswa-spp .spp-sum-amount.is-paid {
                color: #047857;
            }

            .siswa-spp .spp-sum-amount.is-unpaid {
                color: #b45309;
            }

            .siswa-spp .spp-table-filters {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                width: min(100%, 372px);
            }

            .siswa-spp .spp-select-wrapper {
                position: relative;
                display: flex;
                align-items: center;
            }

            .siswa-spp .spp-select-input {
                width: 100%;
                appearance: none;
                min-height: 38px;
                padding: 8px 36px 8px 12px;
                border: 1px solid #cfdbe8 !important;
                border-radius: 8px !important;
                background-color: #ffffff !important;
                color: #263b53 !important;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.35;
                cursor: pointer;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
            }

            .siswa-spp .spp-select-input:focus {
                outline: none;
                border-color: #206bc7 !important;
                box-shadow: 0 0 0 3px rgb(32 107 199 / 12%);
            }

            .siswa-spp .spp-select-icon {
                pointer-events: none;
                position: absolute;
                right: 12px;
                display: inline-flex;
                color: #60758d;
            }

            @media (width < 900px),
            (1024px <=width < 1200px) {
                .siswa-spp .spp-student-fields {
                    grid-template-columns: 1fr;
                }

                .siswa-spp .spp-student-banner {
                    flex-direction: column;
                    align-items: flex-start;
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

                .siswa-spp .spp-table-filters {
                    grid-template-columns: 1fr;
                    width: 100%;
                }

                .siswa-spp .spp-select-input {
                    min-height: 44px;
                    font-size: 16px;
                }

                .siswa-spp .spp-student-banner,
                .siswa-spp .spp-summary-box {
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

        <section id="daftar-tagihan" class="tagihan-card tagihan-list" aria-labelledby="sppTableTitle">
            <header>
                <div>
                    <h2 id="sppTableTitle">Daftar Tagihan</h2>
                    <p>Menampilkan tagihan terbaru &middot; Periode:
                        {{ $rombelAktif?->tahunAjaran?->kode ?? 'Semua Periode' }}</p>
                </div>

                <form method="GET" action="{{ $tagihanActionUrl }}#daftar-tagihan" class="spp-table-filters"
                    aria-label="Filter daftar tagihan">
                    <input type="hidden" name="tahun_ajaran_id" value="{{ $selectedTa }}">
                    <div class="spp-select-wrapper">
                        <select name="jenis_tagihan_id" class="spp-select-input" aria-label="Jenis tagihan"
                            data-select-filter="jenis_tagihan_id">
                            <option value="">Semua Jenis</option>
                            @foreach ($daftarJenisTagihan as $jenis)
                                <option value="{{ $jenis->id }}" @selected($selectedJenis === (string) $jenis->id)>
                                    {{ $jenis->namaTampil() }}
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
                    <div class="spp-select-wrapper">
                        <select name="status" class="spp-select-input" aria-label="Status pembayaran"
                            data-select-filter="status">
                            @foreach ($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($selectedStatus === $value)>
                                    {{ $label }}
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
                            <th scope="col">Periode Tagihan</th>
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
                                    {{ $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? ($tagihan->tahunAjaran?->kode ?? '–') }}
                                </th>
                                <td data-label="Jenis Tagihan">{{ $tagihan->jenisTagihan?->namaTampil() ?? '–' }}</td>
                                <td class="tagihan-table-amount" data-label="Nominal">
                                    Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}
                                </td>
                                <td data-label="Jatuh Tempo">
                                    {{ $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '–' }}</td>
                                <td data-label="Status"><span class="tagihan-badge"
                                        data-status="{{ $statusBayar }}">{{ $statusOptions[$statusBayar] }}</span></td>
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
                            <a rel="prev"
                                href="{{ $daftarTagihan->previousPageUrl() }}#daftar-tagihan">Sebelumnya</a>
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
            document.querySelectorAll('#daftar-tagihan [data-select-filter]').forEach((select) => {
                select.addEventListener('change', () => select.form.requestSubmit());
            });
        </script>
    @endpush
@endsection

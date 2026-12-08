@extends('wali-kelas.layout')
@section('title', 'Keuangan & Tagihan Kelas')

@section('content')
    @php
        $daftarSiswa = $daftarSiswa ?? collect();
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $pegawai = $pegawai ?? auth()->user()?->pegawai;
        $rombelDiampu = $rombelDiampu ?? ($rombel ?? null);
        $rombelNama = $rombelDiampu?->nama ?? ($rombelLabel ?? '-');
        $taAktif = $daftarTahunAjaran->firstWhere('aktif', true);

        $statistik = $statistik ?? [];
        $totalSiswa = $statistik['total_siswa'] ?? ($isPaginator ? $daftarSiswa->total() : $daftarSiswa->count());
        $totalLunas = $statistik['lunas'] ?? 0;
        $totalMenunggak = $statistik['menunggak'] ?? 0;

        $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
            ? route('wali_kelas.keuangan.index')
            : url('/wali-kelas/keuangan-spp');
    @endphp

    <style>
        .wali-keuangan-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .wali-keuangan-page .wali-page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .wali-keuangan-page .wali-page-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-keuangan-page .wali-page-head p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .wali-keuangan-page .wali-ta-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .wali-keuangan-page .wali-ta-badge i {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #2563eb;
        }

        .wali-keuangan-page .wali-stat-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .wali-keuangan-page .wali-stat-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .wali-keuangan-page .wali-stat-ico {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            flex-shrink: 0;
        }

        .wali-keuangan-page .wali-stat-ico.is-green {
            background: #ecfdf5;
            color: #059669;
        }

        .wali-keuangan-page .wali-stat-ico.is-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .wali-keuangan-page .wali-stat-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .wali-keuangan-page .wali-stat-text span {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .wali-keuangan-page .wali-stat-text strong {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .wali-keuangan-page .wali-panel {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .wali-keuangan-page .wali-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-keuangan-page .wali-panel-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-keuangan-page .wali-panel-body {
            padding: 18px 20px;
        }

        .wali-keuangan-page .wali-filter-form {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr) minmax(0, 1fr) auto auto;
            gap: 10px;
            align-items: end;
        }

        .wali-keuangan-page .wali-filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 0;
        }

        .wali-keuangan-page .wali-filter-group>span {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #475569;
        }

        .wali-keuangan-page .wali-field {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .wali-keuangan-page .wali-field svg {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
        }

        .wali-keuangan-page .wali-field input,
        .wali-keuangan-page .wali-field select {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
        }

        .wali-keuangan-page .wali-field input:focus,
        .wali-keuangan-page .wali-field select:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .wali-keuangan-page .wali-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #1d4ed8;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .wali-keuangan-page .wali-btn-primary:hover {
            background: #1e40af;
        }

        .wali-keuangan-page .wali-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .wali-keuangan-page .wali-btn-reset:hover {
            background: #f1f5f9;
        }

        .wali-keuangan-page .wali-cat-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            padding: 13px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-keuangan-page .wali-cat-label {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .wali-keuangan-page .wali-cat-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .wali-keuangan-page .wali-cat-pills span {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border: 1px solid #dbeafe;
            border-radius: 999px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 12px;
            font-weight: 600;
        }

        .wali-keuangan-page .wali-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .wali-keuangan-page table.wali-grid-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .wali-keuangan-page table.wali-grid-table thead th {
            padding: 11px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
            white-space: nowrap;
        }

        .wali-keuangan-page table.wali-grid-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .wali-keuangan-page table.wali-grid-table tbody tr:hover {
            background: #f8fafc;
        }

        .wali-keuangan-page .wali-status-pill {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .wali-keuangan-page .wali-status-pill.is-lunas {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .wali-keuangan-page .wali-status-pill.is-pending {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .wali-keuangan-page .wali-status-pill.is-unpaid {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .wali-keuangan-page .wali-empty-state {
            padding: 40px 16px;
            text-align: center;
        }

        .wali-keuangan-page .wali-empty-state strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .wali-keuangan-page .wali-empty-state p {
            margin: 0 auto;
            max-width: 440px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .wali-keuangan-page .wali-panel-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #64748b;
        }

        @media (max-width: 1024px) {
            .wali-keuangan-page .wali-stat-row {
                grid-template-columns: 1fr;
            }

            .wali-keuangan-page .wali-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .wali-keuangan-page .wali-filter-form {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="wali-keuangan-page">
        <header class="wali-page-head">
            <div>
                <h1>Data Siswa &amp; Status Pembayaran</h1>
                <p>Pemantauan seluruh tagihan siswa pada kelas yang menjadi tanggung
                    jawab{{ $rombelNama !== '-' ? ' (' . $rombelNama . ')' : '' }}</p>
            </div>
            <span class="wali-ta-badge"><i></i>{{ $taAktif?->kode ?? 'Tahun Ajaran Aktif' }}</span>
        </header>

        <section class="wali-stat-row" aria-label="Ringkasan seluruh tagihan">
            <div class="wali-stat-box">
                <span class="wali-stat-ico" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Total Siswa Terdata</span>
                    <strong>{{ $totalSiswa }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-ico is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Lunas / Terverifikasi</span>
                    <strong>{{ $totalLunas }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-ico is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Beban Tunggakan Berjalan</span>
                    <strong>{{ $totalMenunggak }} Siswa</strong>
                </div>
            </div>
        </section>

        <section class="wali-panel" aria-label="Pencarian, filter, dan daftar status pembayaran siswa">
            <header class="wali-panel-head">
                <h2>Daftar Status Pembayaran Siswa</h2>
            </header>

            <div class="wali-panel-body" style="padding-bottom:14px;">
                <form method="GET" action="{{ $keuanganUrl }}" class="wali-filter-form"
                    aria-label="Pencarian dan filter pembayaran">
                    <label class="wali-filter-group">
                        <span>Pencarian Data</span>
                        <span class="wali-field">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                            <input id="financeSearch" name="q" type="search" value="{{ request('q') }}"
                                placeholder="Cari nama siswa atau NISN..." aria-label="Cari nama siswa">
                        </span>
                    </label>

                    <label class="wali-filter-group">
                        <span>Status Pembayaran</span>
                        <span class="wali-field">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                            </svg>
                            <select id="paymentStatus" name="status" aria-label="Filter status pembayaran">
                                <option value="all" @selected(request('status', 'all') === 'all')>Semua Status Pembayaran</option>
                                <option value="verified" @selected(request('status') === 'verified')>Lunas</option>
                                <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
                                <option value="unpaid" @selected(request('status') === 'unpaid')>Belum Dibayar</option>
                            </select>
                        </span>
                    </label>

                    <label class="wali-filter-group">
                        <span>Tahun Ajaran</span>
                        <span class="wali-field">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                            <select id="schoolYear" name="tahun_ajaran_id" aria-label="Filter tahun ajaran">
                                @forelse ($daftarTahunAjaran as $ta)
                                    <option value="{{ $ta->id }}" @selected((string) request('tahun_ajaran_id', $taAktif?->id) === (string) $ta->id)>
                                        {{ $ta->kode }} {{ $ta->aktif ? '(Aktif)' : '' }}
                                    </option>
                                @empty
                                    <option value="">Tahun Ajaran Aktif</option>
                                @endforelse
                            </select>
                        </span>
                    </label>

                    <button type="submit" class="wali-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>

                    <a href="{{ $keuanganUrl }}" class="wali-btn-reset" id="resetFinanceFilters">Reset</a>
                </form>
            </div>

            <div class="wali-cat-bar" aria-label="Kategori tagihan">
                <span class="wali-cat-label">Kategori Tagihan:</span>
                <div class="wali-cat-pills">
                    @forelse ($daftarJenisTagihan as $jenis)
                        <span>{{ $jenis->nama }}</span>
                    @empty
                        <span>SPP Bulanan</span>
                    @endforelse
                </div>
            </div>

            <div class="wali-table-wrap">
                <table class="wali-grid-table">
                    <thead>
                        <tr>
                            <th style="width:52px;">No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Total Tagihan</th>
                            <th>Status Tagihan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarSiswa as $i => $siswaItem)
                            @php
                                $noUrut = $isPaginator ? $daftarSiswa->firstItem() + $i : $i + 1;
                                $tagihanKoleksi = $siswaItem->tagihan ?? collect();
                                $totalNominal = (float) $tagihanKoleksi->sum('nominal');
                                $adaMenunggu = $tagihanKoleksi->contains(
                                    fn($t) => $t->pembayaran?->contains(
                                        fn($p) => $p->status_verifikasi?->value === 'menunggu',
                                    ),
                                );
                                $semuaLunas =
                                    $tagihanKoleksi->isNotEmpty() &&
                                    $tagihanKoleksi->every(
                                        fn($t) => $t->pembayaran?->contains(
                                            fn($p) => $p->status_verifikasi?->value === 'disetujui',
                                        ),
                                    );
                            @endphp
                            <tr>
                                <td>{{ $noUrut }}</td>
                                <td><strong>{{ $siswaItem->nama_lengkap }}</strong></td>
                                <td>{{ $siswaItem->nisn ?? '-' }}</td>
                                <td>{{ $rombelNama }}</td>
                                <td>Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
                                <td>
                                    @if ($semuaLunas)
                                        <span class="wali-status-pill is-lunas">Lunas</span>
                                    @elseif ($adaMenunggu)
                                        <span class="wali-status-pill is-pending">Menunggu Verifikasi</span>
                                    @else
                                        <span class="wali-status-pill is-unpaid">Belum Lunas</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="wali-empty-state">
                                    <strong>Belum Ada Data Siswa Dimuat</strong>
                                    <p>Data siswa dan riwayat tagihan pada rombel binaan akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="wali-panel-foot">
                <span>
                    Menampilkan <strong>{{ $daftarSiswa->count() }}</strong> dari
                    <strong>{{ $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count() }}</strong> siswa
                </span>
                @if ($isPaginator && $daftarSiswa->hasPages())
                    <div>{{ $daftarSiswa->withQueryString()->links() }}</div>
                @endif
            </footer>
        </section>
    </section>
@endsection

@extends('wali-kelas.layout')
@section('title', 'Presensi & Absensi Kelas')

@section('content')
    @php
        $rekapSiswa = collect($rekapSiswa ?? []);
        $rataRataKelas =
            $rataRataKelas ??
            ($rekapSiswa->isNotEmpty() ? number_format((float) $rekapSiswa->avg('persentase'), 1) : '-');
        $siswaHadirPenuh =
            $siswaHadirPenuh ??
            ($rekapSiswa->isNotEmpty() ? $rekapSiswa->where('persentase', '>=', 100)->count() : null);

        $bulanTerpilih = (string) ($bulan ?? request('bulan', ''));
        $tahunTerpilih = (string) ($tahun ?? request('tahun', date('Y')));
        $rombelAktif = $rombelTerpilih ?? ($rombel ?? null);
        $rombelNama = $rombelAktif?->nama ?? ($rombelLabel ?? '-');

        $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi-absensi.index')
            ? route('wali_kelas.presensi-absensi.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
                ? route('wali_kelas.presensi.index')
                : url('/wali-kelas/presensi-absensi'));

        $urlInputHarian = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.siswa.index')
            ? route('wali_kelas.presensi.siswa.index', [
                'rombel_id' => $rombelAktif?->id,
                'tanggal' => now()->format('Y-m-d'),
            ])
            : url('/wali-kelas/presensi/siswa');
    @endphp

    <style>
        .wali-presensi-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .wali-presensi-page .wali-page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .wali-presensi-page .wali-page-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-presensi-page .wali-page-head p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .wali-presensi-page .wali-stat-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .wali-presensi-page .wali-stat-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .wali-presensi-page .wali-stat-ico {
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

        .wali-presensi-page .wali-stat-ico.is-green {
            background: #ecfdf5;
            color: #059669;
        }

        .wali-presensi-page .wali-stat-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .wali-presensi-page .wali-stat-text span {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .wali-presensi-page .wali-stat-text strong {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .wali-presensi-page .wali-panel {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .wali-presensi-page .wali-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-presensi-page .wali-panel-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-presensi-page .wali-panel-body {
            padding: 18px 20px;
        }

        .wali-presensi-page .wali-filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
        }

        .wali-presensi-page .wali-filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 170px;
        }

        .wali-presensi-page .wali-filter-group label {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #475569;
        }

        .wali-presensi-page .wali-filter-group select,
        .wali-presensi-page .wali-filter-group input {
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .wali-presensi-page .wali-filter-group select:focus,
        .wali-presensi-page .wali-filter-group input:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .wali-presensi-page .wali-btn-primary {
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
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .wali-presensi-page .wali-btn-primary:hover {
            background: #1e40af;
        }

        .wali-presensi-page .wali-btn-reset {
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

        .wali-presensi-page .wali-btn-reset:hover {
            background: #f1f5f9;
        }

        .wali-presensi-page .wali-workspace {
            display: grid;
            grid-template-columns: minmax(280px, 1fr) minmax(0, 1.85fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .wali-presensi-page .wali-chart-box {
            position: relative;
            height: 190px;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 14px;
            box-sizing: border-box;
        }

        .wali-presensi-page .wali-chart-lines {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex: 1;
        }

        .wali-presensi-page .wali-chart-lines span {
            display: block;
            border-bottom: 1px dashed #e2e8f0;
            width: 100%;
        }

        .wali-presensi-page .wali-chart-weeks {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 6px;
            padding-top: 10px;
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            text-align: center;
        }

        .wali-presensi-page .wali-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 14px;
            font-size: 12px;
            color: #475569;
        }

        .wali-presensi-page .wali-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .wali-presensi-page .wali-legend i {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 999px;
        }

        .wali-presensi-page .wali-legend .dot-hadir {
            background: #10b981;
        }

        .wali-presensi-page .wali-legend .dot-izin {
            background: #3b82f6;
        }

        .wali-presensi-page .wali-legend .dot-sakit {
            background: #f59e0b;
        }

        .wali-presensi-page .wali-legend .dot-alpa {
            background: #ef4444;
        }

        .wali-presensi-page .wali-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .wali-presensi-page table.wali-grid-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .wali-presensi-page table.wali-grid-table thead th {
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

        .wali-presensi-page table.wali-grid-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .wali-presensi-page table.wali-grid-table tbody tr:hover {
            background: #f8fafc;
        }

        .wali-presensi-page .wali-empty-state {
            padding: 40px 16px;
            text-align: center;
        }

        .wali-presensi-page .wali-empty-state strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .wali-presensi-page .wali-empty-state p {
            margin: 0 auto;
            max-width: 420px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .wali-presensi-page .wali-panel-foot {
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

            .wali-presensi-page .wali-stat-row,
            .wali-presensi-page .wali-workspace {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="wali-presensi-page">
        <header class="wali-page-head">
            <div>
                <h1>Rekapitulasi Kehadiran Kelas</h1>
                <p>Akumulasi persentase dan rekapitulasi kehadiran
                    siswa{{ $rombelNama !== '-' ? ' kelas ' . $rombelNama : '' }}</p>
            </div>

            <a href="{{ $urlInputHarian }}" class="wali-btn-primary">
                + Input Presensi Harian
            </a>
        </header>

        <section class="wali-panel" aria-label="Filter periode rekapitulasi">
            <div class="wali-panel-body">
                <form method="GET" action="{{ $presensiUrl }}" class="wali-filter-form">
                    <div class="wali-filter-group">
                        <label for="bulan">Bulan</label>
                        <select id="bulan" name="bulan">
                            <option value="">Semua Bulan</option>
                            @foreach (['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'] as $kodeBulan => $namaBulan)
                                <option value="{{ $kodeBulan }}" @selected($bulanTerpilih === $kodeBulan || (is_numeric($bulanTerpilih) && (int) $bulanTerpilih === (int) $kodeBulan))>
                                    {{ $namaBulan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="wali-filter-group" style="min-width:120px;">
                        <label for="tahun">Tahun</label>
                        <input id="tahun" type="number" name="tahun" value="{{ $tahunTerpilih }}" min="2020"
                            max="2035">
                    </div>

                    <button type="submit" class="wali-btn-primary">Terapkan Filter</button>
                    <a href="{{ $presensiUrl }}" class="wali-btn-reset">Reset</a>
                </form>
            </div>
        </section>

        <section class="wali-stat-row" aria-label="Ringkasan kehadiran kelas">
            <div class="wali-stat-box">
                <span class="wali-stat-ico is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Rata-rata Kehadiran Kelas</span>
                    <strong>{{ $rataRataKelas === '-' ? '-%' : $rataRataKelas . '%' }}</strong>
                </div>
            </div>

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
                    <span>Siswa Hadir Penuh (100%)</span>
                    <strong>{{ $siswaHadirPenuh !== null ? $siswaHadirPenuh . ' Siswa' : '- Siswa' }}</strong>
                </div>
            </div>
        </section>

        <div class="wali-workspace">
            <section class="wali-panel" aria-labelledby="attendanceChartTitle">
                <header class="wali-panel-head">
                    <h2 id="attendanceChartTitle">Distribusi Presensi Bulanan</h2>
                </header>

                <div class="wali-panel-body">
                    <div class="wali-chart-box" role="img" aria-label="Grafik distribusi kehadiran mingguan">
                        <div class="wali-chart-lines">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="wali-chart-weeks">
                            <span>Minggu 1</span>
                            <span>Minggu 2</span>
                            <span>Minggu 3</span>
                            <span>Minggu 4</span>
                        </div>
                    </div>

                    <div class="wali-legend" aria-label="Legenda status presensi">
                        <span><i class="dot-hadir"></i>Hadir (H)</span>
                        <span><i class="dot-izin"></i>Izin (I)</span>
                        <span><i class="dot-sakit"></i>Sakit (S)</span>
                        <span><i class="dot-alpa"></i>Alpa (A)</span>
                    </div>
                </div>
            </section>

            <section class="wali-panel" aria-labelledby="attendanceTableTitle">
                <header class="wali-panel-head">
                    <h2 id="attendanceTableTitle">Rekapitulasi Presensi per Siswa</h2>
                </header>

                <div class="wali-table-wrap">
                    <table class="wali-grid-table">
                        <thead>
                            <tr>
                                <th style="width:52px;">No</th>
                                <th>Nama Siswa</th>
                                <th>Hadir</th>
                                <th>Izin</th>
                                <th>Sakit</th>
                                <th>Alpa</th>
                                <th>% Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapSiswa as $idx => $baris)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td><strong>{{ $baris['nama_lengkap'] ?? '-' }}</strong></td>
                                    <td>{{ (int) ($baris['hadir'] ?? 0) }}</td>
                                    <td>{{ (int) ($baris['izin'] ?? 0) }}</td>
                                    <td>{{ (int) ($baris['sakit'] ?? 0) }}</td>
                                    <td>{{ (int) ($baris['alpa'] ?? 0) }}</td>
                                    <td>{{ number_format((float) ($baris['persentase'] ?? 0), 1) }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="wali-empty-state">
                                        <strong>Belum Ada Data Rekapitulasi Terpilih</strong>
                                        <p>Pilih rentang bulan untuk mengkalkulasi kehadiran siswa kelas binaan secara
                                            menyeluruh.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="wali-panel-foot">
                    <span>Menampilkan <strong>{{ $rekapSiswa->count() }}</strong> dari
                        <strong>{{ $rekapSiswa->count() }}</strong> data</span>
                </footer>
            </section>
        </div>
    </section>
@endsection

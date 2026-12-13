@extends('kepala-sekolah.layout')
@section('title', 'Rekap Absensi')
@section('page-class', 'ks-attendance-page')

@section('content')
    @php
        $daftarPeriode = $daftarPeriode ?? collect();
        if (!$daftarPeriode instanceof \Illuminate\Support\Collection) {
            $daftarPeriode = collect($daftarPeriode);
        }

        $daftarRombel = $daftarRombel ?? collect();
        if (!$daftarRombel instanceof \Illuminate\Support\Collection) {
            $daftarRombel = collect($daftarRombel);
        }

        $matriksRombel = $matriksRombel ?? collect();
        $isPaginator = $matriksRombel instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        if (!$isPaginator && !$matriksRombel instanceof \Illuminate\Support\Collection) {
            $matriksRombel = collect($matriksRombel);
        }

        $kataCari = trim((string) request('cari', request('q', '')));
        $urutanTerpilih = (string) request('urutan', 'kelas_asc');

        $ringkasan = $ringkasan ?? [
            'presensi_siswa' => null,
            'presensi_pendidik' => null,
            'hari_efektif' => null,
        ];

        $urlIndex = \Illuminate\Support\Facades\Route::has('kepala.rekap-absensi.index')
            ? route('kepala.rekap-absensi.index')
            : (\Illuminate\Support\Facades\Route::has('kepala.rekap_absensi.index')
                ? route('kepala.rekap_absensi.index')
                : url('/kepala-sekolah/rekap-absensi'));

        $punyaFilterAktif =
            request()->filled('periode') ||
            request()->filled('rombel_id') ||
            $kataCari !== '' ||
            ($urutanTerpilih !== '' && $urutanTerpilih !== 'kelas_asc');
    @endphp

    <style>
        .ks-attendance-page,
        .ks-attendance-page *,
        .ks-attendance-page *::before,
        .ks-attendance-page *::after {
            box-sizing: border-box;
        }

        .ks-attendance-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            color: #0f172a;
        }

        .ks-attendance-page .ks-page-heading h1 {
            margin: 0;
            font-size: clamp(20px, 2.2vw, 25px);
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
        }

        .ks-attendance-page .ks-page-heading p {
            margin: 5px 0 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-attendance-page .ks-attendance-kpis {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .ks-attendance-page .ks-attendance-kpis>article {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .ks-attendance-page .ks-attendance-kpis>article>span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #2563eb;
        }

        .ks-attendance-page .ks-attendance-kpis>article>small {
            font-size: 12.5px;
            line-height: 1.4;
            color: #64748b;
        }

        .ks-attendance-page .ks-attendance-kpis>article>strong {
            margin-top: auto;
            font-size: clamp(22px, 2.2vw, 28px);
            font-weight: 700;
            line-height: 1.15;
            color: #0f172a;
        }

        .ks-attendance-page .ks-attendance-kpis>article>strong small {
            margin-left: 4px;
            font-size: 13.5px;
            font-weight: 600;
            color: #64748b;
        }

        .ks-attendance-page .ks-panel {
            min-width: 0;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ks-attendance-page .ks-filter-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 12px;
            padding: 13px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-attendance-page .ks-filter-heading>span {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .ks-attendance-page .ks-filter-heading small {
            font-size: 12px;
            font-weight: 500;
            color: #64748b;
        }

        .ks-attendance-page .ks-attendance-filter-row {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) repeat(3, minmax(0, 1fr)) auto;
            gap: 12px 14px;
            align-items: end;
            padding: 16px 18px;
        }

        .ks-attendance-page .ks-attendance-filter-row label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }

        .ks-attendance-page .ks-attendance-filter-row label b {
            color: #dc2626;
        }

        .ks-attendance-page .ks-attendance-filter-row select,
        .ks-attendance-page .ks-attendance-filter-row input[type="search"],
        .ks-attendance-page .ks-attendance-filter-row input[type="text"] {
            width: 100%;
            min-height: 38px;
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            font-size: 13px;
            color: #0f172a;
        }

        .ks-attendance-page .ks-filter-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .ks-attendance-page .ks-filter-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 16px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            text-decoration: none;
        }

        .ks-attendance-page .ks-filter-button:hover {
            background: #1d4ed8;
        }

        .ks-attendance-page .ks-reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 8px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            text-decoration: none;
        }

        .ks-attendance-page .ks-reset-button:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .ks-attendance-page .ks-matrix-title {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 12px;
            padding: 14px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .ks-attendance-page .ks-matrix-title h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-attendance-page .ks-matrix-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #64748b;
        }

        .ks-attendance-page .ks-matrix-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #059669;
        }

        .ks-attendance-page .ks-matrix-status i {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #10b981;
        }

        .ks-attendance-page .ks-table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ks-attendance-page table.ks-data-table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ks-attendance-page table.ks-data-table thead th {
            padding: 11px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            text-align: left;
            color: #475569;
            white-space: nowrap;
        }

        .ks-attendance-page table.ks-data-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            white-space: nowrap;
        }

        .ks-attendance-page .ks-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 6px;
            padding: 28px 16px;
            white-space: normal;
        }

        .ks-attendance-page .ks-empty-state strong {
            font-size: 14px;
            color: #0f172a;
        }

        .ks-attendance-page .ks-empty-state p {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-attendance-page .ks-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 14px;
            padding: 12px 18px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #64748b;
        }

        .ks-attendance-page .ks-pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .ks-attendance-page .ks-pagination button {
            min-width: 30px;
            height: 30px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            color: #475569;
            cursor: not-allowed;
        }

        @media (max-width: 1180px) {
            .ks-attendance-page .ks-attendance-filter-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ks-attendance-page .ks-filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }

        @media (max-width: 960px) {
            .ks-attendance-page .ks-attendance-kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .ks-attendance-page {
                gap: 14px;
            }

            .ks-attendance-page .ks-attendance-filter-row {
                grid-template-columns: 1fr;
            }

            .ks-attendance-page .ks-filter-actions {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .ks-attendance-page .ks-filter-button,
            .ks-attendance-page .ks-reset-button {
                width: 100%;
            }

            .ks-attendance-page .ks-attendance-kpis {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .ks-attendance-page .ks-filter-heading,
            .ks-attendance-page .ks-attendance-filter-row,
            .ks-attendance-page .ks-matrix-title,
            .ks-attendance-page .ks-table-footer {
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    <header class="ks-page-heading">
        <h1>Rekapitulasi Presensi MI Assaidiyyah</h1>
        <p>Pemantauan komprehensif tingkat kehadiran peserta didik dan tenaga pendidik</p>
    </header>

    <section class="ks-attendance-kpis" aria-label="Ringkasan presensi">
        <article>
            <span>PRESENSI SISWA</span>
            <small>Rata-Rata Kehadiran<br>Siswa</small>
            <strong>{{ isset($ringkasan['presensi_siswa']) ? number_format((float) $ringkasan['presensi_siswa'], 1) : '-' }}<small>%</small></strong>
        </article>
        <article>
            <span>PRESENSI PENDIDIK</span>
            <small>Rata-Rata Kehadiran<br>Guru</small>
            <strong>{{ isset($ringkasan['presensi_pendidik']) ? number_format((float) $ringkasan['presensi_pendidik'], 1) : '-' }}<small>%</small></strong>
        </article>
        <article>
            <span>KALENDER AKADEMIK</span>
            <small>Hari Efektif Belajar</small>
            <strong>{{ $ringkasan['hari_efektif'] ?? '-' }}<small>Hari</small></strong>
        </article>
    </section>

    <form method="GET" action="{{ $urlIndex }}" class="ks-panel ks-attendance-filters">
        <div class="ks-filter-heading">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
                </svg>
                Pencarian &amp; Parameter Analisis Presensi
            </span>
            <small>Juknis Ditjen Pendis Kemenag RI</small>
        </div>

        <div class="ks-attendance-filter-row">
            <label>
                <span>Cari Kelas / Wali Kelas</span>
                <input type="search" name="cari" value="{{ $kataCari }}"
                    placeholder="Ketik nama kelas atau wali kelas..." aria-label="Cari kelas atau wali kelas">
            </label>

            <label>
                <span>Periode Kalender <b>*</b></span>
                <select name="periode" aria-label="Periode Kalender">
                    <option value="">Pilih periode</option>
                    @foreach ($daftarPeriode as $periode)
                        @php
                            $val =
                                data_get($periode, 'nilai') ??
                                (data_get($periode, 'kode') ??
                                    (data_get($periode, 'id') ?? (is_string($periode) ? $periode : '')));
                            $lbl = data_get($periode, 'label') ?? (data_get($periode, 'nama') ?? $val);
                        @endphp
                        <option value="{{ $val }}" @selected((string) request('periode') === (string) $val)>
                            {{ $lbl }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                <span>Tingkat / Kelas</span>
                <select name="rombel_id" aria-label="Tingkat atau kelas">
                    <option value="">Semua tingkat</option>
                    @foreach ($daftarRombel as $rombel)
                        <option value="{{ $rombel->id }}" @selected((string) request('rombel_id') === (string) $rombel->id)>
                            {{ $rombel->nama }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                <span>Urutan Matriks</span>
                <select name="urutan" aria-label="Urutan matriks presensi">
                    <option value="kelas_asc" @selected($urutanTerpilih === 'kelas_asc')>Tingkat / Kelas (A–Z)</option>
                    <option value="hadir_desc" @selected($urutanTerpilih === 'hadir_desc')>Hadir Tertinggi (%)</option>
                    <option value="hadir_asc" @selected($urutanTerpilih === 'hadir_asc')>Hadir Terendah (%)</option>
                    <option value="alpa_desc" @selected($urutanTerpilih === 'alpa_desc')>Alpa Tertinggi (%)</option>
                </select>
            </label>

            <div class="ks-filter-actions">
                <button type="submit" class="ks-filter-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
                    </svg>
                    Terapkan Filter
                </button>
                @if ($punyaFilterAktif)
                    <a href="{{ $urlIndex }}" class="ks-reset-button">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <section class="ks-panel ks-matrix-card" aria-label="Matriks presensi siswa">
        <div class="ks-matrix-title">
            <h2>Matriks Presensi Siswa</h2>
            <div class="ks-matrix-meta">
                @if ($kataCari !== '')
                    <span>Pencarian: <strong>"{{ $kataCari }}"</strong></span>
                @endif
                <span class="ks-matrix-status"><i></i> Siklus Real-Time</span>
            </div>
        </div>

        <div class="ks-table-scroll">
            <table class="ks-data-table ks-attendance-matrix">
                <thead>
                    <tr>
                        <th>No</th>
                        <th scope="col" data-table-sort>Tingkat / Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Total Siswa</th>
                        <th>Hadir (%)</th>
                        <th>Izin (%)</th>
                        <th>Sakit (%)</th>
                        <th>Alpa (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matriksRombel as $index => $baris)
                        @php
                            $nomor = $isPaginator ? $matriksRombel->firstItem() + $index : $index + 1;
                            $namaKelas = is_array($baris)
                                ? $baris['kelas'] ?? '—'
                                : $baris->kelas ?? ($baris->nama ?? '—');
                            $wali = is_array($baris) ? $baris['wali_kelas'] ?? '—' : $baris->wali_kelas ?? '—';
                            $totalSiswa = is_array($baris) ? $baris['total_siswa'] ?? 0 : $baris->total_siswa ?? 0;
                            $hadirPct = is_array($baris) ? $baris['hadir_persen'] ?? 0 : $baris->hadir_persen ?? 0;
                            $izinPct = is_array($baris) ? $baris['izin_persen'] ?? 0 : $baris->izin_persen ?? 0;
                            $sakitPct = is_array($baris) ? $baris['sakit_persen'] ?? 0 : $baris->sakit_persen ?? 0;
                            $alpaPct = is_array($baris) ? $baris['alpa_persen'] ?? 0 : $baris->alpa_persen ?? 0;
                        @endphp
                        <tr data-table-row>
                            <td>{{ $nomor }}</td>
                            <td><strong>{{ $namaKelas }}</strong></td>
                            <td>{{ $wali }}</td>
                            <td>{{ $totalSiswa }}</td>
                            <td>{{ number_format((float) $hadirPct, 1) }}%</td>
                            <td>{{ number_format((float) $izinPct, 1) }}%</td>
                            <td>{{ number_format((float) $sakitPct, 1) }}%</td>
                            <td>{{ number_format((float) $alpaPct, 1) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="ks-empty-state">
                                    <strong>Belum Ada Data Rekapitulasi Terpilih</strong>
                                    <p>Pilih rentang periode, kata kunci pencarian, atau parameter filter di atas
                                        untuk mengkalkulasi rekapitulasi kehadiran madrasah.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="ks-table-footer">
            <span>Menampilkan {{ $matriksRombel->count() }} dari
                {{ $isPaginator ? $matriksRombel->total() : $matriksRombel->count() }} rombel</span>
            @if ($isPaginator && $matriksRombel->hasPages())
                <div class="ks-pagination">{{ $matriksRombel->links() }}</div>
            @else
                <div class="ks-pagination">
                    <button type="button" disabled>&lt;</button>
                    <span>{{ $matriksRombel->isEmpty() ? 0 : 1 }}</span>
                    <button type="button" disabled>&gt;</button>
                </div>
            @endif
        </footer>
    </section>
@endsection

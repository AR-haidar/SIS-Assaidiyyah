@extends('kepala-sekolah.layout')
@section('title', 'Rekap Pembayaran')
@section('page-class', 'ks-payments-page')

@section('content')
    @php
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        if (!$daftarTahunAjaran instanceof \Illuminate\Support\Collection) {
            $daftarTahunAjaran = collect($daftarTahunAjaran);
        }

        $daftarRombel = $daftarRombel ?? collect();
        if (!$daftarRombel instanceof \Illuminate\Support\Collection) {
            $daftarRombel = collect($daftarRombel);
        }

        $rincianKelas = $rincianKelas ?? collect();
        $isPaginator = $rincianKelas instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        if (!$isPaginator && !$rincianKelas instanceof \Illuminate\Support\Collection) {
            $rincianKelas = collect($rincianKelas);
        }

        $ringkasan = $ringkasan ?? [
            'target' => null,
            'tunggakan' => null,
            'per_kategori' => [],
        ];
        $perKategori = $ringkasan['per_kategori'] ?? [];

        $urlIndex = \Illuminate\Support\Facades\Route::has('kepala.rekap-pembayaran.index')
            ? route('kepala.rekap-pembayaran.index')
            : (\Illuminate\Support\Facades\Route::has('kepala.rekap_pembayaran.index')
                ? route('kepala.rekap_pembayaran.index')
                : url('/kepala-sekolah/rekap-pembayaran'));

        $urlPdf = \Illuminate\Support\Facades\Route::has('kepala.rekap-pembayaran.pdf')
            ? route('kepala.rekap-pembayaran.pdf', request()->query())
            : url('/kepala-sekolah/rekap-pembayaran/pdf');

        $punyaFilterAktif =
            request()->filled('tahun_ajaran_id') || request()->filled('rombel_id') || request()->filled('status');
    @endphp

    <style>
        .ks-payments-page,
        .ks-payments-page *,
        .ks-payments-page *::before,
        .ks-payments-page *::after {
            box-sizing: border-box;
        }

        .ks-payments-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            color: #0f172a;
        }

        .ks-payments-page .ks-heading-with-action {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 16px;
        }

        .ks-payments-page .ks-heading-with-action>div {
            min-width: 0;
        }

        .ks-payments-page .ks-page-heading h1 {
            margin: 0;
            font-size: clamp(20px, 2.2vw, 25px);
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
        }

        .ks-payments-page .ks-page-heading p {
            margin: 5px 0 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-payments-page .ks-outline-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 8px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .ks-payments-page .ks-outline-button:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .ks-payments-page .ks-panel {
            min-width: 0;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .ks-payments-page .ks-payment-filters {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
            gap: 12px 14px;
            align-items: end;
            padding: 16px 18px;
        }

        .ks-payments-page .ks-payment-filters label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            font-size: 12.5px;
            font-weight: 600;
            color: #334155;
        }

        .ks-payments-page .ks-payment-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .ks-payments-page .ks-payment-filters select {
            width: 100%;
            min-height: 38px;
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            font-size: 13px;
            color: #0f172a;
        }

        .ks-payments-page .ks-filter-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .ks-payments-page .ks-filter-button {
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
        }

        .ks-payments-page .ks-filter-button:hover {
            background: #1d4ed8;
        }

        .ks-payments-page .ks-reset-button {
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

        .ks-payments-page .ks-reset-button:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .ks-payments-page .ks-payment-kpis {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .ks-payments-page .ks-payment-categories {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        .ks-payments-page .ks-payment-kpis>article,
        .ks-payments-page .ks-payment-categories>article {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 6px;
            min-width: 0;
            padding: 15px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .ks-payments-page .ks-payment-kpis>article>span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #2563eb;
            overflow-wrap: anywhere;
        }

        .ks-payments-page .ks-payment-categories>article>span {
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .ks-payments-page .ks-payment-kpis>article>strong {
            font-size: clamp(19px, 2vw, 24px);
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .ks-payments-page .ks-payment-categories>article>strong {
            font-size: clamp(15px, 1.4vw, 18px);
            font-weight: 700;
            line-height: 1.25;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .ks-payments-page .ks-payment-table-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px 12px;
            padding: 14px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .ks-payments-page .ks-payment-table-heading>div {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .ks-payments-page .ks-payment-table-heading strong {
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-payments-page .ks-payment-table-heading>div>span {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .ks-payments-page .ks-payment-table-heading small {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #059669;
        }

        .ks-payments-page .ks-sync-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #10b981;
        }

        .ks-payments-page .ks-table-scroll {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ks-payments-page table.ks-data-table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ks-payments-page table.ks-data-table thead th {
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

        .ks-payments-page table.ks-data-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            white-space: nowrap;
        }

        .ks-payments-page .ks-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 6px;
            padding: 28px 16px;
            white-space: normal;
        }

        .ks-payments-page .ks-empty-state strong {
            font-size: 14px;
            color: #0f172a;
        }

        .ks-payments-page .ks-empty-state p {
            margin: 0;
            font-size: 12.5px;
            line-height: 1.5;
            color: #64748b;
        }

        .ks-payments-page .ks-table-footer {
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

        .ks-payments-page .ks-pagination {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .ks-payments-page .ks-pagination button {
            min-width: 30px;
            height: 30px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            color: #475569;
            cursor: not-allowed;
        }

        @media (max-width: 1180px) {
            .ks-payments-page .ks-payment-categories {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 960px) {
            .ks-payments-page .ks-payment-filters {
                grid-template-columns: 1fr;
            }

            .ks-payments-page .ks-filter-actions {
                justify-content: flex-end;
            }

            .ks-payments-page .ks-payment-categories {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .ks-payments-page {
                gap: 14px;
            }

            .ks-payments-page .ks-outline-button {
                width: 100%;
            }

            .ks-payments-page .ks-payment-kpis,
            .ks-payments-page .ks-payment-categories {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .ks-payments-page .ks-filter-actions {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .ks-payments-page .ks-filter-button,
            .ks-payments-page .ks-reset-button {
                width: 100%;
            }

            .ks-payments-page .ks-payment-filters,
            .ks-payments-page .ks-payment-table-heading,
            .ks-payments-page .ks-table-footer {
                padding-left: 14px;
                padding-right: 14px;
            }
        }
    </style>

    <header class="ks-page-heading ks-heading-with-action">
        <div>
            <h1>Rekapitulasi Pembayaran MI Assaidiyyah</h1>
            <p>Rekap seluruh kategori tagihan siswa</p>
        </div>
        <a href="{{ $urlPdf }}" class="ks-outline-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15v4a2 2 0 0 0-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
            Cetak Rekap Finansial (PDF)
        </a>
    </header>

    <form method="GET" action="{{ $urlIndex }}" class="ks-panel ks-payment-filters">
        <label>
            <span class="ks-payment-label">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <rect x="3" y="4" width="18" height="18" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
                Periode Akademik
            </span>
            <select name="tahun_ajaran_id" aria-label="Periode akademik">
                <option value="">Pilih periode</option>
                @foreach ($daftarTahunAjaran as $ta)
                    <option value="{{ $ta->id }}" @selected((string) request('tahun_ajaran_id') === (string) $ta->id)>
                        {{ $ta->kode }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            <span class="ks-payment-label">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 21a8 8 0 0 1 16 0" />
                </svg>
                Tingkat
            </span>
            <select name="rombel_id" aria-label="Tingkat">
                <option value="">Semua Tingkat</option>
                @foreach ($daftarRombel as $rombel)
                    <option value="{{ $rombel->id }}" @selected((string) request('rombel_id') === (string) $rombel->id)>
                        {{ $rombel->nama }}
                    </option>
                @endforeach
            </select>
        </label>

        <label>
            <span class="ks-payment-label">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m8 12 2.5 2.5L16 9" />
                </svg>
                Status Pembayaran
            </span>
            <select name="status" aria-label="Status pembayaran">
                <option value="">Semua Status</option>
                <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
                <option value="belum_lunas" @selected(request('status') === 'belum_lunas')>Belum Lunas</option>
            </select>
        </label>

        <div class="ks-filter-actions">
            <button class="ks-filter-button" type="submit">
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
    </form>

    <section class="ks-payment-kpis" aria-label="Ringkasan target dan tunggakan">
        <article>
            <span>TARGET PAGU ANGGARAN</span>
            <strong>{{ isset($ringkasan['target']) ? 'Rp ' . number_format((float) $ringkasan['target'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
        <article>
            <span>TOTAL TUNGGAKAN</span>
            <strong>{{ isset($ringkasan['tunggakan']) ? 'Rp ' . number_format((float) $ringkasan['tunggakan'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
    </section>

    <section class="ks-payment-categories" aria-label="Ringkasan per jenis tagihan">
        @forelse ($perKategori as $namaJenis => $nominalKat)
            <article>
                <span>{{ $namaJenis }}</span>
                <strong>Rp {{ number_format((float) $nominalKat, 0, ',', '.') }}</strong>
            </article>
        @empty
            <article>
                <span>Jenis Tagihan</span>
                <strong>Rp -</strong>
            </article>
        @endforelse
    </section>

    <section class="ks-panel ks-payment-table-card" aria-label="Rincian kolektivitas per kelas">
        <div class="ks-payment-table-heading">
            <div>
                <strong>Rincian Kolektivitas per Kelas</strong>
                <span>{{ $daftarTahunAjaran->firstWhere('id', request('tahun_ajaran_id'))?->kode ?? ($daftarTahunAjaran->firstWhere('aktif', true)?->kode ?? 'Periode Akademik') }}</span>
            </div>
            <small><i class="ks-sync-dot"></i> Sinkronisasi EMIS: Siap Diproses</small>
        </div>

        <div class="ks-table-scroll">
            <table class="ks-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tingkat / Kelas</th>
                        <th>Jumlah Siswa</th>
                        <th>Target (Rp)</th>
                        <th>Realisasi Terkumpul (Rp)</th>
                        <th>Sisa Tunggakan (Rp)</th>
                        <th>Rasio (%)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rincianKelas as $index => $baris)
                        @php
                            $nomor = $isPaginator ? $rincianKelas->firstItem() + $index : $index + 1;
                            $kelas = is_array($baris) ? $baris['kelas'] ?? '—' : $baris->kelas ?? ($baris->nama ?? '—');
                            $jmlSiswa = is_array($baris) ? $baris['jumlah_siswa'] ?? 0 : $baris->jumlah_siswa ?? 0;
                            $target = is_array($baris) ? $baris['target'] ?? 0 : $baris->target ?? 0;
                            $realisasi = is_array($baris) ? $baris['realisasi'] ?? 0 : $baris->realisasi ?? 0;
                            $tunggakan = is_array($baris)
                                ? $baris['tunggakan'] ?? max(0, (float) $target - (float) $realisasi)
                                : $baris->tunggakan ?? max(0, (float) $target - (float) $realisasi);
                            $rasio = is_array($baris) ? $baris['rasio'] ?? 0 : $baris->rasio ?? 0;
                            $statusLabel = is_array($baris) ? $baris['status'] ?? '—' : $baris->status ?? '—';
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td><strong>{{ $kelas }}</strong></td>
                            <td>{{ $jmlSiswa }}</td>
                            <td>Rp {{ number_format((float) $target, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $realisasi, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $tunggakan, 0, ',', '.') }}</td>
                            <td>{{ number_format((float) $rasio, 1) }}%</td>
                            <td>{{ $statusLabel }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="ks-empty-state">
                                    <strong>Belum Ada Data Rekapitulasi Finansial</strong>
                                    <p>Pilih periode tahun ajaran dan klik tombol filter untuk memuat agregat seluruh
                                        kategori tagihan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="ks-table-footer">
            <span>Menampilkan {{ $rincianKelas->count() }} dari
                {{ $isPaginator ? $rincianKelas->total() : $rincianKelas->count() }} rombel</span>
            @if ($isPaginator && $rincianKelas->hasPages())
                <div class="ks-pagination">{{ $rincianKelas->links() }}</div>
            @else
                <div class="ks-pagination">
                    <button type="button" disabled>&lt;</button>
                    <span>{{ $rincianKelas->isEmpty() ? 0 : 1 }}</span>
                    <button type="button" disabled>&gt;</button>
                </div>
            @endif
        </footer>
    </section>
@endsection

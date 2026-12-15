@extends('kepala-sekolah.layout')
@section('title', 'Rekap Pembayaran')
@section('page-class', 'ks-payments-page')
@section('content')
    @php
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
        $rincianKelas = $rincianKelas ?? collect();
        $isPaginator = $rincianKelas instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $ringkasan = $ringkasan ?? [
            'target' => null,
            'tunggakan' => null,
            'per_kategori' => [],
        ];
        $kategori = $ringkasan['kategori'] ?? [];
        $filter = $filter ?? ['tahun_ajaran_id' => '', 'rombel_id' => '', 'status' => ''];
        $urlIndex = route('kepala.rekap_pembayaran.index');
        $urlPdf = \Illuminate\Support\Facades\Route::has('kepala.rekap-pembayaran.pdf')
            ? route('kepala.rekap-pembayaran.pdf', array_filter($filter))
            : url()->query('/kepala-sekolah/rekap-pembayaran/pdf', array_filter($filter));
        $rupiah = fn ($nilai) => $nilai === null ? 'Rp -' : 'Rp ' . number_format($nilai, 0, ',', '.');
    @endphp
    <style>
        .kepala-sekolah-page .ks-payments-page .ks-payment-kpis--summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .kepala-sekolah-page .ks-payments-page .ks-payment-kpis--categories {
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 13rem), 1fr));
        }
        .ks-payments-page .ks-payment-kpis article { min-width: 0; overflow-wrap: anywhere; }
        .ks-payments-page .ks-payment-kpis--summary article,
        .ks-payments-page .ks-payment-kpis--categories article { display: flex; flex-direction: column; gap: 8px; }
        .ks-payments-page .ks-payment-kpis article > :first-child { margin-bottom: auto; }
        .ks-payments-page .ks-category-amounts { margin: 0; font-variant-numeric: tabular-nums; }
        .ks-payments-page .ks-category-amounts > div { display: flex; justify-content: space-between; gap: 8px; }
        .ks-payments-page .ks-category-amounts dd { margin: 0; text-align: right; font-weight: 600; }
        .ks-payments-page .ks-category-progress { width: 100%; height: 8px; accent-color: #173b66; }
        .kepala-sekolah-page .ks-payments-page .ks-status { border: 1px solid transparent; }
        .kepala-sekolah-page .ks-payments-page .ks-status--positive { background: #e6f6ec; color: #166534; }
        .kepala-sekolah-page .ks-payments-page .ks-status--warning { background: #fef4e2; color: #92400e; }
        .kepala-sekolah-page .ks-payments-page .ks-status--neutral { background: #eef2f7; color: #526a84; }
        .ks-payments-page .ks-data-table :is(th, td) {
            text-align: center;
            vertical-align: middle;
            font-variant-numeric: tabular-nums;
        }
        @media (max-width: 700px) {
            .kepala-sekolah-page .ks-payments-page .ks-payment-kpis--summary { grid-template-columns: 1fr; }
        }
    </style>
    <header class="ks-page-heading">
        <h1>Rekapitulasi Pembayaran MI Assaidiyyah</h1>
        <p>Rekap seluruh kategori tagihan siswa</p>
    </header>

    <section class="ks-payment-kpis ks-payment-kpis--summary" aria-label="Ringkasan pembayaran">
        <article>
            <span>TARGET PAGU ANGGARAN</span>
            <strong>{{ $rupiah($ringkasan['target'] ?? null) }}</strong>
        </article>
        <article>
            <span>REALISASI TERKUMPUL</span>
            <strong>{{ $rupiah($ringkasan['realisasi'] ?? null) }}</strong>
        </article>
        <article>
            <span>TOTAL TUNGGAKAN</span>
            <strong>{{ $rupiah($ringkasan['tunggakan'] ?? null) }}</strong>
        </article>
    </section>

    <section class="ks-payment-kpis ks-payment-kpis--categories" aria-label="Realisasi per kategori tagihan">
        @forelse ($kategori as $labelKat => $nilaiKat)
            <article>
                <span>{{ $labelKat }}</span>
                <dl class="ks-category-amounts">
                    <div><dt>Target</dt><dd>{{ $rupiah($nilaiKat['target']) }}</dd></div>
                    <div><dt>Realisasi</dt><dd>{{ $rupiah($nilaiKat['realisasi']) }}</dd></div>
                </dl>
                <progress class="ks-category-progress" max="100" value="{{ min(100, (float) $nilaiKat['rasio']) }}"
                    aria-label="Progres {{ $labelKat }} {{ number_format((float) $nilaiKat['rasio'], 1) }}%"></progress>
                <small>{{ number_format((float) $nilaiKat['rasio'], 1) }}% terealisasi</small>
            </article>
        @empty
            <article>
                <span>Kategori Tagihan</span>
                <strong>Rp -</strong>
            </article>
        @endforelse
    </section>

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
                    <option value="{{ $ta->id }}" @selected((string) $filter['tahun_ajaran_id'] === (string) $ta->id)>{{ $ta->kode }}</option>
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
                    <option value="{{ $rombel->id }}" @selected((string) $filter['rombel_id'] === (string) $rombel->id)>{{ $rombel->nama }}</option>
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
                <option value="lunas" @selected($filter['status'] === 'lunas')>Lunas</option>
                <option value="belum_lunas" @selected($filter['status'] === 'belum_lunas')>Belum Lunas</option>
            </select>
        </label>
        <button class="ks-filter-button" type="submit">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
            </svg>
            Terapkan Filter
        </button>
        <a href="{{ $urlIndex }}" class="ks-outline-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                <path d="M3 3v5h5" />
            </svg>
            <span>Reset</span>
        </a>
    </form>

    <section class="ks-panel ks-payment-table-card">
        <div class="ks-payment-table-heading">
            <div>
                <strong>Rincian Kolektivitas per Kelas</strong>
                <span>{{ $tahunAjaran?->kode ?? 'Periode Akademik' }}</span>
            </div>
            <a href="{{ $urlPdf }}" class="ks-primary-button ks-export-button" target="_blank" rel="noopener">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                Export PDF
            </a>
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
                            $statusLunas = $statusLabel === 'Tercapai';
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td><strong>{{ $kelas }}</strong></td>
                            <td>{{ $jmlSiswa }}</td>
                            <td>Rp {{ number_format((float) $target, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $realisasi, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $tunggakan, 0, ',', '.') }}</td>
                            <td>{{ number_format((float) $rasio, 1) }}%</td>
                            <td><span class="ks-status {{ $statusLunas ? 'ks-status--positive' : 'ks-status--warning' }}">{{ $statusLunas ? 'Lunas' : 'Belum Lunas' }}</span></td>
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
    </section>
@endsection
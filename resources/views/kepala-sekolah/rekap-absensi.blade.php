@extends('kepala-sekolah.layout')
@section('title', 'Rekap Absensi')
@section('page-class', 'ks-attendance-page')
@section('content')
    @php
        $daftarPeriode = $daftarPeriode ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
        $matriksRombel = $matriksRombel ?? collect();
        $isPaginator = $matriksRombel instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $ringkasan = $ringkasan ?? [
            'presensi_siswa' => null,
            'presensi_pendidik' => null,
            'hari_efektif' => null,
        ];
        $urlIndex = route('kepala.rekap_absensi.index');
        $urlPdf = route('kepala.rekap_absensi.pdf', request()->query());
    @endphp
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
                Parameter Analisis Presensi
            </span>
            <small>Juknis Ditjen Pendis Kemenag RI</small>
        </div>
        <div class="ks-attendance-filter-row">
            <label>
                <span>Periode Kalender</span>
                <select name="periode" aria-label="Periode Kalender">
                    <option value="">Pilih periode</option>
                    @foreach ($daftarPeriode as $periode)
                        @php
                            $val = data_get($periode, 'nilai') ?? data_get($periode, 'kode') ?? data_get($periode, 'id') ?? (is_string($periode) ? $periode : '');
                            $lbl = data_get($periode, 'label') ?? data_get($periode, 'nama') ?? $val;
                        @endphp
                        <option value="{{ $val }}" @selected((string) request('periode') === (string) $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Tingkat / Kelas</span>
                <select name="rombel_id" aria-label="Tingkat atau kelas">
                    <option value="">Semua tingkat</option>
                    @foreach ($daftarRombel as $rombel)
                        <option value="{{ $rombel->id }}" @selected((string) request('rombel_id') === (string) $rombel->id)>{{ $rombel->nama }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                <span>Urutan Matriks</span>
                <select name="urutan" aria-label="Urutan matriks">
                    <option value="kelas_asc" @selected(request('urutan', 'kelas_asc') === 'kelas_asc')>Kelas A-Z</option>
                    <option value="hadir_desc" @selected(request('urutan') === 'hadir_desc')>Hadir tertinggi</option>
                    <option value="hadir_asc" @selected(request('urutan') === 'hadir_asc')>Hadir terendah</option>
                    <option value="alpa_asc" @selected(request('urutan') === 'alpa_asc')>Alpa terendah</option>
                </select>
            </label>
            <button type="submit" class="ks-filter-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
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
        </div>
    </form>

    <section class="ks-panel ks-matrix-card">
        <div class="ks-matrix-title">
            <h2>Matriks Presensi Siswa</h2>
            <a class="ks-primary-button ks-export-button" href="{{ $urlPdf }}" target="_blank" rel="noopener">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span>Export PDF</span>
            </a>
        </div>
        <div class="ks-table-scroll" tabindex="0" role="region" aria-label="Matriks presensi siswa, geser untuk melihat semua kolom">
            <table class="ks-data-table ks-attendance-matrix">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tingkat / Kelas</th>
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
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td><strong>{{ $namaKelas }}</strong></td>
                            <td>{{ $wali }}</td>
                            <td>{{ $totalSiswa }}</td>
                            <td>
                                <div class="ks-metric-cell">
                                    <div class="ks-metric-track"><i class="is-hadir" style="width: {{ min(100, max(0, (float) $hadirPct)) }}%;"></i></div>
                                    <span>{{ number_format((float) $hadirPct, 1) }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="ks-metric-cell">
                                    <div class="ks-metric-track"><i class="is-izin" style="width: {{ min(100, max(0, (float) $izinPct)) }}%;"></i></div>
                                    <span>{{ number_format((float) $izinPct, 1) }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="ks-metric-cell">
                                    <div class="ks-metric-track"><i class="is-sakit" style="width: {{ min(100, max(0, (float) $sakitPct)) }}%;"></i></div>
                                    <span>{{ number_format((float) $sakitPct, 1) }}%</span>
                                </div>
                            </td>
                            <td>
                                <div class="ks-metric-cell">
                                    <div class="ks-metric-track"><i class="is-alpa" style="width: {{ min(100, max(0, (float) $alpaPct)) }}%;"></i></div>
                                    <span>{{ number_format((float) $alpaPct, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="ks-empty-state">
                                    <strong>Belum Ada Data Rekapitulasi Terpilih</strong>
                                    <p>Pilih rentang periode dan parameter filter untuk<br> mengkalkulasi
                                        rekapitulasi kehadiran madrasah.</p>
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
                <div class="ks-pagination"><button type="button"
                        disabled>&lt;</button><span>{{ $matriksRombel->isEmpty() ? 0 : 1 }}</span><button type="button"
                        disabled>&gt;</button></div>
            @endif
        </footer>
    </section>
@endsection
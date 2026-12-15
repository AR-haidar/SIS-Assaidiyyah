@extends('wali-kelas.layout')
@section('title', 'Presensi & Absensi Kelas')

@section('content')
    @php
        $rekapSiswa = collect($rekapSiswa ?? []);
        $rataRataKelas =
            $rataRataKelas ??
            ($rekapSiswa->isNotEmpty() ? number_format((float) $rekapSiswa->avg('persentase'), 1) : null);
        $siswaHadirPenuh =
            $siswaHadirPenuh ??
            ($rekapSiswa->isNotEmpty() ? $rekapSiswa->where('persentase', '>=', 100)->count() : null);

        $distribusiMingguan = collect($distribusiMingguan ?? []);
        $komposisiStatus = $komposisiStatus ?? [
            'total' => 0,
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpa' => 0,
            'hadir_persen' => 0.0,
            'izin_persen' => 0.0,
            'sakit_persen' => 0.0,
            'alpa_persen' => 0.0,
        ];
        $adaDataGrafik = (int) ($komposisiStatus['total'] ?? 0) > 0;

        $bulanTerpilih = (string) ($bulan ?? request('bulan', ''));
        $tahunTerpilih = (string) ($tahun ?? request('tahun', ''));
        $rombelAktif = $rombelTerpilih ?? ($rombel ?? null);
        $rombelNama = $rombelAktif?->nama ?? ($rombelLabel ?? '-');

        $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
            ? route('wali_kelas.presensi.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi-absensi.index')
                ? route('wali_kelas.presensi-absensi.index')
                : url('/wali-kelas/presensi-absensi'));

        $urlInputHarian = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.siswa.index')
            ? route('wali_kelas.presensi.siswa.index', [
                'rombel_id' => $rombelAktif?->id,
                'tanggal' => now()->format('Y-m-d'),
            ])
            : url('/wali-kelas/presensi/siswa');
    @endphp

    <section class="wali-section">
        <header class="wali-page-heading">
            <div>
                <h1>Rekapitulasi Kehadiran Kelas</h1>
                <p>Akumulasi persentase dan rekapitulasi kehadiran
                    siswa{{ $rombelNama !== '-' ? ' kelas ' . $rombelNama : '' }}.</p>
            </div>

            <a href="{{ $urlInputHarian }}" class="wali-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Input Presensi Harian</span>
            </a>
        </header>

        <section class="wali-card" aria-label="Filter periode rekapitulasi">
            <div class="wali-card-body">
                <form method="GET" action="{{ $presensiUrl }}" class="wali-inline-filter" data-live-search-form
                    data-live-target="#wali-presensi-results">
                    <div class="wali-field-group">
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

                    <div class="wali-field-group wali-field-group--compact">
                        <label for="tahun">Tahun</label>
                        <input id="tahun" type="number" name="tahun" value="{{ $tahunTerpilih }}"
                            placeholder="{{ date('Y') }}" min="2020" max="2035">
                    </div>
                </form>
            </div>
        </section>

        <div id="wali-presensi-results" class="wali-stack">
            <section class="wali-kpi-grid wali-kpi-grid--2" aria-label="Ringkasan kehadiran kelas">
                <article class="wali-kpi-card">
                    <span class="wali-kpi-icon is-green" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                    </span>
                    <div class="wali-kpi-meta">
                        <span>RATA-RATA KEHADIRAN KELAS</span>
                        <strong>{{ $rataRataKelas !== null ? $rataRataKelas : '-' }} <small>%</small></strong>
                    </div>
                </article>

                <article class="wali-kpi-card">
                    <span class="wali-kpi-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </span>
                    <div class="wali-kpi-meta">
                        <span>SISWA HADIR PENUH (100%)</span>
                        <strong>{{ $siswaHadirPenuh !== null ? $siswaHadirPenuh : '-' }} <small>Siswa</small></strong>
                    </div>
                </article>
            </section>

            <div class="wali-presensi-workspace">
                <section class="wali-card" aria-labelledby="attendanceChartTitle">
                    <header class="wali-card-head">
                        <div>
                            <h2 id="attendanceChartTitle">Distribusi Presensi Bulanan</h2>
                            <p class="wali-card-sub">
                                {{ $adaDataGrafik ? 'Persentase real-time dari ' . number_format($komposisiStatus['total'], 0, ',', '.') . ' catatan presensi' : 'Menunggu pencatatan presensi kelas' }}
                            </p>
                        </div>
                    </header>

                    <div class="wali-card-body">
                        <div class="wali-chart-canvas" role="group"
                            aria-label="Grafik distribusi kehadiran mingguan">
                            <div class="wali-chart-yaxis" aria-hidden="true">
                                <span>100%</span>
                                <span>75%</span>
                                <span>50%</span>
                                <span>25%</span>
                                <span>0%</span>
                            </div>
                            <div class="wali-chart-plot">
                                <div class="wali-chart-grid" aria-hidden="true">
                                    <i></i><i></i><i></i><i></i><i></i>
                                </div>

                                @if ($adaDataGrafik && $distribusiMingguan->isNotEmpty())
                                    <div class="wali-chart-groups">
                                        @foreach ($distribusiMingguan as $minggu)
                                            @php
                                                $pH = (float) ($minggu['hadir_persen'] ?? 0);
                                                $pI = (float) ($minggu['izin_persen'] ?? 0);
                                                $pS = (float) ($minggu['sakit_persen'] ?? 0);
                                                $pA = (float) ($minggu['alpa_persen'] ?? 0);
                                                $adaMinggu = (int) ($minggu['total'] ?? 0) > 0;
                                            @endphp
                                            <div class="wali-chart-week">
                                                <div class="wali-chart-bars">
                                                    <span class="wali-bar is-hadir {{ $pH <= 0 ? 'is-zero' : '' }}"
                                                        style="height: {{ $pH > 0 ? max(4, min(100, $pH)) : 0 }}%;"
                                                        data-tooltip="{{ $minggu['label'] }} · Hadir: {{ $minggu['hadir'] }} ({{ number_format($pH, 1, ',', '.') }}%)"
                                                        aria-label="{{ $minggu['label'] }} Hadir {{ $minggu['hadir'] }} ({{ number_format($pH, 1, ',', '.') }}%)"
                                                        @if ($pH > 0) tabindex="0" @endif></span>
                                                    <span class="wali-bar is-izin {{ $pI <= 0 ? 'is-zero' : '' }}"
                                                        style="height: {{ $pI > 0 ? max(4, min(100, $pI)) : 0 }}%;"
                                                        data-tooltip="{{ $minggu['label'] }} · Izin: {{ $minggu['izin'] }} ({{ number_format($pI, 1, ',', '.') }}%)"
                                                        aria-label="{{ $minggu['label'] }} Izin {{ $minggu['izin'] }} ({{ number_format($pI, 1, ',', '.') }}%)"
                                                        @if ($pI > 0) tabindex="0" @endif></span>
                                                    <span class="wali-bar is-sakit {{ $pS <= 0 ? 'is-zero' : '' }}"
                                                        style="height: {{ $pS > 0 ? max(4, min(100, $pS)) : 0 }}%;"
                                                        data-tooltip="{{ $minggu['label'] }} · Sakit: {{ $minggu['sakit'] }} ({{ number_format($pS, 1, ',', '.') }}%)"
                                                        aria-label="{{ $minggu['label'] }} Sakit {{ $minggu['sakit'] }} ({{ number_format($pS, 1, ',', '.') }}%)"
                                                        @if ($pS > 0) tabindex="0" @endif></span>
                                                    <span class="wali-bar is-alpa {{ $pA <= 0 ? 'is-zero' : '' }}"
                                                        style="height: {{ $pA > 0 ? max(4, min(100, $pA)) : 0 }}%;"
                                                        data-tooltip="{{ $minggu['label'] }} · Alpa: {{ $minggu['alpa'] }} ({{ number_format($pA, 1, ',', '.') }}%)"
                                                        aria-label="{{ $minggu['label'] }} Alpa {{ $minggu['alpa'] }} ({{ number_format($pA, 1, ',', '.') }}%)"
                                                        @if ($pA > 0) tabindex="0" @endif></span>
                                                </div>
                                                <span class="wali-chart-week-label" title="{{ $minggu['rentang'] }}">
                                                    {{ $minggu['label'] }}
                                                </span>
                                                <small class="wali-chart-week-sub">
                                                    {{ $adaMinggu ? $minggu['total'] . ' log' : '—' }}
                                                </small>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="wali-chart-empty">
                                        Belum ada data presensi pada periode terpilih.
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if ($adaDataGrafik)
                            <div class="wali-chart-composition" aria-label="Komposisi total kehadiran periode terpilih">
                                <div class="wali-composition-head">
                                    <span>Komposisi Periode Terpilih</span>
                                    <strong>{{ number_format((float) $komposisiStatus['hadir_persen'], 1, ',', '.') }}% Hadir</strong>
                                </div>
                                <div class="wali-composition-track">
                                    @if ($komposisiStatus['hadir_persen'] > 0)
                                        <span class="is-hadir"
                                            style="width: {{ $komposisiStatus['hadir_persen'] }}%;"
                                            title="Hadir {{ number_format((float) $komposisiStatus['hadir_persen'], 1, ',', '.') }}%"></span>
                                    @endif
                                    @if ($komposisiStatus['izin_persen'] > 0)
                                        <span class="is-izin"
                                            style="width: {{ $komposisiStatus['izin_persen'] }}%;"
                                            title="Izin {{ number_format((float) $komposisiStatus['izin_persen'], 1, ',', '.') }}%"></span>
                                    @endif
                                    @if ($komposisiStatus['sakit_persen'] > 0)
                                        <span class="is-sakit"
                                            style="width: {{ $komposisiStatus['sakit_persen'] }}%;"
                                            title="Sakit {{ number_format((float) $komposisiStatus['sakit_persen'], 1, ',', '.') }}%"></span>
                                    @endif
                                    @if ($komposisiStatus['alpa_persen'] > 0)
                                        <span class="is-alpa"
                                            style="width: {{ $komposisiStatus['alpa_persen'] }}%;"
                                            title="Alpa {{ number_format((float) $komposisiStatus['alpa_persen'], 1, ',', '.') }}%"></span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="wali-legend-grid" aria-label="Legenda status presensi">
                            <span>
                                <i class="dot-hadir"></i>
                                <span>Hadir (H)</span>
                                <b>{{ $adaDataGrafik ? number_format((float) $komposisiStatus['hadir_persen'], 1, ',', '.') . '%' : '-%' }}</b>
                            </span>
                            <span>
                                <i class="dot-izin"></i>
                                <span>Izin (I)</span>
                                <b>{{ $adaDataGrafik ? number_format((float) $komposisiStatus['izin_persen'], 1, ',', '.') . '%' : '-%' }}</b>
                            </span>
                            <span>
                                <i class="dot-sakit"></i>
                                <span>Sakit (S)</span>
                                <b>{{ $adaDataGrafik ? number_format((float) $komposisiStatus['sakit_persen'], 1, ',', '.') . '%' : '-%' }}</b>
                            </span>
                            <span>
                                <i class="dot-alpa"></i>
                                <span>Alpa (A)</span>
                                <b>{{ $adaDataGrafik ? number_format((float) $komposisiStatus['alpa_persen'], 1, ',', '.') . '%' : '-%' }}</b>
                            </span>
                        </div>
                    </div>
                </section>

                <section class="wali-card" aria-labelledby="attendanceTableTitle">
                    <header class="wali-card-head">
                        <div>
                            <h2 id="attendanceTableTitle">Rekapitulasi Presensi per Siswa</h2>
                            <p class="wali-card-sub">Rincian akumulasi status kehadiran masing-masing siswa.</p>
                        </div>
                    </header>

                    <div class="wali-table-wrap">
                        <table class="wali-table">
                            <thead>
                                <tr>
                                    <th class="is-center" style="width:52px;">No</th>
                                    <th>Nama Siswa</th>
                                    <th class="is-center">Hadir</th>
                                    <th class="is-center">Izin</th>
                                    <th class="is-center">Sakit</th>
                                    <th class="is-center">Alpa</th>
                                    <th class="is-center">% Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rekapSiswa as $idx => $baris)
                                    @php
                                        $persen = (float) ($baris['persentase'] ?? 0);
                                        $persenClass = $persen >= 90 ? 'is-lunas' : ($persen >= 75 ? 'is-pending' : 'is-unpaid');
                                    @endphp
                                    <tr>
                                        <td class="is-center">{{ $idx + 1 }}</td>
                                        <td><strong>{{ $baris['nama_lengkap'] ?? '-' }}</strong></td>
                                        <td class="is-center">{{ (int) ($baris['hadir'] ?? 0) }}</td>
                                        <td class="is-center">{{ (int) ($baris['izin'] ?? 0) }}</td>
                                        <td class="is-center">{{ (int) ($baris['sakit'] ?? 0) }}</td>
                                        <td class="is-center">{{ (int) ($baris['alpa'] ?? 0) }}</td>
                                        <td class="is-center">
                                            <span class="wali-pill {{ $persenClass }}">
                                                {{ number_format($persen, 1) }}%
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="wali-empty-cell">
                                            <strong>Belum Ada Data Rekapitulasi Terpilih</strong>
                                            <p>Pilih rentang bulan untuk mengkalkulasi kehadiran siswa kelas binaan
                                                secara menyeluruh.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <footer class="wali-card-foot">
                        <span>Menampilkan <strong>{{ $rekapSiswa->count() }}</strong> dari
                            <strong>{{ $rekapSiswa->count() }}</strong> data</span>
                    </footer>
                </section>
            </div>
        </div>
    </section>
@endsection

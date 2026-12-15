@extends('kepala-sekolah.layout')
@section('title', 'Dashboard Kepala Sekolah')
@section('page-class', 'ks-dashboard-page')
@section('content')
    @php
        $ringkasan = $ringkasan ?? [];
        $rekapPresensi = $rekapPresensi ?? [];
        $keuangan = $keuangan ?? [];
        $rekapPerKelas = $rekapPerKelas ?? collect();
        $trenPresensi = $trenPresensi ?? collect();
        $daftarPengumuman = $daftarPengumuman ?? collect();
        $daftarBulan = $daftarBulan ?? [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $bulanTerpilih = (string) request('bulan', '');

        $dashboardUrl = route('kepala.dashboard');
        $pengumumanIndexUrl = route('kepala.pengumuman.index');
        $pengumumanCreateUrl = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.create')
            ? route('kepala.pengumuman.create')
            : null;

        $progressKeuangan = min(100, max(0, (float) ($keuangan['persentase'] ?? 0)));
    @endphp
    <header class="ks-page-heading">
        <h1>Dashboard Kepala MI Assaidiyyah</h1>
        <p>Ringkasan pemantauan terpadu presensi madrasah, ketercapaian pembayaran Infaq dan tagihan lain, serta edaran
            resmi.</p>
    </header>

    <section class="ks-summary-grid" aria-label="Ringkasan madrasah">
        <article class="ks-summary-card">
            <span>PRESENSI SISWA HARIAN</span>
            <strong>{{ isset($ringkasan['presensi_siswa']) ? number_format((float) $ringkasan['presensi_siswa'], 1) . ' %' : '- %' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>KEHADIRAN GURU &amp; STAF HARIAN</span>
            <strong>{{ isset($ringkasan['presensi_pendidik']) ? number_format((float) $ringkasan['presensi_pendidik'], 1) . ' %' : '- %' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>REALISASI INFAQ &amp; TAGIHAN SEMESTER INI</span>
            <strong>{{ isset($ringkasan['realisasi_keuangan']) ? 'Rp ' . number_format((float) $ringkasan['realisasi_keuangan'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
        <article class="ks-summary-card">
            <span>TUNGGAKAN TAGIHAN BERJALAN</span>
            <strong>{{ isset($ringkasan['tunggakan_keuangan']) ? 'Rp ' . number_format((float) $ringkasan['tunggakan_keuangan'], 0, ',', '.') : 'Rp -' }}</strong>
        </article>
    </section>

    <div class="ks-dashboard-grid">
        <div class="ks-dashboard-primary">
            <section class="ks-panel ks-attendance-panel">
                <div class="ks-panel-heading">
                    <div>
                        <h2>Rekapitulasi Presensi</h2>
                        <p>Pantauan komparatif harian siswa dan pendidik</p>
                    </div>
                    <form method="GET" action="{{ $dashboardUrl }}">
                        <label class="ks-compact-select">
                            <span class="sr-only">Pilih bulan</span>
                            <select name="bulan" aria-label="Pilih bulan" onchange="this.form.submit()">
                                <option value="">Bulan</option>
                                @foreach ($daftarBulan as $angkaBulan => $namaBulan)
                                    <option value="{{ $angkaBulan }}" @selected($bulanTerpilih === (string) $angkaBulan)>{{ $namaBulan }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </form>
                </div>
                <div class="ks-chart-series-legend" aria-hidden="true">
                    <span><i class="ks-series-dot ks-series-dot--siswa"></i>Siswa</span>
                    <span><i class="ks-series-dot ks-series-dot--pendidik"></i>Pendidik</span>
                </div>
                <p class="ks-chart-caption">Perbandingan harian kehadiran <b class="is-siswa">siswa</b> dan <b class="is-pendidik">pendidik</b> (%)</p>
                <div class="ks-attendance-chart" role="group" aria-label="Grafik persentase kehadiran harian siswa dan pendidik">
                    <div class="ks-chart-lines"><i></i><i></i><i></i><i></i><i></i></div>
                    <div class="ks-chart-bars">
                        @forelse ($trenPresensi as $titik)
                            @php
                                $nilaiSiswa = $titik['siswa'] ?? null;
                                $nilaiPendidik = $titik['pendidik'] ?? null;
                                $tooltipSiswa = 'Siswa · '.$titik['label'].' · '.($nilaiSiswa === null ? 'belum ada data' : number_format((float) $nilaiSiswa, 1, ',', '.').'%');
                                $tooltipPendidik = 'Pendidik · '.$titik['label'].' · '.($nilaiPendidik === null ? 'belum ada data' : number_format((float) $nilaiPendidik, 1, ',', '.').'%');
                            @endphp
                            <div class="ks-chart-day">
                                <div class="ks-chart-columns">
                                    <i class="ks-chart-bar ks-chart-bar--siswa {{ $nilaiSiswa === null ? 'is-empty' : '' }}"
                                        style="height: {{ $nilaiSiswa === null ? 0 : max(2, min(100, (float) $nilaiSiswa)) }}%;"
                                        data-tooltip="{{ $tooltipSiswa }}" aria-label="{{ $tooltipSiswa }}" role="img"
                                        @if ($nilaiSiswa !== null) tabindex="0" @endif></i>
                                    <i class="ks-chart-bar ks-chart-bar--pendidik {{ $nilaiPendidik === null ? 'is-empty' : '' }}"
                                        style="height: {{ $nilaiPendidik === null ? 0 : max(2, min(100, (float) $nilaiPendidik)) }}%;"
                                        data-tooltip="{{ $tooltipPendidik }}" aria-label="{{ $tooltipPendidik }}" role="img"
                                        @if ($nilaiPendidik !== null) tabindex="0" @endif></i>
                                </div>
                                <span>{{ $titik['label'] }}</span>
                            </div>
                        @empty
                            <div class="ks-chart-empty">Belum ada data presensi untuk periode ini.</div>
                        @endforelse
                    </div>
                </div>
                <div class="ks-attendance-status-heading">
                    <strong>Status Kehadiran Siswa</strong>
                    <span>Komposisi periode terpilih</span>
                </div>
                <div class="ks-attendance-legend" aria-label="Komposisi status kehadiran siswa">
                    <span><i class="ks-dot hadir"></i>Hadir
                        (H)<b>{{ isset($rekapPresensi['hadir_persen']) ? number_format((float) $rekapPresensi['hadir_persen'], 1) . ' %' : '- %' }}</b></span>
                    <span><i class="ks-dot izin"></i>Izin
                        (I)<b>{{ isset($rekapPresensi['izin_persen']) ? number_format((float) $rekapPresensi['izin_persen'], 1) . ' %' : '- %' }}</b></span>
                    <span><i
                            class="ks-dot sakit"></i>Sakit<b>{{ isset($rekapPresensi['sakit_persen']) ? number_format((float) $rekapPresensi['sakit_persen'], 1) . ' %' : '- %' }}</b></span>
                    <span><i
                            class="ks-dot alpa"></i>Alpa<b>{{ isset($rekapPresensi['alpa_persen']) ? number_format((float) $rekapPresensi['alpa_persen'], 1) . ' %' : '- %' }}</b></span>
                </div>
            </section>

            <section class="ks-panel ks-finance-summary-panel">
                <h2>Rekapitulasi Keuangan</h2>
                <div class="ks-budget-progress">
                    <div class="ks-finance-metrics">
                        <span>
                            <small>Target RAPBM</small>
                            <b>{{ isset($keuangan['target']) ? 'Rp ' . number_format((float) $keuangan['target'], 0, ',', '.') : 'Rp -' }}</b>
                        </span>
                        <span>
                            <small>Realisasi Kas</small>
                            <b>{{ isset($keuangan['realisasi']) ? 'Rp ' . number_format((float) $keuangan['realisasi'], 0, ',', '.') : 'Rp -' }}</b>
                        </span>
                        <span>
                            <small>Sisa Defisit</small>
                            <b>{{ isset($keuangan['defisit']) ? 'Rp ' . number_format((float) $keuangan['defisit'], 0, ',', '.') : 'Rp -' }}</b>
                        </span>
                    </div>
                    <div class="ks-progress-heading">
                        <span>Progress Pengumpulan</span>
                        <b>{{ isset($keuangan['persentase']) ? number_format((float) $keuangan['persentase'], 1) . '%' : '-%' }}</b>
                    </div>
                    <div class="ks-progress-track" role="progressbar" aria-label="Progress pengumpulan pembayaran"
                        aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progressKeuangan }}">
                        <i style="width: {{ $progressKeuangan }}%;"></i>
                    </div>
                </div>
                <div class="ks-mini-table-wrap">
                    <table class="ks-mini-table">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Santri</th>
                                <th>Tercapai</th>
                                <th>Rasio</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapPerKelas as $baris)
                                @php
                                    $persenKelas = min(100, max(0, (float) ($baris['persentase'] ?? 0)));
                                @endphp
                                <tr>
                                    <td>Kelas {{ $baris['kelas'] ?? '-' }}</td>
                                    <td>{{ $baris['total_santri'] ?? 0 }}</td>
                                    <td>Rp {{ number_format((float) ($baris['tercapai'] ?? 0), 0, ',', '.') }}</td>
                                    <td>
                                        <div class="ks-mini-progress" title="{{ number_format((float) ($baris['persentase'] ?? 0), 1) }}%">
                                            <i style="width: {{ $persenKelas }}%;"></i>
                                        </div>
                                        <span class="ks-mini-progress-label">{{ number_format((float) ($baris['persentase'] ?? 0), 1) }}%</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="ks-table-empty">Belum ada data keuangan kelas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($rekapPerKelas->isNotEmpty())
                            <tfoot>
                                <tr>
                                    <th>Total</th>
                                    <th>{{ $rekapPerKelas->sum('total_santri') }}</th>
                                    <th>Rp {{ number_format((float) $rekapPerKelas->sum('tercapai'), 0, ',', '.') }}</th>
                                    <th>{{ number_format((float) ($keuangan['persentase'] ?? 0), 1) }}%</th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </section>
        </div>

        <section class="ks-panel ks-announcement-summary">
            <div class="ks-panel-heading">
                <div>
                    <h2>Pengumuman</h2>
                    <p>{{ $daftarPengumuman->count() }} pengumuman terbit untuk seluruh warga madrasah.</p>
                </div>
                <a href="{{ $pengumumanIndexUrl }}">Lihat Semua</a>
            </div>

            @if ($daftarPengumuman->isNotEmpty())
                <div class="ks-announcement-list">
                    @foreach ($daftarPengumuman as $item)
                        @php
                            $detailId = 'ks-announcement-detail-'.$item->id;
                            $tanggalTerbit = !empty($item->tanggal_terbit)
                                ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y')
                                : '-';
                            $kategoriLabel = $item->kategori?->label ?? ($item->kategori?->nama ?? 'Informasi Umum');
                            $labelSasaran = $item->sasaran
                                ->map(function ($sasaran) {
                                    $jenis = $sasaran->jenis_sasaran?->value ?? $sasaran->jenis_sasaran;
                                    return match ($jenis) {
                                        'publik' => 'Semua warga',
                                        'peran' => $sasaran->peran?->nama ?? 'Peran tertentu',
                                        'rombel' => $sasaran->rombel?->nama ?? 'Rombel tertentu',
                                        default => null,
                                    };
                                })
                                ->filter()
                                ->unique()
                                ->take(3)
                                ->implode(', ');
                            $ringkasan = \Illuminate\Support\Str::limit(strip_tags((string) ($item->isi ?? '')), 130);
                        @endphp
                        <article class="ks-dashboard-announcement">
                            <div class="ks-dashboard-announcement__body">
                                <div class="ks-dashboard-announcement__meta">
                                    <span class="ks-status ks-announcement-category">{{ $kategoriLabel }}</span>
                                    @if ($item->disematkan)
                                        <span class="ks-pin-badge">Disematkan</span>
                                    @endif
                                    <span>{{ $tanggalTerbit }}</span>
                                </div>
                                <strong>{{ $item->judul }}</strong>
                                <p>{{ $ringkasan !== '' ? $ringkasan : 'Tidak ada deskripsi.' }}</p>
                                <div class="ks-dashboard-announcement__footer">
                                    <span>{{ $labelSasaran !== '' ? $labelSasaran : 'Semua warga' }}</span>
                                    @if ($item->lampiran->isNotEmpty())
                                        <span>{{ $item->lampiran->count() }} lampiran</span>
                                    @endif
                                </div>
                            </div>
                            <button type="button" class="ks-secondary-button" data-announcement-detail="{{ $detailId }}"
                                aria-haspopup="dialog" aria-label="Lihat detail pengumuman {{ $item->judul }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <span>Lihat Detail</span>
                            </button>
                        </article>

                        <dialog id="{{ $detailId }}" class="guru-announcement-dialog ks-announcement-dialog"
                            aria-labelledby="{{ $detailId }}-title">
                            <div class="guru-announcement-dialog__header">
                                <div>
                                    <span class="guru-announcement-dialog__meta">{{ $kategoriLabel }} &bull;
                                        {{ $tanggalTerbit }}</span>
                                    <h2 id="{{ $detailId }}-title">{{ $item->judul }}</h2>
                                </div>
                                <form method="dialog">
                                    <button type="submit" class="guru-announcement-dialog__close">Tutup</button>
                                </form>
                            </div>
                            <div class="guru-announcement-dialog__body">
                                {!! nl2br(e(strip_tags((string) ($item->isi ?? 'Tidak ada deskripsi.')))) !!}
                                @if ($item->nomor_surat)
                                    <p class="ks-announcement-dialog__extra">Nomor surat: {{ $item->nomor_surat }}</p>
                                @endif
                                @if ($item->tayang_selesai)
                                    <p class="ks-announcement-dialog__extra">Tayang hingga:
                                        {{ \Illuminate\Support\Carbon::parse($item->tayang_selesai)->translatedFormat('d M Y') }}
                                    </p>
                                @endif
                                @if ($item->lampiran->isNotEmpty())
                                    <div class="ks-announcement-dialog__attachments">
                                        <strong>Lampiran</strong>
                                        @foreach ($item->lampiran as $lampiran)
                                            <a href="{{ route('kepala.pengumuman.lampiran', ['pengumuman' => $item, 'berkas' => $lampiran]) }}"
                                                target="_blank" rel="noopener">
                                                {{ $lampiran->nama_asli ?? $lampiran->nama ?? 'Berkas lampiran' }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </dialog>
                    @endforeach
                </div>
            @else
                <div class="ks-announcement-empty">
                    <span class="shared-announcement-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg"
                            width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                            <path d="M18 9a4 4 0 0 1 0 6" />
                        </svg></span>
                    <strong>Belum Ada Pengumuman Diterbitkan</strong>
                    <p>Pengumuman dan instruksi resmi Kepala Madrasah akan tampil di sini untuk siswa dan dewan guru.</p>
                </div>
            @endif
            @if ($pengumumanCreateUrl)
                <a class="ks-primary-button" href="{{ $pengumumanCreateUrl }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Buat Pengumuman Baru</span>
                </a>
            @endif
        </section>
    </div>
@endsection
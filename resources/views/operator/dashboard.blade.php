@extends('operator.layout')
@section('title', 'Dashboard Operator')
@section('page-class', 'operator-dashboard-page')
@section('content')
    @php
        $statistik = $statistik ?? [];
        $aktivitasTerbaru = $aktivitasTerbaru ?? collect();
        $pengumumanAktif = $pengumumanAktif ?? collect();
        $daftarModul = $daftarModul ?? [
            'siswa' => 'Kesiswaan',
            'pegawai' => 'Kepegawaian',
            'akademik' => 'Akademik & Presensi',
            'pengumuman' => 'Pengumuman',
            'keuangan' => 'Keuangan',
            'akun' => 'Akun & Akses',
            'sekolah' => 'Data Sekolah',
        ];
        $daftarPeriode = $daftarPeriode ?? [
            'hari_ini' => 'Hari Ini',
            '7_hari' => '7 Hari Terakhir',
            '30_hari' => '30 Hari Terakhir',
        ];

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('operator.dashboard')
            ? route('operator.dashboard')
            : url('/operator');
        $siswaCreateUrl = \Illuminate\Support\Facades\Route::has('operator.siswa.create')
            ? route('operator.siswa.create')
            : (\Illuminate\Support\Facades\Route::has('operator.siswa.index')
                ? route('operator.siswa.index')
                : url('/operator/data-siswa'));
        $pegawaiCreateUrl = \Illuminate\Support\Facades\Route::has('operator.pegawai.create')
            ? route('operator.pegawai.create')
            : (\Illuminate\Support\Facades\Route::has('operator.pegawai.index')
                ? route('operator.pegawai.index')
                : url('/operator/data-guru'));
        $waliKelasUrl = \Illuminate\Support\Facades\Route::has('operator.wali-kelas.index')
            ? route('operator.wali-kelas.index')
            : (\Illuminate\Support\Facades\Route::has('operator.pegawai.index')
                ? route('operator.pegawai.index')
                : url('/operator/data-guru'));
        $sekolahUrl = \Illuminate\Support\Facades\Route::has('operator.sekolah.edit')
            ? route('operator.sekolah.edit')
            : url('/operator/data-sekolah');
        $pengumumanIndexUrl = \Illuminate\Support\Facades\Route::has('operator.pengumuman.index')
            ? route('operator.pengumuman.index')
            : url('/operator/pengumuman');
        $pengumumanCreateUrl = \Illuminate\Support\Facades\Route::has('operator.pengumuman.create')
            ? route('operator.pengumuman.create')
            : $pengumumanIndexUrl;

        $isPaginator = $aktivitasTerbaru instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $kataKunci = (string) request('search', '');
        $modulAktif = (string) request('modul', '');
        $periodeAktif = (string) request('periode', '');
    @endphp

    <section class="operator-dash">
        <header class="operator-page-heading">
            <h1>Dashboard Administrasi Operator</h1>
            <p>Pusat kendali pengelolaan data pokok MI Assaidiyyah, kesiswaan, kepegawaian, dan pengumuman resmi lembaga.</p>
        </header>

        {{-- Kartu Ringkasan Statistik (4 Kolom) --}}
        <section class="operator-dash-stats" aria-label="Ringkasan administrasi">
            <article class="operator-stat-card">
                <span class="operator-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>TOTAL SISWA TERDAFTAR</span>
                    <strong>{{ isset($statistik['total_siswa']) ? number_format((int) $statistik['total_siswa'], 0, ',', '.') : '-' }} <small>Siswa</small></strong>
                </div>
            </article>

            <article class="operator-stat-card">
                <span class="operator-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>PENDIDIK &amp; TENAGA KEPENDIDIKAN</span>
                    <strong>{{ isset($statistik['total_gtk']) ? number_format((int) $statistik['total_gtk'], 0, ',', '.') : (isset($statistik['total_pegawai']) ? number_format((int) $statistik['total_pegawai'], 0, ',', '.') : '-') }} <small>GTK</small></strong>
                </div>
            </article>

            <article class="operator-stat-card">
                <span class="operator-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                        <path d="M9 9v.01M9 13v.01M9 17v.01" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>KELAS / ROMBEL</span>
                    <strong>{{ isset($statistik['total_kelas']) ? number_format((int) $statistik['total_kelas'], 0, ',', '.') : (isset($statistik['total_rombel']) ? number_format((int) $statistik['total_rombel'], 0, ',', '.') : '-') }} <small>Kelas</small></strong>
                </div>
            </article>

            <article class="operator-stat-card">
                <span class="operator-stat-icon is-purple" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                        <path d="M18 9a4 4 0 0 1 0 6" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>PENGUMUMAN AKTIF</span>
                    <strong>{{ isset($statistik['pengumuman_aktif']) ? number_format((int) $statistik['pengumuman_aktif'], 0, ',', '.') : '-' }} <small>Terbit</small></strong>
                </div>
            </article>
        </section>

        {{-- Konten Utama 2 Kolom --}}
        <div class="operator-dash-grid">
            <section class="operator-panel operator-activity-panel" aria-label="Aktivitas administrasi terbaru">
                <div class="operator-panel-heading">
                    <div>
                        <h2>Aktivitas Administrasi Terbaru</h2>
                        <p>Rekam jejak perubahan data kesiswaan, kepegawaian, presensi, dan pengumuman</p>
                    </div>
                </div>

                <form method="GET" action="{{ $dashboardUrl }}" class="operator-dash-filters" id="operator-dash-filter-form"
                    data-live-search-form data-live-target="#operator-activity-results">
                    <label class="operator-input-group operator-input-group--search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="search" value="{{ $kataKunci }}"
                            placeholder="Cari kata kunci aktivitas..." aria-label="Cari aktivitas">
                    </label>

                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                        </svg>
                        <select name="modul" aria-label="Pilih modul">
                            <option value="">Semua Modul</option>
                            @foreach ($daftarModul as $kodeModul => $labelModul)
                                <option value="{{ $kodeModul }}" @selected($modulAktif === (string) $kodeModul)>{{ $labelModul }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <select name="periode" aria-label="Pilih periode">
                            <option value="">Semua Periode</option>
                            @foreach ($daftarPeriode as $kodePeriode => $labelPeriode)
                                <option value="{{ $kodePeriode }}" @selected($periodeAktif === (string) $kodePeriode)>{{ $labelPeriode }}</option>
                            @endforeach
                        </select>
                    </label>
                </form>

                <div id="operator-activity-results">
                <div class="operator-table-scroll">
                    <table class="operator-data-table operator-activity-table">
                        <thead>
                            <tr>
                                <th class="is-center" style="width: 56px;">No</th>
                                <th>Waktu</th>
                                <th>Aktivitas / Perubahan</th>
                                <th class="is-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($aktivitasTerbaru as $index => $log)
                                @php
                                    $nomor = $isPaginator ? $aktivitasTerbaru->firstItem() + $index : $index + 1;
                                    $waktuLog = $log->waktu ?? ($log->created_at ?? ($log->dibuat_pada ?? null));
                                    $aksiMentah = strtolower((string) ($log->aksi ?? ''));
                                    $statusLog =
                                        $log->status ??
                                        ucfirst(str_replace('_', ' ', (string) ($log->aksi ?? 'Tercatat')));
                                    $statusTone = match (true) {
                                        str_contains($aksiMentah, 'logout') || str_contains($aksiMentah, 'keluar') => 'is-slate',
                                        str_contains($aksiMentah, 'hapus') || str_contains($aksiMentah, 'delete') || str_contains($aksiMentah, 'arsip') || str_contains($aksiMentah, 'tolak') => 'is-red',
                                        str_contains($aksiMentah, 'ubah') || str_contains($aksiMentah, 'edit') || str_contains($aksiMentah, 'update') || str_contains($aksiMentah, 'perbarui') || str_contains($aksiMentah, 'reset') => 'is-amber',
                                        str_contains($aksiMentah, 'login') || str_contains($aksiMentah, 'masuk') || str_contains($aksiMentah, 'buat') || str_contains($aksiMentah, 'tambah') || str_contains($aksiMentah, 'simpan') || str_contains($aksiMentah, 'terbit') || str_contains($aksiMentah, 'verifikasi') || str_contains($aksiMentah, 'valid') || str_contains($aksiMentah, 'setuju') => 'is-green',
                                        default => 'is-blue',
                                    };
                                @endphp
                                <tr>
                                    <td class="is-center">{{ $nomor }}</td>
                                    <td class="is-nowrap">{{ !empty($waktuLog) ? \Illuminate\Support\Carbon::parse($waktuLog)->translatedFormat('d M Y, H:i') : '-' }}</td>
                                    <td>{{ $log->ringkasan ?? ($log->deskripsi ?? '-') }}</td>
                                    <td class="is-center"><span class="operator-badge-status {{ $statusTone }}">{{ $statusLog }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="operator-empty-cell">
                                        <strong>Belum Ada Aktivitas Tercatat</strong>
                                        <p>Seluruh riwayat penambahan siswa, perubahan GTK, dan penerbitan pengumuman akan tercatat secara kronologis di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="operator-table-foot">
                    <span>
                        Menampilkan <strong>{{ $aktivitasTerbaru->count() }}</strong>{{ $isPaginator ? ' dari ' . $aktivitasTerbaru->total() : '' }} aktivitas
                    </span>
                    @if ($isPaginator && $aktivitasTerbaru->hasPages())
                        <div>{{ $aktivitasTerbaru->links() }}</div>
                    @endif
                </footer>
                </div>
            </section>

            <div class="operator-side">
                {{-- Card Pengumuman: diselaraskan penuh dengan role Kepala Sekolah --}}
                <section class="operator-panel operator-announcement-summary" aria-label="Pengumuman aktif">
                    <div class="operator-panel-heading">
                        <div>
                            <h2>Pengumuman</h2>
                            <p>{{ $pengumumanAktif->count() }} pengumuman terbit untuk seluruh warga madrasah.</p>
                        </div>
                        <a href="{{ $pengumumanIndexUrl }}">Lihat Semua</a>
                    </div>

                    @if ($pengumumanAktif->isNotEmpty())
                        <div class="operator-announcement-list">
                            @foreach ($pengumumanAktif as $item)
                                @php
                                    $detailId = 'operator-announcement-detail-' . $item->id;
                                    $tanggalTerbit = !empty($item->tanggal_terbit)
                                        ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y')
                                        : '-';
                                    $kategoriLabel = $item->kategori?->label ?? ($item->kategori?->nama ?? 'Informasi Umum');
                                    $labelSasaran = ($item->sasaran ?? collect())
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
                                <article class="operator-dashboard-announcement">
                                    <div class="operator-dashboard-announcement__body">
                                        <div class="operator-dashboard-announcement__meta">
                                            <span class="operator-announcement-category">{{ $kategoriLabel }}</span>
                                            @if ($item->disematkan)
                                                <span class="operator-pin-badge">Disematkan</span>
                                            @endif
                                            <span>{{ $tanggalTerbit }}</span>
                                        </div>
                                        <strong>{{ $item->judul }}</strong>
                                        <p>{{ $ringkasan !== '' ? $ringkasan : 'Tidak ada deskripsi.' }}</p>
                                        <div class="operator-dashboard-announcement__footer">
                                            <span>{{ $labelSasaran !== '' ? $labelSasaran : 'Semua warga' }}</span>
                                            @if ($item->lampiran && $item->lampiran->isNotEmpty())
                                                <span>{{ $item->lampiran->count() }} lampiran</span>
                                            @endif
                                        </div>
                                    </div>
                                    <button type="button" class="operator-table-btn operator-table-btn--primary"
                                        data-announcement-detail="{{ $detailId }}" aria-haspopup="dialog"
                                        aria-label="Lihat detail pengumuman {{ $item->judul }}">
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
                                    </div>
                                </dialog>
                            @endforeach
                        </div>
                    @else
                        <div class="operator-announcement-empty">
                            <span class="shared-announcement-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                    <path d="M18 9a4 4 0 0 1 0 6" />
                                </svg>
                            </span>
                            <strong>Belum Ada Pengumuman Aktif</strong>
                            <p>Pengumuman internal guru maupun siaran terbuka akan tampil di sini.</p>
                        </div>
                    @endif

                    <a href="{{ $pengumumanCreateUrl }}" class="operator-primary-button operator-btn-block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Buat Pengumuman Baru</span>
                    </a>
                </section>

                <section class="operator-panel operator-quick-panel" aria-label="Akses ringkas operasional">
                    <div class="operator-panel-heading">
                        <div>
                            <h2>Akses Ringkas Operasional</h2>
                            <p>Pintasan cepat modul administrasi harian</p>
                        </div>
                    </div>

                    <div class="operator-quick-links">
                        <a href="{{ $siswaCreateUrl }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="8" r="3" />
                                <path d="M3 20v-1a6 6 0 0 1 12 0v1M19 8v6M16 11h6" />
                            </svg>
                            <span>Input Siswa</span>
                        </a>

                        <a href="{{ $pegawaiCreateUrl }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="8" r="3" />
                                <path d="M3 20v-1a6 6 0 0 1 12 0v1M16 4h5v5M18 10l3-3" />
                            </svg>
                            <span>Input GTK</span>
                        </a>

                        <a href="{{ $sekolahUrl }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                <path d="M9 9v.01M9 13v.01M9 17v.01" />
                            </svg>
                            <span>Data Sekolah</span>
                        </a>

                        <a href="{{ $waliKelasUrl }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <circle cx="12" cy="11" r="3" />
                                <path d="M7 21v-1a5 5 0 0 1 10 0v1M8 2v4M16 2v4" />
                            </svg>
                            <span>Wali Kelas</span>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection

@extends('wali-kelas.layout')
@section('title', 'Dashboard Wali Kelas')

@section('content')
    @php
        $rombelLabel = $rombelLabel ?? ($rombel->nama ?? '-');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($tahunAjaran->kode ?? ($tahunAjaran->nama ?? ($rombel?->tahunAjaran?->kode ?? ($tahunAjaranAktif ?? '2026/2027'))));
        $semesterLabel = $semesterLabel ?? ($semester->nama ?? 'Semester Ganjil');

        $statistik = $statistik ?? [];
        $totalSiswa = $statistik['total_siswa'] ?? ($statistik['jumlah_siswa'] ?? 0);
        $hadirHariIni = $statistik['hadir_hari_ini'] ?? '-';
        $izinSakit = $statistik['izin_sakit'] ?? '-';
        $alpa = $statistik['alpa'] ?? '-';

        $daftarPengumuman = $daftarPengumuman ?? collect();
        $daftarSiswa = $daftarSiswa ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $queryAktif = request()->query();
        $exportXlsxUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard.export')
            ? route('wali_kelas.dashboard.export', array_merge(['format' => 'xlsx'], $queryAktif))
            : url('/wali-kelas/dashboard/export/xlsx') . ($queryAktif ? '?' . http_build_query($queryAktif) : '');
        $exportPdfUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard.export')
            ? route('wali_kelas.dashboard.export', array_merge(['format' => 'pdf'], $queryAktif))
            : url('/wali-kelas/dashboard/export/pdf') . ($queryAktif ? '?' . http_build_query($queryAktif) : '');

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.dashboard')
            ? route('wali_kelas.dashboard')
            : url('/wali-kelas');
        $dataSiswaUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
            ? route('wali_kelas.siswa.index')
            : url('/wali-kelas/data-siswa');
        $presensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
            ? route('wali_kelas.presensi.index')
            : url('/wali-kelas/presensi-absensi');
        $inputPresensiUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.siswa.index')
            ? route('wali_kelas.presensi.siswa.index', ['tanggal' => now()->format('Y-m-d')])
            : $presensiUrl;
        $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.spp.index')
            ? route('wali_kelas.spp.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
                ? route('wali_kelas.keuangan.index')
                : url('/wali-kelas/keuangan-spp'));
    @endphp

    <section class="wali-section">
        <header class="wali-page-heading">
            <div>
                <h1>Dashboard Wali Kelas {{ $rombelLabel !== '-' ? $rombelLabel : '' }}</h1>
                <p>Pusat kendali kelas binaan MI Assaidiyyah &bull; Tahun Ajaran {{ $tahunAjaranLabel }}
                    ({{ $semesterLabel }})</p>
            </div>
        </header>

        <section class="wali-kpi-grid wali-kpi-grid--4" aria-label="Ringkasan siswa dan kehadiran">
            <article class="wali-kpi-card">
                <span class="wali-kpi-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>TOTAL SISWA KELAS BINAAN</span>
                    <strong>{{ is_numeric($totalSiswa) ? number_format((int) $totalSiswa, 0, ',', '.') : $totalSiswa }}@if (is_numeric($totalSiswa)) <small>Siswa</small>@endif</strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>HADIR HARI INI</span>
                    <strong>{{ is_numeric($hadirHariIni) ? number_format((int) $hadirHariIni, 0, ',', '.') : $hadirHariIni }}@if (is_numeric($hadirHariIni)) <small>Siswa</small>@endif</strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>IZIN / SAKIT HARI INI</span>
                    <strong>{{ is_numeric($izinSakit) ? number_format((int) $izinSakit, 0, ',', '.') : $izinSakit }}@if (is_numeric($izinSakit)) <small>Siswa</small>@endif</strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-rose" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>TANPA KETERANGAN</span>
                    <strong>{{ is_numeric($alpa) ? number_format((int) $alpa, 0, ',', '.') : $alpa }}@if (is_numeric($alpa)) <small>Siswa</small>@endif</strong>
                </div>
            </article>
        </section>

        <div class="wali-dash-grid">
            <section class="wali-card" aria-labelledby="waliStudentsTitle">
                <header class="wali-card-head">
                    <div>
                        <h2 id="waliStudentsTitle">Daftar Siswa Kelas Binaan</h2>
                        <p class="wali-card-sub">Ringkasan kehadiran dan status tagihan peserta didik rombel Anda.</p>
                    </div>
                    <div id="wali-dash-export" class="wali-btn-group" aria-label="Pilihan format export rekap">
                        <a href="{{ $exportXlsxUrl }}" class="wali-btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            <span>Export XLSX</span>
                        </a>
                        <a href="{{ $exportPdfUrl }}" class="wali-btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                            <span>Export PDF</span>
                        </a>
                    </div>
                </header>

                <div class="wali-card-toolbar">
                    <form method="GET" action="{{ $dashboardUrl }}" class="wali-filter-grid wali-filter-grid--3"
                        data-live-search-form data-live-target="#wali-dash-export, #wali-dash-siswa-results"
                        aria-label="Filter siswa kelas binaan">
                        <label class="wali-input-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                            <input type="search" name="search" value="{{ request('search', '') }}"
                                placeholder="Cari nama siswa atau NISN..." aria-label="Cari siswa atau NISN">
                        </label>

                        <label class="wali-input-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                            </svg>
                            <select name="jk" aria-label="Filter jenis kelamin">
                                <option value="">Semua Jenis Kelamin</option>
                                <option value="L" @selected((string) request('jk') === 'L')>Laki-laki</option>
                                <option value="P" @selected((string) request('jk') === 'P')>Perempuan</option>
                            </select>
                        </label>

                        <label class="wali-input-wrap">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                            </svg>
                            <select name="tagihan" aria-label="Filter status tagihan">
                                <option value="">Semua Status Tagihan</option>
                                <option value="lunas" @selected((string) request('tagihan') === 'lunas')>Lunas</option>
                                <option value="belum_lunas" @selected((string) request('tagihan') === 'belum_lunas')>Belum Lunas</option>
                            </select>
                        </label>
                    </form>
                </div>

                <div id="wali-dash-siswa-results">
                    <div class="wali-table-wrap">
                        <table class="wali-table">
                            <thead>
                                <tr>
                                    <th class="is-center" style="width:52px;">No</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th class="is-center">L/P</th>
                                    <th class="is-center">Kehadiran</th>
                                    <th class="is-center">Status Tagihan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarSiswa as $index => $siswa)
                                    @php
                                        $nomor = $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1;
                                        $persenHadirSiswa = $siswa->persentase_kehadiran ?? null;
                                        $jkRaw = is_object($siswa->jenis_kelamin)
                                            ? $siswa->jenis_kelamin->value ?? null
                                            : $siswa->jenis_kelamin ?? null;
                                        $statusTagihanText = (string) ($siswa->status_tagihan ?? 'Lunas');
                                        $isLunas = strtolower($statusTagihanText) === 'lunas';
                                    @endphp
                                    <tr>
                                        <td class="is-center">{{ $nomor }}</td>
                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                        <td><strong>{{ $siswa->nama_lengkap ?? '-' }}</strong></td>
                                        <td class="is-center">{{ $jkRaw ?? '-' }}</td>
                                        <td class="is-center">
                                            {{ $persenHadirSiswa !== null ? number_format((float) $persenHadirSiswa, 1) . '%' : '-' }}
                                        </td>
                                        <td class="is-center">
                                            <span class="wali-pill {{ $isLunas ? 'is-lunas' : 'is-unpaid' }}">
                                                {{ $statusTagihanText }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="wali-empty-cell">
                                            <strong>Belum Ada Data Siswa Kelas Binaan</strong>
                                            <p>Daftar peserta didik kelas binaan akan tampil di sini setelah penempatan
                                                rombel dilakukan oleh Operator.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <footer class="wali-card-foot">
                        <span>
                            Menampilkan
                            <strong>{{ $daftarSiswa->count() }}</strong>{{ $isPaginator ? ' dari ' . $daftarSiswa->total() : '' }}
                            siswa
                        </span>
                        @if ($isPaginator && $daftarSiswa->hasPages())
                            <div>{{ $daftarSiswa->withQueryString()->links() }}</div>
                        @endif
                    </footer>
                </div>
            </section>

            <div class="wali-side-col">
                <section class="wali-card" aria-labelledby="waliAnnouncementsTitle">
                    <header class="wali-card-head">
                        <h2 id="waliAnnouncementsTitle">Pengumuman MI Assaidiyyah</h2>
                    </header>

                    <div class="wali-card-body">
                        @if ($daftarPengumuman->isNotEmpty())
                            <div class="wali-ann-list">
                                @foreach ($daftarPengumuman as $item)
                                    @php
                                        $isiMentah =
                                            (string) ($item->isi ?? ($item->konten ?? ($item->deskripsi ?? '')));
                                        $isiTeks = trim(
                                            html_entity_decode(strip_tags($isiMentah), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                                        );
                                        $kategoriLabel = trim(
                                            html_entity_decode(
                                                (string) ($item->kategori?->label ??
                                                    ($item->kategori?->nama ?? 'Informasi Umum')),
                                                ENT_QUOTES | ENT_HTML5,
                                                'UTF-8',
                                            ),
                                        );
                                        $judulTeks = trim(
                                            html_entity_decode(
                                                (string) ($item->judul ?? 'Pengumuman'),
                                                ENT_QUOTES | ENT_HTML5,
                                                'UTF-8',
                                            ),
                                        );
                                        $tanggalLabel = !empty($item->tanggal_terbit)
                                            ? \Illuminate\Support\Carbon::parse(
                                                $item->tanggal_terbit,
                                            )->locale('id')->translatedFormat('d M Y')
                                            : '-';
                                        $dialogId = 'wali-ann-dialog-' . ($item->id ?? $loop->index);
                                    @endphp
                                    <article class="wali-ann-item">
                                        <div class="wali-ann-meta">
                                            <span class="wali-ann-badge">{{ $kategoriLabel }}</span>
                                            <span class="wali-ann-date">{{ $tanggalLabel }}</span>
                                        </div>
                                        <h3>{{ $judulTeks }}</h3>
                                        @if ($isiTeks !== '')
                                            <p>{{ \Illuminate\Support\Str::limit($isiTeks, 95) }}</p>
                                        @endif
                                        <button type="button" class="guru-announcement-detail-button"
                                            data-announcement-detail="{{ $dialogId }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <span>Lihat Detail</span>
                                        </button>

                                        @include('shared.modal-detail-pengumuman', [
                                            'dialogId' => $dialogId,
                                            'item' => $item,
                                            'judul' => $judulTeks,
                                            'kategori' => $kategoriLabel,
                                            'tanggal' => !empty($item->tanggal_terbit)
                                                ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->locale('id')->translatedFormat('d F Y')
                                                : '-',
                                            'isi' => $isiTeks,
                                        ])
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="wali-empty-box">
                                <span class="wali-empty-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                        <path d="M18 9a4 4 0 0 1 0 6" />
                                    </svg>
                                </span>
                                <strong>Belum Ada Pengumuman Aktif</strong>
                                <p>Pengumuman resmi madrasah untuk guru dan wali kelas belum dirilis.</p>
                            </div>
                        @endif
                    </div>
                </section>

                <section class="wali-card" aria-label="Akses ringkas wali kelas">
                    <header class="wali-card-head">
                        <h2>Akses Ringkas Wali Kelas</h2>
                    </header>

                    <div class="wali-card-body">
                        <div class="wali-quick-links">
                            <a href="{{ $inputPresensiUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <line x1="16" y1="2" x2="16" y2="6" />
                                    <line x1="8" y1="2" x2="8" y2="6" />
                                    <line x1="3" y1="10" x2="21" y2="10" />
                                    <path d="m9 16 2 2 4-4" />
                                </svg>
                                <span>Input Presensi</span>
                            </a>

                            <a href="{{ $dataSiswaUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="10" cy="7" r="4" />
                                    <path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span>Data Siswa</span>
                            </a>

                            <a href="{{ $keuanganUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2" />
                                    <line x1="2" y1="10" x2="22" y2="10" />
                                    <path d="M16 15h2" />
                                </svg>
                                <span>Pantau SPP</span>
                            </a>

                            <a href="{{ $presensiUrl }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                    <polyline points="14 2 14 8 20 8" />
                                    <line x1="16" y1="13" x2="8" y2="13" />
                                    <line x1="16" y1="17" x2="8" y2="17" />
                                </svg>
                                <span>Rekap Absensi</span>
                            </a>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection

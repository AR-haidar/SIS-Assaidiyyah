@extends('wali-kelas.layout')
@section('title', 'Data Siswa Kelas Binaan')

@section('content')
    @php
        $rombelLabel = $rombelLabel ?? ($rombel->nama ?? 'Kelas -');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($tahunAjaran->kode ?? ($tahunAjaran->nama ?? ($rombel?->tahunAjaran?->kode ?? ($tahunAjaranAktif ?? '2026/2027'))));
        $semesterLabel = $semesterLabel ?? ($semester->nama ?? 'Semester Ganjil');

        $daftarSiswa = $daftarSiswa ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count(),
            'laki_laki' => $daftarSiswa
                ->filter(function ($s) {
                    $jk = is_object($s->jenis_kelamin ?? null)
                        ? $s->jenis_kelamin->value ?? ''
                        : (string) ($s->jenis_kelamin ?? '');
                    return in_array(strtolower($jk), ['laki-laki', 'l'], true);
                })
                ->count(),
            'perempuan' => $daftarSiswa
                ->filter(function ($s) {
                    $jk = is_object($s->jenis_kelamin ?? null)
                        ? $s->jenis_kelamin->value ?? ''
                        : (string) ($s->jenis_kelamin ?? '');
                    return in_array(strtolower($jk), ['perempuan', 'p'], true);
                })
                ->count(),
        ];

        $filterSearch = (string) request('search', '');
        $filterStatus = (string) request('status', 'all');
        $filterGender = (string) request('gender', 'all');

        $indexUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
            ? route('wali_kelas.siswa.index')
            : url('/wali-kelas/data-siswa');
    @endphp

    <section class="wali-section">
        <header class="wali-page-heading">
            <div>
                <h1>Data Siswa Kelas Binaan</h1>
                <p>Daftar peserta didik pada {{ $rombelLabel }} &bull; Tahun Ajaran {{ $tahunAjaranLabel }}
                    ({{ $semesterLabel }})</p>
            </div>
        </header>

        <section class="wali-kpi-grid wali-kpi-grid--3" aria-label="Ringkasan data siswa">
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
                    <span>TOTAL SISWA</span>
                    <strong>{{ $statistik['total'] ?? 0 }} <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-sky" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>SISWA LAKI-LAKI</span>
                    <strong>{{ $statistik['laki_laki'] ?? 0 }} <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-rose" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>SISWA PEREMPUAN</span>
                    <strong>{{ $statistik['perempuan'] ?? 0 }} <small>Siswi</small></strong>
                </div>
            </article>
        </section>

        <section class="wali-card" aria-label="Filter dan daftar siswa kelas binaan">
            <header class="wali-card-head">
                <div>
                    <h2>Daftar Siswa Kelas Binaan</h2>
                    <p class="wali-card-sub">Ketik nama atau NISN untuk menyaring siswa secara otomatis.</p>
                </div>
            </header>

            <div class="wali-card-toolbar">
                <form method="GET" action="{{ $indexUrl }}" class="wali-filter-grid wali-filter-grid--3"
                    data-live-search-form data-live-target="#wali-data-siswa-results" aria-label="Filter data siswa">
                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input id="studentSearch" type="search" name="search" value="{{ $filterSearch }}"
                            placeholder="Cari nama siswa atau NISN..." aria-label="Cari nama siswa atau NISN">
                    </label>

                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                        </svg>
                        <select id="studentStatus" name="status" aria-label="Filter status kesiswaan">
                            <option value="all" @selected($filterStatus === 'all')>Semua Status Kesiswaan</option>
                            <option value="aktif" @selected($filterStatus === 'aktif')>Aktif</option>
                            <option value="pindah" @selected($filterStatus === 'pindah')>Pindah</option>
                            <option value="lulus" @selected($filterStatus === 'lulus')>Lulus</option>
                        </select>
                    </label>

                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                        </svg>
                        <select id="studentGender" name="gender" aria-label="Filter jenis kelamin">
                            <option value="all" @selected($filterGender === 'all')>Semua Jenis Kelamin</option>
                            <option value="laki-laki" @selected($filterGender === 'laki-laki')>Laki-laki</option>
                            <option value="perempuan" @selected($filterGender === 'perempuan')>Perempuan</option>
                        </select>
                    </label>
                </form>
            </div>

            <div id="wali-data-siswa-results">
                <div class="wali-table-wrap">
                    <table class="wali-table">
                        <thead>
                            <tr>
                                <th class="is-center" style="width:52px;">No</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th class="is-center">Kelas</th>
                                <th class="is-center">Status</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $i => $siswa)
                                @php
                                    $noUrut = $isPaginator ? $daftarSiswa->firstItem() + $i : $i + 1;
                                    $kelasSiswa =
                                        $siswa->rombel_nama ??
                                        (optional($siswa->keanggotaanRombel->first()?->rombel)->nama ?? $rombelLabel);
                                    $statusLabel =
                                        $siswa->status_kesiswaan_nama ??
                                        ($siswa->statusKesiswaan?->nama ??
                                            ($siswa->status_data?->label() ?? ($siswa->status_data?->value ?? 'Aktif')));
                                    $statusLower = strtolower((string) $statusLabel);
                                    $statusPillClass = str_contains($statusLower, 'aktif')
                                        ? 'is-lunas'
                                        : (str_contains($statusLower, 'lulus') ? 'is-info' : 'is-pending');

                                    $jkRaw = is_object($siswa->jenis_kelamin ?? null)
                                        ? $siswa->jenis_kelamin->value ?? ''
                                        : (string) ($siswa->jenis_kelamin ?? '');
                                    $jkLabel = match (strtolower($jkRaw)) {
                                        'l', 'laki-laki' => 'Laki-laki',
                                        'p', 'perempuan' => 'Perempuan',
                                        default => $jkRaw !== '' ? $jkRaw : '-',
                                    };

                                    $tglLahirFmt = null;
                                    if (!empty($siswa->tanggal_lahir)) {
                                        try {
                                            $tglLahirFmt = \Illuminate\Support\Carbon::parse($siswa->tanggal_lahir)
                                                ->locale('id')
                                                ->translatedFormat('d F Y');
                                        } catch (\Throwable) {
                                            $tglLahirFmt = (string) $siswa->tanggal_lahir;
                                        }
                                    }

                                    $ttl = collect([$siswa->tempat_lahir ?? null, $tglLahirFmt])
                                        ->filter()
                                        ->implode(', ');

                                    $namaSiswaTeks = (string) ($siswa->nama_lengkap ?? '-');
                                    $bagianNama = preg_split('/\s+/', trim($namaSiswaTeks)) ?: [];
                                    $inisialSiswa = mb_strtoupper(
                                        mb_substr($bagianNama[0] ?? 'S', 0, 1) .
                                        (isset($bagianNama[1]) ? mb_substr($bagianNama[1], 0, 1) : '')
                                    );

                                    $detailUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.show')
                                        ? route('wali_kelas.siswa.show', $siswa->getKey())
                                        : null;
                                @endphp
                                <tr>
                                    <td class="is-center">{{ $noUrut }}</td>
                                    <td><strong>{{ $namaSiswaTeks }}</strong></td>
                                    <td>{{ $siswa->nisn ?? '-' }}</td>
                                    <td class="is-center">{{ $kelasSiswa }}</td>
                                    <td class="is-center">
                                        <span class="wali-pill {{ $statusPillClass }}">{{ $statusLabel }}</span>
                                    </td>
                                    <td class="is-center">
                                        <div class="wali-action-group">
                                            @if ($detailUrl)
                                                <a class="wali-table-btn" href="{{ $detailUrl }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                    <span>Detail</span>
                                                </a>
                                            @else
                                                <button type="button" class="wali-table-btn" data-buka-detail-siswa
                                                    data-nama="{{ $namaSiswaTeks }}"
                                                    data-inisial="{{ $inisialSiswa }}"
                                                    data-nisn="{{ $siswa->nisn ?? '-' }}"
                                                    data-nik="{{ $siswa->nik ?? '-' }}"
                                                    data-kelas="{{ $kelasSiswa }}"
                                                    data-status="{{ $statusLabel }}"
                                                    data-status-class="{{ $statusPillClass }}"
                                                    data-jk="{{ $jkLabel }}"
                                                    data-ttl="{{ $ttl !== '' ? $ttl : '-' }}"
                                                    data-hp="{{ $siswa->no_whatsapp_orang_tua ?? ($siswa->no_hp ?? '-') }}"
                                                    data-ayah="{{ $siswa->nama_ayah ?? '-' }}"
                                                    data-ibu="{{ $siswa->nama_ibu ?? '-' }}"
                                                    data-wali="{{ $siswa->nama_wali ?? '-' }}"
                                                    data-alamat="{{ $siswa->alamat ?? '-' }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                    <span>Detail</span>
                                                </button>
                                            @endif

                                            @if (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index'))
                                                <a class="wali-table-btn-secondary"
                                                    href="{{ route('wali_kelas.presensi.index', ['siswa_id' => $siswa->getKey()]) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <rect x="3" y="4" width="18" height="18" rx="2" />
                                                        <line x1="16" y1="2" x2="16" y2="6" />
                                                        <line x1="8" y1="2" x2="8" y2="6" />
                                                        <line x1="3" y1="10" x2="21" y2="10" />
                                                        <path d="m9 16 2 2 4-4" />
                                                    </svg>
                                                    <span>Presensi</span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="wali-empty-cell">
                                        <strong>Belum Ada Data Siswa Dimuat</strong>
                                        <p>Daftar peserta didik kelas binaan akan disinkronkan langsung dari basis data
                                            kesiswaan madrasah.</p>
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
    </section>

    <div id="waliDetailSiswaModal" class="wali-modal-backdrop" role="dialog" aria-modal="true"
        aria-labelledby="waliDetailSiswaNama">
        <div class="wali-modal-card wali-modal-card--student">
            <div class="wali-modal-head wali-modal-head--tinted">
                <div class="wali-student-modal-identity">
                    <span id="waliDetailSiswaInisial" class="wali-student-avatar" aria-hidden="true">DH</span>
                    <div>
                        <h3 id="waliDetailSiswaNama">Detail Data Siswa</h3>
                        <div class="wali-student-modal-badges">
                            <span id="waliDetailSiswaKelas" class="wali-pill is-info">Kelas -</span>
                            <span id="waliDetailSiswaStatusBadge" class="wali-pill is-lunas">Aktif</span>
                        </div>
                    </div>
                </div>
                <button type="button" id="waliDetailSiswaTutup" class="wali-modal-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    <span>Tutup</span>
                </button>
            </div>
            <div class="wali-modal-body wali-student-modal-body">
                <section class="wali-detail-section">
                    <header class="wali-detail-section-head">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                        </svg>
                        <h4>Identitas Peserta Didik</h4>
                    </header>
                    <dl class="wali-detail-list">
                        <div class="wali-detail-row">
                            <dt>NISN</dt>
                            <dd id="detailNisn">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>NIK</dt>
                            <dd id="detailNik">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>Jenis Kelamin</dt>
                            <dd id="detailJk">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>Tempat, Tanggal Lahir</dt>
                            <dd id="detailTtl">-</dd>
                        </div>
                    </dl>
                </section>

                <section class="wali-detail-section">
                    <header class="wali-detail-section-head">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <h4>Orang Tua / Wali &amp; Kontak</h4>
                    </header>
                    <dl class="wali-detail-list">
                        <div class="wali-detail-row">
                            <dt>Nama Ayah</dt>
                            <dd id="detailAyah">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>Nama Ibu</dt>
                            <dd id="detailIbu">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>Nama Wali</dt>
                            <dd id="detailWali">-</dd>
                        </div>
                        <div class="wali-detail-row">
                            <dt>No. WA / Telepon</dt>
                            <dd id="detailHp">-</dd>
                        </div>
                        <div class="wali-detail-row is-full">
                            <dt>Alamat Domisili</dt>
                            <dd id="detailAlamat">-</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('waliDetailSiswaModal');
            const tutupBtn = document.getElementById('waliDetailSiswaTutup');
            const statusBadge = document.getElementById('waliDetailSiswaStatusBadge');
            if (!modal || !tutupBtn) return;

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = (val && val.trim() !== '') ? val : '-';
            };

            const tutupModal = () => modal.classList.remove('is-open');

            document.addEventListener('click', (event) => {
                const btn = event.target instanceof Element
                    ? event.target.closest('[data-buka-detail-siswa]')
                    : null;
                if (!btn) return;

                const nama = btn.getAttribute('data-nama') || 'Detail Siswa';
                const kelas = btn.getAttribute('data-kelas') || '-';
                const status = btn.getAttribute('data-status') || 'Aktif';
                const statusClass = btn.getAttribute('data-status-class') || 'is-lunas';

                setText('waliDetailSiswaNama', nama);
                setText('waliDetailSiswaInisial', btn.getAttribute('data-inisial') || 'S');
                setText('waliDetailSiswaKelas', kelas.startsWith('Kelas') ? kelas : 'Kelas ' + kelas);

                if (statusBadge) {
                    statusBadge.textContent = status;
                    statusBadge.className = 'wali-pill ' + statusClass;
                }

                setText('detailNisn', btn.getAttribute('data-nisn'));
                setText('detailNik', btn.getAttribute('data-nik'));
                setText('detailJk', btn.getAttribute('data-jk'));
                setText('detailTtl', btn.getAttribute('data-ttl'));
                setText('detailAyah', btn.getAttribute('data-ayah'));
                setText('detailIbu', btn.getAttribute('data-ibu'));
                setText('detailWali', btn.getAttribute('data-wali'));
                setText('detailHp', btn.getAttribute('data-hp'));
                setText('detailAlamat', btn.getAttribute('data-alamat'));
                modal.classList.add('is-open');
            });

            tutupBtn.addEventListener('click', tutupModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) tutupModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) tutupModal();
            });
        })();
    </script>
@endsection

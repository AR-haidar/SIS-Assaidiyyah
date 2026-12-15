@extends('operator.layout')
@section('title', 'Data Siswa')
@section('content')
    @php
        $statistik = $statistik ?? [];
        $filter = $filter ?? [];
        $opsiStatusData = $opsiStatusData ?? [];
        $daftarRombel = $daftarRombel ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $importWarnings = session('import_warnings', []);
    @endphp

    <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <h1>Direktori &amp; Manajemen Data Siswa</h1>
                <p>Kelola biodata siswa, status verifikasi, penempatan rombel, dan akun login siswa.</p>
            </div>
            <div class="op-heading-actions">
                @if (\Illuminate\Support\Facades\Route::has('operator.siswa.arsip'))
                    <a class="operator-secondary-button" href="{{ route('operator.siswa.arsip') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="5" rx="1" />
                            <path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9" />
                            <path d="M10 13h4" />
                        </svg>
                        <span>Data Arsip</span>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('operator.siswa.export'))
                    <a class="operator-secondary-button" href="{{ route('operator.siswa.export', request()->query()) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>Ekspor XLSX</span>
                    </a>
                @endif
                <a href="{{ route('operator.siswa.create') }}" class="operator-primary-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Tambah Siswa Baru</span>
                </a>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        @if (session('pin_baru'))
            <div role="status" class="op-alert is-info">
                <span>PIN aktif siswa saat ini: <strong style="font-family: monospace;">{{ session('pin_baru') }}</strong></span>
            </div>
        @endif

        @if (!empty($importWarnings))
            <div role="status" class="op-alert is-info">
                <div>
                    <strong>Catatan Impor:</strong>
                    <ul style="margin: 4px 0 0 18px; padding: 0;">
                        @foreach ($importWarnings as $warning)
                            <li>{{ $warning }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section aria-label="Ringkasan siswa" class="op-stats-grid op-stats-grid--3">
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Total Siswa Aktif</span>
                    <strong>{{ $statistik['total'] ?? 0 }} <small>Siswa</small></strong>
                </div>
                <span class="op-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Siswa Laki-laki</span>
                    <strong>{{ $statistik['laki_laki'] ?? 0 }} <small>Siswa</small></strong>
                </div>
                <span class="op-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Siswi Perempuan</span>
                    <strong>{{ $statistik['perempuan'] ?? 0 }} <small>Siswi</small></strong>
                </div>
                <span class="op-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
            </article>
        </section>

        {{-- Impor Siswa Excel / CSV --}}
        @if (\Illuminate\Support\Facades\Route::has('operator.siswa.import'))
            <section class="operator-panel op-import-banner" aria-label="Impor siswa dari Excel atau CSV">
                <div class="op-import-banner__info">
                    <h2>Impor Data Siswa dari Excel / CSV</h2>
                    <p>Unggah berkas <code>.xlsx</code> atau <code>.csv</code> sesuai templat resmi madrasah.</p>
                </div>
                <form method="POST" action="{{ route('operator.siswa.import') }}" enctype="multipart/form-data"
                    class="op-import-banner__actions">
                    @csrf
                    @if (\Illuminate\Support\Facades\Route::has('operator.siswa.import.template'))
                        <a href="{{ route('operator.siswa.import.template') }}" class="operator-secondary-button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <path d="M12 18v-6M9 15l3 3 3-3" />
                            </svg>
                            <span>Unduh Templat</span>
                        </a>
                    @endif
                    <label class="operator-secondary-button" style="cursor: pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <span>Pilih File XLSX / CSV</span>
                        <input type="file" name="file" accept=".xlsx,.csv" hidden onchange="this.form.submit()">
                    </label>
                </form>
            </section>
        @endif

        {{-- Live Search & Instant Filter (Tanpa tombol Reset) --}}
        <form method="GET" action="{{ route('operator.siswa.index') }}" class="operator-panel op-live-filter-card"
            data-live-search-form data-live-target="#operator-siswa-results">
            <div class="op-siswa-filter-grid">
                <label class="op-field">
                    <span>Pencarian Siswa</span>
                    <div class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                            placeholder="Cari nama, NISN, NIK, ortu, atau HP..." aria-label="Cari nama siswa atau NISN">
                    </div>
                </label>

                <label class="op-field">
                    <span>Tingkat / Kelas</span>
                    <select name="kelas" aria-label="Filter Kelas" class="op-select">
                        <option value="">Semua Kelas</option>
                        @foreach (range(1, 6) as $kelas)
                            <option value="{{ $kelas }}" @selected((string) ($filter['kelas'] ?? '') === (string) $kelas)>
                                Kelas {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="op-field">
                    <span>Rombel</span>
                    <select name="rombel" aria-label="Filter Rombel" class="op-select">
                        <option value="">Semua Rombel</option>
                        @if ($daftarRombel->isNotEmpty())
                            @foreach ($daftarRombel as $itemRombel)
                                <option value="{{ $itemRombel->nama }}" @selected(($filter['rombel'] ?? '') === $itemRombel->nama)>
                                    {{ $itemRombel->nama }}
                                </option>
                            @endforeach
                        @else
                            @foreach (['A', 'B', 'C'] as $kodeRombel)
                                <option value="{{ $kodeRombel }}" @selected(($filter['rombel'] ?? '') === $kodeRombel)>
                                    Rombel {{ $kodeRombel }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </label>

                <label class="op-field">
                    <span>Status Verifikasi</span>
                    <select name="status_data" aria-label="Filter Status Data" class="op-select">
                        <option value="">Semua Status</option>
                        @foreach ($opsiStatusData as $nilaiStatus => $labelStatus)
                            <option value="{{ $nilaiStatus }}" @selected(($filter['status_data'] ?? '') === $nilaiStatus)>
                                {{ $labelStatus }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </form>

        <div id="operator-siswa-results">
            @if (\Illuminate\Support\Facades\Route::has('operator.siswa.bulk.destroy'))
                <form id="form-bulk-siswa" method="POST" action="{{ route('operator.siswa.bulk.destroy') }}"
                    data-confirm-dialog="bulk-arsip-siswa">
                    @csrf
                    @method('DELETE')
                </form>
                <div class="op-bulk-bar" data-bulk-toolbar="siswa" hidden role="region"
                    aria-label="Aksi massal data siswa">
                    <span><strong data-bulk-count>0</strong> siswa dipilih</span>
                    <div class="op-bulk-bar__actions">
                        <button type="button" class="operator-secondary-button" style="min-height: 34px; padding: 0 12px;"
                            data-bulk-clear="siswa">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                            <span>Batal Pilih</span>
                        </button>
                        <button type="submit" form="form-bulk-siswa" class="operator-table-btn operator-table-btn--danger">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="5" rx="1" />
                                <path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9" />
                                <path d="M10 13h4" />
                            </svg>
                            <span>Arsipkan Terpilih</span>
                        </button>
                    </div>
                </div>
            @endif

            <section aria-label="Daftar data siswa" class="operator-panel" style="padding: 0; overflow: hidden;">
                <div class="operator-table-scroll" style="border: 0; border-radius: 0;">
                    <table class="operator-data-table">
                        <thead>
                            <tr>
                                @if (\Illuminate\Support\Facades\Route::has('operator.siswa.bulk.destroy'))
                                    <th class="op-check-col">
                                        <input type="checkbox" class="op-checkbox" data-bulk-select-all="siswa"
                                            aria-label="Pilih semua siswa">
                                    </th>
                                @endif
                                <th class="is-center" style="width: 52px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN / NIK</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th class="is-center">L/P</th>
                                <th class="is-center">Rombel Aktif</th>
                                <th class="is-center">Status Data</th>
                                <th>Akun Siswa</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $index => $siswa)
                                @php
                                    $anggotaAktif = $siswa->keanggotaanRombel->sortByDesc('id')->first();
                                    $rombelAktif = $anggotaAktif?->rombel;
                                    $statusValue = $siswa->status_data?->value;
                                    $modalId = 'modal-kelola-siswa-' . $siswa->id;
                                @endphp
                                <tr>
                                    @if (\Illuminate\Support\Facades\Route::has('operator.siswa.bulk.destroy'))
                                        <td class="op-check-col">
                                            <input type="checkbox" name="ids[]" value="{{ $siswa->id }}"
                                                form="form-bulk-siswa" class="op-checkbox" data-bulk-item="siswa"
                                                aria-label="Pilih {{ $siswa->nama_lengkap }}">
                                        </td>
                                    @endif
                                    <td class="is-center">{{ $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1 }}</td>
                                    <td>
                                        <strong style="color: #173b66; font-weight: 600;">{{ $siswa->nama_lengkap }}</strong>
                                        @if ($siswa->nama_ibu)
                                            <span style="display: block; font-size: 12px; color: #60758d;">
                                                Ibu: {{ $siswa->nama_ibu }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="is-nowrap">
                                        <span style="display: block; font-size: 13px; font-weight: 600; color: #263b53;">
                                            NISN: {{ $siswa->nisn ?? '—' }}
                                        </span>
                                        <span style="display: block; font-size: 12px; color: #60758d;">
                                            NIK: {{ $siswa->nik ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="is-nowrap">
                                        {{ $siswa->tempat_lahir ?? '—' }}{{ $siswa->tanggal_lahir ? ', ' . $siswa->tanggal_lahir->format('d/m/Y') : '' }}
                                    </td>
                                    <td class="is-center">{{ $siswa->jenis_kelamin?->value ?? '—' }}</td>
                                    <td class="is-center">
                                        @if ($rombelAktif)
                                            <span class="op-badge is-blue">{{ $rombelAktif->nama }}</span>
                                        @else
                                            <span style="font-size: 12px; color: #8a9fba;">Belum ditempatkan</span>
                                        @endif
                                    </td>
                                    <td class="is-center">
                                        @if ($statusValue === 'terverifikasi')
                                            <span class="op-badge is-green">Terverifikasi</span>
                                        @elseif ($statusValue === 'draf')
                                            <span class="op-badge is-amber">Draf</span>
                                        @else
                                            <span class="op-badge is-slate">{{ $siswa->status_data?->label() ?? '—' }}</span>
                                        @endif
                                    </td>
                                    <td class="is-nowrap">
                                        @if ($siswa->pengguna)
                                            <span class="op-badge is-green">Aktif ({{ $siswa->pengguna->username }})</span>
                                        @else
                                            <span style="font-size: 12px; color: #8a9fba;">Belum dibuat</span>
                                        @endif
                                    </td>
                                    <td class="is-center">
                                        <div class="operator-table-actions">
                                            <button type="button" class="operator-table-btn operator-table-btn--primary"
                                                data-student-modal-open="{{ $modalId }}" aria-haspopup="dialog">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                </svg>
                                                <span>Kelola / Edit</span>
                                            </button>
                                            <form method="POST" action="{{ route('operator.siswa.destroy', $siswa) }}"
                                                data-confirm-dialog="arsip-siswa">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="operator-table-btn operator-table-btn--danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <rect x="2" y="4" width="20" height="5" rx="1" />
                                                        <path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9" />
                                                        <path d="M10 13h4" />
                                                    </svg>
                                                    <span>Arsipkan</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="operator-empty-cell">
                                        <strong>Siswa Tidak Ditemukan</strong>
                                        <p>Ubah kata kunci pencarian atau tambahkan siswa baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="op-table-footer">
                    <span>
                        Menampilkan <strong>{{ $daftarSiswa->count() }}</strong> dari
                        <strong>{{ $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count() }}</strong> siswa
                    </span>
                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <div>{{ $daftarSiswa->links() }}</div>
                    @endif
                </footer>
            </section>

            {{-- Floating Modal Card (Mengambang Menimpa Tabel) untuk Kelola / Edit Siswa --}}
            @foreach ($daftarSiswa as $siswa)
                @php
                    $modalId = 'modal-kelola-siswa-' . $siswa->id;
                    $statusValue = $siswa->status_data?->value;
                    $bagianNama = preg_split('/\s+/', trim((string) ($siswa->nama_lengkap ?? 'S'))) ?: [];
                    $inisialSiswa = mb_strtoupper(
                        mb_substr($bagianNama[0] ?? 'S', 0, 1) .
                        (isset($bagianNama[1]) ? mb_substr($bagianNama[1], 0, 1) : '')
                    );
                @endphp
                <dialog id="{{ $modalId }}" class="op-floating-modal" aria-labelledby="{{ $modalId }}-title">
                    <div class="op-floating-modal__header">
                        <div class="detail-modal__identity">
                            <span class="detail-modal__icon detail-modal__icon--avatar" aria-hidden="true">{{ $inisialSiswa }}</span>
                            <div class="detail-modal__heading">
                                <h2 id="{{ $modalId }}-title">{{ $siswa->nama_lengkap }}</h2>
                                <div class="detail-modal__badges">
                                    @if ($statusValue === 'terverifikasi')
                                        <span class="detail-modal__pill is-green">Terverifikasi</span>
                                    @elseif ($statusValue === 'draf')
                                        <span class="detail-modal__pill is-amber">Draf</span>
                                    @endif
                                    <span class="detail-modal__pill is-neutral">NISN: {{ $siswa->nisn ?? '—' }}</span>
                                    @if (filled($siswa->nik))
                                        <span class="detail-modal__pill is-neutral">NIK: {{ $siswa->nik }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="op-floating-modal__head-actions">
                            <a href="{{ route('operator.siswa.edit', $siswa) }}" class="operator-secondary-button"
                                style="min-height: 36px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                </svg>
                                <span>Edit Biodata</span>
                            </a>
                            <button type="button" class="detail-modal__close" data-student-modal-close
                                aria-label="Tutup panel kelola siswa">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                                <span>Tutup</span>
                            </button>
                        </div>
                    </div>

                    <div class="op-floating-modal__body">
                        <div class="op-modal-grid">
                            <section class="op-modal-section">
                                <header class="op-modal-section__head">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                                    </svg>
                                    <div>
                                        <h3>Penempatan Rombel</h3>
                                        <p>Satu siswa hanya menempati satu rombel per tahun ajaran.</p>
                                    </div>
                                </header>
                                <div class="op-modal-section__body">
                                    <form method="POST" action="{{ route('operator.siswa.rombel', $siswa) }}"
                                        class="op-modal-inline-form">
                                        @csrf
                                        <select name="rombel_id" required class="op-select">
                                            <option value="">Pilih Rombel Tujuan</option>
                                            @foreach ($daftarRombel as $rombel)
                                                <option value="{{ $rombel->id }}">
                                                    {{ $rombel->nama }}{{ $rombel->tahunAjaran ? ' (' . $rombel->tahunAjaran->kode . ')' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="operator-primary-button" style="min-height: 38px;">
                                            Tetapkan
                                        </button>
                                    </form>

                                    <div class="op-modal-list">
                                        @forelse ($siswa->keanggotaanRombel as $anggota)
                                            <div class="op-modal-list-item">
                                                <strong>{{ $anggota->rombel?->nama ?? '—' }}</strong>
                                                <span>Tahun Ajaran: {{ $anggota->rombel?->tahunAjaran?->kode ?? '—' }}</span>
                                            </div>
                                        @empty
                                            <p class="op-modal-empty">Belum ada riwayat penempatan rombel.</p>
                                        @endforelse
                                    </div>
                                </div>
                            </section>

                            <section class="op-modal-section">
                                <header class="op-modal-section__head">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <div>
                                        <h3>Akun Login &amp; PIN Siswa</h3>
                                        <p>Username memakai NISN siswa dan PIN 6 digit angka.</p>
                                    </div>
                                </header>
                                <div class="op-modal-section__body">
                                    @if ($siswa->pengguna)
                                        <div class="op-alert is-success" style="padding: 10px 12px;">
                                            <div>
                                                <div>Username Aktif: <strong>{{ $siswa->pengguna->username }}</strong></div>
                                                <small style="color: #047857;">Status Akun:
                                                    {{ $siswa->pengguna->aktif ? 'Aktif' : 'Nonaktif' }}</small>
                                            </div>
                                        </div>

                                        <form method="POST" action="{{ route('operator.siswa.akun.reset-pin', $siswa) }}"
                                            class="op-modal-inline-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="text" name="pin_baru" maxlength="6" pattern="[0-9]{6}" required
                                                placeholder="PIN baru 6 digit" class="op-input">
                                            <button type="submit" class="operator-secondary-button" style="min-height: 38px;">
                                                Reset PIN
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST" action="{{ route('operator.siswa.akun.buat', $siswa) }}"
                                            class="op-modal-inline-form">
                                            @csrf
                                            <input type="text" name="pin" maxlength="6" pattern="[0-9]{6}" required
                                                placeholder="Buat PIN 6 digit angka" class="op-input">
                                            <button type="submit" class="operator-primary-button" style="min-height: 38px;">
                                                Buat Akun Siswa
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </section>
                        </div>
                    </div>
                </dialog>
            @endforeach
        </div>
    </section>

    <x-confirmation-dialog id="arsip-siswa" title="Arsipkan data siswa?"
        message="Data siswa akan diarsipkan dan dapat dipulihkan lewat menu Data Arsip." confirm-label="Arsipkan"
        cancel-label="Batal" tone="danger" />
    <x-confirmation-dialog id="bulk-arsip-siswa" title="Arsipkan seluruh siswa terpilih?"
        message="Seluruh data siswa yang dipilih akan dipindahkan ke Data Arsip dan dapat dipulihkan kapan saja."
        confirm-label="Arsipkan Terpilih" cancel-label="Batal" tone="danger" />
@endsection

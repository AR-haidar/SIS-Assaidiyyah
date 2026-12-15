@extends('operator.layout')
@section('title', 'Data Pegawai')
@section('content')
    @php
        $daftarPegawai = $pegawaiList ?? collect();
        $statistik = $statistik ?? [];
        $filter = $filter ?? [];
        $isPaginator = $daftarPegawai instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $totalPegawai = $statistik['total'] ?? ($isPaginator ? $daftarPegawai->total() : $daftarPegawai->count());
        $totalWaliKelas = $statistik['wali_kelas'] ?? 0;
        $opsiStatus = $opsiStatusKepegawaian ?? collect();
        $opsiGtk = $opsiJenisGtk ?? collect();
        $importWarnings = session('import_warnings', []);
        $searchValue = $filter['search'] ?? request('search', request('cari', ''));
        $statusSelected = $filter['status_kepegawaian_id'] ?? request('status_kepegawaian_id', '');
        $gtkSelected = $filter['jenis_gtk_id'] ?? request('jenis_gtk_id', '');
        $bulkDestroyUrl = \Illuminate\Support\Facades\Route::has('operator.pegawai.bulk.destroy')
            ? route('operator.pegawai.bulk.destroy')
            : url('/operator/pegawai/bulk/arsipkan');
    @endphp

    <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <h1>Direktori &amp; Manajemen Data Pegawai</h1>
                <p>Pengelolaan data pendidik dan tenaga kependidikan MI Assaidiyyah.</p>
            </div>
            <div class="op-heading-actions">
                @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.arsip'))
                    <a class="operator-secondary-button" href="{{ route('operator.pegawai.arsip') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="5" rx="1" />
                            <path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9" />
                            <path d="M10 13h4" />
                        </svg>
                        <span>Data Arsip</span>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.export'))
                    <a class="operator-secondary-button" href="{{ route('operator.pegawai.export', request()->query()) }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        <span>Ekspor XLSX</span>
                    </a>
                @endif
                <a class="operator-primary-button" href="{{ route('operator.pegawai.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Tambah Pegawai Baru</span>
                </a>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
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

        <section class="op-stats-grid op-stats-grid--2" aria-label="Ringkasan data pegawai">
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Total Guru &amp; Staf Terdaftar</span>
                    <strong>{{ $totalPegawai }} <small>GTK</small></strong>
                </div>
                <span class="op-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Tugas Tambahan / Wali Kelas</span>
                    <strong>{{ $totalWaliKelas }} <small>Rombel</small></strong>
                </div>
                <span class="op-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <circle cx="12" cy="11" r="3" />
                        <path d="M7 21v-1a5 5 0 0 1 10 0v1" />
                    </svg>
                </span>
            </article>
        </section>

        {{-- Impor GTK Excel / CSV --}}
        @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.import'))
            <section class="operator-panel op-import-banner" aria-label="Impor pegawai dari Excel atau CSV">
                <div class="op-import-banner__info">
                    <h2>Impor Data Pegawai dari Excel / CSV</h2>
                    <p>Unggah berkas <code>.xlsx</code> atau <code>.csv</code> sesuai templat; data NIP/NUPTK duplikat dilewati otomatis.</p>
                </div>
                <form method="POST" action="{{ route('operator.pegawai.import') }}" enctype="multipart/form-data"
                    class="op-import-banner__actions">
                    @csrf
                    @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.import.template'))
                        <a href="{{ route('operator.pegawai.import.template') }}" class="operator-secondary-button">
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
        <form method="GET" action="{{ route('operator.pegawai.index') }}" class="operator-panel op-live-filter-card"
            data-live-search-form data-live-target="#operator-pegawai-results">
            <div class="op-presensi-filter-grid" style="margin-bottom: 0;">
                <label class="op-field">
                    <span>Pencarian Pegawai</span>
                    <div class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="search" value="{{ $searchValue }}"
                            placeholder="Cari nama pegawai, NIP, NUPTK, atau NIK..." aria-label="Cari pegawai">
                    </div>
                </label>

                <label class="op-field">
                    <span>Status Kepegawaian</span>
                    <select name="status_kepegawaian_id" aria-label="Pilih status kepegawaian" class="op-select">
                        <option value="">Semua Status</option>
                        @foreach ($opsiStatus as $statusItem)
                            <option value="{{ $statusItem->id }}" @selected((string) $statusSelected === (string) $statusItem->id)>
                                {{ $statusItem->label }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="op-field">
                    <span>Tugas / Jenis GTK</span>
                    <select name="jenis_gtk_id" aria-label="Pilih jenis GTK" class="op-select">
                        <option value="">Semua Tugas / GTK</option>
                        @foreach ($opsiGtk as $gtkItem)
                            <option value="{{ $gtkItem->id }}" @selected((string) $gtkSelected === (string) $gtkItem->id)>
                                {{ $gtkItem->label }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </form>

        <div id="operator-pegawai-results">
            <form id="form-bulk-pegawai" method="POST" action="{{ $bulkDestroyUrl }}"
                data-confirm-dialog="bulk-arsip-pegawai">
                @csrf
                @method('DELETE')
            </form>
            <div class="op-bulk-bar" data-bulk-toolbar="pegawai" hidden role="region"
                aria-label="Aksi massal data pegawai">
                <span><strong data-bulk-count>0</strong> pegawai dipilih</span>
                <div class="op-bulk-bar__actions">
                    <button type="button" class="operator-secondary-button" style="min-height: 34px; padding: 0 12px;"
                        data-bulk-clear="pegawai">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <span>Batal Pilih</span>
                    </button>
                    <button type="submit" form="form-bulk-pegawai" class="operator-table-btn operator-table-btn--danger">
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

            <section class="operator-panel" style="padding: 0; overflow: hidden;" aria-label="Daftar data pegawai">
                <div class="operator-table-scroll" style="border: 0; border-radius: 0;">
                    <table class="operator-data-table">
                        <thead>
                            <tr>
                                <th class="op-check-col">
                                    <input type="checkbox" class="op-checkbox" data-bulk-select-all="pegawai"
                                        aria-label="Pilih semua pegawai">
                                </th>
                                <th class="is-center" style="width: 52px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NIP / NUPTK</th>
                                <th>Status Kepegawaian</th>
                                <th class="is-center">Jenis Kelamin</th>
                                <th>Nomor HP / WA</th>
                                <th>Tugas / GTK</th>
                                <th>Mata Pelajaran</th>
                                <th>Akun Madrasah</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPegawai as $index => $pegawai)
                                @php
                                    $nomor = $isPaginator ? $daftarPegawai->firstItem() + $index : $index + 1;
                                    $jkKode = $pegawai->jenis_kelamin?->value ?? (string) ($pegawai->jenis_kelamin ?? '');
                                    $jkLabel = $jkKode === 'L' ? 'Laki-laki' : ($jkKode === 'P' ? 'Perempuan' : ($jkKode ?: '—'));
                                @endphp
                                <tr>
                                    <td class="op-check-col">
                                        <input type="checkbox" name="ids[]" value="{{ $pegawai->id }}"
                                            form="form-bulk-pegawai" class="op-checkbox" data-bulk-item="pegawai"
                                            aria-label="Pilih {{ $pegawai->nama_lengkap }}">
                                    </td>
                                    <td class="is-center">{{ $nomor }}</td>
                                    <td class="is-nowrap">
                                        <strong style="color: #173b66; font-weight: 600;">{{ $pegawai->nama_lengkap }}</strong>
                                        @if ($pegawai->rombelWali && $pegawai->rombelWali->isNotEmpty())
                                            <span style="display: block; font-size: 12px; color: #206bc7;">
                                                Wali Kelas {{ $pegawai->rombelWali->pluck('nama')->implode(', ') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="is-nowrap">
                                        <span style="display: block; font-size: 13px; color: #263b53;">NIP: {{ $pegawai->nip ?: '—' }}</span>
                                        <span style="display: block; font-size: 12px; color: #60758d;">NUPTK: {{ $pegawai->nuptk ?: '—' }}</span>
                                    </td>
                                    <td class="is-nowrap">
                                        @if ($pegawai->statusKepegawaian?->label)
                                            <span class="op-badge is-blue">{{ $pegawai->statusKepegawaian->label }}</span>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="is-center is-nowrap">{{ $jkLabel }}</td>
                                    <td class="is-nowrap">{{ $pegawai->no_hp_wa ?? $pegawai->no_hp ?? '—' }}</td>
                                    <td class="is-nowrap">{{ $pegawai->jenisGtk?->label ?? '—' }}</td>
                                    <td class="is-nowrap">{{ $pegawai->mata_pelajaran_diampu ?? $pegawai->mata_pelajaran ?? '—' }}</td>
                                    <td class="is-nowrap">{{ $pegawai->pengguna?->username ?? '—' }}</td>
                                    <td class="is-center">
                                        <div class="operator-table-actions">
                                            <a href="{{ route('operator.pegawai.edit', $pegawai) }}"
                                                class="operator-table-btn operator-table-btn--primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ route('operator.pegawai.destroy', $pegawai) }}"
                                                data-confirm-dialog="arsip-pegawai">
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
                                    <td colspan="11" class="operator-empty-cell">
                                        <strong>Pegawai Tidak Ditemukan</strong>
                                        <p>Ubah kata kunci pencarian atau tambahkan pendidik &amp; tenaga kependidikan baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="op-table-footer">
                    <span>
                        Menampilkan <strong>{{ $daftarPegawai->count() }}</strong> dari
                        <strong>{{ $isPaginator ? $daftarPegawai->total() : $totalPegawai }}</strong> pegawai
                    </span>
                    @if ($isPaginator && $daftarPegawai->hasPages())
                        <div>{{ $daftarPegawai->links() }}</div>
                    @endif
                </footer>
            </section>
        </div>
    </section>

    <x-confirmation-dialog id="arsip-pegawai" title="Arsipkan data pegawai?"
        message="Data pegawai akan diarsipkan dan dapat dipulihkan lewat menu Data Arsip." confirm-label="Arsipkan"
        cancel-label="Batal" tone="danger" />
    <x-confirmation-dialog id="bulk-arsip-pegawai" title="Arsipkan seluruh pegawai terpilih?"
        message="Seluruh data pegawai yang dipilih akan dipindahkan ke Data Arsip dan dapat dipulihkan kapan saja."
        confirm-label="Arsipkan Terpilih" cancel-label="Batal" tone="danger" />
@endsection

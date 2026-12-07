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

    <style>
        .operator-teachers {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .operator-teachers .operator-teacher-import-card {
            padding: 20px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-teachers .operator-teacher-import-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .operator-teachers .operator-teacher-import-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-teachers .operator-teacher-import-header p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .operator-teachers .operator-teacher-import-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .operator-teachers .operator-teacher-import-form input[type="file"] {
            flex: 1 1 280px;
            min-height: 42px;
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            color: #334155;
        }

        .operator-teachers .operator-teacher-import-form input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .operator-teachers .operator-teacher-import-warnings {
            margin-top: 14px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 13.5px;
        }

        .operator-teachers .operator-teacher-import-warnings ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }

        .operator-teachers .operator-teachers-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .operator-teachers .operator-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 15px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .operator-teachers .operator-btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .operator-teachers .operator-btn-danger-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 11px;
            border-radius: 8px;
            border: 1px solid #fecaca;
            background: #fff5f5;
            color: #b91c1c;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .operator-teachers .operator-btn-danger-outline:hover {
            background: #fee2e2;
            border-color: #f87171;
        }

        .operator-teachers .operator-btn-edit-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 11px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .operator-teachers .operator-btn-edit-outline:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .operator-teachers .operator-teacher-filters {
            display: grid;
            grid-template-columns: minmax(280px, 2.2fr) repeat(2, minmax(170px, 1fr)) auto;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-teachers .operator-teacher-search {
            display: flex;
            align-items: center;
            gap: 9px;
            min-height: 40px;
            padding: 0 12px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            color: #64748b;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .operator-teachers .operator-teacher-search:focus-within {
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-teachers .operator-teacher-search svg {
            flex-shrink: 0;
            color: #64748b;
        }

        .operator-teachers .operator-teacher-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 13.5px;
            color: #0f172a;
        }

        .operator-teachers .operator-teacher-search input::placeholder {
            color: #94a3b8;
        }

        .operator-teachers .operator-teacher-filters select {
            width: 100%;
            min-height: 40px;
            padding: 0 32px 0 12px;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            color: #1e293b;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='15' height='15' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .operator-teachers .operator-teacher-filters select:focus {
            outline: 0;
            background-color: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-teachers .operator-teacher-filter-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            white-space: nowrap;
        }

        .operator-teachers .operator-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
        }

        .operator-teachers .operator-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .operator-teachers .operator-teacher-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 20px;
            padding: 14px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 13.5px;
            color: #475569;
        }

        .operator-teachers .operator-pagination {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }

        .operator-teachers .operator-pagination a,
        .operator-teachers .operator-pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
        }

        .operator-teachers .operator-pagination a:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .operator-teachers .operator-pagination .is-active {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .operator-teachers .operator-pagination .is-disabled span {
            opacity: 0.45;
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .operator-teachers .operator-alert-status,
        .operator-teachers .operator-alert-error {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
        }

        .operator-teachers .operator-alert-status {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .operator-teachers .operator-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .operator-teachers .operator-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .operator-teachers .operator-bulk-toolbar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 16px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: #92400e;
        }

        .operator-teachers .operator-row-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #0f172a;
            cursor: pointer;
        }

        @media (max-width: 1180px) {
            .operator-teachers .operator-teacher-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .operator-teachers .operator-teacher-filters .operator-teacher-search,
            .operator-teachers .operator-teacher-filters .operator-teacher-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .operator-teachers .operator-teacher-filters {
                grid-template-columns: 1fr;
            }

            .operator-teachers .operator-teacher-filters .operator-teacher-filter-actions {
                justify-content: stretch;
            }

            .operator-teachers .operator-teacher-filters .operator-btn-outline,
            .operator-teachers .operator-teacher-filters .operator-primary-button {
                flex: 1;
            }
        }
    </style>

    <section class="operator-teachers">
        <header class="operator-teachers-heading">
            <div>
                <h1>Direktori &amp; Manajemen Data Pegawai</h1>
                <p>Pengelolaan data pendidik dan tenaga kependidikan</p>
            </div>
        </header>

        <section class="operator-teacher-stats" aria-label="Ringkasan data pegawai">
            <article>
                <span>Total Pegawai Terdaftar</span>
                <strong>{{ $totalPegawai }}</strong>
            </article>
            <article>
                <span>Tugas Tambahan / Wali Kelas</span>
                <strong>{{ $totalWaliKelas }}</strong>
            </article>
        </section>

        @if (session('status'))
            <div class="operator-alert-status" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="operator-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="operator-teacher-import-card" aria-label="Impor data pegawai">
            <div class="operator-teacher-import-header">
                <div>
                    <h2>Impor Data Pegawai &amp; GTK (XLSX / CSV)</h2>
                    <p>Unggah berkas <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code> untuk memproses data
                        pegawai secara massal.</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.import.template'))
                    <a class="operator-btn-outline" href="{{ route('operator.pegawai.import.template') }}">
                        Unduh Template XLSX
                    </a>
                @elseif (\Illuminate\Support\Facades\Route::has('operator.gtk.import.template'))
                    <a class="operator-btn-outline" href="{{ route('operator.gtk.import.template') }}">
                        Unduh Template XLSX
                    </a>
                @endif
            </div>

            <form method="POST"
                action="{{ \Illuminate\Support\Facades\Route::has('operator.pegawai.import')
                    ? route('operator.pegawai.import')
                    : (\Illuminate\Support\Facades\Route::has('operator.gtk.import')
                        ? route('operator.gtk.import')
                        : url('/operator/pegawai/import')) }}"
                enctype="multipart/form-data" class="operator-teacher-import-form">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                    aria-label="Pilih berkas impor data pegawai">
                <button type="submit" class="operator-primary-button">
                    Impor Data Pegawai
                </button>
            </form>

            @if (!empty($importWarnings))
                <div class="operator-teacher-import-warnings" role="status">
                    <strong>Catatan selama proses impor:</strong>
                    <ul>
                        @foreach ($importWarnings as $peringatan)
                            <li>{{ $peringatan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        <div class="operator-teachers-actions">
            <a class="operator-btn-outline" href="{{ route('operator.pegawai.arsip') }}">
                <span>Lihat Data Arsip</span>
            </a>

            @if (\Illuminate\Support\Facades\Route::has('operator.pegawai.export'))
                <a class="operator-btn-outline" href="{{ route('operator.pegawai.export', request()->query()) }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>Export Excel</span>
                </a>
            @endif

            <a class="operator-primary-button" href="{{ route('operator.pegawai.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Pegawai Baru</span>
            </a>
        </div>

        <form method="GET" action="{{ route('operator.pegawai.index') }}" class="operator-teacher-filters"
            aria-label="Filter data pegawai">
            <label class="operator-teacher-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input type="search" name="search" value="{{ $searchValue }}"
                    placeholder="Cari nama pegawai, NIP, NUPTK, atau NIK"
                    aria-label="Cari nama pegawai, NIP, NUPTK, atau NIK">
            </label>

            <select name="status_kepegawaian_id" aria-label="Pilih status kepegawaian">
                <option value="">Semua Status Kepegawaian</option>
                @foreach ($opsiStatus as $statusItem)
                    <option value="{{ $statusItem->id }}" @selected((string) $statusSelected === (string) $statusItem->id)>
                        {{ $statusItem->label }}
                    </option>
                @endforeach
            </select>

            <select name="jenis_gtk_id" aria-label="Pilih jenis GTK">
                <option value="">Semua Tugas / GTK</option>
                @foreach ($opsiGtk as $gtkItem)
                    <option value="{{ $gtkItem->id }}" @selected((string) $gtkSelected === (string) $gtkItem->id)>
                        {{ $gtkItem->label }}
                    </option>
                @endforeach
            </select>

            <div class="operator-teacher-filter-actions">
                <a class="operator-btn-outline" href="{{ route('operator.pegawai.index') }}">Reset</a>
                <button class="operator-primary-button" type="submit">Terapkan Filter</button>
            </div>
        </form>

        <div id="bulk-toolbar-pegawai" class="operator-bulk-toolbar" role="region" aria-label="Aksi massal pegawai">
            <span>
                <strong data-bulk-count>0</strong> data pegawai dipilih
            </span>
            <button type="submit" form="form-bulk-pegawai" class="operator-btn-danger-outline"
                onclick="return confirm('Arsipkan seluruh data pegawai yang dipilih?')">
                Arsipkan Terpilih
            </button>
        </div>

        <form id="form-bulk-pegawai" method="POST" action="{{ $bulkDestroyUrl }}">
            @csrf
            @method('DELETE')
        </form>

        <section class="operator-teacher-table-card" aria-label="Daftar data pegawai">
            <div class="operator-teacher-table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 36px;">
                                <input type="checkbox" class="operator-row-checkbox" data-select-all
                                    aria-label="Pilih semua data pegawai di halaman ini">
                            </th>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>NIP / NUPTK / NIK</th>
                            <th>Status &amp; Tugas</th>
                            <th>L/P &amp; No. HP</th>
                            <th>Akun Madrasah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPegawai as $index => $pegawai)
                            @php
                                $nomor = $isPaginator ? $daftarPegawai->firstItem() + $index : $index + 1;
                                $jkKode = $pegawai->jenis_kelamin?->value ?? (string) ($pegawai->jenis_kelamin ?? '');
                                $jkLabel =
                                    $jkKode === 'L' ? 'Laki-laki' : ($jkKode === 'P' ? 'Perempuan' : ($jkKode ?: '—'));
                                $noHp = $pegawai->no_hp_wa ?? ($pegawai->no_hp ?? '—');
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $pegawai->getKey() }}"
                                        form="form-bulk-pegawai" class="operator-row-checkbox" data-row-check
                                        aria-label="Pilih {{ $pegawai->nama_lengkap ?? 'pegawai' }}">
                                </td>
                                <td>{{ $nomor }}</td>
                                <td>
                                    <strong>{{ $pegawai->nama_lengkap ?? '—' }}</strong>
                                    @if ($pegawai->rombelWali && $pegawai->rombelWali->isNotEmpty())
                                        <small style="display:block; color:#047857; font-weight:600;">
                                            Wali Kelas: {{ $pegawai->rombelWali->pluck('nama')->join(', ') }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span style="display:block;">NIP: {{ $pegawai->nip ?? '—' }}</span>
                                    <small style="display:block; color:#64748b;">NUPTK:
                                        {{ $pegawai->nuptk ?? '—' }}</small>
                                    <small style="display:block; color:#64748b;">NIK: {{ $pegawai->nik ?? '—' }}</small>
                                </td>
                                <td>
                                    <span
                                        style="display:block; font-weight:600;">{{ $pegawai->jenisGtk?->label ?? '—' }}</span>
                                    <span
                                        style="display:block; font-weight:600;">{{ $pegawai->mata_pelajaran_diampu ?? '—' }}</span>
                                    <small
                                        style="display:block; color:#64748b;">{{ $pegawai->statusKepegawaian?->label ?? '—' }}</small>
                                </td>
                                <td>
                                    <span style="display:block;">{{ $jkLabel }}</span>
                                    <small style="display:block; color:#64748b;">{{ $noHp }}</small>
                                </td>
                                <td>
                                    @if ($pegawai->pengguna)
                                        <span style="color:#047857;">{{ $pegawai->pengguna->username }}</span>
                                    @else
                                        <span style="color:#94a3b8;">Belum terhubung</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="operator-row-actions">
                                        <a class="operator-btn-edit-outline"
                                            href="{{ route('operator.pegawai.edit', $pegawai) }}">
                                            Kelola / Edit
                                        </a>
                                        <form method="POST" action="{{ route('operator.pegawai.destroy', $pegawai) }}"
                                            onsubmit="return confirm('Arsipkan data pegawai ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="operator-btn-danger-outline">
                                                Arsipkan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="operator-teacher-empty">
                                    <strong>Belum Ada Data Pegawai Dimuat</strong>
                                    <p>Gunakan tombol di atas untuk menambah pegawai baru secara manual<br>
                                        atau impor data dari berkas XLSX/CSV.</p>
                                    <a class="operator-primary-button" href="{{ route('operator.pegawai.create') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14M5 12h14" />
                                        </svg>
                                        Tambah Pegawai Baru
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="operator-teacher-table-footer">
                <span>
                    Menampilkan
                    <strong>{{ $isPaginator ? $daftarPegawai->firstItem() ?? 0 : ($daftarPegawai->count() > 0 ? 1 : 0) }}–{{ $isPaginator ? $daftarPegawai->lastItem() ?? 0 : $daftarPegawai->count() }}</strong>
                    dari
                    <strong>{{ $isPaginator ? $daftarPegawai->total() : $totalPegawai }}</strong> pegawai
                </span>

                @if ($isPaginator && $daftarPegawai->hasPages())
                    <nav class="operator-pagination" aria-label="Navigasi halaman pegawai">
                        @if ($daftarPegawai->onFirstPage())
                            <span class="is-disabled" aria-disabled="true">&lsaquo;</span>
                        @else
                            <a href="{{ $daftarPegawai->previousPageUrl() }}" rel="prev"
                                aria-label="Halaman sebelumnya">&lsaquo;</a>
                        @endif

                        @foreach ($daftarPegawai->getUrlRange(1, $daftarPegawai->lastPage()) as $halaman => $url)
                            @if ($halaman === $daftarPegawai->currentPage())
                                <span class="is-active" aria-current="page">{{ $halaman }}</span>
                            @else
                                <a href="{{ $url }}">{{ $halaman }}</a>
                            @endif
                        @endforeach

                        @if ($daftarPegawai->hasMorePages())
                            <a href="{{ $daftarPegawai->nextPageUrl() }}" rel="next"
                                aria-label="Halaman berikutnya">&rsaquo;</a>
                        @else
                            <span class="is-disabled" aria-disabled="true">&rsaquo;</span>
                        @endif
                    </nav>
                @endif
            </footer>
        </section>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.querySelector('[data-select-all]');
            const rowChecks = Array.from(document.querySelectorAll('[data-row-check]'));
            const toolbar = document.getElementById('bulk-toolbar-pegawai');
            const countEl = toolbar?.querySelector('[data-bulk-count]');

            const syncBulkState = () => {
                const checked = rowChecks.filter(cb => cb.checked);
                if (countEl) countEl.textContent = String(checked.length);
                if (toolbar) toolbar.style.display = checked.length > 0 ? 'flex' : 'none';
                if (selectAll) {
                    selectAll.checked = rowChecks.length > 0 && checked.length === rowChecks.length;
                    selectAll.indeterminate = checked.length > 0 && checked.length < rowChecks.length;
                }
            };

            selectAll?.addEventListener('change', () => {
                rowChecks.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
                syncBulkState();
            });

            rowChecks.forEach(cb => cb.addEventListener('change', syncBulkState));
        });
    </script>
@endsection

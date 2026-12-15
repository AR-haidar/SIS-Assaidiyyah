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

    <style>
        /* Dialog konfirmasi arsip */
        dialog.operator-confirm-dialog {
            position: fixed;
            inset: 0;
            margin: auto;
            width: min(440px, calc(100vw - 32px));
            height: fit-content;
            max-height: calc(100dvh - 32px);
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        }

        .operator-students {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .operator-students .operator-student-import-card {
            padding: 20px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-students .operator-student-import-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .operator-students .operator-student-import-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-students .operator-student-import-header p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .operator-students .operator-student-import-form {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .operator-students .operator-student-import-form input[type="file"] {
            flex: 1 1 280px;
            min-height: 42px;
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            color: #334155;
        }

        .operator-students .operator-student-import-form input[type="file"]::file-selector-button {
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

        .operator-students .operator-student-import-warnings {
            margin-top: 14px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 13.5px;
        }

        .operator-students .operator-student-import-warnings ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }

        .operator-students .operator-students-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .operator-students .operator-btn-outline {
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

        .operator-students .operator-btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .operator-students .operator-btn-danger-outline {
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

        .operator-students .operator-btn-danger-outline:hover {
            background: #fee2e2;
            border-color: #f87171;
        }

        .operator-students .operator-btn-edit-outline {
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

        .operator-students .operator-btn-edit-outline:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .operator-students .operator-student-filters {
            display: grid;
            grid-template-columns: minmax(280px, 2.2fr) repeat(3, minmax(145px, 1fr)) auto;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-students .operator-student-search {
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

        .operator-students .operator-student-search:focus-within {
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-students .operator-student-search svg {
            flex-shrink: 0;
            color: #64748b;
        }

        .operator-students .operator-student-search input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 13.5px;
            color: #0f172a;
        }

        .operator-students .operator-student-search input::placeholder {
            color: #94a3b8;
        }

        .operator-students .operator-student-filters select {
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

        .operator-students .operator-student-filters select:focus {
            outline: 0;
            background-color: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-students .operator-student-filter-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            white-space: nowrap;
        }

        .operator-students .operator-primary-button {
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

        .operator-students .operator-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .operator-students .operator-bulk-toolbar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 12px 16px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
        }

        .operator-students .operator-bulk-toolbar strong {
            color: #991b1b;
            font-size: 13.5px;
        }

        .operator-students .operator-student-table-footer {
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

        .operator-students .operator-pagination {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
        }

        .operator-students .operator-pagination a,
        .operator-students .operator-pagination span {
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

        .operator-students .operator-pagination a:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .operator-students .operator-pagination .is-active {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .operator-students .operator-pagination .is-disabled span {
            opacity: 0.45;
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .operator-students .operator-alert-status,
        .operator-students .operator-alert-error {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
        }

        .operator-students .operator-alert-status {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .operator-students .operator-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .operator-students .operator-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        /* Dialog konfirmasi arsip */
        dialog.operator-confirm-dialog {
            width: min(440px, calc(100vw - 32px));
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        }

        dialog.operator-confirm-dialog::backdrop {
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(2px);
        }

        dialog.operator-confirm-dialog .dialog-body {
            padding: 22px 24px 18px;
        }

        dialog.operator-confirm-dialog .dialog-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fef2f2;
            color: #dc2626;
            margin-bottom: 12px;
        }

        dialog.operator-confirm-dialog h3 {
            margin: 0 0 8px;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        dialog.operator-confirm-dialog p {
            margin: 0;
            font-size: 14px;
            line-height: 1.55;
            color: #475569;
        }

        dialog.operator-confirm-dialog .dialog-target-name {
            display: inline-block;
            margin-top: 8px;
            padding: 6px 10px;
            border-radius: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }

        dialog.operator-confirm-dialog .dialog-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 24px 20px;
            border-top: 1px solid #f1f5f9;
        }

        dialog.operator-confirm-dialog .btn-dialog-cancel {
            min-height: 38px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-confirm-dialog .btn-dialog-cancel:hover {
            background: #f8fafc;
        }

        dialog.operator-confirm-dialog .btn-dialog-danger {
            min-height: 38px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #dc2626;
            background: #dc2626;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-confirm-dialog .btn-dialog-danger:hover {
            background: #b91c1c;
        }

        @media (max-width: 1180px) {
            .operator-students .operator-student-filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .operator-students .operator-student-filters .operator-student-search,
            .operator-students .operator-student-filters .operator-student-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {
            .operator-students .operator-student-filters {
                grid-template-columns: 1fr;
            }

            .operator-students .operator-student-filters .operator-student-filter-actions {
                justify-content: stretch;
            }

            .operator-students .operator-student-filters .operator-btn-outline,
            .operator-students .operator-student-filters .operator-primary-button {
                flex: 1;
            }
        }
    </style>

    <section class="operator-students">
        <header class="operator-students-heading">
            <div>
                <h1>Direktori &amp; Manajemen Data Siswa</h1>
                <p>Kelola biodata siswa, status verifikasi, penempatan rombel, dan akun login siswa</p>
            </div>
        </header>

        <section class="operator-student-stats" aria-label="Ringkasan siswa">
            <article>
                <span>Total Siswa Aktif</span>
                <strong>{{ $statistik['total'] ?? 0 }} Siswa</strong>
            </article>
            <article>
                <span>Siswa Laki-laki</span>
                <strong>{{ $statistik['laki_laki'] ?? 0 }} Siswa</strong>
            </article>
            <article>
                <span>Siswi Perempuan</span>
                <strong>{{ $statistik['perempuan'] ?? 0 }} Siswi</strong>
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

        <section class="operator-student-import-card" aria-label="Impor data siswa">
            <div class="operator-student-import-header">
                <div>
                    <h2>Impor Data Siswa (EMIS / XLSX / CSV)</h2>
                    <p>Unggah berkas <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code> untuk memproses data
                        siswa secara massal.</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('operator.siswa.import.template'))
                    <a class="operator-btn-outline" href="{{ route('operator.siswa.import.template') }}">
                        Unduh Template XLSX
                    </a>
                @endif
            </div>

            <form method="POST"
                action="{{ \Illuminate\Support\Facades\Route::has('operator.siswa.import') ? route('operator.siswa.import') : url('/operator/siswa/import') }}"
                enctype="multipart/form-data" class="operator-student-import-form">
                @csrf
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                    aria-label="Pilih berkas impor siswa">
                <button type="submit" class="operator-primary-button">
                    Impor Data Siswa
                </button>
            </form>

            @if (!empty($importWarnings))
                <div class="operator-student-import-warnings" role="status">
                    <strong>Catatan selama proses impor:</strong>
                    <ul>
                        @foreach ($importWarnings as $peringatan)
                            <li>{{ $peringatan }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>

        <div class="operator-students-actions">
            <a class="operator-btn-outline" href="{{ route('operator.siswa.arsip') }}">
                <span>Data Arsip</span>
            </a>
            <a class="operator-btn-outline" href="{{ route('operator.siswa.export', request()->query()) }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                    <polyline points="7 10 12 15 17 10" />
                    <line x1="12" y1="15" x2="12" y2="3" />
                </svg>
                <span>Export Excel</span>
            </a>

            <a class="operator-primary-button" href="{{ route('operator.siswa.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Siswa Baru</span>
            </a>
        </div>

        <form method="GET" action="{{ route('operator.siswa.index') }}" class="operator-student-filters"
            aria-label="Filter data siswa">
            <label class="operator-student-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                    placeholder="Cari nama, NISN, NIK, ortu, atau no. HP"
                    aria-label="Cari nama siswa, NISN, NIK, nama orang tua, atau nomor telepon">
            </label>

            <select name="kelas" id="filter-kelas-siswa" aria-label="Filter Kelas">
                <option value="">Semua Kelas</option>
                @foreach (range(1, 6) as $kelas)
                    <option value="{{ $kelas }}" @selected((string) ($filter['kelas'] ?? '') === (string) $kelas)>
                        Kelas {{ $kelas }}
                    </option>
                @endforeach
            </select>

            <select name="rombel" id="filter-rombel-siswa" data-default-label="Semua Rombel" aria-label="Filter Rombel">
                <option value="">Semua Rombel</option>
                @if ($daftarRombel->isNotEmpty())
                    @foreach ($daftarRombel as $itemRombel)
                        <option value="{{ $itemRombel->nama }}" data-tingkat="{{ $itemRombel->tingkat }}"
                            @selected(($filter['rombel'] ?? '') === $itemRombel->nama)>
                            {{ $itemRombel->nama }}
                        </option>
                    @endforeach
                @else
                    @foreach (['01', '02', '03'] as $kodeRombel)
                        <option value="{{ $kodeRombel }}" @selected(($filter['rombel'] ?? '') === $kodeRombel)>
                            Rombel {{ $kodeRombel }}
                        </option>
                    @endforeach
                @endif
            </select>

            <select name="status_data" aria-label="Filter Status Data">
                <option value="">Semua Status</option>
                @foreach ($opsiStatusData as $nilaiStatus => $labelStatus)
                    <option value="{{ $nilaiStatus }}" @selected(($filter['status_data'] ?? '') === $nilaiStatus)>
                        {{ $labelStatus }}
                    </option>
                @endforeach
            </select>

            <div class="operator-student-filter-actions">
                <a class="operator-btn-outline" href="{{ route('operator.siswa.index') }}">Reset</a>
                <button class="operator-primary-button" type="submit">Terapkan Filter</button>
            </div>
        </form>

        <div id="bulk-toolbar-aktif" class="operator-bulk-toolbar" role="region" aria-label="Aksi massal siswa">
            <strong><span data-bulk-count>0</span> data siswa dipilih</strong>
            <button type="button" id="btn-arsip-massal" class="operator-btn-danger-outline">
                Arsipkan Terpilih
            </button>
        </div>

        <form id="form-bulk-siswa" method="POST" action="{{ route('operator.siswa.bulk.destroy') }}">
            @csrf
            @method('DELETE')

            <section class="operator-student-table-card" aria-label="Daftar data siswa">
                <div class="operator-student-table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 38px;">
                                    <input type="checkbox" data-select-all aria-label="Pilih semua siswa di halaman ini">
                                </th>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN / NIK</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th>L/P</th>
                                <th>Rombel Aktif</th>
                                <th>Status Data</th>
                                <th>Akun Siswa</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $index => $siswa)
                                @php
                                    $nomor = $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1;
                                    $anggotaAktif = $siswa->keanggotaanRombel->sortByDesc('id')->first();
                                    $rombelAktif = $anggotaAktif?->rombel;
                                    $statusValue = $siswa->status_data?->value;
                                    $namaIbu = $siswa->nama_ibu ?? ($siswa->nama_ibu_kandung ?? null);
                                    $jkLabel =
                                        $siswa->jenis_kelamin?->value === 'L' || $siswa->jenis_kelamin === 'L'
                                            ? 'Laki-laki'
                                            : ($siswa->jenis_kelamin?->value === 'P' || $siswa->jenis_kelamin === 'P'
                                                ? 'Perempuan'
                                                : $siswa->jenis_kelamin?->label() ?? '—');
                                @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $siswa->getKey() }}"
                                            data-row-check aria-label="Pilih {{ $siswa->nama_lengkap }}">
                                    </td>
                                    <td>{{ $nomor }}</td>
                                    <td>
                                        <strong>{{ $siswa->nama_lengkap }}</strong>
                                        @if ($namaIbu)
                                            <small style="display:block; color:#64748b;">Ibu: {{ $namaIbu }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="display:block;">NISN: {{ $siswa->nisn ?? '—' }}</span>
                                        <small style="display:block; color:#64748b;">NIK: {{ $siswa->nik ?? '—' }}</small>
                                    </td>
                                    <td>
                                        {{ $siswa->tempat_lahir ?? '—' }}{{ $siswa->tanggal_lahir ? ', ' . $siswa->tanggal_lahir->format('d/m/Y') : '' }}
                                    </td>
                                    <td>{{ $jkLabel }}</td>
                                    <td>
                                        @if ($rombelAktif)
                                            <strong>{{ $rombelAktif->nama }}</strong>
                                        @else
                                            <span style="color:#94a3b8;">Belum ditempatkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($statusValue === 'terverifikasi')
                                            <span style="color:#047857; font-weight:600;">Terverifikasi</span>
                                        @elseif (in_array($statusValue, ['draft', 'draf'], true))
                                            <span style="color:#b45309; font-weight:600;">Draf</span>
                                        @else
                                            <span>{{ $siswa->status_data?->label() ?? '—' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($siswa->pengguna)
                                            <span style="color:#047857;">Aktif ({{ $siswa->pengguna->username }})</span>
                                        @else
                                            <span style="color:#94a3b8;">Belum dibuat</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="operator-row-actions">
                                            <a class="operator-btn-edit-outline"
                                                href="{{ route('operator.siswa.edit', $siswa) }}">
                                                Kelola / Edit
                                            </a>
                                            <button type="button" class="operator-btn-danger-outline"
                                                data-open-arsip-dialog
                                                data-form-id="form-arsip-tunggal-{{ $siswa->getKey() }}"
                                                data-nama-siswa="{{ $siswa->nama_lengkap }}">
                                                Arsipkan
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="operator-student-empty">
                                        <strong>Belum Ada Data Siswa Dimuat</strong>
                                        <p>Gunakan tombol di atas untuk menambah siswa baru secara manual<br
                                                class="operator-student-desktop-break"> atau impor data dari berkas
                                            XLSX/CSV.
                                        </p>
                                        <a class="operator-primary-button" href="{{ route('operator.siswa.create') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <circle cx="9" cy="8" r="3" />
                                                <path d="M3 20v-1a6 6 0 0 1 12 0v1M19 8v6M16 11h6" />
                                            </svg>
                                            Tambah Siswa Baru
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="operator-student-table-footer">
                    <span>
                        Menampilkan
                        <strong>{{ $isPaginator ? $daftarSiswa->firstItem() ?? 0 : ($daftarSiswa->count() > 0 ? 1 : 0) }}–{{ $isPaginator ? $daftarSiswa->lastItem() ?? 0 : $daftarSiswa->count() }}</strong>
                        dari
                        <strong>{{ $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count() }}</strong> siswa
                    </span>

                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <nav class="operator-pagination" aria-label="Navigasi halaman siswa">
                            @if ($daftarSiswa->onFirstPage())
                                <span class="is-disabled" aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarSiswa->previousPageUrl() }}" rel="prev"
                                    aria-label="Halaman sebelumnya">&lsaquo;</a>
                            @endif

                            @foreach ($daftarSiswa->getUrlRange(1, $daftarSiswa->lastPage()) as $halaman => $url)
                                @if ($halaman === $daftarSiswa->currentPage())
                                    <span class="is-active" aria-current="page">{{ $halaman }}</span>
                                @else
                                    <a href="{{ $url }}">{{ $halaman }}</a>
                                @endif
                            @endforeach

                            @if ($daftarSiswa->hasMorePages())
                                <a href="{{ $daftarSiswa->nextPageUrl() }}" rel="next"
                                    aria-label="Halaman berikutnya">&rsaquo;</a>
                            @else
                                <span class="is-disabled" aria-disabled="true">&rsaquo;</span>
                            @endif
                        </nav>
                    @endif
                </footer>
            </section>
        </form>

        @foreach ($daftarSiswa as $siswa)
            <form id="form-arsip-tunggal-{{ $siswa->getKey() }}" method="POST"
                action="{{ route('operator.siswa.destroy', $siswa) }}" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        {{-- Dialog Konfirmasi Arsip Siswa --}}
        <dialog id="dialog-arsip-siswa" class="operator-confirm-dialog" aria-labelledby="dialog-arsip-judul">
            <div class="dialog-body">
                <div class="dialog-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect width="20" height="5" x="2" y="3" rx="1" />
                        <path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8" />
                        <path d="M10 12h4" />
                    </svg>
                </div>
                <h3 id="dialog-arsip-judul">Arsipkan Data Siswa?</h3>
                <p id="dialog-arsip-deskripsi">
                    Data siswa yang diarsipkan akan disembunyikan dari daftar aktif, namun tetap dapat dipulihkan kembali
                    melalui menu <strong>Data Arsip</strong>.
                </p>
                <div id="dialog-arsip-target" class="dialog-target-name"></div>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn-dialog-cancel" id="btn-dialog-arsip-batal">Batal</button>
                <button type="button" class="btn-dialog-danger" id="btn-dialog-arsip-konfirmasi">Ya, Arsipkan</button>
            </div>
        </dialog>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectKelas = document.getElementById('filter-kelas-siswa');
            const selectRombel = document.getElementById('filter-rombel-siswa');
            if (selectKelas && selectRombel) {
                const opsiKosongRombel = selectRombel.querySelector('option[value=""]');
                const labelRombelAsli = selectRombel.getAttribute('data-default-label') || 'Semua Rombel';

                function saringOpsiRombel() {
                    if (opsiKosongRombel) {
                        opsiKosongRombel.textContent = labelRombelAsli;
                        opsiKosongRombel.hidden = false;
                    }

                    const tingkatDipilih = selectKelas.value;
                    let opsiAktifMasihCocok = false;

                    Array.from(selectRombel.options).forEach(function(opt) {
                        if (opt.value === '') {
                            opt.hidden = false;
                            return;
                        }

                        const tingkatOpsi = opt.getAttribute('data-tingkat');
                        const cocok = !tingkatDipilih || !tingkatOpsi || tingkatOpsi === tingkatDipilih;
                        opt.hidden = !cocok;
                        opt.disabled = !cocok;

                        if (cocok && opt.selected) {
                            opsiAktifMasihCocok = true;
                        }
                    });

                    if (selectRombel.value !== '' && !opsiAktifMasihCocok) {
                        selectRombel.value = '';
                    }
                }

                selectKelas.addEventListener('change', saringOpsiRombel);
                saringOpsiRombel();
                setTimeout(saringOpsiRombel, 0);
            }

            const selectAll = document.querySelector('[data-select-all]');
            const rowChecks = Array.from(document.querySelectorAll('[data-row-check]'));
            const bulkToolbar = document.getElementById('bulk-toolbar-aktif');
            const bulkCountEl = bulkToolbar ? bulkToolbar.querySelector('[data-bulk-count]') : null;

            function hitungTerpilih() {
                return rowChecks.filter(function(cb) {
                    return cb.checked;
                }).length;
            }

            function perbaruiBulkToolbar() {
                const jumlahTerpilih = hitungTerpilih();

                if (bulkCountEl) {
                    bulkCountEl.textContent = String(jumlahTerpilih);
                }

                if (bulkToolbar) {
                    bulkToolbar.style.display = jumlahTerpilih > 0 ? 'flex' : 'none';
                }

                if (selectAll && rowChecks.length > 0) {
                    selectAll.checked = jumlahTerpilih === rowChecks.length;
                    selectAll.indeterminate = jumlahTerpilih > 0 && jumlahTerpilih < rowChecks.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    rowChecks.forEach(function(cb) {
                        cb.checked = selectAll.checked;
                    });
                    perbaruiBulkToolbar();
                });
            }

            rowChecks.forEach(function(cb) {
                cb.addEventListener('change', perbaruiBulkToolbar);
            });

            perbaruiBulkToolbar();

            // Dialog konfirmasi arsip (menggantikan confirm() JS)
            const dialogArsip = document.getElementById('dialog-arsip-siswa');
            const dialogJudul = document.getElementById('dialog-arsip-judul');
            const dialogTarget = document.getElementById('dialog-arsip-target');
            const btnBatal = document.getElementById('btn-dialog-arsip-batal');
            const btnKonfirmasi = document.getElementById('btn-dialog-arsip-konfirmasi');
            let targetFormId = null;

            function bukaDialogArsip(judul, labelTarget, formId) {
                if (!dialogArsip) return;
                targetFormId = formId;
                if (dialogJudul) dialogJudul.textContent = judul;
                if (dialogTarget) dialogTarget.textContent = labelTarget;
                if (typeof dialogArsip.showModal === 'function') {
                    dialogArsip.showModal();
                } else {
                    dialogArsip.setAttribute('open', '');
                }
            }

            function tutupDialogArsip() {
                if (!dialogArsip) return;
                targetFormId = null;
                if (typeof dialogArsip.close === 'function') {
                    dialogArsip.close();
                } else {
                    dialogArsip.removeAttribute('open');
                }
            }

            document.querySelectorAll('[data-open-arsip-dialog]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const formId = btn.getAttribute('data-form-id');
                    const namaSiswa = btn.getAttribute('data-nama-siswa') || 'Siswa terpilih';
                    bukaDialogArsip('Arsipkan Data Siswa?', namaSiswa, formId);
                });
            });

            const btnArsipMassal = document.getElementById('btn-arsip-massal');
            if (btnArsipMassal) {
                btnArsipMassal.addEventListener('click', function() {
                    const jumlah = hitungTerpilih();
                    if (jumlah <= 0) return;
                    bukaDialogArsip(
                        'Arsipkan Data Siswa Terpilih?',
                        jumlah + ' data siswa terpilih',
                        'form-bulk-siswa'
                    );
                });
            }

            if (btnBatal) {
                btnBatal.addEventListener('click', tutupDialogArsip);
            }

            if (btnKonfirmasi) {
                btnKonfirmasi.addEventListener('click', function() {
                    if (!targetFormId) return;
                    const formTarget = document.getElementById(targetFormId);
                    tutupDialogArsip();
                    if (formTarget) {
                        formTarget.submit();
                    }
                });
            }

            if (dialogArsip) {
                dialogArsip.addEventListener('click', function(e) {
                    if (e.target === dialogArsip) {
                        tutupDialogArsip();
                    }
                });
            }
        });
    </script>
@endsection

@extends('operator.layout')
@section('title', 'Arsip Data Siswa')
@section('content')
    @php
        $filter = $filter ?? [];
        $opsiStatusData = $opsiStatusData ?? [];
        $daftarRombel = $daftarRombel ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    @endphp

    <style>
        .operator-students {
            display: flex;
            flex-direction: column;
            gap: 18px;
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
        }

        .operator-students .operator-btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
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
            cursor: pointer;
        }

        .operator-students .operator-btn-edit-outline:hover {
            background: #f1f5f9;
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
        }

        .operator-students .operator-btn-danger-outline:hover {
            background: #fee2e2;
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
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
        }

        .operator-students .operator-bulk-toolbar strong {
            color: #0f172a;
            font-size: 13.5px;
        }

        .operator-students .operator-bulk-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .operator-students .operator-student-filters {
            display: grid;
            grid-template-columns: minmax(260px, 2.2fr) repeat(3, minmax(145px, 1fr)) auto;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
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
        }

        .operator-students .operator-student-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .operator-students .operator-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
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

        .operator-students .operator-pagination .is-active span {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .operator-students .operator-pagination .is-disabled span {
            opacity: 0.45;
            background: #f8fafc;
            color: #94a3b8;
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

        .operator-students .operator-btn-hapus-permanen {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid #b91c1c !important;
            background-color: #dc2626 !important;
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .operator-students .operator-btn-hapus-permanen:hover {
            background-color: #b91c1c !important;
            border-color: #991b1b !important;
            color: #ffffff !important;
        }
    </style>

    <section class="operator-students">
        <header class="operator-students-heading">
            <div>
                <h1>Arsip Data Siswa</h1>
                <p>Daftar data siswa yang telah diarsipkan. Anda dapat memulihkannya kembali atau menghapusnya secara
                    permanen.</p>
            </div>
        </header>

        <div class="operator-students-actions">
            <a class="operator-btn-outline" href="{{ route('operator.siswa.index') }}">
                <span>Kembali ke Data Siswa Aktif</span>
            </a>
        </div>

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

        <form method="GET" action="{{ route('operator.siswa.arsip') }}" class="operator-student-filters"
            aria-label="Filter arsip data siswa">
            <label class="operator-student-search">
                <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                    placeholder="Cari nama, NISN, NIK, ortu, atau no. HP"
                    aria-label="Cari nama siswa, NISN, NIK, nama orang tua, atau nomor telepon">
            </label>

            <select name="kelas" aria-label="Filter Kelas">
                <option value="">Semua Kelas</option>
                @foreach (range(1, 6) as $kelas)
                    <option value="{{ $kelas }}" @selected((string) ($filter['kelas'] ?? '') === (string) $kelas)>
                        Kelas {{ $kelas }}
                    </option>
                @endforeach
            </select>

            <select name="rombel" aria-label="Filter Rombel">
                <option value="">Semua Rombel</option>
                @foreach ($daftarRombel as $itemRombel)
                    <option value="{{ $itemRombel->nama }}" @selected(($filter['rombel'] ?? '') === $itemRombel->nama)>
                        {{ $itemRombel->nama }}
                    </option>
                @endforeach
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
                <a class="operator-btn-outline" href="{{ route('operator.siswa.arsip') }}">Reset</a>
                <button class="operator-primary-button" type="submit">Terapkan Filter</button>
            </div>
        </form>

        <div id="bulk-toolbar-arsip" class="operator-bulk-toolbar" role="region" aria-label="Aksi massal arsip siswa">
            <strong><span data-bulk-count>0</span> data siswa terarsip dipilih</strong>
            <div class="operator-bulk-actions">
                <button type="submit" form="form-bulk-arsip" formaction="{{ route('operator.siswa.bulk.restore') }}"
                    formmethod="POST" class="operator-btn-edit-outline"
                    onclick="return confirm('Pulihkan seluruh data siswa terpilih ke daftar aktif?')">
                    Pulihkan Terpilih
                </button>

                <button type="submit" form="form-bulk-arsip" formaction="{{ route('operator.siswa.bulk.force-destroy') }}"
                    formmethod="POST" class="operator-btn-hapus-permanen"
                    style="background-color: #dc2626 !important; border-color: #b91c1c !important; color: #ffffff !important;"
                    onclick="return confirm('PERINGATAN: Seluruh data siswa terpilih akan dihapus PERMANEN dan tidak dapat dikembalikan. Lanjutkan?')">
                    Hapus Permanen Terpilih
                </button>
            </div>
        </div>

        <form id="form-bulk-arsip" method="POST" action="{{ route('operator.siswa.bulk.restore') }}">
            @csrf

            <section class="operator-student-table-card" aria-label="Daftar arsip data siswa">
                <div class="operator-student-table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 38px;">
                                    <input type="checkbox" data-select-all
                                        aria-label="Pilih semua siswa terarsip di halaman ini">
                                </th>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN / NIK</th>
                                <th>Rombel Terakhir</th>
                                <th>Diarsipkan Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $index => $siswa)
                                @php
                                    $nomor = $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1;
                                    $anggotaTerakhir = $siswa->keanggotaanRombel->sortByDesc('id')->first();
                                    $rombelTerakhir = $anggotaTerakhir?->rombel?->nama ?? '—';
                                @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $siswa->getKey() }}" data-row-check
                                            aria-label="Pilih {{ $siswa->nama_lengkap ?? 'siswa' }}">
                                    </td>
                                    <td>{{ $nomor }}</td>
                                    <td><strong>{{ $siswa->nama_lengkap ?? '—' }}</strong></td>
                                    <td>
                                        <span style="display:block;">NISN: {{ $siswa->nisn ?? '—' }}</span>
                                        <small style="display:block; color:#64748b;">NIK: {{ $siswa->nik ?? '—' }}</small>
                                    </td>
                                    <td>{{ $rombelTerakhir }}</td>
                                    <td>{{ $siswa->dihapus_pada ? $siswa->dihapus_pada->format('d/m/Y H:i') : '—' }}</td>
                                    <td>
                                        <div class="operator-row-actions">
                                            <button type="button" class="operator-btn-edit-outline"
                                                onclick="if (confirm('Pulihkan data siswa ini ke daftar aktif?')) { const f = document.getElementById('form-pulihkan-tunggal-{{ $siswa->getKey() }}'); if (f) f.submit(); }">
                                                Pulihkan
                                            </button>

                                            <button type="button" class="operator-btn-hapus-permanen"
                                                style="background-color: #dc2626 !important; border-color: #b91c1c !important; color: #ffffff !important;"
                                                onclick="if (confirm('PERINGATAN: Data siswa ini akan dihapus PERMANEN dan tidak dapat dikembalikan. Lanjutkan?')) { const f = document.getElementById('form-hapus-permanen-tunggal-{{ $siswa->getKey() }}'); if (f) f.submit(); }">
                                                Hapus Permanen
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="operator-student-empty">
                                        <strong>Tidak Ada Data Siswa di Arsip</strong>
                                        <p>Belum ada data siswa yang diarsipkan atau sesuai dengan filter yang dipilih.</p>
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
                        <strong>{{ $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count() }}</strong> siswa terarsip
                    </span>

                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <nav class="operator-pagination" aria-label="Navigasi halaman arsip siswa">
                            @if ($daftarSiswa->onFirstPage())
                                <span class="is-disabled" aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarSiswa->previousPageUrl() }}" rel="prev"
                                    aria-label="Halaman sebelumnya">&lsaquo;</a>
                            @endif

                            @foreach ($daftarSiswa->getUrlRange(1, $daftarSiswa->lastPage()) as $halaman => $url)
                                @if ($halaman === $daftarSiswa->currentPage())
                                    <span class="is-active" aria-current="page"><span>{{ $halaman }}</span></span>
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
            <form id="form-pulihkan-tunggal-{{ $siswa->getKey() }}" method="POST"
                action="{{ route('operator.siswa.restore', $siswa->getKey()) }}" style="display: none;">
                @csrf
            </form>
            <form id="form-hapus-permanen-tunggal-{{ $siswa->getKey() }}" method="POST"
                action="{{ route('operator.siswa.force-destroy', $siswa->getKey()) }}" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.querySelector('[data-select-all]');
            const rowChecks = Array.from(document.querySelectorAll('[data-row-check]'));
            const bulkToolbar = document.getElementById('bulk-toolbar-arsip');
            const bulkCountEl = bulkToolbar ? bulkToolbar.querySelector('[data-bulk-count]') : null;
            const formArsip = document.getElementById('form-bulk-arsip');

            function perbaruiBulkToolbar() {
                const jumlahTerpilih = rowChecks.filter(function(cb) {
                    return cb.checked;
                }).length;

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

            if (formArsip) {
                formArsip.addEventListener('submit', function(e) {
                    const submitter = e.submitter;
                    let methodInput = formArsip.querySelector('input[name="_method"][data-dynamic-method]');
                    if (!methodInput) {
                        methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.setAttribute('data-dynamic-method', '1');
                        formArsip.appendChild(methodInput);
                    }

                    if (submitter && submitter.hasAttribute('formaction') && submitter.getAttribute(
                            'formaction').includes('hapus-permanen')) {
                        methodInput.value = 'DELETE';
                    } else {
                        methodInput.value = 'POST';
                    }
                });
            }

            perbaruiBulkToolbar();
        });
    </script>
@endsection

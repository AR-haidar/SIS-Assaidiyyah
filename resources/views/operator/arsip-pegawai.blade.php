@extends('operator.layout')
@section('title', 'Arsip Data Pegawai')
@section('content')
    @php
        $daftarPegawai = $pegawaiList ?? ($daftarSiswa ?? collect());
        $filter = $filter ?? [];
        $opsiStatus = $opsiStatusKepegawaian ?? collect();
        $opsiGtk = $opsiJenisGtk ?? collect();
        $isPaginator = $daftarPegawai instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $searchValue = $filter['search'] ?? ($filter['q'] ?? request('search', request('q', '')));
        $statusSelected = $filter['status_kepegawaian_id'] ?? request('status_kepegawaian_id', '');
        $gtkSelected = $filter['jenis_gtk_id'] ?? request('jenis_gtk_id', '');
    @endphp

    <style>
        .operator-teachers {
            display: flex;
            flex-direction: column;
            gap: 18px;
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
        }

        .operator-teachers .operator-btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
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
            cursor: pointer;
        }

        .operator-teachers .operator-btn-edit-outline:hover {
            background: #f1f5f9;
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
        }

        .operator-teachers .operator-btn-danger-outline:hover {
            background: #fee2e2;
        }

        .operator-teachers .operator-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .operator-teachers .operator-bulk-toolbar {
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

        .operator-teachers .operator-bulk-toolbar strong {
            color: #0f172a;
            font-size: 13.5px;
        }

        .operator-teachers .operator-bulk-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .operator-teachers .operator-teacher-filters {
            display: grid;
            grid-template-columns: minmax(260px, 2.2fr) repeat(2, minmax(170px, 1fr)) auto;
            align-items: center;
            gap: 10px;
            padding: 14px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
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
        }

        .operator-teachers .operator-teacher-filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .operator-teachers .operator-primary-button {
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

        .operator-teachers .operator-pagination .is-active span {
            background: #0f172a;
            border-color: #0f172a;
            color: #ffffff;
        }

        .operator-teachers .operator-pagination .is-disabled span {
            opacity: 0.45;
            background: #f8fafc;
            color: #94a3b8;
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

        .operator-teachers .operator-btn-hapus-permanen {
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

        .operator-teachers .operator-btn-hapus-permanen:hover {
            background-color: #b91c1c !important;
            border-color: #991b1b !important;
            color: #ffffff !important;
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
                <h1>Arsip Data Pegawai</h1>
                <p>Daftar data pegawai yang telah diarsipkan. Anda dapat memulihkannya kembali atau menghapusnya secara
                    permanen.</p>
            </div>
        </header>

        <div class="operator-teachers-actions">
            <a class="operator-btn-outline" href="{{ route('operator.data-pegawai.index') }}">
                <span>Kembali ke Data Pegawai Aktif</span>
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

        <form method="GET" action="{{ route('operator.pegawai.arsip') }}" class="operator-teacher-filters"
            aria-label="Filter arsip data pegawai">
            <label class="operator-teacher-search">
                <input type="search" name="search" value="{{ $searchValue }}"
                    placeholder="Cari nama pegawai, NIP, NUPTK, atau NIK"
                    aria-label="Cari nama pegawai, NIP, NUPTK, atau NIK">
            </label>

            <select name="status_kepegawaian_id" aria-label="Filter Status Kepegawaian">
                <option value="">Semua Status Kepegawaian</option>
                @foreach ($opsiStatus as $statusItem)
                    <option value="{{ $statusItem->id }}" @selected((string) $statusSelected === (string) $statusItem->id)>
                        {{ $statusItem->label }}
                    </option>
                @endforeach
            </select>

            <select name="jenis_gtk_id" aria-label="Filter Tugas / GTK">
                <option value="">Semua Tugas / GTK</option>
                @foreach ($opsiGtk as $gtkItem)
                    <option value="{{ $gtkItem->id }}" @selected((string) $gtkSelected === (string) $gtkItem->id)>
                        {{ $gtkItem->label }}
                    </option>
                @endforeach
            </select>

            <div class="operator-teacher-filter-actions">
                <a class="operator-btn-outline" href="{{ route('operator.pegawai.arsip') }}">Reset</a>
                <button class="operator-primary-button" type="submit">Terapkan Filter</button>
            </div>
        </form>

        <div id="bulk-toolbar-arsip" class="operator-bulk-toolbar" role="region" aria-label="Aksi massal arsip pegawai">
            <strong><span data-bulk-count>0</span> data pegawai terarsip dipilih</strong>
            <div class="operator-bulk-actions">
                <button type="submit" form="form-bulk-arsip" formaction="{{ route('operator.pegawai.bulk.restore') }}"
                    formmethod="POST" class="operator-btn-edit-outline"
                    onclick="return confirm('Pulihkan seluruh data pegawai terpilih ke daftar aktif?')">
                    Pulihkan Terpilih
                </button>

                <button type="submit" form="form-bulk-arsip"
                    formaction="{{ route('operator.pegawai.bulk.force-destroy') }}" formmethod="POST"
                    class="operator-btn-hapus-permanen"
                    style="background-color: #dc2626 !important; border-color: #b91c1c !important; color: #ffffff !important;"
                    onclick="return confirm('PERINGATAN: Seluruh data pegawai terpilih akan dihapus PERMANEN dan tidak dapat dikembalikan. Lanjutkan?')">
                    Hapus Permanen Terpilih
                </button>
            </div>
        </div>

        <form id="form-bulk-arsip" method="POST" action="{{ route('operator.pegawai.bulk.restore') }}">
            @csrf

            <section class="operator-teacher-table-card" aria-label="Daftar arsip data pegawai">
                <div class="operator-teacher-table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 38px;">
                                    <input type="checkbox" data-select-all
                                        aria-label="Pilih semua pegawai terarsip di halaman ini">
                                </th>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>NIP / NUPTK / NIK</th>
                                <th>Status &amp; Tugas</th>
                                <th>Diarsipkan Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPegawai as $index => $pegawai)
                                @php
                                    $nomor = $isPaginator ? $daftarPegawai->firstItem() + $index : $index + 1;
                                    $dihapusPada = $pegawai->dihapus_pada ?? $pegawai->deleted_at;
                                @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $pegawai->getKey() }}"
                                            data-row-check aria-label="Pilih {{ $pegawai->nama_lengkap ?? 'pegawai' }}">
                                    </td>
                                    <td>{{ $nomor }}</td>
                                    <td><strong>{{ $pegawai->nama_lengkap ?? '—' }}</strong></td>
                                    <td>
                                        <span style="display:block;">NIP: {{ $pegawai->nip ?? '—' }}</span>
                                        <small style="display:block; color:#64748b;">NUPTK:
                                            {{ $pegawai->nuptk ?? '—' }}</small>
                                        <small style="display:block; color:#64748b;">NIK:
                                            {{ $pegawai->nik ?? '—' }}</small>
                                    </td>
                                    <td>
                                        <span
                                            style="display:block; font-weight:600;">{{ $pegawai->jenisGtk?->label ?? '—' }}</span>
                                        <small
                                            style="display:block; color:#64748b;">{{ $pegawai->statusKepegawaian?->label ?? '—' }}</small>
                                    </td>
                                    <td>{{ $dihapusPada ? $dihapusPada->format('d/m/Y H:i') : '—' }}</td>
                                    <td>
                                        <div class="operator-row-actions">
                                            <button type="button" class="operator-btn-edit-outline"
                                                onclick="if (confirm('Pulihkan data pegawai ini ke daftar aktif?')) { const f = document.getElementById('form-pulihkan-tunggal-{{ $pegawai->getKey() }}'); if (f) f.submit(); }">
                                                Pulihkan
                                            </button>

                                            <button type="button" class="operator-btn-hapus-permanen"
                                                style="background-color: #dc2626 !important; border-color: #b91c1c !important; color: #ffffff !important;"
                                                onclick="if (confirm('PERINGATAN: Data pegawai ini akan dihapus PERMANEN dan tidak dapat dikembalikan. Lanjutkan?')) { const f = document.getElementById('form-hapus-permanen-tunggal-{{ $pegawai->getKey() }}'); if (f) f.submit(); }">
                                                Hapus Permanen
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="operator-teacher-empty">
                                        <strong>Tidak Ada Data Pegawai di Arsip</strong>
                                        <p>Belum ada data pegawai yang diarsipkan atau sesuai dengan filter yang dipilih.
                                        </p>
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
                        <strong>{{ $isPaginator ? $daftarPegawai->total() : $daftarPegawai->count() }}</strong> pegawai
                        terarsip
                    </span>

                    @if ($isPaginator && $daftarPegawai->hasPages())
                        <nav class="operator-pagination" aria-label="Navigasi halaman arsip pegawai">
                            @if ($daftarPegawai->onFirstPage())
                                <span class="is-disabled" aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarPegawai->previousPageUrl() }}" rel="prev"
                                    aria-label="Halaman sebelumnya">&lsaquo;</a>
                            @endif

                            @foreach ($daftarPegawai->getUrlRange(1, $daftarPegawai->lastPage()) as $halaman => $url)
                                @if ($halaman === $daftarPegawai->currentPage())
                                    <span class="is-active" aria-current="page"><span>{{ $halaman }}</span></span>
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
        </form>

        @foreach ($daftarPegawai as $pegawai)
            <form id="form-pulihkan-tunggal-{{ $pegawai->getKey() }}" method="POST"
                action="{{ route('operator.pegawai.restore', $pegawai->getKey()) }}" style="display: none;">
                @csrf
            </form>
            <form id="form-hapus-permanen-tunggal-{{ $pegawai->getKey() }}" method="POST"
                action="{{ route('operator.pegawai.force-destroy', $pegawai->getKey()) }}" style="display: none;">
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

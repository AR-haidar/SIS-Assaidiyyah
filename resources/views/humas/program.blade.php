@extends('humas.layout')
@section('title', 'Program & Ekstrakurikuler')
@section('content')
    @php
        $daftarProgram = $daftarProgram ?? collect();
        $isPaginator = $daftarProgram instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarProgram->total() : $daftarProgram->count(),
            'draft' => 0,
            'unggulan' => 0,
        ];
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.program.index')
            ? route('humas.program.index')
            : url('/humas/program');
        $urlCreate = \Illuminate\Support\Facades\Route::has('humas.program.create')
            ? route('humas.program.create')
            : url('/humas/program/tambah');
        $urlBulk = \Illuminate\Support\Facades\Route::has('humas.program.bulk')
            ? route('humas.program.bulk')
            : url('/humas/program/bulk');
    @endphp

    <style>
        .hm-program-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-program-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-program-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-program-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-program-page a.hm-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .hm-program-page a.hm-btn-add:hover {
            background: #1d4ed8;
        }

        .hm-program-page .hm-alert-success {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 13.5px;
            font-weight: 500;
        }

        .hm-program-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-program-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-program-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .hm-program-page .hm-stat-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-program-page .hm-stat-card span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .hm-program-page .hm-stat-card strong {
            display: block;
            margin-top: 6px;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-program-page .hm-stat-card small {
            display: block;
            margin-top: 4px;
            font-size: 11.5px;
            color: #64748b;
        }

        .hm-program-page .hm-stat-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 46px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .hm-program-page .hm-filter-card {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-program-page .hm-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .hm-program-page .hm-tabs a {
            display: inline-flex;
            align-items: center;
            min-height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #f8fafc;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-program-page .hm-tabs a.active {
            border-color: #1d4ed8;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .hm-program-page .hm-filter-row {
            display: grid;
            grid-template-columns: minmax(200px, 2fr) minmax(160px, 1fr) auto;
            gap: 10px;
            align-items: center;
        }

        .hm-program-page .hm-search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .hm-program-page .hm-search-wrap svg {
            position: absolute;
            left: 11px;
            width: 15px;
            height: 15px;
            color: #64748b;
            pointer-events: none;
        }

        .hm-program-page .hm-filter-row input[type="search"],
        .hm-program-page .hm-filter-row select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .hm-program-page .hm-filter-row input[type="search"] {
            padding: 0 12px 0 34px;
        }

        .hm-program-page .hm-filter-row select {
            padding: 0 10px;
        }

        .hm-program-page button.hm-btn-filter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .hm-program-page button.hm-btn-filter:hover {
            background: #f8fafc !important;
        }

        .hm-program-page .hm-bulk-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #475569;
        }

        .hm-program-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-program-page button.hm-btn-bulk-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #93c5fd !important;
            border-radius: 8px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-program-page button.hm-btn-bulk-draft:hover:not(:disabled) {
            background: #dbeafe !important;
        }

        .hm-program-page button.hm-btn-bulk-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #b91c1c !important;
            border-radius: 8px;
            background: #dc2626 !important;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-program-page button.hm-btn-bulk-delete:hover:not(:disabled) {
            background: #b91c1c !important;
        }

        .hm-program-page .hm-bulk-actions button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .hm-program-page .hm-table-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .hm-program-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-program-page table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .hm-program-page thead th {
            padding: 12px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            text-align: left;
            white-space: nowrap;
        }

        .hm-program-page tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .hm-program-page tbody tr:hover td {
            background: #f8fafc;
        }

        .hm-program-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
            accent-color: #2563eb;
        }

        .hm-program-page .hm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-program-page .hm-badge-ok {
            background: #dcfce7;
            color: #166534;
        }

        .hm-program-page .hm-badge-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .hm-program-page .hm-badge-order {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 700;
        }

        .hm-program-page .hm-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .hm-program-page a.hm-btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            box-sizing: border-box;
        }

        .hm-program-page a.hm-btn-edit:hover {
            background: #eff6ff !important;
            border-color: #93c5fd;
            color: #1d4ed8 !important;
        }

        .hm-program-page button.hm-btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #b91c1c !important;
            border-radius: 8px;
            background: #dc2626 !important;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-program-page button.hm-btn-delete:hover {
            background: #b91c1c !important;
        }

        .hm-program-page .hm-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            background: #f8fafc;
            font-size: 12.5px;
            color: #64748b;
        }

        @media (max-width: 900px) {

            .hm-program-page .hm-filter-row,
            .hm-program-page .hm-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-program-page" data-humas-programs>
        <header class="hm-heading">
            <div>
                <h1>Kelola Program &amp; Ekstrakurikuler</h1>
                <p>Manajemen katalog program kurikuler unggulan, keagamaan, dan kegiatan ekstrakurikuler santri yang
                    disinkronisasi ke portal publik madrasah.</p>
            </div>
            <a href="{{ $urlCreate }}" class="hm-btn-add">+ Tambah Program</a>
        </header>

        @if (session('status'))
            <div role="status" class="hm-alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="hm-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hm-stats-grid">
            <article class="hm-stat-card">
                <div>
                    <span>Total Program</span>
                    <strong data-program-total>{{ $statistik['total'] ?? 0 }}</strong>
                    <small>Semua katalog terdaftar</small>
                </div>
                <span class="hm-stat-pill">ALL</span>
            </article>
            <article class="hm-stat-card">
                <div>
                    <span>Status Draft</span>
                    <strong data-program-drafts>{{ $statistik['draft'] ?? 0 }}</strong>
                    <small>Perlu penyelesaian data</small>
                </div>
                <span class="hm-stat-pill">DRAFT</span>
            </article>
        </div>

        <form method="GET" action="{{ $urlIndex }}" class="hm-filter-card" aria-label="Filter program">
            <div class="hm-tabs">
                <a href="{{ $urlIndex }}" class="{{ !request('kelompok') ? 'active' : '' }}">Semua Kategori (<span
                        data-program-all-count>{{ $statistik['total'] ?? 0 }}</span>)</a>
                <a href="{{ $urlIndex . '?kelompok=unggulan' }}"
                    class="{{ request('kelompok') === 'unggulan' ? 'active' : '' }}">Program Unggulan
                    ({{ $statistik['unggulan'] ?? 0 }})</a>
                <a href="{{ $urlIndex . '?kelompok=ekstrakurikuler' }}"
                    class="{{ request('kelompok') === 'ekstrakurikuler' ? 'active' : '' }}">Ekstrakurikuler</a>
            </div>
            <div class="hm-filter-row">
                <div class="hm-search-wrap">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.3-4.3" />
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}" data-program-search
                        placeholder="Cari nama program...">
                </div>
                <select name="status" data-program-status aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="terbit" @selected(request('status') === 'terbit')>Published</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
                <button class="hm-btn-filter" type="submit" data-program-sort>
                    <span>Terapkan Filter</span>
                </button>
            </div>
        </form>

        <section class="hm-table-card">
            <form method="POST" action="{{ $urlBulk }}" id="form-program-bulk">
                @csrf
                <input type="hidden" name="aksi" id="program-bulk-aksi" value="">

                <div class="hm-bulk-bar">
                    <span><strong id="program-selected-count">0</strong> program dipilih</span>
                    <div class="hm-bulk-actions">
                        <button type="submit" class="hm-btn-bulk-draft" id="btn-program-bulk-draft" disabled>
                            Jadikan Draft
                        </button>
                        <button type="submit" class="hm-btn-bulk-delete" id="btn-program-bulk-delete" disabled>
                            Hapus Terpilih
                        </button>
                    </div>
                </div>

                <div class="hm-table-scroll">
                    <table class="humas-program-table">
                        <thead>
                            <tr>
                                <th style="width:40px;">
                                    <input type="checkbox" id="program-select-all" aria-label="Pilih semua program">
                                </th>
                                <th>No</th>
                                <th>Urutan</th>
                                <th>Thumbnail</th>
                                <th>Nama Program</th>
                                <th>Kategori</th>
                                <th>Deskripsi Ringkas</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody data-program-rows>
                            @forelse ($daftarProgram as $index => $prog)
                                @php
                                    $nomor = $isPaginator ? $daftarProgram->firstItem() + $index : $index + 1;
                                    $isAktif = (bool) ($prog->aktif ?? true);
                                    $statusLabel = $isAktif ? 'Published' : 'Draft';
                                    $urlEdit = \Illuminate\Support\Facades\Route::has('humas.program.edit')
                                        ? route('humas.program.edit', $prog)
                                        : url('/humas/program/' . $prog->id . '/edit');
                                    $urlDestroy = \Illuminate\Support\Facades\Route::has('humas.program.destroy')
                                        ? route('humas.program.destroy', $prog)
                                        : url('/humas/program/' . $prog->id);
                                @endphp
                                <tr>
                                    <td>
                                        <input type="checkbox" name="ids[]" value="{{ $prog->id }}"
                                            class="program-row-checkbox" aria-label="Pilih {{ $prog->nama }}">
                                    </td>
                                    <td>{{ $nomor }}</td>
                                    <td>
                                        <span class="hm-badge hm-badge-order">#{{ $prog->urutan ?? 0 }}</span>
                                    </td>
                                    <td>
                                        @if ($prog->foto_berkas_id)
                                            <span class="hm-badge hm-badge-ok">Ada Foto</span>
                                        @else
                                            <span class="hm-badge hm-badge-muted">&mdash;</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $prog->nama }}</strong></td>
                                    <td>{{ $prog->kategori ?? 'Program Unggulan' }}</td>
                                    <td>{{ $prog->deskripsi ?? '—' }}</td>
                                    <td>
                                        <span class="hm-badge {{ $isAktif ? 'hm-badge-ok' : 'hm-badge-muted' }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="hm-row-actions">
                                            <a href="{{ $urlEdit }}" class="hm-btn-edit">Edit</a>
                                            <button type="button" class="hm-btn-delete"
                                                data-delete-url="{{ $urlDestroy }}"
                                                data-delete-nama="{{ $prog->nama }}">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" style="text-align:center; padding:24px; color:#64748b;">
                                        Belum ada data program &amp; ekstrakurikuler yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <form method="POST" id="form-program-single-delete" style="display:none;">
                @csrf
                @method('DELETE')
            </form>

            <footer class="hm-table-footer">
                <span data-program-count>Menampilkan {{ $daftarProgram->count() }} dari
                    {{ $isPaginator ? $daftarProgram->total() : $daftarProgram->count() }} data program</span>
                <nav data-program-pagination aria-label="Halaman program">
                    @if ($isPaginator && $daftarProgram->hasPages())
                        {{ $daftarProgram->links() }}
                    @endif
                </nav>
            </footer>
        </section>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('program-select-all');
            const checkboxes = Array.from(document.querySelectorAll('.program-row-checkbox'));
            const selectedCountEl = document.getElementById('program-selected-count');
            const btnBulkDraft = document.getElementById('btn-program-bulk-draft');
            const btnBulkDelete = document.getElementById('btn-program-bulk-delete');
            const bulkForm = document.getElementById('form-program-bulk');
            const bulkAksiInput = document.getElementById('program-bulk-aksi');
            const singleDeleteForm = document.getElementById('form-program-single-delete');

            function syncBulkState() {
                const checkedCount = checkboxes.filter((cb) => cb.checked).length;
                if (selectedCountEl) {
                    selectedCountEl.textContent = String(checkedCount);
                }
                const disabled = checkedCount === 0;
                if (btnBulkDraft) btnBulkDraft.disabled = disabled;
                if (btnBulkDelete) btnBulkDelete.disabled = disabled;

                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && checkedCount === checkboxes.length;
                    selectAll.indeterminate = checkedCount > 0 && checkedCount < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    checkboxes.forEach((cb) => {
                        cb.checked = selectAll.checked;
                    });
                    syncBulkState();
                });
            }

            checkboxes.forEach((cb) => {
                cb.addEventListener('change', syncBulkState);
            });

            if (btnBulkDraft && bulkAksiInput) {
                btnBulkDraft.addEventListener('click', function() {
                    bulkAksiInput.value = 'draft';
                });
            }

            if (btnBulkDelete && bulkAksiInput && bulkForm) {
                btnBulkDelete.addEventListener('click', function(e) {
                    const checkedCount = checkboxes.filter((cb) => cb.checked).length;
                    if (checkedCount === 0) {
                        e.preventDefault();
                        return;
                    }
                    if (!confirm('Yakin ingin menghapus ' + checkedCount + ' program terpilih?')) {
                        e.preventDefault();
                        return;
                    }
                    bulkAksiInput.value = 'delete';
                });
            }

            document.querySelectorAll('[data-delete-url]').forEach((btn) => {
                btn.addEventListener('click', function() {
                    const url = this.getAttribute('data-delete-url');
                    const nama = this.getAttribute('data-delete-nama') || 'program ini';
                    if (!url || !singleDeleteForm) return;
                    if (confirm('Yakin ingin menghapus program "' + nama + '"?')) {
                        singleDeleteForm.setAttribute('action', url);
                        singleDeleteForm.submit();
                    }
                });
            });

            syncBulkState();
        });
    </script>
@endsection

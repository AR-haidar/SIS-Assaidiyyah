@extends('humas.layout')
@section('title', 'Program & Ekstrakurikuler')
@section('page-class', 'humas-program-editor')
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
            display: grid;
            gap: 18px;
            width: 100%;
            container-type: inline-size;
        }

        .hm-program-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px 16px;
        }

        .hm-program-page .hm-heading h1 {
            margin: 0;
        }

        .hm-program-page .hm-heading p {
            max-width: 65ch;
            margin: 5px 0 0;
            font-size: 13px;
            line-height: 1.5;
            color: #60758d;
        }

        .hm-program-page a.hm-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #206bc7;
            border-radius: 8px;
            background: #206bc7;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .hm-program-page a.hm-btn-add:hover {
            background: #1956a3;
            border-color: #1956a3;
        }

        .hm-program-page .hm-alert-success {
            padding: 12px 15px;
            border-radius: 9px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 14px;
            font-weight: 600;
        }

        .hm-program-page .hm-alert-error {
            padding: 12px 15px;
            border-radius: 9px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 14px;
        }

        .hm-program-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-program-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        .hm-program-page .hm-filter-card {
            display: flex;
            flex-flow: row wrap;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .hm-program-page .hm-tabs {
            flex: 1 1 380px;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .hm-program-page .hm-tabs a {
            display: inline-flex;
            align-items: center;
            min-height: 36px;
            padding: 0 13px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            color: #526a84;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-program-page .hm-tabs a:hover {
            border-color: #bfd6f4;
            background: #edf4fc;
            color: #206bc7;
        }

        .hm-program-page .hm-tabs a.active {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .hm-program-page .hm-tabs a.active:hover {
            border-color: #1956a3;
            background: #1956a3;
            color: #fff;
        }

        .hm-program-page .hm-filter-row {
            flex: 1 1 340px;
            display: grid;
            grid-template-columns: minmax(140px, 1fr) minmax(120px, .65fr) auto;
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
            color: #60758d;
            pointer-events: none;
        }

        .hm-program-page .hm-filter-row input[type="search"],
        .hm-program-page .hm-filter-row select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            color: #263b53;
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
            padding: 0 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .hm-program-page .hm-bulk-bar {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 16px;
            background: #edf4fc;
            border-bottom: 1px solid #c8dcf7;
            font-size: 13px;
            color: #173b66;
        }

        .hm-program-page .hm-bulk-bar.is-visible {
            display: flex;
        }

        .hm-program-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-program-page button.hm-btn-bulk-draft,
        .hm-program-page button.hm-btn-bulk-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-program-page .hm-bulk-actions button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .hm-program-page .hm-table-card {
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            overflow: hidden;
        }

        .hm-program-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-program-page .hm-table-scroll table {
            width: 100%;
            min-width: 920px;
            font-size: 13px;
        }

        .hm-program-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            cursor: pointer;
            accent-color: #206bc7;
        }

        .hm-program-page .hm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-program-page .hm-program-thumb {
            display: grid;
            place-items: center;
            width: 60px;
            height: 45px;
            border-radius: 6px;
            background: #eaf2ff;
            color: #60758d;
            object-fit: cover;
        }

        .hm-program-page .hm-program-description {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            max-width: 30ch;
            overflow: hidden;
            line-height: 1.5;
        }

        .hm-program-page .hm-table-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border-top: 1px solid #e7edf4;
            background: #f8fafc;
            font-size: 12px;
            color: #60758d;
        }

        .hm-program-page .hm-pagination {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .hm-program-page .hm-pagination :is(a, span) {
            display: grid;
            place-items: center;
            min-width: 32px;
            min-height: 32px;
            border: 1px solid #dce5ef;
            border-radius: 7px;
            background: #fff;
            color: #526a84;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-program-page .hm-pagination a:hover {
            border-color: #9eb8d5;
            background: #edf4fc;
            color: #206bc7;
        }

        .hm-program-page .hm-pagination [aria-current="page"] {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .hm-program-page .hm-program-editor {
            display: grid;
            gap: 16px;
            padding: clamp(16px, 2vw, 22px);
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            scroll-margin-top: 85px;
        }

        .hm-program-editor .hm-editor-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e7edf4;
        }

        .hm-program-editor .hm-editor-heading>span {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #eaf2ff;
            color: #206bc7;
        }

        .hm-program-editor .hm-editor-heading h2 {
            margin: 0;
            color: #173b66;
            font-size: 16px;
            font-weight: 700;
        }

        .hm-program-editor .hm-editor-heading p {
            margin: 3px 0 0;
            color: #60758d;
            font-size: 12.5px;
        }

        .hm-program-editor .hm-editor-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .hm-program-editor .hm-col-main,
        .hm-program-editor .hm-col-side {
            display: grid;
            gap: 16px;
            min-width: 0;
        }

        .hm-program-editor .hm-field {
            display: grid;
            gap: 6px;
            color: #173b66;
            font-size: 13px;
            font-weight: 600;
            min-width: 0;
        }

        .hm-program-editor .hm-field b {
            color: #dc2626;
        }

        .hm-program-editor .hm-field :is(input:not([type="file"]), textarea) {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            color: #263b53;
            font: inherit;
            font-size: 13.5px;
            font-weight: 400;
            line-height: 1.5;
        }

        .hm-program-editor .hm-field textarea {
            resize: vertical;
            min-height: 110px;
        }

        .hm-program-editor .hm-label-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 6px;
        }

        .hm-program-editor :is(small, .hm-editor-help) {
            color: #60758d;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
        }

        .hm-program-editor .hm-upload-box {
            position: relative;
            display: grid;
            align-content: center;
            justify-items: center;
            gap: 8px;
            min-height: 180px;
            padding: 14px;
            border: 1.5px dashed #cbd8e7;
            border-radius: 10px;
            background: #f8fafc;
            color: #173b66;
            text-align: center;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .hm-program-editor .hm-upload-box:hover {
            border-color: #206bc7;
            background: #edf4fc;
        }

        .hm-program-editor .hm-upload-box img {
            width: 100%;
            aspect-ratio: 4 / 3;
            border-radius: 8px;
            object-fit: cover;
        }

        .hm-program-editor .hm-upload-box input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .hm-program-editor .hm-upload-box:focus-within {
            outline: 2px solid #206bc7;
            outline-offset: 2px;
        }

        .hm-program-editor .hm-thumb-caption {
            max-width: 100%;
            overflow-wrap: anywhere;
        }

        .hm-program-editor [hidden] {
            display: none;
        }

        .hm-program-editor .hm-visibility {
            display: grid;
            gap: 8px;
            margin: 0;
            padding: 12px 14px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
        }

        .hm-program-editor .hm-visibility legend {
            padding: 0 4px;
            color: #173b66;
            font-weight: 700;
        }

        .hm-program-editor .hm-visibility label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #263b53;
            font-weight: 500;
            cursor: pointer;
        }

        .hm-program-editor .hm-form-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 10px;
            padding-top: 14px;
            border-top: 1px solid #e7edf4;
        }

        @container (max-width: 620px) {
            .hm-program-editor .hm-editor-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .hm-program-page .hm-stats-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .hm-program-page .hm-filter-row {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>

    <section class="hm-program-page" data-humas-programs>
        <header class="hm-heading">
            <div>
                <h1>Kelola Program &amp; Ekstrakurikuler</h1>
                <p>Kelola program unggulan, kegiatan keagamaan, dan ekstrakurikuler yang ditampilkan di halaman publik
                    madrasah.</p>
            </div>
            <a href="{{ $urlIndex }}#program-editor" class="hm-btn-add">+ Tambah Program</a>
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
                <div class="hm-stat-meta">
                    <h2>Total Program</h2>
                    <strong data-program-total>{{ $statistik['total'] ?? 0 }}</strong>
                    <small>Semua katalog terdaftar</small>
                </div>
                <span class="hm-stat-icon" aria-hidden="true"><x-landing-icon name="image" /></span>
            </article>
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <h2>Status Draf</h2>
                    <strong data-program-drafts>{{ $statistik['draft'] ?? 0 }}</strong>
                    <small>Perlu penyelesaian data</small>
                </div>
                <span class="hm-stat-icon is-amber" aria-hidden="true"><x-feedback-icon name="draft" /></span>
            </article>
        </div>

        <form method="GET" action="{{ $urlIndex }}" class="hm-filter-card" aria-label="Filter program">
            <input type="hidden" name="kelompok" value="{{ request('kelompok') }}">
            <div class="hm-tabs">
                <a href="{{ $urlIndex }}" class="{{ !request('kelompok') ? 'active' : '' }}">Semua Kategori (<span
                        data-program-all-count>{{ $statistik['total'] ?? 0 }}</span>)</a>
                <a href="{{ $urlIndex . '?kelompok=unggulan' }}"
                    class="{{ request('kelompok') === 'unggulan' ? 'active' : '' }}">Program Unggulan
                    (<span data-program-unggulan-count>{{ $statistik['unggulan'] ?? 0 }}</span>)</a>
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
                        placeholder="Cari nama program..." aria-label="Cari nama program">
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
                <div class="hm-bulk-bar">
                    <span><strong id="program-selected-count">0</strong> program dipilih</span>
                    <div class="hm-bulk-actions">
                        <button type="submit" class="hm-btn-bulk-draft" id="btn-program-bulk-draft" name="aksi"
                            value="draft" data-confirm-action="content-draft" disabled>
                            Jadikan Draft
                        </button>
                        <button type="submit" class="hm-btn-bulk-delete" id="btn-program-bulk-delete" name="aksi"
                            value="delete" data-confirm-action="content-delete" disabled>
                            Hapus Terpilih
                        </button>
                    </div>
                </div>

                <div class="hm-table-scroll" role="region" aria-label="Tabel katalog program" tabindex="0">
                    <table class="humas-program-table">
                        <thead>
                            <tr>
                                <th style="width:40px;">
                                    <input type="checkbox" id="program-select-all" aria-label="Pilih semua program">
                                </th>
                                <th>No</th>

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
                                        @if ($prog->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($prog->foto->path))
                                            <img class="hm-program-thumb" src="{{ asset('storage/' . $prog->foto->path) }}"
                                                alt="Thumbnail {{ $prog->nama }}" loading="lazy">
                                        @else
                                            <span class="hm-program-thumb" aria-label="Belum ada thumbnail"><x-landing-icon
                                                    name="image" /></span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $prog->nama }}</strong></td>
                                    <td>{{ $prog->kategori ?? 'Program Unggulan' }}</td>
                                    <td><span class="hm-program-description">{{ $prog->deskripsi ?? '—' }}</span></td>
                                    <td>
                                        <span class="hm-badge {{ $isAktif ? 'hm-badge-ok' : 'hm-badge-draft' }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="hm-row-actions">
                                            <a href="{{ $urlEdit }}#program-editor"
                                                class="action-button action-button--quiet hm-row-action" title="Edit"
                                                aria-label="Edit program">
                                                <x-feedback-icon name="pencil" />
                                            </a>
                                            <button type="button"
                                                class="action-button action-button--quiet hm-row-action hm-row-action--delete"
                                                title="Hapus" aria-label="Hapus program"
                                                data-delete-url="{{ $urlDestroy }}"
                                                data-delete-nama="{{ $prog->nama }}">
                                                <x-feedback-icon name="delete" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" style="text-align:center; padding:24px; color:#64748b;">
                                        Belum ada data program &amp; ekstrakurikuler yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>

            <form method="POST" id="form-program-single-delete" data-confirm-action="content-delete" hidden>
                @csrf
                @method('DELETE')
            </form>

            <footer class="hm-table-footer">
                <span data-program-count>Menampilkan
                    {{ $isPaginator ? ($daftarProgram->firstItem() ?? 0) . '–' . ($daftarProgram->lastItem() ?? 0) : $daftarProgram->count() }}
                    dari
                    {{ $isPaginator ? $daftarProgram->total() : $daftarProgram->count() }} data program</span>
                <nav data-program-pagination aria-label="Halaman program">
                    @if ($isPaginator && $daftarProgram->hasPages())
                        <div class="hm-pagination">
                            @if ($daftarProgram->onFirstPage())
                                <span aria-disabled="true">‹</span>
                            @else
                                <a href="{{ $daftarProgram->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
                            @endif
                            @foreach ($daftarProgram->getUrlRange(max(1, $daftarProgram->currentPage() - 2), min($daftarProgram->lastPage(), $daftarProgram->currentPage() + 2)) as $halaman => $tautan)
                                <a href="{{ $tautan }}"
                                    @if ($halaman === $daftarProgram->currentPage()) aria-current="page" @endif>{{ $halaman }}</a>
                            @endforeach
                            @if ($daftarProgram->hasMorePages())
                                <a href="{{ $daftarProgram->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
                            @else
                                <span aria-disabled="true">›</span>
                            @endif
                        </div>
                    @endif
                </nav>
            </footer>
        </section>

        @include('humas.partials.program-editor')
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('program-select-all');
            const checkboxes = Array.from(document.querySelectorAll('.program-row-checkbox'));
            const selectedCountEl = document.getElementById('program-selected-count');
            const btnBulkDraft = document.getElementById('btn-program-bulk-draft');
            const btnBulkDelete = document.getElementById('btn-program-bulk-delete');
            const singleDeleteForm = document.getElementById('form-program-single-delete');

            function syncBulkState() {
                const checkedCount = checkboxes.filter((cb) => cb.checked).length;
                if (selectedCountEl) {
                    selectedCountEl.textContent = String(checkedCount);
                }
                document.querySelector('.hm-bulk-bar').classList.toggle('is-visible', checkedCount > 0);
                const disabled = checkedCount === 0;
                if (btnBulkDraft) btnBulkDraft.disabled = disabled;
                if (btnBulkDelete) {
                    btnBulkDelete.disabled = disabled;
                    btnBulkDelete.dataset.confirmMessage = 'Hapus ' + checkedCount + ' program terpilih?';
                }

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

            document.querySelectorAll('[data-delete-url]').forEach((btn) => {
                btn.addEventListener('click', function() {
                    const url = this.getAttribute('data-delete-url');
                    const nama = this.getAttribute('data-delete-nama') || 'program ini';
                    if (!url || !singleDeleteForm) return;
                    singleDeleteForm.action = url;
                    singleDeleteForm.dataset.confirmMessage = 'Hapus program ' + nama +
                        ' dari daftar?';
                    singleDeleteForm.requestSubmit();
                });
            });

            syncBulkState();
        });
    </script>
@endsection

@extends('humas.layout')
@section('title', 'Prestasi Siswa')
@section('content')
    @php
        $daftarPrestasi = $daftarPrestasi ?? collect();
        $prestasiDenganFoto = $prestasiDenganFoto ?? [];
        $isPaginator = $daftarPrestasi instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarPrestasi->total() : $daftarPrestasi->count(),
            'aktif' => 0,
            'keagamaan' => 0,
            'akademik' => 0,
            'olahraga_seni' => 0,
        ];
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.prestasi.index')
            ? route('humas.prestasi.index')
            : url('/humas/prestasi');
        $urlCreate = \Illuminate\Support\Facades\Route::has('humas.prestasi.create')
            ? route('humas.prestasi.create')
            : url('/humas/prestasi/tambah');
        $urlBulk = \Illuminate\Support\Facades\Route::has('humas.prestasi.bulk')
            ? route('humas.prestasi.bulk')
            : url('/humas/prestasi/bulk');
    @endphp

    <style>
        .hm-prestasi-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
        }

        .hm-prestasi-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px 16px;
            width: 100%;
        }

        .hm-prestasi-page .hm-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #60758d;
            margin-bottom: 4px;
        }

        .hm-prestasi-page .hm-breadcrumb strong {
            color: #173b66;
            font-weight: 600;
        }

        .hm-prestasi-page .hm-heading h1 {
            margin: 0;
        }

        .hm-prestasi-page .hm-heading p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #60758d;
        }

        .hm-prestasi-page .hm-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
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

        .hm-prestasi-page .hm-btn-add:hover {
            background: #1956a3;
            border-color: #1956a3;
        }

        .hm-prestasi-page .hm-alert-success {
            padding: 12px 15px;
            border-radius: 9px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 14px;
            font-weight: 600;
        }

        .hm-prestasi-page .hm-alert-error {
            padding: 12px 15px;
            border-radius: 9px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 14px;
        }

        .hm-prestasi-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-prestasi-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        .hm-prestasi-page .hm-filter-bar {
            display: grid;
            grid-template-columns: minmax(200px, 1.8fr) repeat(2, minmax(150px, 1fr)) auto;
            gap: 10px;
            align-items: center;
            padding: 14px 16px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .hm-prestasi-page .hm-search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .hm-prestasi-page .hm-search-wrap svg {
            position: absolute;
            left: 11px;
            width: 15px;
            height: 15px;
            color: #60758d;
            pointer-events: none;
        }

        .hm-prestasi-page .hm-filter-bar input[type="search"],
        .hm-prestasi-page .hm-filter-bar select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            color: #263b53;
            box-sizing: border-box;
        }

        .hm-prestasi-page .hm-filter-bar input[type="search"] {
            padding: 0 12px 0 34px;
        }

        .hm-prestasi-page .hm-filter-bar select {
            padding: 0 10px;
        }

        .hm-prestasi-page .hm-btn-filter {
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

        .hm-prestasi-page .hm-btn-filter svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .hm-prestasi-page .hm-bulk-bar {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid #c8dcf7;
            border-radius: 10px;
            background: #edf4fc;
        }

        .hm-prestasi-page .hm-bulk-bar.is-visible {
            display: flex;
        }

        .hm-prestasi-page .hm-bulk-info {
            font-size: 13px;
            font-weight: 600;
            color: #173b66;
        }

        .hm-prestasi-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-prestasi-page button.hm-btn-archive,
        .hm-prestasi-page button.hm-btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-prestasi-page button.hm-btn-archive svg,
        .hm-prestasi-page button.hm-btn-delete svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .hm-prestasi-page .hm-table-card {
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            overflow: hidden;
        }

        .hm-prestasi-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-prestasi-page table {
            width: 100%;
            min-width: 920px;
            font-size: 13px;
        }

        .hm-prestasi-page .hm-number-cell {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .hm-prestasi-page .hm-doc-thumb {
            display: grid;
            place-items: center;
            width: 56px;
            height: 44px;
            border-radius: 6px;
            background: #eaf2ff;
            color: #60758d;
            object-fit: cover;
        }

        .hm-prestasi-page .hm-doc-thumb svg {
            width: 19px;
            height: 19px;
        }

        .hm-prestasi-page .hm-prestasi-name {
            width: 28%;
            overflow-wrap: anywhere;
        }

        .hm-prestasi-page .hm-prestasi-name strong {
            font-size: 13.5px;
            line-height: 1.4;
        }

        .hm-prestasi-page .hm-recipient {
            width: 21%;
            color: #173b66;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .hm-prestasi-page .hm-cell-detail {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 3;
            margin-top: 3px;
            overflow: hidden;
            color: #60758d;
            font-size: 12px;
            font-weight: 400;
            line-height: 1.45;
        }

        .hm-prestasi-page .hm-year {
            color: #60758d;
            white-space: nowrap;
        }

        .hm-prestasi-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #206bc7;
            cursor: pointer;
        }

        .hm-prestasi-page .hm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-prestasi-page .hm-category {
            max-width: 170px;
            background: #eaf2ff;
            color: #206bc7;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .hm-prestasi-page .hm-category-col {
            min-width: 126px;
        }

        .hm-prestasi-page .hm-status {
            gap: 5px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #047857;
        }

        .hm-prestasi-page .hm-status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #047857;
            content: '';
        }

        .hm-prestasi-page .hm-status--draft {
            background: #fffbeb;
            color: #b45309;
        }

        .hm-prestasi-page .hm-status--draft::before {
            background: #b45309;
        }

        .hm-prestasi-page .hm-table-footer {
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

        .hm-prestasi-page .hm-pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
        }

        .hm-prestasi-page .hm-pagination :is(a, span) {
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

        .hm-prestasi-page .hm-pagination a:hover {
            border-color: #9eb8d5;
            background: #edf4fc;
            color: #206bc7;
        }

        .hm-prestasi-page .hm-pagination [aria-current="page"] {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .hm-prestasi-page .hm-pagination [aria-disabled="true"] {
            color: #a2afc0;
        }

        @media (max-width: 1024px) {
            .hm-prestasi-page .hm-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hm-prestasi-page .hm-filter-bar {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .hm-prestasi-page .hm-stats-grid,
            .hm-prestasi-page .hm-filter-bar {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-prestasi-page">
        <header class="hm-heading">
            <div>
                <div class="hm-breadcrumb">
                    <span>CMS Humas</span>
                    <span>&rsaquo;</span>
                    <span>Pengelolaan Landing Page</span>
                    <span>&rsaquo;</span>
                    <strong>Prestasi Siswa</strong>
                </div>
                <h1>Kelola Prestasi Siswa</h1>
                <p>Manajemen dokumentasi capaian kejuaraan, olimpiade, dan prestasi keagamaan untuk ditampilkan di Landing
                    Page publik.</p>
            </div>
            <a href="{{ $urlCreate }}" class="hm-btn-add">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                <span>Tambah Prestasi Baru</span>
            </a>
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
                    <h2>Total Prestasi Dicatat</h2>
                    <strong>{{ $statistik['total'] ?? 0 }}</strong>
                    <small>{{ $statistik['aktif'] ?? 0 }} tayang di website</small>
                </div>
                <span class="hm-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 21h8m-4-7v7M7 4h10v5a5 5 0 0 1-10 0V4Zm0 2H4v1a4 4 0 0 0 3.4 4M17 6h3v1a4 4 0 0 1-3.4 4" />
                    </svg>
                </span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <h2>Bidang Keagamaan</h2>
                    <strong>{{ $statistik['keagamaan'] ?? 0 }}</strong>
                    <small>Tahfidz &amp; MTQ unggulan</small>
                </div>
                <span class="hm-stat-icon is-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                    </svg>
                </span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <h2>Bidang Akademik</h2>
                    <strong>{{ $statistik['akademik'] ?? 0 }}</strong>
                    <small>Sains, Matematika, dll</small>
                </div>
                <span class="hm-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 3 10 5-10 5L2 8l10-5Z" />
                        <path d="M6 10.5v5c3 2.5 9 2.5 12 0v-5" />
                    </svg>
                </span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <h2>Olahraga &amp; Seni Budaya</h2>
                    <strong>{{ $statistik['olahraga_seni'] ?? 0 }}</strong>
                    <small>Pencak Silat &amp; Hadroh</small>
                </div>
                <span class="hm-stat-icon is-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="5" />
                        <path d="M8.5 12.5 7 21l5-2.5L17 21l-1.5-8.5" />
                    </svg>
                </span>
            </article>
        </div>

        <form method="GET" action="{{ $urlIndex }}" class="hm-filter-bar">
            <div class="hm-search-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input name="q" type="search" value="{{ request('q', request('search')) }}"
                    placeholder="Cari prestasi atau peraih..." aria-label="Cari prestasi atau peraih">
            </div>

            <select name="tingkat" aria-label="Filter tingkat kejuaraan">
                <option value="">Semua Tingkat</option>
                <option value="Kecamatan" @selected(request('tingkat') === 'Kecamatan')>Kecamatan</option>
                <option value="Kabupaten" @selected(request('tingkat') === 'Kabupaten')>Kabupaten</option>
                <option value="Provinsi" @selected(request('tingkat') === 'Provinsi')>Provinsi</option>
                <option value="Nasional" @selected(request('tingkat') === 'Nasional')>Nasional</option>
            </select>

            <select name="aktif" aria-label="Filter status publikasi">
                <option value="">Semua Status</option>
                <option value="1" @selected(request('aktif') === '1')>Published</option>
                <option value="0" @selected(request('aktif') === '0')>Draft</option>
            </select>

            <button type="submit" class="hm-btn-filter">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                <span>Terapkan Filter</span>
            </button>
        </form>

        <form id="form-prestasi-bulk" method="POST" action="{{ $urlBulk }}">
            @csrf

            <div id="prestasi-bulk-bar" class="hm-bulk-bar" role="region" aria-label="Aksi massal prestasi">
                <div class="hm-bulk-info">
                    <span id="prestasi-bulk-count">0</span> data prestasi dipilih
                </div>
                <div class="hm-bulk-actions">
                    <button type="submit" id="btn-bulk-archive" class="hm-btn-archive"
                        name="aksi" value="archive" data-confirm-action="content-archive">
                        <span>Arsipkan Terpilih</span>
                    </button>
                    <button type="submit" id="btn-bulk-delete" class="hm-btn-delete"
                        name="aksi" value="delete" data-confirm-action="content-delete">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 6h18" />
                            <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                            <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        </svg>
                        <span>Hapus Terpilih</span>
                    </button>
                </div>
            </div>
        </form>

        <section class="hm-table-card">
            <div class="hm-table-scroll" role="region" aria-label="Tabel prestasi siswa" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">
                                <span class="hm-number-cell">
                                    <input type="checkbox" id="prestasi-select-all" aria-label="Pilih semua prestasi">
                                    No
                                </span>
                            </th>
                            <th scope="col">Dokumentasi</th>
                            <th scope="col">Nama Prestasi &amp; Kejuaraan</th>
                            <th scope="col" class="hm-category-col">Kategori</th>
                            <th scope="col">Peraih (Siswa)</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPrestasi as $index => $prestasi)
                            @php
                                $nomor = $isPaginator ? $daftarPrestasi->firstItem() + $index : $index + 1;
                                $urlEdit = \Illuminate\Support\Facades\Route::has('humas.prestasi.edit')
                                    ? route('humas.prestasi.edit', $prestasi)
                                    : url('/humas/prestasi/' . $prestasi->id . '/edit');
                                $urlDestroy = \Illuminate\Support\Facades\Route::has('humas.prestasi.destroy')
                                    ? route('humas.prestasi.destroy', $prestasi)
                                    : url('/humas/prestasi/' . $prestasi->id);
                                $detailPrestasi = collect([$prestasi->deskripsi, $prestasi->tingkat])->filter()->implode(' • ');
                            @endphp
                            <tr>
                                <td>
                                    <span class="hm-number-cell">
                                        <input type="checkbox" name="ids[]" value="{{ $prestasi->id }}"
                                            form="form-prestasi-bulk" class="hm-row-checkbox"
                                            aria-label="Pilih {{ $prestasi->judul }}">
                                        {{ $nomor }}
                                    </span>
                                </td>
                                <td>
                                    @if (in_array($prestasi->id, $prestasiDenganFoto, true))
                                        <img class="hm-doc-thumb" src="{{ route('humas.prestasi.foto', $prestasi) }}"
                                            width="56" height="44" alt="Foto {{ $prestasi->judul }}" loading="lazy">
                                    @else
                                        <span class="hm-doc-thumb" role="img" aria-label="Foto dokumentasi belum tersedia">
                                            <x-landing-icon name="image" />
                                        </span>
                                    @endif
                                </td>
                                <td class="hm-prestasi-name">
                                    <strong>{{ $prestasi->judul }}</strong>
                                    @if ($detailPrestasi !== '')
                                        <span class="hm-cell-detail">{{ $detailPrestasi }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($prestasi->kategori)
                                        <span class="hm-badge hm-category">{{ $prestasi->kategori }}</span>
                                    @else
                                        &mdash;
                                    @endif
                                </td>
                                <td class="hm-recipient">
                                    {{ $prestasi->peraih ?: '—' }}
                                    @if ($prestasi->keterangan_peraih)
                                        <span class="hm-cell-detail">{{ $prestasi->keterangan_peraih }}</span>
                                    @endif
                                </td>
                                <td class="hm-year">{{ $prestasi->tanggal?->locale('id')->translatedFormat('M Y') ?? $prestasi->tahun ?? '—' }}</td>
                                <td>
                                    <span @class(['hm-badge', 'hm-status', 'hm-status--draft' => ! $prestasi->aktif])>
                                        {{ $prestasi->aktif ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="hm-row-actions">
                                        <a href="{{ $urlEdit }}" class="action-button action-button--quiet hm-row-action" title="Edit"
                                            aria-label="Edit prestasi siswa">
                                            <x-feedback-icon name="pencil" />
                                        </a>
                                        <form method="POST" action="{{ $urlDestroy }}" class="inline"
                                            data-confirm-action="content-delete"
                                            data-confirm-message="Hapus prestasi {{ $prestasi->judul }} dari daftar?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button action-button--quiet hm-row-action hm-row-action--delete" title="Hapus"
                                                aria-label="Hapus prestasi siswa">
                                                <x-feedback-icon name="delete" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center; padding:24px; color:#64748b;">
                                    Belum ada data prestasi sekolah yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="hm-table-footer">
                @if ($isPaginator && $daftarPrestasi->hasPages())
                    <nav class="hm-pagination" aria-label="Paginasi prestasi">
                        @if ($daftarPrestasi->onFirstPage())
                            <span aria-disabled="true">&lsaquo;</span>
                        @else
                            <a href="{{ $daftarPrestasi->previousPageUrl() }}" aria-label="Halaman sebelumnya">&lsaquo;</a>
                        @endif
                        @php($halamanTerakhir = $daftarPrestasi->lastPage())
                        @php($halamanAktif = min($daftarPrestasi->currentPage(), $halamanTerakhir))
                        @foreach ($daftarPrestasi->getUrlRange(max(1, $halamanAktif - 2), min($halamanTerakhir, $halamanAktif + 2)) as $halaman => $tautan)
                            <a href="{{ $tautan }}" @if ($halaman === $daftarPrestasi->currentPage()) aria-current="page" @endif>{{ $halaman }}</a>
                        @endforeach
                        @if ($daftarPrestasi->hasMorePages())
                            <a href="{{ $daftarPrestasi->nextPageUrl() }}" aria-label="Halaman berikutnya">&rsaquo;</a>
                        @else
                            <span aria-disabled="true">&rsaquo;</span>
                        @endif
                    </nav>
                @endif
                <span>Menampilkan {{ $daftarPrestasi->count() }} dari
                    {{ $isPaginator ? $daftarPrestasi->total() : $daftarPrestasi->count() }} data prestasi</span>
            </footer>
        </section>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('prestasi-select-all');
            const checkboxes = Array.from(document.querySelectorAll('.hm-row-checkbox'));
            const bulkBar = document.getElementById('prestasi-bulk-bar');
            const bulkCount = document.getElementById('prestasi-bulk-count');
            const bulkForm = document.getElementById('form-prestasi-bulk');
            const btnArchive = document.getElementById('btn-bulk-archive');
            const btnDelete = document.getElementById('btn-bulk-delete');

            function syncBulkBar() {
                const checked = checkboxes.filter(function(cb) {
                    return cb.checked;
                });
                const count = checked.length;

                if (bulkCount) {
                    bulkCount.textContent = String(count);
                }
                if (bulkBar) {
                    bulkBar.classList.toggle('is-visible', count > 0);
                }
                btnArchive.disabled = count === 0;
                btnDelete.disabled = count === 0;
                btnArchive.dataset.confirmMessage = 'Arsipkan ' + count + ' data prestasi terpilih?';
                btnDelete.dataset.confirmMessage = 'Hapus ' + count + ' data prestasi terpilih?';
                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                    selectAll.indeterminate = count > 0 && count < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    const checked = this.checked;
                    checkboxes.forEach(function(cb) {
                        cb.checked = checked;
                    });
                    syncBulkBar();
                });
            }

            checkboxes.forEach(function(cb) {
                cb.addEventListener('change', syncBulkBar);
            });

            if (bulkForm) {
                bulkForm.addEventListener('submit', function(e) {
                    const count = checkboxes.filter(function(cb) {
                        return cb.checked;
                    }).length;
                    if (count === 0) {
                        e.preventDefault();
                    }
                });
            }

            syncBulkBar();
        });
    </script>
@endsection

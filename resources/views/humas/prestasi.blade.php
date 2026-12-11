@extends('humas.layout')
@section('title', 'Prestasi Siswa')
@section('content')
    @php
        $daftarPrestasi = $daftarPrestasi ?? collect();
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
            max-width: none;
        }

        .hm-prestasi-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .hm-prestasi-page .hm-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .hm-prestasi-page .hm-breadcrumb strong {
            color: #0f172a;
            font-weight: 600;
        }

        .hm-prestasi-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-prestasi-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-prestasi-page .hm-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .hm-prestasi-page .hm-btn-add:hover {
            background: #1d4ed8;
            border-color: #1e40af;
        }

        .hm-prestasi-page .hm-alert-success {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 13.5px;
            font-weight: 500;
        }

        .hm-prestasi-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-prestasi-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-prestasi-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .hm-prestasi-page .hm-stat-card {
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

        .hm-prestasi-page .hm-stat-copy {
            min-width: 0;
        }

        .hm-prestasi-page .hm-stat-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .hm-prestasi-page .hm-stat-value {
            display: block;
            margin-top: 6px;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
            color: #0f172a;
        }

        .hm-prestasi-page .hm-stat-sub {
            display: block;
            margin-top: 4px;
            font-size: 11.5px;
            color: #64748b;
        }

        .hm-prestasi-page .hm-stat-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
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
            line-height: 1;
        }

        .hm-prestasi-page .hm-filter-bar {
            display: grid;
            grid-template-columns: minmax(200px, 1.8fr) repeat(2, minmax(150px, 1fr)) auto;
            gap: 10px;
            align-items: center;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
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
            color: #64748b;
            pointer-events: none;
        }

        .hm-prestasi-page .hm-filter-bar input[type="search"],
        .hm-prestasi-page .hm-filter-bar select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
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
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #1e293b;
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

        .hm-prestasi-page .hm-btn-filter:hover {
            background: #f8fafc;
        }

        .hm-prestasi-page .hm-bulk-bar {
            display: none;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid #bfdbfe;
            border-radius: 12px;
            background: #eff6ff;
        }

        .hm-prestasi-page .hm-bulk-bar.is-visible {
            display: flex;
        }

        .hm-prestasi-page .hm-bulk-info {
            font-size: 13px;
            font-weight: 600;
            color: #1e3a8a;
        }

        .hm-prestasi-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-prestasi-page .hm-btn-archive {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 12px;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            background: #fffbeb;
            color: #92400e;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-prestasi-page .hm-btn-archive:hover {
            background: #fef3c7;
        }

        .hm-prestasi-page .hm-table-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .hm-prestasi-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-prestasi-page table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .hm-prestasi-page thead th {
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

        .hm-prestasi-page tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .hm-prestasi-page tbody tr:hover td {
            background: #f8fafc;
        }

        .hm-prestasi-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .hm-prestasi-page .hm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-prestasi-page .hm-badge-ok {
            background: #dcfce7;
            color: #166534;
        }

        .hm-prestasi-page .hm-badge-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .hm-prestasi-page .hm-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .hm-prestasi-page .hm-row-actions form {
            display: inline-flex;
            margin: 0;
        }

        .hm-prestasi-page a.hm-btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            box-sizing: border-box;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .hm-prestasi-page a.hm-btn-edit:hover {
            background: #eff6ff !important;
            border-color: #93c5fd;
            color: #1d4ed8 !important;
        }

        .hm-prestasi-page button.hm-btn-archive {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            border: 1px solid #d97706 !important;
            border-radius: 8px;
            background: #f59e0b !important;
            color: #ffffff !important;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            box-sizing: border-box;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .hm-prestasi-page button.hm-btn-archive:hover {
            background: #d97706 !important;
            border-color: #b45309 !important;
        }

        .hm-prestasi-page button.hm-btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            height: 34px;
            padding: 0 12px;
            border: 1px solid #b91c1c !important;
            border-radius: 8px;
            background: #dc2626 !important;
            color: #ffffff !important;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            box-sizing: border-box;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .hm-prestasi-page .hm-bulk-actions button.hm-btn-delete {
            height: 36px;
            padding: 0 14px;
            font-size: 12.5px;
        }

        .hm-prestasi-page button.hm-btn-delete:hover {
            background: #b91c1c !important;
            border-color: #991b1b !important;
        }

        .hm-prestasi-page a.hm-btn-edit svg,
        .hm-prestasi-page button.hm-btn-archive svg,
        .hm-prestasi-page button.hm-btn-delete svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        .hm-prestasi-page .hm-table-footer {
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
                <div class="hm-stat-copy">
                    <span class="hm-stat-label">Total Prestasi Dicatat</span>
                    <strong class="hm-stat-value">{{ $statistik['total'] ?? 0 }}</strong>
                    <small class="hm-stat-sub">{{ $statistik['aktif'] ?? 0 }} Aktif Publik</small>
                </div>
                <span class="hm-stat-pill">ALL</span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-copy">
                    <span class="hm-stat-label">Bidang Keagamaan</span>
                    <strong class="hm-stat-value">{{ $statistik['keagamaan'] ?? 0 }}</strong>
                    <small class="hm-stat-sub">Tahfidz &amp; MTQ unggulan</small>
                </div>
                <span class="hm-stat-pill">REL</span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-copy">
                    <span class="hm-stat-label">Bidang Akademik</span>
                    <strong class="hm-stat-value">{{ $statistik['akademik'] ?? 0 }}</strong>
                    <small class="hm-stat-sub">Sains, Matematika, dll</small>
                </div>
                <span class="hm-stat-pill">AKD</span>
            </article>

            <article class="hm-stat-card">
                <div class="hm-stat-copy">
                    <span class="hm-stat-label">Olahraga &amp; Seni Budaya</span>
                    <strong class="hm-stat-value">{{ $statistik['olahraga_seni'] ?? 0 }}</strong>
                    <small class="hm-stat-sub">Pencak Silat &amp; Hadroh</small>
                </div>
                <span class="hm-stat-pill">SNI</span>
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
                    placeholder="Cari nama prestasi..." aria-label="Cari nama prestasi">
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
                <option value="1" @selected(request('aktif') === '1')>Aktif / Publik</option>
                <option value="0" @selected(request('aktif') === '0')>Diarsipkan / Nonaktif</option>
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
            <input type="hidden" name="aksi" id="prestasi-bulk-aksi" value="archive">

            <div id="prestasi-bulk-bar" class="hm-bulk-bar" role="region" aria-label="Aksi massal prestasi">
                <div class="hm-bulk-info">
                    <span id="prestasi-bulk-count">0</span> data prestasi dipilih
                </div>
                <div class="hm-bulk-actions">
                    <button type="submit" id="btn-bulk-archive" class="hm-btn-archive">
                        <span>Arsipkan Terpilih</span>
                    </button>
                    <button type="submit" id="btn-bulk-delete" class="hm-btn-delete">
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
            <div class="hm-table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th style="width:36px;">
                                <input type="checkbox" id="prestasi-select-all" aria-label="Pilih semua prestasi">
                            </th>
                            <th>No</th>
                            <th>Dokumentasi</th>
                            <th>Nama Prestasi &amp; Kejuaraan</th>
                            <th>Kategori / Tingkat</th>
                            <th>Tahun</th>
                            <th>Status</th>
                            <th>Aksi</th>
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
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $prestasi->id }}"
                                        form="form-prestasi-bulk" class="hm-row-checkbox"
                                        aria-label="Pilih {{ $prestasi->judul }}">
                                </td>
                                <td>{{ $nomor }}</td>
                                <td>
                                    @if ($prestasi->foto_berkas_id)
                                        <span class="hm-badge hm-badge-ok">Ada Foto</span>
                                    @else
                                        <span class="hm-badge hm-badge-muted">&mdash;</span>
                                    @endif
                                </td>
                                <td><strong>{{ $prestasi->judul }}</strong></td>
                                <td>{{ $prestasi->kategori ?? '—' }} ({{ $prestasi->tingkat ?? '—' }})</td>
                                <td>{{ $prestasi->tahun ?? ($prestasi->tanggal?->format('Y') ?? '—') }}</td>
                                <td>
                                    @if ($prestasi->aktif ?? false)
                                        <span class="hm-badge hm-badge-ok">Aktif</span>
                                    @else
                                        <span class="hm-badge hm-badge-muted">Diarsipkan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="hm-row-actions">
                                        <a href="{{ $urlEdit }}" class="hm-btn-edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                                            </svg>
                                            <span>Edit</span>
                                        </a>
                                        <form method="POST" action="{{ $urlDestroy }}" class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data prestasi &quot;{{ addslashes($prestasi->judul) }}&quot;?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="hm-btn-delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18" />
                                                    <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                                                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                                                </svg>
                                                <span>Hapus</span>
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
                <span>Menampilkan {{ $daftarPrestasi->count() }} dari
                    {{ $isPaginator ? $daftarPrestasi->total() : $daftarPrestasi->count() }} data prestasi</span>
                <nav aria-label="Paginasi prestasi">
                    @if ($isPaginator && $daftarPrestasi->hasPages())
                        {{ $daftarPrestasi->links() }}
                    @endif
                </nav>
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
            const bulkAksi = document.getElementById('prestasi-bulk-aksi');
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

            if (btnArchive && bulkAksi) {
                btnArchive.addEventListener('click', function() {
                    bulkAksi.value = 'archive';
                });
            }

            if (btnDelete && bulkAksi) {
                btnDelete.addEventListener('click', function(e) {
                    const count = checkboxes.filter(function(cb) {
                        return cb.checked;
                    }).length;
                    if (count === 0) {
                        e.preventDefault();
                        return;
                    }
                    if (!window.confirm('Yakin ingin menghapus ' + count + ' data prestasi terpilih?')) {
                        e.preventDefault();
                        return;
                    }
                    bulkAksi.value = 'delete';
                });
            }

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

@extends('operator.layout')
@section('title', 'Kelola Pengumuman')
@section('content')
    @php
        $daftarPengumuman = $daftarPengumuman ?? collect();
        $daftarKategori = $daftarKategori ?? collect();
        $isPaginator = $daftarPengumuman instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarPengumuman->total() : $daftarPengumuman->count(),
            'terbit' => 0,
            'draft' => 0,
            'arsip' => 0,
        ];

        $urlCreate = \Illuminate\Support\Facades\Route::has('operator.pengumuman.create')
            ? route('operator.pengumuman.create')
            : url('/operator/pengumuman/tambah');

        $urlIndex = \Illuminate\Support\Facades\Route::has('operator.pengumuman.index')
            ? route('operator.pengumuman.index')
            : url('/operator/pengumuman');

        $urlBulkDestroy = \Illuminate\Support\Facades\Route::has('operator.pengumuman.bulk.destroy')
            ? route('operator.pengumuman.bulk.destroy', request()->except(['_token', '_method', 'ids']))
            : url('/operator/pengumuman/bulk/hapus');

        $statusAktif = (string) request('status', '');
        $kategoriAktif = (string) request('kategori_id', request('kategori', ''));
        $kataKunci = (string) request('q', '');
        $adaFilter = $statusAktif !== '' || $kategoriAktif !== '' || $kataKunci !== '';
    @endphp

    <style>
        .operator-ann {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        /* Header */
        .operator-ann .operator-ann-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .operator-ann .operator-ann-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-ann .operator-ann-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .operator-ann .operator-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .operator-ann .operator-primary-button:hover {
            background: #1d4ed8;
            border-color: #1e40af;
        }

        /* Alert Status */
        .operator-ann .operator-alert-status {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 16px;
            border-radius: 10px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 13.5px;
            font-weight: 500;
        }

        /* Kartu Statistik 4 Kolom */
        .operator-ann .operator-ann-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .operator-ann .operator-stat-card {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 14px !important;
            padding: 16px 18px !important;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            text-align: left !important;
        }

        .operator-ann .operator-stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            flex-shrink: 0;
        }

        .operator-ann .operator-stat-icon.is-green {
            background: #ecfdf5;
            color: #059669;
        }

        .operator-ann .operator-stat-icon.is-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .operator-ann .operator-stat-icon.is-slate {
            background: #f1f5f9;
            color: #475569;
        }

        .operator-ann .operator-stat-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }

        .operator-ann .operator-stat-meta span {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: #64748b;
        }

        .operator-ann .operator-stat-meta strong {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.1;
            color: #0f172a;
        }

        /* Toolbar & Filter Card */
        .operator-ann .operator-ann-card {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .operator-ann .operator-ann-controls {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Segmented Tab Switcher */
        .operator-ann .operator-status-switcher {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: stretch;
            width: fit-content;
            max-width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: #f3f4f6;
        }

        .operator-ann .operator-status-tab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 16px;
            background: #f3f4f6;
            color: #374151;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            border-right: 1px solid #e5e7eb;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .operator-ann .operator-status-tab:last-child {
            border-right: 0;
        }

        .operator-ann .operator-status-tab:hover:not(.is-active) {
            background: #e5e7eb;
            color: #0f172a;
        }

        .operator-ann .operator-status-tab.is-active {
            background: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        /* Baris Form Pencarian & Filter */
        .operator-ann .operator-ann-filter-row {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr) minmax(0, 0.9fr) auto;
            gap: 10px;
            align-items: center;
            width: 100%;
        }

        .operator-ann .operator-input-group {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .operator-ann .operator-input-group svg {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
        }

        .operator-ann .operator-input-group input,
        .operator-ann .operator-input-group select {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .operator-ann .operator-input-group input:focus,
        .operator-ann .operator-input-group select:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .operator-ann .operator-filter-actions {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .operator-ann .operator-btn-filter {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
        }

        .operator-ann .operator-btn-filter:hover {
            background: #1d4ed8;
        }

        .operator-ann .operator-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .operator-ann .operator-btn-reset:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* Bulk Action Bar */
        .operator-ann .operator-bulk-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 20px;
            background: #fef2f2;
            border-bottom: 1px solid #fecaca;
        }

        .operator-ann .operator-bulk-count {
            font-size: 13px;
            font-weight: 600;
            color: #991b1b;
        }

        .operator-ann .operator-btn-bulk-delete {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border: 1px solid #dc2626;
            border-radius: 8px;
            background: #dc2626;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .operator-ann .operator-btn-bulk-delete:hover {
            background: #b91c1c;
        }

        /* Tabel Data */
        .operator-ann .operator-ann-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .operator-ann table.operator-ann-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13.5px;
        }

        .operator-ann table.operator-ann-table thead th {
            padding: 12px 16px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
            white-space: nowrap;
        }

        .operator-ann table.operator-ann-table tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .operator-ann table.operator-ann-table tbody tr:hover {
            background: #f8fafc;
        }

        .operator-ann .operator-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .operator-ann .operator-ann-title-cell {
            display: flex;
            flex-direction: column;
            gap: 3px;
            max-width: 340px;
        }

        .operator-ann .operator-ann-title-cell strong {
            font-size: 14px;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.4;
        }

        .operator-ann .operator-ann-title-cell span {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.4;
        }

        .operator-ann .operator-ann-code {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #334155;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            font-weight: 600;
        }

        /* Badge Status */
        .operator-ann .operator-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .operator-ann .operator-badge::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .operator-ann .operator-badge.is-terbit {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .operator-ann .operator-badge.is-draft {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .operator-ann .operator-badge.is-arsip {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
        }

        /* Tombol Aksi Baris */
        .operator-ann .operator-row-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .operator-ann .operator-action-edit {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #1e293b;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .operator-ann .operator-action-edit:hover {
            border-color: #2563eb;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .operator-ann .operator-action-delete {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 11px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .operator-ann .operator-action-delete:hover {
            background: #fee2e2;
        }

        /* Empty State */
        .operator-ann .operator-ann-empty-cell {
            padding: 44px 20px !important;
            text-align: center;
        }

        .operator-ann .operator-ann-empty-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            max-width: 440px;
            margin: 0 auto;
        }

        .operator-ann .operator-ann-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eff6ff;
            color: #2563eb;
        }

        .operator-ann .operator-ann-empty-box strong {
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-ann .operator-ann-empty-box p {
            margin: 0 0 6px;
            font-size: 13.5px;
            line-height: 1.5;
            color: #64748b;
        }

        /* Footer Pagination */
        .operator-ann .operator-ann-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
        }

        .operator-ann .operator-sasaran-list {
            margin: 0;
            padding-left: 16px;
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-size: 13px;
            color: #1e293b;
        }

        .operator-ann .operator-sasaran-list li {
            line-height: 1.35;
        }

        @media (max-width: 1024px) {
            .operator-ann .operator-ann-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .operator-ann .operator-ann-filter-row {
                grid-template-columns: 1fr 1fr;
            }

            .operator-ann .operator-filter-actions {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 640px) {

            .operator-ann .operator-ann-stats,
            .operator-ann .operator-ann-filter-row {
                grid-template-columns: 1fr;
            }

            .operator-ann .operator-status-switcher {
                width: 100%;
            }

            .operator-ann .operator-status-tab {
                flex: 1;
                padding: 0 10px;
                font-size: 12.5px;
            }
        }
    </style>

    <section class="operator-ann">
        <header class="operator-ann-heading">
            <div>
                <h1>Manajemen &amp; Publikasi Pengumuman</h1>
                <p>Kelola penerbitan instruksi, surat edaran, dan informasi akademik resmi MI Assaidiyyah.</p>
            </div>
            <a class="operator-primary-button" href="{{ $urlCreate }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat Pengumuman Baru</span>
            </a>
        </header>

        @if (session('status'))
            <div class="operator-alert-status" role="status">{{ session('status') }}</div>
        @endif

        {{-- Ringkasan Statistik (Ikon di Sebelah Kiri) --}}
        <section class="operator-ann-stats" aria-label="Ringkasan pengumuman">
            <div class="operator-stat-card">
                <span class="operator-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m3 11 18-5-5 18-4-8-9-5z" />
                        <path d="M12 16 19 9" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Total Publikasi</span>
                    <strong>{{ $statistik['total'] ?? 0 }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Pengumuman Aktif</span>
                    <strong>{{ $statistik['terbit'] ?? 0 }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6M8 13h5M8 17h4" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Draf Internal</span>
                    <strong>{{ $statistik['draft'] ?? 0 }}</strong>
                </div>
            </div>

            <div class="operator-stat-card">
                <span class="operator-stat-icon is-slate" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 4h18v5H3zM5 9v11h14V9M10 13h4" />
                    </svg>
                </span>
                <div class="operator-stat-meta">
                    <span>Arsip Dokumen</span>
                    <strong>{{ $statistik['arsip'] ?? 0 }}</strong>
                </div>
            </div>
        </section>

        {{-- Kartu Utama: Filter, Aksi Massal & Tabel --}}
        <section class="operator-ann-card" aria-label="Daftar pengumuman">
            <div class="operator-ann-controls">
                <nav class="operator-status-switcher" aria-label="Filter cepat status pengumuman">
                    <a href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}"
                        class="operator-status-tab {{ $statusAktif === '' ? 'is-active' : '' }}">
                        Semua ({{ $statistik['total'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'terbit', 'page' => null]) }}"
                        class="operator-status-tab {{ $statusAktif === 'terbit' ? 'is-active' : '' }}">
                        Aktif / Terbit ({{ $statistik['terbit'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'draft', 'page' => null]) }}"
                        class="operator-status-tab {{ $statusAktif === 'draft' ? 'is-active' : '' }}">
                        Draf ({{ $statistik['draft'] ?? 0 }})
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['status' => 'arsip', 'page' => null]) }}"
                        class="operator-status-tab {{ $statusAktif === 'arsip' ? 'is-active' : '' }}">
                        Arsip ({{ $statistik['arsip'] ?? 0 }})
                    </a>
                </nav>

                <form method="GET" action="{{ $urlIndex }}" class="operator-ann-filter-row">
                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" value="{{ $kataKunci }}"
                            placeholder="Cari judul pengumuman, nomor surat, atau isi..." aria-label="Cari pengumuman">
                    </label>

                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                        </svg>
                        <select name="kategori_id" aria-label="Pilih kategori">
                            <option value="">Semua Kategori</option>
                            @foreach ($daftarKategori as $kat)
                                <option value="{{ $kat->id }}" @selected($kategoriAktif === (string) $kat->id)>
                                    {{ $kat->label ?? $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true">
                            <path d="M4 6h16M7 12h10m-7 6h4" />
                        </svg>
                        <select name="status" aria-label="Pilih status">
                            <option value="">Semua Status</option>
                            <option value="terbit" @selected($statusAktif === 'terbit')>Aktif / Terbit</option>
                            <option value="draft" @selected($statusAktif === 'draft')>Draf Internal</option>
                            <option value="arsip" @selected($statusAktif === 'arsip')>Arsip Surat</option>
                        </select>
                    </label>

                    <div class="operator-filter-actions">
                        <button class="operator-btn-filter" type="submit">Terapkan</button>
                        @if ($adaFilter)
                            <a href="{{ $urlIndex }}" class="operator-btn-reset">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Form Hapus Massal (terpisah dari form hapus satuan) --}}
            <form id="form-bulk-hapus-operator-pengumuman" method="POST" action="{{ $urlBulkDestroy }}"
                onsubmit="return confirm('Yakin ingin menghapus semua pengumuman yang dipilih?');">
                @csrf
                @method('DELETE')
            </form>

            <div id="operator-bulk-toolbar" class="operator-bulk-bar" role="region"
                aria-label="Aksi massal pengumuman">
                <span id="operator-bulk-count" class="operator-bulk-count">0 pengumuman dipilih</span>
                <button type="submit" form="form-bulk-hapus-operator-pengumuman" class="operator-btn-bulk-delete">
                    Hapus Terpilih
                </button>
            </div>

            <div class="operator-ann-table-scroll">
                <table class="operator-ann-table">
                    <thead>
                        <tr>
                            <th style="width:42px;">
                                <input type="checkbox" id="operator-pilih-semua-pengumuman" class="operator-checkbox"
                                    aria-label="Pilih semua pengumuman">
                            </th>
                            <th style="width:52px;">No</th>
                            <th>Judul Pengumuman</th>
                            <th>Kategori</th>
                            <th>Nomor Surat</th>
                            <th>Tanggal Terbit</th>
                            <th>Sasaran</th>
                            <th>Status</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPengumuman as $index => $item)
                            @php
                                $nomor = $isPaginator ? $daftarPengumuman->firstItem() + $index : $index + 1;
                                $statusVal = $item->status?->value ?? (string) ($item->status ?? 'draft');
                                $statusLabel =
                                    is_object($item->status) && method_exists($item->status, 'label')
                                        ? $item->status->label()
                                        : match ($statusVal) {
                                            'terbit' => 'Terbit',
                                            'arsip' => 'Arsip',
                                            default => 'Draf',
                                        };
                                $badgeClass = match ($statusVal) {
                                    'terbit' => 'is-terbit',
                                    'arsip' => 'is-arsip',
                                    default => 'is-draft',
                                };
                                $kategoriTeks = is_object($item->kategori ?? null)
                                    ? (string) ($item->kategori->label ?? ($item->kategori->nama ?? '—'))
                                    : (is_string($item->kategori ?? null) && trim($item->kategori) !== ''
                                        ? $item->kategori
                                        : '—');
                                $urlEdit = \Illuminate\Support\Facades\Route::has('operator.pengumuman.edit')
                                    ? route('operator.pengumuman.edit', $item)
                                    : url('/operator/pengumuman/' . $item->id . '/edit');
                                $urlDestroy = \Illuminate\Support\Facades\Route::has('operator.pengumuman.destroy')
                                    ? route('operator.pengumuman.destroy', $item)
                                    : url('/operator/pengumuman/' . $item->id);
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" class="operator-checkbox operator-cb-pengumuman"
                                        form="form-bulk-hapus-operator-pengumuman" name="ids[]"
                                        value="{{ $item->id }}" aria-label="Pilih {{ $item->judul }}">
                                </td>
                                <td>{{ $nomor }}</td>
                                <td>
                                    <div class="operator-ann-title-cell">
                                        <strong>{{ $item->judul }}</strong>
                                        @if (!empty($item->isi))
                                            <span>{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 90) }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $kategoriTeks !== '' ? $kategoriTeks : '—' }}</td>
                                <td>
                                    @if (!empty($item->nomor_surat))
                                        <span class="operator-ann-code">{{ $item->nomor_surat }}</span>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->format('d/m/Y') : '—' }}
                                </td>
                                <td>
                                    @php
                                        $sasaranItems = [];

                                        if (!empty($item->sasaran_list) && is_array($item->sasaran_list)) {
                                            $sasaranItems = $item->sasaran_list;
                                        } elseif ($item->sasaran instanceof \Illuminate\Support\Collection) {
                                            $sasaranItems = $item->sasaran
                                                ->map(fn($r) => $r->jenis_sasaran ?? 'Sasaran')
                                                ->all();
                                        } elseif (is_array($item->sasaran ?? null)) {
                                            $sasaranItems = $item->sasaran;
                                        } elseif (is_string($item->sasaran ?? null) && trim($item->sasaran) !== '') {
                                            $decoded = json_decode($item->sasaran, true);
                                            $sasaranItems = is_array($decoded)
                                                ? array_map(
                                                    fn($r) => is_array($r)
                                                        ? $r['jenis_sasaran'] ?? 'Sasaran'
                                                        : (string) $r,
                                                    $decoded,
                                                )
                                                : array_filter(array_map('trim', explode(',', $item->sasaran)));
                                        }

                                        if ($sasaranItems === []) {
                                            $sasaranItems = ['Umum'];
                                        }
                                    @endphp
                                    <ul class="operator-sasaran-list">
                                        @foreach ($sasaranItems as $s)
                                            <li>{{ $s }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>
                                    <span class="operator-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                                </td>
                                <td>
                                    <div class="operator-row-actions">
                                        <a href="{{ $urlEdit }}" class="operator-action-edit">Edit</a>
                                        <form method="POST" action="{{ $urlDestroy }}"
                                            onsubmit="return confirm('Hapus pengumuman ini?')" style="margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="operator-action-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="operator-ann-empty-cell">
                                    <div class="operator-ann-empty-box">
                                        <span class="operator-ann-empty-icon" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                                <path d="M18 9a4 4 0 0 1 0 6" />
                                            </svg>
                                        </span>
                                        <strong>Belum Ada Pengumuman Diterbitkan</strong>
                                        <p>Seluruh pengumuman, instruksi, dan surat edaran resmi madrasah akan tampil dan
                                            dapat dikelola di halaman ini.</p>
                                        <a class="operator-primary-button" href="{{ $urlCreate }}">+ Buat Pengumuman
                                            Baru</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="operator-ann-footer">
                <span>
                    Menampilkan <strong>{{ $daftarPengumuman->count() }}</strong> dari
                    <strong>{{ $isPaginator ? $daftarPengumuman->total() : $daftarPengumuman->count() }}</strong>
                    pengumuman
                </span>
                @if ($isPaginator && $daftarPengumuman->hasPages())
                    <div>{{ $daftarPengumuman->links() }}</div>
                @endif
            </footer>
        </section>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pilihSemua = document.getElementById('operator-pilih-semua-pengumuman');
            const checkboxes = Array.from(document.querySelectorAll('.operator-cb-pengumuman'));
            const toolbar = document.getElementById('operator-bulk-toolbar');
            const labelCount = document.getElementById('operator-bulk-count');

            function perbaruiBulkToolbar() {
                const jumlahTerpilih = checkboxes.filter((cb) => cb.checked).length;
                if (labelCount) {
                    labelCount.textContent = jumlahTerpilih + ' pengumuman dipilih';
                }
                if (toolbar) {
                    toolbar.style.display = jumlahTerpilih > 0 ? 'flex' : 'none';
                }
                if (pilihSemua) {
                    pilihSemua.checked = checkboxes.length > 0 && jumlahTerpilih === checkboxes.length;
                    pilihSemua.indeterminate = jumlahTerpilih > 0 && jumlahTerpilih < checkboxes.length;
                }
            }

            if (pilihSemua) {
                pilihSemua.addEventListener('change', function() {
                    checkboxes.forEach((cb) => {
                        cb.checked = pilihSemua.checked;
                    });
                    perbaruiBulkToolbar();
                });
            }

            checkboxes.forEach((cb) => {
                cb.addEventListener('change', perbaruiBulkToolbar);
            });
        });
    </script>
@endsection

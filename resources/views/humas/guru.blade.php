@extends('humas.layout')
@section('title', 'Profil Guru Landing Page')
@section('content')
    @php
        $daftarProfil = $daftarProfil ?? collect();
        $isPaginator = $daftarProfil instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $statistik = $statistik ?? [
            'aktif' => 0,
            'nonaktif' => 0,
        ];
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.guru.index')
            ? route('humas.guru.index')
            : url('/humas/guru');
        $urlCreate = \Illuminate\Support\Facades\Route::has('humas.guru.create')
            ? route('humas.guru.create')
            : url('/humas/guru/tambah');
        $urlBulk = \Illuminate\Support\Facades\Route::has('humas.guru.bulk')
            ? route('humas.guru.bulk')
            : url('/humas/guru/bulk');
    @endphp

    <style>
        .hm-guru-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-guru-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .hm-guru-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-guru-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-guru-page a.hm-btn-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .hm-guru-page a.hm-btn-add:hover {
            background: #1d4ed8 !important;
            border-color: #1e40af;
        }

        .hm-guru-page .hm-alert-success {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 13.5px;
            font-weight: 500;
        }

        .hm-guru-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-guru-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-guru-page .hm-notice {
            padding: 14px 16px;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #2563eb;
            border-radius: 12px;
            background: #f8fafc;
            font-size: 13px;
            color: #334155;
            line-height: 1.55;
        }

        .hm-guru-page .hm-notice p {
            margin: 0;
        }

        .hm-guru-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .hm-guru-page .hm-filter-bar {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(160px, 1fr) minmax(160px, 1fr) auto;
            gap: 10px;
            align-items: center;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-guru-page .hm-search-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .hm-guru-page .hm-search-wrap svg {
            position: absolute;
            left: 11px;
            width: 15px;
            height: 15px;
            color: #64748b;
            pointer-events: none;
        }

        .hm-guru-page .hm-filter-bar input[type="search"],
        .hm-guru-page .hm-filter-bar select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .hm-guru-page .hm-filter-bar input[type="search"] {
            padding: 0 12px 0 34px;
        }

        .hm-guru-page .hm-filter-bar select {
            padding: 0 10px;
        }

        .hm-guru-page button.hm-btn-filter {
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

        .hm-guru-page button.hm-btn-filter:hover {
            background: #f8fafc !important;
        }

        .hm-guru-page .hm-bulk-bar {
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

        .hm-guru-page .hm-bulk-bar.is-visible {
            display: flex;
        }

        .hm-guru-page .hm-bulk-info {
            font-size: 13px;
            font-weight: 600;
            color: #1e3a8a;
        }

        .hm-guru-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-guru-page button.hm-btn-archive {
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
            cursor: pointer;
        }

        .hm-guru-page button.hm-btn-archive:hover {
            background: #d97706 !important;
        }

        .hm-guru-page .hm-table-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .hm-guru-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-guru-page table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .hm-guru-page thead th {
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

        .hm-guru-page tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .hm-guru-page tbody tr:hover td {
            background: #f8fafc;
        }

        .hm-guru-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .hm-guru-page .hm-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-guru-page .hm-badge-muted {
            background: #f1f5f9;
            color: #475569;
        }

        .hm-guru-page button.hm-btn-delete {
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
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-guru-page .hm-bulk-actions button.hm-btn-delete {
            height: 36px;
            padding: 0 14px;
            font-size: 12.5px;
        }

        .hm-guru-page button.hm-btn-delete:hover {
            background: #b91c1c !important;
        }

        .hm-guru-page .hm-table-footer {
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

        .hm-guru-page .hm-preview-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 18px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-guru-page .hm-preview-section h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-guru-page .hm-preview-section > p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
        }

        .hm-guru-page .hm-preview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 4px;
        }

        .hm-guru-page .hm-preview-card {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
        }

        .hm-guru-page .hm-preview-card strong {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-guru-page .hm-preview-card span {
            font-size: 12px;
            font-weight: 600;
            color: #2563eb;
        }

        .hm-guru-page .hm-preview-card p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.45;
        }

        .hm-guru-page .hm-notice {
            border: 0;
            border-radius: 8px;
            background: #e7f1fd;
        }

        .hm-guru-page .hm-stat-card,
        .hm-guru-page .hm-filter-bar,
        .hm-guru-page .hm-table-card,
        .hm-guru-page .hm-preview-section {
            border-radius: 8px;
            box-shadow: none;
        }

        .hm-guru-page .hm-filter-bar :is(input, select) {
            border-color: transparent;
            border-radius: 5px;
            background: #f5f7fb;
        }

        .hm-guru-page .hm-table-scroll table {
            min-width: 1100px;
        }

        .hm-guru-page .hm-teacher-photo {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 5px;
            object-fit: cover;
        }

        .hm-guru-page .hm-teacher-photo--empty {
            background: #e8f1fb;
            color: #6b85a5;
        }

        .hm-guru-page .hm-order-value {
            display: inline-grid;
            place-items: center;
            min-width: 34px;
            min-height: 30px;
            border-radius: 4px;
            background: #f4f7fb;
            color: #123c70;
        }

        .hm-guru-page .hm-teacher-nip {
            display: block;
            margin-top: 4px;
            color: #687d9a;
            font-size: 11px;
        }

        .hm-guru-page .hm-teacher-role {
            color: #1c5fb4;
        }

        .hm-guru-page .hm-teacher-bio {
            max-width: 270px;
            color: #475569;
            font-style: italic;
            line-height: 1.5;
        }

        .hm-guru-page .hm-visibility-switch {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0;
            border: 0;
            background: transparent;
            color: #64748b;
            cursor: pointer;
            white-space: nowrap;
        }

        .hm-guru-page .hm-visibility-switch.is-active {
            color: #1c5fb4;
        }

        .hm-guru-page .hm-switch-track {
            position: relative;
            width: 36px;
            height: 20px;
            border-radius: 20px;
            background: #c9ced8;
        }

        .hm-guru-page .hm-switch-track::after {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #fff;
            content: '';
        }

        .hm-guru-page .is-active .hm-switch-track {
            background: #1c5fb4;
        }

        .hm-guru-page .is-active .hm-switch-track::after {
            transform: translateX(16px);
        }

        .hm-guru-page .hm-preview-card {
            position: relative;
            align-items: center;
            min-height: 220px;
            padding: 28px 16px 16px;
            border: 0;
            border-radius: 8px;
            text-align: center;
        }

        .hm-guru-page .hm-preview-position {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 3px 7px;
            border-radius: 4px;
            background: #deedff;
            color: #123c70;
        }

        .hm-guru-page .hm-preview-photo {
            display: grid;
            place-items: center;
            width: 96px;
            height: 96px;
            border-radius: 8px;
            object-fit: cover;
        }

        .hm-guru-page .hm-pagination {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .hm-guru-page .hm-pagination :is(a, span) {
            display: grid;
            place-items: center;
            min-width: 32px;
            min-height: 32px;
            border-radius: 4px;
            color: #536b89;
            text-decoration: none;
        }

        .hm-guru-page .hm-pagination [aria-current="page"] {
            background: #1c5fb4;
            color: #fff;
        }

        @media (max-width: 1024px) {
            .hm-guru-page .hm-preview-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .hm-guru-page .hm-stats-grid,
            .hm-guru-page .hm-filter-bar,
            .hm-guru-page .hm-preview-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-guru-page" data-humas-teachers>
        <header class="hm-heading">
            <div>
                <h1>Kelola Profil Dewan Guru</h1>
                <p>Kurasi tampilan profil tenaga pendidik dan kependidikan yang ditampilkan kepada pengunjung website sekolah.</p>
            </div>
            <a class="hm-btn-add" href="{{ $urlCreate }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                <span>Tambah Profil Guru Baru</span>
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

        <div class="hm-notice">
            <p><strong>Pemberitahuan Otoritas Pengelolaan Humas</strong><br>Modul ini <b>hanya mengatur kartu profil guru
                    yang tampil di publik Landing Page.</b> Penambahan NUPTK, mutasi jabatan, kredensial akun SIM Madrasah,
                dan data induk kepegawaian tetap dikelola oleh <b>Operator Madrasah</b> melalui menu resmi <i>Data Induk
                    Guru</i>.</p>
        </div>

        <div class="hm-stats-grid">
            <article class="hm-stat-card">
                <h2>Status Visibilitas Aktif</h2>
                <strong data-teacher-published>{{ $statistik['aktif'] ?? 0 }} Guru</strong>
                <small>Live di Website</small>
            </article>
            <article class="hm-stat-card">
                <h2>Draf / Disembunyikan</h2>
                <strong data-teacher-draft>{{ $statistik['nonaktif'] ?? 0 }} Profil</strong>
                <small>Menunggu Publikasi</small>
            </article>
        </div>

        <form method="GET" action="{{ $urlIndex }}" class="hm-filter-bar" data-teacher-filter-form>
            <div class="hm-search-wrap">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input type="search" name="q" value="{{ request('q', request('search')) }}"
                    placeholder="Cari nama dewan guru atau bidang studi..." aria-label="Cari profil guru">
            </div>
            <select name="jabatan" aria-label="Filter jabatan atau bidang mengajar">
                <option value="">Semua Jabatan / Tingkat</option>
                @foreach ($jabatanOptions as $jabatan)
                    <option value="{{ $jabatan }}" @selected(request('jabatan') === $jabatan)>{{ $jabatan }}</option>
                @endforeach
            </select>
            <select name="aktif" aria-label="Filter visibilitas">
                <option value="">Semua Visibilitas</option>
                <option value="1" @selected(request('aktif') === '1')>Published / Aktif</option>
                <option value="0" @selected(request('aktif') === '0')>Draf / Disembunyikan</option>
            </select>
            <button type="submit" class="hm-btn-filter">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                </svg>
                <span>Terapkan Filter</span>
            </button>
        </form>

        <form id="form-guru-bulk" method="POST" action="{{ $urlBulk }}">
            @csrf

            <div id="guru-bulk-bar" class="hm-bulk-bar" role="region" aria-label="Aksi massal profil guru">
                <div class="hm-bulk-info">
                    <span id="guru-bulk-count">0</span> profil guru dipilih
                </div>
                <div class="hm-bulk-actions">
                    <button type="submit" id="btn-guru-bulk-archive" class="hm-btn-archive"
                        name="aksi" value="archive" data-confirm-action="content-archive">
                        <span>Arsipkan Terpilih</span>
                    </button>
                    <button type="submit" id="btn-guru-bulk-delete" class="hm-btn-delete"
                        name="aksi" value="delete" data-confirm-action="content-delete">
                        <span>Hapus Terpilih</span>
                    </button>
                </div>
            </div>
        </form>

        <div class="hm-table-card">
            <div class="hm-table-scroll" role="region" aria-label="Tabel profil guru" tabindex="0">
                <table class="hm-teacher-table">
                    <thead>
                        <tr>
                            <th style="width:36px;">
                                <input type="checkbox" id="guru-select-all" aria-label="Pilih semua profil guru">
                            </th>
                            <th>No</th>
                            <th>Urutan</th>
                            <th>Foto Profil</th>
                            <th>Nama &amp; Gelar Lengkap</th>
                            <th>Jabatan / Bidang Mengajar</th>
                            <th>Deskripsi Singkat</th>
                            <th>Visibilitas Landing Page</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody data-teacher-rows>
                        @forelse ($daftarProfil as $index => $profil)
                            @php
                                $nomor = $isPaginator ? $daftarProfil->firstItem() + $index : $index + 1;
                                $namaGuru = $profil->nama_tampil ?? ($profil->pegawai?->nama_lengkap ?? '—');
                                $isAktif = (bool) ($profil->aktif ?? ($profil->tampil ?? false));
                                $urlEdit = \Illuminate\Support\Facades\Route::has('humas.guru.edit')
                                    ? route('humas.guru.edit', $profil)
                                    : url('/humas/guru/' . $profil->id . '/edit');
                                $urlDestroy = \Illuminate\Support\Facades\Route::has('humas.guru.destroy')
                                    ? route('humas.guru.destroy', $profil)
                                    : url('/humas/guru/' . $profil->id);
                            @endphp
                            <tr>
                                <td>
                                    <input type="checkbox" name="ids[]" value="{{ $profil->id }}" form="form-guru-bulk"
                                        class="hm-guru-checkbox" aria-label="Pilih {{ $namaGuru }}">
                                </td>
                                <td>{{ $nomor }}</td>
                                <td><span class="hm-order-value">{{ $profil->urutan ?? 0 }}</span></td>
                                <td>
                                    @if ($profil->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($profil->foto->path))
                                        <img class="hm-teacher-photo" src="{{ asset('storage/' . $profil->foto->path) }}" alt="Foto {{ $namaGuru }}" loading="lazy">
                                    @else
                                        <span class="hm-teacher-photo hm-teacher-photo--empty" aria-label="Foto belum tersedia"><x-landing-icon name="image" /></span>
                                    @endif
                                </td>
                                <td><strong>{{ $namaGuru }}</strong>@if ($profil->pegawai?->nip)<small class="hm-teacher-nip">NIP. {{ $profil->pegawai->nip }}</small>@endif</td>
                                <td class="hm-teacher-role">{{ $profil->jabatan_tampil ?? '—' }}</td>
                                <td class="hm-teacher-bio">{{ $profil->bio_singkat ?? '—' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('humas.guru.visibilitas', $profil) }}" data-confirm-action="update" data-confirm-message="{{ $isAktif ? 'Sembunyikan' : 'Tampilkan' }} profil {{ $namaGuru }} di landing page?">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="aktif" value="{{ $isAktif ? '0' : '1' }}">
                                        <button type="submit" class="hm-visibility-switch {{ $isAktif ? 'is-active' : '' }}" aria-label="{{ $isAktif ? 'Sembunyikan' : 'Tampilkan' }} profil {{ $namaGuru }}">
                                            <span class="hm-switch-track" aria-hidden="true"></span>
                                            <span>{{ $isAktif ? 'Tampil Aktif' : 'Disembunyikan' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="hm-row-actions">
                                        <a href="{{ $urlEdit }}" class="action-button action-button--quiet hm-row-action" title="Edit"
                                            aria-label="Edit profil guru">
                                            <x-feedback-icon name="pencil" />
                                        </a>
                                        <form method="POST" action="{{ $urlDestroy }}"
                                            data-confirm-action="content-delete"
                                            data-confirm-message="Hapus profil guru {{ $namaGuru }} dari daftar?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-button action-button--quiet hm-row-action hm-row-action--delete" title="Hapus"
                                                aria-label="Hapus profil guru">
                                                <x-feedback-icon name="delete" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" style="text-align:center; padding:24px; color:#64748b;">
                                    Belum ada profil guru publik yang ditambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <footer class="hm-table-footer">
                <span data-teacher-summary>Menampilkan {{ $isPaginator ? ($daftarProfil->firstItem() ?? 0) . '–' . ($daftarProfil->lastItem() ?? 0) : $daftarProfil->count() }} dari
                    {{ $isPaginator ? $daftarProfil->total() : $daftarProfil->count() }} profil guru</span>
                <nav data-teacher-pagination aria-label="Halaman profil guru">
                    @if ($isPaginator && $daftarProfil->hasPages())
                        <div class="hm-pagination">
                            @if ($daftarProfil->onFirstPage())
                                <span aria-disabled="true">&lsaquo;</span>
                            @else
                                <a href="{{ $daftarProfil->previousPageUrl() }}" aria-label="Halaman sebelumnya">&lsaquo;</a>
                            @endif
                            @foreach ($daftarProfil->getUrlRange(max(1, $daftarProfil->currentPage() - 2), min($daftarProfil->lastPage(), $daftarProfil->currentPage() + 2)) as $halaman => $tautan)
                                <a href="{{ $tautan }}" @if ($halaman === $daftarProfil->currentPage()) aria-current="page" @endif>{{ $halaman }}</a>
                            @endforeach
                            @if ($daftarProfil->hasMorePages())
                                <a href="{{ $daftarProfil->nextPageUrl() }}" aria-label="Halaman berikutnya">&rsaquo;</a>
                            @else
                                <span aria-disabled="true">&rsaquo;</span>
                            @endif
                        </div>
                    @endif
                </nav>
            </footer>
        </div>

        <section class="hm-preview-section">
            <h2>Pratinjau Langsung Komponen Landing Page</h2>
            <p>Representasi visual kartu profil guru yang akan dilihat oleh calon wali murid di website publik.</p>
            <div class="hm-preview-grid" data-teacher-preview-cards>
                @forelse ($profilPratinjau as $profil)
                        <article class="hm-preview-card">
                            <small class="hm-preview-position">#{{ $loop->iteration }} Tampil</small>
                            @if ($profil->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($profil->foto->path))
                                <img class="hm-preview-photo" src="{{ asset('storage/' . $profil->foto->path) }}" alt="Foto {{ $profil->nama_tampil }}" loading="lazy">
                            @else
                                <span class="hm-preview-photo hm-teacher-photo--empty" aria-hidden="true"><x-landing-icon name="image" /></span>
                            @endif
                            <strong>{{ $profil->nama_tampil ?? ($profil->pegawai?->nama_lengkap ?? '—') }}</strong>
                            <span>{{ $profil->jabatan_tampil ?? '—' }}</span>
                            <p>{{ $profil->bio_singkat ?? '' }}</p>
                        </article>
                @empty
                    <p>Belum ada profil guru yang tampil di landing page.</p>
                @endforelse
            </div>
        </section>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectAll = document.getElementById('guru-select-all');
            const checkboxes = Array.from(document.querySelectorAll('.hm-guru-checkbox'));
            const bulkBar = document.getElementById('guru-bulk-bar');
            const bulkCount = document.getElementById('guru-bulk-count');
            const bulkForm = document.getElementById('form-guru-bulk');
            const btnArchive = document.getElementById('btn-guru-bulk-archive');
            const btnDelete = document.getElementById('btn-guru-bulk-delete');

            function syncBulkBar() {
                const checked = checkboxes.filter(function (cb) {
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
                btnArchive.dataset.confirmMessage = 'Arsipkan ' + count + ' profil guru terpilih?';
                btnDelete.dataset.confirmMessage = 'Hapus ' + count + ' profil guru terpilih?';
                if (selectAll) {
                    selectAll.checked = checkboxes.length > 0 && count === checkboxes.length;
                    selectAll.indeterminate = count > 0 && count < checkboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    const checked = this.checked;
                    checkboxes.forEach(function (cb) {
                        cb.checked = checked;
                    });
                    syncBulkBar();
                });
            }

            checkboxes.forEach(function (cb) {
                cb.addEventListener('change', syncBulkBar);
            });

            if (bulkForm) {
                bulkForm.addEventListener('submit', function (e) {
                    const count = checkboxes.filter(function (cb) {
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

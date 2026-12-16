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
        }

        .hm-guru-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px 16px;
            width: 100%;
        }

        .hm-guru-page .hm-heading h1 {
            margin: 0;
        }

        .hm-guru-page .hm-heading p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #60758d;
        }

        .hm-guru-page a.hm-btn-add {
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

        .hm-guru-page a.hm-btn-add:hover {
            background: #1956a3;
            border-color: #1956a3;
        }

        .hm-guru-page .hm-alert-success {
            padding: 12px 15px;
            border-radius: 9px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 14px;
            font-weight: 600;
        }

        .hm-guru-page .hm-alert-error {
            padding: 12px 15px;
            border-radius: 9px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 14px;
        }

        .hm-guru-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-guru-page .hm-notice {
            padding: 14px 18px;
            border: 1px solid #c8dcf7;
            border-radius: 10px;
            background: #edf4fc;
            font-size: 13px;
            color: #475c74;
            line-height: 1.55;
        }

        .hm-guru-page .hm-notice p {
            margin: 0;
        }

        .hm-guru-page .hm-notice strong {
            color: #173b66;
        }

        .hm-guru-page .hm-stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            width: 100%;
        }

        .hm-guru-page .hm-filter-bar {
            display: grid;
            grid-template-columns: minmax(220px, 2fr) minmax(160px, 1fr) minmax(160px, 1fr) auto;
            gap: 10px;
            align-items: center;
            padding: 14px 16px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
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
            color: #60758d;
            pointer-events: none;
        }

        .hm-guru-page .hm-filter-bar input[type="search"],
        .hm-guru-page .hm-filter-bar select {
            width: 100%;
            min-height: 38px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            font-size: 13px;
            color: #263b53;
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
            padding: 0 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .hm-guru-page .hm-bulk-bar {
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

        .hm-guru-page .hm-bulk-bar.is-visible {
            display: flex;
        }

        .hm-guru-page .hm-bulk-info {
            font-size: 13px;
            font-weight: 600;
            color: #173b66;
        }

        .hm-guru-page .hm-bulk-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-guru-page button.hm-btn-archive,
        .hm-guru-page button.hm-btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            box-sizing: border-box;
        }

        .hm-guru-page .hm-table-card {
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            overflow: hidden;
        }

        .hm-guru-page .hm-table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .hm-guru-page .hm-table-scroll table {
            width: 100%;
            min-width: 1020px;
            font-size: 13px;
        }

        .hm-guru-page input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #206bc7;
            cursor: pointer;
        }

        .hm-guru-page .hm-teacher-photo {
            display: grid;
            place-items: center;
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
        }

        .hm-guru-page .hm-teacher-photo--empty {
            background: #eaf2ff;
            color: #60758d;
        }

        .hm-guru-page .hm-order-value {
            display: inline-grid;
            place-items: center;
            min-width: 34px;
            min-height: 30px;
            border-radius: 6px;
            background: #eaf2ff;
            color: #206bc7;
            font-weight: 700;
        }

        .hm-guru-page .hm-teacher-nip {
            display: block;
            margin-top: 3px;
            color: #60758d;
            font-size: 11.5px;
        }

        .hm-guru-page .hm-teacher-role {
            color: #206bc7 !important;
            font-weight: 600;
        }

        .hm-guru-page .hm-teacher-bio {
            max-width: 270px;
            color: #60758d !important;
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
            color: #60758d;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .hm-guru-page .hm-visibility-switch.is-active {
            color: #047857;
        }

        .hm-guru-page .hm-switch-track {
            position: relative;
            width: 36px;
            height: 20px;
            border-radius: 20px;
            background: #cbd5e1;
            transition: background-color .15s ease;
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
            transition: transform .15s ease;
        }

        .hm-guru-page .is-active .hm-switch-track {
            background: #206bc7;
        }

        .hm-guru-page .is-active .hm-switch-track::after {
            transform: translateX(16px);
        }

        .hm-guru-page .hm-table-footer {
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

        .hm-guru-page .hm-preview-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 18px 20px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .hm-guru-page .hm-preview-section h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #173b66;
        }

        .hm-guru-page .hm-preview-section > p {
            margin: 0;
            font-size: 13px;
            color: #60758d;
        }

        .hm-guru-page .hm-preview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 4px;
        }

        .hm-guru-page .hm-preview-card {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            min-height: 220px;
            padding: 30px 16px 16px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f8fafc;
            text-align: center;
        }

        .hm-guru-page .hm-preview-card strong {
            font-size: 14px;
            font-weight: 700;
            color: #173b66;
        }

        .hm-guru-page .hm-preview-card span {
            font-size: 12px;
            font-weight: 600;
            color: #206bc7;
        }

        .hm-guru-page .hm-preview-card p {
            margin: 2px 0 0;
            font-size: 12.5px;
            color: #60758d;
            line-height: 1.45;
        }

        .hm-guru-page .hm-preview-position {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 9px;
            border-radius: 999px;
            background: #eaf2ff;
            color: #206bc7;
            font-size: 11px;
            font-weight: 600;
        }

        .hm-guru-page .hm-preview-photo {
            display: grid;
            place-items: center;
            width: 88px;
            height: 88px;
            border-radius: 10px;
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
            border: 1px solid #dce5ef;
            border-radius: 7px;
            background: #fff;
            color: #526a84;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-guru-page .hm-pagination a:hover {
            border-color: #9eb8d5;
            background: #edf4fc;
            color: #206bc7;
        }

        .hm-guru-page .hm-pagination [aria-current="page"] {
            border-color: #206bc7;
            background: #206bc7;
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
                <div class="hm-stat-meta">
                    <h2>Status Visibilitas Aktif</h2>
                    <strong data-teacher-published>{{ $statistik['aktif'] ?? 0 }} Guru</strong>
                    <small>Live di Website</small>
                </div>
                <span class="hm-stat-icon is-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <polyline points="16 11 18 13 22 9" />
                    </svg>
                </span>
            </article>
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <h2>Draf / Disembunyikan</h2>
                    <strong data-teacher-draft>{{ $statistik['nonaktif'] ?? 0 }} Profil</strong>
                    <small>Menunggu Publikasi</small>
                </div>
                <span class="hm-stat-icon is-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                        <line x1="1" y1="1" x2="23" y2="23" />
                    </svg>
                </span>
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

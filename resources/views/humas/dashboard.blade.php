@extends('humas.layout')

@section('title', 'Dashboard Humas')

@section('content')
    @php
        $daftarAktivitas = $daftarAktivitas ?? collect();
        $daftarPengumuman = $daftarPengumuman ?? collect();
        $isPaginator = $daftarAktivitas instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.dashboard')
            ? route('humas.dashboard')
            : url('/humas/dashboard');
        $urlPengumuman = \Illuminate\Support\Facades\Route::has('humas.pengumuman.index')
            ? route('humas.pengumuman.index')
            : url('/humas/pengumuman');

        $totalAktivitas = $isPaginator ? $daftarAktivitas->total() : $daftarAktivitas->count();
        $jumlahTerbit = $daftarAktivitas
            ->filter(fn($item) => strtolower((string) ($item->status ?? '')) === 'published')
            ->count();
        $jumlahDraft = $daftarAktivitas
            ->filter(fn($item) => strtolower((string) ($item->status ?? '')) === 'draft')
            ->count();
        $namaSekolah = \Illuminate\Support\Facades\Schema::hasTable('sekolah')
            ? (\App\Models\Sekolah::query()->value('nama') ?: 'MI Assaidiyyah')
            : 'MI Assaidiyyah';
    @endphp

    <style>
        .hm-reset-dashboard,
        .hm-reset-dashboard * {
            box-sizing: border-box;
        }

        .hm-reset-dashboard {
            display: flex !important;
            flex-direction: column !important;
            gap: 18px !important;
            width: 100% !important;
            padding: 0 !important;
            font-family: inherit;
            color: #263b53;
        }

        .hm-reset-dashboard .hm-top-bar {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: flex-start !important;
            justify-content: space-between !important;
            gap: 14px 16px !important;
            padding: 0 !important;
            background: transparent !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .hm-reset-dashboard .hm-top-title-wrap {
            display: flex !important;
            flex-direction: column !important;
            gap: 5px !important;
        }

        .hm-reset-dashboard .hm-role-tag {
            display: inline-flex !important;
            align-items: center !important;
            align-self: flex-start !important;
            gap: 6px !important;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            background: #eaf2ff !important;
            color: #206bc7 !important;
            font-size: 11px !important;
            font-weight: 600 !important;
            letter-spacing: 0.03em !important;
            text-transform: uppercase !important;
        }

        .hm-reset-dashboard .hm-top-bar h1 {
            margin: 0 !important;
            font-size: clamp(22px, 2.2vw, 26px) !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
            letter-spacing: -.35px !important;
            color: #173b66 !important;
        }

        .hm-reset-dashboard .hm-top-bar p {
            margin: 0 !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            color: #60758d !important;
        }

        .hm-reset-dashboard a.hm-live-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            min-height: 38px !important;
            padding: 0 15px !important;
            border-radius: 8px !important;
            background: #206bc7 !important;
            border: 1px solid #206bc7 !important;
            color: #ffffff !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        .hm-reset-dashboard a.hm-live-btn:hover {
            background: #1956a3 !important;
            border-color: #1956a3 !important;
        }

        .hm-reset-dashboard a.hm-live-btn svg {
            width: 16px !important;
            height: 16px !important;
            fill: none !important;
            stroke: currentColor !important;
            stroke-width: 2 !important;
            stroke-linecap: round !important;
            stroke-linejoin: round !important;
            flex-shrink: 0 !important;
        }

        .hm-reset-dashboard .hm-notice-card {
            padding: 14px 18px;
            border: 1px solid #c8dcf7;
            border-radius: 10px;
            background: #edf4fc;
        }

        .hm-reset-dashboard .hm-notice-card h2 {
            margin: 0 0 3px;
            color: #173b66;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.4;
        }

        .hm-reset-dashboard .hm-notice-card p {
            margin: 0;
            color: #475c74;
            font-size: 13px;
            line-height: 1.55;
        }

        .hm-reset-dashboard .hm-stats-grid {
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 12px !important;
            width: 100% !important;
        }

        .hm-reset-dashboard .hm-panel {
            display: flex !important;
            flex-direction: column !important;
            gap: 16px !important;
            padding: 18px 20px !important;
            background: #ffffff !important;
            border: 1px solid #dce5ef !important;
            border-radius: 10px !important;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%) !important;
        }

        .hm-reset-dashboard .hm-panel-head {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 12px !important;
            padding-bottom: 14px !important;
            border-bottom: 1px solid #e7edf4 !important;
        }

        .hm-reset-dashboard .hm-panel-head h2,
        .hm-reset-dashboard .hm-panel-head strong {
            display: block !important;
            margin: 0 !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            color: #173b66 !important;
        }

        .hm-reset-dashboard .hm-panel-head p {
            margin: 3px 0 0 !important;
            font-size: 13px !important;
            color: #60758d !important;
        }

        .hm-reset-dashboard .hm-search-form {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .hm-reset-dashboard .hm-search-form input[type="search"] {
            min-width: 220px !important;
            height: 38px !important;
            padding: 0 12px !important;
            border: 1px solid #cfdbe8 !important;
            border-radius: 8px !important;
            background: #fff !important;
            font-size: 13px !important;
            color: #263b53 !important;
        }

        .hm-reset-dashboard .hm-search-form button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 38px !important;
            padding: 0 14px !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
        }

        .hm-reset-dashboard .hm-table-wrap {
            width: 100% !important;
            overflow-x: auto !important;
            border: 1px solid #dce5ef !important;
            border-radius: 10px !important;
        }

        .hm-reset-dashboard .hm-panel-foot {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            padding-top: 2px !important;
            font-size: 12.5px !important;
            color: #60758d !important;
        }

        .hm-reset-dashboard .hm-pager {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .hm-reset-dashboard .hm-pager button {
            min-width: 32px !important;
            height: 32px !important;
            border: 1px solid #cbd8e7 !important;
            border-radius: 7px !important;
            background: #ffffff !important;
            color: #526a84 !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
        }

        .hm-reset-dashboard .hm-pager button.active {
            background: #206bc7 !important;
            border-color: #206bc7 !important;
            color: #ffffff !important;
        }

        .hm-reset-dashboard .hm-ann-list {
            display: flex !important;
            flex-direction: column !important;
            gap: 10px !important;
            margin: 0 !important;
            padding: 0 !important;
            list-style: none !important;
        }

        .hm-reset-dashboard .hm-ann-item {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            padding: 12px 16px !important;
            border: 1px solid #dce5ef !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
        }

        .hm-reset-dashboard .hm-ann-item strong {
            display: block !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            color: #173b66 !important;
        }

        .hm-reset-dashboard .hm-ann-item small {
            display: block !important;
            margin-top: 2px !important;
            font-size: 12px !important;
            color: #60758d !important;
        }

        .hm-reset-dashboard .hm-empty-box {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 32px 16px !important;
            text-align: center !important;
            border: 1px dashed #cbd8e7 !important;
            border-radius: 10px !important;
            background: #f8fafc !important;
        }

        .hm-reset-dashboard .hm-empty-box strong {
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #173b66 !important;
        }

        .hm-reset-dashboard .hm-empty-box p {
            margin: 0 !important;
            max-width: 480px !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            color: #60758d !important;
        }

        .hm-reset-dashboard a.hm-cta-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            margin-top: 6px !important;
            min-height: 38px !important;
            padding: 0 16px !important;
            border-radius: 8px !important;
            background: #206bc7 !important;
            color: #ffffff !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
        }

        .hm-reset-dashboard a.hm-cta-btn:hover {
            background: #1956a3 !important;
        }

        .hm-reset-dashboard a.hm-manage-link {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #206bc7 !important;
            text-decoration: none !important;
        }

        .hm-reset-dashboard a.hm-manage-link:hover {
            color: #173b66 !important;
            text-decoration: underline !important;
        }

        @media (max-width: 960px) {
            .hm-reset-dashboard .hm-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }
        }

        @media (max-width: 560px) {
            .hm-reset-dashboard .hm-stats-grid {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <div class="hm-reset-dashboard">
        <header class="hm-top-bar">
            <div class="hm-top-title-wrap">
                <span class="hm-role-tag">CMS Humas &amp; Publikasi</span>
                <h1>Dashboard Humas &amp; CMS Landing Page</h1>
                <p>Pusat tata kelola konten, publikasi informasi, dan media publik {{ $namaSekolah }}.</p>
            </div>
            <a href="{{ route('humas.landing-preview') }}"
                target="_blank" rel="noopener" class="hm-live-btn" aria-label="Lihat Landing Page Live">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14 3h7v7m-1-6-9 9M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6" />
                </svg>
                <span>Lihat Pratinjau Landing Page</span>
            </a>
        </header>

        <aside class="hm-notice-card" aria-labelledby="humas-notice-title">
            <h2 id="humas-notice-title">Catatan Batasan &amp; Kewenangan Humas</h2>
            <p>Peran Humas difokuskan pada pembaruan teks deskripsi, kurasi foto/galeri, publikasi pengumuman, dan
                transparansi prestasi landing page. Struktur tata letak grid dan desain visual antarmuka publik bersifat
                permanen. Modul Perpustakaan Digital dikelola secara mandiri oleh staf Admin Perpustakaan.</p>
        </aside>

        <section class="hm-stats-grid" aria-label="Ringkasan aktivitas konten">
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <span>Total Riwayat Konten</span>
                    <strong>{{ $totalAktivitas }}</strong>
                    <small>Entri pembaruan terdeteksi</small>
                </div>
                <span class="hm-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <line x1="16" y1="13" x2="8" y2="13" />
                        <line x1="16" y1="17" x2="8" y2="17" />
                    </svg>
                </span>
            </article>
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <span>Status Published</span>
                    <strong>{{ $jumlahTerbit }}</strong>
                    <small>Tampil di halaman publik</small>
                </div>
                <span class="hm-stat-icon is-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
            </article>
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <span>Status Draft</span>
                    <strong>{{ $jumlahDraft }}</strong>
                    <small>Belum dipublikasikan</small>
                </div>
                <span class="hm-stat-icon is-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                    </svg>
                </span>
            </article>
            <article class="hm-stat-card">
                <div class="hm-stat-meta">
                    <span>Pengumuman Terbit</span>
                    <strong>{{ $daftarPengumuman->count() }}</strong>
                    <small>Warta resmi aktif</small>
                </div>
                <span class="hm-stat-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                </span>
            </article>
        </section>

        <section class="hm-panel" aria-labelledby="hm-activity-title">
            <header class="hm-panel-head">
                <div>
                    <strong id="hm-activity-title">Aktivitas Pembaruan Terakhir</strong>
                    <p>Log penyuntingan konten landing page oleh tim Humas</p>
                </div>
                <form method="GET" action="{{ $urlIndex }}" class="hm-search-form">
                    <input type="search" name="q" value="{{ request('q') }}" data-humas-activity-search
                        placeholder="Cari bagian atau judul konten..." aria-label="Cari aktivitas konten">
                    <button type="submit" data-humas-activity-filter>Cari</button>
                </form>
            </header>

            <div class="hm-table-wrap" role="region" aria-labelledby="hm-activity-title" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Bagian Halaman</th>
                            <th>Judul / Objek Konten</th>
                            <th>Status</th>
                            <th>Terakhir Disunting</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarAktivitas as $index => $log)
                            @php
                                $nomor = $isPaginator ? $daftarAktivitas->firstItem() + $index : $index + 1;
                                $statusLower = strtolower((string) ($log->status ?? ''));
                                $isPub = in_array($statusLower, ['published', 'terbit', 'aktif'], true);
                            @endphp
                            <tr>
                                <td>{{ $nomor }}</td>
                                <td>{{ $log->bagian ?? '—' }}</td>
                                <td><strong>{{ $log->judul ?? '—' }}</strong></td>
                                <td>
                                    @if ($log->status)
                                        <span class="{{ $isPub ? 'hm-badge-pub' : 'hm-badge-draft' }}">
                                            {{ $log->status }}
                                        </span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ !empty($log->diubah_pada) ? \Carbon\Carbon::parse($log->diubah_pada)->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td>
                                    @if (!empty($log->tautan))
                                        <div class="hm-row-actions">
                                            <a href="{{ $log->tautan }}" class="action-button action-button--quiet hm-row-action hm-activity-action"
                                                title="Edit" aria-label="Edit {{ $log->judul ?? $log->bagian }}">
                                                <x-feedback-icon name="pencil" />
                                            </a>
                                            @if (!empty($log->tautan_pratinjau))
                                                <a href="{{ $log->tautan_pratinjau }}" class="action-button action-button--quiet hm-row-action hm-activity-action"
                                                    target="_blank" rel="noopener" title="Lihat pratinjau"
                                                    aria-label="Lihat pratinjau {{ $log->judul ?? $log->bagian }} di tab baru">
                                                    <x-landing-icon name="eye" />
                                                </a>
                                            @else
                                                <button type="button" class="action-button action-button--quiet hm-row-action hm-activity-action"
                                                    title="Draf belum tersedia di pratinjau" aria-label="Draf belum tersedia di pratinjau" disabled>
                                                    <x-landing-icon name="eye" />
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:24px; color:#64748b;">
                                    Belum ada riwayat aktivitas penyuntingan konten.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="hm-panel-foot">
                <span>
                    Menampilkan {{ $daftarAktivitas->count() }} dari {{ $totalAktivitas }} riwayat konten
                </span>
                <nav class="hm-pager" aria-label="Halaman aktivitas">
                    @if ($isPaginator && $daftarAktivitas->hasPages())
                        {{ $daftarAktivitas->links() }}
                    @else
                        <button type="button" disabled aria-label="Halaman sebelumnya">&lsaquo;</button>
                        <button type="button" class="active" aria-current="page">1</button>
                        <button type="button" disabled aria-label="Halaman berikutnya">&rsaquo;</button>
                    @endif
                </nav>
            </footer>
        </section>

        <section class="hm-panel" aria-label="Ringkasan pengumuman">
            <header class="hm-panel-head">
                <div>
                    <h2>Pengumuman</h2>
                    <p>Ringkasan pengumuman dan instruksi resmi madrasah</p>
                </div>
            </header>

            @if ($daftarPengumuman->isNotEmpty())
                <ul class="hm-ann-list">
                    @foreach ($daftarPengumuman as $pengumuman)
                        <li class="hm-ann-item">
                            <div>
                                <strong>{{ \App\Support\IstilahTagihan::gunakanInfaq($pengumuman->judul) }}</strong>
                                <small>
                                    {{ !empty($pengumuman->nomor_surat) ? 'No. ' . $pengumuman->nomor_surat . ' • ' : '' }}
                                    {{ !empty($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->locale('id')->translatedFormat('d M Y') : 'Terbit' }}
                                </small>
                            </div>
                            <span class="hm-badge-pub">Terbit</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="hm-empty-box">
                    <strong>Belum Ada Pengumuman Diterbitkan</strong>
                    <p>Pengumuman dan instruksi resmi Kepala Madrasah akan tampil di sini untuk siswa dan dewan guru.</p>
                    <a class="hm-cta-btn" href="{{ $urlPengumuman }}">
                        <span>+</span> Buat Pengumuman Baru
                    </a>
                </div>
            @endif
        </section>
    </div>
@endsection

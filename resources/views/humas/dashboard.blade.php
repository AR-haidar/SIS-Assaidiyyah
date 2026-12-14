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
    @endphp

    <style>
        .hm-reset-dashboard,
        .hm-reset-dashboard * {
            box-sizing: border-box;
        }

        .hm-reset-dashboard {
            display: flex !important;
            flex-direction: column !important;
            gap: 20px !important;
            width: 100% !important;
            max-width: none !important;
            padding: 4px 0 24px !important;
            font-family: inherit;
            color: #0f172a;
        }

        .hm-reset-dashboard .hm-top-bar {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 16px !important;
            padding: 20px 24px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }

        .hm-reset-dashboard .hm-top-title-wrap {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
        }

        .hm-reset-dashboard .hm-role-tag {
            display: inline-flex !important;
            align-items: center !important;
            align-self: flex-start !important;
            gap: 6px !important;
            padding: 4px 10px !important;
            border-radius: 999px !important;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            letter-spacing: 0.03em !important;
            text-transform: uppercase !important;
        }

        .hm-reset-dashboard .hm-top-bar h1 {
            margin: 0 !important;
            font-size: 22px !important;
            font-weight: 700 !important;
            line-height: 1.3 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-top-bar p {
            margin: 0 !important;
            font-size: 13.5px !important;
            line-height: 1.5 !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard a.hm-live-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            min-height: 40px !important;
            padding: 0 16px !important;
            border-radius: 10px !important;
            background: #2563eb !important;
            border: 1px solid #1d4ed8 !important;
            color: #ffffff !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        .hm-reset-dashboard a.hm-live-btn:hover {
            background: #1d4ed8 !important;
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
            display: flex !important;
            align-items: flex-start !important;
            gap: 14px !important;
            padding: 16px 20px !important;
            background: #f8fafc !important;
            border: 1px solid #cbd5e1 !important;
            border-left: 4px solid #2563eb !important;
            border-radius: 12px !important;
        }

        .hm-reset-dashboard .hm-notice-badge {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 32px !important;
            height: 32px !important;
            border-radius: 9px !important;
            background: #dbeafe !important;
            color: #1d4ed8 !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            flex-shrink: 0 !important;
        }

        .hm-reset-dashboard .hm-notice-card strong {
            display: block !important;
            margin-bottom: 4px !important;
            font-size: 14px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-notice-card p {
            margin: 0 !important;
            font-size: 13px !important;
            line-height: 1.6 !important;
            color: #475569 !important;
        }

        .hm-reset-dashboard .hm-stats-grid {
            display: grid !important;
            grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
            gap: 14px !important;
            width: 100% !important;
        }

        .hm-reset-dashboard .hm-stat-card {
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
            padding: 16px 18px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 14px !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        }

        .hm-reset-dashboard .hm-stat-card span {
            font-size: 12px !important;
            font-weight: 600 !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard .hm-stat-card strong {
            font-size: 24px !important;
            font-weight: 700 !important;
            line-height: 1.2 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-stat-card small {
            font-size: 11.5px !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard .hm-panel {
            display: flex !important;
            flex-direction: column !important;
            gap: 16px !important;
            padding: 20px 24px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 16px !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
        }

        .hm-reset-dashboard .hm-panel-head {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 12px !important;
            padding-bottom: 14px !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .hm-reset-dashboard .hm-panel-head h2,
        .hm-reset-dashboard .hm-panel-head strong {
            display: block !important;
            margin: 0 !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-panel-head p {
            margin: 3px 0 0 !important;
            font-size: 12.5px !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard .hm-search-form {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .hm-reset-dashboard .hm-search-form input[type="search"] {
            min-width: 210px !important;
            height: 36px !important;
            padding: 0 12px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            background: #f8fafc !important;
            font-size: 13px !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-search-form input[type="search"]:focus {
            outline: none !important;
            border-color: #2563eb !important;
            background: #ffffff !important;
        }

        .hm-reset-dashboard .hm-search-form button {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 36px !important;
            padding: 0 12px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 9px !important;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
        }

        .hm-reset-dashboard .hm-search-form button:hover {
            background: #f1f5f9 !important;
        }

        .hm-reset-dashboard .hm-table-wrap {
            width: 100% !important;
            overflow-x: auto !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
        }

        .hm-reset-dashboard table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 13px !important;
            text-align: left !important;
        }

        .hm-reset-dashboard thead th {
            padding: 12px 14px !important;
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            letter-spacing: 0.04em !important;
            text-transform: uppercase !important;
            color: #475569 !important;
            white-space: nowrap !important;
        }

        .hm-reset-dashboard tbody td {
            padding: 13px 14px !important;
            border-bottom: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            vertical-align: middle !important;
        }

        .hm-reset-dashboard tbody tr:last-child td {
            border-bottom: 0 !important;
        }

        .hm-reset-dashboard tbody tr:hover td {
            background: #f8fafc !important;
        }

        .hm-reset-dashboard .hm-badge-pub {
            display: inline-flex !important;
            align-items: center !important;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            background: #dcfce7 !important;
            color: #166534 !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
        }

        .hm-reset-dashboard .hm-badge-draft {
            display: inline-flex !important;
            align-items: center !important;
            padding: 3px 10px !important;
            border-radius: 999px !important;
            background: #fef3c7 !important;
            color: #92400e !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
        }

        .hm-reset-dashboard a.hm-open-link {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 5px 11px !important;
            border-radius: 8px !important;
            background: #eff6ff !important;
            border: 1px solid #bfdbfe !important;
            color: #1d4ed8 !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            white-space: nowrap !important;
        }

        .hm-reset-dashboard a.hm-open-link:hover {
            background: #dbeafe !important;
        }

        .hm-reset-dashboard .hm-panel-foot {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            padding-top: 4px !important;
            font-size: 12.5px !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard .hm-pager {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
        }

        .hm-reset-dashboard .hm-pager button {
            min-width: 30px !important;
            height: 30px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px !important;
            background: #ffffff !important;
            color: #475569 !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            cursor: pointer !important;
        }

        .hm-reset-dashboard .hm-pager button.active {
            background: #2563eb !important;
            border-color: #1d4ed8 !important;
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
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            background: #f8fafc !important;
        }

        .hm-reset-dashboard .hm-ann-item strong {
            display: block !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-ann-item small {
            display: block !important;
            margin-top: 2px !important;
            font-size: 12px !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard .hm-empty-box {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            padding: 32px 16px !important;
            text-align: center !important;
            border: 1px dashed #cbd5e1 !important;
            border-radius: 12px !important;
            background: #f8fafc !important;
        }

        .hm-reset-dashboard .hm-empty-box strong {
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #0f172a !important;
        }

        .hm-reset-dashboard .hm-empty-box p {
            margin: 0 !important;
            max-width: 480px !important;
            font-size: 13px !important;
            line-height: 1.5 !important;
            color: #64748b !important;
        }

        .hm-reset-dashboard a.hm-cta-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            margin-top: 6px !important;
            min-height: 38px !important;
            padding: 0 16px !important;
            border-radius: 10px !important;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
        }

        .hm-reset-dashboard a.hm-cta-btn:hover {
            background: #1d4ed8 !important;
        }

        .hm-reset-dashboard a.hm-manage-link {
            font-size: 13px !important;
            font-weight: 600 !important;
            color: #1d4ed8 !important;
            text-decoration: none !important;
        }

        .hm-reset-dashboard a.hm-manage-link:hover {
            text-decoration: underline !important;
        }

        .hm-reset-dashboard button.hm-action-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-height: 32px !important;
            padding: 0 12px !important;
            border-radius: 8px !important;
            background: #2563eb !important;
            border: 1px solid #1d4ed8 !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            line-height: 1 !important;
            cursor: pointer !important;
            white-space: nowrap !important;
        }

        .hm-reset-dashboard button.hm-action-btn:hover {
            background: #1d4ed8 !important;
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
                <p>Pusat tata kelola konten, publikasi informasi, dan media publik MI Assa'iyyah Cipanas.</p>
            </div>
            <a href="{{ \Illuminate\Support\Facades\Route::has('humas.landing-preview') ? route('humas.landing-preview') : url('/humas/landing-preview') }}"
                target="_blank" rel="noopener" class="hm-live-btn" aria-label="Lihat Landing Page Live">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M14 3h7v7m-1-6-9 9M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6" />
                </svg>
                <span>Lihat Pratinjau Landing Page</span>
            </a>
        </header>

        <aside class="hm-notice-card">
            <span class="hm-notice-badge" aria-hidden="true">i</span>
            <div>
                <strong>Catatan Batasan &amp; Kewenangan Humas</strong>
                <p>Peran Humas difokuskan pada pembaruan teks deskripsi, kurasi foto/galeri, publikasi pengumuman, dan
                    transparansi prestasi landing page. Struktur tata letak grid dan desain visual antarmuka publik bersifat
                    permanen. Modul Perpustakaan Digital dikelola secara mandiri oleh staf Admin Perpustakaan.</p>
            </div>
        </aside>

        <section class="hm-stats-grid" aria-label="Ringkasan aktivitas konten">
            <article class="hm-stat-card">
                <span>Total Riwayat Konten</span>
                <strong>{{ $totalAktivitas }}</strong>
                <small>Entri pembaruan terdeteksi</small>
            </article>
            <article class="hm-stat-card">
                <span>Status Published</span>
                <strong>{{ $jumlahTerbit }}</strong>
                <small>Tampil di halaman publik</small>
            </article>
            <article class="hm-stat-card">
                <span>Status Draft</span>
                <strong>{{ $jumlahDraft }}</strong>
                <small>Belum dipublikasikan</small>
            </article>
            <article class="hm-stat-card">
                <span>Pengumuman Terbit</span>
                <strong>{{ $daftarPengumuman->count() }}</strong>
                <small>Warta resmi aktif</small>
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
                                        <button type="button" class="hm-action-btn"
                                            onclick="window.location.href='{{ $log->tautan }}'">
                                            Buka
                                        </button>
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
                                <strong>{{ $pengumuman->judul }}</strong>
                                <small>
                                    {{ !empty($pengumuman->nomor_surat) ? 'No. ' . $pengumuman->nomor_surat . ' • ' : '' }}
                                    {{ !empty($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->format('d/m/Y') : 'Terbit' }}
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

@extends('humas.layout')

@section('title', 'Dashboard Humas')

@section('content')
    <section class="humas-content">
        <header class="humas-dashboard-heading">
            <div>
                <h1>Dashboard Humas &amp; CMS Landing Page</h1>
                <p>Pusat tata kelola konten, publikasi informasi, dan media publik MI Assa'iyyah Cipanas.</p>
            </div>
            <div class="humas-heading-actions">
                <a href="{{ url('/') }}" aria-label="Lihat Landing Page Live">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M14 3h7v7m-1-6-9 9M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6" />
                    </svg>
                    <span>Lihat Landing Page Live</span>
                </a>
            </div>
        </header>

        <aside class="humas-notice">
            <div>
                <strong>Catatan Batasan &amp; Kewenangan Humas</strong>
                <p>Peran Humas difokuskan pada pembaruan teks deskripsi, kurasi foto/galeri, publikasi pengumuman, dan
                    transparansi prestasi landing page. Struktur tata letak grid dan desain visual antarmuka publik bersifat
                    permanen. Modul Perpustakaan Digital dikelola secara mandiri oleh staf Admin Perpustakaan.</p>
            </div>
        </aside>

        <section class="humas-activity" aria-labelledby="humas-activity-title">
            <header>
                <div class="humas-activity-heading">
                    <strong id="humas-activity-title">Aktivitas Pembaruan Terakhir</strong>
                    <p>Riwayat penyuntingan pratinjau yang tersimpan di browser ini.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <label class="text-sm">Cari aktivitas
                        <input type="search" class="block rounded-md border border-slate-300 p-2" data-humas-activity-search>
                    </label>
                    <label class="text-sm">Status
                        <select class="block rounded-md border border-slate-300 p-2" data-humas-activity-filter>
                            <option value="">Semua status</option>
                            <option value="Draft">Draf</option>
                            <option value="Published">Pratinjau</option>
                        </select>
                    </label>
                </div>
            </header>
            <div class="overflow-x-auto">
                <table>
                    <thead><tr><th scope="col">No</th><th scope="col">Bagian</th><th scope="col">Konten</th><th scope="col">Status</th><th scope="col">Waktu</th><th scope="col">Aksi</th></tr></thead>
                    <tbody data-humas-activities></tbody>
                </table>
            </div>
            <footer>
                <span data-humas-activity-count aria-live="polite">Menampilkan 0 aktivitas</span>
                <nav aria-label="Halaman aktivitas">
                    <button type="button" data-humas-prev disabled aria-label="Halaman sebelumnya">&lsaquo;</button>
                    <span data-humas-page aria-current="page">1</span>
                    <button type="button" data-humas-next disabled aria-label="Halaman berikutnya">&rsaquo;</button>
                </nav>
            </footer>
        </section>
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2>Pengumuman</h2>
            <p class="my-2 text-sm text-slate-600">Kelola draf dan pratinjau pengumuman untuk tim Humas.</p>
            <a class="action-button action-button--primary" href="{{ route('humas.pengumuman.index') }}">Kelola Pengumuman</a>
        </section>
    </section>
@endsection

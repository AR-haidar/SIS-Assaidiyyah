@extends('humas.layout')
@section('title', 'Pengumuman')
@section('content')
    @include('humas.partials.back-link', [
        'href' => route('humas.dashboard'),
        'label' => 'Kembali ke Dashboard Humas',
    ])

    <section class="space-y-5" data-humas-announcements="{{ auth()->id() }}">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1>Pengumuman Humas</h1>
                <p class="text-sm text-slate-600">Draf dan pratinjau tersimpan di browser ini. Untuk menerbitkan ke portal, hubungi Operator Madrasah.</p>
            </div>
            <button type="button" class="action-button action-button--primary" data-announcement-new hidden>Buat Pengumuman Baru</button>
        </header>

        <form class="rounded-xl border border-slate-200 bg-white p-5" data-announcement-editor data-skip-confirmation hidden>
            <div class="humas-page-back">
                <button type="button" class="action-button" data-announcement-cancel>
                    <x-landing-icon name="arrow-left" :size="16" />
                    Kembali ke Daftar Pengumuman
                </button>
            </div>
            <h2 class="mb-4" data-editor-heading>Buat Pengumuman</h2>
            <div class="grid gap-4 sm:grid-cols-2 [&_input]:w-full [&_input]:rounded-md [&_input]:border [&_input]:border-slate-300 [&_input]:p-2 [&_select]:w-full [&_select]:rounded-md [&_select]:border [&_select]:border-slate-300 [&_select]:p-2">
                <label>Judul<input name="judul" maxlength="180" required></label>
                <label>Nomor surat (opsional)<input name="nomor" maxlength="100"></label>
                <label>Kategori
                    <select name="kategori" required>
                        <option value="Akademik">Akademik</option>
                        <option value="Kesiswaan">Kesiswaan</option>
                        <option value="Surat Edaran">Surat Edaran</option>
                        <option value="Umum">Umum</option>
                    </select>
                </label>
                <label>Status
                    <select name="status" required>
                        <option value="Draf">Draf</option>
                        <option value="Pratinjau">Pratinjau</option>
                        <option value="Arsip">Arsip</option>
                    </select>
                </label>
                <label class="sm:col-span-2">Isi pengumuman
                    <textarea name="isi" class="w-full rounded-md border border-slate-300 p-2" rows="5" maxlength="5000" required></textarea>
                </label>
            </div>
            <div class="mt-4 flex flex-wrap justify-end gap-2">
                <button type="button" class="action-button" data-announcement-cancel>Batal</button>
                <button type="submit" class="action-button action-button--primary">Simpan Pengumuman</button>
            </div>
        </form>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white" aria-label="Daftar pengumuman">
            <div class="flex flex-wrap items-end gap-4 p-4">
                <label class="text-sm">Kategori
                    <select data-announcement-category class="block rounded-md border border-slate-300 p-2">
                        <option value="">Semua kategori</option>
                        <option>Akademik</option><option>Kesiswaan</option><option>Surat Edaran</option><option>Umum</option>
                    </select>
                </label>
                <label class="text-sm">Status
                    <select data-announcement-status class="block rounded-md border border-slate-300 p-2">
                        <option value="">Semua status</option>
                        <option>Draf</option><option>Pratinjau</option><option>Arsip</option>
                    </select>
                </label>
            </div>
            <div class="ks-table-scroll overflow-x-auto" role="region" aria-label="Tabel pengumuman Humas" tabindex="0">
                <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
                    <thead class="bg-slate-50"><tr><th scope="col">Judul</th><th scope="col">Kategori</th><th scope="col">Nomor Surat</th><th scope="col">Status</th><th scope="col">Aksi</th></tr></thead>
                    <tbody data-announcement-rows></tbody>
                </table>
            </div>
            <template data-announcement-actions>
                <div class="hm-row-actions">
                    <button type="button" class="action-button action-button--quiet hm-row-action" data-announcement-edit title="Edit"
                        aria-label="Edit pengumuman">
                        <x-feedback-icon name="pencil" />
                    </button>
                    <button type="button" class="action-button action-button--quiet hm-row-action hm-row-action--delete" data-announcement-delete
                        title="Hapus" aria-label="Hapus pengumuman">
                        <x-feedback-icon name="delete" />
                    </button>
                </div>
            </template>
            <footer class="portal-table-controls" data-announcement-controls hidden>
                <label>Cari pengumuman <input type="search" data-announcement-search></label>
                <div class="portal-table-footer">
                    <span data-announcement-summary aria-live="polite"></span>
                    <nav aria-label="Halaman pengumuman">
                        <button type="button" data-announcement-previous>Sebelumnya</button>
                        <span data-announcement-page></span>
                        <button type="button" data-announcement-next>Berikutnya</button>
                    </nav>
                </div>
            </footer>
            <noscript><p class="p-4">Aktifkan JavaScript untuk mengelola draf pengumuman di browser ini.</p></noscript>
        </section>
    </section>
@endsection

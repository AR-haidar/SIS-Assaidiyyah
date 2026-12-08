@extends('perpustakaan.layout')
@section('title', 'Kategori Buku')
@section('content')
<section class="perpustakaan-list">
    <header class="perpustakaan-list-heading">
        <h1>Kategori Buku</h1>
        <a href="{{ route('pustakawan.kategori-buku.create') }}" class="perpustakaan-list-add action-button action-button--primary">
            <x-perpustakaan.icon name="plus" />Tambah Kategori
        </a>
    </header>

    <section class="perpustakaan-list-stats perpustakaan-category-stats" aria-label="Jumlah kategori aktif">
        <article class="perpustakaan-list-stat">
            <span>Total Kategori Aktif</span>
            <strong>{{ $totalAktif }} <small>Kategori</small></strong>
        </article>
    </section>

    <section class="perpustakaan-list-panel" aria-label="Daftar kategori buku">
        <form id="pencarian-kategori" action="{{ route('pustakawan.kategori-buku.index') }}" method="GET" hidden></form>
        <header class="perpustakaan-list-toolbar perpustakaan-category-toolbar">
            <div class="perpustakaan-category-toolbar-heading">
                <h2>Daftar Kategori</h2>
                <span class="perpustakaan-category-count" data-category-count>{{ $kategoriBuku->total() }} Item</span>
            </div>
            <label class="perpustakaan-list-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input type="search" form="pencarian-kategori" name="q" value="{{ $filter['q'] ?? '' }}" maxlength="100" placeholder="Cari nama kategori..." aria-label="Cari nama kategori">
            </label>
            <label class="perpustakaan-list-select">
                <select name="status" form="pencarian-kategori" aria-label="Status kategori">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(($filter['status'] ?? null) === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filter['status'] ?? null) === 'inactive')>Nonaktif</option>
                </select>
                <x-perpustakaan.icon name="chevron-down" size="14" />
            </label>
            <a href="{{ route('pustakawan.kategori-buku.index') }}" class="perpustakaan-list-filter-action action-button action-button--quiet" data-category-reset>
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                Atur Ulang
            </a>
        </header>
        <div class="contents" data-category-results aria-live="polite">
            @include('perpustakaan.partials.hasil-kategori-buku')
        </div>
    </section>
</section>
@if (session('status'))
    @include('perpustakaan.partials.notifikasi-kategori', ['judul' => 'Berhasil', 'pesan' => session('status')])
@elseif ($errors->has('kategori_buku'))
    @include('perpustakaan.partials.notifikasi-kategori', ['judul' => 'Gagal', 'pesan' => $errors->first('kategori_buku')])
@endif
@endsection

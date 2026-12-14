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
        <form id="pencarian-kategori" action="{{ route('pustakawan.kategori-buku.index') }}" method="GET" class="perpustakaan-list-toolbar perpustakaan-category-toolbar" role="search">
            <div class="perpustakaan-category-toolbar-heading">
                <h2>Daftar Kategori</h2>
                <span class="perpustakaan-category-count" data-category-count>{{ $kategoriBuku->total() }} Item</span>
            </div>
            <x-perpustakaan.search-field :value="$filter['q'] ?? ''" :maxlength="100"
                placeholder="Cari nama kategori..." label="Cari nama kategori" />
            <label class="perpustakaan-list-select">
                <select name="status" aria-label="Status kategori">
                    <option value="">Semua Status</option>
                    <option value="active" @selected(($filter['status'] ?? null) === 'active')>Aktif</option>
                    <option value="inactive" @selected(($filter['status'] ?? null) === 'inactive')>Nonaktif</option>
                </select>
                <x-perpustakaan.icon name="chevron-down" size="14" />
            </label>
            <x-perpustakaan.filter-actions :reset-url="route('pustakawan.kategori-buku.index')" />
        </form>
        <div class="contents" data-category-results aria-live="polite">
            @include('perpustakaan.partials.hasil-kategori-buku')
        </div>
    </section>
</section>
@include('perpustakaan.partials.konfirmasi-hapus-kategori')
@endsection

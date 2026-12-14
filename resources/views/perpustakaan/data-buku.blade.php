@extends('perpustakaan.layout')
@use(App\Enums\StatusPublikasiBuku)
@section('title', 'Data Buku')
@section('content')
<section class="perpustakaan-list">
    <header class="perpustakaan-list-heading">
        <h1>Data Buku</h1>
        <a href="{{ route('pustakawan.data-buku.create') }}" class="perpustakaan-list-add action-button action-button--primary">
            <x-perpustakaan.icon name="plus" />Tambah Buku
        </a>
    </header>


    <section class="perpustakaan-list-stats" aria-label="Ringkasan data buku">
        <article class="perpustakaan-list-stat"><span>Koleksi Terdaftar</span><strong>{{ $totalBuku }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Status Aktif</span><strong>{{ $bukuAktif }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Draft Buku</span><strong>{{ $bukuDraf }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Modul e-Reader</span><strong class="perpustakaan-list-stat-text">Online Ready</strong></article>
    </section>

    <section class="perpustakaan-list-panel" aria-label="Daftar buku digital">
        <form class="perpustakaan-list-toolbar perpustakaan-book-filters" action="{{ route('pustakawan.data-buku.index') }}" method="GET" data-book-search>
            <x-perpustakaan.search-field :value="$filter['q'] ?? ''" :maxlength="\App\Models\Buku::MAKS_JUDUL_KARAKTER"
                placeholder="Cari judul atau penulis buku..." label="Cari judul atau penulis buku" />
            <label class="perpustakaan-list-select">
                <select name="kategori" aria-label="Filter kategori">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriBuku as $kategori)
                        <option value="{{ $kategori->id }}" @selected(($filter['kategori'] ?? null) == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                <x-perpustakaan.icon name="chevron-down" size="14" />
            </label>
            <label class="perpustakaan-list-select">
                <select name="status" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    @foreach (StatusPublikasiBuku::cases() as $status)
                        <option value="{{ $status->value }}" @selected(($filter['status'] ?? null) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
                <x-perpustakaan.icon name="chevron-down" size="14" />
            </label>
            <x-perpustakaan.filter-actions :reset-url="route('pustakawan.data-buku.index')" />
        </form>
        <div class="contents" data-book-results aria-live="polite">
            @include('perpustakaan.partials.hasil-data-buku')
        </div>
    </section>
</section>
@include('perpustakaan.partials.konfirmasi-hapus-buku')
@endsection

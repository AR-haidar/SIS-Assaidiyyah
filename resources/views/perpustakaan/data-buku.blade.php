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

    @if (session('status'))
        <p class="perpustakaan-book-list-status" role="status">{{ session('status') }}</p>
    @endif

    <section class="perpustakaan-list-stats" aria-label="Ringkasan data buku">
        <article class="perpustakaan-list-stat"><span>Koleksi Terdaftar</span><strong>{{ $totalBuku }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Status Aktif</span><strong>{{ $bukuAktif }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Draft Buku</span><strong>{{ $bukuDraf }}</strong></article>
        <article class="perpustakaan-list-stat"><span>Modul e-Reader</span><strong class="perpustakaan-list-stat-text">Online Ready</strong></article>
    </section>

    <section class="perpustakaan-list-panel" aria-label="Daftar buku digital">
        <form class="perpustakaan-list-toolbar perpustakaan-book-filters" action="{{ route('pustakawan.data-buku.index') }}" method="GET" data-book-search>
            <label class="perpustakaan-list-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                <input type="search" name="q" maxlength="{{ \App\Models\Buku::MAKS_JUDUL_KARAKTER }}" value="{{ $filter['q'] ?? '' }}" placeholder="Cari judul atau penulis buku..." aria-label="Cari judul atau penulis buku">
            </label>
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
            <button type="submit" class="perpustakaan-list-filter-action action-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4h16l-6 7v6l-4 3v-9z"/></svg>
                Terapkan Filter
            </button>
            <a href="{{ route('pustakawan.data-buku.index') }}" class="perpustakaan-list-filter-action action-button action-button--quiet">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                Reset
            </a>
        </form>
        <div class="contents" data-book-results aria-live="polite">
            @include('perpustakaan.partials.hasil-data-buku')
        </div>
    </section>
</section>
@endsection

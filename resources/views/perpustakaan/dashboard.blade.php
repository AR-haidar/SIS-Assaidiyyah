@extends('perpustakaan.layout')
@section('title', 'Dashboard Perpustakaan')
@section('content')

@vite('resources/css/perpustakaan-digital.css')

<section class="perpustakaan-dashboard">

    <header class="perpustakaan-dashboard-heading">
        <h1>Dashboard Perpustakaan Digital</h1>
    </header>

    {{-- Ringkasan statistik --}}
    <section class="perpustakaan-summary"
        aria-label="Ringkasan katalog perpustakaan">

        <article class="perpustakaan-summary-card">

            <span>Katalog Koleksi</span>

            <h2>Total Buku</h2>

            <strong class="perpustakaan-summary-total">
                {{ $totalBuku }}
            </strong>

        </article>

        <article class="perpustakaan-summary-card">

            <span>Pustaka</span>

            <h2>Total Kategori</h2>

            <strong class="perpustakaan-summary-total">
                {{ $totalKategori }}
            </strong>

        </article>

        <article class="perpustakaan-summary-card perpustakaan-quick-card">

            <span>Aksi Operasional</span>

            <h2>Tindakan Cepat</h2>

            <p>Perbarui data atau unggah naskah buku</p>

            <a href="{{ route('pustakawan.data-buku.index') }}"
                class="perpustakaan-quick-primary action-button action-button--primary">

                <x-perpustakaan.icon name="books" size="14" />

                Kelola Buku

            </a>

            <a href="{{ route('pustakawan.data-buku.create') }}"
                class="perpustakaan-quick-secondary action-button">

                <x-perpustakaan.icon name="file-plus" size="14" />

                Tambah Buku

            </a>

        </article>

    </section>

    {{-- Layout dashboard satu kolom --}}
    <div class="perpustakaan-dashboard-grid">

        {{-- Pengumuman --}}
        <section class="perpustakaan-dashboard-side"
            aria-label="Informasi pengumuman madrasah">

            @include('perpustakaan.partials.pengumuman')

        </section>

        {{-- Katalog buku --}}
        <div class="perpustakaan-dashboard-main">

            <section class="perpustakaan-collection">

                <header class="perpustakaan-collection-heading">

                    <div>

                        <h2>Manajemen Buku Digital</h2>

                        <p>Ringkasan operasional katalog</p>

                    </div>

                </header>

                <section class="perpustakaan-catalog-card"
                    aria-label="Katalog koleksi siap baca">

                    <form action="{{ route('pustakawan.dashboard') }}"
                        method="GET"
                        class="perpustakaan-catalog-toolbar"
                        role="search"
                        aria-label="Pencarian katalog"
                        data-catalog-search>

                        <h3>Katalog Koleksi Siap Baca</h3>

                        @foreach ($filterPengumuman as $nama => $nilai)

                            @if ($nilai !== null)

                                <input type="hidden"
                                    name="{{ $nama }}"
                                    value="{{ $nilai }}">

                            @endif

                        @endforeach

                        <x-perpustakaan.search-field
                            :value="$kataKunci"
                            :maxlength="\App\Models\Buku::MAKS_JUDUL_KARAKTER"
                            placeholder="Cari judul atau penulis buku..."
                            label="Cari dalam katalog" />

                    </form>

                    <div class="contents"
                        data-catalog-results
                        aria-live="polite">

                        @include('perpustakaan.partials.hasil-katalog')

                    </div>

                </section>

            </section>

        </div>

    </div>

</section>

@endsection
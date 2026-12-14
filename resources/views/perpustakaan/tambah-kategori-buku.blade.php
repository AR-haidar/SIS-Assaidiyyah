@extends('perpustakaan.layout')
@section('title', 'Tambah Kategori Buku')
@section('content')
<section class="perpustakaan-add-category-page">
    <a href="{{ route('pustakawan.kategori-buku.index') }}" class="perpustakaan-category-back"
        data-confirm-dialog="konfirmasi-batal-kategori"><x-perpustakaan.icon name="back" size="15" />Kembali ke Kategori Buku</a>
    <h1>Tambah Kategori Buku</h1>

    <form action="{{ route('pustakawan.kategori-buku.store') }}" method="POST" class="perpustakaan-category-form"
        data-confirm-dialog="konfirmasi-simpan-kategori">
        @csrf
        @include('perpustakaan.partials.form-kategori-buku', ['kategori' => null])
    </form>
</section>
<x-confirmation-dialog
    id="konfirmasi-simpan-kategori"
    title="Simpan kategori buku?"
    message="Periksa nama, deskripsi, dan status kategori sebelum menyimpan."
    confirm-label="Simpan Kategori"
>
    <x-slot name="leadingIcon">
        <x-perpustakaan.icon name="book-open" />
    </x-slot>
</x-confirmation-dialog>
@include('perpustakaan.partials.konfirmasi-batal-kategori')
@endsection

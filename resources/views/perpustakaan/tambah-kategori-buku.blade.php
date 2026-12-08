@extends('perpustakaan.layout')
@section('title', 'Tambah Kategori Buku')
@section('content')
<section class="perpustakaan-add-category-page">
    <a href="{{ route('pustakawan.kategori-buku.index') }}" class="perpustakaan-category-back"><x-perpustakaan.icon name="back" size="15" />Kembali ke Kategori Buku</a>
    <h1>Tambah Kategori Buku</h1>

    @error('simpan')
        <p role="alert">{{ $message }}</p>
    @enderror

    <form action="{{ route('pustakawan.kategori-buku.store') }}" method="POST" class="perpustakaan-category-form">
        @csrf
        @include('perpustakaan.partials.form-kategori-buku', ['kategori' => null])
    </form>
</section>
@endsection

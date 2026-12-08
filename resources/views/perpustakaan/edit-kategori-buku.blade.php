@extends('perpustakaan.layout')
@section('title', 'Edit Kategori Buku')
@section('content')
<section class="perpustakaan-add-category-page">
    <a href="{{ route('pustakawan.kategori-buku.index') }}" class="perpustakaan-category-back"><x-perpustakaan.icon name="back" size="15" />Kembali ke Kategori Buku</a>
    <h1>Edit Kategori Buku</h1>

    <form action="{{ route('pustakawan.kategori-buku.update', $kategori) }}" method="POST"
        class="perpustakaan-category-form" data-confirm-dialog="konfirmasi-edit-kategori">
        @csrf
        @method('PUT')
        @include('perpustakaan.partials.form-kategori-buku')
    </form>
    <form id="hapus-kategori" action="{{ route('pustakawan.kategori-buku.destroy', $kategori) }}" method="POST"
        data-confirm-dialog="konfirmasi-hapus-kategori">
        @csrf
        @method('DELETE')
    </form>
</section>
@if ($errors->any())
    @include('perpustakaan.partials.notifikasi-kategori', [
        'judul' => 'Gagal',
        'pesan' => $errors->first('simpan') ?: 'Kategori buku gagal diperbarui. Periksa kembali isian yang ditandai.',
    ])
@endif
<x-confirmation-dialog
    id="konfirmasi-edit-kategori"
    title="Simpan perubahan kategori?"
    message="Periksa kembali nama, deskripsi, dan status kategori sebelum menyimpan."
    confirm-label="Simpan Perubahan"
    cancel-label="Periksa Kembali"
/>
<x-confirmation-dialog
    id="konfirmasi-hapus-kategori"
    title="Hapus kategori buku?"
    message="Kategori yang masih digunakan oleh buku tidak dapat dihapus."
    confirm-label="Hapus Kategori"
    cancel-label="Batal"
    tone="danger"
/>
@endsection

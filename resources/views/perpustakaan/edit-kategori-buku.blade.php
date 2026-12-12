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
<x-confirmation-dialog
    id="konfirmasi-edit-kategori"
    class="perpustakaan-category-update-dialog"
    title="Simpan perubahan kategori?"
    message="Perubahan nama, deskripsi, dan status kategori akan disimpan di katalog Perpustakaan Digital."
    confirm-label="Perbarui"
>
    <x-slot name="leadingIcon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2v-6"/>
            <path d="M10 16l.7-3.7 7.5-7.5a2.1 2.1 0 0 1 3 3l-7.5 7.5L10 16Z"/>
        </svg>
    </x-slot>
</x-confirmation-dialog>
<x-confirmation-dialog
    id="konfirmasi-hapus-kategori"
    title="Hapus kategori buku?"
    message="Kategori yang masih digunakan oleh buku tidak dapat dihapus."
    confirm-label="Hapus Kategori"
    cancel-label="Batal"
    tone="danger"
    icon="trash"
/>
@endsection

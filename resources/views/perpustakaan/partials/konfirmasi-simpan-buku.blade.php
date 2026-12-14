<x-confirmation-dialog
    :id="$idDialogSimpan"
    title="Simpan Data Buku?"
    message="Informasi buku dan kategori akan diperbarui pada katalog Perpustakaan Digital."
    confirm-label="Simpan Buku"
>
    <x-slot name="leadingIcon"><x-perpustakaan.icon name="book-open" /></x-slot>
</x-confirmation-dialog>
<x-confirmation-dialog
    id="konfirmasi-simpan-draf-buku"
    title="Simpan Sebagai Draf?"
    message="Draf akan tersimpan di Data Buku. Buku dapat ditayangkan setelah status diubah menjadi Aktif."
    confirm-label="Simpan Draf"
>
    <x-slot name="leadingIcon"><x-perpustakaan.icon name="file" /></x-slot>
</x-confirmation-dialog>

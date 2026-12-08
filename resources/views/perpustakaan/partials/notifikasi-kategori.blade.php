<dialog class="confirmation-dialog" data-category-notice
    aria-labelledby="notifikasi-kategori-judul" aria-describedby="notifikasi-kategori-pesan">
    <form method="dialog">
        <h2 id="notifikasi-kategori-judul">{{ $judul }}</h2>
        <p id="notifikasi-kategori-pesan">{{ $pesan }}</p>
        <div class="confirmation-dialog__actions">
            <button type="submit" class="action-button action-button--primary" autofocus>Tutup</button>
        </div>
    </form>
</dialog>
<noscript><p role="{{ $judul === 'Berhasil' ? 'status' : 'alert' }}">{{ $pesan }}</p></noscript>

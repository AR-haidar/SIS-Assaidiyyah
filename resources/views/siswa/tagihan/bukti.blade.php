<div class="tagihan-proof" data-proof>
    <label class="tagihan-drop" data-proof-drop>
        <input type="file" name="bukti_berkas" class="sr-only" required accept="{{ $accept }}"
            aria-describedby="petunjuk-bukti pesan-bukti"
            data-file-max-bytes="{{ 5 * 1024 * 1024 }}"
            data-file-type-message="Pilih file dengan format yang tertera."
            data-file-size-message="Ukuran file maksimal 5 MB.">
        <x-perpustakaan.icon name="file-up" :size="28" />
        <strong>Pilih atau seret file ke sini</strong>
        <span id="petunjuk-bukti">{{ $petunjuk }}</span>
    </label>
    <div data-proof-preview hidden>
        <figure class="tagihan-proof-image" data-proof-image hidden>
            <img alt="Pratinjau bukti pembayaran">
            <figcaption>Siap dikirim</figcaption>
        </figure>
        <div class="tagihan-proof-file">
            <x-landing-icon name="document" :size="18" />
            <div>
                <strong data-proof-name></strong>
                <small data-proof-size></small>
            </div>
        </div>
        <div class="tagihan-proof-actions">
            <button type="button" class="tagihan-button" data-proof-replace>Ganti File</button>
            <button type="button" class="tagihan-button tagihan-danger" data-proof-remove><x-perpustakaan.icon name="trash" /> Hapus File</button>
        </div>
    </div>
    <p id="pesan-bukti" class="tagihan-danger" data-proof-error role="alert" hidden></p>
</div>

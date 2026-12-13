<div class="tagihan-proof" data-proof>
    <label class="tagihan-drop" data-proof-drop>
        <input type="file" class="sr-only" required accept="{{ $accept }}"
            aria-describedby="bukti-format-{{ $metode }} bukti-error-{{ $metode }}"
            data-validation-error="bukti-error-{{ $metode }}"
            data-file-max-bytes="{{ 5 * 1024 * 1024 }}"
            data-file-type-message="Pilih file dengan format yang tertera."
            data-file-size-message="Ukuran file maksimal 5 MB.">
        <x-perpustakaan.icon name="file-up" :size="28" />
        <strong>{{ $pilih }}</strong>
        <span id="bukti-format-{{ $metode }}">{{ $format }} (maks. 5 MB)</span>
        <span data-proof-invalid-name hidden></span>
    </label>
    <div data-proof-preview hidden>
        <figure class="tagihan-proof-image" data-proof-image hidden>
            <img alt="Pratinjau bukti pembayaran">
            <figcaption>Siap dikirim</figcaption>
        </figure>
        <p class="tagihan-proof-file"><x-perpustakaan.icon name="file-up" /> <span data-proof-name></span></p>
        <div class="tagihan-proof-actions">
            <button type="button" class="tagihan-button" data-proof-replace>Ganti File</button>
            <button type="button" class="tagihan-button tagihan-danger" data-proof-remove><x-perpustakaan.icon name="trash" /> Hapus File</button>
        </div>
    </div>
    <p id="bukti-error-{{ $metode }}" class="tagihan-danger" data-proof-error role="alert" hidden></p>
</div>

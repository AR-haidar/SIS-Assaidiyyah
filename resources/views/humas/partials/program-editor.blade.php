@php
    $programModel = $programEdit ?? ($program ?? null);
    $isEdit = $programModel !== null && ($programModel->exists ?? true);
    $urlIndex = \Illuminate\Support\Facades\Route::has('humas.program.index')
        ? route('humas.program.index')
        : url('/humas/program');
    $formAction = $isEdit
        ? (\Illuminate\Support\Facades\Route::has('humas.program.update')
            ? route('humas.program.update', $programModel)
            : url('/humas/program/' . $programModel->id))
        : (\Illuminate\Support\Facades\Route::has('humas.program.store')
            ? route('humas.program.store')
            : url('/humas/program'));
    $aktifVal = (string) old('aktif', $programModel ? ($programModel->aktif ?? true ? '1' : '0') : '1');

    $berkasFoto = null;
    $fotoTersimpanUrl = null;
    if ($isEdit && !empty($programModel->foto_berkas_id)) {
        $berkasFoto = \App\Models\Berkas::query()->find($programModel->foto_berkas_id);
        if ($berkasFoto && $berkasFoto->tersediaDiPenyimpanan()) {
            $fotoTersimpanUrl =
                $berkasFoto->urlPublik() ??
                (\Illuminate\Support\Facades\Route::has('publik.foto')
                    ? route('publik.foto', ['program', $programModel->id])
                    : null);
        }
    }
@endphp
<section class="hm-program-editor" id="program-editor" aria-labelledby="program-editor-title">
    <header class="hm-editor-heading">
        <span><x-feedback-icon name="draft" /></span>
        <div>
            <h2 id="program-editor-title">
                {{ $isEdit ? 'Edit Program & Ekstrakurikuler' : 'Formulir Program & Ekstrakurikuler' }}</h2>
            <p>Lengkapi informasi program untuk ditampilkan di halaman publik madrasah.</p>
        </div>
    </header>
    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="hm-editor-grid">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="aktif" id="prog-aktif-input" value="{{ $aktifVal }}">

        <div class="hm-col-main">
            <label class="hm-field">
                <span>Nama Program / Kegiatan <b>*</b></span>
                <input type="text" name="nama" required maxlength="150"
                    value="{{ old('nama', $programModel->nama ?? '') }}"
                    placeholder="Contoh: Tahfidz Al-Qur'an atau Pramuka">
            </label>

            <label class="hm-field">
                <span class="hm-label-row">
                    <span>Deskripsi Singkat <b>*</b></span>
                    <small><span
                            id="prog-desc-count">{{ mb_strlen((string) old('deskripsi', $programModel->deskripsi ?? '')) }}</span>
                        / 500 Karakter</small>
                </span>
                <textarea name="deskripsi" id="prog-deskripsi" rows="4" required maxlength="500"
                    placeholder="Tuliskan ringkasan kegiatan dan manfaat program...">{{ old('deskripsi', $programModel->deskripsi ?? '') }}</textarea>
            </label>
        </div>

        <div class="hm-col-side">
            <label class="hm-field">
                <span>Urutan Tampil</span>
                <input type="number" name="urutan" min="1"
                    value="{{ old('urutan', $programModel->urutan ?? 1) }}">
            </label>

            <label class="hm-field">
                <span>Foto Thumbnail Program</span>
                <span class="hm-upload-box">
                    <img id="prog-preview" @if ($fotoTersimpanUrl) src="{{ $fotoTersimpanUrl }}" @endif
                        data-existing-src="{{ $fotoTersimpanUrl ?? '' }}"
                        @if (!$fotoTersimpanUrl) hidden @endif alt="Pratinjau thumbnail program">
                    <span class="hm-thumb-caption" id="prog-thumb-caption"
                        data-existing-label="{{ $berkasFoto?->nama_asli ? 'Foto saat ini: ' . $berkasFoto->nama_asli : '' }}"
                        @if (!$fotoTersimpanUrl) hidden @endif>
                        {{ $berkasFoto?->nama_asli ? 'Foto saat ini: ' . $berkasFoto->nama_asli : 'Foto tersimpan' }}
                    </span>
                    <span>
                        <strong>{{ $fotoTersimpanUrl ? 'Klik untuk mengganti foto thumbnail' : 'Klik untuk memilih foto' }}</strong><br>
                        <small>JPG, PNG, WebP &bull; Maks. 5MB</small>
                    </span>
                    <input type="file" name="foto" id="prog-foto" accept="image/png,image/jpeg,image/webp"
                        data-max-size-mb="5">
                </span>
                <small id="prog-foto-error" role="alert" style="color:#b91c1c;" hidden></small>
            </label>

            <fieldset class="hm-visibility">
                <legend>Status Visibilitas</legend>
                <label>
                    <input type="radio" name="prog_visibilitas" value="1" @checked($aktifVal === '1')>
                    <span>Published (Tampil di Landing Page)</span>
                </label>
                <label>
                    <input type="radio" name="prog_visibilitas" value="0" @checked($aktifVal === '0')>
                    <span>Draft (Disembunyikan)</span>
                </label>
            </fieldset>
        </div>

        <div class="hm-form-footer" style="grid-column:1/-1;">
            <a href="{{ $urlIndex }}" class="action-button">Batal</a>
            <button type="submit" class="action-button" id="btn-prog-draft" data-confirm-action="draft">Simpan
                Draft</button>
            <button type="submit" class="action-button action-button--primary" id="btn-prog-publish"
                data-confirm-action="publish">
                {{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan' }}
            </button>
        </div>
    </form>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if ($isEdit || $errors->any())
            document.getElementById('program-editor')?.scrollIntoView({
                block: 'start'
            });
        @endif

        const descEl = document.getElementById('prog-deskripsi');
        const countEl = document.getElementById('prog-desc-count');
        const aktifInput = document.getElementById('prog-aktif-input');
        const radios = document.querySelectorAll('input[name="prog_visibilitas"]');
        const btnDraft = document.getElementById('btn-prog-draft');
        const btnPublish = document.getElementById('btn-prog-publish');
        const fileInput = document.getElementById('prog-foto');
        const previewImg = document.getElementById('prog-preview');
        const thumbCaption = document.getElementById('prog-thumb-caption');
        const fotoError = document.getElementById('prog-foto-error');
        const maxBytes = 5 * 1024 * 1024;

        if (descEl && countEl) {
            descEl.addEventListener('input', function() {
                countEl.textContent = String(this.value.length);
            });
        }

        radios.forEach(function(radio) {
            radio.addEventListener('change', function() {
                if (this.checked && aktifInput) {
                    aktifInput.value = this.value;
                }
            });
        });

        if (btnDraft && aktifInput) {
            btnDraft.addEventListener('click', function() {
                aktifInput.value = '0';
            });
        }

        if (btnPublish && aktifInput) {
            btnPublish.addEventListener('click', function() {
                aktifInput.value = '1';
            });
        }

        let previewUrl = null;

        function resetToExistingPhoto() {
            const existingSrc = previewImg ? (previewImg.getAttribute('data-existing-src') || '') : '';
            const existingLabel = thumbCaption ? (thumbCaption.getAttribute('data-existing-label') || '') : '';

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (previewImg) {
                if (existingSrc) {
                    previewImg.src = existingSrc;
                    previewImg.hidden = false;
                } else {
                    previewImg.removeAttribute('src');
                    previewImg.hidden = true;
                }
            }

            if (thumbCaption) {
                if (existingSrc) {
                    thumbCaption.textContent = existingLabel || 'Foto tersimpan';
                    thumbCaption.hidden = false;
                } else {
                    thumbCaption.hidden = true;
                }
            }
        }

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                const file = this.files && this.files[0] ? this.files[0] : null;

                if (fotoError) {
                    fotoError.textContent = '';
                    fotoError.hidden = true;
                }

                if (file && file.size > maxBytes) {
                    this.value = '';
                    resetToExistingPhoto();
                    if (fotoError) {
                        fotoError.textContent = 'Ukuran file maksimal 5 MB.';
                        fotoError.hidden = false;
                    }
                    return;
                }

                if (previewUrl) {
                    URL.revokeObjectURL(previewUrl);
                    previewUrl = null;
                }

                if (file && previewImg) {
                    previewUrl = URL.createObjectURL(file);
                    previewImg.src = previewUrl;
                    previewImg.hidden = false;
                    if (thumbCaption) {
                        thumbCaption.textContent = 'Pratinjau foto baru: ' + file.name;
                        thumbCaption.hidden = false;
                    }
                } else {
                    resetToExistingPhoto();
                }
            });
        }
    });
</script>

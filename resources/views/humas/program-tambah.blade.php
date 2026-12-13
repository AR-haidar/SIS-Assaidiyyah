@extends('humas.layout')
@section('title', isset($programEdit) && $programEdit ? 'Edit Program' : 'Tambah Program')
@section('content')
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
            if ($berkasFoto && !empty($berkasFoto->path)) {
                $cleanPath = ltrim((string) $berkasFoto->path, '/');
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
                    $fotoTersimpanUrl = '/storage/' . $cleanPath;
                }
            }
        }
    @endphp

    <style>
        .hm-prog-form-page {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            max-width: none;
        }

        .hm-prog-form-page .hm-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-prog-form-page a.hm-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-prog-form-page h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-prog-form-page .hm-intro {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-prog-form-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-prog-form-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-prog-form-page .hm-card {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(300px, 1fr);
            gap: 20px;
            align-items: start;
            width: 100%;
            box-sizing: border-box;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-prog-form-page .hm-col-main,
        .hm-prog-form-page .hm-col-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .hm-prog-form-page label.hm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-prog-form-page .hm-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .hm-prog-form-page label.hm-field b {
            color: #dc2626;
        }

        .hm-prog-form-page label.hm-field small {
            font-size: 11.5px;
            font-weight: 500;
            color: #64748b;
        }

        .hm-prog-form-page input[type="text"],
        .hm-prog-form-page input[type="number"],
        .hm-prog-form-page textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 400;
            color: #0f172a;
        }

        .hm-prog-form-page textarea {
            resize: vertical;
        }

        .hm-prog-form-page .hm-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            cursor: pointer;
        }

        .hm-prog-form-page .hm-upload-box img {
            width: 100%;
            max-width: 240px;
            aspect-ratio: 4 / 3;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }

        .hm-prog-form-page .hm-thumb-caption {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #e2e8f0;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
        }

        .hm-prog-form-page fieldset.hm-visibility {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 0;
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
        }

        .hm-prog-form-page fieldset.hm-visibility legend {
            padding: 0 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-prog-form-page fieldset.hm-visibility label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #0f172a;
            cursor: pointer;
        }

        .hm-prog-form-page .hm-form-footer {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }

        .hm-prog-form-page a.hm-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-prog-form-page button.hm-btn-draft {
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #93c5fd !important;
            border-radius: 10px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-prog-form-page button.hm-btn-publish {
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #1d4ed8 !important;
            border-radius: 10px;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @media (max-width: 900px) {
            .hm-prog-form-page .hm-card {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-prog-form-page">
        <div class="hm-header-row">
            <div>
                <h1>{{ $isEdit ? 'Edit Program & Ekstrakurikuler' : 'Tambah Program & Ekstrakurikuler' }}</h1>
                <p class="hm-intro">Atur informasi program unggulan atau ekstrakurikuler untuk ditampilkan pada landing page
                    madrasah.</p>
            </div>
            <a href="{{ $urlIndex }}" class="hm-back-link">&larr; Kembali ke Daftar Program</a>
        </div>

        @if ($errors->any())
            <div role="alert" class="hm-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="hm-card">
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
                    <input type="number" name="urutan" min="0"
                        value="{{ old('urutan', $programModel->urutan ?? 1) }}">
                </label>

                <label class="hm-field">
                    <span>Foto Thumbnail Program</span>
                    <span class="hm-upload-box">
                        <img id="prog-preview" src="{{ $fotoTersimpanUrl ?? '' }}"
                            data-existing-src="{{ $fotoTersimpanUrl ?? '' }}"
                            @if (!$fotoTersimpanUrl) hidden @endif alt="Pratinjau thumbnail program">
                        <span class="hm-thumb-caption" id="prog-thumb-caption"
                            data-existing-label="{{ $berkasFoto?->nama_asli ? 'Foto saat ini: ' . $berkasFoto->nama_asli : '' }}"
                            @if (!$fotoTersimpanUrl) hidden @endif>
                            {{ $berkasFoto?->nama_asli ? 'Foto saat ini: ' . $berkasFoto->nama_asli : 'Foto tersimpan' }}
                        </span>
                        <span>
                            <strong>{{ $fotoTersimpanUrl ? 'Klik untuk mengganti foto thumbnail' : 'Klik untuk memilih foto' }}</strong><br>
                            <small>JPG, PNG, WebP &bull; Maks. 2MB</small>
                        </span>
                        <input type="file" name="foto" id="prog-foto" accept="image/png,image/jpeg,image/webp">
                    </span>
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

            <div class="hm-form-footer">
                <a href="{{ $urlIndex }}" class="hm-btn-cancel">Batal</a>
                <button type="submit" class="hm-btn-draft" id="btn-prog-draft" data-confirm-action="draft">Simpan Draft</button>
                <button type="submit" class="hm-btn-publish" id="btn-prog-publish" data-confirm-action="publish">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan' }}
                </button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const descEl = document.getElementById('prog-deskripsi');
            const countEl = document.getElementById('prog-desc-count');
            const aktifInput = document.getElementById('prog-aktif-input');
            const radios = document.querySelectorAll('input[name="prog_visibilitas"]');
            const btnDraft = document.getElementById('btn-prog-draft');
            const btnPublish = document.getElementById('btn-prog-publish');
            const fileInput = document.getElementById('prog-foto');
            const previewImg = document.getElementById('prog-preview');
            const thumbCaption = document.getElementById('prog-thumb-caption');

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

            if (fileInput && previewImg) {
                fileInput.addEventListener('change', function() {
                    const file = this.files && this.files[0] ? this.files[0] : null;
                    const existingSrc = previewImg.getAttribute('data-existing-src') || '';
                    const existingLabel = thumbCaption ? (thumbCaption.getAttribute(
                        'data-existing-label') || '') : '';

                    if (file) {
                        previewImg.src = URL.createObjectURL(file);
                        previewImg.hidden = false;
                        if (thumbCaption) {
                            thumbCaption.textContent = 'Pratinjau foto baru: ' + file.name;
                            thumbCaption.hidden = false;
                        }
                    } else if (existingSrc) {
                        previewImg.src = existingSrc;
                        previewImg.hidden = false;
                        if (thumbCaption) {
                            thumbCaption.textContent = existingLabel || 'Foto tersimpan';
                            thumbCaption.hidden = false;
                        }
                    } else {
                        previewImg.removeAttribute('src');
                        previewImg.hidden = true;
                        if (thumbCaption) {
                            thumbCaption.hidden = true;
                        }
                    }
                });
            }
        });
    </script>
@endsection

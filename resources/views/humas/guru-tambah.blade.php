@extends('humas.layout')
@section('title', isset($profil) || isset($profilEdit) ? 'Edit Sorotan Profil Guru' : 'Tambah Sorotan Profil Guru')
@section('content')
    @php
        $profilModel = $profil ?? ($profilEdit ?? null);
        $isEdit = $profilModel !== null && ($profilModel->exists ?? true);
        $daftarPegawai = $daftarPegawai ?? collect();
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.guru.index')
            ? route('humas.guru.index')
            : url('/humas/guru');
        $formAction = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('humas.guru.update')
                ? route('humas.guru.update', $profilModel)
                : url('/humas/guru/' . $profilModel->id))
            : (\Illuminate\Support\Facades\Route::has('humas.guru.store')
                ? route('humas.guru.store')
                : url('/humas/guru'));
        $aktifVal = (string) old(
            'aktif',
            $profilModel ? ($profilModel->aktif ?? ($profilModel->tampil ?? true) ? '1' : '0') : '1',
        );
    @endphp

    <style>
        .hm-guru-form-page {
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            max-width: none;
        }

        .hm-guru-form-page .hm-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
        }

        .hm-guru-form-page a.hm-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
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

        .hm-guru-form-page a.hm-back-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .hm-guru-form-page h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-guru-form-page .hm-intro {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-guru-form-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-guru-form-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-guru-form-page .hm-card {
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

        .hm-guru-form-page .hm-notice,
        .hm-guru-form-page .hm-form-footer {
            grid-column: 1 / -1;
        }

        .hm-guru-form-page .hm-col-main,
        .hm-guru-form-page .hm-col-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-width: 0;
        }

        .hm-guru-form-page .hm-notice {
            padding: 12px 14px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 12.5px;
            line-height: 1.5;
        }

        .hm-guru-form-page label.hm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-guru-form-page .hm-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .hm-guru-form-page label.hm-field b {
            color: #dc2626;
        }

        .hm-guru-form-page label.hm-field small {
            font-size: 11.5px;
            font-weight: 500;
            color: #64748b;
        }

        .hm-guru-form-page input[type="text"],
        .hm-guru-form-page input[type="number"],
        .hm-guru-form-page select,
        .hm-guru-form-page textarea {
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

        .hm-guru-form-page textarea {
            resize: vertical;
        }

        .hm-guru-form-page .hm-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 18px 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .hm-guru-form-page .hm-upload-box.is-dragover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .hm-guru-form-page .hm-upload-box img {
            max-width: 120px;
            max-height: 120px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }

        .hm-guru-form-page .hm-upload-copy {
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-weight: 500;
            color: #334155;
        }

        .hm-guru-form-page .hm-upload-actions {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .hm-guru-form-page button.hm-btn-pick {
            min-height: 34px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff !important;
            color: #1e293b !important;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-guru-form-page .hm-file-name {
            font-size: 12px;
            font-weight: 500;
            color: #64748b;
        }

        .hm-guru-form-page fieldset.hm-visibility {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin: 0;
            padding: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
        }

        .hm-guru-form-page fieldset.hm-visibility legend {
            padding: 0 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-guru-form-page fieldset.hm-visibility label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #0f172a;
            cursor: pointer;
        }

        .hm-guru-form-page .hm-form-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }

        .hm-guru-form-page a.hm-btn-cancel {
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

        .hm-guru-form-page button.hm-btn-draft {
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

        .hm-guru-form-page button.hm-btn-publish {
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

        .hm-guru-form-page button.hm-btn-publish:hover {
            background: #1d4ed8 !important;
        }

        @media (max-width: 900px) {
            .hm-guru-form-page .hm-card {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-guru-form-page">
        <div class="hm-header-row">
            <div>
                <h1>{{ $isEdit ? 'Edit Sorotan Profil Guru' : 'Tambah Sorotan Profil Guru' }}</h1>
                <p class="hm-intro">Tambahkan dan atur tampilan kartu profil tenaga pendidik untuk ditampilkan pada bagian
                    Dewan Guru di Landing Page.</p>
            </div>
            <a class="hm-back-link" href="{{ $urlIndex }}">&larr; Kembali ke Profil Guru</a>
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

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="hm-card"
            data-teacher-create-form>
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="aktif" id="guru-aktif-input" value="{{ $aktifVal }}">

            <div class="hm-notice">
                &#9432; <span>Humas hanya mengatur penyajian kartu profil di Landing Page. Data induk kepegawaian &amp;
                    NUPTK
                    tetap dikelola oleh Operator Madrasah.</span>
            </div>

            <div class="hm-col-main">
                @if ($daftarPegawai->isNotEmpty())
                    <label class="hm-field">
                        <span class="hm-label-row">
                            <span>Referensi Data Pegawai</span>
                            <small>Opsional &bull; Belum terdaftar di sorotan</small>
                        </span>
                        <select name="pegawai_id" id="guru-pegawai-select">
                            <option value="">— Pilih Pegawai Belum Terdaftar (Opsional) —</option>
                            @foreach ($daftarPegawai as $peg)
                                <option value="{{ $peg->id }}" data-nama="{{ $peg->nama_lengkap }}"
                                    @selected((string) old('pegawai_id', $profilModel->pegawai_id ?? '') === (string) $peg->id)>
                                    {{ $peg->nama_lengkap }} {{ $peg->nip ? '(' . $peg->nip . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                @endif

                <label class="hm-field">
                    <span>Nama Lengkap &amp; Gelar <b>*</b></span>
                    <input type="text" name="nama_tampil" id="guru-nama-tampil" required maxlength="150"
                        value="{{ old('nama_tampil', $profilModel->nama_tampil ?? '') }}"
                        placeholder="Nama guru beserta gelar">
                </label>

                <label class="hm-field">
                    <span>Jabatan / Bidang Mengajar <b>*</b></span>
                    <input type="text" name="jabatan_tampil" required maxlength="150"
                        value="{{ old('jabatan_tampil', $profilModel->jabatan_tampil ?? '') }}"
                        placeholder="Contoh: Guru Al-Qur'an Hadits &amp; Fiqih atau Wali Kelas IV-A">
                </label>

                <label class="hm-field">
                    <span class="hm-label-row">
                        <span>Deskripsi Singkat / Kutipan Motivasi <b>*</b></span>
                        <small><span data-teacher-description-count>0</span> / 500 Karakter</small>
                    </span>
                    <textarea id="guru-bio-singkat" name="bio_singkat" required maxlength="500" rows="4"
                        placeholder="Tuliskan kutipan inspiratif atau fokus pengajaran pendidik...">{{ old('bio_singkat', $profilModel->bio_singkat ?? '') }}</textarea>
                </label>
            </div>

            <div class="hm-col-side">
                <label class="hm-field">
                    <span>Urutan Tampil</span>
                    <input type="number" name="urutan" min="1"
                        value="{{ old('urutan', $profilModel->urutan ?? 1) }}">
                </label>

                <label class="hm-field">
                    <span>Foto Profil untuk Landing Page</span>
                    <span class="hm-upload-box" data-teacher-upload>
                        <img data-teacher-create-preview hidden alt="Pratinjau foto profil">
                        <span class="hm-upload-copy" data-teacher-upload-copy>
                            <strong>Seret &amp; lepas foto ke area ini, atau klik tombol di bawah</strong>
                            <small>Format JPG, PNG, WebP &bull; Maksimal 2MB</small>
                        </span>
                        <span class="hm-upload-actions">
                            <button type="button" class="hm-btn-pick" data-teacher-pick>Choose File</button>
                            <span class="hm-file-name" data-teacher-file-name>
                                {{ $isEdit && !empty($profilModel->foto_berkas_id) ? 'Foto tersimpan (Berkas #' . $profilModel->foto_berkas_id . ')' : 'No file chosen' }}
                            </span>
                        </span>
                        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                            data-teacher-create-photo aria-label="Pilih foto profil" style="display:none;">
                    </span>
                </label>

                <fieldset class="hm-visibility">
                    <legend>Status Visibilitas</legend>
                    <label>
                        <input type="radio" name="visibilitas_pilihan" value="1" @checked($aktifVal === '1')>
                        <span>Tampilkan di Landing Page (Published)</span>
                    </label>
                    <label>
                        <input type="radio" name="visibilitas_pilihan" value="0" @checked($aktifVal === '0')>
                        <span>Simpan sebagai Draf (Disembunyikan)</span>
                    </label>
                </fieldset>
            </div>

            <div class="hm-form-footer">
                <a href="{{ $urlIndex }}" class="hm-btn-cancel">Batal</a>
                <button type="submit" class="hm-btn-draft" id="btn-guru-save-draft" data-confirm-action="draft">Simpan Draft</button>
                <button type="submit" class="hm-btn-publish" id="btn-guru-save-publish" data-confirm-action="publish">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan Sorotan' }}
                </button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('[data-teacher-create-form]');
            const pegawaiSelect = document.getElementById('guru-pegawai-select');
            const namaTampilInput = document.getElementById('guru-nama-tampil');
            const aktifInput = document.getElementById('guru-aktif-input');
            const radios = document.querySelectorAll('input[name="visibilitas_pilihan"]');
            const btnDraft = document.getElementById('btn-guru-save-draft');
            const btnPublish = document.getElementById('btn-guru-save-publish');
            const bioTextarea = document.getElementById('guru-bio-singkat');
            const bioCount = document.querySelector('[data-teacher-description-count]');
            const uploadBox = document.querySelector('[data-teacher-upload]');
            const pickBtn = document.querySelector('[data-teacher-pick]');
            const fileInput = document.querySelector('[data-teacher-create-photo]');
            const fileNameEl = document.querySelector('[data-teacher-file-name]');
            const previewImg = document.querySelector('[data-teacher-create-preview]');

            if (pegawaiSelect && namaTampilInput) {
                pegawaiSelect.addEventListener('change', function() {
                    const selected = this.options[this.selectedIndex];
                    const nama = selected ? selected.getAttribute('data-nama') : '';
                    if (nama && namaTampilInput.value.trim() === '') {
                        namaTampilInput.value = nama;
                    }
                });
            }

            function updateCharCount() {
                if (bioTextarea && bioCount) {
                    bioCount.textContent = String(bioTextarea.value.length);
                }
            }

            if (bioTextarea) {
                bioTextarea.addEventListener('input', updateCharCount);
                updateCharCount();
            }

            radios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    if (this.checked && aktifInput) {
                        aktifInput.value = this.value;
                    }
                });
            });

            if (btnDraft && aktifInput && form) {
                btnDraft.addEventListener('click', function() {
                    aktifInput.value = '0';
                    const draftRadio = form.querySelector('input[name="visibilitas_pilihan"][value="0"]');
                    if (draftRadio) {
                        draftRadio.checked = true;
                    }
                });
            }

            if (btnPublish && aktifInput && form) {
                btnPublish.addEventListener('click', function() {
                    aktifInput.value = '1';
                    const pubRadio = form.querySelector('input[name="visibilitas_pilihan"][value="1"]');
                    if (pubRadio) {
                        pubRadio.checked = true;
                    }
                });
            }

            function applyFilePreview(file) {
                if (fileNameEl) {
                    fileNameEl.textContent = file ? file.name : 'No file chosen';
                }
                if (previewImg) {
                    if (file) {
                        previewImg.src = URL.createObjectURL(file);
                        previewImg.hidden = false;
                    } else {
                        previewImg.removeAttribute('src');
                        previewImg.hidden = true;
                    }
                }
            }

            if (pickBtn && fileInput) {
                pickBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    fileInput.click();
                });
            }

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    const file = this.files && this.files[0] ? this.files[0] : null;
                    applyFilePreview(file);
                });
            }

            if (uploadBox && fileInput) {
                ['dragenter', 'dragover'].forEach(function(evtName) {
                    uploadBox.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        uploadBox.classList.add('is-dragover');
                    });
                });

                ['dragleave', 'drop'].forEach(function(evtName) {
                    uploadBox.addEventListener(evtName, function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        uploadBox.classList.remove('is-dragover');
                    });
                });

                uploadBox.addEventListener('drop', function(e) {
                    const files = e.dataTransfer ? e.dataTransfer.files : null;
                    if (files && files.length > 0) {
                        fileInput.files = files;
                        applyFilePreview(files[0]);
                    }
                });
            }
        });
    </script>
@endsection

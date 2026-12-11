@extends('humas.layout')
@section('title', isset($prestasiEdit) && $prestasiEdit ? 'Edit Prestasi Siswa' : 'Tambah Prestasi Siswa')
@section('content')
    @php
        $prestasiEdit = $prestasiEdit ?? null;
        $isEdit = $prestasiEdit !== null && ($prestasiEdit->exists ?? false);
        $urlIndex = \Illuminate\Support\Facades\Route::has('humas.prestasi.index')
            ? route('humas.prestasi.index')
            : url('/humas/prestasi');
        $formAction = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('humas.prestasi.update')
                ? route('humas.prestasi.update', $prestasiEdit)
                : url('/humas/prestasi/' . $prestasiEdit->id))
            : (\Illuminate\Support\Facades\Route::has('humas.prestasi.store')
                ? route('humas.prestasi.store')
                : url('/humas/prestasi'));

        $katVal = old('kategori', $prestasiEdit->kategori ?? 'Keagamaan');
        $tingkatVal = old('tingkat', $prestasiEdit->tingkat ?? 'Kecamatan');
        $defaultStatus = $isEdit ? ($prestasiEdit->aktif ? '1' : '0') : '1';
        $aktifVal = (string) old('aktif', $defaultStatus);
    @endphp

    <style>
        .hm-prestasi-form-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-prestasi-form-page .hm-form-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-prestasi-form-page .hm-form-top h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-prestasi-form-page .hm-form-top p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-prestasi-form-page .hm-btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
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

        .hm-prestasi-form-page .hm-btn-back:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .hm-prestasi-form-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-prestasi-form-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-prestasi-form-page .hm-split-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(280px, 1fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .hm-prestasi-form-page .hm-card {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-prestasi-form-page .hm-side-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-prestasi-form-page .hm-side-head {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hm-prestasi-form-page .hm-side-icon {
            display: inline-grid;
            place-items: center;
            width: 34px;
            height: 34px;
            min-width: 34px;
            min-height: 34px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            flex-shrink: 0;
        }

        .hm-prestasi-form-page .hm-side-icon svg {
            width: 17px;
            height: 17px;
        }

        .hm-prestasi-form-page .hm-side-card h2 {
            margin: 0;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-prestasi-form-page .hm-side-list {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.5;
        }

        .hm-prestasi-form-page .hm-side-note {
            padding: 12px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12px;
            color: #475569;
            line-height: 1.5;
        }

        .hm-prestasi-form-page .hm-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .hm-prestasi-form-page .hm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 0;
            padding: 0;
            border: 0;
            min-width: 0;
        }

        .hm-prestasi-form-page .hm-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-prestasi-form-page .hm-req {
            color: #dc2626;
            font-weight: 700;
        }

        .hm-prestasi-form-page .hm-hint {
            font-size: 11.5px;
            font-weight: 500;
            color: #64748b;
        }

        .hm-prestasi-form-page input[type="text"],
        .hm-prestasi-form-page input[type="number"],
        .hm-prestasi-form-page input[type="date"],
        .hm-prestasi-form-page select,
        .hm-prestasi-form-page textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            color: #0f172a;
        }

        .hm-prestasi-form-page textarea {
            min-height: 96px;
            resize: vertical;
        }

        .hm-prestasi-form-page .hm-upload-box {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 18px 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            cursor: pointer;
        }

        .hm-prestasi-form-page .hm-upload-box:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .hm-prestasi-form-page .hm-upload-box svg {
            width: 22px;
            height: 22px;
            color: #2563eb;
            flex-shrink: 0;
        }

        .hm-prestasi-form-page .hm-upload-box input[type="file"] {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .hm-prestasi-form-page .hm-status-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 10px;
        }

        .hm-prestasi-form-page .hm-radio-tile {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            cursor: pointer;
        }

        .hm-prestasi-form-page .hm-radio-tile input {
            margin-top: 2px;
            accent-color: #2563eb;
        }

        .hm-prestasi-form-page .hm-radio-tile strong {
            display: block;
            font-size: 13px;
            color: #0f172a;
        }

        .hm-prestasi-form-page .hm-radio-tile small {
            display: block;
            font-size: 11.5px;
            color: #64748b;
        }

        .hm-prestasi-form-page .hm-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
        }

        .hm-prestasi-form-page .hm-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-prestasi-form-page .hm-btn-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #93c5fd;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-prestasi-form-page .hm-btn-publish {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 18px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-prestasi-form-page .hm-btn-publish svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        .hm-prestasi-form-page .hm-btn-publish:hover {
            background: #1d4ed8;
        }

        @media (max-width: 960px) {
            .hm-prestasi-form-page .hm-split-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .hm-prestasi-form-page .hm-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-prestasi-form-page">
        <header class="hm-form-top">
            <div>
                <h1>{{ $isEdit ? 'Edit Prestasi Siswa' : 'Tambah Prestasi Siswa' }}</h1>
                <p>Formulir publikasi katalog capaian kejuaraan ke Landing Page madrasah.</p>
            </div>
            <a href="{{ $urlIndex }}" class="hm-btn-back">&larr; Kembali ke Daftar</a>
        </header>

        @if ($errors->any())
            <div role="alert" class="hm-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="hm-split-grid">
            <form id="form-prestasi-simpan" method="POST" action="{{ $formAction }}" enctype="multipart/form-data"
                class="hm-card">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif
                <input type="hidden" name="aktif" id="prestasi-aktif-input" value="{{ $aktifVal }}">

                <div class="hm-field">
                    <label for="prestasi-judul" class="hm-label">
                        <span>Nama Prestasi / Kejuaraan <span class="hm-req">*</span></span>
                        <span class="hm-hint">Maks. 200 karakter</span>
                    </label>
                    <input id="prestasi-judul" name="judul" type="text" required maxlength="200"
                        value="{{ old('judul', $prestasiEdit->judul ?? '') }}"
                        placeholder="Contoh: Juara 1 Kaligrafi Kontemporer Putra">
                </div>

                <div class="hm-row-2">
                    <div class="hm-field">
                        <label for="prestasi-kategori" class="hm-label">
                            <span>Kategori Prestasi <span class="hm-req">*</span></span>
                        </label>
                        <select id="prestasi-kategori" name="kategori" required>
                            <option value="Keagamaan" @selected($katVal === 'Keagamaan')>Keagamaan</option>
                            <option value="Akademik" @selected($katVal === 'Akademik')>Akademik</option>
                            <option value="Olahraga & Seni" @selected($katVal === 'Olahraga & Seni')>Olahraga &amp; Seni</option>
                        </select>
                    </div>

                    <div class="hm-field">
                        <label for="prestasi-tingkat" class="hm-label">
                            <span>Tingkat Kejuaraan <span class="hm-req">*</span></span>
                        </label>
                        <select id="prestasi-tingkat" name="tingkat" required>
                            <option value="Kecamatan" @selected($tingkatVal === 'Kecamatan')>Kecamatan</option>
                            <option value="Kabupaten" @selected($tingkatVal === 'Kabupaten')>Kabupaten</option>
                            <option value="Provinsi" @selected($tingkatVal === 'Provinsi')>Provinsi</option>
                            <option value="Nasional" @selected($tingkatVal === 'Nasional')>Nasional</option>
                        </select>
                    </div>
                </div>

                <div class="hm-row-2">
                    <div class="hm-field">
                        <label for="prestasi-tahun" class="hm-label">
                            <span>Tahun <span class="hm-req">*</span></span>
                        </label>
                        <input id="prestasi-tahun" type="number" name="tahun" min="1990" max="2100" required
                            value="{{ old('tahun', $prestasiEdit->tahun ?? date('Y')) }}" placeholder="Contoh: 2026">
                    </div>

                    <div class="hm-field">
                        <label for="prestasi-tanggal" class="hm-label">
                            <span>Tanggal Capaian</span>
                        </label>
                        <input id="prestasi-tanggal" type="date" name="tanggal"
                            value="{{ old('tanggal', isset($prestasiEdit->tanggal) ? $prestasiEdit->tanggal->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="hm-field">
                    <label for="prestasi-deskripsi" class="hm-label">
                        <span>Informasi Singkat / Deskripsi</span>
                    </label>
                    <textarea id="prestasi-deskripsi" name="deskripsi" rows="3"
                        placeholder="Tuliskan keterangan penyelenggara, peraih, cabang lomba, atau catatan capaian...">{{ old('deskripsi', $prestasiEdit->deskripsi ?? '') }}</textarea>
                </div>

                <div class="hm-field">
                    <span class="hm-label">
                        <span>Upload Foto Dokumentasi</span>
                        <span class="hm-hint">JPG, PNG, WebP maks 3MB</span>
                    </span>
                    <label for="prestasi-foto-input" class="hm-upload-box">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="17 8 12 3 7 8" />
                            <line x1="12" y1="3" x2="12" y2="15" />
                        </svg>
                        <strong id="prestasi-foto-label">Pilih berkas foto dokumentasi</strong>
                        <span class="hm-hint">
                            @if ($isEdit && !empty($prestasiEdit->foto_berkas_id))
                                Foto saat ini sudah tersimpan (Berkas #{{ $prestasiEdit->foto_berkas_id }})
                            @else
                                Belum ada berkas baru dipilih
                            @endif
                        </span>
                        <input id="prestasi-foto-input" type="file" name="foto"
                            accept="image/jpeg,image/png,image/webp">
                    </label>
                </div>

                <fieldset class="hm-field">
                    <legend class="hm-label" style="margin-bottom:4px;">Status Publikasi ke Landing Page</legend>
                    <div class="hm-status-group">
                        <label class="hm-radio-tile">
                            <input type="radio" name="status_pilihan" value="1" @checked($aktifVal === '1')>
                            <span>
                                <strong>Published / Aktif</strong>
                                <small>Tampil di portal publik</small>
                            </span>
                        </label>
                        <label class="hm-radio-tile">
                            <input type="radio" name="status_pilihan" value="0" @checked($aktifVal === '0')>
                            <span>
                                <strong>Draf</strong>
                                <small>Disembunyikan dari publik</small>
                            </span>
                        </label>
                        @if ($isEdit)
                            <label class="hm-radio-tile">
                                <input type="radio" name="status_pilihan" value="-1" @checked($aktifVal === '-1')>
                                <span>
                                    <strong>Arsipkan</strong>
                                    <small>Simpan ke arsip nonaktif</small>
                                </span>
                            </label>
                        @endif
                    </div>
                </fieldset>

                <div class="hm-actions">
                    <a href="{{ $urlIndex }}" class="hm-btn-cancel">{{ $isEdit ? 'Batal Edit' : 'Batal' }}</a>
                    <button type="button" class="hm-btn-draft" id="btn-prestasi-draft">Simpan Draf</button>
                    <button type="submit" class="hm-btn-publish" id="btn-prestasi-publish">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 19V5" />
                            <path d="m5 12 7-7 7 7" />
                        </svg>
                        <span>{{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan Prestasi' }}</span>
                    </button>
                </div>
            </form>

            <aside class="hm-side-card">
                <div class="hm-side-head">
                    <span class="hm-side-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>
                    </span>
                    <div>
                        <h2>Panduan Pengisian</h2>
                    </div>
                </div>
                <ul class="hm-side-list">
                    <li>Gunakan nama kejuaraan yang jelas beserta gelar juara dan nama peserta/tim pada kolom deskripsi.
                    </li>
                    <li>Pilih kategori yang sesuai agar angka statistik per bidang terhitung akurat.</li>
                    <li>Status <strong>Published / Aktif</strong> menampilkan data ke halaman depan, <strong>Draf</strong>
                        menyimpan sementara, dan <strong>Arsipkan</strong> menyembunyikan data lama tanpa menghapusnya.</li>
                </ul>
                <div class="hm-side-note">
                    Kolom bertanda <strong class="hm-req">*</strong> wajib diisi sebelum menyimpan data prestasi.
                </div>
            </aside>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-prestasi-simpan');
            const aktifHidden = document.getElementById('prestasi-aktif-input');
            const btnDraft = document.getElementById('btn-prestasi-draft');
            const btnPublish = document.getElementById('btn-prestasi-publish');
            const radios = document.querySelectorAll('input[name="status_pilihan"]');
            const fotoInput = document.getElementById('prestasi-foto-input');
            const fotoLabel = document.getElementById('prestasi-foto-label');

            if (radios.length && aktifHidden) {
                radios.forEach(function(radio) {
                    radio.addEventListener('change', function() {
                        if (this.checked) {
                            aktifHidden.value = this.value;
                        }
                    });
                });
            }

            if (form && btnDraft && aktifHidden) {
                btnDraft.addEventListener('click', function() {
                    aktifHidden.value = '0';
                    const draftRadio = form.querySelector('input[name="status_pilihan"][value="0"]');
                    if (draftRadio) {
                        draftRadio.checked = true;
                    }
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                });
            }

            if (form && btnPublish && aktifHidden) {
                btnPublish.addEventListener('click', function() {
                    const selectedRadio = form.querySelector('input[name="status_pilihan"]:checked');
                    if (selectedRadio && selectedRadio.value === '-1') {
                        aktifHidden.value = '-1';
                    } else {
                        aktifHidden.value = '1';
                        const pubRadio = form.querySelector('input[name="status_pilihan"][value="1"]');
                        if (pubRadio) {
                            pubRadio.checked = true;
                        }
                    }
                });
            }

            if (fotoInput && fotoLabel) {
                fotoInput.addEventListener('change', function() {
                    const file = this.files && this.files[0] ? this.files[0] : null;
                    fotoLabel.textContent = file ? 'Berkas terpilih: ' + file.name :
                        'Pilih berkas foto dokumentasi';
                });
            }
        });
    </script>
@endsection

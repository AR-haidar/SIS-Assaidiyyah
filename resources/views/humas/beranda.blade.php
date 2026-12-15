@extends('humas.layout')
@section('title', 'Kelola Konten Beranda')
@section('content')
    @php
        $kontenBeranda = $kontenBeranda ?? null;
        $formAction = \Illuminate\Support\Facades\Route::has('humas.beranda.update')
            ? route('humas.beranda.update')
            : url('/humas/beranda');
        $badgeVal = old('badge', $kontenBeranda->badge ?? '');
        $headlineVal = old('headline', $kontenBeranda->headline ?? '');
        $introVal = old('intro', $kontenBeranda->intro ?? '');
        $statusSaatIni = $kontenBeranda->status ?? 'draft';

        $bannerUrl = null;
        $bannerBerkasId = $kontenBeranda->banner_berkas_id ?? null;
        if (!empty($bannerBerkasId)) {
            $berkasBanner = \App\Models\Berkas::query()->find($bannerBerkasId);
            if ($berkasBanner && !empty($berkasBanner->path)) {
                $cleanPath = ltrim((string) $berkasBanner->path, '/');
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
                    $bannerUrl = '/storage/' . $cleanPath;
                }
            }
        }

        $bannerWajibDiunggah = empty($bannerBerkasId) || old('hapus_banner') === '1';
    @endphp

    <style>
        .hm-beranda-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-beranda-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-beranda-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-beranda-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-beranda-page .hm-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .hm-beranda-page .hm-status-pill.is-published {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .hm-beranda-page .hm-status-pill.is-draft {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .hm-beranda-page .hm-alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-beranda-page .hm-alert-body {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }

        .hm-beranda-page .hm-alert-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .hm-beranda-page .hm-alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #14532d;
            font-weight: 500;
        }

        .hm-beranda-page .hm-alert-success .hm-alert-icon {
            background: #16a34a;
            color: #ffffff;
        }

        .hm-beranda-page .hm-alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #7f1d1d;
        }

        .hm-beranda-page .hm-alert-error .hm-alert-icon {
            background: #dc2626;
            color: #ffffff;
        }

        .hm-beranda-page .hm-alert-error strong {
            display: block;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .hm-beranda-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-beranda-page .hm-alert-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border: 0 !important;
            border-radius: 6px;
            background: transparent !important;
            color: inherit !important;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            opacity: 0.7;
            flex-shrink: 0;
        }

        .hm-beranda-page .hm-alert-close:hover {
            opacity: 1;
            background: rgba(15, 23, 42, 0.06) !important;
        }

        .hm-beranda-page .hm-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            width: 100%;
            align-items: stretch;
        }

        .hm-beranda-page .hm-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-beranda-page .hm-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .hm-beranda-page .hm-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .hm-beranda-page .hm-icon-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .hm-beranda-page .hm-card-title-wrap strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-beranda-page .hm-card-title-wrap small {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: #64748b;
        }

        .hm-beranda-page .hm-lang-chip {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-beranda-page .hm-fields {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .hm-beranda-page .hm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .hm-beranda-page .hm-field-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-beranda-page .hm-required-star {
            color: #dc2626;
        }

        .hm-beranda-page .hm-field input[type="text"],
        .hm-beranda-page .hm-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            line-height: 1.55;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .hm-beranda-page .hm-field textarea {
            resize: vertical;
        }

        .hm-beranda-page .hm-field input[type="text"]:focus,
        .hm-beranda-page .hm-field textarea:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .hm-beranda-page .hm-field-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
        }

        .hm-beranda-page .hm-field-meta b {
            color: #1d4ed8;
        }

        .hm-beranda-page .hm-help {
            margin: 0;
            font-size: 13px;
            line-height: 1.55;
            color: #475569;
        }

        .hm-beranda-page .hm-image-stage {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 210px;
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            overflow: hidden;
        }

        .hm-beranda-page .hm-image-stage img {
            display: block;
            width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 8px;
        }

        .hm-beranda-page .hm-image-stage img[hidden] {
            display: none !important;
        }

        .hm-beranda-page .hm-image-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 20px 16px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }

        .hm-beranda-page .hm-image-empty[hidden] {
            display: none !important;
        }

        .hm-beranda-page .hm-image-caption {
            width: 100%;
            margin-top: 8px;
            padding: 6px 10px;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            box-sizing: border-box;
        }

        .hm-beranda-page .hm-image-caption[hidden] {
            display: none !important;
        }

        .hm-beranda-page .hm-image-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hm-beranda-page label.hm-btn-change-img {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #93c5fd;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-beranda-page label.hm-btn-change-img:hover {
            background: #dbeafe;
        }

        .hm-beranda-page button.hm-btn-remove-img {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #fecaca !important;
            border-radius: 9px;
            background: #fef2f2 !important;
            color: #dc2626 !important;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-beranda-page button.hm-btn-remove-img:hover {
            background: #fee2e2 !important;
        }

        .hm-beranda-page .hm-dropzone {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            box-sizing: border-box;
            padding: 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .hm-beranda-page .hm-dropzone:hover,
        .hm-beranda-page .hm-dropzone.is-dragover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .hm-beranda-page .hm-dropzone-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 15px;
        }

        .hm-beranda-page .hm-dropzone strong {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-beranda-page .hm-dropzone small {
            font-size: 12px;
            color: #64748b;
            line-height: 1.45;
        }

        .hm-beranda-page .hm-file-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
            padding: 5px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #ffffff;
            font-size: 12px;
            color: #334155;
            max-width: 100%;
        }

        .hm-beranda-page .hm-file-pill span:first-child {
            font-weight: 700;
            color: #1d4ed8;
            white-space: nowrap;
        }

        .hm-beranda-page .hm-file-pill span:last-of-type {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 220px;
        }

        .hm-beranda-page .hm-form-footer {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            width: 100%;
            box-sizing: border-box;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-beranda-page button.hm-btn-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #93c5fd !important;
            border-radius: 10px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-beranda-page button.hm-btn-draft:hover {
            background: #dbeafe !important;
        }

        .hm-beranda-page button.hm-btn-publish {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 18px;
            border: 1px solid #1d4ed8 !important;
            border-radius: 10px;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-beranda-page button.hm-btn-publish:hover {
            background: #1d4ed8 !important;
        }

        @media (max-width: 900px) {
            .hm-beranda-page .hm-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-beranda-page humas-home-editor">
        <header class="hm-heading">
            <div>
                <h1>Kelola Konten Beranda</h1>
                <p>Kelola teks utama, banner sambutan, dan narasi pengantar pada halaman depan madrasah.</p>
            </div>
            <span class="hm-status-pill {{ $statusSaatIni === 'terbit' ? 'is-published' : 'is-draft' }}">
                {{ $statusSaatIni === 'terbit' ? '● Status: Published' : '● Status: Draft' }}
            </span>
        </header>

        @if (session('status'))
            <div role="status" class="hm-alert hm-alert-success">
                <div class="hm-alert-body">
                    <span class="hm-alert-icon" aria-hidden="true">&#10003;</span>
                    <div>{{ session('status') }}</div>
                </div>
                <button type="button" class="hm-alert-close" onclick="this.parentElement.remove()"
                    aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="hm-alert hm-alert-error">
                <div class="hm-alert-body">
                    <span class="hm-alert-icon" aria-hidden="true">!</span>
                    <div>
                        <strong>Periksa kembali isian formulir:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="hm-alert-close" onclick="this.parentElement.remove()"
                    aria-label="Tutup peringatan">&times;</button>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="humas-home-form hm-grid"
            data-humas-form="beranda">
            @csrf
            @method('PUT')
            <input type="hidden" name="hapus_banner" id="home-hapus-banner" value="{{ old('hapus_banner', '0') }}">

            <section class="hm-card humas-home-copy">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9779;</span>
                        <div>
                            <strong>Teks &amp; Narasi Hero Utama</strong>
                            <small>Konten pembuka pada bagian atas landing page</small>
                        </div>
                    </div>
                    <span class="hm-lang-chip">Bahasa Indonesia</span>
                </header>

                <div class="hm-fields">
                    <label class="hm-field">
                        <span class="hm-field-label">Badge / Label Informasi Atas <span class="hm-required-star"
                                aria-hidden="true">*</span></span>
                        <input type="text" name="badge" id="home-badge-input" maxlength="100"
                            value="{{ $badgeVal }}" placeholder="Label informasi di atas judul" required>
                        <div class="hm-field-meta">
                            <span>Label kecil yang tampil di atas tajuk utama dengan sorotan visual lembut.</span>
                        </div>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">Judul Utama Landing Page (H1 Headline) <span class="hm-required-star"
                                aria-hidden="true">*</span></span>
                        <textarea name="headline" id="home-headline-input" rows="2" maxlength="100" placeholder="Masukkan judul utama"
                            required>{{ $headlineVal }}</textarea>
                        <div class="hm-field-meta">
                            <span>&nbsp;</span>
                            <span><b data-count-for="headline">{{ mb_strlen((string) $headlineVal) }}</b> / 100
                                Karakter</span>
                        </div>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">Subjudul / Teks Pengantar Singkat <span class="hm-required-star"
                                aria-hidden="true">*</span></span>
                        <textarea name="intro" id="home-intro-input" rows="4" maxlength="220"
                            placeholder="Tuliskan pengantar singkat untuk pengunjung" required>{{ $introVal }}</textarea>
                        <div class="hm-field-meta">
                            <span>Ringkasan profil madrasah yang tampil di bawah judul hero.</span>
                            <span><b data-count-for="intro">{{ mb_strlen((string) $introVal) }}</b> / 220
                                Karakter</span>
                        </div>
                    </label>
                </div>
            </section>

            <section class="hm-card humas-home-banner">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9784;</span>
                        <div>
                            <strong>Banner Utama (Hero Media) <span class="hm-required-star"
                                    aria-hidden="true">*</span></strong>
                            <small>Gambar latar sambutan halaman utama</small>
                        </div>
                    </div>
                    <span class="hm-lang-chip">Rasio 16:9</span>
                </header>

                <p class="hm-help">Gambar latar belakang untuk menyambut calon santri dan wali murid pada halaman
                    utama.</p>

                <div class="hm-image-stage">
                    <img id="home-banner-preview" src="{{ $bannerUrl ?? '' }}" data-existing-src="{{ $bannerUrl ?? '' }}"
                        @if (!$bannerUrl) hidden @endif alt="Pratinjau banner beranda">
                    <div class="hm-image-empty" id="home-banner-empty" @if ($bannerUrl) hidden @endif>
                        <span>{{ $bannerBerkasId ? 'Banner aktif tersimpan (file tidak ditemukan di storage)' : 'Belum ada banner dipilih' }}</span>
                        <small>Unggah gambar beresolusi tinggi dengan rasio 16:9</small>
                    </div>
                    <div class="hm-image-caption" id="home-banner-caption" @if (!$bannerUrl) hidden @endif>
                        {{ $bannerUrl ? 'Banner aktif saat ini' : '' }}
                    </div>
                </div>

                <div class="hm-image-actions">
                    <label class="hm-btn-change-img">
                        <span>&#9678; Ganti Gambar</span>
                        <input type="file" name="banner" id="home-banner-input" accept="image/jpeg,image/png,image/webp"
                            data-home-image @if ($bannerWajibDiunggah) required @endif hidden>
                    </label>
                    <button type="button" class="hm-btn-remove-img" id="home-banner-remove" data-home-remove>
                        &#9820; Hapus
                    </button>
                </div>

                <label class="hm-dropzone" id="home-banner-dropzone">
                    <span class="hm-dropzone-icon" aria-hidden="true">&#9729;</span>
                    <strong>Tarik &amp; letakkan file baru ke sini</strong>
                    <small>JPG, PNG, atau WebP (Maks. 5 MB). Disarankan resolusi 1920&times;1080px.</small>
                    <span class="hm-file-pill">
                        <span>Choose File</span>
                        <span id="home-banner-file-name" data-home-file-name>No file chosen</span>
                    </span>
                    <input type="file" name="banner_drop" id="home-banner-drop"
                        accept="image/jpeg,image/png,image/webp" data-home-image-drop hidden
                        aria-label="Pilih file banner">
                </label>
            </section>

            <footer class="hm-form-footer">
                <button type="submit" name="status" value="draft" class="hm-btn-draft" data-home-save="Draft"
                    data-confirm-action="draft">&#9647; Simpan Draft</button>
                <button type="submit" name="status" value="terbit" class="hm-btn-publish" data-home-save="Published"
                    data-confirm-action="publish">Publikasikan Konten</button>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.humas-home-form');
            const bannerInput = document.getElementById('home-banner-input');
            const bannerDrop = document.getElementById('home-banner-drop');
            const hapusBannerInput = document.getElementById('home-hapus-banner');
            const removeBtn = document.getElementById('home-banner-remove');
            const previewImg = document.getElementById('home-banner-preview');
            const emptyBox = document.getElementById('home-banner-empty');
            const captionBox = document.getElementById('home-banner-caption');
            const fileNameEl = document.getElementById('home-banner-file-name');
            const dropzone = document.getElementById('home-banner-dropzone');
            const hasExistingBanner = @json(!empty($bannerBerkasId));

            function syncBannerRequired() {
                if (!bannerInput) return;
                const isRemoved = hapusBannerInput && hapusBannerInput.value === '1';
                const hasSelectedFile = (bannerInput.files && bannerInput.files.length > 0) ||
                    (bannerDrop && bannerDrop.files && bannerDrop.files.length > 0);
                const needsBanner = (!hasExistingBanner || isRemoved) && !hasSelectedFile;
                bannerInput.required = needsBanner;
            }

            function handleSelectedFile(file) {
                if (!file) {
                    syncBannerRequired();
                    return;
                }
                if (hapusBannerInput) hapusBannerInput.value = '0';
                if (fileNameEl) fileNameEl.textContent = file.name;

                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImg && e.target && typeof e.target.result === 'string') {
                        previewImg.src = e.target.result;
                        previewImg.hidden = false;
                    }
                    if (emptyBox) emptyBox.hidden = true;
                    if (captionBox) {
                        captionBox.textContent = 'Pratinjau banner baru: ' + file.name;
                        captionBox.hidden = false;
                    }
                };
                reader.readAsDataURL(file);
                syncBannerRequired();
            }

            bannerInput?.addEventListener('change', function() {
                const file = this.files && this.files[0] ? this.files[0] : null;
                if (file && bannerDrop) bannerDrop.value = '';
                handleSelectedFile(file);
            });

            bannerDrop?.addEventListener('change', function() {
                const file = this.files && this.files[0] ? this.files[0] : null;
                if (file && bannerInput) {
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        bannerInput.files = dt.files;
                    } catch (_) {}
                }
                handleSelectedFile(file);
            });

            removeBtn?.addEventListener('click', function() {
                if (hapusBannerInput) hapusBannerInput.value = '1';
                if (bannerInput) bannerInput.value = '';
                if (bannerDrop) bannerDrop.value = '';
                if (fileNameEl) fileNameEl.textContent = 'No file chosen';
                if (previewImg) {
                    previewImg.src = '';
                    previewImg.hidden = true;
                }
                if (captionBox) {
                    captionBox.textContent = '';
                    captionBox.hidden = true;
                }
                if (emptyBox) {
                    const span = emptyBox.querySelector('span');
                    if (span) span.textContent =
                        'Banner akan dihapus saat disimpan (wajib unggah banner baru)';
                    emptyBox.hidden = false;
                }
                syncBannerRequired();
            });

            if (dropzone) {
                ['dragenter', 'dragover'].forEach(function(eventName) {
                    dropzone.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        dropzone.classList.add('is-dragover');
                    });
                });
                ['dragleave', 'drop'].forEach(function(eventName) {
                    dropzone.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        dropzone.classList.remove('is-dragover');
                    });
                });
                dropzone.addEventListener('drop', function(e) {
                    const files = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files : null;
                    if (!files || !files.length) return;
                    const file = files[0];
                    if (bannerInput) {
                        try {
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            bannerInput.files = dt.files;
                        } catch (_) {}
                    }
                    if (bannerDrop) {
                        try {
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            bannerDrop.files = dt.files;
                        } catch (_) {}
                    }
                    handleSelectedFile(file);
                });
            }

            form?.addEventListener('submit', function(e) {
                syncBannerRequired();
                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                }
            });

            syncBannerRequired();
        });
    </script>
@endsection

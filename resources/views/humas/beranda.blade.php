@extends('humas.layout')
@section('title', 'Kelola Konten Beranda')
@section('page-class', 'humas-beranda-editor')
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
        $bannerNama = '';
        $bannerUkuran = 0;
        $bannerBerkasId = $kontenBeranda->banner_berkas_id ?? null;
        if (!empty($bannerBerkasId)) {
            $berkasBanner = ($kontenBeranda->banner ?? null) instanceof \App\Models\Berkas
                ? $kontenBeranda->banner
                : \App\Models\Berkas::query()->find($bannerBerkasId);
            if ($berkasBanner instanceof \App\Models\Berkas && $berkasBanner->tersediaDiPenyimpanan()) {
                $bannerUrl = !empty($kontenBeranda->id)
                    ? route('publik.foto', ['beranda', $kontenBeranda->id])
                    : asset('storage/' . ltrim((string) $berkasBanner->path, '/'));
                $bannerNama = $berkasBanner->nama_asli ?: basename((string) $berkasBanner->path);
                $bannerUkuran = (int) $berkasBanner->ukuran_byte;
            }
        }

        $bannerWajibDiunggah = empty($bannerBerkasId) || old('hapus_banner') === '1';
    @endphp

    <style>
        .hm-beranda-page {
            --beranda-inset: clamp(16px, 2vw, 24px);
            display: grid;
            gap: 20px;
            width: 100%;
            min-width: 0;
            margin-inline: auto;
            container-type: inline-size;
        }

        .hm-beranda-page .hm-heading h1 {
            margin: 0;
        }

        .hm-beranda-page .hm-heading p {
            max-width: 64ch;
            margin: 5px 0 0;
            color: #60758d;
            font-size: 13px;
            line-height: 1.5;
        }

        .hm-beranda-page .hm-alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 14px;
            line-height: 1.5;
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
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-weight: 600;
        }

        .hm-beranda-page .hm-alert-success .hm-alert-icon {
            background: #059669;
            color: #ffffff;
        }

        .hm-beranda-page .hm-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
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

        .hm-beranda-page .hm-beranda-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
            gap: 20px;
            width: 100%;
        }

        @container (min-width: 620px) {
            .hm-beranda-page .hm-beranda-form {
                grid-template-columns: minmax(0, 1.42fr) minmax(0, 1fr);
                gap: 20px;
            }
        }

        .hm-beranda-page .hm-card {
            min-width: 0;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .hm-beranda-page .hm-text-card {
            overflow: hidden;
        }

        .hm-beranda-page .hm-text-card-header {
            padding: 14px var(--beranda-inset);
            background: #f4f7fa;
            border-bottom: 1px solid #dce5ef;
        }

        .hm-beranda-page h2 {
            margin: 0;
            color: #173b66;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
        }

        .hm-beranda-page .hm-fields {
            display: grid;
            gap: 16px;
            padding: 18px var(--beranda-inset) var(--beranda-inset);
        }

        .hm-beranda-page .hm-field {
            display: grid;
            gap: 6px;
            min-width: 0;
        }

        .hm-beranda-page .hm-field-label {
            color: #173b66;
            font-size: 13px;
            font-weight: 600;
        }

        .hm-beranda-page .hm-required-star {
            color: #dc2626;
        }

        .hm-beranda-page .hm-field :is(input, textarea) {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background: #fff;
            color: #263b53;
            font: inherit;
            font-size: 13.5px;
            line-height: 1.5;
        }

        .hm-beranda-page .hm-field textarea {
            min-height: 78px;
            resize: vertical;
        }

        .hm-beranda-page .hm-field textarea[name="intro"] {
            min-height: 108px;
        }

        .hm-beranda-page .hm-field-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 4px 12px;
            color: #60758d;
            font-size: 12px;
            line-height: 1.5;
        }

        .hm-beranda-page .hm-field-count {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .hm-beranda-page .hm-banner-card {
            display: grid;
            gap: 12px;
            padding: var(--beranda-inset);
        }

        .hm-beranda-page .hm-banner-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 4px 8px;
        }

        .hm-beranda-page .hm-banner-heading h2 {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .hm-beranda-page svg {
            flex-shrink: 0;
            vertical-align: middle;
        }

        .hm-beranda-page .hm-help {
            margin: 0;
            color: #60758d;
            font-size: 12px;
            line-height: 1.5;
        }

        .hm-beranda-page .hm-image-stage {
            position: relative;
            display: grid;
            place-items: center;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background: #f4f7fa;
        }

        .hm-beranda-page .hm-image-stage img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hm-beranda-page .hm-image-empty {
            display: grid;
            justify-items: center;
            align-content: center;
            gap: 4px;
            padding: 12px;
            color: #173b66;
            text-align: center;
            font-size: 13px;
        }

        .hm-beranda-page .hm-image-caption {
            position: absolute;
            inset: auto 0 0;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 5px 10px;
            padding: 20px 12px 10px;
            background: linear-gradient(transparent, rgb(12 36 65 / 92%));
            color: #fff;
            font-size: 12px;
        }

        .hm-beranda-page .hm-image-caption>div {
            min-width: 0;
            flex: 1 1 125px;
        }

        .hm-beranda-page .hm-image-caption strong {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .hm-beranda-page .hm-image-status {
            padding: 3px 10px;
            border-radius: 999px;
            background: #206bc7;
            color: #fff;
            font-size: 11px;
            font-weight: 600;
        }

        .hm-beranda-page [hidden] {
            display: none;
        }

        .hm-beranda-page .hm-image-actions {
            display: flex;
            gap: 8px;
        }

        .hm-beranda-page .hm-image-actions>label {
            flex: 1 1 auto;
        }

        .hm-beranda-page .hm-dropzone {
            display: grid;
            justify-items: center;
            align-content: center;
            gap: 5px;
            min-height: 150px;
            padding: 18px;
            border: 1.5px dashed #cbd8e7;
            border-radius: 10px;
            background: #f8fafc;
            color: #173b66;
            text-align: center;
            font-size: 13px;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .hm-beranda-page .hm-dropzone:is(:hover, .is-dragover) {
            border-color: #206bc7;
            background: #edf4fc;
        }

        .hm-beranda-page :is(.hm-dropzone, .hm-btn-change-img):focus-within {
            outline: 2px solid #206bc7;
            outline-offset: 2px;
        }

        .hm-beranda-page .hm-dropzone-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #eaf2ff;
            color: #206bc7;
        }

        .hm-beranda-page .hm-browse-label {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #206bc7;
            font-size: 12px;
            font-weight: 600;
        }

        .hm-beranda-page .hm-form-footer {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 4px;
        }
    </style>

    <section class="hm-beranda-page">
        <header class="hm-heading">
            <h1>Kelola Konten Beranda</h1>
            <p>Atur teks utama, pengantar singkat, dan banner sambutan di halaman depan madrasah.</p>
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

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="hm-beranda-form"
            data-humas-form="beranda">
            @csrf
            @method('PUT')
            <input type="hidden" name="hapus_banner" id="home-hapus-banner" value="{{ old('hapus_banner', '0') }}">

            <section class="hm-card hm-text-card" aria-labelledby="beranda-teks-title">
                <header class="hm-text-card-header">
                    <h2 id="beranda-teks-title">Teks &amp; Narasi Hero Utama</h2>
                </header>

                <div class="hm-fields">
                    <div class="hm-field">
                        <label class="hm-field-label" for="home-badge-input">
                            Badge / Label Informasi Atas <span class="hm-required-star" aria-hidden="true">*</span>
                        </label>
                        <input type="text" name="badge" id="home-badge-input" maxlength="100"
                            value="{{ $badgeVal }}" placeholder="Label informasi di atas judul"
                            aria-describedby="home-badge-help" required>
                        <small class="hm-field-meta" id="home-badge-help">Label kecil yang tampil di atas judul
                            utama.</small>
                    </div>

                    <div class="hm-field">
                        <label class="hm-field-label" for="home-headline-input">
                            Judul Utama Landing Page (H1 Headline) <span class="hm-required-star"
                                aria-hidden="true">*</span>
                        </label>
                        <textarea name="headline" id="home-headline-input" rows="2" maxlength="100" placeholder="Masukkan judul utama"
                            aria-describedby="home-headline-help" required>{{ $headlineVal }}</textarea>
                        <div class="hm-field-meta">
                            <span id="home-headline-help">Disarankan 8–14 kata agar judul nyaman dibaca di HP.</span>
                            <span class="hm-field-count"><b
                                    data-count-for="headline">{{ mb_strlen((string) $headlineVal) }}</b> / 100
                                karakter</span>
                        </div>
                    </div>

                    <div class="hm-field">
                        <label class="hm-field-label" for="home-intro-input">
                            Subjudul / Teks Pengantar Singkat <span class="hm-required-star" aria-hidden="true">*</span>
                        </label>
                        <textarea name="intro" id="home-intro-input" rows="4" maxlength="220"
                            placeholder="Tuliskan pengantar singkat untuk pengunjung" aria-describedby="home-intro-help" required>{{ $introVal }}</textarea>
                        <div class="hm-field-meta">
                            <span id="home-intro-help">Ringkasan profil madrasah di bawah judul utama.</span>
                            <span class="hm-field-count"><b data-count-for="intro">{{ mb_strlen((string) $introVal) }}</b> /
                                220 karakter</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="hm-card hm-banner-card" aria-labelledby="beranda-banner-title">
                <header class="hm-banner-heading">
                    <h2 id="beranda-banner-title">
                        <x-landing-icon name="image" :size="16" />
                        Banner Utama (Hero Media) <span class="hm-required-star" aria-hidden="true">*</span>
                    </h2>
                    <small class="hm-help">Rasio 16:9</small>
                </header>
                <p class="hm-help">Gambar sambutan bagi calon siswa dan wali murid di halaman utama.</p>

                <figure class="hm-image-stage">
                    <img id="home-banner-preview"
                        @if ($bannerUrl) src="{{ $bannerUrl }}" @else hidden @endif
                        alt="Pratinjau banner beranda">
                    <div class="hm-image-empty" id="home-banner-empty" @if ($bannerUrl) hidden @endif>
                        <x-landing-icon name="image" :size="25" />
                        <strong
                            data-banner-empty-title>{{ $bannerBerkasId ? 'File banner tidak ditemukan' : 'Belum ada banner' }}</strong>
                        <small class="hm-help" data-banner-empty-hint>Pilih gambar untuk melihat pratinjau.</small>
                    </div>
                    <figcaption class="hm-image-caption" id="home-banner-caption"
                        @if (!$bannerUrl) hidden @endif>
                        <div>
                            <strong id="home-banner-file-name">{{ $bannerNama }}</strong>
                            <small data-banner-size data-bytes="{{ $bannerUkuran }}"></small>
                        </div>
                        <span class="hm-image-status"
                            data-banner-status>{{ $statusSaatIni === 'terbit' ? 'Aktif Digunakan' : 'Banner Draf' }}</span>
                    </figcaption>
                </figure>

                <div class="hm-image-actions">
                    <label class="action-button hm-btn-change-img">
                        <x-landing-icon name="image" :size="15" />
                        <span>Ganti Gambar</span>
                        <input type="file" name="banner" id="home-banner-input"
                            accept="image/jpeg,image/png,image/webp" class="sr-only" data-home-image
                            data-file-max-bytes="5242880" @if ($bannerWajibDiunggah) required @endif>
                    </label>
                    <button type="button" class="action-button hm-btn-remove-img" id="home-banner-remove"
                        data-home-remove @disabled(!$bannerBerkasId)>
                        <x-feedback-icon name="delete" />
                        Hapus
                    </button>
                </div>

                <label class="hm-dropzone" id="home-banner-dropzone">
                    <span class="hm-dropzone-icon"><x-feedback-icon name="upload" /></span>
                    <strong>Tarik &amp; letakkan file baru ke sini</strong>
                    <small class="hm-help">JPG, PNG, atau WebP (maks. 5 MB). Disarankan 1920 &times; 1080 px.</small>
                    <span class="hm-browse-label">Atau telusuri dari perangkat <x-landing-icon name="arrow"
                            :size="14" /></span>
                    <input type="file" name="banner_drop" id="home-banner-drop"
                        accept="image/jpeg,image/png,image/webp" class="sr-only" data-home-image-drop
                        data-file-max-bytes="5242880" aria-label="Pilih file banner">
                </label>
            </section>

            <footer class="hm-form-footer">
                <a href="{{ route('humas.dashboard') }}" class="action-button">Batal</a>
                <button type="submit" name="status" value="draft" class="action-button hm-btn-draft"
                    data-home-save="Draft" data-confirm-action="draft">
                    <x-feedback-icon name="draft" />
                    Simpan Draft
                </button>
                <button type="submit" name="status" value="terbit"
                    class="action-button action-button--primary hm-btn-publish" data-home-save="Published"
                    data-confirm-action="publish">Publikasikan Konten</button>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('.hm-beranda-form') || document.querySelector('.humas-home-form');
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
                if (fileNameEl) fileNameEl.textContent = 'Belum ada file dipilih';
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
                    if (span) {
                        span.textContent = 'Banner akan dihapus saat disimpan (wajib unggah banner baru)';
                    }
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

@extends('humas.layout')
@section('title', 'Kelola Profil & Visi Misi')
@section('page-class', 'humas-profil-editor')
@section('content')
    @php
        $visiMadrasah = (string) old('visi', $profil->visi ?? '');
        $misiTersimpan = ($daftarMisi ?? collect())
            ->map(fn ($misi) => data_get($misi, 'isi', data_get($misi, 'deskripsi', '')))
            ->all();
        $daftarButir = array_values((array) old('misi', $misiTersimpan));
        $misiBelumDisimpan = session()->hasOldInput('misi');
    @endphp

    <style>
        .hm-profil-page {
            --profil-inset: clamp(16px, 2vw, 24px);
            display: grid;
            gap: 20px;
            width: 100%;
            min-width: 0;
            margin-inline: auto;
            container-type: inline-size;
        }

        .hm-profil-page .hm-heading h1 {
            margin: 0;
        }

        .hm-profil-page .hm-heading p {
            max-width: 62ch;
            margin: 5px 0 0;
            color: #60758d;
            font-size: 13px;
            line-height: 1.5;
        }

        .hm-profil-page .hm-profil-form {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            align-items: start;
            gap: 20px;
        }

        @container (min-width: 650px) {
            .hm-profil-page .hm-profil-form {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1.42fr);
                gap: 20px;
            }
        }

        .hm-profil-page .hm-card {
            display: grid;
            min-width: 0;
            gap: 12px;
            padding: var(--profil-inset);
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .hm-profil-page .hm-card-header,
        .hm-profil-page .hm-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hm-profil-page .hm-card-header {
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
        }

        .hm-profil-page .hm-card-title-wrap h2 {
            margin: 0;
            color: #173b66;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
        }

        .hm-profil-page .hm-card-title-wrap small {
            display: block;
            margin-top: 2px;
        }

        .hm-profil-page .hm-icon-badge {
            display: grid;
            flex: none;
            place-items: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: #eaf2ff;
            color: #206bc7;
        }

        .hm-profil-page .hm-help,
        .hm-profil-page .hm-count-row,
        .hm-profil-page .hm-mission-status {
            margin: 0;
            color: #60758d;
            font-size: 12px;
            line-height: 1.45;
        }

        .hm-profil-page .hm-vision-field {
            display: grid;
            gap: 6px;
            margin-top: 4px;
        }

        .hm-profil-page .hm-label {
            color: #173b66;
            font-size: 13px;
            font-weight: 600;
        }

        .hm-profil-page textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            background-color: #fff;
            color: #263b53;
            font: inherit;
            font-size: 13.5px;
            line-height: 1.5;
            resize: vertical;
        }

        .hm-profil-page #profileVision {
            min-height: 146px;
        }

        .hm-profil-page .hm-count-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 4px 8px;
            margin-top: 4px;
        }

        .hm-profil-page .hm-count-row span:last-child {
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }

        .hm-profil-page .hm-note-box {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: clamp(12px, 2.5vw, 32px);
            padding: 12px;
            border: 1px solid #c8dcf7;
            border-radius: 8px;
            background-color: #edf4fc;
            color: #475c74;
            font-size: 12.5px;
            line-height: 1.5;
        }

        .hm-profil-page svg {
            flex-shrink: 0;
            vertical-align: middle;
        }

        .hm-profil-page :is(.hm-note-box svg, .hm-mission-status.is-saved) {
            color: #206bc7;
        }

        .hm-profil-page .hm-mission-list {
            display: grid;
            gap: 8px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .hm-profil-page .hm-mission-item {
            display: grid;
            grid-template-columns: auto auto minmax(0, 1fr) auto;
            align-items: start;
            gap: 8px;
            min-width: 0;
            padding: 10px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background-color: #f8fafc;
        }

        .hm-profil-page .hm-mission-item.is-dragging {
            opacity: .55;
        }

        .hm-profil-page .hm-mission-item[data-drop-position="before"] {
            box-shadow: 0 -2px 0 #206bc7;
        }

        .hm-profil-page .hm-mission-item[data-drop-position="after"] {
            box-shadow: 0 2px 0 #206bc7;
        }

        .hm-profil-page .hm-mission-num {
            display: grid;
            place-items: center;
            min-width: 26px;
            height: 26px;
            padding-inline: 5px;
            border-radius: 6px;
            background-color: #eaf2ff;
            color: #206bc7;
            font-size: 12.5px;
            font-weight: 700;
        }

        .hm-profil-page .hm-mission-copy {
            min-width: 0;
        }

        .hm-profil-page .hm-mission-text {
            margin: 0 0 4px;
            color: #263b53;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
            font-size: 13.5px;
            line-height: 1.5;
        }

        .hm-profil-page .hm-mission-input {
            display: block;
            min-height: 66px;
            margin-bottom: 5px;
            border-color: #cfdbe8;
            background-color: #fff;
        }

        .hm-profil-page [hidden] {
            display: none;
        }

        .hm-profil-page .hm-mission-order {
            position: relative;
        }

        .hm-profil-page .hm-mission-order summary {
            display: grid;
            place-items: center;
            width: 24px;
            height: 28px;
            border-radius: 6px;
            color: #60758d;
            cursor: grab;
            touch-action: none;
            user-select: none;
            list-style-type: none;
        }

        .hm-profil-page .hm-mission-order summary::-webkit-details-marker {
            display: none;
        }

        .hm-profil-page .hm-mission-order summary:hover,
        .hm-profil-page .hm-mission-order summary:focus-visible {
            background-color: #edf4fc;
            color: #206bc7;
        }

        .hm-profil-page .hm-mission-order-menu {
            position: absolute;
            z-index: 2;
            inset: 100% auto auto 0;
            display: grid;
            width: max-content;
            padding: 4px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 4px 12px rgb(15 23 42 / 10%);
        }

        .hm-profil-page .hm-mission-order-menu .action-button {
            justify-content: flex-start;
        }

        .hm-profil-page .hm-mission-controls {
            display: flex;
            align-self: center;
            gap: 4px;
        }

        .hm-profil-page .hm-mission-controls .action-button {
            width: 34px;
            min-height: 34px;
            padding: 0;
            border-radius: 7px;
            border: 1px solid #c8dcf7;
            background: #f4f9ff;
            color: #206bc7;
        }

        .hm-profil-page .hm-mission-controls .action-button:hover {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .hm-profil-page .hm-mission-controls [data-mission-remove] {
            border-color: #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }

        .hm-profil-page .hm-mission-controls [data-mission-remove]:hover {
            border-color: #dc2626;
            background: #dc2626;
            color: #fff;
        }

        .hm-profil-page .hm-mission-controls svg {
            width: 16px;
            height: 16px;
        }

        .hm-profil-page .hm-mission-controls [aria-pressed="true"] {
            border-color: #206bc7;
            background: #206bc7;
            color: #fff;
        }

        .hm-profil-page [data-mission-edit][aria-pressed="false"] [data-mission-done],
        .hm-profil-page [data-mission-edit][aria-pressed="true"] [data-mission-pencil] {
            display: none;
        }

        .hm-profil-page .hm-actions-bar {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            margin-top: 4px;
        }

        .hm-profil-page .hm-form-message {
            padding: 12px 15px;
            border: 1px solid #a7f3d0;
            border-radius: 9px;
            background-color: #ecfdf5;
            color: #065f46;
            font-size: 14px;
            font-weight: 600;
        }

        .hm-profil-page .hm-form-message[role="alert"] {
            border-color: #fecaca;
            background-color: #fef2f2;
            color: #991b1b;
            font-weight: 500;
        }

        @container (max-width: 460px) {
            .hm-profil-page .hm-mission-item {
                grid-template-columns: auto auto minmax(0, 1fr);
                gap: 6px;
            }

            .hm-profil-page .hm-mission-controls {
                grid-column: 3;
                justify-self: end;
            }

            .hm-profil-page .hm-mission-order summary {
                width: 32px;
                height: 36px;
            }

            .hm-profil-page .hm-mission-controls .action-button {
                width: 44px;
                min-height: 44px;
            }
        }
    </style>

    <section class="hm-profil-page" data-profile-editor>
        <header class="hm-heading">
            <h1>Kelola Profil &amp; Visi Misi</h1>
            <p>Atur teks visi dan butir-butir misi madrasah yang ditampilkan kepada masyarakat.</p>
        </header>

        @if (session('status'))
            <div role="status" class="hm-form-message">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="hm-form-message">
                <ul class="list-disc ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('humas.profil-sekolah.update') }}" class="hm-profil-form"
            data-humas-form="profil" data-profile-form>
            @csrf
            @method('PUT')

            <section class="hm-card" aria-labelledby="humas-visi-title">
                <header class="hm-card-title-wrap">
                    <span class="hm-icon-badge">
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18h6m-5 3h4m-5-6c0-2-3-2.5-3-6a6 6 0 0 1 12 0c0 3.5-3 4-3 6z" />
                        </svg>
                    </span>
                    <h2 id="humas-visi-title">Visi Madrasah</h2>
                </header>

                <p class="hm-help">Teks visi tampil pada kartu utama di bagian profil madrasah pada halaman publik.</p>

                <div class="hm-vision-field">
                    <label for="profileVision" class="hm-label">Teks Utama Visi</label>
                    <textarea id="profileVision" name="visi" maxlength="200" aria-describedby="humas-visi-help">{{ $visiMadrasah }}</textarea>
                    <div class="hm-count-row">
                        <span id="humas-visi-help">Format: teks lugas dan inspiratif, 1–2 kalimat.</span>
                        <span><b data-vision-count>{{ mb_strlen($visiMadrasah) }}</b> / 200 karakter</span>
                    </div>
                </div>

                <aside class="hm-note-box">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 11v5m0-8h.01" />
                    </svg>
                    <span>Perubahan visi perlu diselaraskan dengan kurikulum. Pastikan komite madrasah sudah menyetujui pembaruan.</span>
                </aside>
            </section>

            <section class="hm-card" aria-labelledby="humas-misi-title">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge"><x-landing-icon name="paragraph" :size="17" /></span>
                        <div>
                            <h2 id="humas-misi-title">Daftar Misi Sekolah</h2>
                            <small class="hm-help">Langkah nyata untuk mencapai visi madrasah.</small>
                        </div>
                    </div>
                    <button type="button" class="action-button action-button--primary" data-mission-add>
                        <x-landing-icon name="plus" :size="15" />
                        Tambah Butir Misi
                    </button>
                </header>

                <p class="hm-help">Seret ikon di kiri untuk mengubah urutan, atau tekan ikon itu untuk menggeser butir ke atas atau ke bawah.</p>

                <ol class="hm-mission-list" data-mission-list>
                    @foreach ($daftarButir as $index => $butir)
                        @include('humas.partials.mission-item', [
                            'nomor' => $index + 1,
                            'teks' => is_string($butir) ? $butir : '',
                            'tersimpan' => !$misiBelumDisimpan,
                        ])
                    @endforeach
                </ol>
                <p class="hm-help" data-mission-empty @if (count($daftarButir)) hidden @endif>Belum ada butir misi.</p>
                <template data-mission-template>
                    @include('humas.partials.mission-item', ['nomor' => 1, 'teks' => '', 'tersimpan' => false])
                </template>
                <span class="sr-only" data-mission-announcement aria-live="polite"></span>
            </section>

            <footer class="hm-actions-bar">
                <a href="{{ route('humas.dashboard') }}" class="action-button">Batal</a>
                <button type="submit" name="status" value="draft" class="action-button hm-btn-draft"
                    data-profile-save="Draft" data-confirm-action="draft">Simpan Draf</button>
                <button type="submit" name="status" value="terbit" class="action-button action-button--primary hm-btn-publish"
                    data-profile-save="Published" data-confirm-action="publish">Publikasikan ke Landing Page</button>
            </footer>
        </form>
    </section>
@endsection

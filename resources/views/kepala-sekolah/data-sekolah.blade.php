@extends('kepala-sekolah.layout')
@section('title', 'Kelola Data Sekolah')
@section('page-class', 'ks-school-page')

@section('content')
    @php
        $sekolah = $sekolah ?? null;
        $daftarMisi = $daftarMisi ?? collect();

        $formAction = \Illuminate\Support\Facades\Route::has('kepala.sekolah.update')
            ? route('kepala.sekolah.update')
            : (\Illuminate\Support\Facades\Route::has('operator.sekolah.update')
                ? route('operator.sekolah.update')
                : (\Illuminate\Support\Facades\Route::has('sekolah.update')
                    ? route('sekolah.update')
                    : url('/kepala-sekolah/data-sekolah')));

        $visiMisiAction = \Illuminate\Support\Facades\Route::has('kepala.visi-misi.update')
            ? route('kepala.visi-misi.update')
            : (\Illuminate\Support\Facades\Route::has('operator.visi-misi.update')
                ? route('operator.visi-misi.update')
                : url('/kepala-sekolah/visi-misi'));

        $previewUrl = \Illuminate\Support\Facades\Route::has('kepala.landing-preview')
            ? route('kepala.landing-preview')
            : (\Illuminate\Support\Facades\Route::has('operator.landing-preview')
                ? route('operator.landing-preview')
                : (\Illuminate\Support\Facades\Route::has('landing.index')
                    ? route('landing.index')
                    : url('/')));

        $initialTab = session('active_tab', request('tab', 'profil'));
        if ($errors->has('visi') || $errors->has('misi') || $errors->has('misi.*')) {
            $initialTab = 'visi-misi';
        }
        $initialTab = in_array($initialTab, ['profil', 'visi-misi'], true) ? $initialTab : 'profil';

        $misiItems = old('misi', $daftarMisi->pluck('isi')->all());
        if (!is_array($misiItems) || count($misiItems) === 0) {
            $misiItems = [''];
        }
    @endphp

    <style>
        .ks-school-page .ks-school-wrap {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
            min-width: 0;
        }

        .ks-school-page .ks-school-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .ks-school-page .ks-school-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-school-page .ks-school-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .ks-school-page .ks-school-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
        }

        .ks-school-page .ks-mode-switcher {
            display: inline-flex;
            align-items: stretch;
            width: fit-content;
            max-width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: #ffffff !important;
        }

        .ks-school-page button.ks-mode-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 20px;
            margin: 0;
            border: 0 !important;
            border-radius: 0 !important;
            background: #ffffff !important;
            color: #374151 !important;
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            box-shadow: none !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .ks-school-page button.ks-mode-btn:not(.is-active):hover {
            background: #e5e7eb !important;
            color: #0f172a !important;
        }

        .ks-school-page button.ks-mode-btn.is-active {
            background: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .ks-school-page .ks-preview-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .ks-school-page .ks-preview-link:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .ks-school-page .ks-tab-panel[hidden] {
            display: none;
        }

        .ks-school-page .ks-school-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .ks-school-page .ks-school-cards-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .ks-school-page .ks-school-card {
            width: 100%;
            max-width: none;
            box-sizing: border-box;
            padding: 20px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .ks-school-page .ks-school-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .ks-school-page .ks-school-card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .ks-school-page .ks-school-card-header p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .ks-school-page .ks-school-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            width: 100%;
        }

        .ks-school-page .ks-school-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .ks-school-page .ks-school-field-wide {
            grid-column: 1 / -1;
        }

        .ks-school-page .ks-school-field label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #334155;
        }

        .ks-school-page .ks-required-star {
            color: #dc2626;
            font-weight: 700;
            margin-left: 2px;
        }

        .ks-school-page .ks-school-field input[type="text"],
        .ks-school-page .ks-school-field input[type="email"] {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .ks-school-page .ks-school-field textarea {
            width: 100%;
            box-sizing: border-box;
            min-height: 88px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            line-height: 1.5;
            color: #0f172a;
            resize: vertical;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .ks-school-page .ks-school-field input[type="text"]:focus,
        .ks-school-page .ks-school-field input[type="email"]:focus,
        .ks-school-page .ks-school-field textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .ks-school-page .ks-school-field input::placeholder,
        .ks-school-page .ks-school-field textarea::placeholder {
            color: #94a3b8;
        }

        .ks-school-page .ks-school-field input[type="file"] {
            width: 100%;
            box-sizing: border-box;
            min-height: 42px;
            padding: 7px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            color: #334155;
        }

        .ks-school-page .ks-school-field input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .ks-school-page .ks-school-file-meta {
            font-size: 12.5px;
            font-weight: 600;
            color: #047857;
        }

        .ks-school-page .ks-misi-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ks-school-page .ks-misi-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .ks-school-page .ks-misi-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            margin-top: 4px;
            border-radius: 8px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12.5px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .ks-school-page .ks-misi-row textarea {
            flex: 1;
            min-width: 0;
            min-height: 64px;
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            line-height: 1.5;
            color: #0f172a;
            resize: vertical;
        }

        .ks-school-page .ks-misi-row textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .ks-school-page .ks-misi-remove {
            min-height: 36px;
            padding: 0 12px;
            margin-top: 2px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
        }

        .ks-school-page .ks-misi-remove:hover {
            background: #fee2e2;
        }

        .ks-school-page .ks-misi-add {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .ks-school-page .ks-misi-add:hover {
            background: #dbeafe;
        }

        .ks-school-page .ks-school-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            width: 100%;
        }

        .ks-school-page .ks-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 18px;
            border: 0;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
        }

        .ks-school-page .ks-primary-button:hover {
            background: #1d4ed8;
        }

        .ks-school-page .ks-alert-status,
        .ks-school-page .ks-alert-error {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
        }

        .ks-school-page .ks-alert-status {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .ks-school-page .ks-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .ks-school-page .ks-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        @media (max-width: 1024px) {
            .ks-school-page .ks-school-cards-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .ks-school-page .ks-school-fields {
                grid-template-columns: 1fr;
            }

            .ks-school-page .ks-school-card {
                padding: 16px;
            }

            .ks-school-page .ks-mode-switcher {
                width: 100%;
            }

            .ks-school-page button.ks-mode-btn {
                flex: 1;
                padding: 0 14px;
            }

            .ks-school-page .ks-preview-link,
            .ks-school-page .ks-primary-button {
                width: 100%;
            }
        }
    </style>

    <section class="ks-school-wrap">
        <header class="ks-school-heading">
            <div>
                <h1>Kelola Data Pokok &amp; Profil MI Assaidiyyah</h1>
                <p>Informasi kelembagaan resmi, perizinan operasional, identitas satuan pendidikan, serta visi &amp; misi MI
                    Assaidiyyah.</p>
            </div>
        </header>

        <div class="ks-school-toolbar">
            <div class="ks-mode-switcher" role="tablist" aria-label="Pilih bagian form data sekolah">
                <button type="button" role="tab" id="ks-tab-btn-profil"
                    class="ks-mode-btn {{ $initialTab === 'profil' ? 'is-active' : '' }}"
                    aria-selected="{{ $initialTab === 'profil' ? 'true' : 'false' }}" aria-controls="ks-panel-profil"
                    data-school-tab="profil">
                    Profil Sekolah
                </button>

                <button type="button" role="tab" id="ks-tab-btn-visi-misi"
                    class="ks-mode-btn {{ $initialTab === 'visi-misi' ? 'is-active' : '' }}"
                    aria-selected="{{ $initialTab === 'visi-misi' ? 'true' : 'false' }}" aria-controls="ks-panel-visi-misi"
                    data-school-tab="visi-misi">
                    Visi &amp; Misi
                </button>
            </div>
        </div>

        @if (session('status'))
            <div class="ks-alert-status" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="ks-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Panel 1: Form Input Data Profil Sekolah --}}
        <div id="ks-panel-profil" role="tabpanel" aria-labelledby="ks-tab-btn-profil" class="ks-tab-panel"
            @if ($initialTab !== 'profil') hidden @endif>
            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="ks-school-form"
                onsubmit="return confirm('Simpan perubahan data pokok & profil sekolah?')">
                @csrf
                @method('PUT')

                <div class="ks-school-cards-row">
                    <section class="ks-school-card" aria-label="Identitas satuan pendidikan">
                        <div class="ks-school-card-header">
                            <div>
                                <h2>Identitas Satuan Pendidikan</h2>
                                <p>Data identitas resmi, nomor pokok madrasah, perizinan, dan status akreditasi. Kolom
                                    bertanda
                                    <span class="ks-required-star">*</span> wajib diisi.
                                </p>
                            </div>
                        </div>

                        <div class="ks-school-fields">
                            <div class="ks-school-field">
                                <label for="ks-sekolah-nama">Nama Madrasah <span class="ks-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="ks-sekolah-nama" type="text" name="nama"
                                    value="{{ old('nama', $sekolah->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah') }}"
                                    placeholder="Contoh: Madrasah Ibtidaiyah Assaidiyyah" required>
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-npsn">NPSN (8 Digit)</label>
                                <input id="ks-sekolah-npsn" type="text" name="npsn" maxlength="8"
                                    value="{{ old('npsn', $sekolah->npsn ?? '') }}" placeholder="Contoh: 20252101">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-nsm">NSM (12 Digit)</label>
                                <input id="ks-sekolah-nsm" type="text" name="nsm" maxlength="12"
                                    value="{{ old('nsm', $sekolah->nsm ?? '') }}" placeholder="Contoh: 111232030001">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-status">Status Sekolah</label>
                                <input id="ks-sekolah-status" type="text" name="status_sekolah"
                                    value="{{ old('status_sekolah', $sekolah->status_sekolah ?? 'Swasta Terakreditasi') }}"
                                    placeholder="Contoh: Swasta / Negeri">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-akreditasi">Peringkat Akreditasi</label>
                                <input id="ks-sekolah-akreditasi" type="text" name="akreditasi"
                                    value="{{ old('akreditasi', $sekolah->akreditasi ?? ($sekolah->status_akreditasi ?? 'A (Unggul)')) }}"
                                    placeholder="Contoh: A (Unggul) / B">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-yayasan">Lembaga Penyelenggara / Yayasan</label>
                                <input id="ks-sekolah-yayasan" type="text" name="yayasan"
                                    value="{{ old('yayasan', $sekolah->yayasan ?? '') }}"
                                    placeholder="Contoh: Yayasan Pendidikan Assaidiyyah">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-sk">Nomor SK Izin Operasional</label>
                                <input id="ks-sekolah-sk" type="text" name="nomor_sk_operasional"
                                    value="{{ old('nomor_sk_operasional', $sekolah->nomor_sk_operasional ?? '') }}"
                                    placeholder="Contoh: KW.10.2/4/PP.00.4/123/2023">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-berkas-sk">Berkas SK Izin Operasional</label>
                                @if (!empty($sekolah?->sk_berkas_id))
                                    <span class="ks-school-file-meta">Berkas saat ini:
                                        #{{ $sekolah->sk_berkas_id }}</span>
                                @endif
                                <input id="ks-sekolah-berkas-sk" type="file" name="berkas_sk"
                                    accept=".pdf,image/jpeg,image/png">
                            </div>
                        </div>
                    </section>

                    <section class="ks-school-card" aria-label="Alamat dan kontak resmi">
                        <div class="ks-school-card-header">
                            <div>
                                <h2>Alamat &amp; Kontak Resmi</h2>
                                <p>Lokasi domisili madrasah serta saluran komunikasi resmi lembaga.</p>
                            </div>
                        </div>

                        <div class="ks-school-fields">
                            <div class="ks-school-field ks-school-field-wide">
                                <label for="ks-sekolah-alamat">Alamat Lengkap</label>
                                <textarea id="ks-sekolah-alamat" name="alamat" rows="3"
                                    placeholder="Contoh: Jl. Raya Cipanas KM. 7, Kp. Cibodas RT 02 RW 04">{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-kelurahan">Kelurahan / Desa</label>
                                <input id="ks-sekolah-kelurahan" type="text" name="kelurahan"
                                    value="{{ old('kelurahan', $sekolah->kelurahan ?? '') }}"
                                    placeholder="Contoh: Sindanglaya / Cipanas">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-kecamatan">Kecamatan</label>
                                <input id="ks-sekolah-kecamatan" type="text" name="kecamatan"
                                    value="{{ old('kecamatan', $sekolah->kecamatan ?? '') }}"
                                    placeholder="Contoh: Cipanas">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-kota">Kota / Kabupaten</label>
                                <input id="ks-sekolah-kota" type="text" name="kota_kabupaten"
                                    value="{{ old('kota_kabupaten', $sekolah->kota_kabupaten ?? '') }}"
                                    placeholder="Contoh: Kab. Cianjur">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-provinsi">Provinsi</label>
                                <input id="ks-sekolah-provinsi" type="text" name="provinsi"
                                    value="{{ old('provinsi', $sekolah->provinsi ?? '') }}"
                                    placeholder="Contoh: Jawa Barat">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-kode-pos">Kode Pos</label>
                                <input id="ks-sekolah-kode-pos" type="text" name="kode_pos" maxlength="10"
                                    value="{{ old('kode_pos', $sekolah->kode_pos ?? '') }}" placeholder="Contoh: 43253">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-telepon">Telepon / Narahubung</label>
                                <input id="ks-sekolah-telepon" type="text" name="telepon"
                                    value="{{ old('telepon', $sekolah->telepon ?? '') }}"
                                    placeholder="Contoh: (0263) 512345 atau 0812xxxxxxxx">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-email">Email Resmi Lembaga</label>
                                <input id="ks-sekolah-email" type="email" name="email"
                                    value="{{ old('email', $sekolah->email ?? '') }}"
                                    placeholder="Contoh: info@miassaidiyyah.sch.id">
                            </div>

                            <div class="ks-school-field">
                                <label for="ks-sekolah-website">Website Resmi</label>
                                <input id="ks-sekolah-website" type="text" name="website"
                                    value="{{ old('website', $sekolah->website ?? '') }}"
                                    placeholder="Contoh: https://miassaidiyyah.sch.id">
                            </div>
                        </div>
                    </section>
                </div>

                <div class="ks-school-actions">
                    <button type="submit" class="ks-primary-button">Simpan Data Sekolah</button>
                </div>
            </form>
        </div>

        {{-- Panel 2: Form Input Visi & Misi Sekolah --}}
        <div id="ks-panel-visi-misi" role="tabpanel" aria-labelledby="ks-tab-btn-visi-misi" class="ks-tab-panel"
            @if ($initialTab !== 'visi-misi') hidden @endif>
            <form method="POST" action="{{ $visiMisiAction }}" class="ks-school-form"
                onsubmit="return confirm('Simpan perubahan visi & misi sekolah?')">
                @csrf
                @method('PUT')

                <div class="ks-school-cards-row">
                    <section class="ks-school-card" aria-label="Visi madrasah">
                        <div class="ks-school-card-header">
                            <div>
                                <h2>Visi Madrasah</h2>
                                <p>Rumusan arah tujuan utama dan cita-cita jangka panjang satuan pendidikan.</p>
                            </div>
                        </div>

                        <div class="ks-school-fields">
                            <div class="ks-school-field ks-school-field-wide">
                                <label for="ks-sekolah-visi">Teks Visi Madrasah</label>
                                <textarea id="ks-sekolah-visi" name="visi" rows="6"
                                    placeholder="Contoh: Terwujudnya peserta didik yang berakhlakul karimah, berprestasi, dan berwawasan keislaman...">{{ old('visi', $sekolah->visi ?? '') }}</textarea>
                            </div>
                        </div>
                    </section>

                    <section class="ks-school-card" aria-label="Misi madrasah">
                        <div class="ks-school-card-header">
                            <div>
                                <h2>Daftar Misi Madrasah</h2>
                                <p>Langkah strategis untuk mewujudkan visi madrasah. Urutan nomor mengikuti susunan baris.
                                </p>
                            </div>
                            <button type="button" class="ks-misi-add" data-ks-misi-add>+ Tambah Butir Misi</button>
                        </div>

                        <div class="ks-misi-list" data-ks-misi-list>
                            @foreach ($misiItems as $idx => $teksMisi)
                                <div class="ks-misi-row" data-ks-misi-row>
                                    <span class="ks-misi-badge" data-ks-misi-number>{{ $idx + 1 }}</span>
                                    <textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-{{ $idx + 1 }}...">{{ $teksMisi }}</textarea>
                                    <button type="button" class="ks-misi-remove" data-ks-misi-remove
                                        aria-label="Hapus butir misi">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="ks-school-actions">
                    <button type="submit" class="ks-primary-button">Simpan Visi &amp; Misi</button>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('.ks-school-page [data-school-tab]');
            const panels = {
                'profil': document.getElementById('ks-panel-profil'),
                'visi-misi': document.getElementById('ks-panel-visi-misi'),
            };

            function activateTab(tabKey) {
                tabButtons.forEach((btn) => {
                    const isMatch = btn.getAttribute('data-school-tab') === tabKey;
                    btn.classList.toggle('is-active', isMatch);
                    btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });

                Object.keys(panels).forEach((key) => {
                    if (panels[key]) {
                        panels[key].hidden = key !== tabKey;
                    }
                });
            }

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', function() {
                    const target = this.getAttribute('data-school-tab');
                    if (target) {
                        activateTab(target);
                    }
                });
            });

            const misiList = document.querySelector('.ks-school-page [data-ks-misi-list]');
            const misiAddBtn = document.querySelector('.ks-school-page [data-ks-misi-add]');

            function refreshMisiNumbers() {
                if (!misiList) return;
                const rows = misiList.querySelectorAll('[data-ks-misi-row]');
                rows.forEach((row, index) => {
                    const badge = row.querySelector('[data-ks-misi-number]');
                    const textarea = row.querySelector('textarea');
                    if (badge) badge.textContent = String(index + 1);
                    if (textarea) textarea.placeholder = 'Tuliskan butir misi ke-' + (index + 1) + '...';
                });
            }

            if (misiList && misiAddBtn) {
                misiAddBtn.addEventListener('click', function() {
                    const count = misiList.querySelectorAll('[data-ks-misi-row]').length + 1;
                    const row = document.createElement('div');
                    row.className = 'ks-misi-row';
                    row.setAttribute('data-ks-misi-row', '');
                    row.innerHTML =
                        '<span class="ks-misi-badge" data-ks-misi-number>' + count + '</span>' +
                        '<textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-' + count +
                        '..."></textarea>' +
                        '<button type="button" class="ks-misi-remove" data-ks-misi-remove aria-label="Hapus butir misi">Hapus</button>';
                    misiList.appendChild(row);
                    refreshMisiNumbers();
                });

                misiList.addEventListener('click', function(event) {
                    const removeBtn = event.target.closest('[data-ks-misi-remove]');
                    if (!removeBtn) return;

                    const rows = misiList.querySelectorAll('[data-ks-misi-row]');
                    if (rows.length > 1) {
                        removeBtn.closest('[data-ks-misi-row]')?.remove();
                        refreshMisiNumbers();
                    } else {
                        const textarea = rows[0]?.querySelector('textarea');
                        if (textarea) textarea.value = '';
                    }
                });
            }
        });
    </script>
@endsection

@extends('operator.layout')
@section('title', 'Kelola Data Sekolah')
@section('content')
    @php
        $sekolah = $sekolah ?? null;
        $daftarMisi = $daftarMisi ?? collect();

        $formAction = \Illuminate\Support\Facades\Route::has('operator.sekolah.update')
            ? route('operator.sekolah.update')
            : (\Illuminate\Support\Facades\Route::has('kepala.sekolah.update')
                ? route('kepala.sekolah.update')
                : (\Illuminate\Support\Facades\Route::has('sekolah.update')
                    ? route('sekolah.update')
                    : url('/operator/data-sekolah')));

        $visiMisiAction = \Illuminate\Support\Facades\Route::has('operator.visi-misi.update')
            ? route('operator.visi-misi.update')
            : url('/operator/visi-misi');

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
        .operator-school {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .operator-school .operator-school-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .operator-school .operator-school-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-school .operator-school-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        /* Switcher menyatu, lebar secukupnya: aktif biru, tidak aktif abu terang */
        .operator-school .operator-mode-switcher {
            display: inline-flex;
            align-items: stretch;
            width: fit-content;
            max-width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #cbd5e1;
            background: #fff !important;
        }

        .operator-school button.operator-mode-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 20px;
            margin: 0;
            border: 0 !important;
            border-radius: 0 !important;
            background: #fff !important;
            color: #374151 !important;
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1;
            white-space: nowrap;
            cursor: pointer;
            box-shadow: none !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .operator-school button.operator-mode-btn:not(.is-active):hover {
            background: #e5e7eb !important;
            color: #0f172a !important;
        }

        .operator-school button.operator-mode-btn.is-active {
            background: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600;
        }

        .operator-school .operator-tab-panel[hidden] {
            display: none;
        }

        .operator-school .operator-school-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .operator-school .operator-school-cards-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .operator-school .operator-school-card {
            width: 100%;
            max-width: none;
            box-sizing: border-box;
            padding: 20px 24px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-school .operator-school-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .operator-school .operator-school-card-header h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-school .operator-school-card-header p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .operator-school .operator-school-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            width: 100%;
        }

        .operator-school .operator-school-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .operator-school .operator-school-field-wide {
            grid-column: 1 / -1;
        }

        .operator-school .operator-school-field label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #334155;
        }

        .operator-school .operator-required-star {
            color: #dc2626;
            font-weight: 700;
            margin-left: 2px;
        }

        .operator-school .operator-optional-tag {
            font-weight: 500;
            text-transform: none;
            letter-spacing: normal;
            color: #64748b;
        }

        .operator-school .operator-school-field input[type="text"],
        .operator-school .operator-school-field input[type="email"] {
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

        .operator-school .operator-school-field textarea {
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

        .operator-school .operator-school-field input[type="text"]:focus,
        .operator-school .operator-school-field input[type="email"]:focus,
        .operator-school .operator-school-field textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-school .operator-school-field input::placeholder,
        .operator-school .operator-school-field textarea::placeholder {
            color: #94a3b8;
        }

        .operator-school .is-invalid {
            border-color: #dc2626 !important;
            background-color: #fef2f2 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12) !important;
        }

        .operator-school .field-error-msg {
            font-size: 12.5px;
            font-weight: 600;
            color: #dc2626;
        }

        .operator-school .operator-school-field input[type="file"] {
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

        .operator-school .operator-school-field input[type="file"]::file-selector-button {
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

        .operator-school .operator-school-file-meta {
            font-size: 12.5px;
            font-weight: 600;
            color: #047857;
        }

        .operator-school .operator-misi-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .operator-school .operator-misi-row {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .operator-school .operator-misi-badge {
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

        .operator-school .operator-misi-row textarea {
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

        .operator-school .operator-misi-row textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-school .operator-misi-remove {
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

        .operator-school .operator-misi-remove:hover {
            background: #fee2e2;
        }

        .operator-school .operator-misi-add {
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

        .operator-school .operator-misi-add:hover {
            background: #dbeafe;
        }

        .operator-school .operator-school-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            width: 100%;
        }

        .operator-school .operator-primary-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1;
            text-decoration: none;
            white-space: nowrap;
            cursor: pointer;
        }

        /* Modal / Dialog Konfirmasi, Sukses, & Error (Posisi Tengah Layar) */
        dialog.operator-school-dialog {
            position: fixed;
            inset: 0;
            margin: auto;
            width: min(460px, calc(100vw - 32px));
            height: fit-content;
            max-height: calc(100dvh - 32px);
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.24);
            overflow: hidden;
        }

        dialog.operator-school-dialog::backdrop {
            background: rgba(15, 23, 42, 0.48);
            backdrop-filter: blur(2px);
        }

        dialog.operator-school-dialog .dialog-body {
            padding: 22px 24px 18px;
            max-height: calc(100dvh - 120px);
            overflow-y: auto;
        }

        dialog.operator-school-dialog .dialog-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        dialog.operator-school-dialog .dialog-icon.is-confirm {
            background: #eff6ff;
            color: #2563eb;
        }

        dialog.operator-school-dialog .dialog-icon.is-success {
            background: #ecfdf5;
            color: #059669;
        }

        dialog.operator-school-dialog .dialog-icon.is-error {
            background: #fef2f2;
            color: #dc2626;
        }

        dialog.operator-school-dialog h3 {
            margin: 0 0 8px;
            font-size: 17.5px;
            font-weight: 700;
            color: #0f172a;
        }

        dialog.operator-school-dialog p {
            margin: 0;
            font-size: 14px;
            line-height: 1.55;
            color: #475569;
        }

        dialog.operator-school-dialog ul {
            margin: 10px 0 0;
            padding-left: 18px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #991b1b;
        }

        dialog.operator-school-dialog .dialog-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 24px 20px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
        }

        dialog.operator-school-dialog .btn-dialog-secondary {
            min-height: 38px;
            padding: 0 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-school-dialog .btn-dialog-secondary:hover {
            background: #f1f5f9;
        }

        dialog.operator-school-dialog .btn-dialog-primary {
            min-height: 38px;
            padding: 0 18px;
            border-radius: 10px;
            border: 1px solid #2563eb;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-school-dialog .btn-dialog-primary:hover {
            background: #1d4ed8;
        }

        dialog.operator-school-dialog .btn-dialog-success {
            min-height: 38px;
            padding: 0 18px;
            border-radius: 10px;
            border: 1px solid #059669;
            background: #059669;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-school-dialog .btn-dialog-success:hover {
            background: #047857;
        }

        dialog.operator-school-dialog .btn-dialog-danger {
            min-height: 38px;
            padding: 0 18px;
            border-radius: 10px;
            border: 1px solid #dc2626;
            background: #dc2626;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        dialog.operator-school-dialog .btn-dialog-danger:hover {
            background: #b91c1c;
        }

        @media (max-width: 1024px) {
            .operator-school .operator-school-cards-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .operator-school .operator-school-fields {
                grid-template-columns: 1fr;
            }

            .operator-school .operator-mode-switcher {
                width: 100%;
            }

            .operator-school button.operator-mode-btn {
                flex: 1;
                padding: 0 14px;
            }
        }
    </style>

    <section class="operator-school">
        <header class="operator-school-heading">
            <div>
                <h1>Kelola Data Pokok &amp; Profil MI Assaidiyyah</h1>
                <p>Informasi kelembagaan resmi, perizinan operasional, identitas satuan pendidikan, serta visi &amp; misi MI
                    Assaidiyyah.</p>
            </div>
        </header>

        <div class="operator-school-toolbar"
            style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;width:100%;">
            <div class="operator-mode-switcher" role="tablist" aria-label="Pilih bagian form data sekolah">
                <button type="button" role="tab" id="tab-btn-profil"
                    class="operator-mode-btn {{ $initialTab === 'profil' ? 'is-active' : '' }}"
                    aria-selected="{{ $initialTab === 'profil' ? 'true' : 'false' }}" aria-controls="panel-profil"
                    data-school-tab="profil">
                    Profil Sekolah
                </button>

                <button type="button" role="tab" id="tab-btn-visi-misi"
                    class="operator-mode-btn {{ $initialTab === 'visi-misi' ? 'is-active' : '' }}"
                    aria-selected="{{ $initialTab === 'visi-misi' ? 'true' : 'false' }}" aria-controls="panel-visi-misi"
                    data-school-tab="visi-misi">
                    Visi &amp; Misi
                </button>
            </div>

            <a href="{{ \Illuminate\Support\Facades\Route::has('operator.landing-preview') ? route('operator.landing-preview') : url('/operator/landing-preview') }}"
                class="operator-btn-outline"
                style="display:inline-flex;align-items:center;gap:8px;min-height:42px;padding:0 16px;border:1px solid #cbd5e1;border-radius:10px;background:#ffffff;color:#0f172a;font-size:13.5px;font-weight:600;text-decoration:none;white-space:nowrap;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                <span>Pratinjau Halaman Utama</span>
            </a>
        </div>

        {{-- Panel 1: Form Input Data Profil Sekolah --}}
        <div id="panel-profil" role="tabpanel" aria-labelledby="tab-btn-profil" class="operator-tab-panel"
            @if ($initialTab !== 'profil') hidden @endif>
            <form id="form-profil-sekolah" method="POST" action="{{ $formAction }}" enctype="multipart/form-data"
                class="operator-school-form" novalidate data-confirm-title="Simpan Perubahan Data Sekolah?"
                data-confirm-desc="Pastikan seluruh identitas satuan pendidikan dan alamat madrasah sudah benar sebelum disimpan.">
                @csrf
                @method('PUT')

                <div class="operator-school-cards-row">
                    <section class="operator-school-card" aria-label="Identitas satuan pendidikan">
                        <div class="operator-school-card-header">
                            <div>
                                <h2>Identitas Satuan Pendidikan</h2>
                                <p>Data identitas resmi, nomor pokok madrasah, perizinan, dan status akreditasi. Kolom
                                    bertanda <span class="operator-required-star">*</span> wajib diisi.
                                </p>
                            </div>
                        </div>

                        <div class="operator-school-fields">
                            <div class="operator-school-field">
                                <label for="sekolah-nama">Nama Madrasah <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-nama" type="text" name="nama"
                                    value="{{ old('nama', $sekolah->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah') }}"
                                    data-label="Nama Madrasah" class="@error('nama') is-invalid @enderror"
                                    placeholder="Contoh: Madrasah Ibtidaiyah Assaidiyyah" required>
                                @error('nama')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-npsn">NPSN (8 Digit) <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-npsn" type="text" name="npsn" maxlength="8" inputmode="numeric"
                                    value="{{ old('npsn', $sekolah->npsn ?? '') }}" data-label="NPSN (8 Digit)"
                                    data-digits="8" class="@error('npsn') is-invalid @enderror"
                                    placeholder="Contoh: 20252101" required>
                                @error('npsn')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-status">Status Sekolah <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-status" type="text" name="status_sekolah"
                                    value="{{ old('status_sekolah', $sekolah->status_sekolah ?? 'Swasta Terakreditasi') }}"
                                    data-label="Status Sekolah" class="@error('status_sekolah') is-invalid @enderror"
                                    placeholder="Contoh: Swasta / Negeri" required>
                                @error('status_sekolah')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-akreditasi">Peringkat Akreditasi <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-akreditasi" type="text" name="akreditasi"
                                    value="{{ old('akreditasi', $sekolah->akreditasi ?? ($sekolah->status_akreditasi ?? 'A (Unggul)')) }}"
                                    data-label="Peringkat Akreditasi" class="@error('akreditasi') is-invalid @enderror"
                                    placeholder="Contoh: A (Unggul) / B" required>
                                @error('akreditasi')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-yayasan">Lembaga Penyelenggara / Yayasan <span
                                        class="operator-required-star" aria-hidden="true">*</span></label>
                                <input id="sekolah-yayasan" type="text" name="yayasan"
                                    value="{{ old('yayasan', $sekolah->yayasan ?? '') }}"
                                    data-label="Lembaga Penyelenggara / Yayasan"
                                    class="@error('yayasan') is-invalid @enderror"
                                    placeholder="Contoh: Yayasan Pendidikan Assaidiyyah" required>
                                @error('yayasan')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-sk">Nomor SK Izin Operasional <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-sk" type="text" name="nomor_sk_operasional"
                                    value="{{ old('nomor_sk_operasional', $sekolah->nomor_sk_operasional ?? '') }}"
                                    data-label="Nomor SK Izin Operasional"
                                    class="@error('nomor_sk_operasional') is-invalid @enderror"
                                    placeholder="Contoh: KW.10.2/4/PP.00.4/123/2023" required>
                                @error('nomor_sk_operasional')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field operator-school-field-wide">
                                <label for="sekolah-berkas-sk">Berkas SK Izin Operasional <span
                                        class="operator-optional-tag">(Opsional)</span></label>
                                @if (!empty($sekolah?->sk_berkas_id))
                                    <span class="operator-school-file-meta">Berkas saat ini:
                                        #{{ $sekolah->sk_berkas_id }}</span>
                                @endif
                                <input id="sekolah-berkas-sk" type="file" name="berkas_sk"
                                    accept=".pdf,image/jpeg,image/png">
                                @error('berkas_sk')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section class="operator-school-card" aria-label="Alamat dan kontak resmi">
                        <div class="operator-school-card-header">
                            <div>
                                <h2>Alamat &amp; Kontak Resmi</h2>
                                <p>Lokasi domisili madrasah wajib diisi lengkap. Nomor telepon, email, dan website bersifat
                                    opsional.</p>
                            </div>
                        </div>

                        <div class="operator-school-fields">
                            <div class="operator-school-field operator-school-field-wide">
                                <label for="sekolah-alamat">Alamat Lengkap <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <textarea id="sekolah-alamat" name="alamat" rows="3" data-label="Alamat Lengkap"
                                    class="@error('alamat') is-invalid @enderror"
                                    placeholder="Contoh: Jl. Raya Cipanas KM. 7, Kp. Cibodas RT 02 RW 04" required>{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
                                @error('alamat')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-kelurahan">Kelurahan / Desa <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-kelurahan" type="text" name="kelurahan"
                                    value="{{ old('kelurahan', $sekolah->kelurahan ?? '') }}"
                                    data-label="Kelurahan / Desa" class="@error('kelurahan') is-invalid @enderror"
                                    placeholder="Contoh: Sindanglaya / Cipanas" required>
                                @error('kelurahan')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-kecamatan">Kecamatan <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-kecamatan" type="text" name="kecamatan"
                                    value="{{ old('kecamatan', $sekolah->kecamatan ?? '') }}" data-label="Kecamatan"
                                    class="@error('kecamatan') is-invalid @enderror" placeholder="Contoh: Cipanas"
                                    required>
                                @error('kecamatan')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-kota">Kota / Kabupaten <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-kota" type="text" name="kota_kabupaten"
                                    value="{{ old('kota_kabupaten', $sekolah->kota_kabupaten ?? '') }}"
                                    data-label="Kota / Kabupaten" class="@error('kota_kabupaten') is-invalid @enderror"
                                    placeholder="Contoh: Kab. Cianjur" required>
                                @error('kota_kabupaten')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-provinsi">Provinsi <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-provinsi" type="text" name="provinsi"
                                    value="{{ old('provinsi', $sekolah->provinsi ?? '') }}" data-label="Provinsi"
                                    class="@error('provinsi') is-invalid @enderror" placeholder="Contoh: Jawa Barat"
                                    required>
                                @error('provinsi')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-kode-pos">Kode Pos <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <input id="sekolah-kode-pos" type="text" name="kode_pos" maxlength="10"
                                    inputmode="numeric" value="{{ old('kode_pos', $sekolah->kode_pos ?? '') }}"
                                    data-label="Kode Pos" class="@error('kode_pos') is-invalid @enderror"
                                    placeholder="Contoh: 43253" required>
                                @error('kode_pos')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-telepon">Telepon / Narahubung <span
                                        class="operator-optional-tag">(Opsional)</span></label>
                                <input id="sekolah-telepon" type="text" name="telepon"
                                    value="{{ old('telepon', $sekolah->telepon ?? '') }}"
                                    data-label="Telepon / Narahubung" class="@error('telepon') is-invalid @enderror"
                                    placeholder="Contoh: (0263) 512345 atau 0812xxxxxxxx">
                                @error('telepon')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-email">Email Resmi Lembaga <span
                                        class="operator-optional-tag">(Opsional)</span></label>
                                <input id="sekolah-email" type="email" name="email"
                                    value="{{ old('email', $sekolah->email ?? '') }}" data-label="Email Resmi Lembaga"
                                    class="@error('email') is-invalid @enderror"
                                    placeholder="Contoh: info@miassaidiyyah.sch.id">
                                @error('email')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="operator-school-field">
                                <label for="sekolah-website">Website Resmi <span
                                        class="operator-optional-tag">(Opsional)</span></label>
                                <input id="sekolah-website" type="text" name="website"
                                    value="{{ old('website', $sekolah->website ?? '') }}" data-label="Website Resmi"
                                    class="@error('website') is-invalid @enderror"
                                    placeholder="Contoh: https://miassaidiyyah.sch.id">
                                @error('website')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <div class="operator-school-actions">
                    <button type="submit" class="operator-primary-button">Simpan Data Sekolah</button>
                </div>
            </form>
        </div>

        {{-- Panel 2: Form Input Visi & Misi Sekolah --}}
        <div id="panel-visi-misi" role="tabpanel" aria-labelledby="tab-btn-visi-misi" class="operator-tab-panel"
            @if ($initialTab !== 'visi-misi') hidden @endif>
            <form id="form-visi-misi-sekolah" method="POST" action="{{ $visiMisiAction }}"
                class="operator-school-form" novalidate data-confirm-title="Simpan Perubahan Visi &amp; Misi?"
                data-confirm-desc="Perubahan visi dan daftar misi madrasah akan langsung diperbarui pada profil sekolah.">
                @csrf
                @method('PUT')

                <div class="operator-school-cards-row">
                    <section class="operator-school-card" aria-label="Visi madrasah">
                        <div class="operator-school-card-header">
                            <div>
                                <h2>Visi Madrasah</h2>
                                <p>Rumusan arah tujuan utama dan cita-cita jangka panjang satuan pendidikan.</p>
                            </div>
                        </div>

                        <div class="operator-school-fields">
                            <div class="operator-school-field operator-school-field-wide">
                                <label for="sekolah-visi">Teks Visi Madrasah <span class="operator-required-star"
                                        aria-hidden="true">*</span></label>
                                <textarea id="sekolah-visi" name="visi" rows="6" data-label="Teks Visi Madrasah"
                                    class="@error('visi') is-invalid @enderror"
                                    placeholder="Contoh: Terwujudnya peserta didik yang berakhlakul karimah, berprestasi, dan berwawasan keislaman..."
                                    required>{{ old('visi', $sekolah->visi ?? '') }}</textarea>
                                @error('visi')
                                    <span class="field-error-msg">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </section>

                    <section class="operator-school-card" aria-label="Misi madrasah">
                        <div class="operator-school-card-header">
                            <div>
                                <h2>Daftar Misi Madrasah <span class="operator-required-star" aria-hidden="true">*</span>
                                </h2>
                                <p>Langkah strategis untuk mewujudkan visi madrasah. Minimal 1 butir misi wajib diisi.
                                </p>
                            </div>
                            <button type="button" class="operator-misi-add" data-misi-add>+ Tambah Butir Misi</button>
                        </div>

                        <div class="operator-misi-list" data-misi-list>
                            @foreach ($misiItems as $idx => $teksMisi)
                                <div class="operator-misi-row" data-misi-row>
                                    <span class="operator-misi-badge" data-misi-number>{{ $idx + 1 }}</span>
                                    <textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-{{ $idx + 1 }}...">{{ $teksMisi }}</textarea>
                                    <button type="button" class="operator-misi-remove" data-misi-remove
                                        aria-label="Hapus butir misi">Hapus</button>
                                </div>
                            @endforeach
                        </div>
                        @error('misi')
                            <span class="field-error-msg" style="display:block;margin-top:8px;">{{ $message }}</span>
                        @enderror
                    </section>
                </div>

                <div class="operator-school-actions">
                    <button type="submit" class="operator-primary-button">Simpan Visi &amp; Misi</button>
                </div>
            </form>
        </div>

        {{-- 1. Dialog Konfirmasi Simpan --}}
        <dialog id="dialog-konfirmasi-sekolah" class="operator-school-dialog" aria-labelledby="dialog-konfirmasi-judul">
            <div class="dialog-body">
                <div class="dialog-icon is-confirm" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                </div>
                <h3 id="dialog-konfirmasi-judul">Simpan Perubahan Data Sekolah?</h3>
                <p id="dialog-konfirmasi-deskripsi">Pastikan seluruh data yang dimasukkan sudah benar.</p>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn-dialog-secondary" data-close-dialog="dialog-konfirmasi-sekolah">
                    Batal
                </button>
                <button type="button" class="btn-dialog-primary" id="btn-konfirmasi-simpan-sekolah">
                    Ya, Simpan
                </button>
            </div>
        </dialog>

        {{-- 2. Dialog Pesan Sukses --}}
        <dialog id="dialog-sukses-sekolah" class="operator-school-dialog" aria-labelledby="dialog-sukses-judul">
            <div class="dialog-body">
                <div class="dialog-icon is-success" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <h3 id="dialog-sukses-judul">Berhasil Disimpan</h3>
                <p id="dialog-sukses-pesan">{{ session('status') }}</p>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn-dialog-success" data-close-dialog="dialog-sukses-sekolah">
                    Tutup
                </button>
            </div>
        </dialog>

        {{-- 3. Dialog Pesan Error --}}
        <dialog id="dialog-error-sekolah" class="operator-school-dialog" aria-labelledby="dialog-error-judul">
            <div class="dialog-body">
                <div class="dialog-icon is-error" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </div>
                <h3 id="dialog-error-judul">Gagal Menyimpan Data</h3>
                <p id="dialog-error-deskripsi">Periksa kembali isian formulir berikut sebelum melanjutkan:</p>
                <ul id="dialog-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="dialog-footer">
                <button type="button" class="btn-dialog-danger" data-close-dialog="dialog-error-sekolah">
                    Perbaiki Isian
                </button>
            </div>
        </dialog>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabButtons = document.querySelectorAll('[data-school-tab]');
            const panels = {
                'profil': document.getElementById('panel-profil'),
                'visi-misi': document.getElementById('panel-visi-misi'),
            };

            function applyBtnState(btn, isActive) {
                btn.classList.toggle('is-active', isActive);
                btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
                if (isActive) {
                    btn.style.setProperty('background', '#2563eb', 'important');
                    btn.style.setProperty('color', '#ffffff', 'important');
                } else {
                    btn.style.setProperty('background', '#ffffff', 'important');
                    btn.style.setProperty('color', '#374151', 'important');
                }
            }

            function activateTab(tabKey) {
                tabButtons.forEach((btn) => {
                    const isMatch = btn.getAttribute('data-school-tab') === tabKey;
                    applyBtnState(btn, isMatch);
                });

                Object.keys(panels).forEach((key) => {
                    if (panels[key]) {
                        panels[key].hidden = key !== tabKey;
                    }
                });
            }

            tabButtons.forEach((btn) => {
                applyBtnState(btn, btn.classList.contains('is-active'));
                btn.addEventListener('click', function() {
                    const target = this.getAttribute('data-school-tab');
                    if (target) {
                        activateTab(target);
                    }
                });
            });

            // Tambah & hapus butir misi dinamis
            const misiList = document.querySelector('[data-misi-list]');
            const misiAddBtn = document.querySelector('[data-misi-add]');

            function refreshMisiNumbers() {
                if (!misiList) return;
                const rows = misiList.querySelectorAll('[data-misi-row]');
                rows.forEach((row, index) => {
                    const badge = row.querySelector('[data-misi-number]');
                    const textarea = row.querySelector('textarea');
                    if (badge) badge.textContent = String(index + 1);
                    if (textarea) textarea.placeholder = 'Tuliskan butir misi ke-' + (index + 1) + '...';
                });
            }

            if (misiList && misiAddBtn) {
                misiAddBtn.addEventListener('click', function() {
                    const count = misiList.querySelectorAll('[data-misi-row]').length + 1;
                    const row = document.createElement('div');
                    row.className = 'operator-misi-row';
                    row.setAttribute('data-misi-row', '');
                    row.innerHTML =
                        '<span class="operator-misi-badge" data-misi-number>' + count + '</span>' +
                        '<textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-' + count +
                        '..."></textarea>' +
                        '<button type="button" class="operator-misi-remove" data-misi-remove aria-label="Hapus butir misi">Hapus</button>';
                    misiList.appendChild(row);
                    refreshMisiNumbers();
                });

                misiList.addEventListener('click', function(event) {
                    const removeBtn = event.target.closest('[data-misi-remove]');
                    if (!removeBtn) return;

                    const rows = misiList.querySelectorAll('[data-misi-row]');
                    if (rows.length > 1) {
                        removeBtn.closest('[data-misi-row]')?.remove();
                        refreshMisiNumbers();
                    } else {
                        const textarea = rows[0]?.querySelector('textarea');
                        if (textarea) textarea.value = '';
                    }
                });
            }

            // Helper buka & tutup modal <dialog>
            function bukaDialog(dialogEl) {
                if (!dialogEl) return;
                if (typeof dialogEl.showModal === 'function') {
                    if (!dialogEl.open) dialogEl.showModal();
                } else {
                    dialogEl.setAttribute('open', '');
                }
            }

            function tutupDialog(dialogEl) {
                if (!dialogEl) return;
                if (typeof dialogEl.close === 'function') {
                    if (dialogEl.open) dialogEl.close();
                } else {
                    dialogEl.removeAttribute('open');
                }
            }

            document.querySelectorAll('[data-close-dialog]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const targetId = btn.getAttribute('data-close-dialog');
                    if (targetId) tutupDialog(document.getElementById(targetId));
                });
            });

            document.querySelectorAll('dialog.operator-school-dialog').forEach(function(dlg) {
                dlg.addEventListener('click', function(e) {
                    if (e.target === dlg) tutupDialog(dlg);
                });
            });

            // Dialog sukses / error dari session & validasi backend saat halaman dimuat
            const hasSessionStatus = @json(session()->has('status'));
            const hasBackendErrors = @json($errors->any());
            const dialogSukses = document.getElementById('dialog-sukses-sekolah');
            const dialogError = document.getElementById('dialog-error-sekolah');
            const dialogErrorList = document.getElementById('dialog-error-list');

            if (hasSessionStatus && dialogSukses) {
                bukaDialog(dialogSukses);
            } else if (hasBackendErrors && dialogError) {
                bukaDialog(dialogError);
            }

            // Validasi form + dialog konfirmasi sebelum submit
            const dialogKonfirmasi = document.getElementById('dialog-konfirmasi-sekolah');
            const dialogKonfirmasiJudul = document.getElementById('dialog-konfirmasi-judul');
            const dialogKonfirmasiDeskripsi = document.getElementById('dialog-konfirmasi-deskripsi');
            const btnKonfirmasiSimpan = document.getElementById('btn-konfirmasi-simpan-sekolah');
            let formMenungguKonfirmasi = null;

            function bersihkanErrorForm(form) {
                form.querySelectorAll('.js-client-error').forEach((el) => el.remove());
                form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
            }

            function tandaiFieldError(field, pesan) {
                field.classList.add('is-invalid');
                const wrapper = field.closest('.operator-school-field') || field.parentElement;
                if (wrapper && !wrapper.querySelector('.js-client-error')) {
                    const span = document.createElement('span');
                    span.className = 'field-error-msg js-client-error';
                    span.textContent = pesan;
                    wrapper.appendChild(span);
                }
            }

            function validasiFormSekolah(form) {
                bersihkanErrorForm(form);
                const errors = [];

                form.querySelectorAll('[required]').forEach(function(field) {
                    const nilai = field.value.trim();
                    const label = field.getAttribute('data-label') || field.name;

                    if (nilai === '') {
                        const pesan = label + ' wajib diisi.';
                        tandaiFieldError(field, pesan);
                        errors.push(pesan);
                        return;
                    }

                    const wajibDigit = parseInt(field.getAttribute('data-digits') || '0', 10);
                    if (wajibDigit > 0 && !new RegExp('^\\d{' + wajibDigit + '}$').test(nilai)) {
                        const pesan = label + ' harus terdiri dari tepat ' + wajibDigit + ' digit angka.';
                        tandaiFieldError(field, pesan);
                        errors.push(pesan);
                    }
                });

                const emailInput = form.querySelector('input[type="email"]');
                if (emailInput && emailInput.value.trim() !== '' && !emailInput.checkValidity()) {
                    const pesan = 'Format email resmi lembaga tidak valid.';
                    tandaiFieldError(emailInput, pesan);
                    errors.push(pesan);
                }

                // Validasi khusus tab Visi & Misi: minimal 1 butir misi terisi
                if (form.id === 'form-visi-misi-sekolah') {
                    const misiTextareas = Array.from(form.querySelectorAll('textarea[name="misi[]"]'));
                    const adaMisiTerisi = misiTextareas.some((ta) => ta.value.trim() !== '');
                    if (!adaMisiTerisi) {
                        errors.push('Daftar misi madrasah wajib diisi minimal 1 butir.');
                        if (misiTextareas[0]) {
                            misiTextareas[0].classList.add('is-invalid');
                        }
                    }
                }

                return errors;
            }

            document.querySelectorAll('form.operator-school-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const daftarError = validasiFormSekolah(form);
                    if (daftarError.length > 0) {
                        if (dialogErrorList) {
                            dialogErrorList.innerHTML = '';
                            daftarError.forEach(function(pesan) {
                                const li = document.createElement('li');
                                li.textContent = pesan;
                                dialogErrorList.appendChild(li);
                            });
                        }
                        bukaDialog(dialogError);
                        return;
                    }

                    formMenungguKonfirmasi = form;
                    if (dialogKonfirmasiJudul) {
                        dialogKonfirmasiJudul.textContent =
                            form.getAttribute('data-confirm-title') || 'Simpan Perubahan?';
                    }
                    if (dialogKonfirmasiDeskripsi) {
                        dialogKonfirmasiDeskripsi.textContent =
                            form.getAttribute('data-confirm-desc') ||
                            'Pastikan seluruh data sudah sesuai sebelum disimpan.';
                    }
                    bukaDialog(dialogKonfirmasi);
                });
            });

            if (btnKonfirmasiSimpan) {
                btnKonfirmasiSimpan.addEventListener('click', function() {
                    const targetForm = formMenungguKonfirmasi;
                    tutupDialog(dialogKonfirmasi);
                    formMenungguKonfirmasi = null;
                    if (targetForm) {
                        targetForm.submit();
                    }
                });
            }
        });
    </script>
@endsection

@extends('operator.layout')
@section('title', 'Tambah Siswa')
@section('content')
    @php
        $opsiJenisKelamin = $opsiJenisKelamin ?? [];
        $opsiStatusMasuk = $opsiStatusMasuk ?? collect();
        $opsiPekerjaan = $opsiPekerjaan ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
    @endphp

    <style>
        .operator-student-create {
            font-size: 14px;
            line-height: 1.6;
            color: #263b53;
        }

        .operator-student-create .operator-student-back {
            font-size: 13.5px;
            font-weight: 600;
            line-height: 1.5;
            min-height: 36px;
            padding: 4px 0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #206bc7;
            text-decoration: none;
            transition: color .15s ease;
        }

        .operator-student-create .operator-student-back:hover {
            color: #173b66;
            text-decoration: underline;
        }

        .operator-student-create h1 {
            font-size: clamp(24px, 2.4vw, 28px);
            line-height: 1.25;
            margin-top: 8px;
            font-weight: 700;
            color: #173b66 !important;
        }

        .operator-student-create .operator-subtitle {
            font-size: 14px;
            line-height: 1.55;
            color: #60758d;
        }

        .operator-student-create .operator-student-step {
            background: #ffffff;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            padding: 20px 22px;
            box-shadow: none;
        }

        .operator-student-create .operator-student-step>header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid #e5ebf2;
        }

        .operator-student-create .operator-student-step>header h2 {
            font-size: 18px;
            line-height: 1.35;
            font-weight: 700;
            color: #173b66 !important;
            margin: 0;
        }

        .operator-student-create .operator-student-step>header p {
            font-size: 13.5px;
            line-height: 1.5;
            color: #60758d;
            margin: 4px 0 0;
        }

        .operator-student-create .operator-student-step>header span {
            display: inline-flex;
            align-items: center;
            padding: 4px 11px;
            border-radius: 999px;
            background: #eaf2ff;
            border: 1px solid #cfe1fb;
            color: #1b579b;
            font-size: 12px;
            line-height: 1.2;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .operator-student-create .operator-student-fields>label,
        .operator-student-create .operator-student-fields>div {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 6px;
        }

        .operator-student-create .operator-student-fields label {
            font-size: 13px;
            line-height: 1.4;
            font-weight: 600;
            color: #405875;
        }

        .operator-student-create .operator-student-fields label b {
            color: #dc2626;
            font-weight: 700;
            margin-left: 2px;
        }

        .operator-student-create .operator-student-fields input,
        .operator-student-create .operator-student-fields select,
        .operator-student-create .operator-student-fields textarea {
            width: 100%;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.5;
            color: #173b66;
            background: #ffffff;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            min-height: 40px;
            padding: 8px 12px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .operator-student-create .operator-student-fields :is(input, select, textarea):focus {
            outline: 0;
            border-color: #206bc7;
            box-shadow: 0 0 0 3px rgba(32, 107, 199, .12);
        }

        .operator-student-create .operator-student-fields textarea {
            min-height: 84px;
        }

        .operator-student-create .operator-student-fields input::placeholder,
        .operator-student-create .operator-student-fields textarea::placeholder {
            color: #8aa0b8;
            font-size: 13.5px;
            font-weight: 400;
        }

        .operator-student-create .is-invalid {
            border-color: #b63a37 !important;
            background-color: #fff !important;
        }

        .operator-student-create .field-error-msg {
            display: block;
            margin-top: 2px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            color: #a62d2a;
        }

        .operator-student-create .operator-alert-box {
            margin: 14px 0 18px;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.55;
        }

        .operator-student-create .operator-alert-box.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .operator-student-create .operator-alert-box.status {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .operator-student-create .operator-alert-box ul {
            margin: 6px 0 0 20px;
            padding: 0;
        }

        .operator-student-create .operator-student-uploads {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }

        .operator-student-create .operator-student-uploads>label {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            padding: 16px;
            border: 1.5px dashed #bfd6f4;
            border-radius: 10px;
            background: #f8fbff;
            cursor: pointer;
            transition: border-color .15s ease, background-color .15s ease;
        }

        .operator-student-create .operator-student-uploads>label:hover {
            border-color: #206bc7;
            background: #edf4fc;
        }

        .operator-student-create .operator-student-uploads strong {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            color: #173b66;
        }

        .operator-student-create .operator-student-uploads small,
        .operator-student-create .operator-student-uploads input[type="file"] {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.5;
            color: #60758d;
        }

        .operator-student-create .operator-student-uploads input[type="file"]::file-selector-button {
            padding: 6px 12px;
            margin-right: 10px;
            border: 1px solid #cbd8e7;
            border-radius: 7px;
            background: #ffffff;
            color: #206bc7;
            font: 600 13px 'Inter', sans-serif;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease;
        }

        .operator-student-create .operator-student-uploads input[type="file"]::file-selector-button:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
        }

        .operator-student-create .operator-student-create-actions a,
        .operator-student-create .operator-student-create-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.4;
            min-height: 42px;
            padding: 0 18px;
            border-radius: 8px;
            border: 1px solid #cbd8e7;
            background: #ffffff;
            color: #405875;
            text-decoration: none;
            cursor: pointer;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .operator-student-create .operator-student-create-actions a:hover,
        .operator-student-create .operator-student-create-actions button:not(.primary):hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #206bc7;
        }

        .operator-student-create .operator-student-create-actions button.primary {
            border-color: #206bc7;
            background: #206bc7;
            color: #ffffff;
        }

        .operator-student-create .operator-student-create-actions button.primary:hover {
            border-color: #1956a3;
            background: #1956a3;
            color: #ffffff;
        }
    </style>

    <section class="operator-student-create">
        <a class="operator-student-back" href="{{ route('operator.siswa.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
                <path d="M20 12H9" />
            </svg>
            Kembali ke Data Siswa
        </a>

        <h1>Formulir Tambah Data Siswa</h1>
        <p class="operator-subtitle">
            Anda dapat menyimpan sebagai <strong>Draf</strong> terlebih dahulu (minimal mengisi <strong>Nama
                Lengkap</strong>)
            atau langsung menandai <strong>Terverifikasi</strong> bila seluruh data wajib bertanda (<b>*</b>) sudah lengkap.
        </p>

        @if (session('status'))
            <div class="operator-alert-box status" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="operator-alert-box error" role="alert">
                <strong>Formulir belum dapat disimpan. Periksa kembali isian berikut:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="client-validation-alert" class="operator-alert-box error" role="alert" style="display: none;"></div>

        <form id="form-tambah-siswa" method="POST" action="{{ route('operator.siswa.store') }}"
            enctype="multipart/form-data" class="operator-student-create-form" novalidate>
            @csrf

            <section class="operator-student-step">
                <header>
                    <div>
                        <h2>Identitas Akademik &amp; Registrasi</h2>
                        <p>Nomor induk siswa, tahun masuk, status masuk, dan penempatan rombel awal</p>
                    </div>
                    <span>Bagian 1/4</span>
                </header>

                <div class="operator-student-fields operator-student-academic">
                    <label>
                        <span>NIS Lokal (Opsional)</span>
                        <input type="text" name="nis" value="{{ old('nis') }}" maxlength="20"
                            class="@error('nis') is-invalid @enderror" placeholder="Contoh: 2526001">
                        @error('nis')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>NISN (10 digit) <b>*</b></span>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" inputmode="numeric"
                            data-required-verify="NISN (10 digit)" data-digit-length="10"
                            class="@error('nisn') is-invalid @enderror" placeholder="10 digit nomor NISN">
                        @error('nisn')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Tahun Masuk / Angkatan <b>*</b></span>
                        <input type="number" name="tahun_masuk" value="{{ old('tahun_masuk', now()->year) }}"
                            min="1900" max="{{ (int) now()->format('Y') + 1 }}"
                            data-required-verify="Tahun Masuk / Angkatan"
                            class="@error('tahun_masuk') is-invalid @enderror">
                        @error('tahun_masuk')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="space-y-2">
                        <label for="status_masuk_input">
                            <span>Status Masuk <b>*</b></span>
                        </label>
                        <input type="text" id="status_masuk_input" name="status_masuk_input" list="daftar-status-masuk"
                            value="{{ old('status_masuk_input') }}" maxlength="100" autocomplete="off"
                            data-required-verify="Status Masuk" class="@error('status_masuk_input') is-invalid @enderror"
                            placeholder="Ketik atau pilih status masuk (misal: Siswa Baru, Pindahan)">
                        <datalist id="daftar-status-masuk">
                            @foreach ($opsiStatusMasuk as $item)
                                <option value="{{ $item->label }}"></option>
                            @endforeach
                        </datalist>
                        @error('status_masuk_input')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="rombel_input">
                            <span>Rombel Awal (Opsional)</span>
                        </label>
                        <input type="text" id="rombel_input" name="rombel_input" list="daftar-rombel"
                            value="{{ old('rombel_input') }}" maxlength="50" autocomplete="off"
                            class="@error('rombel_input') is-invalid @enderror"
                            placeholder="Ketik atau pilih rombel (misal: 1A, 4B)">
                        <datalist id="daftar-rombel">
                            @foreach ($daftarRombel as $rombel)
                                <option value="{{ $rombel->nama }}"></option>
                            @endforeach
                        </datalist>
                        @error('rombel_input')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <label>
                        <span>Nomor KIP / PIP (Opsional)</span>
                        <input type="text" name="nomor_kip_pip" value="{{ old('nomor_kip_pip') }}" maxlength="50"
                            class="@error('nomor_kip_pip') is-invalid @enderror" placeholder="Nomor KIP/PIP jika ada">
                        @error('nomor_kip_pip')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            </section>

            <section class="operator-student-step">
                <header>
                    <div>
                        <h2>Biodata Diri Siswa</h2>
                        <p>Data kependudukan sipil berdasarkan Kartu Keluarga (KK) &amp; Akta Kelahiran</p>
                    </div>
                    <span>Bagian 2/4</span>
                </header>

                <div class="operator-student-fields operator-student-biodata">
                    <label>
                        <span>Nama Lengkap Sesuai Akta <b>*</b></span>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                            data-required-draft="Nama Lengkap Siswa" data-required-verify="Nama Lengkap Siswa"
                            class="@error('nama_lengkap') is-invalid @enderror"
                            placeholder="Masukkan nama lengkap siswa...">
                        @error('nama_lengkap')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>NIK Siswa (16 digit) <b>*</b></span>
                        <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                            inputmode="numeric" data-required-verify="NIK Siswa (16 digit)" data-digit-length="16"
                            class="@error('nik') is-invalid @enderror" placeholder="16 digit NIK sesuai KK">
                        @error('nik')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Tempat Lahir <b>*</b></span>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                            data-required-verify="Tempat Lahir" class="@error('tempat_lahir') is-invalid @enderror"
                            placeholder="Kota / Kabupaten">
                        @error('tempat_lahir')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Tanggal Lahir <b>*</b></span>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                            max="{{ now()->toDateString() }}" data-required-verify="Tanggal Lahir"
                            class="@error('tanggal_lahir') is-invalid @enderror">
                        @error('tanggal_lahir')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Jenis Kelamin <b>*</b></span>
                        <select name="jenis_kelamin" data-required-verify="Jenis Kelamin"
                            class="@error('jenis_kelamin') is-invalid @enderror">
                            <option value="">Pilih Jenis Kelamin</option>
                            @foreach ($opsiJenisKelamin as $kodeJk => $labelJk)
                                <option value="{{ $kodeJk }}" @selected(old('jenis_kelamin') === $kodeJk)>
                                    {{ $labelJk }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis_kelamin')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Kebutuhan Khusus (Opsional)</span>
                        <input type="text" name="kebutuhan_khusus" value="{{ old('kebutuhan_khusus') }}"
                            class="@error('kebutuhan_khusus') is-invalid @enderror"
                            placeholder="Kosongkan jika tidak ada">
                        @error('kebutuhan_khusus')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Disabilitas (Opsional)</span>
                        <input type="text" name="disabilitas" value="{{ old('disabilitas') }}"
                            class="@error('disabilitas') is-invalid @enderror" placeholder="Kosongkan jika tidak ada">
                        @error('disabilitas')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="wide">
                        <span>Alamat Tempat Tinggal Lengkap <b>*</b></span>
                        <textarea name="alamat" rows="2" data-required-verify="Alamat Tempat Tinggal Lengkap"
                            class="@error('alamat') is-invalid @enderror" placeholder="Nama jalan, RT/RW, Dusun, Desa/Kelurahan, Kecamatan">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            </section>

            <section class="operator-student-step">
                <header>
                    <div>
                        <h2>Data Orang Tua / Wali Murid</h2>
                        <p>Data penanggung jawab siswa untuk pelaporan dan kontak resmi</p>
                    </div>
                    <span>Bagian 3/4</span>
                </header>

                <div class="operator-student-fields operator-student-parents">
                    <label>
                        <span>Nama Lengkap Ayah Kandung <b>*</b></span>
                        <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}"
                            data-required-verify="Nama Lengkap Ayah Kandung"
                            class="@error('nama_ayah') is-invalid @enderror" placeholder="Nama ayah...">
                        @error('nama_ayah')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>NIK Ayah (16 digit, Opsional)</span>
                        <input type="text" name="nik_ayah" value="{{ old('nik_ayah') }}" maxlength="16"
                            inputmode="numeric" data-digit-length="16" class="@error('nik_ayah') is-invalid @enderror"
                            placeholder="16 digit NIK ayah">
                        @error('nik_ayah')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <div class="space-y-2">
                        <label for="pekerjaan_ayah_input">
                            <span>Pekerjaan Ayah (Opsional)</span>
                        </label>
                        <input type="text" id="pekerjaan_ayah_input" name="pekerjaan_ayah_input"
                            list="daftar-pekerjaan-ayah" value="{{ old('pekerjaan_ayah_input') }}" maxlength="100"
                            autocomplete="off" class="@error('pekerjaan_ayah_input') is-invalid @enderror"
                            placeholder="Ketik atau pilih pekerjaan ayah (misal: Petani, Pedagang, Guru)">
                        <datalist id="daftar-pekerjaan-ayah">
                            @foreach ($opsiPekerjaan as $pekerjaan)
                                <option value="{{ $pekerjaan->label }}"></option>
                            @endforeach
                        </datalist>
                        @error('pekerjaan_ayah_input')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <label>
                        <span>Nama Lengkap Ibu Kandung <b>*</b></span>
                        <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}"
                            data-required-verify="Nama Lengkap Ibu Kandung"
                            class="@error('nama_ibu') is-invalid @enderror" placeholder="Nama ibu...">
                        @error('nama_ibu')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>NIK Ibu (16 digit, Opsional)</span>
                        <input type="text" name="nik_ibu" value="{{ old('nik_ibu') }}" maxlength="16"
                            inputmode="numeric" data-digit-length="16" class="@error('nik_ibu') is-invalid @enderror"
                            placeholder="16 digit NIK ibu">
                        @error('nik_ibu')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Nama Wali (Opsional)</span>
                        <input type="text" name="nama_wali" value="{{ old('nama_wali') }}"
                            class="@error('nama_wali') is-invalid @enderror" placeholder="Nama wali jika ada">
                        @error('nama_wali')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <span>Nomor WhatsApp / HP Orang Tua <b>*</b></span>
                        <input type="tel" name="no_whatsapp_orang_tua" value="{{ old('no_whatsapp_orang_tua') }}"
                            data-required-verify="Nomor WhatsApp / HP Orang Tua"
                            class="@error('no_whatsapp_orang_tua') is-invalid @enderror"
                            placeholder="Contoh: 081234567890">
                        @error('no_whatsapp_orang_tua')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            </section>

            <section class="operator-student-step">
                <header>
                    <div>
                        <h2>Pasfoto &amp; Berkas Pelengkap (Opsional)</h2>
                        <p>Arsip digital pasfoto, Kartu Keluarga, dan Akta Kelahiran siswa</p>
                    </div>
                    <span>Bagian 4/4</span>
                </header>

                <div class="operator-student-uploads">
                    <label>
                        <strong>Pasfoto Resmi (3x4)</strong>
                        <small>Format JPG, JPEG, PNG, atau WEBP (maks. 3 MB)</small>
                        <input type="file" name="pasfoto" accept="image/jpeg,image/png,image/webp">
                        @error('pasfoto')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <strong>Kartu Keluarga (KK)</strong>
                        <small>Format PDF, JPG, JPEG, PNG, atau WEBP (maks. 5 MB)</small>
                        <input type="file" name="kartu_keluarga" accept=".pdf,image/jpeg,image/png,image/webp">
                        @error('kartu_keluarga')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>

                    <label>
                        <strong>Akta Kelahiran</strong>
                        <small>Format PDF, JPG, JPEG, PNG, atau WEBP (maks. 5 MB)</small>
                        <input type="file" name="akta_lahir" accept=".pdf,image/jpeg,image/png,image/webp">
                        @error('akta_lahir')
                            <span class="field-error-msg">{{ $message }}</span>
                        @enderror
                    </label>
                </div>
            </section>

            <div class="operator-student-create-actions">
                <a href="{{ route('operator.siswa.index') }}">Batal</a>
                <button type="submit" name="status_data" value="draft" class="secondary">
                    Simpan sebagai Draf
                </button>
                <button type="submit" name="status_data" value="terverifikasi" class="primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 11v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h9" />
                        <path d="m16 3 5 5-9 9-4 1 1-4z" />
                    </svg>
                    Simpan &amp; Verifikasi Data Siswa
                </button>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('form-tambah-siswa');
            const alertBox = document.getElementById('client-validation-alert');
            if (!form || !alertBox) return;

            function bersihkanErrorKlien() {
                alertBox.style.display = 'none';
                alertBox.innerHTML = '';
                form.querySelectorAll('.js-client-error').forEach(function(el) {
                    el.remove();
                });
                form.querySelectorAll('.is-invalid').forEach(function(el) {
                    el.classList.remove('is-invalid');
                });
            }

            function tandaiFieldError(field, pesan) {
                field.classList.add('is-invalid');
                const parent = field.closest('label, div');
                if (parent && !parent.querySelector('.js-client-error')) {
                    const span = document.createElement('span');
                    span.className = 'field-error-msg js-client-error';
                    span.textContent = pesan;
                    parent.appendChild(span);
                }
            }

            form.addEventListener('submit', function(e) {
                bersihkanErrorKlien();

                const submitter = e.submitter;
                const modeStatus = submitter && submitter.name === 'status_data' ?
                    submitter.value :
                    'terverifikasi';
                const isVerifikasi = modeStatus === 'terverifikasi';

                const daftarError = [];
                let fieldPertamaError = null;

                // Cek format digit (NISN 10 digit, NIK 16 digit) bila diisi
                form.querySelectorAll('[data-digit-length]').forEach(function(field) {
                    const nilai = field.value.trim();
                    const wajibDigit = parseInt(field.getAttribute('data-digit-length') || '0', 10);
                    if (nilai !== '' && !new RegExp('^\\d{' + wajibDigit + '}$').test(nilai)) {
                        const label = field.getAttribute('data-required-verify') || field.name;
                        const pesan = label + ' harus terdiri dari tepat ' + wajibDigit +
                            ' digit angka.';
                        tandaiFieldError(field, pesan);
                        daftarError.push(pesan);
                        if (!fieldPertamaError) fieldPertamaError = field;
                    }
                });

                const selectorWajib = isVerifikasi ? '[data-required-verify]' : '[data-required-draft]';
                form.querySelectorAll(selectorWajib).forEach(function(field) {
                    const nilai = field.value.trim();
                    if (nilai === '') {
                        const label = isVerifikasi ?
                            field.getAttribute('data-required-verify') :
                            field.getAttribute('data-required-draft');
                        const pesan = isVerifikasi ?
                            label + ' wajib diisi untuk verifikasi (atau simpan sebagai Draf).' :
                            label + ' wajib diisi meskipun disimpan sebagai Draf.';
                        tandaiFieldError(field, pesan);
                        daftarError.push(pesan);
                        if (!fieldPertamaError) fieldPertamaError = field;
                    }
                });

                if (daftarError.length > 0) {
                    e.preventDefault();

                    const judul = isVerifikasi ?
                        'Data belum lengkap untuk diverifikasi. Lengkapi seluruh kolom wajib (*) di bawah ini, atau klik "Simpan sebagai Draf" jika sebagian data (seperti Tempat Lahir) belum tersedia:' :
                        'Formulir belum dapat disimpan sebagai Draf karena masih kosong:';

                    const ul = document.createElement('ul');
                    daftarError.forEach(function(msg) {
                        const li = document.createElement('li');
                        li.textContent = msg;
                        ul.appendChild(li);
                    });

                    const strong = document.createElement('strong');
                    strong.textContent = judul;

                    alertBox.appendChild(strong);
                    alertBox.appendChild(ul);
                    alertBox.style.display = 'block';

                    if (fieldPertamaError) {
                        fieldPertamaError.focus({
                            preventScroll: true
                        });
                        fieldPertamaError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    } else {
                        alertBox.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }
            });
        });
    </script>
@endsection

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
            font-size: 16px;
            line-height: 1.6;
            color: #0f172a;
        }

        .operator-student-create .operator-student-back {
            font-size: 15px;
            line-height: 1.5;
            min-height: 42px;
            padding: 6px 10px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .operator-student-create h1 {
            font-size: clamp(1.6rem, 2.6vw, 2rem);
            line-height: 1.25;
            margin-top: 8px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-student-create .operator-subtitle {
            font-size: 15.5px;
            line-height: 1.6;
            color: #475569;
        }

        .operator-student-create .operator-student-step>header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
        }

        .operator-student-create .operator-student-step>header h2 {
            font-size: 1.25rem;
            line-height: 1.35;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-student-create .operator-student-step>header p {
            font-size: 15px;
            line-height: 1.5;
            color: #64748b;
        }

        .operator-student-create .operator-student-step>header span {
            font-size: 14px;
            line-height: 1.4;
            font-weight: 600;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .operator-student-create .operator-student-fields>label,
        .operator-student-create .operator-student-fields>div {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .operator-student-create .operator-student-fields label {
            font-size: 19px;
            line-height: 1.45;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-student-create .operator-student-fields label b {
            color: #dc2626;
            font-weight: 700;
            margin-left: 3px;
        }

        .operator-student-create .operator-student-fields input,
        .operator-student-create .operator-student-fields select,
        .operator-student-create .operator-student-fields textarea {
            font-size: 16.5px;
            line-height: 1.5;
            color: #0f172a;
            min-height: 46px;
            padding: 10px 14px;
        }

        .operator-student-create .operator-student-fields textarea {
            min-height: 88px;
        }

        .operator-student-create .operator-student-fields input::placeholder,
        .operator-student-create .operator-student-fields textarea::placeholder {
            color: #94a3b8;
            font-size: 15px;
            font-weight: 400;
        }

        .operator-student-create .operator-student-uploads {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .operator-student-create .operator-student-uploads>label {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
            padding: 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            cursor: pointer;
        }

        .operator-student-create .operator-student-uploads strong {
            font-size: 16px;
            line-height: 1.45;
            color: #0f172a;
        }

        .operator-student-create .operator-student-uploads small,
        .operator-student-create .operator-student-uploads input[type="file"] {
            font-size: 14px;
            line-height: 1.5;
            color: #475569;
        }

        .operator-student-create .operator-student-create-actions a,
        .operator-student-create .operator-student-create-actions button {
            font-size: 15.5px;
            line-height: 1.4;
            min-height: 46px;
            padding: 10px 18px;
        }

        .operator-student-create [role="status"],
        .operator-student-create [role="alert"] {
            font-size: 15.5px;
            line-height: 1.6;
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
        <p class="operator-subtitle">Anda dapat menyimpan sebagai <strong>Draf</strong> terlebih dahulu atau langsung
            menandai <strong>Terverifikasi</strong> bila seluruh data wajib bertanda (<b>*</b>) sudah lengkap.</p>

        @if (session('status'))
            <div role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert">
                <strong>Periksa kembali isian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('operator.siswa.store') }}" enctype="multipart/form-data"
            class="operator-student-create-form">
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
                            placeholder="Contoh: 2526001">
                    </label>

                    <label>
                        <span>NISN (10 digit) <b>*</b></span>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10" inputmode="numeric"
                            placeholder="10 digit nomor NISN">
                    </label>

                    <label>
                        <span>Tahun Masuk / Angkatan</span>
                        <input type="number" name="tahun_masuk" value="{{ old('tahun_masuk', now()->year) }}"
                            min="1900" max="{{ (int) now()->format('Y') + 1 }}">
                    </label>

                    <div class="space-y-2">
                        <label for="status_masuk_input">
                            <span>Status Masuk</span>
                        </label>
                        <input type="text" id="status_masuk_input" name="status_masuk_input" list="daftar-status-masuk"
                            value="{{ old('status_masuk_input') }}" maxlength="100" autocomplete="off"
                            placeholder="Ketik atau pilih status masuk (misal: Siswa Baru, Pindahan)">
                        <datalist id="daftar-status-masuk">
                            @foreach ($opsiStatusMasuk as $item)
                                <option value="{{ $item->label }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="space-y-2">
                        <label for="rombel_input">
                            <span>Rombel Awal (Opsional)</span>
                        </label>
                        <input type="text" id="rombel_input" name="rombel_input" list="daftar-rombel"
                            value="{{ old('rombel_input') }}" maxlength="50" autocomplete="off"
                            placeholder="Ketik atau pilih rombel (misal: 1A, 4B)">
                        <datalist id="daftar-rombel">
                            @foreach ($daftarRombel as $rombel)
                                <option value="{{ $rombel->nama }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <label>
                        <span>Nomor KIP / PIP (Opsional)</span>
                        <input type="text" name="nomor_kip_pip" value="{{ old('nomor_kip_pip') }}" maxlength="50"
                            placeholder="Nomor KIP/PIP jika ada">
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
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                            placeholder="Masukkan nama lengkap siswa...">
                    </label>

                    <label>
                        <span>NIK Siswa (16 digit) <b>*</b></span>
                        <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" inputmode="numeric"
                            placeholder="16 digit NIK sesuai KK">
                    </label>

                    <label>
                        <span>Tempat Lahir <b>*</b></span>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                            placeholder="Kota / Kabupaten">
                    </label>

                    <label>
                        <span>Tanggal Lahir <b>*</b></span>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                            max="{{ now()->toDateString() }}">
                    </label>

                    <label>
                        <span>Jenis Kelamin <b>*</b></span>
                        <select name="jenis_kelamin">
                            <option value="">Pilih Jenis Kelamin</option>
                            @foreach ($opsiJenisKelamin as $kodeJk => $labelJk)
                                <option value="{{ $kodeJk }}" @selected(old('jenis_kelamin') === $kodeJk)>
                                    {{ $labelJk }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <label>
                        <span>Kebutuhan Khusus (Opsional)</span>
                        <input type="text" name="kebutuhan_khusus" value="{{ old('kebutuhan_khusus') }}"
                            placeholder="Kosongkan jika tidak ada">
                    </label>

                    <label>
                        <span>Disabilitas (Opsional)</span>
                        <input type="text" name="disabilitas" value="{{ old('disabilitas') }}"
                            placeholder="Kosongkan jika tidak ada">
                    </label>

                    <label class="wide">
                        <span>Alamat Tempat Tinggal Lengkap</span>
                        <textarea name="alamat" rows="2" placeholder="Nama jalan, RT/RW, Dusun, Desa/Kelurahan, Kecamatan">{{ old('alamat') }}</textarea>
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
                        <span>Nama Lengkap Ayah Kandung</span>
                        <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}"
                            placeholder="Nama ayah...">
                    </label>

                    <label>
                        <span>NIK Ayah (16 digit, Opsional)</span>
                        <input type="text" name="nik_ayah" value="{{ old('nik_ayah') }}" maxlength="16"
                            inputmode="numeric" placeholder="16 digit NIK ayah">
                    </label>

                    <div class="space-y-2">
                        <label for="pekerjaan_ayah_input">
                            <span>Pekerjaan Ayah</span>
                        </label>
                        <input type="text" id="pekerjaan_ayah_input" name="pekerjaan_ayah_input"
                            list="daftar-pekerjaan-ayah" value="{{ old('pekerjaan_ayah_input') }}" maxlength="100"
                            autocomplete="off"
                            placeholder="Ketik atau pilih pekerjaan ayah (misal: Petani, Pedagang, Guru)">
                        <datalist id="daftar-pekerjaan-ayah">
                            @foreach ($opsiPekerjaan as $pekerjaan)
                                <option value="{{ $pekerjaan->label }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <label>
                        <span>Nama Lengkap Ibu Kandung <b>*</b></span>
                        <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}" placeholder="Nama ibu...">
                    </label>

                    <label>
                        <span>NIK Ibu (16 digit, Opsional)</span>
                        <input type="text" name="nik_ibu" value="{{ old('nik_ibu') }}" maxlength="16"
                            inputmode="numeric" placeholder="16 digit NIK ibu">
                    </label>

                    <label>
                        <span>Nama Wali (Opsional)</span>
                        <input type="text" name="nama_wali" value="{{ old('nama_wali') }}"
                            placeholder="Nama wali jika ada">
                    </label>

                    <label>
                        <span>Nomor WhatsApp / HP Orang Tua</span>
                        <input type="tel" name="no_whatsapp_orang_tua" value="{{ old('no_whatsapp_orang_tua') }}"
                            placeholder="Contoh: 081234567890">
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
                        <small>Format JPG, JPEG, PNG, atau WEBP</small>
                        <input type="file" name="pasfoto" accept="image/jpeg,image/png,image/webp">
                    </label>

                    <label>
                        <strong>Kartu Keluarga (KK)</strong>
                        <small>Format PDF, JPG, JPEG, PNG, atau WEBP</small>
                        <input type="file" name="kartu_keluarga" accept=".pdf,image/jpeg,image/png,image/webp">
                    </label>

                    <label>
                        <strong>Akta Kelahiran</strong>
                        <small>Format PDF, JPG, JPEG, PNG, atau WEBP</small>
                        <input type="file" name="akta_lahir" accept=".pdf,image/jpeg,image/png,image/webp">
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
@endsection

@extends('operator.layout')
@section('title', 'Kelola / Edit Data Pegawai')
@section('content')
    @php
        /** @var \App\Models\Pegawai $pegawai */
        $formAction = route('operator.pegawai.update', $pegawai);
        $jkSaatIni = old('jenis_kelamin', $pegawai->jenis_kelamin?->value ?? (string) ($pegawai->jenis_kelamin ?? ''));
        $sertifikasiSaatIni = old(
            'status_sertifikasi',
            isset($pegawai->bersertifikasi) ? ($pegawai->bersertifikasi ? 'sudah' : 'belum') : '',
        );
        $noHpSaatIni = old('no_hp_wa', $pegawai->no_hp_wa ?? ($pegawai->no_hp ?? ''));
        $alamatSaatIni = old('alamat_domisili', $pegawai->alamat_domisili ?? ($pegawai->alamat ?? ''));
        $mapelSaatIni = old(
            'mata_pelajaran_diampu',
            $pegawai->mata_pelajaran_diampu ?? ($pegawai->mata_pelajaran ?? ''),
        );
        $skSaatIni = old('nomor_sk_pengangkatan', $pegawai->nomor_sk_pengangkatan ?? ($pegawai->nomor_sk ?? ''));
        $rombelWaliList = $pegawai->rombelWali ?? collect();
    @endphp

    <style>
        .operator-teacher-edit {
            font-size: 16px;
            line-height: 1.65;
            color: #0f172a;
        }

        .operator-teacher-edit .operator-teacher-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 0 14px;
            border-radius: 8px;
            border: 1px solid #cbd8e7;
            background: #ffffff;
            color: #405875;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }

        .operator-teacher-edit .operator-teacher-back:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #206bc7;
        }

        .operator-teacher-edit .operator-teacher-edit-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin: 14px 0 22px;
        }

        .operator-teacher-edit h1 {
            font-size: clamp(24px, 2.4vw, 28px);
            line-height: 1.25;
            margin: 0;
            font-weight: 700;
            color: #173b66 !important;
        }

        .operator-teacher-edit .operator-subtitle {
            margin: 6px 0 0;
            font-size: 14px;
            color: #60758d;
        }

        .operator-teacher-edit .operator-teacher-edit-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 24px;
            align-items: start;
        }

        .operator-teacher-edit .operator-teacher-edit-main,
        .operator-teacher-edit .operator-teacher-edit-side {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .operator-teacher-edit .operator-teacher-card {
            background: #ffffff;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            padding: 20px 22px;
            box-shadow: none;
        }

        .operator-teacher-edit .operator-teacher-card>header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e5ebf2;
        }

        .operator-teacher-edit .operator-teacher-card>header h2 {
            font-size: 18px;
            line-height: 1.35;
            font-weight: 700;
            color: #173b66 !important;
            margin: 0;
        }

        .operator-teacher-edit .operator-teacher-card>header p {
            font-size: 13.5px;
            line-height: 1.5;
            color: #60758d;
            margin: 4px 0 0;
        }

        .operator-teacher-edit .operator-teacher-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .operator-teacher-edit .operator-teacher-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            line-height: 1.4;
            font-weight: 600;
            color: #405875;
            margin: 0;
        }

        .operator-teacher-edit .operator-teacher-field.wide {
            grid-column: 1 / -1;
        }

        .operator-teacher-edit .operator-teacher-field b,
        .operator-teacher-edit .operator-teacher-field legend b {
            color: #dc2626;
            margin-left: 2px;
        }

        .operator-teacher-edit .operator-teacher-field small {
            font-size: 12.5px;
            font-weight: 400;
            color: #60758d;
        }

        .operator-teacher-edit .operator-teacher-field input[type="text"],
        .operator-teacher-edit .operator-teacher-field input[type="date"],
        .operator-teacher-edit .operator-teacher-field input[type="tel"],
        .operator-teacher-edit .operator-teacher-field input[type="email"],
        .operator-teacher-edit .operator-teacher-field select,
        .operator-teacher-edit .operator-teacher-field textarea {
            font-size: 14px;
            line-height: 1.5;
            font-weight: 400;
            color: #173b66;
            background: #ffffff;
            border: 1px solid #cfdbe8;
            border-radius: 8px;
            min-height: 40px;
            padding: 8px 12px;
            width: 100%;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .operator-teacher-edit .operator-teacher-field textarea {
            min-height: 84px;
        }

        .operator-teacher-edit .operator-teacher-field input:focus,
        .operator-teacher-edit .operator-teacher-field select:focus,
        .operator-teacher-edit .operator-teacher-field textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #206bc7;
            box-shadow: 0 0 0 3px rgba(32, 107, 199, .12);
        }

        .operator-teacher-edit fieldset.operator-teacher-field {
            border: 0;
            padding: 0;
            margin: 0;
            gap: 8px;
        }

        .operator-teacher-edit fieldset.operator-teacher-field legend {
            font-size: 13px;
            font-weight: 600;
            color: #405875;
            margin-bottom: 6px;
            padding: 0;
        }

        .operator-teacher-edit fieldset.operator-teacher-field>label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 500;
            color: #1e293b;
            margin-right: 18px;
            margin-bottom: 4px;
            cursor: pointer;
        }

        .operator-teacher-edit .operator-teacher-meta-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            font-size: 14.5px;
        }

        .operator-teacher-edit .operator-teacher-meta-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .operator-teacher-edit .operator-teacher-meta-row span {
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .operator-teacher-edit .operator-teacher-meta-row strong {
            font-size: 15px;
            color: #0f172a;
        }

        .operator-teacher-edit .operator-teacher-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
            padding: 20px 14px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            cursor: pointer;
        }

        .operator-teacher-edit .operator-teacher-upload input[type="file"] {
            display: none;
        }

        .operator-teacher-edit .operator-teacher-pick {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 600;
        }

        .operator-teacher-edit .operator-teacher-actions {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 8px;
        }

        .operator-teacher-edit .operator-teacher-actions a,
        .operator-teacher-edit .operator-teacher-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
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

        .operator-teacher-edit .operator-teacher-actions a:hover,
        .operator-teacher-edit .operator-teacher-actions button:not(.primary):hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #206bc7;
        }

        .operator-teacher-edit .operator-teacher-actions button.primary {
            border-color: #206bc7;
            background: #206bc7;
            color: #ffffff;
        }

        .operator-teacher-edit .operator-teacher-actions button.primary:hover {
            border-color: #1956a3;
            background: #1956a3;
            color: #ffffff;
        }

        @media (max-width: 960px) {
            .operator-teacher-edit .operator-teacher-edit-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .operator-teacher-edit .operator-teacher-card {
                padding: 18px 16px;
            }

            .operator-teacher-edit .operator-teacher-fields {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>

    <section class="operator-teacher-edit">
        <a class="operator-teacher-back" href="{{ route('operator.pegawai.index') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
                <path d="M20 12H9" />
            </svg>
            Kembali ke Data Pegawai
        </a>

        <div class="operator-teacher-edit-header">
            <div>
                <h1>Kelola &amp; Edit Data Pegawai</h1>
                <p class="operator-subtitle">
                    Perbarui identitas kepegawaian, biodata, kontak, penugasan, serta pantau akun login untuk
                    <strong>{{ $pegawai->nama_lengkap }}</strong>.
                </p>
            </div>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-medium text-emerald-800"
                role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-800" role="alert">
                <strong class="block font-semibold mb-1.5">Periksa kembali isian formulir:</strong>
                <ul class="list-disc list-inside space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="operator-teacher-edit-grid">
            @csrf
            @method('PUT')

            <div class="operator-teacher-edit-main">
                <section class="operator-teacher-card">
                    <header>
                        <div>
                            <h2>1. Identitas Pokok Kepegawaian</h2>
                            <p>Nomor identitas kedinasan dan kependudukan resmi pegawai</p>
                        </div>
                    </header>

                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field wide">
                            <span>Nama Lengkap beserta Gelar <b>*</b></span>
                            <input type="text" name="nama_lengkap"
                                value="{{ old('nama_lengkap', $pegawai->nama_lengkap) }}" required>
                            <small>Tuliskan nama lengkap sesuai SK atau ijazah dengan gelar akademik.</small>
                        </label>

                        <label class="operator-teacher-field">
                            <span>NIP (Nomor Induk Pegawai)</span>
                            <input type="text" name="nip" value="{{ old('nip', $pegawai->nip) }}" maxlength="18">
                        </label>

                        <label class="operator-teacher-field">
                            <span>NUPTK</span>
                            <input type="text" name="nuptk" value="{{ old('nuptk', $pegawai->nuptk) }}" maxlength="16">
                        </label>

                        <label class="operator-teacher-field">
                            <span>NIK (Nomor Induk Kependudukan) <b>*</b></span>
                            <input type="text" name="nik" value="{{ old('nik', $pegawai->nik) }}" maxlength="16">
                        </label>

                        <label class="operator-teacher-field">
                            <span>Status Kepegawaian <b>*</b></span>
                            <select name="status_kepegawaian_id">
                                <option value="">Pilih Status Kepegawaian</option>
                                @foreach ($opsiStatusKepegawaian ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('status_kepegawaian_id', $pegawai->status_kepegawaian_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="operator-teacher-field wide">
                            <span>Akun Pengguna Pegawai</span>
                            <select name="pengguna_id">
                                <option value="">Otomatis / Belum ditautkan</option>
                                @foreach ($daftarAkunGuru ?? collect() as $akun)
                                    <option value="{{ $akun->id }}" @selected((string) old('pengguna_id', $pegawai->pengguna_id) === (string) $akun->id)>
                                        {{ $akun->nama_lengkap ?? $akun->username }} ({{ $akun->username }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </section>

                <section class="operator-teacher-card">
                    <header>
                        <div>
                            <h2>2. Biodata Diri &amp; Kontak</h2>
                            <p>Informasi personal, pendidikan terakhir, dan alamat domisili</p>
                        </div>
                    </header>

                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field">
                            <span>Tempat Lahir</span>
                            <input type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $pegawai->tempat_lahir) }}">
                        </label>

                        <label class="operator-teacher-field">
                            <span>Tanggal Lahir</span>
                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $pegawai->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('Y-m-d') : '') }}">
                        </label>

                        <fieldset class="operator-teacher-field">
                            <legend>Jenis Kelamin <b>*</b></legend>
                            <label>
                                <input type="radio" name="jenis_kelamin" value="L" @checked(in_array($jkSaatIni, ['L', 'laki-laki'], true))>
                                Laki-laki
                            </label>
                            <label>
                                <input type="radio" name="jenis_kelamin" value="P" @checked(in_array($jkSaatIni, ['P', 'perempuan'], true))>
                                Perempuan
                            </label>
                        </fieldset>

                        <label class="operator-teacher-field">
                            <span>Pendidikan Terakhir <b>*</b></span>
                            <select name="pendidikan_terakhir_id">
                                <option value="">Pilih Jenjang Terakhir</option>
                                @foreach ($opsiPendidikan ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('pendidikan_terakhir_id', $pegawai->pendidikan_terakhir_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="operator-teacher-field">
                            <span>Program Studi / Jurusan</span>
                            <input type="text" name="program_studi"
                                value="{{ old('program_studi', $pegawai->program_studi) }}">
                        </label>

                        <label class="operator-teacher-field">
                            <span>Nomor HP / WhatsApp Aktif <b>*</b></span>
                            <input type="tel" name="no_hp_wa" value="{{ $noHpSaatIni }}">
                        </label>

                        <label class="operator-teacher-field">
                            <span>Email Resmi / Pribadi</span>
                            <input type="email" name="email" value="{{ old('email', $pegawai->email) }}">
                        </label>

                        <label class="operator-teacher-field wide">
                            <span>Alamat Domisili</span>
                            <textarea name="alamat_domisili">{{ $alamatSaatIni }}</textarea>
                        </label>
                    </div>
                </section>

                <section class="operator-teacher-card">
                    <header>
                        <div>
                            <h2>3. Penugasan &amp; Tugas Pokok Pegawai</h2>
                            <p>Peran struktural, mata pelajaran diampu, dan SK penugasan</p>
                        </div>
                    </header>

                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field">
                            <span>Jenis Pegawai / Tugas Pokok <b>*</b></span>
                            <select name="jenis_gtk_id">
                                <option value="">Pilih Penugasan Pokok</option>
                                @foreach ($opsiJenisGtk ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('jenis_gtk_id', $pegawai->jenis_gtk_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <label class="operator-teacher-field">
                            <span>Mata Pelajaran Diampu</span>
                            <input type="text" name="mata_pelajaran_diampu" value="{{ $mapelSaatIni }}">
                        </label>

                        <label class="operator-teacher-field">
                            <span>SK Pengangkatan / Penugasan</span>
                            <input type="text" name="nomor_sk_pengangkatan" value="{{ $skSaatIni }}">
                        </label>

                        <fieldset class="operator-teacher-field">
                            <legend>Status Sertifikasi Pendidik</legend>
                            <label>
                                <input type="radio" name="status_sertifikasi" value="sudah"
                                    @checked($sertifikasiSaatIni === 'sudah')>
                                Sudah Bersertifikasi
                            </label>
                            <label>
                                <input type="radio" name="status_sertifikasi" value="belum"
                                    @checked($sertifikasiSaatIni === 'belum')>
                                Belum Bersertifikasi
                            </label>
                        </fieldset>
                    </div>
                </section>
            </div>

            <aside class="operator-teacher-edit-side">
                <section class="operator-teacher-card">
                    <header>
                        <div>
                            <h2>Akun &amp; Penugasan Wali Kelas</h2>
                            <p>Status akun login dan rombel yang diampu</p>
                        </div>
                    </header>

                    <div class="operator-teacher-meta-list">
                        <div class="operator-teacher-meta-row">
                            <span>Username Akun</span>
                            <strong>{{ $pegawai->pengguna?->username ?? 'Akan dibuat otomatis saat disimpan' }}</strong>
                        </div>

                        <div class="operator-teacher-meta-row">
                            <span>Wali Kelas Rombel</span>
                            <strong>
                                {{ $rombelWaliList->isNotEmpty() ? $rombelWaliList->pluck('nama')->join(', ') : 'Bukan Wali Kelas' }}
                            </strong>
                        </div>

                        @if (\Illuminate\Support\Facades\Route::has('operator.wali-kelas.index'))
                            <a class="operator-teacher-back" href="{{ route('operator.wali-kelas.index') }}">
                                Atur Penugasan Wali Kelas &rsaquo;
                            </a>
                        @endif
                    </div>
                </section>

                <section class="operator-teacher-card">
                    <header>
                        <div>
                            <h2>Pasfoto Pegawai</h2>
                            <p>Unggah atau ganti pasfoto biodata</p>
                        </div>
                    </header>

                    @if ($pegawai->pasfoto_berkas_id)
                        <p class="mb-3 text-xs font-medium text-emerald-700">
                            Pasfoto sudah tersimpan pada data pegawai ini.
                        </p>
                    @endif

                    <label class="operator-teacher-upload">
                        <strong>Unggah Pasfoto Baru</strong>
                        <small>Format JPG/PNG, maks. 15MB</small>
                        <span class="operator-teacher-pick">Pilih Berkas</span>
                        <input type="file" name="pasfoto" accept="image/png,image/jpeg">
                    </label>

                    @if ($pegawai->pasfoto_berkas_id)
                        <label
                            class="mt-3 inline-flex items-center gap-2 text-sm font-medium text-rose-700 cursor-pointer">
                            <input type="checkbox" name="hapus_pasfoto" value="1" @checked(old('hapus_pasfoto'))>
                            Hapus pasfoto saat ini
                        </label>
                    @endif
                </section>
            </aside>

            <div class="operator-teacher-actions">
                <a href="{{ route('operator.pegawai.index') }}">Batal</a>
                <button type="submit" class="primary">Perbarui Data Pegawai</button>
            </div>
        </form>
    </section>
@endsection

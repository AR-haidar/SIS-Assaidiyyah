@extends('operator.layout')
@section('title', isset($pegawai) && $pegawai->exists ? 'Edit Data Pegawai' : 'Tambah Pegawai')
@section('content')
    @php
        $sedangEdit = isset($pegawai) && $pegawai->exists;
        $formAction = $sedangEdit ? route('operator.pegawai.update', $pegawai) : route('operator.pegawai.store');
        $jkSaatIni = old(
            'jenis_kelamin',
            $pegawai?->jenis_kelamin?->value ?? (string) ($pegawai?->jenis_kelamin ?? ''),
        );
        $sertifikasiSaatIni = old(
            'status_sertifikasi',
            isset($pegawai?->bersertifikasi) ? ($pegawai->bersertifikasi ? 'sudah' : 'belum') : '',
        );
    @endphp

    <style>
        .operator-teacher-create {
            font-size: 16px;
            line-height: 1.6;
            color: #0f172a;
        }

        .operator-teacher-create h1 {
            font-size: clamp(1.6rem, 2.6vw, 2rem);
            line-height: 1.25;
            margin-top: 8px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-teacher-create .operator-teacher-create-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 290px;
            gap: 20px;
            align-items: start;
            margin-top: 16px;
        }

        .operator-teacher-create .operator-teacher-create-main {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .operator-teacher-create .operator-teacher-form-card,
        .operator-teacher-create .operator-teacher-photo-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 22px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .operator-teacher-create .operator-teacher-form-card > header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .operator-teacher-create .operator-teacher-form-card > header h2,
        .operator-teacher-create .operator-teacher-photo-card > header h2 {
            font-size: 1.2rem;
            line-height: 1.35;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .operator-teacher-create .operator-teacher-form-card > header p,
        .operator-teacher-create .operator-teacher-photo-card > header p {
            font-size: 14.5px;
            line-height: 1.5;
            color: #64748b;
            margin: 4px 0 0;
        }

        .operator-teacher-create .operator-teacher-form-card > header span {
            font-size: 13.5px;
            line-height: 1.4;
            font-weight: 600;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 4px 10px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .operator-teacher-create .operator-teacher-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .operator-teacher-create .operator-teacher-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
            font-size: 16px;
            line-height: 1.45;
            font-weight: 600;
            color: #0f172a;
            margin: 0;
        }

        .operator-teacher-create .operator-teacher-field.wide {
            grid-column: 1 / -1;
        }

        .operator-teacher-create .operator-teacher-field b,
        .operator-teacher-create .operator-teacher-field legend b {
            color: #dc2626;
            font-weight: 700;
            margin-left: 2px;
        }

        .operator-teacher-create .operator-teacher-field small {
            font-size: 13.5px;
            line-height: 1.45;
            font-weight: 400;
            color: #64748b;
        }

        .operator-teacher-create .operator-teacher-field input[type="text"],
        .operator-teacher-create .operator-teacher-field input[type="date"],
        .operator-teacher-create .operator-teacher-field input[type="tel"],
        .operator-teacher-create .operator-teacher-field input[type="email"],
        .operator-teacher-create .operator-teacher-field select,
        .operator-teacher-create .operator-teacher-field textarea {
            font-size: 15.5px;
            line-height: 1.5;
            font-weight: 400;
            color: #0f172a;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            min-height: 44px;
            padding: 9px 13px;
            width: 100%;
        }

        .operator-teacher-create .operator-teacher-field textarea {
            min-height: 88px;
        }

        .operator-teacher-create .operator-teacher-field input:focus,
        .operator-teacher-create .operator-teacher-field select:focus,
        .operator-teacher-create .operator-teacher-field textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #1d4ed8;
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
        }

        .operator-teacher-create .operator-teacher-field input::placeholder,
        .operator-teacher-create .operator-teacher-field textarea::placeholder {
            color: #94a3b8;
            font-size: 14.5px;
            font-weight: 400;
        }

        .operator-teacher-create fieldset.operator-teacher-field {
            border: 0;
            padding: 0;
            margin: 0;
        }

        .operator-teacher-create fieldset.operator-teacher-field legend {
            font-size: 16px;
            line-height: 1.45;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 8px;
            padding: 0;
        }

        .operator-teacher-create fieldset.operator-teacher-field > label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 500;
            color: #1e293b;
            margin-right: 16px;
            cursor: pointer;
        }

        .operator-teacher-create .operator-teacher-upload {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 8px;
            margin-top: 14px;
            padding: 20px 14px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            cursor: pointer;
        }

        .operator-teacher-create .operator-teacher-upload strong {
            font-size: 15.5px;
            line-height: 1.45;
            color: #0f172a;
        }

        .operator-teacher-create .operator-teacher-upload small {
            font-size: 13.5px;
            line-height: 1.5;
            color: #64748b;
        }

        .operator-teacher-create .operator-teacher-pick {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 4px;
            padding: 7px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13.5px;
            font-weight: 600;
        }

        .operator-teacher-create .operator-teacher-upload input[type="file"] {
            display: none;
        }

        .operator-teacher-create .operator-teacher-actions {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 6px;
        }

        .operator-teacher-create .operator-teacher-actions a,
        .operator-teacher-create .operator-teacher-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 15px;
            line-height: 1.4;
            font-weight: 600;
            min-height: 44px;
            padding: 10px 18px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #1e293b;
            text-decoration: none;
            cursor: pointer;
        }

        .operator-teacher-create .operator-teacher-actions button.primary {
            border-color: #0f172a;
            background: #0f172a;
            color: #ffffff;
        }

        @media (max-width: 960px) {
            .operator-teacher-create .operator-teacher-create-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .operator-teacher-create .operator-teacher-fields {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="operator-teacher-create">
        <h1>{{ $sedangEdit ? 'Pembaruan Data Pegawai' : 'Formulir Data Pegawai' }}</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <strong class="block font-semibold mb-1">Periksa kembali isian formulir:</strong>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="operator-teacher-create-grid" data-confirm-action="{{ $sedangEdit ? 'teacher-update' : 'teacher' }}">
            @csrf
            @if ($sedangEdit)
                @method('PUT')
            @endif

            <div class="operator-teacher-create-main">
                <section class="operator-teacher-form-card">
                    <header>
                        <div>
                            <h2>Identitas Pokok Kepegawaian</h2>
                            <p>Nomor identitas kedinasan dan kependudukan resmi pegawai</p>
                        </div>
                        <span>Wajib Dilengkapi</span>
                    </header>
                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field wide">Nama Lengkap beserta Gelar <b>*</b>
                            <input type="text" name="nama_lengkap"
                                value="{{ old('nama_lengkap', $pegawai?->nama_lengkap) }}" required
                                placeholder="Contoh: Ustadz Ahmad Fauzi, S.Pd.I">
                            <small>Tuliskan nama lengkap sesuai SK atau ijazah dengan gelar akademik.</small>
                        </label>
                        <label class="operator-teacher-field">NIP (Nomor Induk Pegawai)
                            <input type="text" name="nip" value="{{ old('nip', $pegawai?->nip) }}" maxlength="18"
                                placeholder="18 digit NIP jika ASN, kosongkan jika non">
                        </label>
                        <label class="operator-teacher-field">NUPTK
                            <input type="text" name="nuptk" value="{{ old('nuptk', $pegawai?->nuptk) }}" maxlength="16"
                                placeholder="16 digit NUPTK Kemenag / Kemdikbud">
                        </label>
                        <label class="operator-teacher-field">NIK (Nomor Induk Kependudukan) <b>*</b>
                            <input type="text" name="nik" value="{{ old('nik', $pegawai?->nik) }}" maxlength="16"
                                placeholder="16 digit NIK">
                        </label>
                        <label class="operator-teacher-field">Status Kepegawaian <b>*</b>
                            <select name="status_kepegawaian_id">
                                <option value="">Pilih Status Kepegawaian</option>
                                @foreach ($opsiStatusKepegawaian ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('status_kepegawaian_id', $pegawai?->status_kepegawaian_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="operator-teacher-field wide">Akun Pengguna Pegawai (Opsional)
                            <select name="pengguna_id">
                                <option value="">Belum ditautkan ke akun login</option>
                                @foreach ($daftarAkunStaf ?? collect() as $akun)
                                    <option value="{{ $akun->id }}" @selected((string) old('pengguna_id', $pegawai?->pengguna_id) === (string) $akun->id)>
                                        {{ $akun->nama_lengkap }} ({{ $akun->username }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </section>

                <section class="operator-teacher-form-card">
                    <header>
                        <div>
                            <h2>Biodata Diri &amp; Kontak</h2>
                            <p>Informasi personal, riwayat pendidikan, dan alamat domisili</p>
                        </div>
                    </header>
                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field">Tempat Lahir
                            <input type="text" name="tempat_lahir"
                                value="{{ old('tempat_lahir', $pegawai?->tempat_lahir) }}"
                                placeholder="Kota / Kabupaten Kelahiran">
                        </label>
                        <label class="operator-teacher-field">Tanggal Lahir
                            <input type="date" name="tanggal_lahir"
                                value="{{ old('tanggal_lahir', $pegawai?->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('Y-m-d') : '') }}">
                        </label>
                        <fieldset class="operator-teacher-field operator-teacher-gender">
                            <legend>Jenis Kelamin <b>*</b></legend>
                            <label><input type="radio" name="jenis_kelamin" value="L" @checked(in_array($jkSaatIni, ['L', 'laki-laki'], true))>
                                Laki-laki</label>
                            <label><input type="radio" name="jenis_kelamin" value="P" @checked(in_array($jkSaatIni, ['P', 'perempuan'], true))>
                                Perempuan</label>
                        </fieldset>
                        <label class="operator-teacher-field">Pendidikan Terakhir <b>*</b>
                            <select name="pendidikan_terakhir_id">
                                <option value="">Pilih Jenjang Terakhir</option>
                                @foreach ($opsiPendidikan ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('pendidikan_terakhir_id', $pegawai?->pendidikan_terakhir_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="operator-teacher-field">Program Studi / Jurusan
                            <input type="text" name="program_studi"
                                value="{{ old('program_studi', $pegawai?->program_studi) }}"
                                placeholder="Contoh: Pendidikan Agama Islam, PGMI">
                        </label>
                        <label class="operator-teacher-field">Nomor HP / WhatsApp Aktif <b>*</b>
                            <input type="tel" name="no_hp" value="{{ old('no_hp', $pegawai?->no_hp) }}"
                                placeholder="+62   Contoh: 081234567890">
                        </label>
                        <label class="operator-teacher-field">Email Resmi / Pribadi
                            <input type="email" name="email" value="{{ old('email', $pegawai?->email) }}"
                                placeholder="email@madrasah.sch.id">
                        </label>
                        <label class="operator-teacher-field wide">Alamat Domisili
                            <textarea name="alamat" placeholder="Alamat domisili lengkap...">{{ old('alamat', $pegawai?->alamat) }}</textarea>
                        </label>
                    </div>
                </section>

                <section class="operator-teacher-form-card">
                    <header>
                        <div>
                            <h2>Penugasan &amp; Tugas Pokok Pegawai</h2>
                            <p>Peran struktural, tugas mengajar, dan penugasan di lingkungan MI Assaidiyyah</p>
                        </div>
                    </header>
                    <div class="operator-teacher-fields">
                        <label class="operator-teacher-field">Jenis Pegawai / Tugas Pokok <b>*</b>
                            <select name="jenis_gtk_id">
                                <option value="">Pilih Penugasan Pokok</option>
                                @foreach ($opsiJenisGtk ?? collect() as $item)
                                    <option value="{{ $item->id }}" @selected((string) old('jenis_gtk_id', $pegawai?->jenis_gtk_id) === (string) $item->id)>
                                        {{ $item->label }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="operator-teacher-field">Mata Pelajaran Diampu
                            <input type="text" name="mata_pelajaran"
                                value="{{ old('mata_pelajaran', $pegawai?->mata_pelajaran) }}"
                                placeholder="Contoh: Akidah Akhlak, Fiqih, Matematika">
                        </label>
                        <label class="operator-teacher-field">SK Pengangkatan / Penugasan
                            <input type="text" name="nomor_sk" value="{{ old('nomor_sk', $pegawai?->nomor_sk) }}"
                                placeholder="Nomor SK Kepala Madrasah / Yayasan">
                        </label>
                        <fieldset class="operator-teacher-field operator-teacher-certification">
                            <legend>Status Sertifikasi Pendidik</legend>
                            <label><input type="radio" name="status_sertifikasi" value="sudah"
                                    @checked($sertifikasiSaatIni === 'sudah')> Sudah Bersertifikasi</label>
                            <label><input type="radio" name="status_sertifikasi" value="belum"
                                    @checked($sertifikasiSaatIni === 'belum')> Belum Bersertifikasi</label>
                        </fieldset>
                    </div>
                </section>
            </div>

            <aside class="operator-teacher-photo-card">
                <header>
                    <h2>Pasfoto</h2>
                    <p>Dokumentasi visual biodata pegawai</p>
                </header>
                <label class="operator-teacher-upload">
                    <span class="operator-teacher-camera"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 4h-4l-2 3H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z" />
                            <circle cx="12" cy="13" r="3" />
                            <path d="M19 3v4M17 5h4" />
                        </svg></span>
                    <strong>Unggah Pasfoto Resmi</strong>
                    <small>Format JPG/PNG. maks. 15MB</small>
                    <span class="operator-teacher-pick">♧ Pilih Berkas</span>
                    <input type="file" name="pasfoto" accept="image/png,image/jpeg">
                </label>
            </aside>

            <div class="operator-teacher-actions">
                <a href="{{ route('operator.pegawai.index') }}">Batal</a>
                <button type="submit" name="aksi" value="draft">Simpan Draf</button>
                <button type="submit" name="aksi" value="simpan"
                    class="primary">{{ $sedangEdit ? 'Perbarui Data Pegawai' : 'Simpan Data Pegawai' }} <span
                        aria-hidden="true">&rsaquo;</span></button>
            </div>
        </form>
    </section>
@endsection

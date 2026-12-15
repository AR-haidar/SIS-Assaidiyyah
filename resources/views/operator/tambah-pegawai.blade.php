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
        $daftarAkun = $daftarAkunStaf ?? $daftarAkunGuru ?? collect();
    @endphp

    <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <a href="{{ route('operator.pegawai.index') }}" class="op-back-link">&larr; Kembali ke Data Pegawai</a>
                <h1>{{ $sedangEdit ? 'Pembaruan Data Pendidik & Tenaga Kependidikan' : 'Formulir Data Pendidik & Tenaga Kependidikan' }}</h1>
                <p>Lengkapi identitas kepegawaian, biodata diri, kontak, serta penugasan di lingkungan MI Assaidiyyah.</p>
            </div>
        </header>

        @if ($errors->any())
            <div role="alert" class="op-alert is-error">
                <div>
                    <strong>Periksa kembali isian formulir:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="op-ann-editor-form"
            data-confirm-action="{{ $sedangEdit ? 'teacher-update' : 'teacher' }}">
            @csrf
            @if ($sedangEdit)
                @method('PUT')
            @endif

            <div class="op-ann-editor-grid">
                {{-- Kolom Kiri: 3 Section Formulir --}}
                <div style="display: flex; flex-direction: column; gap: 16px; min-width: 0;">
                    {{-- 1. Identitas Pokok Kepegawaian --}}
                    <section class="operator-panel">
                        <div class="operator-panel-heading">
                            <div>
                                <h2>Identitas Pokok Kepegawaian</h2>
                                <p>Nomor identitas kedinasan dan kependudukan resmi.</p>
                            </div>
                            <span class="op-badge is-blue">Wajib Dilengkapi</span>
                        </div>

                        <div class="op-form-grid">
                            <div class="op-field op-field--wide">
                                <label for="gtk-nama">Nama Lengkap beserta Gelar <span class="op-required">*</span></label>
                                <input id="gtk-nama" type="text" name="nama_lengkap" class="op-input" required
                                    value="{{ old('nama_lengkap', $pegawai?->nama_lengkap) }}"
                                    placeholder="Contoh: Ustadz Ahmad Fauzi, S.Pd.I">
                                <small>Tuliskan nama lengkap sesuai SK atau ijazah dengan gelar akademik.</small>
                            </div>

                            <div class="op-field">
                                <label for="gtk-nip">NIP (Nomor Induk Pegawai)</label>
                                <input id="gtk-nip" type="text" name="nip" maxlength="18" class="op-input"
                                    value="{{ old('nip', $pegawai?->nip) }}"
                                    placeholder="18 digit NIP jika ASN, kosongkan jika non-ASN">
                            </div>

                            <div class="op-field">
                                <label for="gtk-nuptk">NUPTK</label>
                                <input id="gtk-nuptk" type="text" name="nuptk" maxlength="16" class="op-input"
                                    value="{{ old('nuptk', $pegawai?->nuptk) }}"
                                    placeholder="16 digit NUPTK Kemenag / Kemdikbud">
                            </div>

                            <div class="op-field">
                                <label for="gtk-nik">NIK (Nomor Induk Kependudukan) <span class="op-required">*</span></label>
                                <input id="gtk-nik" type="text" name="nik" maxlength="16" class="op-input"
                                    value="{{ old('nik', $pegawai?->nik) }}"
                                    placeholder="16 digit NIK sesuai KTP">
                            </div>

                            <div class="op-field">
                                <label for="gtk-status">Status Kepegawaian <span class="op-required">*</span></label>
                                <select id="gtk-status" name="status_kepegawaian_id" class="op-select">
                                    <option value="">Pilih Status Kepegawaian</option>
                                    @foreach ($opsiStatusKepegawaian ?? collect() as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('status_kepegawaian_id', $pegawai?->status_kepegawaian_id) === (string) $item->id)>
                                            {{ $item->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="op-field op-field--wide">
                                <label for="gtk-akun">Akun Pengguna Pegawai <small style="font-weight: 400;">(Opsional)</small></label>
                                <select id="gtk-akun" name="pengguna_id" class="op-select">
                                    <option value="">Belum ditautkan ke akun login</option>
                                    @foreach ($daftarAkun as $akun)
                                        <option value="{{ $akun->id }}" @selected((string) old('pengguna_id', $pegawai?->pengguna_id) === (string) $akun->id)>
                                            {{ $akun->nama_lengkap }} ({{ $akun->username }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </section>

                    {{-- 2. Biodata Diri & Kontak --}}
                    <section class="operator-panel">
                        <div class="operator-panel-heading">
                            <div>
                                <h2>Biodata Diri &amp; Kontak</h2>
                                <p>Informasi personal, riwayat pendidikan, dan alamat domisili.</p>
                            </div>
                        </div>

                        <div class="op-form-grid">
                            <div class="op-field">
                                <label for="gtk-tempat-lahir">Tempat Lahir</label>
                                <input id="gtk-tempat-lahir" type="text" name="tempat_lahir" class="op-input"
                                    value="{{ old('tempat_lahir', $pegawai?->tempat_lahir) }}"
                                    placeholder="Kota / Kabupaten Kelahiran">
                            </div>

                            <div class="op-field">
                                <label for="gtk-tanggal-lahir">Tanggal Lahir</label>
                                <input id="gtk-tanggal-lahir" type="date" name="tanggal_lahir" class="op-input"
                                    value="{{ old('tanggal_lahir', $pegawai?->tanggal_lahir ? \Carbon\Carbon::parse($pegawai->tanggal_lahir)->format('Y-m-d') : '') }}">
                            </div>

                            <fieldset class="op-field op-choice-fieldset">
                                <legend>Jenis Kelamin <span class="op-required">*</span></legend>
                                <div class="op-inline-choice-grid">
                                    <label class="op-choice-card op-choice-card--compact">
                                        <input type="radio" name="jenis_kelamin" value="L"
                                            @checked(in_array($jkSaatIni, ['L', 'laki-laki'], true))>
                                        <span><strong>Laki-laki</strong></span>
                                    </label>
                                    <label class="op-choice-card op-choice-card--compact">
                                        <input type="radio" name="jenis_kelamin" value="P"
                                            @checked(in_array($jkSaatIni, ['P', 'perempuan'], true))>
                                        <span><strong>Perempuan</strong></span>
                                    </label>
                                </div>
                            </fieldset>

                            <div class="op-field">
                                <label for="gtk-pendidikan">Pendidikan Terakhir <span class="op-required">*</span></label>
                                <select id="gtk-pendidikan" name="pendidikan_terakhir_id" class="op-select">
                                    <option value="">Pilih Jenjang Terakhir</option>
                                    @foreach ($opsiPendidikan ?? collect() as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('pendidikan_terakhir_id', $pegawai?->pendidikan_terakhir_id) === (string) $item->id)>
                                            {{ $item->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="op-field">
                                <label for="gtk-prodi">Program Studi / Jurusan</label>
                                <input id="gtk-prodi" type="text" name="program_studi" class="op-input"
                                    value="{{ old('program_studi', $pegawai?->program_studi) }}"
                                    placeholder="Contoh: Pendidikan Agama Islam, PGMI">
                            </div>

                            <div class="op-field">
                                <label for="gtk-hp">Nomor HP / WhatsApp Aktif <span class="op-required">*</span></label>
                                <input id="gtk-hp" type="tel" name="no_hp" class="op-input"
                                    value="{{ old('no_hp', $pegawai?->no_hp ?? $pegawai?->no_hp_wa) }}"
                                    placeholder="Contoh: 081234567890">
                            </div>

                            <div class="op-field op-field--wide">
                                <label for="gtk-email">Email Resmi / Pribadi</label>
                                <input id="gtk-email" type="email" name="email" class="op-input"
                                    value="{{ old('email', $pegawai?->email) }}"
                                    placeholder="email@madrasah.sch.id">
                            </div>

                            <div class="op-field op-field--wide">
                                <label for="gtk-alamat">Alamat Domisili</label>
                                <textarea id="gtk-alamat" name="alamat" rows="3" class="op-textarea"
                                    placeholder="Alamat domisili lengkap...">{{ old('alamat', $pegawai?->alamat) }}</textarea>
                            </div>
                        </div>
                    </section>

                    {{-- 3. Penugasan & Tugas Pokok Pegawai --}}
                    <section class="operator-panel">
                        <div class="operator-panel-heading">
                            <div>
                                <h2>Penugasan &amp; Tugas Pokok Pegawai</h2>
                                <p>Peran struktural, tugas mengajar, dan penugasan di lingkungan MI Assaidiyyah.</p>
                            </div>
                        </div>

                        <div class="op-form-grid">
                            <div class="op-field">
                                <label for="gtk-jenis">Jenis Pegawai / Tugas Pokok <span class="op-required">*</span></label>
                                <select id="gtk-jenis" name="jenis_gtk_id" class="op-select">
                                    <option value="">Pilih Penugasan Pokok</option>
                                    @foreach ($opsiJenisGtk ?? collect() as $item)
                                        <option value="{{ $item->id }}" @selected((string) old('jenis_gtk_id', $pegawai?->jenis_gtk_id) === (string) $item->id)>
                                            {{ $item->label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="op-field">
                                <label for="gtk-mapel">Mata Pelajaran Diampu</label>
                                <input id="gtk-mapel" type="text" name="mata_pelajaran" class="op-input"
                                    value="{{ old('mata_pelajaran', $pegawai?->mata_pelajaran ?? $pegawai?->mata_pelajaran_diampu) }}"
                                    placeholder="Contoh: Akidah Akhlak, Fiqih, Matematika">
                            </div>

                            <div class="op-field">
                                <label for="gtk-sk">SK Pengangkatan / Penugasan</label>
                                <input id="gtk-sk" type="text" name="nomor_sk" class="op-input"
                                    value="{{ old('nomor_sk', $pegawai?->nomor_sk) }}"
                                    placeholder="Nomor SK Kepala Madrasah / Yayasan">
                            </div>

                            <fieldset class="op-field op-choice-fieldset">
                                <legend>Status Sertifikasi Pendidik</legend>
                                <div class="op-inline-choice-grid">
                                    <label class="op-choice-card op-choice-card--compact">
                                        <input type="radio" name="status_sertifikasi" value="sudah"
                                            @checked($sertifikasiSaatIni === 'sudah')>
                                        <span><strong>Sudah</strong></span>
                                    </label>
                                    <label class="op-choice-card op-choice-card--compact">
                                        <input type="radio" name="status_sertifikasi" value="belum"
                                            @checked($sertifikasiSaatIni === 'belum')>
                                        <span><strong>Belum</strong></span>
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </section>
                </div>

                {{-- Kolom Kanan: Pasfoto --}}
                <aside class="operator-panel op-ann-editor-side" style="position: sticky; top: 88px;">
                    <div class="operator-panel-heading">
                        <div>
                            <h2>Pasfoto Pegawai</h2>
                            <p>Dokumentasi visual biodata resmi.</p>
                        </div>
                    </div>

                    <div id="op-pasfoto-preview-wrap" style="display: none; text-align: center;">
                        <img id="op-pasfoto-preview" src="" alt="Pratinjau pasfoto"
                            style="width: 140px; height: 175px; object-fit: cover; border-radius: 10px; border: 1px solid #dce5ef; margin-inline: auto;">
                    </div>

                    <label for="gtk-pasfoto" class="op-upload-dropzone">
                        <span class="op-upload-dropzone__icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M14 4h-4l-2 3H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z" />
                                <circle cx="12" cy="13" r="3" />
                            </svg>
                        </span>
                        <strong>Unggah Pasfoto Resmi</strong>
                        <small id="op-pasfoto-name">Format JPG/PNG, maksimal 15 MB</small>
                        <span class="operator-secondary-button" style="margin-top: 6px; min-height: 34px; pointer-events: none;">
                            Pilih Berkas
                        </span>
                        <input id="gtk-pasfoto" type="file" name="pasfoto" accept="image/png,image/jpeg" hidden>
                    </label>
                </aside>
            </div>

            <footer class="op-ann-editor-footer">
                <a href="{{ route('operator.pegawai.index') }}" class="operator-secondary-button">Batal</a>
                <button type="submit" name="aksi" value="draft" class="operator-secondary-button">Simpan Draf</button>
                <button type="submit" name="aksi" value="simpan" class="operator-primary-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    <span>{{ $sedangEdit ? 'Perbarui Data Pegawai' : 'Simpan Data Pegawai' }}</span>
                </button>
            </footer>
        </form>
    </section>

    <script>
        (() => {
            const input = document.getElementById('gtk-pasfoto');
            const label = document.getElementById('op-pasfoto-name');
            const wrap = document.getElementById('op-pasfoto-preview-wrap');
            const img = document.getElementById('op-pasfoto-preview');
            if (!input || !label || !wrap || !img) return;

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) {
                    label.textContent = 'Format JPG/PNG, maksimal 15 MB';
                    wrap.style.display = 'none';
                    return;
                }
                label.textContent = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = String(e.target?.result || '');
                    wrap.style.display = 'block';
                };
                reader.readAsDataURL(file);
            });
        })();
    </script>
@endsection

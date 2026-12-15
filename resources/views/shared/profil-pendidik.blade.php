@php
    $nama = $pegawai?->nama_lengkap ?: ($pengguna?->nama_lengkap ?: ($pengguna?->username ?: '-'));
    $kosong = 'Belum diisi';
    $nilai = static fn ($value) => filled($value) ? $value : $kosong;
    $namaPeran = match ($peran ?? 'guru') {
        'wali' => 'Wali Kelas',
        'kepala' => 'Kepala Madrasah',
        'operator' => 'Operator',
        default => 'Guru',
    };
    $jabatan = match ($peran ?? 'guru') {
        'kepala' => $pegawai?->jenisGtk?->label ?: 'Kepala Madrasah',
        'operator' => $pegawai?->jenisGtk?->label ?: 'Operator Tata Usaha',
        default => $pegawai?->jenisGtk?->label,
    };
    $tempatTanggalLahir = implode(', ', array_filter([
        $pegawai?->tempat_lahir,
        $pegawai?->tanggal_lahir?->translatedFormat('d M Y'),
    ]));
    $terakhirLogin = $pengguna?->terakhir_login?->translatedFormat('d M Y, H:i');
    $headingClass = $headingClass ?? 'guru-page-heading';
    $judul = $judul ?? 'Profil';
    $subjudul = $subjudul ?? null;
@endphp

<header class="{{ $headingClass }}">
    <h1>{{ $judul }}</h1>
    @if ($subjudul)
        <p>{{ $subjudul }}</p>
    @endif
</header>

<div class="guru-profile-layout">
    <aside class="guru-profile-card">
        @if (!empty($adaPasfoto) && !empty($pasfotoUrl))
            <div class="guru-photo-placeholder relative overflow-hidden">
                <img src="{{ $pasfotoUrl }}" alt="Pasfoto {{ $namaPeran }}" class="absolute inset-0 h-full w-full object-contain">
            </div>
        @else
            <div class="guru-photo-placeholder">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                </span>
                <strong>Pasfoto {{ $namaPeran }}</strong>
                <small>Format Resmi<br>3-4</small>
            </div>
        @endif
        <div class="guru-profile-summary"><span>NAMA LENGKAP<br>&amp; GELAR</span><strong>{{ $nama }}</strong></div>
        <div class="guru-profile-summary"><span>NIP / ID PEGAWAI</span><strong>{{ $nilai($pegawai?->nip) }}</strong></div>
        <div class="guru-profile-summary">
            <span>{{ $peran === 'kepala' ? 'JABATAN' : 'STATUS KEPEGAWAIAN' }}</span>
            <strong>{{ $nilai($peran === 'kepala' ? $jabatan : $pegawai?->statusKepegawaian?->label) }}</strong>
        </div>
    </aside>

    <div class="guru-profile-details">
        <section class="guru-profile-section">
            <h2>Identitas Pokok Kepegawaian</h2>
            <div class="guru-profile-fields">
                <article><span>Nama Lengkap</span><strong>{{ $nama }}</strong></article>
                <article><span>Nomor Induk Pegawai (NIP)</span><strong>{{ $nilai($pegawai?->nip) }}</strong></article>
                <article><span>Nomor Unik Pendidik &amp; Tenaga Kependidikan (NUPTK)</span><strong>{{ $nilai($pegawai?->nuptk) }}</strong></article>
                <article><span>Nomor Induk Kependudukan (NIK)</span><strong>{{ $nilai($pegawai?->nik) }}</strong></article>
                <article><span>Status Kepegawaian</span><strong>{{ $nilai($pegawai?->statusKepegawaian?->label) }}</strong></article>
                <article><span>Jenis GTK / Jabatan</span><strong>{{ $nilai($jabatan) }}</strong></article>
            </div>
        </section>

        <section class="guru-profile-section">
            <h2>Pendidikan &amp; Penugasan</h2>
            <div class="guru-profile-fields">
                <article><span>Pendidikan Terakhir</span><strong>{{ $nilai($pegawai?->pendidikanTerakhir?->label) }}</strong></article>
                <article><span>Program Studi</span><strong>{{ $nilai($pegawai?->program_studi) }}</strong></article>
                <article><span>Mata Pelajaran Diampu</span><strong>{{ $nilai($pegawai?->mata_pelajaran_diampu) }}</strong></article>
                <article><span>Nomor SK Pengangkatan</span><strong>{{ $nilai($pegawai?->nomor_sk_pengangkatan) }}</strong></article>
                <article><span>Penempatan</span><strong>{{ $nilai($pegawai?->penempatan) }}</strong></article>
                <article><span>Unit Madrasah</span><strong>{{ $namaMadrasah }}</strong></article>
            </div>
        </section>

        <section class="guru-profile-section">
            <h2>Informasi Pribadi &amp; Kontak Resmi</h2>
            <div class="guru-profile-fields">
                <article><span>Tempat, Tanggal Lahir</span><strong>{{ $nilai($tempatTanggalLahir) }}</strong></article>
                <article><span>Jenis Kelamin</span><strong>{{ $nilai($pegawai?->jenis_kelamin?->label()) }}</strong></article>
                <article><span>Nomor Telepon / WhatsApp</span><strong>{{ $nilai($pegawai?->no_hp_wa) }}</strong></article>
                <article><span>Alamat Email Resmi</span><strong>{{ $nilai($pegawai?->email) }}</strong></article>
                <article class="guru-field-wide"><span>Alamat Domisili Lengkap</span><strong>{{ $nilai($pegawai?->alamat_domisili) }}</strong></article>
            </div>
        </section>

        <section class="guru-profile-section">
            <h2>Konteks Peran</h2>
            <div class="guru-profile-fields">
                @if ($peran === 'wali')
                    <article><span>Kelas Binaan</span><strong>{{ $nilai($rombel?->nama) }}</strong></article>
                    <article><span>Tahun Ajaran</span><strong>{{ $nilai($rombel?->tahunAjaran?->kode) }}</strong></article>
                    <article><span>Semester Aktif</span><strong>{{ $nilai($semester?->nama?->label()) }}</strong></article>
                    <article><span>Jumlah Siswa</span><strong>{{ $nilai($jumlahSiswa) }}</strong></article>
                @elseif ($peran === 'kepala')
                    <article><span>Jabatan</span><strong>{{ $nilai($jabatan) }}</strong></article>
                    <article><span>Unit Madrasah</span><strong>{{ $namaMadrasah }}</strong></article>
                    <article><span>Peran Aktif</span><strong>{{ $namaPeran }}</strong></article>
                @elseif ($peran === 'operator')
                    <article><span>Jabatan / Jenis GTK</span><strong>{{ $nilai($jabatan) }}</strong></article>
                    <article><span>Penempatan</span><strong>{{ $nilai($pegawai?->penempatan) }}</strong></article>
                    <article><span>Unit Madrasah</span><strong>{{ $namaMadrasah }}</strong></article>
                    <article><span>Peran Aktif</span><strong>{{ $namaPeran }}</strong></article>
                @else
                    <article><span>Mata Pelajaran Diampu</span><strong>{{ $nilai($pegawai?->mata_pelajaran_diampu) }}</strong></article>
                    <article><span>Jenis GTK</span><strong>{{ $nilai($pegawai?->jenisGtk?->label) }}</strong></article>
                    <article><span>Penempatan</span><strong>{{ $nilai($pegawai?->penempatan) }}</strong></article>
                @endif
            </div>
        </section>

        <section class="guru-profile-section">
            <h2>Informasi Akun</h2>
            <div class="guru-profile-fields">
                <article><span>Username</span><strong>{{ $nilai($pengguna?->username) }}</strong></article>
                <article><span>Peran Aktif</span><strong>{{ $namaPeran }}</strong></article>
                <article><span>Status Akun</span><strong>{{ $pengguna?->aktif ? 'Aktif' : ($pengguna?->aktif === false ? 'Nonaktif' : $kosong) }}</strong></article>
                <article><span>Login Terakhir</span><strong>{{ $nilai($terakhirLogin) }}</strong></article>
            </div>
        </section>
    </div>
</div>

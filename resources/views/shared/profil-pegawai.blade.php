@extends($layout)
@section('title', 'Profil')

@section('content')
    <div class="profil-pegawai">
        <h1>Profil</h1>

        <div class="profil-pegawai-layout">
            <aside class="profil-pegawai-ringkasan" aria-label="Ringkasan profil">
                @if ($urlPasfoto)
                    <img class="profil-pegawai-foto" src="{{ $urlPasfoto }}" alt="Pasfoto Pendidik">
                @else
                    <div class="profil-pegawai-foto profil-pegawai-placeholder">
                        <div class="profil-pegawai-ikon">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="7" r="3.5" />
                                <path d="M4 20v-2c0-2.2 3.6-4 8-4s8 1.8 8 4v2z" />
                            </svg>
                        </div>
                        <strong>Pasfoto Pendidik</strong>
                        <div>Format Resmi<br>3×4</div>
                    </div>
                @endif

                <dl class="profil-pegawai-ringkasan-data">
                    <div class="profil-pegawai-field profil-pegawai-nama">
                        <dt>Nama Lengkap &amp; Gelar</dt>
                        <dd>{{ $nama }}</dd>
                    </div>
                    <div class="profil-pegawai-field">
                        <dt>Nomor Induk Pegawai (NIP / ID)</dt>
                        <dd>{{ $pegawai?->nip ?: '—' }}</dd>
                    </div>
                    <div class="profil-pegawai-field">
                        <dt>Status Kepegawaian</dt>
                        <dd>{{ $pegawai?->statusKepegawaian?->label ?: '—' }}</dd>
                    </div>
                </dl>
            </aside>

            <div class="profil-pegawai-detail">
                <section class="profil-pegawai-panel" aria-labelledby="profil-identitas">
                    <h2 id="profil-identitas">Identitas Pokok Kepegawaian</h2>
                    <dl class="profil-pegawai-fields">
                        @foreach ([
                            'Nama Lengkap' => $nama,
                            'Nomor Induk Pegawai (NIP)' => $pegawai?->nip,
                            'Nomor Unik Pendidik & Tenaga Kependidikan (NUPTK)' => $pegawai?->nuptk,
                            'Nomor Induk Kependudukan (NIK)' => $pegawai?->nik,
                            'Status Kepegawaian' => $pegawai?->statusKepegawaian?->label,
                            'Pendidikan Terakhir' => $pegawai?->pendidikanTerakhir?->label,
                        ] as $label => $nilai)
                            <div class="profil-pegawai-field">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $nilai ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>

                <section class="profil-pegawai-panel" aria-labelledby="profil-kontak">
                    <h2 id="profil-kontak">Informasi Pribadi &amp; Kontak Resmi</h2>
                    <dl class="profil-pegawai-fields">
                        @foreach ([
                            'Tempat, Tanggal Lahir' => $tempatTanggalLahir,
                            'Jenis Kelamin' => $pegawai?->jenis_kelamin?->label(),
                            'Nomor Telepon / WhatsApp' => $pegawai?->no_hp_wa,
                            'Alamat Email Resmi' => $pegawai?->email,
                        ] as $label => $nilai)
                            <div class="profil-pegawai-field">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $nilai ?: '—' }}</dd>
                            </div>
                        @endforeach
                        <div class="profil-pegawai-field profil-pegawai-field-lebar">
                            <dt>Alamat Domisili Lengkap</dt>
                            <dd>{{ $pegawai?->alamat_domisili ?: '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="profil-pegawai-panel" aria-labelledby="profil-akun">
                    <h2 id="profil-akun">Informasi Akun</h2>
                    <dl class="profil-pegawai-fields">
                        @foreach ([
                            'Username' => $pengguna->username,
                            'Nama pada Akun' => $pengguna->nama_lengkap,
                            'Status Akun' => $pengguna->aktif ? 'Aktif' : 'Nonaktif',
                            'Terakhir Login' => $pengguna->terakhir_login?->format('d-m-Y H:i'),
                        ] as $label => $nilai)
                            <div class="profil-pegawai-field">
                                <dt>{{ $label }}</dt>
                                <dd>{{ $nilai ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            </div>
        </div>
    </div>
@endsection

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Pratinjau Halaman Utama MI Assaidiyyah.">
    <title>Pratinjau Halaman Utama | {{ $sekolah?->nama ?: 'MI Assaidiyyah' }}</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])

    <style>
        .lp-preview-bar {
            position: sticky;
            top: 0;
            z-index: 60;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 24px;
            background: #0f172a;
            color: #f8fafc;
            font-size: 13px;
            border-bottom: 1px solid #1e293b;
        }

        .lp-preview-bar-info {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .lp-preview-badge {
            padding: 3px 9px;
            border-radius: 999px;
            background: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .lp-preview-bar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .lp-preview-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #1e293b;
            color: #f8fafc;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .lp-preview-link:hover {
            background: #334155;
            border-color: #475569;
        }

        .lp-preview-toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            z-index: 70;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #86efac;
            background: #ecfdf5;
            color: #065f46;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14);
        }

        .lp-editable {
            position: relative;
            border-radius: 12px;
            transition: outline-color 0.15s ease, background-color 0.15s ease;
        }

        .lp-editable:hover,
        .lp-editable:focus-within {
            outline: 2px dashed #2563eb;
            outline-offset: 6px;
        }

        .lp-edit-btn {
            position: absolute;
            right: 8px;
            bottom: 8px;
            z-index: 25;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border: 1px solid #1d4ed8;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            opacity: 0;
            pointer-events: none;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
            transition: opacity 0.15s ease, transform 0.15s ease, background-color 0.15s ease;
        }

        .lp-editable:hover .lp-edit-btn,
        .lp-editable:focus-within .lp-edit-btn,
        .lp-edit-btn:focus {
            opacity: 1;
            pointer-events: auto;
        }

        .lp-edit-btn:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .lp-edit-btn svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
        }

        dialog.lp-edit-modal {
            width: min(560px, calc(100vw - 24px));
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.22);
        }

        dialog.lp-edit-modal::backdrop {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
        }

        .lp-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .lp-modal-head h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #0f172a;
        }

        .lp-modal-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
            color: #475569;
            font-size: 18px;
            cursor: pointer;
        }

        .lp-modal-close:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .lp-modal-body {
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 68vh;
            overflow-y: auto;
            padding: 18px 20px;
        }

        .lp-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .lp-field>span {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #334155;
        }

        .lp-field input[type="text"],
        .lp-field input[type="email"],
        .lp-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            color: #0f172a;
        }

        .lp-field input:focus,
        .lp-field textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .lp-field input[type="file"] {
            padding: 8px 10px;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
        }

        .lp-photo-preview-box {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
        }

        .lp-photo-preview-box img {
            display: block;
            width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }

        .lp-photo-preview-caption {
            font-size: 12px;
            color: #475569;
            font-weight: 500;
        }

        .lp-misi-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .lp-misi-item {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .lp-misi-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 28px;
            height: 28px;
            margin-top: 4px;
            border-radius: 7px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
        }

        .lp-misi-item textarea {
            flex: 1;
            min-width: 0;
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            resize: vertical;
        }

        .lp-misi-del {
            padding: 6px 10px;
            margin-top: 3px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fef2f2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .lp-misi-add {
            align-self: flex-start;
            padding: 7px 12px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .lp-modal-note {
            margin: 0;
            padding: 10px 12px;
            border-radius: 9px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 13px;
            color: #475569;
            line-height: 1.5;
        }

        .lp-modal-foot {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 0 0 16px 16px;
        }

        .lp-btn-cancel {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .lp-btn-save {
            padding: 9px 16px;
            border: 1px solid #1d4ed8;
            border-radius: 9px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .lp-btn-save:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body class="landing-page">
    @php
        $sekolah = $sekolah ?? null;
        $misiSekolah = $misiSekolah ?? collect();
        $programUnggulan = $programUnggulan ?? collect();
        $profilGuruPublik = $profilGuruPublik ?? collect();
        $prestasiSekolah = $prestasiSekolah ?? collect();
        $portal = $portal ?? (\Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login'));

        $namaSekolah = $sekolah?->nama ?: 'MI Assaidiyyah';
        $alamat = $sekolah?->alamat;
        $petaRaw = trim((string) ($petaUrl ?? ''));
        $petaTautan = $petaRaw !== ''
            ? (preg_match('#^https?://#i', $petaRaw) ? $petaRaw : 'https://' . ltrim($petaRaw, '/'))
            : (!empty($alamat) ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat) : null);
        $petaEmbed = \App\Support\PetaEmbed::dari($petaRaw !== '' ? $petaRaw : null, $alamat);
        $katalog = \Illuminate\Support\Facades\Route::has('publik.perpustakaan.index')
            ? route('publik.perpustakaan.index')
            : url('/perpustakaan');

        $fotoGedungSaatIni = $sekolah?->fotoGedung ? route('publik.foto', ['gedung', $sekolah->id]) : null;

        $misi = $misiSekolah->isNotEmpty()
            ? $misiSekolah->pluck('isi')
            : collect([
                'Menanamkan keimanan dan ketakwaan melalui pengamalan karakter keislaman.',
                'Membina kemandirian peserta didik melalui kegiatan pembiasaan kewirausahaan dan pengembangan diri.',
                'Mengoptimalkan proses pembelajaran dan bimbingan.',
                'Mengembangkan ilmu pengetahuan dan teknologi berdasarkan minat, bakat, dan potensi.',
                'Menjalin kerja sama yang harmonis antarwarga sekolah dan lembaga lain yang terkait.',
            ]);

        $urlDataSekolah = \Illuminate\Support\Facades\Route::has('operator.sekolah.edit')
            ? route('operator.sekolah.edit')
            : url('/operator/data-sekolah');

        $urlUpdateSekolah = \Illuminate\Support\Facades\Route::has('operator.sekolah.update')
            ? route('operator.sekolah.update')
            : url('/operator/data-sekolah');

        $urlUpdateVisiMisi = \Illuminate\Support\Facades\Route::has('operator.visi-misi.update')
            ? route('operator.visi-misi.update')
            : url('/operator/visi-misi');

        $urlPublik = \Illuminate\Support\Facades\Route::has('publik.beranda') ? route('publik.beranda') : url('/');

        $programContoh = [
            [
                'Program Utama',
                'Pembelajaran Madrasah',
                'Kompetensi dasar dan nilai keislaman dalam kegiatan belajar.',
                'Jenjang Kelas I–VI',
            ],
            [
                'Program Utama',
                'Pembinaan Keislaman',
                'Penguatan bacaan Al-Qur’an dan pembiasaan ibadah.',
                'Kegiatan Keagamaan',
            ],
            [
                'Pengembangan Minat',
                'Ekstrakurikuler',
                'Ruang untuk melatih keterampilan, kreativitas, dan kerja sama siswa.',
                'Peminatan Siswa',
            ],
        ];

        $guruContoh = [
            ['Guru Kelas', 'Mendampingi siswa dalam pembelajaran sehari-hari.', 'school'],
            ['Guru Pendidikan Agama', 'Membimbing pembelajaran agama dan pembiasaan ibadah.', 'building'],
            ['Guru Pengembangan Minat', 'Mendampingi kegiatan olahraga, seni, dan keterampilan.', 'book'],
            ['Tenaga Kependidikan', 'Mendukung kegiatan belajar dan layanan madrasah.', 'globe'],
        ];
    @endphp

    <div class="lp-preview-bar" role="region" aria-label="Bilah mode pratinjau halaman utama">
        <div class="lp-preview-bar-info">
            <span class="lp-preview-badge">Mode Pratinjau</span>
            <span>Sentuh bagian yang ingin diubah, lalu klik tombol <strong>Edit</strong> di pojok kanan bawah untuk
                memperbarui informasi.</span>
        </div>
        <div class="lp-preview-bar-actions">
            <a href="{{ $urlDataSekolah }}" class="lp-preview-link">&larr; Kembali ke Data Sekolah</a>
            <a href="{{ $urlPublik }}" target="_blank" rel="noopener" class="lp-preview-link">Lihat Halaman
                Publik</a>
        </div>
    </div>

    @if (session('status'))
        <div class="lp-preview-toast" role="status">{{ session('status') }}</div>
    @endif

    <x-public-header :school-name="$namaSekolah" :portal="$portal" />

    <main id="beranda" tabindex="-1">
        {{-- HERO (Wewenang Operator) --}}
        <section class="landing-band landing-hero" aria-labelledby="landing-title">
            <div class="landing-wrap landing-hero-grid">
                <div class="lp-editable">
                    <span
                        class="landing-chip">{{ $sekolah?->status_akreditasi ? 'Akreditasi ' . $sekolah->status_akreditasi : 'Madrasah Ibtidaiyah' }}</span>
                    <h1 id="landing-title">Sistem Informasi &amp; Portal Akademik {{ $namaSekolah }}</h1>
                    <p class="landing-intro">
                        {{ $sekolah?->deskripsi_singkat ?: 'Portal informasi, akademik, administrasi, dan layanan digital MI Assaidiyyah untuk siswa, orang tua, guru, dan tenaga kependidikan.' }}
                    </p>
                    <div class="landing-hero-lines" aria-hidden="true"><span></span><span></span></div>
                    <div class="landing-actions">
                        <a class="landing-button" href="#profil">Jelajahi Profil Madrasah</a>
                        <a class="landing-button landing-button-soft" href="#program">Program Unggulan</a>
                    </div>
                    <div class="landing-hero-meta">
                        <span>Kurikulum Merdeka &amp; Kemenag RI</span><span class="landing-hero-portal-meta"><span
                                aria-hidden="true">•</span> Portal Terintegrasi</span>
                    </div>

                    <button type="button" class="lp-edit-btn" data-lp-edit="hero"
                        data-lp-title="Edit Identitas &amp; Teks Pembuka" aria-label="Edit Identitas dan Teks Pembuka">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        <span>Edit</span>
                    </button>
                </div>

                <figure class="landing-hero-photo lp-editable">
                    <x-landing-photo :src="$fotoGedungSaatIni" label="Foto Gedung & Lingkungan Madrasah" :caption="$fotoGedungSaatIni ? null : 'Foto resmi madrasah dalam format lanskap'" />
                    <figcaption>
                        <span>Gedung dan Lingkungan {{ $namaSekolah }}</span>
                        @unless ($fotoGedungSaatIni)
                            <span>Rasio 4:3</span>
                        @endunless
                    </figcaption>

                    <button type="button" class="lp-edit-btn" data-lp-edit="foto-gedung"
                        data-lp-title="Ubah Foto Gedung Madrasah" aria-label="Ubah Foto Gedung Madrasah">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                        </svg>
                        <span>Edit</span>
                    </button>
                </figure>
            </div>
        </section>

        {{-- VISI & MISI (Wewenang Operator) --}}
        <section class="landing-band landing-band-soft" id="profil" aria-labelledby="landing-profil-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Profil Lembaga</p>
                    <h2 id="landing-profil-title">Visi &amp; Misi Madrasah</h2>
                    <p>Landasan filosofis dan komitmen pendidikan dasar Islam di lingkungan {{ $namaSekolah }}.</p>
                </header>
                <div class="landing-split">
                    <article class="landing-card landing-profile-card landing-vision lp-editable">
                        <header class="landing-panel-head">
                            <h3>Visi Utama</h3><span>{{ $namaSekolah }}</span>
                        </header>
                        <blockquote>
                            “{{ $sekolah?->visi ?: 'Membentuk Pribadi Islami Nan Mandiri, Berbudi Pekerti dan Bermoderasi di Era Digitalisasi' }}”
                        </blockquote>
                        <footer>Visi Madrasah</footer>

                        <button type="button" class="lp-edit-btn" data-lp-edit="visi"
                            data-lp-title="Edit Visi Madrasah" aria-label="Edit Visi Madrasah">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            <span>Edit</span>
                        </button>
                    </article>

                    <article class="landing-card landing-profile-card lp-editable">
                        <header class="landing-panel-head">
                            <h3>Misi Madrasah</h3><span>Komitmen Madrasah</span>
                        </header>
                        <ol class="landing-missions">
                            @foreach ($misi as $isi)
                                <li><span aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                                    <p>{{ $isi }}</p>
                                </li>
                            @endforeach
                        </ol>

                        <button type="button" class="lp-edit-btn" data-lp-edit="misi"
                            data-lp-title="Edit Daftar Misi Madrasah" aria-label="Edit Daftar Misi Madrasah">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            <span>Edit</span>
                        </button>
                    </article>
                </div>
            </div>
        </section>

        {{-- PROGRAM UNGGULAN (Dikelola Humas - tanpa tombol edit di Operator) --}}
        <section class="landing-band" id="program" aria-labelledby="landing-program-title">
            <div class="landing-wrap">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Kurikulum &amp; Ekstrakurikuler</p>
                    <h2 id="landing-program-title">Program Unggulan Madrasah</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($programUnggulan as $program)
                        <article class="landing-card landing-tile">
                            <x-landing-photo :src="$program->foto ? route('publik.foto', ['program', $program->id]) : null" :label="'Foto ' . $program->nama" />
                            <div class="landing-tile-body">
                                <span class="landing-chip">Program Madrasah</span>
                                <h3>{{ $program->nama }}</h3>
                                @if ($program->deskripsi)
                                    <p>{{ Str::limit($program->deskripsi, 160) }}</p>
                                @endif
                            </div>
                        </article>
                    @empty
                        @foreach ($programContoh as [$jenis, $nama, $deskripsi, $cakupan])
                            <article class="landing-card landing-tile">
                                <x-landing-photo label="Foto Program" />
                                <div class="landing-tile-body">
                                    <span class="landing-chip">{{ $jenis }}</span>
                                    <h3>{{ $nama }}</h3>
                                    <p>{{ $deskripsi }}</p>
                                    <footer class="landing-tile-foot"><span>{{ $cakupan }}</span></footer>
                                </div>
                            </article>
                        @endforeach
                    @endforelse
                </div>
            </div>
        </section>

        {{-- PROFIL GURU (Dikelola Humas - tanpa tombol edit di Operator) --}}
        <section class="landing-band landing-band-soft" id="fasilitas" aria-labelledby="landing-guru-title">
            <div class="landing-wrap" id="guru">
                <header class="landing-section-head">
                    <h2 id="landing-guru-title">Profil Guru</h2>
                    <p>Kenali tenaga pendidik dan staf yang mendampingi kegiatan belajar siswa.</p>
                </header>
                <div class="landing-grid landing-grid-four">
                    @forelse ($profilGuruPublik as $guru)
                        @php($namaGuru = $guru->nama_tampil ?: ($guru->pegawai?->nama_lengkap ?: 'Tenaga Pendidik'))
                        <article class="landing-card landing-tile">
                            <x-landing-photo :src="$guru->foto ? route('publik.foto', ['guru', $guru->id]) : null" :label="'Foto ' . $namaGuru" icon="person" />
                            <div class="landing-tile-body">
                                <h3>{{ $namaGuru }}</h3>
                                @if ($guru->jabatan_tampil)
                                    <p>{{ $guru->jabatan_tampil }}</p>
                                @endif
                                @if ($guru->bio_singkat)
                                    <p>{{ $guru->bio_singkat }}</p>
                                @endif
                            </div>
                        </article>
                    @empty
                        @foreach ($guruContoh as [$nama, $deskripsi, $ikon])
                            <article class="landing-card landing-tile">
                                <x-landing-photo :label="'Foto ' . $nama" :icon="$ikon" />
                                <div class="landing-tile-body">
                                    <h3>{{ $nama }}</h3>
                                    <p>{{ $deskripsi }}</p>
                                </div>
                            </article>
                        @endforeach
                    @endforelse
                </div>
            </div>
        </section>

        {{-- PRESTASI SISWA (Dikelola Humas - tanpa tombol edit di Operator) --}}
        <section class="landing-band" id="berita" aria-labelledby="landing-prestasi-title">
            <div class="landing-wrap" id="prestasi">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Katalog Siswa</p>
                    <h2 id="landing-prestasi-title">Katalog Prestasi Siswa</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($prestasiSekolah as $prestasi)
                        <article class="landing-card landing-tile">
                            <x-landing-photo :src="$prestasi->foto ? route('publik.foto', ['prestasi', $prestasi->id]) : null" :label="'Foto ' . $prestasi->judul" icon="" />
                            <div class="landing-tile-body">
                                <div class="landing-item-meta">
                                    <span>{{ $prestasi->kategori ?: 'Prestasi Siswa' }}</span>
                                    @if ($prestasi->tanggal || $prestasi->tahun)
                                        <span
                                            aria-hidden="true">•</span><span>{{ $prestasi->tanggal?->locale('id')->translatedFormat('j F Y') ?? $prestasi->tahun }}</span>
                                    @endif
                                </div>
                                <h3>{{ $prestasi->judul }}</h3>
                                @if ($prestasi->deskripsi)
                                    <p>{{ Str::limit($prestasi->deskripsi, 160) }}</p>
                                @endif
                            </div>
                        </article>
                    @empty
                        @foreach (['Akademik', 'Seni', 'Olahraga'] as $kategori)
                            <article class="landing-card landing-tile">
                                <x-landing-photo label="Foto Prestasi" icon="" />
                                <div class="landing-tile-body">
                                    <div class="landing-item-meta">{{ $kategori }}</div>
                                    <h3>Prestasi {{ $kategori }}</h3>
                                    <p>Belum ada prestasi yang dipublikasikan.</p>
                                </div>
                            </article>
                        @endforeach
                    @endforelse
                </div>
            </div>
        </section>

        {{-- PERPUSTAKAAN DIGITAL --}}
        <section class="landing-band landing-library-band" id="perpustakaan" aria-labelledby="landing-library-title">
            <div class="landing-wrap">
                <div class="landing-card landing-library">
                    <div>
                        <span class="landing-chip">Koleksi Literasi Madrasah</span>
                        <h2 id="landing-library-title">Perpustakaan Digital</h2>
                        <p>
                            Akses modul pembelajaran, buku pegangan siswa, dan literatur Islam secara daring.
                            @auth Buka katalog untuk menemukan bacaan yang tersedia.
                            @else
                            Masuk ke portal untuk membuka katalog bacaan madrasah. @endauth
                        </p>
                        <div class="landing-actions">
                            <a class="landing-button" href="{{ $katalog }}"><x-landing-icon name="book" />
                                Buka Perpustakaan Digital</a>
                            <small>Mendukung format e-book dan modul pembelajaran.</small>
                        </div>
                    </div>
                    <x-landing-photo class="landing-library-preview" label="Pratinjau Katalog"
                        caption="E-Book Pembelajaran MI" icon="document" :src="$katalogSampulUrl ?? null" />
                </div>
            </div>
        </section>

        {{-- KONTAK (Wewenang Operator) --}}
        <section class="landing-band" id="kontak" aria-labelledby="landing-contact-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Sekretariat Madrasah</p>
                    <h2 id="landing-contact-title">Hubungi Kami</h2>
                    <p>Saluran komunikasi resmi untuk pertanyaan wali siswa, pendaftaran, dan informasi umum.</p>
                </header>
                <div class="landing-split landing-contact">
                    <div class="landing-contact-sidebar lp-editable">
                        <dl class="landing-card landing-contact-info">
                            <div>
                                <dt>Alamat Madrasah</dt>
                                <dd>{{ $alamat ?: 'Alamat madrasah belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Telepon / WhatsApp</dt>
                                <dd>{{ $sekolah?->telepon ?: 'Nomor kontak belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Pos-el Resmi</dt>
                                <dd>{{ $sekolah?->email ?: 'Alamat email belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Waktu Pelayanan Administrasi</dt>
                                <dd>Hubungi Tata Usaha untuk informasi jam pelayanan.</dd>
                            </div>
                        </dl>
                        <div class="landing-card landing-map">
                            @if ($petaEmbed)
                                <iframe class="landing-map-frame" src="{{ $petaEmbed }}"
                                    title="Peta Lokasi {{ $namaSekolah }}" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                            @elseif ($petaTautan)
                                <a class="landing-map-inner" href="{{ $petaTautan }}" target="_blank"
                                    rel="noopener">
                                    <x-landing-icon name="pin" />
                                    <span>Lihat Lokasi Madrasah di Peta</span>
                                </a>
                            @else
                                <div class="landing-map-inner">
                                    <x-landing-icon name="pin" /><span>Peta Lokasi Madrasah</span><small>Lokasi
                                        belum dipublikasikan.</small>
                                </div>
                            @endif
                        </div>

                        <button type="button" class="lp-edit-btn" data-lp-edit="kontak"
                            data-lp-title="Edit Alamat &amp; Kontak Madrasah"
                            aria-label="Edit Alamat dan Kontak Madrasah">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                aria-hidden="true">
                                <path d="M12 20h9" />
                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                            </svg>
                            <span>Edit</span>
                        </button>
                    </div>

                    <div class="landing-card landing-contact-form">
                        <h3>Formulir Pesan Pengunjung</h3>
                        <p style="color:#64748b; font-size:14px;">Formulir ini digunakan pengunjung halaman utama untuk
                            mengirim pertanyaan ke Tata Usaha madrasah.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-wrap">
            <div class="landing-footer-grid lp-editable">
                <div>
                    <h2>{{ $namaSekolah }}</h2>
                    <p>{{ $sekolah?->deskripsi_singkat ?: 'Madrasah ibtidaiyah yang memadukan pendidikan dasar dan pembiasaan nilai keislaman.' }}
                    </p>
                    @if ($sekolah?->status_akreditasi)
                        <p>Akreditasi Kemenag {{ $sekolah->status_akreditasi }}</p>
                    @endif
                </div>
                <div>
                    <h3>Tautan Halaman</h3>
                    <ul>
                        <li><a href="#beranda">Beranda Utama</a></li>
                        <li><a href="#profil">Profil &amp; Visi Misi</a></li>
                        <li><a href="#program">Program Unggulan</a></li>
                        <li><a href="#fasilitas">Profil Guru</a></li>
                        <li><a href="#berita">Prestasi Siswa</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Layanan Internal</h3>
                    <ul>
                        <li><a href="{{ $katalog }}">Perpustakaan Digital</a></li>
                        <li><a href="{{ $portal }}">Portal Siswa &amp; Wali</a></li>
                        <li><a href="{{ $portal }}">Portal Pendidik</a></li>
                        <li><a href="{{ $portal }}">Portal Tata Usaha</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Sekretariat</h3>
                    <ul>
                        <li><a href="#kontak">Informasi Kontak Madrasah</a></li>
                        @if ($sekolah?->telepon)
                            <li>{{ $sekolah->telepon }}</li>
                        @endif
                        @if ($sekolah?->email)
                            <li>{{ $sekolah->email }}</li>
                        @endif
                    </ul>
                    <p>Kemenag EMIS 4.0 &amp; SIMPATIKA</p>
                </div>

                <button type="button" class="lp-edit-btn" data-lp-edit="hero"
                    data-lp-title="Edit Identitas &amp; Keterangan Footer"
                    aria-label="Edit Identitas dan Keterangan Footer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        aria-hidden="true">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                    <span>Edit</span>
                </button>
            </div>
            <div class="landing-footer-end">
                <span>© {{ now()->year }} {{ $namaSekolah }}. Sistem Informasi Madrasah.</span>
            </div>
        </div>
    </footer>

    {{-- Modal Edit Dinamis --}}
    <dialog id="lp-edit-modal" class="lp-edit-modal" aria-labelledby="lp-modal-heading">
        <form id="lp-modal-form" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <header class="lp-modal-head">
                <h2 id="lp-modal-heading">Edit Konten</h2>
                <button type="button" class="lp-modal-close" data-lp-close aria-label="Tutup">&times;</button>
            </header>

            <div class="lp-modal-body" id="lp-modal-body"></div>

            <footer class="lp-modal-foot">
                <button type="button" class="lp-btn-cancel" data-lp-close>Batal</button>
                <button type="submit" class="lp-btn-save">Simpan Perubahan</button>
            </footer>
        </form>
    </dialog>

    {{-- Template Form Per Bagian --}}
    <template id="tpl-lp-hero">
        <label class="lp-field">
            <span>Nama Madrasah</span>
            <input type="text" name="nama" value="{{ $sekolah?->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah' }}"
                required>
        </label>
        <label class="lp-field">
            <span>Status Akreditasi</span>
            <input type="text" name="akreditasi"
                value="{{ $sekolah?->status_akreditasi ?? ($sekolah?->akreditasi ?? '') }}"
                placeholder="Contoh: A (Unggul)">
        </label>
        <label class="lp-field">
            <span>Deskripsi Singkat Madrasah</span>
            <textarea name="deskripsi_singkat" rows="4" placeholder="Tuliskan ringkasan profil madrasah...">{{ $sekolah?->deskripsi_singkat ?? '' }}</textarea>
        </label>
    </template>

    <template id="tpl-lp-foto-gedung">
        <input type="hidden" name="nama" value="{{ $sekolah?->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah' }}">

        <div class="lp-photo-preview-box" id="lp-gedung-preview-wrap">
            <img id="lp-gedung-preview-img" src="{{ $fotoGedungSaatIni ?? '' }}"
                alt="Pratinjau foto gedung madrasah" @if (!$fotoGedungSaatIni) hidden @endif>
            <span class="lp-photo-preview-caption" id="lp-gedung-preview-caption">
                @if ($fotoGedungSaatIni)
                    Foto gedung yang tampil saat ini. Pilih gambar baru di bawah untuk menggantinya.
                @else
                    Belum ada foto gedung tersimpan. Pilih gambar untuk melihat pratinjau.
                @endif
            </span>
        </div>

        <label class="lp-field">
            <span>Pilih Foto Gedung Madrasah</span>
            <input type="file" id="lp-gedung-file-input" name="foto_gedung"
                accept="image/jpeg,image/png,image/webp" required>
        </label>
        <p class="lp-modal-note">Gunakan foto berformat JPG, PNG, atau WEBP dengan ukuran maksimal 5 MB.</p>
    </template>

    <template id="tpl-lp-visi">
        <label class="lp-field">
            <span>Visi Madrasah</span>
            <textarea name="visi" rows="4" placeholder="Tuliskan visi utama madrasah...">{{ $sekolah?->visi ?? '' }}</textarea>
        </label>
        @foreach ($misi as $butir)
            <input type="hidden" name="misi[]" value="{{ $butir }}">
        @endforeach
    </template>

    <template id="tpl-lp-misi">
        <input type="hidden" name="visi" value="{{ $sekolah?->visi ?? '' }}">
        <div class="lp-misi-list" id="lp-misi-list">
            @foreach ($misi as $i => $butir)
                <div class="lp-misi-item" data-lp-misi-row>
                    <span class="lp-misi-num" data-lp-misi-num>{{ $i + 1 }}</span>
                    <textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-{{ $i + 1 }}...">{{ $butir }}</textarea>
                    <button type="button" class="lp-misi-del" data-lp-misi-del>Hapus</button>
                </div>
            @endforeach
        </div>
        <button type="button" class="lp-misi-add" id="lp-misi-add">+ Tambah Butir Misi</button>
    </template>

    <template id="tpl-lp-kontak">
        <input type="hidden" name="nama" value="{{ $sekolah?->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah' }}">
        <label class="lp-field">
            <span>Alamat Lengkap Madrasah</span>
            <textarea name="alamat" rows="3" placeholder="Tuliskan alamat lengkap madrasah...">{{ $sekolah?->alamat ?? '' }}</textarea>
        </label>
        <label class="lp-field">
            <span>Telepon / WhatsApp</span>
            <input type="text" name="telepon" value="{{ $sekolah?->telepon ?? '' }}"
                placeholder="Contoh: (0263) 512345">
        </label>
        <label class="lp-field">
            <span>Email Resmi</span>
            <input type="email" name="email" value="{{ $sekolah?->email ?? '' }}"
                placeholder="Contoh: info@miassaidiyyah.sch.id">
        </label>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dialog = document.getElementById('lp-edit-modal');
            const form = document.getElementById('lp-modal-form');
            const body = document.getElementById('lp-modal-body');
            const heading = document.getElementById('lp-modal-heading');
            let activeObjectUrl = null;

            const actionMap = {
                'hero': @json($urlUpdateSekolah),
                'foto-gedung': @json($urlUpdateSekolah),
                'kontak': @json($urlUpdateSekolah),
                'visi': @json($urlUpdateVisiMisi),
                'misi': @json($urlUpdateVisiMisi),
            };

            function revokeFotoPreviewUrl() {
                if (activeObjectUrl) {
                    URL.revokeObjectURL(activeObjectUrl);
                    activeObjectUrl = null;
                }
            }

            function closeDialog() {
                revokeFotoPreviewUrl();
                if (!dialog) return;
                if (typeof dialog.close === 'function' && dialog.open) {
                    dialog.close();
                } else {
                    dialog.removeAttribute('open');
                }
            }

            document.querySelectorAll('[data-lp-close]').forEach((el) => {
                el.addEventListener('click', closeDialog);
            });

            dialog?.addEventListener('click', function(e) {
                if (e.target === dialog) closeDialog();
            });

            document.querySelectorAll('[data-lp-edit]').forEach((btn) => {
                btn.addEventListener('click', function() {
                    const key = this.getAttribute('data-lp-edit');
                    const title = this.getAttribute('data-lp-title') || 'Edit Konten';
                    const tpl = document.getElementById('tpl-lp-' + key);
                    if (!tpl || !dialog || !form || !body) return;

                    revokeFotoPreviewUrl();
                    heading.textContent = title;
                    form.action = actionMap[key] || @json($urlUpdateSekolah);
                    body.innerHTML = '';
                    body.appendChild(tpl.content.cloneNode(true));

                    // Pratinjau foto gedung saat file gambar dipilih
                    const gedungInput = body.querySelector('#lp-gedung-file-input');
                    const gedungImg = body.querySelector('#lp-gedung-preview-img');
                    const gedungCaption = body.querySelector('#lp-gedung-preview-caption');

                    if (gedungInput && gedungImg) {
                        gedungInput.addEventListener('change', function() {
                            revokeFotoPreviewUrl();
                            const file = this.files && this.files[0] ? this.files[0] : null;
                            if (!file) return;

                            activeObjectUrl = URL.createObjectURL(file);
                            gedungImg.src = activeObjectUrl;
                            gedungImg.hidden = false;
                            if (gedungCaption) {
                                gedungCaption.textContent = 'Pratinjau foto baru: ' + file
                                    .name;
                            }
                        });
                    }

                    // Kelola daftar butir misi
                    const misiList = body.querySelector('#lp-misi-list');
                    const misiAdd = body.querySelector('#lp-misi-add');

                    function renumberMisi() {
                        if (!misiList) return;
                        misiList.querySelectorAll('[data-lp-misi-row]').forEach((row, idx) => {
                            const num = row.querySelector('[data-lp-misi-num]');
                            const ta = row.querySelector('textarea');
                            if (num) num.textContent = String(idx + 1);
                            if (ta) ta.placeholder = 'Tuliskan butir misi ke-' + (idx + 1) +
                                '...';
                        });
                    }

                    if (misiList && misiAdd) {
                        misiAdd.addEventListener('click', function() {
                            const n = misiList.querySelectorAll('[data-lp-misi-row]')
                                .length + 1;
                            const row = document.createElement('div');
                            row.className = 'lp-misi-item';
                            row.setAttribute('data-lp-misi-row', '');
                            row.innerHTML =
                                '<span class="lp-misi-num" data-lp-misi-num>' + n +
                                '</span>' +
                                '<textarea name="misi[]" rows="2" placeholder="Tuliskan butir misi ke-' +
                                n + '..."></textarea>' +
                                '<button type="button" class="lp-misi-del" data-lp-misi-del>Hapus</button>';
                            misiList.appendChild(row);
                        });

                        misiList.addEventListener('click', function(ev) {
                            const del = ev.target.closest('[data-lp-misi-del]');
                            if (!del) return;
                            const rows = misiList.querySelectorAll('[data-lp-misi-row]');
                            if (rows.length > 1) {
                                del.closest('[data-lp-misi-row]')?.remove();
                                renumberMisi();
                            } else {
                                const ta = rows[0]?.querySelector('textarea');
                                if (ta) ta.value = '';
                            }
                        });
                    }

                    if (typeof dialog.showModal === 'function') {
                        dialog.showModal();
                    } else {
                        dialog.setAttribute('open', '');
                    }
                });
            });
        });
    </script>
</body>

</html>

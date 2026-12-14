<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Pratinjau profil madrasah, program, prestasi siswa, dan layanan digital MI Assaidiyyah.">
    <title>Pratinjau Landing Page — MI Assaidiyyah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/landing.css', 'resources/css/components/feedback.css', 'resources/js/landing.js', 'resources/js/app.js'])
    <style>
        .hlp-preview-bar {
            position: sticky;
            top: 0;
            z-index: 9999;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 24px;
            background: #0f172a;
            color: #f8fafc;
            border-bottom: 1px solid #1e293b;
            font-size: 13px;
        }

        .hlp-preview-bar-info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .hlp-preview-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 999px;
            background: #2563eb;
            color: #ffffff;
            font-size: 11.5px;
            font-weight: 700;
        }

        .hlp-preview-bar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .hlp-preview-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 13px;
            border-radius: 8px;
            border: 1px solid #334155;
            background: #1e293b;
            color: #f8fafc;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .hlp-preview-link:hover {
            background: #334155;
        }

        .hlp-preview-link.is-primary {
            background: #2563eb;
            border-color: #1d4ed8;
            color: #ffffff;
        }

        .hlp-preview-link.is-primary:hover {
            background: #1d4ed8;
        }

        @media (max-width: 640px) {
            .hlp-preview-bar {
                padding-inline: 14px;
            }

            .hlp-preview-link {
                min-height: 44px;
            }
        }

        .hlp-editable-band {
            position: relative;
        }

        .hlp-activity-target {
            scroll-margin-top: 80px;
        }

        @media (max-width: 640px) {
            .hlp-activity-target {
                scroll-margin-top: 150px;
            }
        }

        .hlp-edit-trigger {
            position: absolute;
            right: 24px;
            bottom: 20px;
            z-index: 30;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 999px;
            background: #0f172a;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.22);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            opacity: 0.92;
            transition: transform 0.15s ease, background-color 0.15s ease, opacity 0.15s ease;
        }

        .hlp-edit-trigger:hover {
            background: #2563eb;
            opacity: 1;
            transform: translateY(-1px);
        }

        .hlp-edit-trigger svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        dialog.hlp-modal {
            width: min(560px, calc(100vw - 32px));
            margin: auto;
            padding: 0;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
        }

        dialog.hlp-modal::backdrop {
            background: rgba(15, 23, 42, 0.55);
        }

        .hlp-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hlp-modal-head h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
        }

        .hlp-modal-close {
            border: 0;
            background: transparent;
            font-size: 22px;
            line-height: 1;
            cursor: pointer;
            color: #64748b;
        }

        .hlp-modal-body {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 20px;
        }

        .hlp-modal-body label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .hlp-modal-body input,
        .hlp-modal-body textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13.5px;
            color: #0f172a;
            font-family: inherit;
        }

        .hlp-modal-foot {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .hlp-btn-cancel {
            padding: 8px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hlp-btn-save {
            padding: 8px 16px;
            border: 1px solid #1d4ed8;
            border-radius: 9px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hlp-toast-stack {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            width: max-content;
            max-width: calc(100vw - 32px);
            pointer-events: none;
        }

        .hlp-toast {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            width: 100%;
            max-width: 440px;
            padding: 13px 16px;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.22);
            font-size: 13px;
            font-weight: 600;
            line-height: 1.45;
            pointer-events: auto;
            animation: hlpToastBottomIn 0.2s ease-out;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }

        .hlp-toast.is-hiding {
            opacity: 0;
            transform: translateY(8px);
        }

        .hlp-toast-success {
            background: #ffffff;
            border: 1px solid #86efac;
            border-left: 4px solid #16a34a;
            color: #14532d;
        }

        .hlp-toast-error {
            background: #ffffff;
            border: 1px solid #fca5a5;
            border-left: 4px solid #dc2626;
            color: #7f1d1d;
        }

        .hlp-toast-body {
            flex: 1;
        }

        .hlp-toast-body ul {
            margin: 0;
            padding-left: 16px;
            font-weight: 500;
        }

        .hlp-toast-close {
            border: 0;
            background: transparent;
            color: inherit;
            font-size: 16px;
            line-height: 1;
            padding: 0 2px;
            cursor: pointer;
            opacity: 0.7;
        }

        .hlp-toast-close:hover {
            opacity: 1;
        }

        @keyframes hlpToastBottomIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="landing-page">
    @php
        $namaSekolah = $sekolah?->nama ?: 'MI Assaidiyyah';
        $alamat = $kontak->alamat ?? $sekolah?->alamat;
        $teleponTampil = $kontak->telepon ?? $sekolah?->telepon;
        $emailTampil = $kontak->email ?? $sekolah?->email;
        $katalog = \Illuminate\Support\Facades\Route::has('publik.perpustakaan.index')
            ? route('publik.perpustakaan.index')
            : url('/perpustakaan');
        $portal = $portal ?? (\Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login'));

        $misi = $misiSekolah->isNotEmpty()
            ? $misiSekolah->map(fn($row) => is_object($row) ? $row->isi ?? '' : (string) $row)->filter()
            : collect([
                'Menanamkan keimanan dan ketakwaan melalui pengamalan karakter keislaman.',
                'Membina kemandirian peserta didik melalui kegiatan pembiasaan kewirausahaan dan pengembangan diri.',
                'Mengoptimalkan proses pembelajaran dan bimbingan.',
                'Mengembangkan ilmu pengetahuan dan teknologi berdasarkan minat, bakat, dan potensi.',
                'Menjalin kerja sama yang harmonis antarwarga sekolah dan lembaga lain yang terkait.',
            ]);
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
        $kolomKontak = [
            'nama_pengirim' => ['Nama Lengkap', 'name', 150],
            'kontak' => ['Email / Kontak Aktif', null, 100],
            'subjek' => ['Subjek', null, 150],
            'pesan' => ['Pesan', null, 3000],
        ];

        $heroBadge = !empty($kontenBeranda?->badge)
            ? $kontenBeranda->badge
            : ($sekolah?->status_akreditasi
                ? 'Akreditasi ' . $sekolah->status_akreditasi
                : 'Madrasah Ibtidaiyah');
        $heroTitle = !empty($kontenBeranda?->headline)
            ? $kontenBeranda->headline
            : 'Sistem Informasi & Portal Akademik ' . $namaSekolah;
        $heroIntro = !empty($kontenBeranda?->intro)
            ? $kontenBeranda->intro
            : ($sekolah?->deskripsi_singkat ?:
            'Portal informasi, akademik, administrasi, dan layanan digital MI Assaidiyyah untuk siswa, orang tua, guru, dan tenaga kependidikan.');

        $heroBannerSrc = null;
        if (!empty($kontenBeranda?->banner_berkas_id)) {
            $berkasBanner = \App\Models\Berkas::query()->find($kontenBeranda->banner_berkas_id);
            if ($berkasBanner && !empty($berkasBanner->path)) {
                $cleanPath = ltrim((string) $berkasBanner->path, '/');
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
                    $heroBannerSrc = '/storage/' . $cleanPath;
                }
            }
        }
        if (!$heroBannerSrc && $sekolah?->fotoGedung) {
            $heroBannerSrc = route('publik.foto', ['gedung', $sekolah->id]);
        }

        $urlDashboard = \Illuminate\Support\Facades\Route::has('humas.dashboard')
            ? route('humas.dashboard')
            : url('/humas/dashboard');
        $urlEditProfil = \Illuminate\Support\Facades\Route::has('humas.profil-sekolah.edit')
            ? route('humas.profil-sekolah.edit')
            : url('/humas/profil');
        $urlEditProgram = \Illuminate\Support\Facades\Route::has('humas.program.index')
            ? route('humas.program.index')
            : url('/humas/program');
        $urlEditGuru = \Illuminate\Support\Facades\Route::has('humas.guru.index')
            ? route('humas.guru.index')
            : url('/humas/guru');
        $urlEditPrestasi = \Illuminate\Support\Facades\Route::has('humas.prestasi.index')
            ? route('humas.prestasi.index')
            : url('/humas/prestasi');

        $actionBeranda = \Illuminate\Support\Facades\Route::has('humas.beranda.update')
            ? route('humas.beranda.update')
            : url('/humas/beranda');
        $actionKontak = \Illuminate\Support\Facades\Route::has('humas.kontak.update')
            ? route('humas.kontak.update')
            : url('/humas/kontak');

        $petaRaw = trim((string) ($kontak->peta_url ?? ''));
        $petaUrl = null;
        if ($petaRaw !== '') {
            $petaUrl = preg_match('#^https?://#i', $petaRaw) ? $petaRaw : 'https://' . ltrim($petaRaw, '/');
        } elseif (!empty($alamat)) {
            $petaUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);
        }
    @endphp

    @if (session('status') || session('error') || $errors->any())
        <div class="hlp-toast-stack" id="hlp-toast-stack" aria-live="polite">
            @if (session('status'))
                <div class="hlp-toast hlp-toast-success" role="status" data-hlp-toast>
                    <div class="hlp-toast-body">{{ session('status') }}</div>
                    <button type="button" class="hlp-toast-close" aria-label="Tutup notifikasi"
                        data-hlp-toast-close>&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div class="hlp-toast hlp-toast-error" role="alert" data-hlp-toast>
                    <div class="hlp-toast-body">{{ session('error') }}</div>
                    <button type="button" class="hlp-toast-close" aria-label="Tutup notifikasi"
                        data-hlp-toast-close>&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="hlp-toast hlp-toast-error" role="alert" data-hlp-toast>
                    <div class="hlp-toast-body">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="hlp-toast-close" aria-label="Tutup notifikasi"
                        data-hlp-toast-close>&times;</button>
                </div>
            @endif
        </div>
    @endif

    <div class="hlp-preview-bar" role="region" aria-label="Bilah mode pratinjau halaman utama">
        <div class="hlp-preview-bar-info">
            <span class="hlp-preview-badge">Mode Pratinjau Humas</span>
            <span>Sentuh bagian yang ingin diubah, lalu klik tombol <strong>Edit</strong> di pojok kanan bawah untuk
                memperbarui konten.</span>
        </div>
        <div class="hlp-preview-bar-actions">
            <a href="{{ $urlDashboard }}" class="hlp-preview-link">
                <x-landing-icon name="arrow-left" :size="16" /> Kembali ke Dashboard
            </a>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="hlp-preview-link is-primary">Lihat
                Halaman Publik</a>
        </div>
    </div>

    <x-public-header :school-name="$namaSekolah" :portal="$portal" />

    <main id="beranda" tabindex="-1">
        <section class="landing-band landing-hero hlp-editable-band" aria-labelledby="landing-title">
            <div class="landing-wrap landing-hero-grid">
                <div>
                    <span class="landing-chip">{{ $heroBadge }}</span>
                    <h1 id="landing-title">{{ $heroTitle }}</h1>
                    <p class="landing-intro">{{ $heroIntro }}</p>
                    <div class="landing-hero-lines" aria-hidden="true"><span></span><span></span></div>
                    <div class="landing-actions">
                        <a class="landing-button" href="#profil">Jelajahi Profil Madrasah</a>
                        <a class="landing-button landing-button-soft" href="#program">Program Unggulan</a>
                    </div>
                    <div class="landing-hero-meta">
                        <span>Kurikulum Merdeka &amp; Kemenag RI</span><span class="landing-hero-portal-meta"><span
                                aria-hidden="true">•</span> Portal Terintegrasi</span>
                    </div>
                </div>
                <figure class="landing-hero-photo">
                    <x-landing-photo :src="$heroBannerSrc" label="Foto Gedung & Lingkungan Madrasah" :caption="$heroBannerSrc ? null : 'Foto resmi madrasah dalam format lanskap'" />
                    <figcaption>
                        <span>Gedung dan Lingkungan {{ $namaSekolah }}</span>
                        @unless ($heroBannerSrc)
                            <span>Rasio 4:3</span>
                        @endunless
                    </figcaption>
                </figure>
            </div>
            <button type="button" class="hlp-edit-trigger" data-open-humas-modal="beranda"
                data-modal-title="Edit Beranda / Hero">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Beranda</span>
            </button>
        </section>

        <section class="landing-band landing-band-soft hlp-editable-band" id="profil"
            aria-labelledby="landing-profil-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Profil Lembaga</p>
                    <h2 id="landing-profil-title">Visi &amp; Misi Madrasah</h2>
                    <p>Landasan filosofis dan komitmen pendidikan dasar Islam di lingkungan {{ $namaSekolah }}.
                    </p>
                </header>
                <div class="landing-split">
                    <article class="landing-card landing-profile-card landing-vision">
                        <header class="landing-panel-head">
                            <h3>Visi Utama</h3><span>{{ $namaSekolah }}</span>
                        </header>
                        <blockquote>
                            “{{ $sekolah?->visi ?: 'Membentuk Pribadi Islami Nan Mandiri, Berbudi Pekerti dan Bermoderasi di Era Digitalisasi' }}”
                        </blockquote>
                        <footer>Visi Madrasah</footer>
                    </article>
                    <article class="landing-card landing-profile-card">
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
                    </article>
                </div>
            </div>
            <a href="{{ $urlEditProfil }}" class="hlp-edit-trigger">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Visi &amp; Misi</span>
            </a>
        </section>

        <section class="landing-band hlp-editable-band" id="program" aria-labelledby="landing-program-title">
            <div class="landing-wrap">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Kurikulum &amp; Ekstrakurikuler</p>
                    <h2 id="landing-program-title">Program Unggulan Madrasah</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($programUnggulan as $program)
                        <article id="program-{{ $program->id }}" class="landing-card landing-tile hlp-activity-target">
                            <x-landing-photo :src="$program->foto ? route('publik.foto', ['program', $program->id]) : null" :label="'Foto ' . $program->nama" />
                            <div class="landing-tile-body">
                                <span class="landing-chip">{{ $program->kategori ?: 'Program Madrasah' }}</span>
                                <h3>{{ $program->nama }}</h3>
                                @if ($program->deskripsi)
                                    <p>{{ Str::limit($program->deskripsi, 160) }}</p>
                                    <footer class="landing-tile-foot">
                                        <button class="landing-text-action" type="button" data-landing-detail
                                            data-title="{{ $program->nama }}"
                                            data-description="{{ $program->deskripsi }}">Detail Program
                                            <x-landing-icon name="arrow" /></button>
                                    </footer>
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
            <a href="{{ $urlEditProgram }}" class="hlp-edit-trigger">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Program</span>
            </a>
        </section>

        <section class="landing-band landing-band-soft hlp-editable-band" id="fasilitas"
            aria-labelledby="landing-guru-title">
            <div class="landing-wrap" id="guru">
                <header class="landing-section-head">
                    <h2 id="landing-guru-title">Profil Guru</h2>
                    <p>Kenali tenaga pendidik dan staf yang mendampingi kegiatan belajar siswa.</p>
                </header>
                <div class="landing-grid landing-grid-four">
                    @forelse ($profilGuruPublik as $guru)
                        @php($namaGuru = $guru->nama_tampil ?: ($guru->pegawai?->nama_lengkap ?: 'Tenaga Pendidik'))
                        <article id="guru-{{ $guru->id }}" class="landing-card landing-tile hlp-activity-target">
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
            <a href="{{ $urlEditGuru }}" class="hlp-edit-trigger">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Profil Guru</span>
            </a>
        </section>

        <section class="landing-band hlp-editable-band" id="berita" aria-labelledby="landing-prestasi-title">
            <div class="landing-wrap" id="prestasi">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Katalog Siswa</p>
                    <h2 id="landing-prestasi-title">Katalog Prestasi Siswa</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($prestasiSekolah as $prestasi)
                        <article id="prestasi-{{ $prestasi->id }}" class="landing-card landing-tile hlp-activity-target">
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
                                    <footer class="landing-tile-foot">
                                        <button class="landing-text-action" type="button" data-landing-detail
                                            data-title="{{ $prestasi->judul }}"
                                            data-description="{{ $prestasi->deskripsi }}">Baca Selengkapnya
                                            <x-landing-icon name="arrow" /></button>
                                    </footer>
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
            <a href="{{ $urlEditPrestasi }}" class="hlp-edit-trigger">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Prestasi</span>
            </a>
        </section>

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
                        caption="E-Book Pembelajaran MI" icon="document" />
                </div>
            </div>
        </section>

        <section class="landing-band hlp-editable-band" id="kontak" aria-labelledby="landing-contact-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Sekretariat Madrasah</p>
                    <h2 id="landing-contact-title">Hubungi Kami</h2>
                    <p>Saluran komunikasi resmi untuk pertanyaan wali siswa, pendaftaran, dan informasi umum.</p>
                </header>
                <div class="landing-split landing-contact">
                    <div class="landing-contact-sidebar">
                        <dl class="landing-card landing-contact-info">
                            <div>
                                <dt>Alamat Madrasah</dt>
                                <dd>{{ $alamat ?: 'Alamat madrasah belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Telepon / WhatsApp</dt>
                                <dd>{{ $teleponTampil ?: 'Nomor kontak belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Pos-el Resmi</dt>
                                <dd>{{ $emailTampil ?: 'Alamat email belum dipublikasikan.' }}</dd>
                            </div>
                            <div>
                                <dt>Waktu Pelayanan Administrasi</dt>
                                <dd>{{ $kontak->jam_layanan ?? 'Hubungi Tata Usaha untuk informasi jam pelayanan.' }}
                                </dd>
                            </div>
                        </dl>
                        <div class="landing-card landing-map">
                            @if ($petaUrl)
                                <a class="landing-map-inner" href="{{ $petaUrl }}" target="_blank"
                                    rel="noopener">
                                    <x-landing-icon name="pin" />
                                    <span>Lihat Lokasi Madrasah di Peta</span>
                                </a>
                            @else
                                <div class="landing-map-inner">
                                    <x-landing-icon name="pin" />
                                    <span>Peta Lokasi Madrasah</span>
                                    <small>Lokasi belum dipublikasikan.</small>
                                </div>
                            @endif
                        </div>
                    </div>
                    <form class="landing-card landing-contact-form" method="POST"
                        action="{{ route('publik.kontak.store') }}" data-confirm-action="contact" novalidate>
                        @csrf
                        <h3>Kirim Pesan ke Tata Usaha</h3>
                        @if (session('pesan_kontak_status'))
                            <p class="landing-contact-status" role="status">{{ session('pesan_kontak_status') }}
                            </p>
                        @endif
                        @foreach ($kolomKontak as $nama => [$label, $autocomplete, $batas])
                            <div class="landing-field">
                                <label for="landing-contact-{{ $nama }}">{{ $label }}</label>
                                @if ($nama === 'pesan')
                                    <textarea id="landing-contact-{{ $nama }}" name="{{ $nama }}" maxlength="{{ $batas }}"
                                        rows="4" required
                                        @error($nama, 'kontak') aria-invalid="true" aria-describedby="landing-error-{{ $nama }}" @enderror>{{ old($nama) }}</textarea>
                                @else
                                    <input id="landing-contact-{{ $nama }}" name="{{ $nama }}"
                                        maxlength="{{ $batas }}" value="{{ old($nama) }}" required
                                        @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                                        @error($nama, 'kontak') aria-invalid="true" aria-describedby="landing-error-{{ $nama }}" @enderror>
                                @endif
                                @error($nama, 'kontak')
                                    <p class="landing-field-error" id="landing-error-{{ $nama }}">
                                        {{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                        <button class="landing-button" type="submit">Kirim Pesan</button>
                    </form>
                </div>
            </div>
            <button type="button" class="hlp-edit-trigger" data-open-humas-modal="kontak"
                data-modal-title="Edit Kontak & Media Resmi">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 20h9M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                </svg>
                <span>Edit Kontak</span>
            </button>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-wrap">
            <div class="landing-footer-grid">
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
                        @if ($teleponTampil)
                            <li>{{ $teleponTampil }}</li>
                        @endif
                        @if ($emailTampil)
                            <li>{{ $emailTampil }}</li>
                        @endif
                    </ul>
                    <p>Kemenag EMIS 4.0 &amp; SIMPATIKA</p>
                </div>
            </div>
            <div class="landing-footer-end">
                <span>© {{ now()->year }} {{ $namaSekolah }}. Sistem Informasi Madrasah.</span>
            </div>
        </div>
    </footer>

    <dialog class="landing-dialog" id="landing-detail" aria-labelledby="landing-detail-title">
        <header>
            <h2 id="landing-detail-title"></h2>
            <form method="dialog">
                <button class="landing-menu" type="submit" aria-label="Tutup detail"><x-landing-icon
                        name="close" /></button>
            </form>
        </header>
        <p data-landing-detail-description></p>
    </dialog>

    <dialog id="hlp-edit-dialog" class="hlp-modal" aria-labelledby="hlp-modal-title">
        <form id="hlp-modal-form" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" value="terbit">
            <input type="hidden" name="_dari_preview" value="1">

            <header class="hlp-modal-head">
                <h2 id="hlp-modal-title">Edit Konten</h2>
                <button type="button" class="hlp-modal-close" id="hlp-modal-x" aria-label="Tutup">&times;</button>
            </header>

            <div class="hlp-modal-body" id="hlp-modal-body"></div>

            <footer class="hlp-modal-foot">
                <button type="button" class="hlp-btn-cancel" id="hlp-modal-cancel">Batal</button>
                <button type="submit" class="hlp-btn-save" data-confirm-action="publish">Simpan &amp; Publikasikan</button>
            </footer>
        </form>
    </dialog>

    <template id="tpl-humas-beranda">
        <label>
            <span>Badge / Label Atas</span>
            <input type="text" name="badge" maxlength="100"
                value="{{ old('badge', $kontenBeranda->badge ?? '') }}">
        </label>
        <label>
            <span>Judul Utama (H1 Headline)</span>
            <textarea name="headline" rows="2" maxlength="100">{{ old('headline', $kontenBeranda->headline ?? '') }}</textarea>
        </label>
        <label>
            <span>Subjudul / Pengantar Singkat</span>
            <textarea name="intro" rows="3" maxlength="220">{{ old('intro', $kontenBeranda->intro ?? '') }}</textarea>
        </label>
        <label>
            <span>Ganti Banner (Opsional)</span>
            <input type="file" name="banner" accept="image/jpeg,image/png,image/webp">
        </label>
    </template>

    <template id="tpl-humas-kontak">
        <label>
            <span>Alamat Lengkap Madrasah</span>
            <textarea name="alamat" rows="2">{{ old('alamat', $alamat ?? '') }}</textarea>
        </label>
        <label>
            <span>Telepon Kantor TU</span>
            <input type="text" name="telepon" value="{{ old('telepon', $teleponTampil ?? '') }}">
        </label>
        <label>
            <span>WhatsApp Humas</span>
            <input type="text" name="whatsapp" value="{{ old('whatsapp', $kontak->whatsapp ?? '') }}">
        </label>
        <label>
            <span>Email Resmi Madrasah</span>
            <input type="email" name="email" value="{{ old('email', $emailTampil ?? '') }}">
        </label>
        <label>
            <span>Jam Layanan</span>
            <input type="text" name="jam_layanan" value="{{ old('jam_layanan', $kontak->jam_layanan ?? '') }}">
        </label>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dialog = document.getElementById('hlp-edit-dialog');
            const form = document.getElementById('hlp-modal-form');
            const body = document.getElementById('hlp-modal-body');
            const titleEl = document.getElementById('hlp-modal-title');
            const closeBtn = document.getElementById('hlp-modal-x');
            const cancelBtn = document.getElementById('hlp-modal-cancel');

            const actions = {
                beranda: @json($actionBeranda),
                kontak: @json($actionKontak),
            };

            document.querySelectorAll('[data-open-humas-modal]').forEach((btn) => {
                btn.addEventListener('click', function() {
                    const key = this.getAttribute('data-open-humas-modal');
                    const label = this.getAttribute('data-modal-title') || 'Edit Konten';
                    const tpl = document.getElementById('tpl-humas-' + key);
                    if (!dialog || !form || !body || !tpl || !actions[key]) return;

                    titleEl.textContent = label;
                    form.action = actions[key];
                    body.innerHTML = '';
                    body.appendChild(tpl.content.cloneNode(true));

                    if (typeof dialog.showModal === 'function') {
                        dialog.showModal();
                    } else {
                        dialog.setAttribute('open', '');
                    }
                });
            });

            function tutup() {
                if (!dialog) return;
                if (typeof dialog.close === 'function' && dialog.open) {
                    dialog.close();
                } else {
                    dialog.removeAttribute('open');
                }
            }

            closeBtn?.addEventListener('click', tutup);
            cancelBtn?.addEventListener('click', tutup);

            document.querySelectorAll('[data-hlp-toast]').forEach(function(toast) {
                const toastCloseBtn = toast.querySelector('[data-hlp-toast-close]');
                const hideToast = function() {
                    toast.classList.add('is-hiding');
                    window.setTimeout(function() {
                        toast.remove();
                    }, 250);
                };

                toastCloseBtn?.addEventListener('click', hideToast);
                window.setTimeout(hideToast, 4500);
            });
        });
    </script>
    <x-page-feedback confirmation-class="confirmation-dialog--compact" :show-flash="false" />
</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Profil madrasah, program, prestasi siswa, dan layanan digital MI Assaidiyyah.">
    <title>MI Assaidiyyah | Sistem Informasi Madrasah</title>
    <link rel="icon" href="{{ asset('images/logo-assaidiyyah.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/components/feedback.css', 'resources/js/app.js', 'resources/css/landing.css', 'resources/js/landing.js'])
    <style>
        .landing-contact-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
            gap: 24px;
            align-items: stretch;
        }

        .landing-contact-layout .landing-contact-info,
        .landing-contact-layout .landing-map {
            height: 100%;
            margin: 0;
        }

        .landing-contact-layout .landing-map {
            display: flex;
            flex-direction: column;
            min-height: 280px;
        }

        .landing-contact-layout .landing-map-frame {
            flex: 1 1 auto;
            min-height: 240px;
        }

        .landing-contact-layout .landing-map-inner {
            min-height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 28px 20px;
        }

        @media (max-width: 860px) {
            .landing-contact-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body class="landing-page">
    @php
        $sekolah = $sekolah ?? null;
        $kontenBeranda = $kontenBeranda ?? null;
        $misiSekolah = collect($misiSekolah ?? []);
        $programUnggulan = collect($programUnggulan ?? []);
        $profilGuruPublik = collect($profilGuruPublik ?? []);
        $prestasiSekolah = collect($prestasiSekolah ?? []);

        $kontak = $kontak ?? null;
        $namaSekolah = $sekolah?->nama ?: 'MI Assaidiyyah';
        $bagianAlamat = array_values(array_filter([
            trim((string) ($kontak?->alamat ?: $sekolah?->alamat)),
            trim((string) ($kontak?->wilayah ?? '')),
            trim((string) ($kontak?->kode_pos ?? '')),
        ]));
        $alamat = $bagianAlamat !== [] ? implode(', ', $bagianAlamat) : null;

        $daftarTelepon = array_values(array_unique(array_filter([
            trim((string) ($kontak?->telepon ?: $sekolah?->telepon)),
            trim((string) ($kontak?->whatsapp ?? '')),
        ])));
        $teleponTampil = $daftarTelepon !== [] ? implode(' / ', $daftarTelepon) : null;

        $emailUtama = trim((string) ($kontak?->email ?: $sekolah?->email));
        $emailSpmb = trim((string) ($kontak?->email_spmb ?? ''));
        $emailTampil = $emailUtama !== '' ? $emailUtama : ($emailSpmb !== '' ? $emailSpmb : null);
        if ($emailUtama !== '' && $emailSpmb !== '' && strcasecmp($emailUtama, $emailSpmb) !== 0) {
            $emailTampil = $emailUtama . ' (SPMB: ' . $emailSpmb . ')';
        }

        $jamLayananTampil = trim((string) ($kontak?->jam_layanan ?? ''));
        $catatanLayanan = trim((string) ($kontak?->catatan_layanan ?? ''));
        if ($jamLayananTampil !== '' && $catatanLayanan !== '') {
            $jamLayananTampil .= ' — ' . $catatanLayanan;
        } elseif ($jamLayananTampil === '' && $catatanLayanan !== '') {
            $jamLayananTampil = $catatanLayanan;
        }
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
        if (!empty($kontenBeranda?->id) && !empty($kontenBeranda?->banner_berkas_id)) {
            $berkasBanner = $kontenBeranda->banner ?? \App\Models\Berkas::query()->find($kontenBeranda->banner_berkas_id);
            if ($berkasBanner instanceof \App\Models\Berkas && $berkasBanner->tersediaDiPenyimpanan()) {
                $heroBannerSrc = route('publik.foto', ['beranda', $kontenBeranda->id]);
            }
        }
        if (!$heroBannerSrc && $sekolah?->fotoGedung?->tersediaDiPenyimpanan()) {
            $heroBannerSrc = route('publik.foto', ['gedung', $sekolah->id]);
        }

        $petaRaw = trim((string) ($kontak->peta_url ?? ''));
        $petaUrl = null;
        if ($petaRaw !== '') {
            $petaUrl = preg_match('#^https?://#i', $petaRaw) ? $petaRaw : 'https://' . ltrim($petaRaw, '/');
        } elseif (!empty($alamat)) {
            $petaUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat);
        }

        $petaEmbed = !empty($alamat)
            ? 'https://www.google.com/maps?q=' . rawurlencode($alamat) . '&z=16&output=embed'
            : null;
    @endphp

    <x-public-header :school-name="$namaSekolah" :portal="$portal" />

    <main id="beranda" tabindex="-1">
        <section class="landing-band landing-hero" aria-labelledby="landing-title">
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
        </section>

        <section class="landing-band landing-band-soft" id="profil" aria-labelledby="landing-profil-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Profil Lembaga</p>
                    <h2 id="landing-profil-title">Visi &amp; Misi Madrasah</h2>
                    <p>Landasan filosofis dan komitmen pendidikan dasar Islam di lingkungan {{ $namaSekolah }}.</p>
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
        </section>

        <section class="landing-band" id="program" aria-labelledby="landing-program-title">
            <div class="landing-wrap">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Kurikulum &amp; Ekstrakurikuler</p>
                    <h2 id="landing-program-title">Program Unggulan Madrasah</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($programUnggulan as $program)
                        @php
                            $fotoProgram = $program->foto ? route('publik.foto', ['program', $program->id]) : '';
                        @endphp
                        <article class="landing-card landing-tile">
                            <x-landing-photo :src="$fotoProgram ?: null" :label="'Foto ' . $program->nama" />
                            <div class="landing-tile-body">
                                <span class="landing-chip">{{ $program->kategori ?: 'Program Madrasah' }}</span>
                                <h3>{{ $program->nama }}</h3>
                                @if ($program->deskripsi)
                                    <p>{{ Str::limit($program->deskripsi, 160) }}</p>
                                    <footer class="landing-tile-foot">
                                        <button class="landing-text-action" type="button" data-landing-detail
                                            data-title="{{ $program->nama }}"
                                            data-description="{{ $program->deskripsi }}"
                                            data-image="{{ $fotoProgram }}">Detail Program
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
        </section>

        <section class="landing-band landing-band-soft" id="fasilitas" aria-labelledby="landing-guru-title">
            <div class="landing-wrap" id="guru">
                <header class="landing-section-head">
                    <h2 id="landing-guru-title">Profil Guru</h2>
                    <p>Kenali tenaga pendidik dan staf yang mendampingi kegiatan belajar siswa.</p>
                </header>
                <div class="landing-grid landing-grid-four">
                    @forelse ($profilGuruPublik as $guru)
                        @php
                            $namaGuru = $guru->nama_tampil ?: ($guru->pegawai?->nama_lengkap ?: 'Tenaga Pendidik');
                        @endphp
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

        <section class="landing-band" id="berita" aria-labelledby="landing-prestasi-title">
            <div class="landing-wrap" id="prestasi">
                <header class="landing-section-head landing-section-rule">
                    <p class="landing-eyebrow">Katalog Siswa</p>
                    <h2 id="landing-prestasi-title">Katalog Prestasi Siswa</h2>
                </header>
                <div class="landing-grid">
                    @forelse ($prestasiSekolah as $prestasi)
                        @php
                            $fotoPrestasi = $prestasi->foto ? route('publik.foto', ['prestasi', $prestasi->id]) : '';
                            $peraihLabel = trim((string) ($prestasi->peraih ?? ''));
                            $ketPeraih = trim((string) ($prestasi->keterangan_peraih ?? ''));
                            $peraihTampil = $peraihLabel !== ''
                                ? ($ketPeraih !== '' ? "{$peraihLabel} ({$ketPeraih})" : $peraihLabel)
                                : $ketPeraih;
                            $detailParts = [];
                            if ($peraihTampil !== '') {
                                $detailParts[] = 'Peraih: ' . $peraihTampil;
                            }
                            if (filled($prestasi->tingkat)) {
                                $detailParts[] = 'Tingkat: ' . $prestasi->tingkat;
                            }
                            if (filled($prestasi->deskripsi)) {
                                $detailParts[] = trim((string) $prestasi->deskripsi);
                            }
                            $detailDeskripsi = implode("\n", $detailParts);
                        @endphp
                        <article class="landing-card landing-tile">
                            <x-landing-photo :src="$fotoPrestasi ?: null" :label="'Foto ' . $prestasi->judul" icon="" />
                            <div class="landing-tile-body">
                                <div class="landing-item-meta">
                                    <span>{{ $prestasi->kategori ?: 'Prestasi Siswa' }}</span>
                                    @if (filled($prestasi->tingkat))
                                        <span aria-hidden="true">•</span><span>{{ $prestasi->tingkat }}</span>
                                    @endif
                                    @if ($prestasi->tanggal || $prestasi->tahun)
                                        <span
                                            aria-hidden="true">•</span><span>{{ $prestasi->tanggal?->locale('id')->translatedFormat('j F Y') ?? $prestasi->tahun }}</span>
                                    @endif
                                </div>
                                <h3>{{ $prestasi->judul }}</h3>
                                @if ($peraihTampil !== '')
                                    <div class="landing-item-meta">Peraih: {{ $peraihTampil }}</div>
                                @endif
                                @if ($prestasi->deskripsi)
                                    <p>{{ Str::limit($prestasi->deskripsi, 160) }}</p>
                                    <footer class="landing-tile-foot">
                                        <button class="landing-text-action" type="button" data-landing-detail
                                            data-title="{{ $prestasi->judul }}"
                                            data-description="{{ $detailDeskripsi }}"
                                            data-image="{{ $fotoPrestasi }}">Baca Selengkapnya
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
        </section>

        @auth
            <section class="landing-band landing-library-band" id="perpustakaan" aria-labelledby="landing-library-title">
                <div class="landing-wrap">
                    <div class="landing-card landing-library">
                        <div>
                            <span class="landing-chip">Koleksi Literasi Madrasah</span>
                            <h2 id="landing-library-title">Perpustakaan Digital</h2>
                            <p>
                                Akses modul pembelajaran, buku pegangan siswa, dan literatur Islam secara daring.
                                Buka katalog untuk menemukan bacaan yang tersedia.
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
        @endauth

        <section class="landing-band" id="kontak" aria-labelledby="landing-contact-title">
            <div class="landing-wrap">
                <header class="landing-section-head">
                    <p class="landing-eyebrow">Sekretariat Madrasah</p>
                    <h2 id="landing-contact-title">Hubungi Kami</h2>
                    <p>Saluran komunikasi resmi untuk pertanyaan wali siswa, pendaftaran, dan informasi umum.</p>
                </header>
                <div class="landing-contact-layout">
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
                            <dd>{{ $jamLayananTampil !== '' ? $jamLayananTampil : 'Hubungi Tata Usaha untuk informasi jam pelayanan.' }}</dd>
                        </div>
                    </dl>
                    <div class="landing-card landing-map">
                        @if ($petaEmbed)
                            <iframe class="landing-map-frame" src="{{ $petaEmbed }}"
                                title="Peta Lokasi {{ $namaSekolah }}" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        @elseif ($petaUrl)
                            <a class="landing-map-inner" href="{{ $petaUrl }}" target="_blank" rel="noopener">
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
            </div>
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
                        @auth
                            <li><a href="{{ $katalog }}">Perpustakaan Digital</a></li>
                        @endauth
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
        <img id="landing-detail-image" data-landing-detail-image alt="" hidden
            style="display: block; width: 100%; max-height: 280px; object-fit: cover; border-radius: 10px; margin-bottom: 12px;">
        <p data-landing-detail-description></p>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const detailDialog = document.getElementById('landing-detail');
            const detailTitle = detailDialog?.querySelector('#landing-detail-title');
            const detailDesc = detailDialog?.querySelector('[data-landing-detail-description]');
            const detailImg = detailDialog?.querySelector('[data-landing-detail-image]');

            document.querySelectorAll('[data-landing-detail]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    if (!detailDialog) return;

                    const title = btn.getAttribute('data-title') || '';
                    const desc = btn.getAttribute('data-description') || '';
                    const imgSrc = (btn.getAttribute('data-image') || '').trim();

                    if (detailTitle) detailTitle.textContent = title;
                    if (detailDesc) detailDesc.textContent = desc;

                    if (detailImg) {
                        if (imgSrc) {
                            detailImg.src = imgSrc;
                            detailImg.alt = title;
                            detailImg.hidden = false;
                        } else {
                            detailImg.removeAttribute('src');
                            detailImg.alt = '';
                            detailImg.hidden = true;
                        }
                    }

                    if (!detailDialog.open) {
                        if (typeof detailDialog.showModal === 'function') {
                            detailDialog.showModal();
                        } else {
                            detailDialog.setAttribute('open', '');
                        }
                    }
                });
            });

            detailDialog?.addEventListener('close', function() {
                if (detailImg) {
                    detailImg.removeAttribute('src');
                    detailImg.alt = '';
                    detailImg.hidden = true;
                }
            });
        });
    </script>
</body>

</html>

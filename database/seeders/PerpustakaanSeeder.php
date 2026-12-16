<?php

namespace Database\Seeders;

use App\Models\Berkas;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

class PerpustakaanSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing') && ! env('SEED_DEMO_DATA')) {
            throw new RuntimeException(
                'Seeder perpustakaan hanya untuk local/testing.'
            );
        }

        if (! extension_loaded('gd') || ! class_exists(ZipArchive::class)) {
            throw new RuntimeException(
                'Aktifkan ekstensi PHP GD dan ZIP terlebih dahulu.'
            );
        }

        $pustakawanId = Pengguna::query()
            ->where('username', 'pustakawan1')
            ->value('id');

        if ($pustakawanId === null) {
            throw new RuntimeException(
                'Akun pustakawan1 belum tersedia.'
            );
        }

        DB::transaction(function () use ($pustakawanId): void {

            // ==========================================
            // KATEGORI BUKU
            // ==========================================

            $kategoriData = [
                'Fiqih & Ibadah' =>
                    'Panduan ibadah harian dan fiqih dasar.',

                'Sains & Pengetahuan Alam' =>
                    'Bacaan sains dan pengamatan alam sekitar.',

                'Kisah Teladan & Literasi' =>
                    'Cerita teladan Islam, sejarah, dan bacaan literasi.',

                'Bahasa Arab & Kosakata' =>
                    'Latihan kosakata dan percakapan dasar bahasa Arab.',
            ];

            $kategoriMap = [];

            foreach ($kategoriData as $nama => $deskripsi) {
                $kategoriMap[$nama] = KategoriBuku::withTrashed()
                    ->firstOrCreate(
                        ['nama' => $nama],
                        [
                            'deskripsi' => $deskripsi,
                            'aktif' => true,
                        ]
                    );
            }

            // ==========================================
            // DATA BUKU
            // ==========================================

            $bukuSeeds = [
                [
                    'slug' => 'fiqih-ibadah',
                    'judul' => 'Fiqih Ibadah Praktis untuk Madrasah Ibtidaiyah',
                    'penulis' => 'Ustadz Ahmad Fauzi',
                    'tahun' => 2025,
                    'kategori' => 'Fiqih & Ibadah',
                    'format' => 'pdf',
                    'warna' => [37, 112, 85],
                    'sinopsis' => 'Panduan pengenalan ibadah harian bagi siswa madrasah.',
                    'isi' => [
                        'Ibadah merupakan bagian penting dalam kehidupan seorang muslim.',
                        'Siswa dapat belajar menjaga kebersihan, mengenal tata cara bersuci, dan membiasakan diri beribadah.',
                        'Pelajari tata cara ibadah bersama guru dan orang tua agar dapat dipahami dengan baik.',
                    ],
                ],
                [
                    'slug' => 'kisah-teladan',
                    'judul' => 'Kisah Teladan Sahabat & Ilmuwan Muslim',
                    'penulis' => 'Ustadzah Siti Aminah',
                    'tahun' => 2026,
                    'kategori' => 'Kisah Teladan & Literasi',
                    'format' => 'epub',
                    'warna' => [153, 111, 49],
                    'sinopsis' => 'Bacaan inspiratif mengenai semangat belajar dan akhlak mulia.',
                    'isi' => [
                        'Banyak tokoh dalam sejarah Islam memberikan teladan melalui ilmu dan akhlak.',
                        'Semangat membaca, berdiskusi, dan mencari pengetahuan dapat membantu siswa mengembangkan kemampuan.',
                        'Teladan yang baik dapat diterapkan melalui kejujuran, tanggung jawab, dan kepedulian.',
                    ],
                ],
                [
                    'slug' => 'kosakata-arab',
                    'judul' => 'Kamus Bergambar Kosakata Bahasa Arab Sehari-hari',
                    'penulis' => 'Ustadz Zainal Arifin',
                    'tahun' => 2025,
                    'kategori' => 'Bahasa Arab & Kosakata',
                    'format' => 'pdf',
                    'warna' => [43, 100, 167],
                    'sinopsis' => 'Pengenalan kosakata bahasa Arab dalam kehidupan sehari-hari.',
                    'isi' => [
                        'Kitabun berarti buku. Qalamun berarti pena. Baitun berarti rumah.',
                        'Madrasatun berarti sekolah. Masjidun berarti masjid. Babun berarti pintu.',
                        'Latih pengucapan kosakata bersama guru dan ulangi secara rutin.',
                    ],
                ],
                [
                    'slug' => 'eksperimen-sains',
                    'judul' => 'Eksperimen Sains Sederhana di Sekitar Kita',
                    'penulis' => 'Ustadz Hendra Wijaya',
                    'tahun' => 2026,
                    'kategori' => 'Sains & Pengetahuan Alam',
                    'format' => 'epub',
                    'warna' => [47, 129, 143],
                    'sinopsis' => 'Aktivitas pengamatan alam sederhana bagi siswa madrasah.',
                    'isi' => [
                        'Sains membantu kita memahami berbagai peristiwa di lingkungan sekitar.',
                        'Amati pertumbuhan tanaman setiap hari dan catat perubahan yang terlihat.',
                        'Bandingkan hasil pengamatan dan diskusikan kesimpulannya bersama guru.',
                    ],
                ],
                [
                    'slug' => 'adab-belajar',
                    'judul' => 'Adab Menuntut Ilmu & Menghormati Guru',
                    'penulis' => 'Ustadzah Nurul Hidayah',
                    'tahun' => 2024,
                    'kategori' => 'Kisah Teladan & Literasi',
                    'format' => 'pdf',
                    'warna' => [116, 76, 145],
                    'sinopsis' => 'Pembiasaan adab dan akhlak terpuji dalam kegiatan belajar.',
                    'isi' => [
                        'Menuntut ilmu membutuhkan semangat, kesungguhan, dan sikap yang baik.',
                        'Hormati guru, dengarkan penjelasan, dan bertanyalah dengan sopan.',
                        'Jagalah kebersihan kelas dan bantulah teman yang membutuhkan.',
                    ],
                ],
                [
                    'slug' => 'doa-dzikir',
                    'judul' => 'Tuntunan Doa & Dzikir Harian Anak Shalih',
                    'penulis' => 'Ustadzah Fatimah Az-Zahra',
                    'tahun' => 2025,
                    'kategori' => 'Fiqih & Ibadah',
                    'format' => 'epub',
                    'warna' => [166, 83, 73],
                    'sinopsis' => 'Pengenalan kebiasaan berdoa dalam aktivitas sehari-hari.',
                    'isi' => [
                        'Berdoa merupakan salah satu kebiasaan yang dapat ditanamkan sejak kecil.',
                        'Biasakan berdoa sebelum belajar dan melakukan kegiatan sehari-hari.',
                        'Pelajari bacaan doa dan maknanya bersama guru atau orang tua.',
                    ],
                ],
            ];

            // ==========================================
            // SIMPAN DATA BUKU
            // ==========================================

            foreach ($bukuSeeds as $data) {

                $kategori = $kategoriMap[$data['kategori']];

                if ($kategori->trashed() || ! $kategori->aktif) {
                    continue;
                }

                $buku = Buku::withTrashed()
                    ->where('judul', $data['judul'])
                    ->first();

                // Jangan mengembalikan buku yang telah dihapus.
                if ($buku?->trashed()) {
                    continue;
                }

                $prefix = 'dummy/perpustakaan/seed-v3/';

                $pathSampul = $prefix.$data['slug'].'.png';

                $pathNaskah = $prefix.$data['slug']
                    .'.'.$data['format'];

                // ======================================
                // BUKU BARU
                // ======================================

                if (! $buku) {

                    $sampul = $this->buatSampul(
                        $data,
                        $pathSampul,
                        $pustakawanId
                    );

                    $naskah = $this->buatNaskah(
                        $data,
                        $pathNaskah,
                        $pustakawanId
                    );

                    $buku = Buku::query()->create([
                        'judul' => $data['judul'],
                        'penulis' => $data['penulis'],
                        'penerbit' => 'Pustaka Assaidiyyah (Demo)',
                        'tahun_terbit' => $data['tahun'],
                        'sinopsis' => $data['sinopsis'],
                        'sampul_berkas_id' => $sampul->id,
                        'naskah_berkas_id' => $naskah->id,
                        'status_publikasi' => 'aktif',
                        'dibuat_oleh' => $pustakawanId,
                    ]);

                    // Satu buku hanya satu kategori.
                    $buku->kategori()->sync([$kategori->id]);

                    continue;
                }

                // ======================================
                // BUKU LAMA
                // ======================================

                // Ganti sampul dummy lama saja.
                // Sampul unggahan pengguna tetap dipertahankan.

                if (in_array($buku->sampul?->path, [
                    'dummy/perpustakaan/sampul-buku-mi.jpg',
                    $pathSampul,
                ], true)) {

                    $buku->sampul_berkas_id = $this->buatSampul(
                        $data,
                        $pathSampul,
                        $pustakawanId
                    )->id;
                }

                // Ganti naskah dummy lama saja.
                // Naskah unggahan pengguna tidak ditimpa.

                if (in_array($buku->naskah?->path, [
                    'dummy/perpustakaan/naskah-buku-mi.pdf',
                    $pathNaskah,
                ], true)) {

                    $buku->naskah_berkas_id = $this->buatNaskah(
                        $data,
                        $pathNaskah,
                        $pustakawanId
                    )->id;
                }

                if ($buku->isDirty()) {
                    $buku->save();
                }

                // Perbaiki kategori kosong atau ganda.
                // Kategori tunggal yang sudah ada dipertahankan.

                $jumlahKategori = DB::table('buku_kategori')
                    ->where('buku_id', $buku->id)
                    ->count();

                if ($jumlahKategori !== 1) {
                    $buku->kategori()->sync([$kategori->id]);
                }
            }
        });

        $this->command?->info(
            'Seeder perpustakaan berhasil dijalankan.'
        );
    }

    // ==========================================
    // MEMBUAT SAMPUL PNG
    // ==========================================

    private function buatSampul(
        array $data,
        string $path,
        int $penggunaId
    ): Berkas {

        $disk = Storage::disk('local');

        if (! $disk->exists($path)) {

            $gambar = imagecreatetruecolor(320, 440);

            [$r, $g, $b] = $data['warna'];

            $warna = imagecolorallocate($gambar, $r, $g, $b);
            $putih = imagecolorallocate($gambar, 255, 255, 255);
            $terang = imagecolorallocate($gambar, 235, 240, 245);
            $gelap = imagecolorallocate($gambar, 25, 45, 65);

            imagefill($gambar, 0, 0, $warna);

            imagefilledrectangle(
                $gambar, 18, 18, 301, 421, $terang
            );

            imagefilledrectangle(
                $gambar, 30, 30, 289, 409, $warna
            );

            imagestring(
                $gambar, 3, 45, 50,
                'PUSTAKA ASSAIDIYYAH', $putih
            );

            imageline(
                $gambar, 45, 76, 275, 76, $putih
            );

            $barisJudul = explode(
                "\n",
                wordwrap(strtoupper($data['judul']), 24)
            );

            $y = 120;

            foreach ($barisJudul as $baris) {
                imagestring(
                    $gambar, 5, 45, $y, $baris, $putih
                );

                $y += 24;
            }

            // Ilustrasi ikon buku.
            imagefilledrectangle(
                $gambar, 105, 260, 157, 310, $putih
            );

            imagefilledrectangle(
                $gambar, 163, 260, 215, 310, $putih
            );

            imageline(
                $gambar, 160, 260, 160, 310, $gelap
            );

            imagestring(
                $gambar, 3, 45, 345,
                $data['penulis'], $putih
            );

            imagestring(
                $gambar, 3, 45, 365,
                'Edisi Demo '.$data['tahun'], $putih
            );

            ob_start();
            imagepng($gambar);
            $isi = ob_get_clean();

            imagedestroy($gambar);

            if ($isi === false || ! $disk->put($path, $isi)) {
                throw new RuntimeException(
                    'Gagal membuat sampul: '.$path
                );
            }
        }

        return $this->catatBerkas(
            $path,
            'image/png',
            $penggunaId
        );
    }

    // ==========================================
    // MEMBUAT NASKAH PDF ATAU EPUB
    // ==========================================

    private function buatNaskah(
        array $data,
        string $path,
        int $penggunaId
    ): Berkas {

        $disk = Storage::disk('local');

        if (! $disk->exists($path)) {

            $isi = $data['format'] === 'pdf'
                ? $this->generatePdf($data)
                : $this->generateEpub($data);

            if (! $disk->put($path, $isi)) {
                throw new RuntimeException(
                    'Gagal menyimpan naskah: '.$path
                );
            }
        }

        $mime = $data['format'] === 'pdf'
            ? 'application/pdf'
            : 'application/epub+zip';

        return $this->catatBerkas(
            $path,
            $mime,
            $penggunaId
        );
    }

    // ==========================================
    // GENERATOR PDF
    // ==========================================

    private function generatePdf(array $data): string
    {
        $escape = static fn (string $text): string =>
            str_replace(
                ['\\', '(', ')'],
                ['\\\\', '\(', '\)'],
                $text
            );

        $baris = explode(
            "\n",
            wordwrap($data['judul'], 65)
        );

        $baris[] = '';
        $baris[] = $data['penulis'];
        $baris[] = 'Pustaka Assaidiyyah - Materi Demo';
        $baris[] = '';

        foreach ($data['isi'] as $paragraf) {
            foreach (explode("\n", wordwrap($paragraf, 75)) as $line) {
                $baris[] = $line;
            }

            $baris[] = '';
        }

        $stream = "BT\n/F1 12 Tf\n18 TL\n50 790 Td\n";

        foreach ($baris as $index => $line) {
            if ($index > 0) {
                $stream .= "T*\n";
            }

            $stream .= '('.$escape($line).") Tj\n";
        }

        $stream .= "ET\n";

        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',

            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',

            3 => '<< /Type /Page /Parent 2 0 R '
                .'/MediaBox [0 0 595 842] '
                .'/Resources << /Font << /F1 4 0 R >> >> '
                .'/Contents 5 0 R >>',

            4 => '<< /Type /Font /Subtype /Type1 '
                .'/BaseFont /Helvetica >>',

            5 => '<< /Length '.strlen($stream)." >>\n"
                ."stream\n".$stream."endstream",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);

            $pdf .= $id." 0 obj\n"
                .$object."\nendobj\n";
        }

        $xref = strlen($pdf);

        $pdf .= "xref\n0 6\n";
        $pdf .= "0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf(
                "%010d 00000 n \n",
                $offset
            );
        }

        $pdf .= "trailer\n";
        $pdf .= "<< /Size 6 /Root 1 0 R >>\n";
        $pdf .= "startxref\n".$xref."\n%%EOF\n";

        return $pdf;
    }

    // ==========================================
    // GENERATOR EPUB
    // ==========================================

    private function generateEpub(array $data): string
    {
        $temp = tempnam(sys_get_temp_dir(), 'epub_');

        if ($temp === false) {
            throw new RuntimeException(
                'Gagal membuat file EPUB sementara.'
            );
        }

        $zip = new ZipArchive();

        try {
            if ($zip->open($temp, ZipArchive::OVERWRITE) !== true) {
                throw new RuntimeException(
                    'Gagal membuka arsip EPUB.'
                );
            }

            $xml = static fn (string $text): string =>
                htmlspecialchars(
                    $text,
                    ENT_XML1 | ENT_QUOTES,
                    'UTF-8'
                );

            $judul = $xml($data['judul']);
            $penulis = $xml($data['penulis']);

            $isi = '';

            foreach ($data['isi'] as $paragraf) {
                $isi .= '<p>'.$xml($paragraf).'</p>';
            }

            $container = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<container version="1.0"
    xmlns="urn:oasis:names:tc:opendocument:xmlns:container">
    <rootfiles>
        <rootfile full-path="OEBPS/content.opf"
            media-type="application/oebps-package+xml"/>
    </rootfiles>
</container>
XML;

            $identifier = 'https://example.invalid/perpustakaan/'
                .$data['slug'];

            $modified = gmdate('Y-m-d\TH:i:s\Z');

            $opf = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<package xmlns="http://www.idpf.org/2007/opf"
    version="3.0" unique-identifier="book-id">
    <metadata xmlns:dc="http://purl.org/dc/elements/1.1/">
        <dc:identifier id="book-id">{$identifier}</dc:identifier>
        <dc:title>{$judul}</dc:title>
        <dc:creator>{$penulis}</dc:creator>
        <dc:language>id</dc:language>
        <meta property="dcterms:modified">{$modified}</meta>
    </metadata>
    <manifest>
        <item id="nav" href="nav.xhtml"
            media-type="application/xhtml+xml"
            properties="nav"/>
        <item id="chapter" href="chapter.xhtml"
            media-type="application/xhtml+xml"/>
    </manifest>
    <spine>
        <itemref idref="chapter"/>
    </spine>
</package>
XML;

            $nav = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<html xmlns="http://www.w3.org/1999/xhtml"
    xmlns:epub="http://www.idpf.org/2007/ops"
    lang="id" xml:lang="id">
<head>
    <title>Daftar Isi</title>
</head>
<body>
    <nav epub:type="toc">
        <h1>Daftar Isi</h1>
        <ol>
            <li><a href="chapter.xhtml">Bacaan Utama</a></li>
        </ol>
    </nav>
</body>
</html>
XML;

            $chapter = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<html xmlns="http://www.w3.org/1999/xhtml"
    lang="id" xml:lang="id">
<head>
    <title>{$judul}</title>
</head>
<body>
    <h1>{$judul}</h1>
    <p>{$penulis}</p>
    <p>Pustaka Assaidiyyah - Materi Demo</p>
    <h2>Bacaan Utama</h2>
    {$isi}
</body>
</html>
XML;

            // EPUB mewajibkan mimetype berada di awal
            // arsip dan tidak dikompresi.

            $berhasil =
                $zip->addFromString(
                    'mimetype',
                    'application/epub+zip'
                )
                && $zip->setCompressionName(
                    'mimetype',
                    ZipArchive::CM_STORE
                )
                && $zip->addFromString(
                    'META-INF/container.xml',
                    $container
                )
                && $zip->addFromString(
                    'OEBPS/content.opf',
                    $opf
                )
                && $zip->addFromString(
                    'OEBPS/nav.xhtml',
                    $nav
                )
                && $zip->addFromString(
                    'OEBPS/chapter.xhtml',
                    $chapter
                );

            if (! $berhasil) {
                $zip->close();

                throw new RuntimeException(
                    'Gagal menulis isi EPUB.'
                );
            }

            if (! $zip->close()) {
                throw new RuntimeException(
                    'Gagal menyimpan arsip EPUB.'
                );
            }

            $hasil = file_get_contents($temp);

            if ($hasil === false || $hasil === '') {
                throw new RuntimeException(
                    'File EPUB gagal dibuat.'
                );
            }

            return $hasil;

        } finally {
            if (is_file($temp)) {
                unlink($temp);
            }
        }
    }

    // ==========================================
    // MENYIMPAN METADATA BERKAS
    // ==========================================

    private function catatBerkas(
        string $path,
        string $mime,
        int $penggunaId
    ): Berkas {

        $disk = Storage::disk('local');

        $berkas = Berkas::withTrashed()->updateOrCreate(
            [
                'path' => $path,
                'disk' => 'local',
            ],
            [
                'nama_asli' => basename($path),
                'mime' => $mime,
                'ukuran_byte' => $disk->size($path),
                'diunggah_oleh' => $penggunaId,
            ]
        );

        if ($berkas->trashed()) {
            $berkas->restore();
        }

        return $berkas;
    }
}
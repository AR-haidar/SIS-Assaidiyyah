<?php

namespace App\Http\Controllers\Pustakawan;

use App\Enums\JenisSasaran;
use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Pengumuman;
use App\Models\Referensi;
use App\Support\PencarianPustakawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $filter = $request->validate([
            'q' => [
                'nullable',
                'string',
                'max:'.Buku::MAKS_JUDUL_KARAKTER,
            ],
        ]);

        $kataKunci = trim($filter['q'] ?? '');

        // Live search pengumuman.
        if ($request->header(
            'X-Pustakawan-Announcement-Fragment'
        ) === '1') {

            return response()
                ->view(
                    'perpustakaan.partials.pengumuman',
                    $this->dataPengumuman($request) + [
                        'kataKunci' => $kataKunci,
                    ]
                )
                ->header(
                    'Vary',
                    'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
                );
        }

        // Katalog perpustakaan.
        $katalog = Buku::untukKatalog()
            ->with([
                'kategori:id,nama',
                'sampul:id,mime',
                'naskah:id,mime,path',
            ]);

        PencarianPustakawan::terapkan(
            $katalog,
            $kataKunci,
            'judul',
            'penulis'
        );

        $data = [
            'katalog' => $katalog
                ->latest(Buku::CREATED_AT)
                ->orderByDesc('id')
                ->get([
                    'id',
                    'judul',
                    'penulis',
                    'sampul_berkas_id',
                    'naskah_berkas_id',
                ])
                ->filter(
                    fn (Buku $buku) => $buku->naskah?->tersediaDiPenyimpanan()
                ),

            'kataKunci' => $kataKunci,
        ];

        // Live search katalog.
        if ($request->header('X-Catalog-Fragment') === '1') {

            return response()
                ->view(
                    'perpustakaan.partials.hasil-katalog',
                    $data
                )
                ->header(
                    'Vary',
                    'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
                );
        }

        return response()
            ->view(
                'perpustakaan.dashboard',
                $data + $this->dataPengumuman($request) + [
                    'peran' => 'pustakawan',
                    'totalBuku' => Buku::count(),
                    'totalKategori' => KategoriBuku::count(),
                ]
            )
            ->header(
                'Vary',
                'X-Catalog-Fragment, X-Pustakawan-Announcement-Fragment'
            );
    }

    private function dataPengumuman(Request $request): array
    {
        $filter = $request->validate([
            'pengumuman_q' => [
                'nullable',
                'string',
                'max:200',
            ],

            'pengumuman_kategori' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'pengumuman_halaman' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        // Pengumuman yang dapat diakses pustakawan.
        $aktif = Pengumuman::terbit()
            ->whereHas('sasaran', function (Builder $sasaran): void {

                $sasaran->where(
                    fn (Builder $pilihan) => $pilihan->where(
                        'jenis_sasaran',
                        JenisSasaran::Publik
                    )->orWhere(
                        fn (Builder $peran) => $peran->where(
                            'jenis_sasaran',
                            JenisSasaran::Peran
                        )->whereRelation(
                            'peran',
                            'kode',
                            'pustakawan'
                        )
                    )
                );

            });

        $totalPengumuman = (clone $aktif)->count();

        // Ambil kategori pengumuman dari database.
        $kategoriPengumuman = Referensi::query()
            ->where('kelompok', 'kategori_pengumuman')
            ->where(function (Builder $query) use ($aktif): void {
                $query->where('aktif', true)
                    ->orWhereIn(
                        'id',
                        (clone $aktif)->select('kategori_id')
                    );
            })
            ->orderBy('urutan')
            ->orderBy('label')
            ->get(['id', 'label']);

        $hasil = clone $aktif;

        // Pencarian berdasarkan judul dan isi.
        PencarianPustakawan::terapkanPadaKolom(
            $hasil,
            trim($filter['pengumuman_q'] ?? ''),
            ['judul', 'isi'],
            hurufHilangDanTertukar: true
        );

        // Hitung jumlah hasil pencarian per kategori.
        $jumlahPerKategori = (clone $hasil)
            ->reorder()
            ->selectRaw('kategori_id, COUNT(*) AS jumlah')
            ->groupBy('kategori_id')
            ->pluck('jumlah', 'kategori_id');

        $tabPengumuman = [
            [
                'value' => '',
                'label' => 'Semua Warta',
                'count' => (int) $jumlahPerKategori->sum(),
            ],
        ];

        foreach ($kategoriPengumuman as $kategori) {

            $tabPengumuman[] = [
                'value' => (string) $kategori->id,
                'label' => $kategori->label,
                'count' => (int) (
                    $jumlahPerKategori[$kategori->id] ?? 0
                ),
            ];
        }

        // Filter kategori pengumuman.
        $hasil->when(
            isset($filter['pengumuman_kategori']),
            fn (Builder $query) => $query->where(
                'kategori_id',
                $filter['pengumuman_kategori']
            )
        );

        $hasil->with('kategori:id,label')
            ->withCount('lampiran')
            ->withExists([
                'sasaran as untuk_semua_warga' => fn (Builder $query) => $query->where(
                    'jenis_sasaran',
                    JenisSasaran::Publik
                ),
            ]);

        // Urutan dan pagination.
        $daftar = $hasil
            ->orderByDesc('disematkan')
            ->orderByRaw('tanggal_terbit DESC NULLS LAST')
            ->orderByDesc('id')
            ->paginate(12, ['*'], 'pengumuman_halaman')
            ->appends($request->only([
                'q',
                'pengumuman_q',
                'pengumuman_kategori',
            ]))
            ->fragment('pengumuman');

        return [
            'daftarPengumuman' => $daftar,
            'adaPengumumanAktif' => $totalPengumuman > 0,
            'totalPengumuman' => $totalPengumuman,
            'kategoriPengumuman' => $kategoriPengumuman,
            'tabPengumuman' => $tabPengumuman,
            'filterPengumuman' => $filter,
        ];
    }
}

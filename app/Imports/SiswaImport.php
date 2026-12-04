<?php

namespace App\Imports;

use App\Actions\Siswa\AturRombelSiswa;
use App\Actions\Siswa\KelolaAkunSiswa;
use App\Models\Referensi;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Support\PembersihExcel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Enums\StatusDataSiswa;

class SiswaImport implements ToCollection, WithHeadingRow
{
    /** @var array<int, string> */
    public array $peringatan = [];

    public int $jumlahBerhasil = 0;

    public int $jumlahDilewati = 0;

    /** @var array<string, int> */
    private array $cacheStatusId = [];

    public function __construct(
        private readonly ?AturRombelSiswa $aturRombelSiswa = null,
        private readonly ?KelolaAkunSiswa $kelolaAkunSiswa = null,
    ) {}

    public function collection(Collection $rows): void
    {
        $tahunRujukan = TahunAjaran::query()->where('aktif', true)->first()
            ?? TahunAjaran::query()->orderByDesc('id')->first();

        if (! $tahunRujukan instanceof TahunAjaran) {
            $tahunSekarang = (int) now()->format('Y');
            $bulanSekarang = (int) now()->format('n');

            $awalTahun = $bulanSekarang >= 7 ? $tahunSekarang : ($tahunSekarang - 1);
            $akhirTahun = $awalTahun + 1;
            $kodeDefault = "{$awalTahun}/{$akhirTahun}";

            $tahunRujukan = TahunAjaran::query()->firstOrCreate(
                ['kode' => $kodeDefault],
                [
                    'tanggal_mulai' => "{$awalTahun}-07-01",
                    'tanggal_selesai' => "{$akhirTahun}-06-30",
                    'aktif' => true,
                ]
            );
        }

        $aturRombel = $this->aturRombelSiswa ?? app(AturRombelSiswa::class);
        $kelolaAkun = $this->kelolaAkunSiswa ?? app(KelolaAkunSiswa::class);

        DB::transaction(function () use ($rows, $tahunRujukan, $aturRombel, $kelolaAkun): void {
            foreach ($rows as $index => $row) {
                $barisKe = $index + 2;
                $namaLengkap = PembersihExcel::nama($row['nama_lengkap'] ?? null);
                $nisn = PembersihExcel::angkaDigit($row['nisn'] ?? null, 10);

                if ($namaLengkap === null && $nisn === null) {
                    continue;
                }

                if ($namaLengkap === null || $nisn === null) {
                    $this->jumlahDilewati++;
                    $this->peringatan[] = "Baris {$barisKe}: Nama Lengkap atau NISN (10 digit) tidak valid, baris dilewati.";

                    continue;
                }

                $nikRaw = PembersihExcel::teks($row['nik'] ?? null);
                $nik = PembersihExcel::angkaDigit($nikRaw, 16);

                if ($nikRaw !== null && $nik === null) {
                    $this->peringatan[] = "Baris {$barisKe} ({$namaLengkap}): NIK '{$nikRaw}' bukan 16 digit, disimpan kosong untuk dilengkapi sebelum verifikasi.";
                }

                $statusMentah = PembersihExcel::teks($row['status'] ?? null);
                $statusKesiswaanId = $this->resolveStatusKesiswaanId($statusMentah);
                $adalahTidakAktif = $statusMentah !== null
                    && str_contains(strtolower($statusMentah), 'tidak');

                $siswa = Siswa::query()->updateOrCreate(
                    ['nisn' => $nisn],
                    [
                        'nik' => $nik,
                        'nama_lengkap' => $namaLengkap,
                        'jenis_kelamin' => PembersihExcel::jenisKelamin($row['jenis_kelamin'] ?? null),
                        'tempat_lahir' => PembersihExcel::teks($row['tempat_lahir'] ?? null),
                        'tanggal_lahir' => PembersihExcel::tanggal($row['tanggal_lahir'] ?? null),
                        'alamat' => PembersihExcel::teks($row['alamat'] ?? null),
                        'no_whatsapp_orang_tua' => PembersihExcel::nomorTelepon($row['no_telepon'] ?? null),
                        'nama_ayah' => PembersihExcel::nama($row['nama_ayah_kandung'] ?? null),
                        'nama_ibu' => PembersihExcel::nama($row['nama_ibu_kandung'] ?? null),
                        'nama_wali' => PembersihExcel::nama($row['nama_wali'] ?? null),
                        'kebutuhan_khusus' => PembersihExcel::teks($row['kebutuhan_khusus'] ?? null),
                        'disabilitas' => PembersihExcel::teks($row['disabilitas'] ?? null),
                        'nomor_kip_pip' => PembersihExcel::teks($row['nomor_kippip'] ?? $row['nomor_kip_pip'] ?? null),
                        'status_kesiswaan_id' => $statusKesiswaanId,
                        'status_data' => StatusDataSiswa::Terverifikasi,
                    ]
                );

                // 1. Buat / sinkronkan rombel & penempatan siswa_rombel
                $tingkatRombel = PembersihExcel::teks(
                    $row['tingkat_rombel'] ?? $row['rombel'] ?? null
                );

                if ($tingkatRombel !== null && $tahunRujukan instanceof TahunAjaran) {
                    $this->tempatkanKeRombel($siswa, $tahunRujukan, $tingkatRombel, $aturRombel);
                } elseif ($tingkatRombel !== null && ! $tahunRujukan instanceof TahunAjaran) {
                    $this->peringatan[] = "Baris {$barisKe} ({$namaLengkap}): Rombel '{$tingkatRombel}' tidak dapat dibuat karena belum ada data Tahun Ajaran.";
                }

                // 2. Otomatis buat akun login siswa jika belum memiliki akun
                $siswa->loadMissing('pengguna');
                if (! $siswa->pengguna) {
                    try {
                        $kelolaAkun->buatAtauResetPin($siswa);
                    } catch (\Throwable $e) {
                        $this->peringatan[] = "Baris {$barisKe} ({$namaLengkap}): Akun siswa belum otomatis dibuat ({$e->getMessage()}).";
                    }
                }

                $this->jumlahBerhasil++;
            }
        });
    }

    private function resolveStatusKesiswaanId(?string $statusMentah): int
    {
        $teksBersih = ($statusMentah === null || $statusMentah === '' || $statusMentah === '-')
            ? 'Aktif'
            : $statusMentah;

        $kode = Str::of($teksBersih)
            ->lower()
            ->ascii()
            ->replaceMatches('/[^a-z0-9]+/', '_')
            ->trim('_')
            ->toString();

        if ($kode === '') {
            $kode = 'aktif';
            $teksBersih = 'Aktif';
        }

        if (isset($this->cacheStatusId[$kode])) {
            return $this->cacheStatusId[$kode];
        }

        $label = Str::of($teksBersih)->squish()->title()->toString();

        $referensi = Referensi::query()->firstOrCreate(
            [
                'kelompok' => 'status_kesiswaan',
                'kode' => $kode,
            ],
            [
                'label' => $label,
                'urutan' => 0,
                'aktif' => true,
            ]
        );

        return $this->cacheStatusId[$kode] = (int) $referensi->getKey();
    }

    private function tempatkanKeRombel(
        Siswa $siswa,
        TahunAjaran $tahunAjaran,
        string $tingkatRombel,
        AturRombelSiswa $aturRombelSiswa,
    ): void {
        // Rapikan spasi ganda dan tanda hubung, misal: "kelas 2 -01" -> "2 - 01"
        $bersih = preg_replace('/\s+/', ' ', trim($tingkatRombel)) ?? trim($tingkatRombel);
        if ($bersih === '') {
            return;
        }

        if (preg_match('/^(?:kelas\s*)?([1-6])\s*-\s*([A-Za-z0-9]+)$/i', $bersih, $cocok)) {
            $tingkat = (int) $cocok[1];
            $kodeRombel = trim($cocok[2]);
            $namaRombel = Str::limit("{$tingkat} - {$kodeRombel}", 20, '');
        } else {
            $tingkat = 1;
            if (preg_match('/^(?:kelas\s*)?([1-6])/i', $bersih, $cocokTingkat)) {
                $tingkat = (int) $cocokTingkat[1];
            }

            $tanpaKelas = trim(preg_replace('/^kelas\s*/i', '', $bersih) ?? $bersih);
            $namaRombel = Str::limit($tanpaKelas !== '' ? $tanpaKelas : $bersih, 20, '');
        }

        // Cocokkan dulu jika rombel sudah ada di tahun ajaran ini (case-insensitive)
        $rombel = Rombel::query()
            ->where('tahun_ajaran_id', $tahunAjaran->getKey())
            ->whereRaw('LOWER(nama) = ?', [Str::lower($namaRombel)])
            ->first();

        if (! $rombel instanceof Rombel) {
            $rombel = Rombel::query()->create([
                'tahun_ajaran_id' => $tahunAjaran->getKey(),
                'tingkat' => $tingkat,
                'nama' => $namaRombel,
                'wali_kelas_id' => null,
            ]);
        }

        $aturRombelSiswa->handle($siswa, $rombel);
    }
}

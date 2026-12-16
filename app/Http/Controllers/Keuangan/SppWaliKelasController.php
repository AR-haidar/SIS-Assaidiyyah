<?php

namespace App\Http\Controllers\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SppWaliKelasController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $pegawai = $pengguna->pegawai;

        $daftarTahunAjaran = TahunAjaran::query()->orderByDesc('aktif')->orderByDesc('kode')->get();
        $tahun = $daftarTahunAjaran->firstWhere('id', $request->integer('tahun_ajaran_id'))
            ?? $daftarTahunAjaran->firstWhere('aktif', true)
            ?? $daftarTahunAjaran->first();
        $tahunId = $tahun?->getKey();

        // Rombel yang diwalikan pada tahun ajaran terpilih. Tanpa data pegawai atau tahun ajaran,
        // tidak ada rombel (jangan mencari wali_kelas_id NULL).
        $rombelDiampu = ($pegawai && $tahun)
            ? Rombel::query()
                ->where('wali_kelas_id', $pegawai->getKey())
                ->where('tahun_ajaran_id', $tahunId)
                ->orderBy('tingkat')
                ->orderBy('nama')
                ->first()
            : null;

        // Semua data dibatasi ke siswa di rombel binaan, di level query.
        $anggota = fn (): Builder => $rombelDiampu
            ? Siswa::query()->whereHas(
                'keanggotaanRombel',
                fn ($q) => $q->where('rombel_id', $rombelDiampu->getKey()),
            )
            : Siswa::query()->whereRaw('1 = 0');

        $cari = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'all');

        $daftarSiswa = $anggota()
            ->with(['tagihan' => fn ($t) => $t->where('tahun_ajaran_id', $tahunId)->with('pembayaran')])
            ->when($cari !== '', function (Builder $q) use ($cari): void {
                $pola = '%'.mb_strtolower(addcslashes($cari, '%_\\')).'%';
                $q->where(fn ($w) => $w
                    ->whereRaw('LOWER(nama_lengkap) LIKE ?', [$pola])
                    ->orWhereRaw("LOWER(COALESCE(nisn, '')) LIKE ?", [$pola]));
            })
            ->when($status === 'verified', fn (Builder $q) => $this->lunas($q, $tahunId))
            ->when($status === 'pending', fn (Builder $q) => $this->menunggu($q, $tahunId))
            ->when($status === 'unpaid', fn (Builder $q) => $this->belumLunas($q, $tahunId))
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('wali-kelas.keuangan-spp', [
            // Blade memakai $pegawai tanpa pengecekan lain; akun tanpa data pegawai mendapat objek kosong.
            'pegawai' => $pegawai ?? new Pegawai,
            'rombelDiampu' => $rombelDiampu,
            'daftarSiswa' => $daftarSiswa,
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarJenisTagihan' => JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get(),
            'statistik' => [
                'total_siswa' => $anggota()->count(),
                'lunas' => $this->lunas($anggota(), $tahunId)->count(),
                'menunggak' => $this->menunggak($anggota(), $tahunId)->count(),
            ],
        ]);
    }

    /** Punya tagihan di tahun ajaran itu, dan semuanya sudah disetujui. */
    private function lunas(Builder $q, ?int $tahunId): Builder
    {
        return $q
            ->whereHas('tagihan', fn ($t) => $t->where('tahun_ajaran_id', $tahunId))
            ->whereDoesntHave('tagihan', fn ($t) => $t
                ->where('tahun_ajaran_id', $tahunId)
                ->whereDoesntHave('pembayaran', fn ($p) => $p
                    ->where('status_verifikasi', StatusVerifikasi::Disetujui->value)));
    }

    /** Ada tagihan dengan pembayaran yang menunggu verifikasi. */
    private function menunggu(Builder $q, ?int $tahunId): Builder
    {
        return $q->whereHas('tagihan', fn ($t) => $t
            ->where('tahun_ajaran_id', $tahunId)
            ->whereHas('pembayaran', fn ($p) => $p
                ->where('status_verifikasi', StatusVerifikasi::Menunggu->value)));
    }

    /** Sama dengan label "Belum Lunas" di Blade: ada tagihan belum disetujui, dan tidak ada yang menunggu. */
    private function belumLunas(Builder $q, ?int $tahunId): Builder
    {
        return $q
            ->whereHas('tagihan', fn ($t) => $t
                ->where('tahun_ajaran_id', $tahunId)
                ->whereDoesntHave('pembayaran', fn ($p) => $p
                    ->where('status_verifikasi', StatusVerifikasi::Disetujui->value)))
            ->whereDoesntHave('tagihan', fn ($t) => $t
                ->where('tahun_ajaran_id', $tahunId)
                ->whereHas('pembayaran', fn ($p) => $p
                    ->where('status_verifikasi', StatusVerifikasi::Menunggu->value)));
    }

    /** Tunggakan: ada tagihan lewat jatuh tempo tanpa pembayaran menunggu atau disetujui. */
    private function menunggak(Builder $q, ?int $tahunId): Builder
    {
        return $q->whereHas('tagihan', fn ($t) => $t
            ->where('tahun_ajaran_id', $tahunId)
            ->whereDate('jatuh_tempo', '<', now('Asia/Jakarta')->toDateString())
            ->whereDoesntHave('pembayaran', fn ($p) => $p->whereIn('status_verifikasi', [
                StatusVerifikasi::Menunggu->value,
                StatusVerifikasi::Disetujui->value,
            ])));
    }
}

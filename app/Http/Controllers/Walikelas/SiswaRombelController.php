<?php

namespace App\Http\Controllers\WaliKelas;

use App\Enums\JenisKelamin;
use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Rombel;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaRombelController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Pengguna|null $pengguna */
        $pengguna = $request->user();
        $cari = trim((string) $request->query('q', $request->query('search', '')));
        $status = trim((string) $request->query('status', 'all'));
        $gender = trim((string) $request->query('gender', 'all'));

        $rombel = $pengguna
            ? Rombel::query()
                ->with(['tahunAjaran', 'waliKelas'])
                ->whereHas('waliKelas', fn ($q) => $q->where('pengguna_id', $pengguna->getKey()))
                ->orderByDesc('id')
                ->first()
            : null;

        $query = $rombel instanceof Rombel
            ? Siswa::query()
                ->with(['keanggotaanRombel.rombel', 'pengguna', 'statusKesiswaan'])
                ->whereHas('keanggotaanRombel', fn ($q) => $q->where('rombel_id', $rombel->getKey()))
                ->when($cari !== '', function ($q) use ($cari): void {
                    $q->where(function ($sub) use ($cari): void {
                        $sub->where('nama_lengkap', 'like', '%'.$cari.'%')
                            ->orWhere('nisn', 'like', '%'.$cari.'%')
                            ->orWhere('nik', 'like', '%'.$cari.'%');
                    });
                })
                ->when($status !== '' && $status !== 'all', fn ($q) => $q
                    ->whereHas('statusKesiswaan', fn ($statusQuery) => $statusQuery->where('kode', $status)))
                ->when($gender === 'laki-laki', fn ($q) => $q->where('jenis_kelamin', JenisKelamin::L))
                ->when($gender === 'perempuan', fn ($q) => $q->where('jenis_kelamin', JenisKelamin::P))
            : null;

        $statistik = $query instanceof Builder
            ? [
                'total' => (clone $query)->count(),
                'laki_laki' => (clone $query)->where('jenis_kelamin', JenisKelamin::L)->count(),
                'perempuan' => (clone $query)->where('jenis_kelamin', JenisKelamin::P)->count(),
            ]
            : ['total' => 0, 'laki_laki' => 0, 'perempuan' => 0];

        $daftarSiswa = $query instanceof Builder
            ? $query
                ->orderBy('nama_lengkap')
                ->paginate(15)
                ->withQueryString()
            : collect();

        return view('wali-kelas.data-siswa', [
            'rombel' => $rombel,
            'tahunAjaran' => $rombel?->tahunAjaran,
            'pegawai' => $pengguna?->pegawai,
            'daftarSiswa' => $daftarSiswa,
            'statistik' => $statistik,
            'filter' => [
                'q' => $cari,
                'status' => $status,
                'gender' => $gender,
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers\Keuangan;

use App\Enums\StatusVerifikasi;
use App\Http\Controllers\Controller;
use App\Models\JenisTagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $daftarJenisTagihan = JenisTagihan::query()->where('aktif', true)->orderBy('nama')->get();
        $jenisId = $daftarJenisTagihan->firstWhere('id', $request->integer('jenis'))?->id;
        $cari = $request->string('q')->trim()->limit(100, '')->value();

        // Satu query GROUP BY untuk tiga kartu status.
        $hitung = Pembayaran::query()
            ->selectRaw('status_verifikasi, COUNT(*) AS total')
            ->groupBy('status_verifikasi')
            ->pluck('total', 'status_verifikasi');

        $statistik = [
            'menunggu' => (int) ($hitung[StatusVerifikasi::Menunggu->value] ?? 0),
            'disetujui' => (int) ($hitung[StatusVerifikasi::Disetujui->value] ?? 0),
            'ditolak' => (int) ($hitung[StatusVerifikasi::Ditolak->value] ?? 0),
        ];

        $pembayaranTerbaru = Pembayaran::query()
            ->with([
                'tagihan.jenisTagihan',
                'tagihan.siswa.rombel',
            ])
            ->when($jenisId, fn ($q) => $q->whereHas(
                'tagihan',
                fn ($t) => $t->where('jenis_tagihan_id', $jenisId),
            ))
            ->when($cari !== '', fn ($q) => $q->whereHas('tagihan.siswa', fn ($siswa) => $siswa
                ->whereLike('nama_lengkap', '%'.$cari.'%')
                ->orWhereLike('nisn', '%'.$cari.'%')))
            ->latest('tanggal_pengajuan')
            ->orderByDesc('id')
            ->limit(15)
            ->get();

        return view('keuangan.dashboard', [
            'statistik' => $statistik,
            'pembayaranTerbaru' => $pembayaranTerbaru,
            'daftarJenisTagihan' => $daftarJenisTagihan,
            'jenisTerpilih' => $jenisId === null ? '' : (string) $jenisId,
            'cari' => $cari,
        ]);
    }
}

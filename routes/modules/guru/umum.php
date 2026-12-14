<?php

use App\Enums\StatusPresensiPegawai;
use App\Http\Controllers\ProfilPendidikController;
use App\Models\Pengguna;
use App\Models\PresensiPegawai;
use App\Models\TahunAjaran;
use App\Support\PengumumanDashboard;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/dashboard', function (Request $request) {
    $jumlah = PresensiPegawai::query()
        ->whereHas('pegawai', fn ($query) => $query->where('pengguna_id', $request->user()->getAuthIdentifier()))
        ->selectRaw('status, count(*) as jumlah')
        ->groupBy('status')
        ->toBase()
        ->pluck('jumlah', 'status');
    $hadir = (int) $jumlah->get(StatusPresensiPegawai::Hadir->value, 0);
    $total = $jumlah->sum();

    $pengguna = $request->user();
    $daftarPengumuman = $pengguna instanceof Pengguna
        ? PengumumanDashboard::ambil($pengguna)
        : collect();

    return view('guru.dashboard', [
        'peran' => 'guru',
        'tingkatKehadiran' => $total > 0 ? round($hadir * 100 / $total) : null,
        'hariHadir' => $hadir,
        'hariIzin' => (int) $jumlah->get(StatusPresensiPegawai::IzinTugasLuar->value, 0),
        'hariSakit' => (int) $jumlah->get(StatusPresensiPegawai::Sakit->value, 0),
        'daftarPengumuman' => $daftarPengumuman,
    ]);
})->name('dashboard');

Route::get('/profile', [ProfilPendidikController::class, 'guru'])->name('profil.edit');
Route::get('/profile/pasfoto', [ProfilPendidikController::class, 'pasfoto'])->name('profil.pasfoto');

Route::get('/rekap-absensi', function (Request $request) {
    $tahunAjaran = TahunAjaran::query()
        ->whereColumn('tanggal_mulai', '<=', 'tanggal_selesai')
        ->orderByDesc('tanggal_mulai')
        ->get(['id', 'kode', 'tanggal_mulai', 'tanggal_selesai']);
    $filter = $request->validate([
        'bulan' => ['nullable', 'integer', 'between:1,12'],
        'tahun_ajaran_id' => ['nullable', 'integer', Rule::in($tahunAjaran->modelKeys())],
        'status' => ['nullable', Rule::enum(StatusPresensiPegawai::class)],
        'q' => ['nullable', 'string', 'max:100'],
    ]);
    $cari = trim((string) ($filter['q'] ?? ''));
    $tahunTerpilih = $tahunAjaran->find($filter['tahun_ajaran_id'] ?? null);
    $periode = PresensiPegawai::query()
        ->whereHas('pegawai', fn ($query) => $query->where('pengguna_id', $request->user()->getAuthIdentifier()))
        ->when(isset($filter['bulan']), fn ($query) => $query->whereMonth('tanggal', $filter['bulan']))
        ->when($tahunTerpilih, fn ($query) => $query->whereBetween('tanggal', [
            $tahunTerpilih->tanggal_mulai->toDateString(),
            $tahunTerpilih->tanggal_selesai->toDateString(),
        ]));

    $jumlah = (clone $periode)->selectRaw('status, count(*) as jumlah')->groupBy('status')->toBase()->pluck('jumlah', 'status');
    $hadir = (int) $jumlah->get(StatusPresensiPegawai::Hadir->value, 0);
    $total = $jumlah->sum();

    $tanggalCari = null;
    $hariCari = null;
    $bulanCari = null;
    $tahunCari = null;

    if ($cari !== '') {
        foreach (['d-m-Y', 'd/m/Y', 'Y-m-d'] as $formatTanggal) {
            if (Carbon::hasFormat($cari, $formatTanggal)) {
                $tanggalCari = Carbon::createFromFormat($formatTanggal, $cari)->toDateString();
                break;
            }
        }

        if ($tanggalCari === null && preg_match('/^(\d{1,2})$/', $cari, $cocok) === 1) {
            $angka = (int) $cocok[1];

            if ($angka >= 1 && $angka <= 31) {
                $hariCari = $angka;
            }
        } elseif ($tanggalCari === null && preg_match('/^(\d{4})$/', $cari, $cocok) === 1) {
            $tahunCari = (int) $cocok[1];
        } elseif ($tanggalCari === null && preg_match('/^(\d{1,2})[-\/](\d{1,2})$/', $cari, $cocok) === 1) {
            $hari = (int) $cocok[1];
            $bulan = (int) $cocok[2];

            if ($hari >= 1 && $hari <= 31 && $bulan >= 1 && $bulan <= 12) {
                $hariCari = $hari;
                $bulanCari = $bulan;
            }
        }
    }

    $statusCari = $cari !== ''
        ? collect(StatusPresensiPegawai::opsi())->search(
            fn (string $label, string $nilai): bool => mb_stripos($label, $cari) !== false
                || mb_stripos($nilai, $cari) !== false
        )
        : false;

    $riwayat = clone $periode;
    if ($cari !== '') {
        $riwayat->where(function ($query) use ($cari, $tanggalCari, $hariCari, $bulanCari, $tahunCari, $statusCari): void {
            $query->where('keterangan', 'ilike', '%'.addcslashes($cari, '%_\\').'%');

            if ($tanggalCari !== null) {
                $query->orWhereDate('tanggal', $tanggalCari);
            }

            if ($hariCari !== null && $bulanCari !== null) {
                $query->orWhere(function ($tanggal) use ($hariCari, $bulanCari): void {
                    $tanggal->whereDay('tanggal', $hariCari)->whereMonth('tanggal', $bulanCari);
                });
            } elseif ($hariCari !== null) {
                $query->orWhereDay('tanggal', $hariCari);
            } elseif ($tahunCari !== null) {
                $query->orWhereYear('tanggal', $tahunCari);
            }

            if ($statusCari !== false) {
                $query->orWhere('status', $statusCari);
            }
        });
    }

    return view('guru.rekap-absensi', [
        'filter' => $filter,
        'tahunAjaran' => $tahunAjaran,
        'rataKehadiran' => $total > 0 ? round($hadir * 100 / $total) : null,
        'targetTercapai' => $total > 0 && $hadir * 100 >= $total * 95,
        'hariHadir' => $hadir,
        'hariIzin' => (int) $jumlah->get(StatusPresensiPegawai::IzinTugasLuar->value, 0),
        'hariSakit' => (int) $jumlah->get(StatusPresensiPegawai::Sakit->value, 0),
        'riwayat' => $riwayat
            ->when(isset($filter['status']), fn ($query) => $query->where('status', $filter['status']))
            ->latest('tanggal')
            ->get(['tanggal', 'status', 'keterangan']),
    ]);
})->name('rekap_absensi.index');

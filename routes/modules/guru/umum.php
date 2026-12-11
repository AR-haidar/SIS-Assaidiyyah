<?php

use App\Enums\StatusPresensiPegawai;
use App\Models\PresensiPegawai;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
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

    return view('guru.dashboard', [
        'peran' => 'guru',
        'tingkatKehadiran' => $total > 0 ? round($hadir * 100 / $total) : null,
        'hariHadir' => $hadir,
        'hariIzin' => (int) $jumlah->get(StatusPresensiPegawai::IzinTugasLuar->value, 0),
        'hariSakit' => (int) $jumlah->get(StatusPresensiPegawai::Sakit->value, 0),
    ]);
})->name('dashboard');

Route::get('/rekap-absensi', function (Request $request) {
    $tahunAjaran = TahunAjaran::query()
        ->whereColumn('tanggal_mulai', '<=', 'tanggal_selesai')
        ->orderByDesc('tanggal_mulai')
        ->get(['id', 'kode', 'tanggal_mulai', 'tanggal_selesai']);
    $filter = $request->validate([
        'bulan' => ['nullable', 'integer', 'between:1,12'],
        'tahun_ajaran_id' => ['nullable', 'integer', Rule::in($tahunAjaran->modelKeys())],
        'status' => ['nullable', Rule::enum(StatusPresensiPegawai::class)],
    ]);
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

    return view('guru.rekap-absensi', [
        'filter' => $filter,
        'tahunAjaran' => $tahunAjaran,
        'rataKehadiran' => $total > 0 ? round($hadir * 100 / $total) : null,
        'targetTercapai' => $total > 0 && $hadir * 100 >= $total * 95,
        'hariHadir' => $hadir,
        'hariIzin' => (int) $jumlah->get(StatusPresensiPegawai::IzinTugasLuar->value, 0),
        'hariSakit' => (int) $jumlah->get(StatusPresensiPegawai::Sakit->value, 0),
        'riwayat' => $periode
            ->when(isset($filter['status']), fn ($query) => $query->where('status', $filter['status']))
            ->latest('tanggal')
            ->get(['tanggal', 'status', 'keterangan']),
    ]);
})->name('rekap_absensi.index');

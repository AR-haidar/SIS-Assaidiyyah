<?php

namespace App\Http\Controllers\Keuangan;

use App\Enums\StatusPresensiPegawai;
use App\Enums\StatusValidasiPresensi;
use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\PresensiPegawai;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapAbsensiGuruController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('search')->trim()->limit(100, '')->value();
        $bulan = $request->integer('bulan');
        $tahun = $request->integer('tahun');

        $guru = Pegawai::query()->where(function (Builder $query): void {
            $query->whereHas('jenisGtk', fn (Builder $jenis) => $jenis
                ->where('kelompok', 'jenis_gtk')
                ->whereIn('kode', ['guru_kelas', 'guru_mapel']))
                ->orWhereHas('pengguna.peran', fn (Builder $peran) => $peran->whereIn('kode', ['guru', 'wali_kelas']));
        });

        $presensi = PresensiPegawai::query()
            ->whereIn('pegawai_id', (clone $guru)->select('pegawai.id'))
            ->where('status_validasi', StatusValidasiPresensi::Valid->value);

        $tanggalAwal = (clone $presensi)->min('tanggal');
        $tanggalAkhir = (clone $presensi)->max('tanggal');
        $daftarTahun = $tanggalAwal
            ? range(Carbon::parse($tanggalAkhir)->year, Carbon::parse($tanggalAwal)->year)
            : [now()->year];

        $hasil = (clone $presensi)
            ->when($bulan >= 1 && $bulan <= 12, fn (Builder $query) => $query->whereMonth('tanggal', $bulan))
            ->when(in_array($tahun, $daftarTahun, true), fn (Builder $query) => $query->whereYear('tanggal', $tahun))
            ->when($cari !== '', fn (Builder $query) => $query
                ->whereHas('pegawai', fn (Builder $pegawai) => $pegawai->whereLike('nama_lengkap', '%'.$cari.'%')));

        $totalGuru = (clone $hasil)->distinct()->count('pegawai_id');
        $totalCatatan = (clone $hasil)->count();
        $kehadiran = (clone $hasil)->where('status', StatusPresensiPegawai::Hadir->value)
            ->select(['pegawai_id', 'tanggal', 'jam_masuk']);
        $jamMasukTerakhir = DB::query()->fromSub($kehadiran, 'kehadiran')
            ->select('kehadiran.jam_masuk')
            ->whereColumn('kehadiran.pegawai_id', 'presensi_pegawai.pegawai_id')
            ->latest('kehadiran.tanggal')
            ->limit(1);

        $rekap = (clone $hasil)->select('pegawai_id')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS hadir', [StatusPresensiPegawai::Hadir->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS izin', [StatusPresensiPegawai::IzinTugasLuar->value])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS sakit', [StatusPresensiPegawai::Sakit->value])
            ->selectSub($jamMasukTerakhir, 'jam_masuk_terakhir')
            ->with('pegawai:id,nama_lengkap')
            ->groupBy('pegawai_id')
            ->orderBy(Pegawai::query()->select('nama_lengkap')->whereColumn('pegawai.id', 'presensi_pegawai.pegawai_id'))
            ->orderBy('pegawai_id')
            ->paginate(15)
            ->withQueryString();

        $guruId = $request->integer('guru');
        $guruTerpilih = $guruId > 0 ? $guru->findOrFail($guruId, ['id', 'nama_lengkap']) : null;
        $riwayat = $guruTerpilih
            ? (clone $hasil)->where('pegawai_id', $guruTerpilih->getKey())
                ->orderByDesc('tanggal')->orderByDesc('id')->paginate(15, ['id', 'tanggal', 'jam_masuk', 'status'], 'riwayat')->withQueryString()
            : null;

        return view('keuangan.rekap-absensi-guru', compact(
            'cari',
            'bulan',
            'tahun',
            'daftarTahun',
            'totalGuru',
            'totalCatatan',
            'rekap',
            'guruTerpilih',
            'riwayat',
        ));
    }

    public function show(Request $request, int $guru): View
    {
        $cari = $request->string('search')->trim()->limit(100, '')->value();
        $bulan = $request->integer('bulan');
        $tahun = $request->integer('tahun');

        $guruQuery = Pegawai::query()->where(function (Builder $query): void {
            $query->whereHas('jenisGtk', fn (Builder $jenis) => $jenis
                ->where('kelompok', 'jenis_gtk')
                ->whereIn('kode', ['guru_kelas', 'guru_mapel']))
                ->orWhereHas('pengguna.peran', fn (Builder $peran) => $peran->whereIn('kode', ['guru', 'wali_kelas']));
        });
        $guruTerpilih = $guruQuery->findOrFail($guru, ['id', 'nama_lengkap']);

        $riwayat = PresensiPegawai::query()
            ->where('pegawai_id', $guruTerpilih->getKey())
            ->where('status_validasi', StatusValidasiPresensi::Valid->value)
            ->when($bulan >= 1 && $bulan <= 12, fn (Builder $query) => $query->whereMonth('tanggal', $bulan))
            ->when($tahun > 0, fn (Builder $query) => $query->whereYear('tanggal', $tahun))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(20)->withQueryString();

        return view('keuangan.rekap-absensi-guru-detail', compact(
            'guruTerpilih',
            'riwayat',
            'cari',
            'bulan',
            'tahun',
        ));
    }
}

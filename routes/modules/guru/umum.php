<?php

use App\Enums\JenisSasaran;
use App\Enums\StatusPresensiPegawai;
use App\Http\Controllers\ProfilPendidikController;
use App\Models\Pengumuman;
use App\Models\PresensiPegawai;
use App\Models\Referensi;
use App\Models\TahunAjaran;
use App\Support\PencarianPustakawan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/dashboard', function (Request $request) {
    $filter = $request->validate([
        'search' => ['nullable', 'string', 'max:200'],
        'category' => ['nullable', 'integer', 'min:1'],
        'status' => ['nullable', Rule::in(['terbit'])],
    ]);
    $kategoriId = $filter['category'] ?? null;
    $pengumuman = Pengumuman::terbit()->whereHas('sasaran', function (Builder $sasaran): void {
        $sasaran->where(fn (Builder $pilihan) => $pilihan->where('jenis_sasaran', JenisSasaran::Publik)
            ->orWhere(fn (Builder $guru) => $guru->where('jenis_sasaran', JenisSasaran::Peran)
                ->whereRelation('peran', 'kode', 'guru')));
    });
    $hasil = (clone $pengumuman)->with('kategori:id,label')
        ->when($kategoriId !== null, fn (Builder $query) => $query->where('kategori_id', $kategoriId));
    PencarianPustakawan::terapkanPadaKolom(
        $hasil,
        trim($filter['search'] ?? ''),
        ['judul', 'isi'],
        hurufHilangDanTertukar: true,
    );
    $daftarPengumuman = $hasil->orderByDesc('disematkan')
        ->orderByRaw('tanggal_terbit DESC NULLS LAST')->orderByDesc('id')->get();
    $dataPengumuman = [
        'daftarPengumuman' => $daftarPengumuman,
        'adaPengumumanAktif' => $daftarPengumuman->isNotEmpty() || $pengumuman->exists(),
    ];

    if ($request->header('X-Guru-Announcement-Fragment') === '1') {
        return response()->view('guru.partials.hasil-pengumuman', $dataPengumuman)
            ->header('Vary', 'X-Guru-Announcement-Fragment');
    }

    $jumlahKategori = (clone $pengumuman)->selectRaw('kategori_id, count(*) as jumlah')
        ->groupBy('kategori_id')->toBase()->pluck('jumlah', 'kategori_id');
    $kategori = Referensi::kelompok('kategori_pengumuman')
        ->whereKey($jumlahKategori->keys()->filter()->all())->get(['id', 'label']);
    $tab = $kategori->map(fn (Referensi $item) => [
        'value' => (string) $item->id,
        'label' => $item->label,
        'count' => $jumlahKategori->get($item->id),
    ])->prepend(['value' => 'all', 'label' => 'Semua Warta', 'count' => $jumlahKategori->sum()]);

    $jumlah = PresensiPegawai::query()
        ->whereHas('pegawai', fn ($query) => $query->where('pengguna_id', $request->user()->getAuthIdentifier()))
        ->selectRaw('status, count(*) as jumlah')
        ->groupBy('status')
        ->toBase()
        ->pluck('jumlah', 'status');
    $hadir = (int) $jumlah->get(StatusPresensiPegawai::Hadir->value, 0);
    $total = $jumlah->sum();

    return response()->view('guru.dashboard', $dataPengumuman + [
        'tabPengumuman' => $tab,
        'tabAktif' => $kategoriId ?? 'all',
        'daftarKategori' => $kategori,
        'peran' => 'guru',
        'tingkatKehadiran' => $total > 0 ? round($hadir * 100 / $total) : null,
        'hariHadir' => $hadir,
        'hariIzin' => (int) $jumlah->get(StatusPresensiPegawai::IzinTugasLuar->value, 0),
        'hariSakit' => (int) $jumlah->get(StatusPresensiPegawai::Sakit->value, 0),
    ])->header('Vary', 'X-Guru-Announcement-Fragment');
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
        $pola = '%'.mb_strtolower($cari).'%';
        $riwayat->where(function ($query) use ($pola, $tanggalCari, $hariCari, $bulanCari, $tahunCari, $statusCari): void {
            $query->whereRaw("LOWER(COALESCE(keterangan, '')) LIKE ?", [$pola]);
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

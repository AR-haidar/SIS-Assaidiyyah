@php
    $waliKelas = request()->routeIs('wali_kelas.presensi.siswa.*');
    $prefix = $waliKelas ? 'wali_kelas' : 'guru';
    $pegawaiId = auth()->user()?->pegawai?->getKey();
    $rombelDiampu = $pegawaiId
        ? $daftarRombel->where('wali_kelas_id', $pegawaiId)
        : collect();
    $kelasBolehTampil = $rombelTerpilih && $rombelDiampu->contains('id', $rombelTerpilih->getKey());
    $kembali = $waliKelas ? route('wali_kelas.presensi.index') : route('guru.rekap_absensi.index');
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catat Presensi Siswa - SIS MI Assaidiyyah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="portal-form-page min-h-screen bg-slate-50">
    <main class="mx-auto max-w-6xl space-y-5 px-4 py-6">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1>Catat Presensi Siswa</h1>
                <p class="text-sm text-slate-600">Pilih tanggal dan rombel binaan untuk mencatat kehadiran siswa.</p>
            </div>
            <a href="{{ $kembali }}" class="action-button">Kembali ke Rekap</a>
        </header>
        <x-form-errors />
        @if ($rombelDiampu->isNotEmpty())
            <form method="GET" action="{{ route($prefix . '.presensi.siswa.index') }}" class="flex flex-wrap items-end gap-4 rounded-xl border border-slate-200 bg-white p-4">
                <label>Tanggal
                    <input name="tanggal" type="date" required value="{{ $tanggal }}" class="block rounded-md border border-slate-300 p-2">
                </label>
                <label>Rombel
                    <select name="rombel_id" required class="block rounded-md border border-slate-300 p-2">
                        <option value="">Pilih rombel</option>
                        @foreach ($rombelDiampu as $rombel)
                            <option value="{{ $rombel->getKey() }}" @selected($rombelTerpilih?->getKey() === $rombel->getKey())>{{ $rombel->nama }} {{ $rombel->tahunAjaran?->kode }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="action-button action-button--primary">Tampilkan Siswa</button>
            </form>
        @endif
        @if ($kelasBolehTampil && $daftarSiswa->isNotEmpty())
            <form method="POST" action="{{ route($prefix . '.presensi.siswa.store') }}" data-confirm-action="attendance" class="overflow-hidden rounded-xl border border-slate-200 bg-white">
                @csrf
                <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                <h2 class="p-4">{{ $rombelTerpilih->nama }} · {{ \Illuminate\Support\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y') }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-md text-left text-sm [&_td]:px-4 [&_td]:py-2 [&_th]:px-4 [&_th]:py-3">
                        <thead class="bg-slate-50"><tr><th scope="col">Nama Siswa</th><th scope="col">Status</th><th scope="col">Keterangan</th></tr></thead>
                        <tbody>
                            @foreach ($daftarSiswa as $siswa)
                                @php
                                    $index = $loop->index;
                                    $catatan = $siswa->presensi->first();
                                    $isianLama = (string) old("presensi.$index.siswa_id") === (string) $siswa->getKey();
                                    $status = $isianLama ? old("presensi.$index.status") : $catatan?->status?->value;
                                @endphp
                                <tr class="border-t border-slate-200">
                                    <th scope="row" class="px-4 py-2 text-left">{{ $siswa->nama_lengkap }}</th>
                                    <td>
                                        <input type="hidden" name="presensi[{{ $index }}][siswa_id]" value="{{ $siswa->getKey() }}">
                                        <select name="presensi[{{ $index }}][status]" required class="rounded-md border border-slate-300 p-2" aria-label="Status {{ $siswa->nama_lengkap }}">
                                            <option value="">Pilih status</option>
                                            @foreach ($opsiStatus as $kode => $label)
                                                <option value="{{ $kode }}" @selected($status === $kode)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input name="presensi[{{ $index }}][keterangan]" maxlength="500" value="{{ $isianLama ? old("presensi.$index.keterangan") : $catatan?->keterangan }}" aria-label="Keterangan {{ $siswa->nama_lengkap }}" class="w-full rounded-md border border-slate-300 p-2"></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <footer class="flex justify-end border-t border-slate-200 p-4">
                    <button type="submit" class="action-button action-button--primary">Simpan Presensi</button>
                </footer>
            </form>
        @else
            <p class="rounded-xl border border-slate-200 bg-white p-4 text-sm text-slate-600">
                @if ($rombelDiampu->isEmpty())
                    Akun ini belum memiliki rombel binaan.
                @elseif (!$kelasBolehTampil)
                    Pilih rombel binaan untuk menampilkan daftar siswa.
                @else
                    Belum ada siswa pada rombel yang dipilih.
                @endif
            </p>
        @endif
    </main>
    <x-page-feedback />
</body>
</html>

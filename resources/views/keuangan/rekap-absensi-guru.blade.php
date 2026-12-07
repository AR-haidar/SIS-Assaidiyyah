@extends('keuangan.layout')
@section('title', 'Rekap Absensi Guru')
@section('content')
    @php
        $contohPresensi = [
            ['nama' => 'Ahmad Fauzi, S.Pd.I', 'hadir' => 20, 'izin' => 1, 'sakit' => 0, 'alpa' => 0],
            ['nama' => 'Siti Rahmawati, S.Pd.', 'hadir' => 19, 'izin' => 0, 'sakit' => 1, 'alpa' => 1],
            ['nama' => 'Dedi Kurniawan, S.Pd.I', 'hadir' => 18, 'izin' => 1, 'sakit' => 1, 'alpa' => 1],
        ];
        $bulanContoh = 11;
        $tahunContoh = 2026;
        $periodeContoh = 'November ' . $tahunContoh;
        $query = request()->string('search')->trim()->limit(100)->lower()->value();
        $bulan = request()->integer('bulan');
        $tahun = request()->integer('tahun');
        $hasil = collect($contohPresensi)->filter(fn ($baris) =>
            (!$bulan || $bulan === $bulanContoh)
            && (!$tahun || $tahun === $tahunContoh)
            && str_contains(mb_strtolower($baris['nama']), $query)
        );
    @endphp
    <section class="keuangan-payments keuangan-attendance-page">
        <header class="keuangan-payments-heading">
            <div>
                <h1>Rekap Absensi Guru</h1>
                <p>Pratinjau data contoh untuk {{ $periodeContoh }}.</p>
            </div>
        </header>
        <section class="attendance-summary" aria-label="Ringkasan contoh absensi">
            <article><span>Tenaga Pendidik</span><strong>{{ $hasil->count() }}</strong><small>Sesuai filter</small></article>
            <article><span>Periode Data Contoh</span><strong>{{ $periodeContoh }}</strong></article>
        </section>
        <form method="GET" action="{{ route('keuangan.rekap_absensi_guru.index') }}" class="keuangan-revision-filters attendance-filters">
            <input type="search" name="search" value="{{ request()->string('search')->limit(100) }}" placeholder="Cari nama guru" aria-label="Cari nama guru">
            <select name="bulan" aria-label="Bulan">
                <option value="">Semua Bulan</option>
                @foreach (range(1, 12) as $nomor)
                    <option value="{{ $nomor }}" @selected($bulan === $nomor)>{{ \Illuminate\Support\Carbon::create(2000, $nomor, 1)->locale('id')->monthName }}</option>
                @endforeach
            </select>
            <select name="tahun" aria-label="Tahun">
                <option value="">Semua Tahun</option>
                @foreach (range($tahunContoh, $tahunContoh - 2) as $nomor)
                    <option value="{{ $nomor }}" @selected($tahun === $nomor)>{{ $nomor }}</option>
                @endforeach
            </select>
            <button type="submit" class="keuangan-button attendance-filter-submit">Terapkan Filter</button>
        </form>
        <div class="keuangan-payment-table-card keuangan-payment-table-scroll">
            <table>
                <thead><tr><th scope="col">Nama Guru</th><th scope="col">Total Hadir</th><th scope="col">Izin</th><th scope="col">Sakit</th><th scope="col">Tanpa Keterangan</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @forelse ($hasil as $baris)
                        <tr>
                            <td>{{ $baris['nama'] }}</td>
                            <td>{{ $baris['hadir'] }}</td><td>{{ $baris['izin'] }}</td><td>{{ $baris['sakit'] }}</td><td>{{ $baris['alpa'] }}</td>
                            <td>
                                <details>
                                    <summary class="cursor-pointer font-medium text-blue-700">Lihat Detail</summary>
                                    <p class="py-2 text-sm">{{ $periodeContoh }} · {{ array_sum(\Illuminate\Support\Arr::except($baris, ['nama'])) }} hari tercatat</p>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="attendance-empty-cell">Tidak ada data contoh untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

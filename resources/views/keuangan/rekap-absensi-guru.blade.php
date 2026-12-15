@extends('keuangan.layout')
@section('title', 'Rekap Absensi Guru')
@section('content')
    @php
        $tautanFilter = array_filter(['search' => $cari, 'bulan' => $bulan, 'tahun' => $tahun]);
    @endphp
    <section class="keuangan-payments keuangan-attendance-page">
        <header class="keuangan-payments-heading">
            <div>
                <h1>Rekap Absensi Guru</h1>
                <p>Ringkasan presensi guru yang sudah divalidasi.</p>
            </div>
        </header>
        <section class="attendance-summary" aria-label="Ringkasan absensi guru">
            <article><span>Guru dengan Presensi</span><strong>{{ $totalGuru }}</strong><small>Sesuai filter</small></article>
            <article><span>Catatan Presensi Valid</span><strong>{{ $totalCatatan }}</strong><small>Sesuai filter</small></article>
        </section>
        <form method="GET" action="{{ route('keuangan.rekap_absensi_guru.index') }}" class="keuangan-revision-filters attendance-filters">
            <input type="search" name="search" data-keuangan-live-search value="{{ $cari }}" placeholder="Cari nama guru" aria-label="Cari nama guru">
            <select name="bulan" aria-label="Bulan">
                <option value="">Semua Bulan</option>
                @foreach (range(1, 12) as $nomor)
                    <option value="{{ $nomor }}" @selected($bulan === $nomor)>{{ \Illuminate\Support\Carbon::create(2000, $nomor, 1)->locale('id')->monthName }}</option>
                @endforeach
            </select>
            <select name="tahun" aria-label="Tahun">
                <option value="">Semua Tahun</option>
                @foreach ($daftarTahun as $nomor)
                    <option value="{{ $nomor }}" @selected($tahun === $nomor)>{{ $nomor }}</option>
                @endforeach
            </select>
            <button type="submit" class="keuangan-button attendance-filter-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
                </svg>
                <span>Terapkan Filter</span>
            </button>
        </form>
        <div id="daftar-guru" class="keuangan-payment-table-card keuangan-payment-table-scroll scroll-mt-20"
            role="region" aria-label="Tabel rekap absensi guru" tabindex="0">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama Guru</th>
                        <th scope="col">Hadir</th>
                        <th scope="col">Izin / Tugas Luar</th>
                        <th scope="col">Sakit</th>
                        <th scope="col">Total Catatan</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rekap as $baris)
                        <tr>
                            <td>{{ $baris->pegawai?->nama_lengkap ?? '—' }}</td>
                            <td>{{ $baris->hadir }}</td>
                            <td>{{ $baris->izin }}</td>
                            <td>{{ $baris->sakit }}</td>
                            <td>{{ $baris->total }}</td>
                            <td>
                                <a class="action-button action-button--quiet"
                                    href="{{ route('keuangan.rekap_absensi_guru.show', ['guru' => $baris->pegawai_id] + $tautanFilter) }}">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="attendance-empty-cell">Belum ada presensi valid untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rekap->hasPages())
            <div class="my-3">{{ $rekap->links() }}</div>
        @endif

    </section>
@endsection

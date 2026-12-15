@extends('keuangan.layout')
@section('title', 'Rekap Absensi Guru')
@section('content')
    @php
        $tautanFilter = array_filter(['search' => $cari, 'bulan' => $bulan, 'tahun' => $tahun]);
        $tautanDaftar = $rekap->currentPage() > 1 ? $tautanFilter + ['page' => $rekap->currentPage()] : $tautanFilter;
        $guruTerpilih = $guruTerpilih ?? null;
    @endphp
    <section class="keuangan-payments keuangan-attendance-page">
        <header class="keuangan-payments-heading">
            <div>
                <h1>Rekap Absensi Guru</h1>
                <p>Kolom Waktu menampilkan jam masuk dari presensi hadir terakhir yang sudah divalidasi pada periode
                    terpilih.</p>
            </div>
        </header>
        <section class="attendance-summary" aria-label="Ringkasan absensi guru">
            <article><span class="keuangan-card-title">Guru dengan
                    Presensi</span><strong>{{ $totalGuru }}</strong><small>Sesuai filter</small></article>
            <article><span class="keuangan-card-title">Catatan Presensi
                    Valid</span><strong>{{ $totalCatatan }}</strong><small>Sesuai filter</small></article>
        </section>
        <form method="GET" action="{{ route('keuangan.rekap_absensi_guru.index') }}"
            class="keuangan-revision-filters attendance-filters">
            <input type="search" name="search" data-keuangan-live-search value="{{ $cari }}"
                placeholder="Cari nama guru" aria-label="Cari nama guru">
            <select name="bulan" aria-label="Bulan">
                <option value="">Semua Bulan</option>
                @foreach (range(1, 12) as $nomor)
                    <option value="{{ $nomor }}" @selected($bulan === $nomor)>
                        {{ \Illuminate\Support\Carbon::create(2000, $nomor, 1)->locale('id')->monthName }}</option>
                @endforeach
            </select>
            <select name="tahun" aria-label="Tahun">
                <option value="">Semua Tahun</option>
                @foreach ($daftarTahun as $nomor)
                    <option value="{{ $nomor }}" @selected($tahun === $nomor)>{{ $nomor }}</option>
                @endforeach
            </select>
            <button type="submit" class="keuangan-button attendance-filter-submit">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
                </svg>
                <span>Terapkan Filter</span>
            </button>
        </form>
        <div id="daftar-guru" class="keuangan-payment-table-card keuangan-payment-table-scroll scroll-mt-20" role="region"
            aria-label="Tabel rekap absensi guru" tabindex="0">
            <table class="keuangan-attendance-table">
                <thead>
                    <tr>
                        <th scope="col">Nama Guru</th>
                        <th scope="col">Hadir</th>
                        <th scope="col">Izin / Tugas Luar</th>
                        <th scope="col">Sakit</th>
                        <th scope="col">Total Catatan</th>
                        <th scope="col">Waktu</th>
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
                            <td class="whitespace-nowrap">
                                {{ $baris->jam_masuk_terakhir ? substr($baris->jam_masuk_terakhir, 0, 5) . ' WIB' : '—' }}
                            </td>
                            <td>
                                <a class="action-button action-button--quiet"
                                    href="{{ route('keuangan.rekap_absensi_guru.show', ['guru' => $baris->pegawai_id] + $tautanFilter) }}">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="attendance-empty-cell">Belum ada presensi valid untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rekap->hasPages())
            <div class="my-3">{{ $rekap->links() }}</div>
        @endif

        @if ($guruTerpilih)
            <section id="riwayat-guru" class="mt-6 scroll-mt-20" aria-labelledby="judul-riwayat-guru">
                @include('keuangan.partials.back-link', [
                    'href' => route('keuangan.rekap_absensi_guru.index', $tautanDaftar) . '#daftar-guru',
                    'label' => 'Kembali ke Rekap Absensi',
                ])

                <header class="keuangan-payments-heading">
                    <h2 id="judul-riwayat-guru">Riwayat {{ $guruTerpilih->nama_lengkap }}</h2>
                </header>
                <div class="keuangan-payment-table-card keuangan-payment-table-scroll keuangan-attendance-history">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">Status</th>
                                <th scope="col">Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $catatan)
                                <tr>
                                    <td>{{ $catatan->tanggal->translatedFormat('d M Y') }}</td>
                                    <td>{{ $catatan->status->label() }}</td>
                                    <td class="whitespace-nowrap">
                                        {{ $catatan->jam_masuk ? substr($catatan->jam_masuk, 0, 5) . ' WIB' : '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="attendance-empty-cell">Belum ada catatan pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($riwayat->hasPages())
                    <div class="my-3">{{ $riwayat->fragment('riwayat-guru')->links() }}</div>
                @endif
            </section>
        @endif
    </section>
@endsection

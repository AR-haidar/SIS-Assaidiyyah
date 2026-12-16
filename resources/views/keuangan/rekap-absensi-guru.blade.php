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
        @include('keuangan.partials.flash-alert')
        <section class="keuangan-stat-grid keuangan-stat-grid--2" aria-label="Ringkasan absensi guru">
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Guru dengan Presensi</span>
                    <strong>{{ $totalGuru }}</strong>
                    <small>Sesuai filter aktif</small>
                </div>
                <span class="keuangan-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
            </article>
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Catatan Presensi Valid</span>
                    <strong>{{ $totalCatatan }}</strong>
                    <small>Tervalidasi oleh Operator</small>
                </div>
                <span class="keuangan-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                        <path d="m9 16 2 2 4-4" />
                    </svg>
                </span>
            </article>
        </section>
        <form method="GET" action="{{ route('keuangan.rekap_absensi_guru.index') }}"
            class="keuangan-revision-filters attendance-filters">
            <input type="search" name="search" data-keuangan-live-search value="{{ $cari }}"
                placeholder="Cari nama guru..." aria-label="Cari nama guru">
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
            <div class="flex items-center gap-2">
                @if ($cari !== '' || $bulan > 0 || $tahun > 0)
                    <a href="{{ route('keuangan.rekap_absensi_guru.index') }}" class="keuangan-button">Reset</a>
                @endif
                <button type="submit" class="keuangan-button keuangan-button-primary attendance-filter-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
                    </svg>
                    <span>Terapkan Filter</span>
                </button>
            </div>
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
                            <td><strong style="color: #173b66; font-weight: 600;">{{ $baris->pegawai?->nama_lengkap ?? '—' }}</strong></td>
                            <td>{{ $baris->hadir }}</td>
                            <td>{{ $baris->izin }}</td>
                            <td>{{ $baris->sakit }}</td>
                            <td><strong>{{ $baris->total }}</strong></td>
                            <td class="whitespace-nowrap">
                                {{ $baris->jam_masuk_terakhir ? substr($baris->jam_masuk_terakhir, 0, 5) . ' WIB' : '—' }}
                            </td>
                            <td>
                                <a class="keuangan-table-btn"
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
            <footer class="keuangan-table-footer">
                <span>Menampilkan <strong>{{ $rekap->count() }}</strong> dari <strong>{{ $rekap->total() }}</strong> guru</span>
                @if ($rekap->hasPages())
                    <div class="keuangan-pagination">{{ $rekap->links() }}</div>
                @endif
            </footer>
        </div>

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
                                    <td>{{ $catatan->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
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

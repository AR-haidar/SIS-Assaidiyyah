@extends('keuangan.layout')
@section('title', 'Detail Absensi Guru')
@section('content')
    @php
        $tautanFilter = array_filter(['search' => $cari, 'bulan' => $bulan, 'tahun' => $tahun]);
    @endphp
    <section class="keuangan-payments keuangan-attendance-page">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.rekap_absensi_guru.index', $tautanFilter),
            'label' => 'Kembali ke Rekap Absensi',
        ])

        <header class="keuangan-payments-heading mt-4">
            <div>
                <h1>Detail Absensi Guru</h1>
                <p>Riwayat presensi tervalidasi untuk {{ $guruTerpilih->nama_lengkap }}.</p>
            </div>
        </header>

        <section class="keuangan-stat-grid keuangan-stat-grid--2" aria-label="Ringkasan detail absensi">
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Nama Guru</span>
                    <strong style="font-size: 18px;">{{ $guruTerpilih->nama_lengkap }}</strong>
                    <small>Guru terpilih</small>
                </div>
                <span class="keuangan-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20a8 8 0 0 1 16 0" />
                    </svg>
                </span>
            </article>
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Total Catatan</span>
                    <strong>{{ $riwayat->total() }}</strong>
                    <small>Presensi tervalidasi</small>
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

        <div class="keuangan-payment-table-card keuangan-payment-table-scroll keuangan-attendance-history" role="region" aria-label="Riwayat absensi guru" tabindex="0">
            <table class="keuangan-data-table">
                <thead><tr><th scope="col">Tanggal</th><th scope="col">Status</th><th scope="col">Waktu</th></tr></thead>
                <tbody>
                    @forelse ($riwayat as $catatan)
                        <tr>
                            <td>{{ $catatan->tanggal->locale('id')->translatedFormat('d M Y') }}</td>
                            <td>
                                @php
                                    $statusBadge = match ($catatan->status->value) {
                                        'hadir' => 'keuangan-badge is-green',
                                        'sakit' => 'keuangan-badge is-red',
                                        default => 'keuangan-badge is-amber',
                                    };
                                @endphp
                                <span class="{{ $statusBadge }}">{{ $catatan->status->label() }}</span>
                            </td>
                            <td class="whitespace-nowrap">{{ $catatan->jam_masuk ? substr($catatan->jam_masuk, 0, 5) . ' WIB' : '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="attendance-empty-cell">Belum ada catatan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <footer class="keuangan-table-footer">
                <span>Menampilkan <strong>{{ $riwayat->count() }}</strong> dari <strong>{{ $riwayat->total() }}</strong> catatan presensi</span>
                @if ($riwayat->hasPages())
                    <div class="keuangan-pagination">{{ $riwayat->links() }}</div>
                @endif
            </footer>
        </div>
    </section>
@endsection

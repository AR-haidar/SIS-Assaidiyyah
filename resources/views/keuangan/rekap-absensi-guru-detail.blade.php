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

        <section class="attendance-summary" aria-label="Ringkasan detail absensi">
            <article><span>Nama Guru</span><strong>{{ $guruTerpilih->nama_lengkap }}</strong><small>Guru terpilih</small></article>
            <article><span>Total Catatan</span><strong>{{ $riwayat->total() }}</strong><small>Presensi tervalidasi</small></article>
        </section>

        <div class="keuangan-payment-table-card keuangan-payment-table-scroll keuangan-attendance-history" role="region" aria-label="Riwayat absensi guru" tabindex="0">
            <table>
                <thead><tr><th scope="col">Tanggal</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @forelse ($riwayat as $catatan)
                        <tr>
                            <td>{{ $catatan->tanggal->translatedFormat('d M Y') }}</td>
                            <td>{{ $catatan->status->label() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="attendance-empty-cell">Belum ada catatan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($riwayat->hasPages())
            <div class="my-3">{{ $riwayat->links() }}</div>
        @endif
    </section>
@endsection

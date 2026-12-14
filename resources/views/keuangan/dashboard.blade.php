@extends('keuangan.layout')
@section('title', 'Dashboard Keuangan')
@section('content')
    @php
        $statistik = $statistik ?? [];
        $dashboardUrl = route('keuangan.dashboard');
        $asalDashboard = array_filter(
            ['asal' => 'dashboard', 'jenis' => $jenisTerpilih, 'q' => $cari],
            fn ($nilai) => $nilai !== '',
        );
        $pembayaranIndexUrl = route('keuangan.pembayaran.index', array_filter(
            ['jenis_tagihan_id' => $jenisTerpilih, 'q' => $cari],
            fn ($nilai) => $nilai !== '',
        ));
    @endphp
    <section class="keuangan-dashboard">
        <header class="keuangan-dashboard-heading">
            <div>
                <h1>Dashboard Keuangan</h1>
                <p>Ringkasan pemantauan transaksi seluruh kategori tagihan</p>
            </div>
            <div class="keuangan-dashboard-actions">
                <a href="{{ route('keuangan.laporan.unduh', array_filter(['format' => 'xlsx', 'jenis' => $jenisTerpilih])) }}" class="keuangan-button keuangan-button-light">Unduh XLSX</a>
                <a href="{{ route('keuangan.laporan.unduh', array_filter(['format' => 'pdf', 'jenis' => $jenisTerpilih])) }}" class="keuangan-button keuangan-button-light">Unduh PDF</a>
                <a href="{{ route('keuangan.tagihan.create', $asalDashboard) }}" class="keuangan-button keuangan-button-light">Input Tagihan</a>
            </div>
        </header>

        <div class="keuangan-status-cards" aria-label="Ringkasan status pembayaran">
            <article class="keuangan-status-card">
                <span>Status Antrean</span>
                <h2>Menunggu Verifikasi</h2>
                <p><strong>{{ $statistik['menunggu'] ?? '—' }}</strong> Transaksi</p>
            </article>
            <article class="keuangan-status-card">
                <span>Status Valid</span>
                <h2>Pembayaran Disetujui</h2>
                <p><strong>{{ $statistik['disetujui'] ?? '—' }}</strong> Transaksi</p>
            </article>
            <article class="keuangan-status-card">
                <span>Status Retur</span>
                <h2>Pembayaran Ditolak</h2>
                <p><strong>{{ $statistik['ditolak'] ?? '—' }}</strong> Transaksi</p>
            </article>
        </div>

        <section class="keuangan-verification-card">
            <header class="keuangan-verification-heading">
                <div>
                    <h2>Pembayaran Terbaru</h2>
                    <p>15 transaksi terakhir beserta status verifikasinya.</p>
                </div>
                <a href="{{ $pembayaranIndexUrl }}">Lihat Pembayaran Siswa <span aria-hidden="true">&rarr;</span></a>
            </header>

            <div class="keuangan-quick-filters">
                <form method="GET" action="{{ $dashboardUrl }}" class="keuangan-filter-pills">
                    @if ($cari !== '')
                        <input type="hidden" name="q" value="{{ $cari }}">
                    @endif
                    <span>Filter Cepat:</span>
                    <button type="submit" name="jenis" value=""
                        aria-pressed="{{ $jenisTerpilih === '' ? 'true' : 'false' }}"
                        @class(['selected' => $jenisTerpilih === ''])>Semua Jenis</button>
                    @foreach ($daftarJenisTagihan as $jenis)
                        <button type="submit" name="jenis" value="{{ $jenis->id }}"
                            aria-pressed="{{ $jenisTerpilih === (string) $jenis->id ? 'true' : 'false' }}"
                            @class(['selected' => $jenisTerpilih === (string) $jenis->id])>{{ $jenis->namaTampil() }}</button>
                    @endforeach
                </form>
                <form method="GET" action="{{ $dashboardUrl }}" class="keuangan-dashboard-search" role="search">
                    @if ($jenisTerpilih !== '')
                        <input type="hidden" name="jenis" value="{{ $jenisTerpilih }}">
                    @endif
                    <input type="search" name="q" value="{{ $cari }}" maxlength="100"
                        placeholder="Cari nama atau NISN..." aria-label="Cari nama atau NISN siswa">
                    <button type="submit" aria-label="Cari pembayaran">
                        <x-landing-icon name="search" :size="16" />
                    </button>
                </form>
            </div>

            <div class="keuangan-table-scroll" role="region" aria-label="Tabel pembayaran terbaru" tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Jenis Tagihan</th>
                            <th>Nominal</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayaranTerbaru as $pembayaran)
                            @php
                                $tagihan = $pembayaran->tagihan;
                                $siswa = $tagihan?->siswa;
                                $kelas = $siswa?->rombel->firstWhere('tahun_ajaran_id', $tagihan?->tahun_ajaran_id);
                                $detailUrl = route('keuangan.pembayaran.show', ['pembayaran' => $pembayaran] + $asalDashboard);
                                $status = $pembayaran->status_verifikasi;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a href="{{ $detailUrl }}"><strong>{{ $siswa?->nama_lengkap ?? '—' }}</strong></a></td>
                                <td>{{ $kelas?->nama ?? '—' }}</td>
                                <td>{{ $tagihan?->jenisTagihan?->namaTampil() ?? '—' }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}</td>
                                <td>{{ $pembayaran->tanggal_pengajuan?->translatedFormat('d M Y') ?? '—' }}</td>
                                <td>
                                    <span class="keuangan-status-badge" data-status="{{ $status?->value }}">
                                        {{ $status?->value === 'menunggu' ? 'Menunggu Verifikasi' : ($status?->label() ?? '—') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="keuangan-empty-state">
                                    <strong>{{ $cari !== '' || $jenisTerpilih !== '' ? 'Tidak ada pembayaran yang sesuai.' : 'Belum ada transaksi pembayaran.' }}</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
@endsection

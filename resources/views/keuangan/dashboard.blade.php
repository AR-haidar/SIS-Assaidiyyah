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
                <a href="{{ route('keuangan.laporan.unduh', array_filter(['format' => 'xlsx', 'jenis' => $jenisTerpilih])) }}" class="keuangan-button keuangan-button-light">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/><path d="m9 12 3 4m0-4-3 4"/></svg>
                    Unduh XLSX
                </a>
                <a href="{{ route('keuangan.laporan.unduh', array_filter(['format' => 'pdf', 'jenis' => $jenisTerpilih])) }}" class="keuangan-button keuangan-button-light">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5M8 9h2"/></svg>
                    Unduh PDF
                </a>
                <a href="{{ route('keuangan.tagihan.create', $asalDashboard) }}" class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Buat Tagihan
                </a>
            </div>
        </header>

        @include('keuangan.partials.flash-alert')

        <section class="keuangan-stat-grid" aria-label="Ringkasan status pembayaran">
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Menunggu Verifikasi</span>
                    <strong>{{ $statistik['menunggu'] ?? 0 }}</strong>
                    <small>Transaksi antrean</small>
                </div>
                <span class="keuangan-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </span>
            </article>
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Pembayaran Disetujui</span>
                    <strong>{{ $statistik['disetujui'] ?? 0 }}</strong>
                    <small>Transaksi lunas</small>
                </div>
                <span class="keuangan-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12 2.5 2.5L16 9" />
                    </svg>
                </span>
            </article>
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Pembayaran Ditolak</span>
                    <strong>{{ $statistik['ditolak'] ?? 0 }}</strong>
                    <small>Transaksi retur</small>
                </div>
                <span class="keuangan-stat-icon is-red" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                </span>
            </article>
        </section>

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
                            <th style="text-align: center;">Aksi</th>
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
                                <td><a href="{{ $detailUrl }}" style="color: #173b66; text-decoration: none;"><strong>{{ $siswa?->nama_lengkap ?? '—' }}</strong></a></td>
                                <td>{{ $kelas?->nama ?? '—' }}</td>
                                <td>{{ $tagihan?->jenisTagihan?->namaTampil() ?? '—' }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}</td>
                                <td>{{ $pembayaran->tanggal_pengajuan?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
                                <td>
                                    <span class="keuangan-status-badge" data-status="{{ $status?->value }}">
                                        {{ $status?->value === 'menunggu' ? 'Menunggu Verifikasi' : ($status?->label() ?? '—') }}
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <a href="{{ $detailUrl }}" class="keuangan-table-btn">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="keuangan-empty-state">
                                    <strong>{{ $cari !== '' || $jenisTerpilih !== '' ? 'Tidak ada pembayaran yang sesuai.' : 'Belum ada transaksi pembayaran.' }}</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <footer class="keuangan-table-footer">
                <span>Menampilkan <strong>{{ $pembayaranTerbaru->count() }}</strong> transaksi terbaru</span>
                <a href="{{ $pembayaranIndexUrl }}" style="color: #206bc7; font-weight: 600; text-decoration: none;">Lihat semua pembayaran &rarr;</a>
            </footer>
        </section>
    </section>
@endsection

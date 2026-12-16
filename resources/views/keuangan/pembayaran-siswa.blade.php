@extends('keuangan.layout')
@section('title', 'Pembayaran Siswa')
@section('content')
    @php
        $parameterDaftar = array_filter(
            [...$filter, 'page' => $daftarTagihan->currentPage() > 1 ? $daftarTagihan->currentPage() : null],
            fn($nilai) => $nilai !== null && $nilai !== '',
        );
        $parameterAsalPembayaran = array_filter(
            [
                'asal' => 'pembayaran',
                'daftar' => $parameterDaftar,
            ],
            fn($nilai) => $nilai !== null && $nilai !== '' && $nilai !== [],
        );
        $statusEkspor = match ($filter['status'] ?? '') {
            'belum_bayar' => 'belum_dibayar',
            'menunggu' => 'menunggu',
            'disetujui' => 'lunas',
            default => null,
        };
        $parameterEkspor = array_filter([
            'tahun_ajaran_id' => $filter['tahun_ajaran_id'] ?? null,
            'jenis' => $filter['jenis_tagihan_id'] ?? null,
            'rombel_id' => $filter['rombel_id'] ?? null,
            'status' => $statusEkspor,
        ], fn ($nilai) => $nilai !== null && $nilai !== '');
    @endphp

    <section class="keuangan-content keuangan-recap space-y-5">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Rekapitulasi Pembayaran Siswa</h1>
                <p class="text-sm text-slate-600">Daftar seluruh tagihan dan status pembayaran siswa</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('keuangan.laporan.unduh', ['format' => 'xlsx'] + $parameterEkspor) }}"
                    class="keuangan-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6M8 13h8M8 17h8M8 9h2" />
                    </svg>
                    <span>Unduh XLSX</span>
                </a>
                <a href="{{ route('keuangan.laporan.unduh', ['format' => 'pdf'] + $parameterEkspor) }}"
                    class="keuangan-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6M8 13h8M8 17h5M8 9h2" />
                    </svg>
                    <span>Unduh PDF</span>
                </a>
                <a href="{{ route('keuangan.pembayaran.pengaturan') }}"
                    class="keuangan-button keuangan-settings-button inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                        <circle cx="9" cy="6" r="2" fill="white" />
                        <circle cx="15" cy="12" r="2" fill="white" />
                        <circle cx="11" cy="18" r="2" fill="white" />
                    </svg>
                    <span>Atur Metode Pembayaran</span>
                </a>
                <a href="{{ route('keuangan.tagihan.create', $parameterAsalPembayaran) }}"
                    class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Buat Tagihan</span>
                </a>
            </div>
        </header>

        @include('keuangan.partials.flash-alert')

        @if ($errors->any())
            <div role="alert"
                class="rounded-lg border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-900 shadow-sm">
                <strong class="font-semibold">Gagal memproses tindakan:</strong>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-label="Ringkasan pembayaran" class="keuangan-stat-grid">
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Semua Pengajuan</span>
                    <strong>{{ $statistik['semua_pengajuan'] ?? 0 }}</strong>
                    <small>Total transaksi tercatat</small>
                </div>
                <span class="keuangan-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 4h11v17H5V7z" />
                        <path d="M8 4v4H5M9 12h7M9 16h7M9 8h4" />
                    </svg>
                </span>
            </article>
            <article class="keuangan-stat-card">
                <div class="keuangan-stat-meta">
                    <span>Menunggu Verifikasi</span>
                    <strong>{{ $statistik['menunggu'] ?? 0 }}</strong>
                    <small>Perlu ditinjau petugas</small>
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
                    <span>Disetujui / Lunas</span>
                    <strong>{{ $statistik['disetujui'] ?? 0 }}</strong>
                    <small>Pembayaran terverifikasi</small>
                </div>
                <span class="keuangan-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12 2.5 2.5L16 9" />
                    </svg>
                </span>
            </article>
        </section>

        <form method="GET" action="{{ route('keuangan.pembayaran.index') }}"
            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3">
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Cari Siswa</span>
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                            width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" data-keuangan-live-search maxlength="100"
                            value="{{ $filter['q'] ?? '' }}" placeholder="Cari nama atau NISN siswa..."
                            aria-label="Cari nama siswa"
                            class="w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 py-2 text-sm font-normal text-slate-900">
                    </div>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Jenis Tagihan</span>
                    <select name="jenis_tagihan_id" aria-label="Pilih jenis tagihan"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">
                        <option value="">Semua Jenis Tagihan</option>
                        @foreach ($daftarJenisTagihan as $jenis)
                            <option value="{{ $jenis->id }}" @selected(($filter['jenis_tagihan_id'] ?? null) === $jenis->id)>
                                {{ $jenis->namaTampil() }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Tahun Ajaran</span>
                    <select name="tahun_ajaran_id" aria-label="Pilih tahun ajaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Semua Tahun Ajaran</option>
                        @foreach ($daftarTahunAjaran as $tahunAjaran)
                            <option value="{{ $tahunAjaran->id }}" @selected(($filter['tahun_ajaran_id'] ?? null) === $tahunAjaran->id)>
                                {{ $tahunAjaran->kode }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Kelas/Rombel</span>
                    <select name="rombel_id" aria-label="Pilih kelas dan rombel"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">
                        <option value="">Semua Kelas</option>
                        @foreach ($daftarRombel as $rombel)
                            <option value="{{ $rombel->id }}" @selected(($filter['rombel_id'] ?? null) === $rombel->id)>
                                {{ $rombel->nama }}{{ $rombel->tahunAjaran ? ' · ' . $rombel->tahunAjaran->kode : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Status Pembayaran</span>
                    <select name="status" aria-label="Pilih status pembayaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" @selected(($filter['status'] ?? '') === 'belum_bayar')>Belum Dibayar</option>
                        <option value="menunggu" @selected(($filter['status'] ?? '') === 'menunggu')>Menunggu Verifikasi</option>
                        <option value="disetujui" @selected(($filter['status'] ?? '') === 'disetujui')>Disetujui / Lunas</option>
                        <option value="ditolak" @selected(($filter['status'] ?? '') === 'ditolak')>Ditolak</option>
                    </select>
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                <a href="{{ route('keuangan.pembayaran.index') }}" class="keuangan-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Reset Filter</span>
                </a>
                <button type="submit" class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                    </svg>
                    <span>Terapkan Filter</span>
                </button>
            </div>
        </form>

        <section id="daftar-pembayaran" aria-label="Daftar pembayaran siswa"
            class="scroll-mt-20 rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            @if ($daftarTagihan->isNotEmpty())
                <p class="keuangan-scroll-hint">Geser tabel untuk melihat status dan aksi.</p>
            @endif
            <div class="keuangan-payment-table-scroll" role="region" aria-label="Tabel pembayaran siswa"
                tabindex="0">
                <table class="keuangan-data-table min-w-full">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas/Rombel</th>
                            <th>Jenis Tagihan</th>
                            <th>Nominal</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarTagihan as $index => $tagihan)
                            @php
                                $siswa = $tagihan->siswa;
                                $rombelTagihan = $siswa?->rombel->firstWhere(
                                    'tahun_ajaran_id',
                                    $tagihan->tahun_ajaran_id,
                                );
                                $pembayaranAktif = $tagihan->pembayaranTerakhir;
                                $statusVerifikasi = $pembayaranAktif?->status_verifikasi?->value;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap">{{ $daftarTagihan->firstItem() + $index }}</td>
                                <td class="whitespace-nowrap">
                                    <strong style="color: #173b66; font-weight: 600;">{{ $siswa?->nama_lengkap ?? '—' }}</strong>
                                </td>
                                <td class="whitespace-nowrap">{{ $siswa?->nisn ?? '—' }}</td>
                                <td class="whitespace-nowrap">{{ $rombelTagihan?->nama ?? '—' }}</td>
                                <td class="whitespace-nowrap">
                                    <span class="font-medium" style="color: #173b66;">{{ $tagihan->jenisTagihan?->namaTampil() ?? '—' }}</span>
                                    @if ($tagihan->periode_bulan)
                                        <span class="block text-xs" style="color: #60758d;">{{ $tagihan->periode_bulan->locale('id')->translatedFormat('F Y') }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap font-semibold" style="color: #173b66;">Rp
                                    {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap">
                                    {{ $tagihan->jatuh_tempo?->format('d/m/Y') ?? '—' }}</td>
                                <td class="whitespace-nowrap">
                                    @if ($statusVerifikasi === 'disetujui')
                                        <span class="keuangan-badge is-green">Lunas / Disetujui</span>
                                    @elseif ($statusVerifikasi === 'menunggu')
                                        <span class="keuangan-badge is-amber">Menunggu Verifikasi</span>
                                    @elseif ($statusVerifikasi === 'ditolak')
                                        <span class="keuangan-badge is-red">Ditolak</span>
                                    @else
                                        <span class="keuangan-badge">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap">
                                    <div class="flex flex-row flex-wrap items-center justify-center gap-2">
                                        <a href="{{ route('keuangan.tagihan.show', ['tagihan' => $tagihan] + $parameterDaftar) }}"
                                            class="keuangan-table-btn">
                                            Detail
                                        </a>
                                        @if (in_array($statusVerifikasi, [null, 'ditolak'], true))
                                            <a href="{{ route('keuangan.pembayaran.pilih-metode', ['tagihan' => $tagihan->id] + $parameterDaftar) }}"
                                                class="keuangan-table-btn keuangan-table-btn--primary">Proses Pembayaran</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-10 text-center text-sm" style="color: #60758d;">
                                    <strong style="color: #173b66;">Belum ada data tagihan yang sesuai filter.</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="keuangan-table-footer">
                <span>
                    Menampilkan <strong>{{ $daftarTagihan->count() }}</strong> dari
                    <strong>{{ $daftarTagihan->total() }}</strong> tagihan
                </span>
                @if ($daftarTagihan->hasPages())
                    <div class="keuangan-pagination">{{ $daftarTagihan->links() }}</div>
                @endif
            </footer>
        </section>
    </section>
@endsection

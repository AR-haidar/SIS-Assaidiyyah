<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tagihan — SIS MI Assa'idiyyah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/siswa/siswa.css', 'resources/css/siswa/tagihan-spp.css', 'resources/js/app.js', 'resources/js/tagihan-siswa.js'])
</head>

<body class="siswa-page tagihan-page">
    @php
        $rombelAktif = $siswa->keanggotaanRombel->sortByDesc('id')->first()?->rombel;
        $kelas = $rombelAktif?->nama ?? '—';
        $statusAktif = $filter['status'] ?? '';
        $statusTagihan = [
            'belum' => 'Belum Dibayar',
            'menunggu' => 'Menunggu Verifikasi',
            'disetujui' => 'Lunas',
            'ditolak' => 'Ditolak',
        ];
        $rupiah = fn ($nominal) => 'Rp '.number_format((float) $nominal, fmod((float) $nominal, 1) ? 2 : 0, ',', '.');
        $tagihanDemo = app()->isLocal() && auth()->user()?->username === '0012345678'
            && $daftarTagihan->total() === 0 && (float) $ringkasan['total_kewajiban'] === 0.0
            && empty($filter['tahun_ajaran_id']) && empty($filter['jenis_tagihan_id']);

        $tagihanTampil = $tagihanDemo
            ? collect([
                ['id' => 'demo-april', 'periode' => 'April 2025', 'jenis' => 'Infaq Bulanan', 'nominal' => 150000, 'tempo' => '10 April 2025', 'status' => 'belum'],
                ['id' => 'demo-februari', 'periode' => 'Februari 2025', 'jenis' => 'Infaq Bulanan', 'nominal' => 150000, 'tempo' => '10 Februari 2025', 'status' => 'disetujui'],
            ])
            : $daftarTagihan->getCollection()->map(function ($tagihan) {
                $pembayaran = $tagihan->pembayaran->sortByDesc('id')->first();

                return [
                    'id' => (string) $tagihan->id,
                    'periode' => $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? $tagihan->tahunAjaran?->kode ?? '—',
                    'jenis' => $tagihan->jenisTagihan?->nama ?? '—',
                    'nominal' => $tagihan->nominal,
                    'tempo' => $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '—',
                    'status' => $pembayaran?->status_verifikasi?->value ?? 'belum',
                    'metode' => $pembayaran?->metodePembayaran?->label,
                    'tanggal' => $pembayaran?->tanggal_pembayaran?->locale('id')->translatedFormat('j F Y'),
                    'alasan' => $pembayaran?->alasan_penolakan,
                ];
            });

        if ($tagihanDemo && $statusAktif !== '') {
            $tagihanTampil = $tagihanTampil->where('status', $statusAktif);
        }

        $jumlahBelumLunas = $tagihanDemo ? 1 : $ringkasan['jumlah_belum_lunas'];
        $daftarUrl = route('siswa.tagihan.index', request()->only(['status', 'tahun_ajaran_id', 'jenis_tagihan_id', 'page']));
    @endphp

    {{-- TOPBAR --}}
    <header class="siswa-topbar sticky top-0 z-30 flex items-center justify-between gap-3 px-4 sm:px-6">
        <div class="topbar-left flex items-center gap-3 min-w-0">
            <button type="button" class="sidebar-toggle-btn shrink-0" id="sidebarToggle" aria-label="Buka atau tutup sidebar" aria-controls="siswaSidebar" aria-expanded="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>
            <a href="{{ url('/') }}" class="topbar-brand-wrap flex items-center gap-2.5 min-w-0">
                <div class="topbar-logo-slot shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                        <path d="M6 12v5c3 3 9 3 12 0v-5" />
                    </svg>
                </div>
                <div class="topbar-brand-text truncate">
                    <span class="topbar-school-name block truncate">MI Assaidiyyah</span>
                    <span class="topbar-system-name hidden sm:block truncate">Sistem Informasi Madrasah</span>
                </div>
            </a>
        </div>
        <div class="topbar-right flex items-center gap-2 sm:gap-3 shrink-0">
            <div class="topbar-semester-box hidden md:flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                    <path d="M6 12v5c3 3 9 3 12 0v-5" />
                </svg>
                <span>Tahun Ajaran</span>
                <span
                    class="semester-badge">{{ $daftarTahunAjaran->firstWhere('aktif', true)?->kode ?? 'Aktif' }}</span>
            </div>
            <div class="topbar-divider hidden md:block"></div>
            <div class="topbar-user-info hidden sm:flex flex-col text-right">
                <span class="topbar-user-role">Siswa</span>
                <span class="topbar-user-nip">NISN. {{ $siswa->nisn ?? '—' }}</span>
            </div>
            <div class="topbar-avatar-box shrink-0" title="{{ $siswa->nama_lengkap }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                </svg>
            </div>
        </div>
    </header>

    <div class="siswa-layout">

        {{-- SIDEBAR --}}
        <aside class="siswa-sidebar" id="siswaSidebar">
            <a href="{{ url('/') }}" class="sidebar-home-link" aria-label="Kembali ke beranda">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                    <path d="M20 12H9" />
                    <path d="M9 5H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4" />
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
            <nav class="sidebar-nav" aria-label="Navigasi siswa">
                <a href="{{ url('/siswa/dashboard') }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <rect x="14" y="14" width="7" height="7" rx="1" />
                    </svg>
                    Dashboard
                </a>
                <a href="{{ url('/siswa/data-diri') }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <circle cx="12" cy="11" r="2" />
                        <path d="M8.5 15a4 4 0 0 1 7 0" />
                    </svg>
                    Data Diri
                </a>
                <a href="{{ url('/siswa/absensi') }}" class="sidebar-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    Absensi
                </a>
                <a href="{{ route('siswa.tagihan.index') }}" class="sidebar-nav-item active" aria-current="page">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <line x1="2" y1="10" x2="22" y2="10" />
                    </svg>
                    Tagihan
                </a>
            </nav>
            <div class="sidebar-footer">
                <div class="sidebar-user-card">
                    <div class="sidebar-user-avatar shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="sidebar-user-name truncate">{{ $siswa->nama_lengkap }}</div>
                        <div class="sidebar-user-meta truncate">{{ $rombelAktif?->nama ?? 'Belum ada rombel' }} &bull;
                            {{ $siswa->nisn }}</div>
                    </div>
                    <x-sidebar-logout />
                </div>
            </div>
        </aside>

        <main class="siswa-main tagihan-main" data-tagihan>
            <section data-tagihan-page="daftar">
                <header class="tagihan-heading tagihan-heading-list">
                    <div class="min-w-0 flex-1">
                        <h1 tabindex="-1">Tagihan</h1>
                        <p>Informasi rekapitulasi tagihan siswa</p>
                    </div>
                </header>

                <div class="tagihan-card tagihan-profile">
                    <span class="tagihan-icon"><x-landing-icon name="person" :size="24" /></span>
                    <dl>
                        <div><dt>Siswa</dt><dd>{{ $siswa->nama_lengkap }}</dd></div>
                        <div><dt>Nomor Induk (NISN)</dt><dd>{{ $siswa->nisn ?? '—' }}</dd></div>
                        <div><dt>Kelas</dt><dd>{{ $kelas }}</dd></div>
                    </dl>
                </div>

                <div class="tagihan-totals">
                    <div class="tagihan-card">
                        <h2>Belum Dibayar</h2>
                        <strong>{{ $rupiah($tagihanDemo ? 150000 : $ringkasan['sisa_tunggakan']) }}</strong>
                        <p class="tagihan-unpaid">{{ $tagihanDemo ? '1 tagihan jatuh tempo 10 Apr 2025' : $jumlahBelumLunas.' tagihan belum lunas' }}</p>
                    </div>
                    <div class="tagihan-card">
                        <h2>Total Lunas</h2>
                        <strong>{{ $rupiah($tagihanDemo ? 150000 : $ringkasan['terbayar']) }}</strong>
                        <p>Pembayaran tercatat dan terverifikasi</p>
                    </div>
                </div>

                <section class="tagihan-card tagihan-list" id="daftar-tagihan" aria-labelledby="daftar-tagihan-title">
                    <header>
                        <div>
                            <h2 id="daftar-tagihan-title">Daftar Tagihan</h2>
                            <p>{{ $tagihanDemo ? 'Data contoh untuk mencoba alur pembayaran' : 'Menampilkan tagihan terbaru' }}</p>
                        </div>
                        <form method="GET" action="{{ route('siswa.tagihan.index') }}" data-tagihan-filter>
                            @foreach (['tahun_ajaran_id', 'jenis_tagihan_id'] as $kunci)
                                @if (!empty($filter[$kunci]))
                                    <input type="hidden" name="{{ $kunci }}" value="{{ $filter[$kunci] }}">
                                @endif
                            @endforeach
                            <select name="status" aria-label="Filter status pembayaran">
                                <option value="">Semua Status</option>
                                @foreach ($statusTagihan as $status => $label)
                                    <option value="{{ $status }}" @selected($statusAktif === $status)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <noscript><button class="tagihan-button" type="submit">Terapkan</button></noscript>
                        </form>
                    </header>
                    <div class="tagihan-table-scroll" tabindex="0" role="region" aria-label="Tabel tagihan siswa">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Periode Tagihan</th><th scope="col">Jenis Tagihan</th>
                                    <th scope="col">Nominal</th><th scope="col">Jatuh Tempo</th>
                                    <th scope="col">Status Pembayaran</th><th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tagihanTampil as $item)
                                    @php
                                        $item['rupiah'] = $rupiah($item['nominal']);
                                        $item['label'] = $statusTagihan[$item['status']];
                                        $bisaBayar = in_array($item['status'], ['belum', 'ditolak'], true);
                                    @endphp
                                    <tr data-tagihan-item="{{ json_encode($item, JSON_INVALID_UTF8_SUBSTITUTE) }}">
                                        <th scope="row">{{ $item['periode'] }}</th>
                                        <td data-label="Jenis">{{ $item['jenis'] }}</td>
                                        <td data-label="Nominal" class="tagihan-table-amount">{{ $item['rupiah'] }}</td>
                                        <td data-label="Jatuh Tempo">{{ $item['tempo'] }}</td>
                                        <td data-label="Status"><span class="tagihan-badge" data-status="{{ $item['status'] }}">{{ $item['label'] }}</span></td>
                                        <td><a href="#tagihan/{{ $item['id'] }}" class="tagihan-button {{ $bisaBayar ? 'tagihan-button-primary' : '' }}">{{ $bisaBayar ? 'Bayar' : 'Lihat Detail' }}</a></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="tagihan-empty">{{ $statusAktif ? 'Belum ada tagihan dengan status ini.' : 'Belum ada tagihan yang tercatat untuk akun siswa ini.' }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($daftarTagihan->hasPages())
                        <footer>{{ $daftarTagihan->links() }}</footer>
                    @elseif ($tagihanTampil->isNotEmpty())
                        <footer>
                            <nav class="tagihan-pagination" aria-label="Halaman tagihan">
                                <button type="button" disabled>Sebelumnya</button>
                                <span aria-current="page">1</span>
                                <button type="button" disabled>Berikutnya</button>
                            </nav>
                        </footer>
                    @endif
                </section>
            </section>

            @include('siswa.tagihan.detail')
            @include('siswa.tagihan.metode')
        </main>
    </div>
<x-page-feedback />
</body>
</html>

@extends('wali-kelas.layout')
@section('title', 'Keuangan & Tagihan Kelas')

@section('content')
    @php
        $daftarSiswa = $daftarSiswa ?? collect();
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $pegawai = $pegawai ?? auth()->user()?->pegawai;
        $rombelDiampu = $rombelDiampu ?? ($rombel ?? null);
        $rombelNama = $rombelDiampu?->nama ?? ($rombelLabel ?? '-');
        $taAktif = $daftarTahunAjaran->firstWhere('aktif', true);

        $statistik = $statistik ?? [];
        $totalSiswa = $statistik['total_siswa'] ?? ($isPaginator ? $daftarSiswa->total() : $daftarSiswa->count());
        $totalLunas = $statistik['lunas'] ?? 0;
        $totalMenunggak = $statistik['menunggak'] ?? 0;

        $keuanganUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.spp.index')
            ? route('wali_kelas.spp.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.keuangan.index')
                ? route('wali_kelas.keuangan.index')
                : url('/wali-kelas/keuangan-spp'));
    @endphp

    <section class="wali-section">
        <header class="wali-page-heading">
            <div>
                <h1>Data Siswa &amp; Status Pembayaran</h1>
                <p>Pemantauan seluruh tagihan siswa pada kelas yang menjadi tanggung
                    jawab{{ $rombelNama !== '-' ? ' (' . $rombelNama . ')' : '' }}.</p>
            </div>
            <span class="wali-ta-badge"><i></i>{{ $taAktif?->kode ?? ($tahunAjaranAktif ?? '2026/2027') }}</span>
        </header>

        <section id="wali-keuangan-stats" class="wali-kpi-grid wali-kpi-grid--3" aria-label="Ringkasan seluruh tagihan">
            <article class="wali-kpi-card">
                <span class="wali-kpi-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>TOTAL SISWA TERDATA</span>
                    <strong>{{ $totalSiswa }} <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>LUNAS / TERVERIFIKASI</span>
                    <strong>{{ $totalLunas }} <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </span>
                <div class="wali-kpi-meta">
                    <span>BEBAN TUNGGAKAN BERJALAN</span>
                    <strong>{{ $totalMenunggak }} <small>Siswa</small></strong>
                </div>
            </article>
        </section>

        <section class="wali-card" aria-label="Pencarian, filter, dan daftar status pembayaran siswa">
            <header class="wali-card-head">
                <div>
                    <h2>Daftar Status Pembayaran Siswa</h2>
                    <p class="wali-card-sub">Ketik nama atau NISN siswa untuk menyaring status tagihan secara otomatis.</p>
                </div>
            </header>

            <div class="wali-card-toolbar">
                <form method="GET" action="{{ $keuanganUrl }}" class="wali-filter-grid wali-filter-grid--3"
                    data-live-search-form data-live-target="#wali-keuangan-stats, #wali-keuangan-results"
                    aria-label="Pencarian dan filter pembayaran">
                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input id="financeSearch" name="q" type="search" value="{{ request('q') }}"
                            placeholder="Cari nama siswa atau NISN..." aria-label="Cari nama siswa atau NISN">
                    </label>

                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                        </svg>
                        <select id="paymentStatus" name="status" aria-label="Filter status pembayaran">
                            <option value="all" @selected(request('status', 'all') === 'all')>Semua Status Pembayaran</option>
                            <option value="verified" @selected(request('status') === 'verified')>Lunas</option>
                            <option value="pending" @selected(request('status') === 'pending')>Menunggu Verifikasi</option>
                            <option value="unpaid" @selected(request('status') === 'unpaid')>Belum Dibayar</option>
                        </select>
                    </label>

                    <label class="wali-input-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <select id="schoolYear" name="tahun_ajaran_id" aria-label="Filter tahun ajaran">
                            @forelse ($daftarTahunAjaran as $ta)
                                <option value="{{ $ta->id }}" @selected((string) request('tahun_ajaran_id', $taAktif?->id) === (string) $ta->id)>
                                    {{ $ta->kode }} {{ $ta->aktif ? '(Aktif)' : '' }}
                                </option>
                            @empty
                                <option value="">Tahun Ajaran Aktif</option>
                            @endforelse
                        </select>
                    </label>
                </form>
            </div>

            <div class="wali-cat-bar" aria-label="Kategori tagihan">
                <span class="wali-cat-label">Kategori Tagihan:</span>
                <div class="wali-cat-pills">
                    @forelse ($daftarJenisTagihan as $jenis)
                        <span>{{ $jenis->nama }}</span>
                    @empty
                        <span>SPP Bulanan</span>
                    @endforelse
                </div>
            </div>

            <div id="wali-keuangan-results">
                <div class="wali-table-wrap">
                    <table class="wali-table">
                        <thead>
                            <tr>
                                <th class="is-center" style="width:52px;">No</th>
                                <th>Nama Siswa</th>
                                <th>NISN</th>
                                <th class="is-center">Kelas</th>
                                <th>Total Tagihan</th>
                                <th class="is-center">Status Tagihan</th>
                                <th class="is-center" style="width:110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $i => $siswaItem)
                                @php
                                    $noUrut = $isPaginator ? $daftarSiswa->firstItem() + $i : $i + 1;
                                    $tagihanKoleksi = $siswaItem->tagihan ?? collect();
                                    $totalNominal = isset($siswaItem->total_nominal_tagihan)
                                        ? (float) $siswaItem->total_nominal_tagihan
                                        : (float) $tagihanKoleksi->sum('nominal');
                                    $totalTerbayar = isset($siswaItem->total_terbayar_tagihan)
                                        ? (float) $siswaItem->total_terbayar_tagihan
                                        : 0.0;
                                    $sisaTunggakan = isset($siswaItem->sisa_tunggakan_tagihan)
                                        ? (float) $siswaItem->sisa_tunggakan_tagihan
                                        : max(0.0, $totalNominal - $totalTerbayar);

                                    $kategoriStatus = $siswaItem->status_pembayaran_kategori ?? null;
                                    if ($kategoriStatus === null) {
                                        $adaMenunggu = $tagihanKoleksi->contains(
                                            fn($t) => $t->pembayaran?->contains(
                                                fn($p) => ($p->status_verifikasi?->value ??
                                                    (string) $p->status_verifikasi) ===
                                                    'menunggu',
                                            ),
                                        );
                                        $semuaLunas =
                                            $tagihanKoleksi->isNotEmpty() &&
                                            $tagihanKoleksi->every(
                                                fn($t) => $t->pembayaran?->contains(
                                                    fn($p) => in_array(
                                                        $p->status_verifikasi?->value ?? (string) $p->status_verifikasi,
                                                        ['disetujui', 'valid'],
                                                        true,
                                                    ),
                                                ),
                                            );
                                        $kategoriStatus = $semuaLunas ? 'verified' : ($adaMenunggu ? 'pending' : 'unpaid');
                                    }

                                    $rincianTagihan =
                                        $siswaItem->rincian_tagihan_json ??
                                        $tagihanKoleksi
                                            ->map(function ($t): array {
                                                $bayar = $t->pembayaran?->first();
                                                $verif = strtolower(
                                                    (string) ($bayar?->status_verifikasi?->value ??
                                                        ($bayar?->status_verifikasi ?? '')),
                                                );
                                                $lunas = in_array($verif, ['disetujui', 'valid', 'lunas'], true);
                                                $menunggu = in_array($verif, ['menunggu', 'menunggu_verifikasi'], true);
                                                return [
                                                    'jenis' => $t->jenisTagihan?->nama ?? 'Tagihan',
                                                    'periode' => $t->periode_bulan ?? '-',
                                                    'nominal' => (float) ($t->nominal ?? 0),
                                                    'jatuh_tempo' => $t->jatuh_tempo
                                                        ? \Illuminate\Support\Carbon::parse(
                                                            $t->jatuh_tempo,
                                                        )->locale('id')->translatedFormat('d M Y')
                                                        : '-',
                                                    'status_kode' => $lunas
                                                        ? 'verified'
                                                        : ($menunggu
                                                            ? 'pending'
                                                            : 'unpaid'),
                                                    'status_teks' => $lunas
                                                        ? 'Lunas'
                                                        : ($menunggu
                                                            ? 'Menunggu Verifikasi'
                                                            : 'Belum Lunas'),
                                                    'tanggal_bayar' => $bayar?->tanggal_bayar
                                                        ? \Illuminate\Support\Carbon::parse(
                                                            $bayar->tanggal_bayar,
                                                        )->locale('id')->translatedFormat('d M Y')
                                                        : '-',
                                                    'metode' => $bayar?->metodePembayaran?->nama ?? '-',
                                                    'alasan_penolakan' => $bayar?->keterangan ?? null,
                                                ];
                                            })
                                            ->values()
                                            ->all();
                                @endphp
                                <tr>
                                    <td class="is-center">{{ $noUrut }}</td>
                                    <td><strong>{{ $siswaItem->nama_lengkap }}</strong></td>
                                    <td>{{ $siswaItem->nisn ?? '-' }}</td>
                                    <td class="is-center">{{ $rombelNama }}</td>
                                    <td>Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
                                    <td class="is-center">
                                        @if ($kategoriStatus === 'verified')
                                            <span class="wali-pill is-lunas">Lunas</span>
                                        @elseif ($kategoriStatus === 'pending')
                                            <span class="wali-pill is-pending">Menunggu Verifikasi</span>
                                        @else
                                            <span class="wali-pill is-unpaid">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td class="is-center">
                                        <button type="button" class="wali-table-btn" data-buka-detail-keuangan
                                            data-nama="{{ $siswaItem->nama_lengkap }}"
                                            data-nisn="{{ $siswaItem->nisn ?? '-' }}" data-kelas="{{ $rombelNama }}"
                                            data-total="{{ $totalNominal }}" data-terbayar="{{ $totalTerbayar }}"
                                            data-sisa="{{ $sisaTunggakan }}" data-rincian='@json($rincianTagihan)'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                aria-hidden="true">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            <span>Detail</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="wali-empty-cell">
                                        <strong>Belum Ada Data Siswa Dimuat</strong>
                                        <p>Data siswa dan riwayat tagihan pada rombel binaan akan tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="wali-card-foot">
                    <span>
                        Menampilkan <strong>{{ $daftarSiswa->count() }}</strong> dari
                        <strong>{{ $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count() }}</strong> siswa
                    </span>
                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <div>{{ $daftarSiswa->withQueryString()->links() }}</div>
                    @endif
                </footer>
            </div>
        </section>
    </section>

    <div id="waliDetailKeuanganModal" class="wali-modal-backdrop" role="dialog" aria-modal="true"
        aria-labelledby="waliKeuModalNama">
        <div class="wali-modal-card wali-modal-card--wide">
            <div class="wali-modal-head wali-modal-head--tinted">
                <div class="wali-student-modal-identity">
                    <span id="waliKeuModalInisial" class="wali-student-avatar" aria-hidden="true">S</span>
                    <div>
                        <h3 id="waliKeuModalNama">Detail Tagihan Siswa</h3>
                        <div class="wali-student-modal-badges">
                            <span id="waliKeuModalKelas" class="wali-pill is-info">Kelas -</span>
                            <span id="waliKeuModalNisn" class="detail-modal__pill is-neutral">NISN: -</span>
                        </div>
                    </div>
                </div>
                <button type="button" id="waliKeuModalTutup" class="wali-modal-close" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                    <span>Tutup</span>
                </button>
            </div>
            <div class="wali-modal-body wali-student-modal-body">
                <section class="wali-detail-section">
                    <header class="wali-detail-section-head">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                        </svg>
                        <h4>Ringkasan Kewajiban Pembayaran</h4>
                    </header>
                    <div class="wali-keu-summary-grid wali-keu-summary-grid--padded">
                        <div class="wali-keu-summary-card">
                            <span>Total Kewajiban</span>
                            <strong id="waliKeuTotal">Rp 0</strong>
                        </div>
                        <div class="wali-keu-summary-card">
                            <span>Sudah Terverifikasi</span>
                            <strong id="waliKeuTerbayar" class="is-green">Rp 0</strong>
                        </div>
                        <div class="wali-keu-summary-card">
                            <span>Sisa Tunggakan</span>
                            <strong id="waliKeuSisa" class="is-amber">Rp 0</strong>
                        </div>
                    </div>
                </section>

                <section class="wali-detail-section">
                    <header class="wali-detail-section-head wali-detail-section-head--split">
                        <div class="wali-detail-section-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                            <h4>Rincian Item Tagihan</h4>
                        </div>
                        <div class="wali-keu-filter-tabs" id="waliKeuDetailFilterTabs" role="group"
                            aria-label="Filter rincian tagihan siswa">
                            <button type="button" class="wali-keu-filter-btn is-active" data-active="true"
                                aria-pressed="true" data-keu-filter="all">Semua</button>
                            <button type="button" class="wali-keu-filter-btn" data-active="false" aria-pressed="false"
                                data-keu-filter="verified">Lunas</button>
                            <button type="button" class="wali-keu-filter-btn" data-active="false" aria-pressed="false"
                                data-keu-filter="unpaid">Belum Lunas</button>
                        </div>
                    </header>

                    <div class="wali-table-wrap">
                        <table class="wali-table wali-table--compact">
                            <thead>
                                <tr>
                                    <th class="is-center" style="width:44px;">No</th>
                                    <th>Jenis Tagihan</th>
                                    <th>Periode</th>
                                    <th>Nominal</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status &amp; Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody id="waliKeuDetailBody">
                                <tr>
                                    <td colspan="6" class="wali-empty-cell">Tidak ada rincian tagihan.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('waliDetailKeuanganModal');
            const tutupBtn = document.getElementById('waliKeuModalTutup');
            const tbody = document.getElementById('waliKeuDetailBody');
            const filterBtns = Array.from(document.querySelectorAll('#waliKeuDetailFilterTabs [data-keu-filter]'));
            if (!modal || !tutupBtn || !tbody) return;

            let rincianAktif = [];
            let filterAktif = 'all';

            const formatRupiah = (angka) => {
                const n = Number(angka || 0);
                return 'Rp ' + n.toLocaleString('id-ID', { maximumFractionDigits: 0 });
            };

            const escapeHtml = (str) => String(str ?? '-')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');

            const cocokFilter = (item, filter) => {
                const kode = String(item?.status_kode || 'unpaid').toLowerCase();
                if (filter === 'all') return true;
                if (filter === 'verified') return kode === 'verified';
                if (filter === 'unpaid') return kode !== 'verified';
                return true;
            };

            const setTombolFilterAktif = (filter) => {
                filterAktif = filter;
                filterBtns.forEach((btn) => {
                    const aktif = btn.getAttribute('data-keu-filter') === filter;
                    btn.classList.toggle('is-active', aktif);
                    btn.setAttribute('data-active', aktif ? 'true' : 'false');
                    btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
                });
            };

            const renderRincian = () => {
                if (!Array.isArray(rincianAktif) || rincianAktif.length === 0) {
                    tbody.innerHTML =
                        '<tr><td colspan="6" class="wali-empty-cell">Belum ada tagihan yang diterbitkan untuk siswa ini pada tahun ajaran terpilih.</td></tr>';
                    return;
                }

                const hasilFilter = rincianAktif.filter((item) => cocokFilter(item, filterAktif));
                if (hasilFilter.length === 0) {
                    const labelKosong = filterAktif === 'verified' ?
                        'Tidak ada item tagihan yang berstatus Lunas untuk siswa ini.' :
                        'Tidak ada item tagihan yang berstatus Belum Lunas untuk siswa ini.';
                    tbody.innerHTML = '<tr><td colspan="6" class="wali-empty-cell">' + labelKosong + '</td></tr>';
                    return;
                }

                tbody.innerHTML = hasilFilter.map((item, idx) => {
                    let pillClass = 'is-unpaid';
                    if (item.status_kode === 'verified') {
                        pillClass = 'is-lunas';
                    } else if (item.status_kode === 'pending') {
                        pillClass = 'is-pending';
                    }

                    const infoBayar = (item.tanggal_bayar && item.tanggal_bayar !== '-') ?
                        '<div class="wali-keu-note">Tgl: ' + escapeHtml(item.tanggal_bayar) +
                        (item.metode && item.metode !== '-' ? ' (' + escapeHtml(item.metode) + ')' : '') + '</div>' :
                        '';

                    const infoTolak = item.alasan_penolakan ?
                        '<div class="wali-keu-note is-err">Catatan: ' + escapeHtml(item.alasan_penolakan) + '</div>' :
                        '';

                    return '<tr>' +
                        '<td class="is-center">' + (idx + 1) + '</td>' +
                        '<td><strong>' + escapeHtml(item.jenis) + '</strong></td>' +
                        '<td>' + escapeHtml(item.periode) + '</td>' +
                        '<td>' + formatRupiah(item.nominal) + '</td>' +
                        '<td>' + escapeHtml(item.jatuh_tempo) + '</td>' +
                        '<td>' +
                        '<span class="wali-pill ' + pillClass + '">' + escapeHtml(item.status_teks) + '</span>' +
                        infoBayar + infoTolak +
                        '</td>' +
                        '</tr>';
                }).join('');
            };

            const tutupModal = () => modal.classList.remove('is-open');

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    setTombolFilterAktif(btn.getAttribute('data-keu-filter') || 'all');
                    renderRincian();
                });
            });

            document.addEventListener('click', (event) => {
                const btn = event.target instanceof Element
                    ? event.target.closest('[data-buka-detail-keuangan]')
                    : null;
                if (!btn) return;

                const nama = btn.getAttribute('data-nama') || 'Siswa';
                const nisn = btn.getAttribute('data-nisn') || '-';
                const kelas = btn.getAttribute('data-kelas') || '-';
                const total = btn.getAttribute('data-total') || 0;
                const terbayar = btn.getAttribute('data-terbayar') || 0;
                const sisa = btn.getAttribute('data-sisa') || 0;

                try {
                    rincianAktif = JSON.parse(btn.getAttribute('data-rincian') || '[]');
                } catch (e) {
                    rincianAktif = [];
                }

                const parts = nama.trim().split(/\s+/).filter(Boolean);
                const inisial = ((parts[0]?.[0] || 'S') + (parts[1]?.[0] || '')).toUpperCase();

                document.getElementById('waliKeuModalNama').textContent = nama;
                const inisialEl = document.getElementById('waliKeuModalInisial');
                if (inisialEl) inisialEl.textContent = inisial;
                const kelasEl = document.getElementById('waliKeuModalKelas');
                if (kelasEl) kelasEl.textContent = kelas.startsWith('Kelas') ? kelas : 'Kelas ' + kelas;
                const nisnEl = document.getElementById('waliKeuModalNisn');
                if (nisnEl) nisnEl.textContent = 'NISN: ' + nisn;
                document.getElementById('waliKeuTotal').textContent = formatRupiah(total);
                document.getElementById('waliKeuTerbayar').textContent = formatRupiah(terbayar);
                document.getElementById('waliKeuSisa').textContent = formatRupiah(sisa);

                setTombolFilterAktif('all');
                renderRincian();
                modal.classList.add('is-open');
            });

            tutupBtn.addEventListener('click', tutupModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) tutupModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) tutupModal();
            });
        })();
    </script>
@endsection

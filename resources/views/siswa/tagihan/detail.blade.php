@extends('siswa.layout')

@section('title', $bolehBayar ? 'Pembayaran Tagihan' : 'Detail Tagihan')
@section('main-class', 'tagihan-main')

@push('styles')
    @vite('resources/css/siswa/tagihan-spp.css')
@endpush

@section('content')
    @php
        $status = $pembayaran?->status_verifikasi?->value ?? 'belum';
        $statusLabel = match ($status) {
            'disetujui' => 'Lunas',
            'menunggu' => 'Menunggu Verifikasi',
            'ditolak' => 'Ditolak',
            default => 'Belum Dibayar',
        };
        $keterangan = match ($status) {
            'disetujui' => 'Rincian tagihan dan pembayaran yang telah terverifikasi lunas.',
            'menunggu' => 'Pengajuan pembayaran sedang menunggu verifikasi dari bagian keuangan.',
            'ditolak' => 'Periksa alasan penolakan sebelum mengajukan kembali pembayaran.',
            default => 'Periksa rincian tagihan dan pilih metode pembayaran yang tersedia.',
        };
        $metodeTerpilih =
            $opsiMetodePembayaran->firstWhere('kode', request()->query('metode'))?->kode ??
            $opsiMetodePembayaran->first()?->kode;
    @endphp

    <section class="tagihan-detail" aria-labelledby="judul-tagihan">
        <div class="siswa-page-back">
            <a href="{{ $daftarUrl }}" class="siswa-back-link" aria-label="Kembali ke Daftar Tagihan">
                <x-landing-icon name="arrow-left" :size="15" />
                <span>Kembali ke Daftar Tagihan</span>
            </a>
        </div>

        <header class="tagihan-heading">
            <div>
                <h1 id="judul-tagihan">{{ $bolehBayar ? 'Pembayaran Tagihan' : 'Detail Tagihan' }}</h1>
                <p>{{ $keterangan }}</p>
            </div>
        </header>

        @if (session('status'))
            <p class="tagihan-alert" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <div class="tagihan-alert is-error" role="alert">
                <strong>Periksa kembali data pembayaran.</strong>
                <ul>
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="tagihan-card tagihan-panel" aria-labelledby="ringkasan-tagihan">
            <header class="tagihan-panel-header tagihan-detail-status">
                <h2 id="ringkasan-tagihan" class="sr-only">Ringkasan Tagihan</h2>
                <span class="tagihan-badge" data-status="{{ $status }}">
                    @if ($status === 'disetujui')
                        <x-tagihan-icon name="check" :size="14" />
                    @endif
                    {{ $statusLabel }}
                </span>
            </header>
            <dl class="tagihan-detail-grid">
                <div>
                    <dt>Nama Siswa</dt>
                    <dd>{{ $siswa->nama_lengkap }}</dd>
                </div>
                <div>
                    <dt>Kelas</dt>
                    <dd>{{ $kelas ?? '–' }}</dd>
                </div>
                <div>
                    <dt>Jenis Tagihan</dt>
                    <dd>{{ $tagihan->jenisTagihan?->namaTampil() ?? '–' }}</dd>
                </div>
                <div>
                    <dt>Periode Tagihan</dt>
                    <dd>{{ $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? ($tagihan->tahunAjaran?->kode ?? '–') }}
                    </dd>
                </div>
                <div>
                    <dt>Jatuh Tempo</dt>
                    <dd>{{ $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '–' }}</dd>
                </div>
                <div>
                    <dt>Nominal Tagihan</dt>
                    <dd class="tagihan-highlight">Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </section>

        @if ($pembayaran)
            <section class="tagihan-card tagihan-panel tagihan-detail-payment" aria-labelledby="rincian-pembayaran">
                <header class="tagihan-panel-header">
                    <h2 id="rincian-pembayaran">Rincian Pembayaran &amp; Verifikasi</h2>
                </header>
                <dl class="tagihan-detail-grid">
                    <div>
                        <dt>Metode Pembayaran</dt>
                        <dd>{{ $pembayaran->metodePembayaran?->label ?? '–' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal Pembayaran</dt>
                        <dd>{{ $pembayaran->tanggal_pembayaran?->locale('id')->translatedFormat('j F Y') ?? '–' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal Verifikasi</dt>
                        <dd>{{ $pembayaran->diverifikasi_pada?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y H:i') ? $pembayaran->diverifikasi_pada->timezone('Asia/Jakarta')->locale('id')->translatedFormat('j F Y H:i') . ' WIB' : '–' }}</dd>
                    </div>
                    @if ($status === 'ditolak' && $pembayaran->alasan_penolakan)
                        <div class="tagihan-field-wide">
                            <dt>Alasan Penolakan</dt>
                            <dd>{{ $pembayaran->alasan_penolakan }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($status === 'disetujui')
                    <div class="tagihan-detail-proof" style="margin-top: 12px;">
                        <a href="{{ route('siswa.tagihan.kwitansi', $tagihan) }}" target="_blank" rel="noopener"
                            class="tagihan-button tagihan-button-primary">
                            <x-landing-icon name="document" :size="16" /> Unduh Kwitansi Resmi (PDF)
                        </a>
                    </div>
                @endif

                @if ($bukti)
                    <div class="tagihan-detail-proof">
                        <h3>File Bukti Pembayaran</h3>
                        @if ($buktiTersedia)
                            @php
                                $ukuranBukti =
                                    $bukti->ukuran_byte >= 1024 ** 2
                                        ? number_format($bukti->ukuran_byte / 1024 ** 2, 1, ',', '.') . ' MB'
                                        : number_format($bukti->ukuran_byte / 1024, 1, ',', '.') . ' KB';
                            @endphp
                            <div class="tagihan-detail-file">
                                <span class="tagihan-icon"><x-landing-icon name="document" :size="18" /></span>
                                <div>
                                    <strong>{{ $bukti->nama_asli }}</strong>
                                    <small>{{ $ukuranBukti }}</small>
                                </div>
                                <a href="{{ route('siswa.tagihan.bukti', [$tagihan, $pembayaran]) }}"
                                    class="tagihan-button" target="_blank" rel="noopener">Lihat Bukti</a>
                            </div>
                        @else
                            <p class="tagihan-muted">File bukti pembayaran tidak tersedia.</p>
                        @endif
                    </div>
                @endif
            </section>
        @endif

        @if ($bolehBayar && $opsiMetodePembayaran->isNotEmpty())
            <form method="GET" action="{{ route('siswa.tagihan.pembayaran', $tagihan) }}">
                @foreach ($filterDaftar as $namaFilter => $nilaiFilter)
                    <input type="hidden" name="{{ $namaFilter }}" value="{{ $nilaiFilter }}">
                @endforeach

                <fieldset class="tagihan-methods">
                    <legend>Pilih Metode Pembayaran</legend>
                    <div class="tagihan-method-grid">
                        @foreach ($opsiMetodePembayaran as $metode)
                            <label class="tagihan-method">
                                <input type="radio" name="metode" value="{{ $metode->kode }}"
                                    @checked($metodeTerpilih === $metode->kode) required>
                                <span class="tagihan-icon">
                                    @if ($metode->kode === 'transfer_bank')
                                        <x-landing-icon name="building" />
                                    @else
                                        <x-tagihan-icon name="qris" />
                                    @endif
                                </span>
                                <strong>{{ $metode->label }}</strong>
                                @if ($metode->kode === 'transfer_bank')
                                    <span>Transfer ke rekening resmi yang diberikan sekolah.</span>
                                @else
                                    <span>Pindai kode QRIS resmi yang diberikan sekolah.</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                @if ($opsiMetodePembayaran->contains('kode', 'transfer_bank'))
                    <section class="tagihan-card tagihan-panel" aria-labelledby="rekening-transfer-sekolah">
                        <header class="tagihan-panel-header">
                            <h2 id="rekening-transfer-sekolah"><x-landing-icon name="building" /> Rekening Transfer Sekolah
                            </h2>
                        </header>
                        @if (
                            $pengaturanKeuangan?->bank_nama &&
                                $pengaturanKeuangan?->bank_nomor_rekening &&
                                $pengaturanKeuangan?->bank_pemilik_rekening)
                            <dl class="tagihan-detail-grid">
                                <div>
                                    <dt>Nama Bank</dt>
                                    <dd>{{ $pengaturanKeuangan->bank_nama }}</dd>
                                </div>
                                <div>
                                    <dt>Nomor Rekening</dt>
                                    <dd>{{ $pengaturanKeuangan->bank_nomor_rekening }}</dd>
                                </div>
                                <div>
                                    <dt>Nama Pemilik Rekening</dt>
                                    <dd>{{ $pengaturanKeuangan->bank_pemilik_rekening }}</dd>
                                </div>
                            </dl>
                        @else
                            <p class="tagihan-muted">Informasi rekening resmi belum tersedia. Silakan hubungi bagian
                                keuangan sekolah.</p>
                        @endif
                    </section>
                @endif

                <footer class="tagihan-actions">
                    <button type="submit" class="tagihan-button tagihan-button-primary">
                        Lanjutkan ke Pembayaran <x-landing-icon name="arrow" :size="16" />
                    </button>
                </footer>
            </form>
        @elseif ($bolehBayar)
            <p class="tagihan-confirmation">Metode pembayaran belum tersedia. Hubungi bagian keuangan sekolah.</p>
        @endif
    </section>
@endsection

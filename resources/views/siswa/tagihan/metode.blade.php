@extends('siswa.layout')

@php
    $transfer = $metode->kode === 'transfer_bank';
    $judul = $transfer ? 'Detail Transfer Bank' : 'Detail QRIS Pembayaran';
    $periode = $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? $tagihan->tahunAjaran?->kode ?? '–';
    $jenis = $tagihan->jenisTagihan?->namaTampil() ?? 'Tagihan';
    $nominal = (float) $tagihan->nominal;
    $rupiah = 'Rp '.number_format($nominal, $nominal === floor($nominal) ? 0 : 2, ',', '.');
    $nominalSalin = $nominal === floor($nominal) ? (string) (int) $nominal : $tagihan->nominal;
@endphp

@section('title', $judul)
@section('main-class', 'tagihan-main')

@push('styles')
    @vite('resources/css/siswa/tagihan-spp.css')
@endpush

@push('scripts')
    @vite('resources/js/tagihan-siswa.js')
@endpush

@section('content')
    <section class="tagihan-detail" aria-labelledby="judul-pembayaran">
        <div class="siswa-page-back">
            <a href="{{ $kembaliUrl }}" class="siswa-back-link" aria-label="Kembali ke Pemilihan Metode Pembayaran">
                <x-landing-icon name="arrow-left" :size="15" />
                <span>Kembali ke Pemilihan Metode Pembayaran</span>
            </a>
        </div>

        <header class="tagihan-heading">
            <div>
                <h1 id="judul-pembayaran">{{ $judul }}</h1>
                <p>{{ $transfer
                    ? 'Selesaikan pembayaran tagihan melalui transfer bank dan unggah bukti transaksi Anda.'
                    : 'Pindai kode QRIS resmi sekolah dan unggah bukti transaksi untuk verifikasi tagihan.' }}</p>
            </div>
        </header>

        @if (session('status'))
            <p class="tagihan-alert" role="status">{{ session('status') }}</p>
        @endif

        <x-form-errors />

        <form method="POST" action="{{ $konfirmasiUrl }}" enctype="multipart/form-data"
            class="tagihan-payment {{ $transfer ? 'tagihan-payment-transfer' : 'tagihan-payment-qris' }}"
            data-proof-form data-confirm-dialog="konfirmasi-bukti-siswa">
            @csrf
            <input type="hidden" name="nominal" value="{{ $tagihan->nominal }}">
            <input type="hidden" name="metode_pembayaran_id" value="{{ $metode->id }}">

            <div class="tagihan-payment-columns">
                <div class="tagihan-column">
                    @if ($transfer)
                        <section class="tagihan-card tagihan-panel" aria-labelledby="rekening-sekolah">
                            <header class="tagihan-panel-header">
                                <span class="tagihan-icon"><x-landing-icon name="building" /></span>
                                <div>
                                    <h2 id="rekening-sekolah">Informasi Rekening Sekolah</h2>
                                    <p>Tujuan transfer resmi madrasah</p>
                                </div>
                            </header>

                            <dl class="tagihan-bank">
                                <div>
                                    <dt>Nama Bank</dt>
                                    <dd>{{ $rekening['bank'] ?: 'Belum tersedia' }}</dd>
                                </div>
                                <div class="tagihan-bank-account">
                                    <dt>Nomor Rekening</dt>
                                    <dd>
                                        <strong>{{ $rekening['nomor'] ?: 'Belum tersedia' }}</strong>
                                        <button type="button" class="tagihan-button" data-copy-value="{{ preg_replace('/\s+/', '', (string) $rekening['nomor']) }}"
                                            data-copy-message="Nomor rekening disalin." @disabled(blank($rekening['nomor']))>
                                            <x-tagihan-icon name="copy" :size="16" /> Salin Nomor Rekening
                                        </button>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Nama Pemilik Rekening</dt>
                                    <dd>{{ $rekening['pemilik'] ?: 'Belum tersedia' }}</dd>
                                </div>
                            </dl>

                            <div class="tagihan-bank-amount">
                                <div><p>Nominal yang Harus Dibayar</p><strong>{{ $rupiah }}</strong></div>
                                <button type="button" class="tagihan-button" data-copy-value="{{ $nominalSalin }}" data-copy-message="Nominal disalin.">
                                    <x-tagihan-icon name="copy" :size="16" /> Salin Nominal
                                </button>
                            </div>
                            <p class="tagihan-muted" data-copy-feedback role="status"></p>
                            <input type="text" data-copy-fallback aria-label="Teks yang bisa disalin" readonly hidden>
                        </section>

                        <section class="tagihan-card tagihan-panel" aria-labelledby="instruksi-transfer">
                            <header class="tagihan-panel-header">
                                <span class="tagihan-icon"><x-tagihan-icon name="info" /></span>
                                <div>
                                    <h2 id="instruksi-transfer">Instruksi Transfer</h2>
                                    <p>Ikuti langkah berikut untuk menyelesaikan pembayaran</p>
                                </div>
                            </header>
                            <ol class="tagihan-steps">
                                <li>Buka <strong>mobile banking</strong>, internet banking, atau ATM, lalu pilih menu transfer.</li>
                                <li>
                                    @if (filled($rekening['bank']) && filled($rekening['nomor']) && filled($rekening['pemilik']))
                                        Transfer ke <strong>{{ $rekening['bank'] }}</strong> dengan nomor <strong>{{ $rekening['nomor'] }}</strong> atas nama <strong>{{ $rekening['pemilik'] }}</strong>.
                                    @else
                                        Minta informasi rekening resmi kepada Tata Usaha madrasah.
                                    @endif
                                </li>
                                <li>Masukkan nominal <strong>{{ $rupiah }}</strong> sesuai tagihan.</li>
                                <li>Simpan struk atau tangkapan layar, lalu unggah di bagian <strong>Unggah Bukti Transfer</strong>.</li>
                            </ol>
                        </section>
                    @else
                        <section class="tagihan-card tagihan-panel" aria-label="Rincian tagihan QRIS">
                            <dl class="tagihan-qris-summary">
                                <div><dt>Nama Penerima</dt><dd>{{ $qris['penerima'] ?: "MI Assa’idiyyah Cipanas" }}</dd></div>
                                <div><dt>Nominal Tagihan</dt><dd class="tagihan-qris-amount">{{ $rupiah }}</dd></div>
                                <div><dt>Keterangan Tagihan</dt><dd>{{ $jenis }} — {{ $periode }}</dd></div>
                            </dl>
                        </section>

                        <section class="tagihan-card tagihan-panel" aria-labelledby="kode-qris">
                            <header class="tagihan-qris-header">
                                <h2 id="kode-qris">Kode QRIS Resmi</h2>
                                <span class="tagihan-muted">QRIS Statis Sekolah</span>
                            </header>
                            @if (filled($qris['gambar']))
                                <div class="tagihan-code tagihan-code-image">
                                    <img src="{{ $qris['gambar'] }}" alt="Kode QRIS resmi sekolah">
                                </div>
                                <p class="tagihan-code-caption">Pastikan nama penerima sesuai dengan informasi yang tercantum sebelum membayar.</p>
                            @else
                                <div class="tagihan-code">
                                    <x-tagihan-icon name="qris" :size="34" />
                                    <strong>Foto QRIS Sekolah</strong>
                                    <p>Gambar QRIS resmi belum tersedia.</p>
                                </div>
                                <p class="tagihan-code-caption">Hubungi Tata Usaha untuk mendapatkan kode QRIS resmi madrasah.</p>
                            @endif
                        </section>
                    @endif
                </div>

                <div class="tagihan-column">
                    @if ($transfer)
                        <section class="tagihan-card tagihan-panel" aria-labelledby="ringkasan-transfer">
                            <header class="tagihan-panel-header"><h2 id="ringkasan-transfer">Ringkasan Tagihan</h2></header>
                            <dl class="tagihan-recap">
                                <div><dt>Nama Siswa</dt><dd>{{ $siswa->nama_lengkap }}</dd></div>
                                <div><dt>Jenis Tagihan</dt><dd>{{ $jenis }}</dd></div>
                                <div><dt>Periode Tagihan</dt><dd>{{ $periode }}</dd></div>
                                <div><dt>Total Tagihan</dt><dd>{{ $rupiah }}</dd></div>
                            </dl>
                        </section>
                    @else
                        <section class="tagihan-card tagihan-panel" aria-labelledby="instruksi-qris">
                            <header class="tagihan-panel-header">
                                <h2 id="instruksi-qris"><x-tagihan-icon name="info" /> Instruksi Pemindaian</h2>
                            </header>
                            <ol class="tagihan-steps">
                                <li>Buka aplikasi mobile banking atau dompet digital.</li>
                                <li>Pilih menu <strong>Scan / Bayar QRIS</strong>.</li>
                                <li>Arahkan kamera ke kode QRIS resmi madrasah.</li>
                                <li>Masukkan nominal tepat sebesar <strong>{{ $rupiah }}</strong>.</li>
                                <li>Simpan tangkapan layar bukti transaksi untuk diunggah.</li>
                            </ol>
                        </section>
                    @endif

                    <section class="tagihan-card tagihan-panel tagihan-proof-panel" aria-labelledby="unggah-bukti">
                        <header class="tagihan-panel-header">
                            <span class="tagihan-icon"><x-perpustakaan.icon name="file-up" :size="20" /></span>
                            <div>
                                <h2 id="unggah-bukti">{{ $transfer ? 'Unggah Bukti Transfer' : 'Unggah Bukti Transaksi QRIS' }}</h2>
                                <p>{{ $transfer ? 'Format JPG, PNG, atau PDF' : 'Format JPG, PNG, atau WEBP' }} (maks. 5 MB)</p>
                            </div>
                        </header>
                        @include('siswa.tagihan.bukti', [
                            'accept' => $transfer ? '.jpg,.jpeg,.png,.pdf' : '.jpg,.jpeg,.png,.webp',
                            'petunjuk' => $transfer ? 'Pilih gambar atau PDF bukti transfer' : 'Pilih gambar bukti transaksi QRIS',
                        ])
                        @unless ($transfer)
                            @include('siswa.tagihan.tindakan')
                        @endunless
                    </section>
                </div>
            </div>
            @if ($transfer)
                @include('siswa.tagihan.tindakan')
            @endif
        </form>
    </section>

    @push('dialogs')
        <x-confirmation-dialog
            id="konfirmasi-bukti-siswa"
            class="confirmation-dialog--compact"
            title="Kirim konfirmasi pembayaran?"
            message="Bukti transaksi akan diteruskan ke bagian keuangan untuk diverifikasi."
            confirm-label="Kirim Konfirmasi"
        />
    @endpush
@endsection

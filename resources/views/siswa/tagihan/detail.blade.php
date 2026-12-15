@extends('siswa.layout')

@section('title', $bolehBayar ? 'Pembayaran Tagihan' : 'Detail Tagihan')
@section('main-class', 'tagihan-main')
@section('back-url', $daftarUrl)
@section('back-label', 'Kembali ke Tagihan')

@push('styles')
    @vite('resources/css/siswa/tagihan-spp.css')
@endpush

@section('content')
    @php
        $pembayaran = $tagihan->pembayaranTerakhir;
        $status = $pembayaran?->status_verifikasi?->value ?? 'belum';
        $statusLabel = match ($status) {
            'disetujui' => 'Lunas',
            'menunggu' => 'Menunggu Verifikasi',
            'ditolak' => 'Ditolak',
            default => 'Belum Dibayar',
        };
        $metodeTerpilih = old('metode_pembayaran_id', $opsiMetodePembayaran->first()?->id);
    @endphp

    <section aria-labelledby="judul-tagihan">
        <header class="tagihan-heading">
            <div>
                <h1 id="judul-tagihan">{{ $bolehBayar ? 'Pembayaran Tagihan' : 'Detail Tagihan' }}</h1>
                <p>{{ $bolehBayar
                    ? 'Periksa rincian tagihan dan pilih metode pembayaran yang tersedia.'
                    : 'Periksa rincian tagihan dan status pembayarannya.' }}</p>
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
            <header class="tagihan-panel-header">
                <h2 id="ringkasan-tagihan"><x-tagihan-icon name="receipt" /> Ringkasan Tagihan</h2>
                <span class="tagihan-badge" data-status="{{ $status }}">{{ $statusLabel }}</span>
            </header>
            <dl class="tagihan-detail-grid">
                <div><dt>Nama Siswa</dt><dd>{{ $siswa->nama_lengkap }}</dd></div>
                <div><dt>NISN</dt><dd>{{ $siswa->nisn ?? '–' }}</dd></div>
                <div><dt>Kelas</dt><dd>{{ $kelas ?? '–' }}</dd></div>
                <div><dt>Jenis Tagihan</dt><dd>{{ $tagihan->jenisTagihan?->nama ?? '–' }}</dd></div>
                <div>
                    <dt>Periode</dt>
                    <dd>{{ $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? $tagihan->tahunAjaran?->kode ?? '–' }}</dd>
                </div>
                <div>
                    <dt>Tanggal Jatuh Tempo</dt>
                    <dd>{{ $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '–' }}</dd>
                </div>
                <div>
                    <dt>Nominal Tagihan</dt>
                    <dd class="tagihan-highlight">Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</dd>
                </div>
                <div><dt>Status Pembayaran</dt><dd>{{ $statusLabel }}</dd></div>
                @if ($pembayaran?->metodePembayaran)
                    <div><dt>Metode Pembayaran</dt><dd>{{ $pembayaran->metodePembayaran->label }}</dd></div>
                @endif
                @if ($pembayaran?->tanggal_pembayaran)
                    <div>
                        <dt>Tanggal Pembayaran</dt>
                        <dd>{{ $pembayaran->tanggal_pembayaran->locale('id')->translatedFormat('j F Y') }}</dd>
                    </div>
                @endif
                @if ($status === 'ditolak' && $pembayaran->alasan_penolakan)
                    <div class="tagihan-field-wide">
                        <dt>Alasan Penolakan</dt><dd>{{ $pembayaran->alasan_penolakan }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        @if ($bolehBayar && $opsiMetodePembayaran->isNotEmpty())
            <form method="POST" action="{{ route('siswa.tagihan.ajukan-pembayaran', $tagihan) }}"
                enctype="multipart/form-data" data-confirm-dialog="konfirmasi-bukti-siswa">
                @csrf
                <input type="hidden" name="nominal" value="{{ $tagihan->nominal }}">

                <fieldset class="tagihan-methods">
                    <legend>Pilih Metode Pembayaran</legend>
                    <div class="tagihan-method-grid">
                        @foreach ($opsiMetodePembayaran as $metode)
                            <label class="tagihan-method">
                                <input type="radio" name="metode_pembayaran_id" value="{{ $metode->id }}"
                                    @checked($metodeTerpilih == $metode->id) required>
                                <span class="tagihan-icon">
                                    @if ($metode->kode === 'transfer_bank')
                                        <x-landing-icon name="building" />
                                    @elseif ($metode->kode === 'tunai')
                                        <x-tagihan-icon name="cash" />
                                    @elseif ($metode->kode === 'qris')
                                        <x-tagihan-icon name="qris" />
                                    @else
                                        <x-tagihan-icon name="receipt" />
                                    @endif
                                </span>
                                <strong>{{ $metode->label }}</strong>
                                @if ($metode->kode === 'transfer_bank')
                                    <span>Transfer ke rekening resmi yang diberikan sekolah.</span>
                                @elseif ($metode->kode === 'tunai')
                                    <span>Bayar langsung di Tata Usaha dan simpan kuitansinya.</span>
                                @elseif ($metode->kode === 'qris')
                                    <span>Pindai kode QRIS resmi yang diberikan sekolah.</span>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                @if ($opsiMetodePembayaran->contains('kode', 'transfer_bank'))
                    <section class="tagihan-card tagihan-panel" aria-labelledby="rekening-transfer-sekolah">
                        <header class="tagihan-panel-header">
                            <h2 id="rekening-transfer-sekolah"><x-landing-icon name="building" /> Rekening Transfer Sekolah</h2>
                        </header>
                        @if ($pengaturanKeuangan?->bank_nama && $pengaturanKeuangan?->bank_nomor_rekening && $pengaturanKeuangan?->bank_pemilik_rekening)
                            <dl class="tagihan-detail-grid">
                                <div><dt>Nama Bank</dt><dd>{{ $pengaturanKeuangan->bank_nama }}</dd></div>
                                <div><dt>Nomor Rekening</dt><dd>{{ $pengaturanKeuangan->bank_nomor_rekening }}</dd></div>
                                <div><dt>Nama Pemilik Rekening</dt><dd>{{ $pengaturanKeuangan->bank_pemilik_rekening }}</dd></div>
                            </dl>
                        @else
                            <p class="tagihan-muted">Informasi rekening resmi belum tersedia. Silakan hubungi bagian keuangan sekolah.</p>
                        @endif
                    </section>
                @endif

                <section class="tagihan-card tagihan-panel tagihan-confirmation" aria-labelledby="bukti-pembayaran">
                    <h2 id="bukti-pembayaran">Unggah Bukti Pembayaran</h2>
                    <div class="tagihan-upload-controls">
                        <input id="bukti_berkas" class="sr-only" type="file" name="bukti_berkas"
                            accept=".jpg,.jpeg,.png,.webp,.pdf" required
                            aria-describedby="format-bukti pesan-bukti"
                            data-file-max-bytes="{{ 50 * 1024 * 1024 }}"
                            data-file-type-message="Pilih bukti pembayaran berformat JPG, PNG, WEBP, atau PDF."
                            data-validation-error="pesan-bukti" data-file-selection="nama-bukti"
                            data-required-message="Pilih bukti pembayaran terlebih dahulu.">
                        <label for="bukti_berkas" class="tagihan-button">
                            <x-perpustakaan.icon name="file-up" :size="18" /> Pilih Bukti Pembayaran
                        </label>
                        <span id="nama-bukti" class="tagihan-upload-selection" role="status" hidden></span>
                    </div>
                    <p id="format-bukti" class="tagihan-muted">Format JPG, PNG, WEBP, atau PDF.</p>
                    <p id="pesan-bukti" class="tagihan-upload-error" role="alert" hidden></p>
                </section>

                <footer class="tagihan-actions">
                    <a href="{{ $daftarUrl }}" class="tagihan-button">
                        <x-landing-icon name="arrow-left" :size="16" /> Kembali ke Tagihan
                    </a>
                    <button type="submit" class="tagihan-button tagihan-button-primary">Kirim Bukti Pembayaran</button>
                </footer>
            </form>

            @push('dialogs')
                <x-confirmation-dialog
                    id="konfirmasi-bukti-siswa"
                    class="confirmation-dialog--compact"
                    title="Kirim bukti pembayaran?"
                    message="Bukti pembayaran akan dikirim ke bagian keuangan untuk diverifikasi."
                    confirm-label="Kirim Bukti"
                />
            @endpush
        @elseif ($bolehBayar)
            <p class="tagihan-confirmation">Metode pembayaran belum tersedia. Hubungi bagian keuangan sekolah.</p>
        @endif
    </section>
@endsection

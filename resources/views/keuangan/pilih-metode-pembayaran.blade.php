@extends('keuangan.layout')
@section('title', 'Pilih Metode Pembayaran')
@section('content')
    <section class="keuangan-content keuangan-method-choice-page space-y-5">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.pembayaran.index', $parameterDaftar),
            'label' => 'Kembali ke Pembayaran Siswa',
        ])

        <header class="keuangan-payments-heading mt-4">
            <div>
                <h1>Pembayaran Tagihan</h1>
                <p>Periksa rincian tagihan siswa dan pilih metode pembayaran.</p>
            </div>
        </header>

        <section class="keuangan-method-summary" aria-labelledby="payment-invoice-summary">
            <header><h2 id="payment-invoice-summary">Ringkasan Tagihan</h2><span>Belum Lunas</span></header>
            <dl>
                <div><dt>Nama Siswa</dt><dd>{{ $tagihan->siswa?->nama_lengkap ?? '—' }}</dd></div>
                <div><dt>NISN</dt><dd>{{ $tagihan->siswa?->nisn ?? '—' }}</dd></div>
                <div><dt>Kelas</dt><dd>{{ $rombel?->nama ?? '—' }}</dd></div>
                <div><dt>Jenis Tagihan</dt><dd>{{ $tagihan->jenisTagihan?->namaTampil() ?? '—' }}</dd></div>
                <div><dt>Periode</dt><dd>{{ $tagihan->periode_bulan?->locale('id')->translatedFormat('F Y') ?? $tagihan->tahunAjaran?->kode ?? '—' }}</dd></div>
                <div><dt>Tanggal Jatuh Tempo</dt><dd>{{ $tagihan->jatuh_tempo?->locale('id')->translatedFormat('j F Y') ?? '—' }}</dd></div>
                <div><dt>Nominal Tagihan</dt><dd class="is-amount">Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</dd></div>
            </dl>
        </section>

        <section class="keuangan-method-select-section" aria-labelledby="payment-method-title">
            <h2 id="payment-method-title">Pilih Metode Pembayaran</h2>
            <div class="keuangan-method-choice-grid" data-keuangan-method-choice
                data-tunai-url="{{ route('keuangan.pembayaran.metode', ['tagihan' => $tagihan->id, 'metode' => 'tunai'] + $parameterDaftar) }}"
                @if ($qrisTersedia) data-qris-url="{{ route('keuangan.pembayaran.metode', ['tagihan' => $tagihan->id, 'metode' => 'qris'] + $parameterDaftar) }}" @endif>
                <label class="keuangan-method-choice-card is-selected">
                    <input type="radio" name="metode_pembayaran" value="tunai" checked>
                    <span class="keuangan-method-choice-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                    </span>
                    <span class="keuangan-method-choice-copy"><strong>Tunai</strong><span>Pembayaran tunai diterima langsung oleh staff keuangan.</span></span>
                    <span class="keuangan-method-choice-indicator" aria-hidden="true"></span>
                </label>

                <label class="keuangan-method-choice-card {{ $qrisTersedia ? '' : 'is-disabled' }}">
                    <input type="radio" name="metode_pembayaran" value="qris" @disabled(!$qrisTersedia)>
                    <span class="keuangan-method-choice-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h3v3h-3zM20 14v2M17 20h4M20 18v3"/></svg>
                    </span>
                    <span class="keuangan-method-choice-copy"><strong>QRIS</strong><span>{{ $qrisTersedia ? 'Tampilkan QRIS resmi sekolah untuk dipindai.' : 'QRIS belum diatur. Atur melalui Pengaturan Pembayaran.' }}</span></span>
                    <span class="keuangan-method-choice-indicator" aria-hidden="true"></span>
                </label>
            </div>
        </section>

        <footer class="keuangan-method-choice-actions">
            <a href="{{ route('keuangan.pembayaran.index', $parameterDaftar) }}" class="keuangan-button">Kembali ke Tagihan</a>
            <a href="{{ route('keuangan.pembayaran.metode', ['tagihan' => $tagihan->id, 'metode' => 'tunai'] + $parameterDaftar) }}" data-payment-method-continue class="keuangan-button keuangan-button-primary">Lanjutkan <span aria-hidden="true">→</span></a>
        </footer>
    </section>
@endsection

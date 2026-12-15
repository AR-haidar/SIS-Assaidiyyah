@extends('keuangan.layout')
@section('title', $metode === 'qris' ? 'Pembayaran QRIS' : 'Pembayaran Tunai')
@section('content')
    <section class="keuangan-content keuangan-attendance-page space-y-5">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.pembayaran.pilih-metode', ['tagihan' => $tagihan->id] + $parameterDaftar),
            'label' => 'Ganti Metode Pembayaran',
        ])

        <header class="keuangan-payments-heading mt-4">
            <div>
                <h1>{{ $metode === 'qris' ? 'Pembayaran QRIS' : 'Pembayaran Tunai' }}</h1>
                <p>{{ $tagihan->siswa?->nama_lengkap }} · {{ $tagihan->jenisTagihan?->nama }}</p>
            </div>
        </header>

        <section class="attendance-summary" aria-label="Ringkasan tagihan">
            <article><span>Nama Siswa</span><strong>{{ $tagihan->siswa?->nama_lengkap ?? '—' }}</strong><small>NISN {{ $tagihan->siswa?->nisn ?? '—' }}</small></article>
            <article><span>Nominal Tagihan</span><strong>Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</strong><small>{{ $tagihan->jatuh_tempo?->translatedFormat('d M Y') ? 'Jatuh tempo '.$tagihan->jatuh_tempo->translatedFormat('d M Y') : 'Tanggal jatuh tempo tidak tersedia' }}</small></article>
        </section>

        <section class="keuangan-payment-table-card p-5">
            @if ($metode === 'qris')
                <div class="mx-auto max-w-xl text-center">
                    <h2 class="mb-2 text-lg font-semibold text-slate-800">Pindai QRIS Sekolah</h2>
                    <p class="mb-4 text-sm text-slate-600">Minta siswa atau wali memindai QR berikut untuk membayar tagihan.</p>
                    <img src="{{ $urlQris }}" alt="QRIS pembayaran resmi sekolah" class="mx-auto max-h-[55vh] w-auto max-w-full rounded-xl border border-slate-200 bg-white p-3 object-contain">
                    <p class="my-4 text-sm text-slate-600">Pastikan pembayaran berhasil diterima sebelum staff mencatat tagihan sebagai lunas.</p>
                </div>
            @else
                <div class="mx-auto max-w-xl text-center">
                    <span class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 text-emerald-700" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
                    </span>
                    <h2 class="mb-2 text-lg font-semibold text-slate-800">Konfirmasi Pembayaran Tunai</h2>
                    <p class="text-sm text-slate-600">Pastikan staff sudah menerima pembayaran tunai sebesar nominal tagihan di atas.</p>
                </div>
            @endif

            <form method="POST" action="{{ route('keuangan.tagihan.pembayaran.store', ['tagihan' => $tagihan] + $parameterDaftar) }}" @if ($metode === 'tunai') data-confirm-action="payment" @endif class="mt-5 flex justify-center">
                @csrf
                <input type="hidden" name="nominal" value="{{ (float) $tagihan->nominal }}">
                <input type="hidden" name="langsung_setujui" value="1">
                <input type="hidden" name="metode_pembayaran_id" value="{{ $metodeId }}">
                <button type="submit" class="keuangan-button keuangan-button-primary min-w-48">
                    {{ $metode === 'qris' ? 'Konfirmasi QRIS & Catat Lunas' : 'Lunasi' }}
                </button>
            </form>
        </section>
    </section>
@endsection

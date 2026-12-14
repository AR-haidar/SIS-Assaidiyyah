@extends('keuangan.layout')
@section('title', 'Pengaturan QRIS')
@section('content')
    <section class="keuangan-content space-y-5">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.tagihan.index'),
            'label' => 'Kembali ke Pembayaran Siswa',
        ])

        <header class="keuangan-payments-heading mt-4">
            <div>
                <h1>Pengaturan QRIS</h1>
                <p>Unggah satu gambar QRIS madrasah untuk ditampilkan saat staff mencatat pembayaran QRIS.</p>
            </div>
        </header>

        <x-form-errors />

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            @if ($qrisTersedia)
                <div class="mb-5">
                    <h2 class="mb-2 font-semibold text-slate-800">QRIS Saat Ini</h2>
                    <img src="{{ route('keuangan.pembayaran.qris') }}" alt="QRIS pembayaran madrasah" class="max-h-80 w-auto rounded-lg border border-slate-200 p-2">
                </div>
            @else
                <p class="mb-4 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">QRIS belum diunggah. Staff belum dapat memilih pembayaran QRIS.</p>
            @endif

            <form method="POST" action="{{ route('keuangan.pembayaran.simpan-qris') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <label class="block max-w-xl text-sm font-medium text-slate-700">
                    {{ $qrisTersedia ? 'Ganti gambar QRIS' : 'Pilih gambar QRIS' }}
                    <input type="file" name="qris" accept="image/jpeg,image/png,image/webp" required class="mt-2 block w-full rounded-lg border border-slate-300 p-2 text-sm">
                    <span class="mt-1 block text-xs font-normal text-slate-500">JPG, PNG, atau WebP. Maksimal 5 MB.</span>
                </label>
                <button type="submit" class="keuangan-button keuangan-button-primary">Simpan QRIS</button>
            </form>
        </section>
    </section>
@endsection

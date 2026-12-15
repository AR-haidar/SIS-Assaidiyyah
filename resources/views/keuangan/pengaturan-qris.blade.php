@extends('keuangan.layout')
@section('title', 'Pengaturan Pembayaran')
@section('content')
    <section class="keuangan-content space-y-5">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.tagihan.index'),
            'label' => 'Kembali ke Pembayaran Siswa',
        ])

        <header class="keuangan-payments-heading mt-4">
            <div>
                <h1>Pengaturan Pembayaran</h1>
                <p>Atur rekening transfer dan gambar QRIS resmi yang digunakan untuk pembayaran sekolah.</p>
            </div>
        </header>

        <x-form-errors />

        @if (session('status'))
            <p role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</p>
        @endif

        <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <h2 class="mb-1 font-semibold text-slate-800">Rekening Transfer Resmi</h2>
            <p class="mb-4 text-sm text-slate-600">Informasi ini ditampilkan kepada siswa saat memilih Transfer Bank.</p>
            <form method="POST" action="{{ route('keuangan.pembayaran.simpan-rekening') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @csrf
                <label class="block text-sm font-medium text-slate-700">Nama Bank
                    <input type="text" name="bank_nama" maxlength="80" required value="{{ old('bank_nama', $pengaturan?->bank_nama) }}" placeholder="Contoh: Bank BSI" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                <label class="block text-sm font-medium text-slate-700">Nomor Rekening
                    <input type="text" name="bank_nomor_rekening" maxlength="40" required value="{{ old('bank_nomor_rekening', $pengaturan?->bank_nomor_rekening) }}" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                <label class="block text-sm font-medium text-slate-700 sm:col-span-2">Nama Pemilik Rekening
                    <input type="text" name="bank_pemilik_rekening" maxlength="100" required value="{{ old('bank_pemilik_rekening', $pengaturan?->bank_pemilik_rekening) }}" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                <div class="sm:col-span-2">
                    <button type="submit" class="keuangan-button keuangan-button-primary">Simpan Rekening</button>
                </div>
            </form>
        </section>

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

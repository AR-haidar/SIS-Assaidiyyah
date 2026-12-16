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

        @include('keuangan.partials.flash-alert')

        <x-form-errors />

        <form method="POST" action="{{ route('keuangan.pembayaran.simpan-pengaturan') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="mb-1 font-semibold text-slate-800">Rekening Transfer Resmi</h2>
                <p class="mb-4 text-sm text-slate-600">Informasi ini ditampilkan kepada siswa saat memilih Transfer Bank.</p>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium text-slate-700">Nama Bank
                    <input type="text" name="bank_nama" maxlength="80" value="{{ old('bank_nama', $pengaturan?->bank_nama) }}" placeholder="Contoh: Bank BSI" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                <label class="block text-sm font-medium text-slate-700">Nomor Rekening
                    <input type="text" name="bank_nomor_rekening" maxlength="40" value="{{ old('bank_nomor_rekening', $pengaturan?->bank_nomor_rekening) }}" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                <label class="block text-sm font-medium text-slate-700 sm:col-span-2">Nama Pemilik Rekening
                    <input type="text" name="bank_pemilik_rekening" maxlength="100" value="{{ old('bank_pemilik_rekening', $pengaturan?->bank_pemilik_rekening) }}" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </label>
                </div>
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

                <label class="block max-w-xl text-sm font-medium text-slate-700">
                    {{ $qrisTersedia ? 'Ganti gambar QRIS' : 'Pilih gambar QRIS' }}
                    <input type="file" name="qris" accept="image/jpeg,image/png,image/webp" data-qris-validator-input
                        class="mt-2 block w-full rounded-lg border border-slate-300 p-2 text-sm">
                    <span class="mt-1 block text-xs font-normal text-slate-500">JPG, PNG, atau WebP. Maksimal 5 MB. Sistem memverifikasi otomatis bahwa gambar adalah QRIS resmi Bank Indonesia.</span>
                </label>

                <div data-qris-validator-status role="status" aria-live="polite" hidden class="keuangan-qris-feedback"></div>

                <div data-qris-preview-wrap hidden class="mt-4">
                    <p class="mb-2 text-xs font-semibold" style="color: #60758d;">PRATINJAU QRIS BARU</p>
                    <img data-qris-preview-img alt="Pratinjau gambar QRIS baru" class="max-h-64 w-auto rounded-lg border border-slate-200 p-2">
                </div>
            </section>

            <div class="flex justify-end border-t border-slate-100 pt-4">
                <button type="submit" class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </section>
@endsection

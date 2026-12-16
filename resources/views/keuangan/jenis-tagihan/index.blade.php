@extends('keuangan.layout')
@section('title', 'Jenis Tagihan')
@section('content')
    <section class="keuangan-content keuangan-jenis-page space-y-4">
        @include('keuangan.partials.back-link', [
            'href' => route('keuangan.tagihan.create', request()->only(['asal', 'jenis', 'q', 'daftar'])),
            'label' => 'Kembali ke Input Tagihan',
        ])

        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1>Jenis Tagihan</h1>
                <p class="text-sm text-slate-600">Kelola kategori yang digunakan saat membuat tagihan siswa.</p>
            </div>
        </header>
        @include('keuangan.partials.flash-alert')
        <x-form-errors />
        <section class="rounded-xl border border-slate-200 bg-white p-4">
            <h2 class="mb-3">Tambah Jenis Tagihan</h2>
            @include('keuangan.jenis-tagihan.form', ['jenis' => null])
        </section>
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white" data-portal-table aria-label="Daftar jenis tagihan">
            <div class="keuangan-table-scroll keuangan-jenis-table">
                <table class="keuangan-data-table w-full text-left text-sm">
                    <thead>
                        <tr><th scope="col" data-table-sort>Nama</th><th scope="col">Periode</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarJenis as $jenis)
                            <tr data-table-row>
                                <td><strong style="color: #173b66;">{{ $jenis->namaTampil() }}</strong></td>
                                <td data-label="Periode"><span class="keuangan-badge is-blue">{{ $jenis->bulanan ? 'Bulanan' : 'Sekali Bayar' }}</span></td>
                                <td data-label="Status"><span class="keuangan-badge {{ $jenis->aktif ? 'is-green' : '' }}">{{ $jenis->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td data-table-exclude>
                                    <details @if ((string) old('jenis_form') === (string) $jenis->getKey()) open @endif>
                                        <summary class="keuangan-table-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9" /><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" /></svg>
                                            <span>Edit {{ $jenis->namaTampil() }}</span>
                                        </summary>
                                        <div class="space-y-3 py-3 px-2">
                                            @include('keuangan.jenis-tagihan.form', ['jenis' => $jenis])
                                            <form method="POST" action="{{ route('keuangan.jenis-tagihan.destroy', $jenis) }}" data-confirm-action="bill-type-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button class="keuangan-table-btn keuangan-table-btn--danger" type="submit">Hapus Jenis Tagihan</button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-8" style="color: #60758d;">Belum ada jenis tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-controls label="Cari jenis tagihan di halaman ini" :paginated="true" />
            @if ($daftarJenis->hasPages())<div class="p-4">{{ $daftarJenis->links() }}</div>@endif
        </section>
    </section>
@endsection

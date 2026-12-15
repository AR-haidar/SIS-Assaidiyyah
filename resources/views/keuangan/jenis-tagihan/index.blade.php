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
        <x-form-errors />
        <section class="rounded-xl border border-slate-200 bg-white p-4">
            <h2 class="mb-3">Tambah Jenis Tagihan</h2>
            @include('keuangan.jenis-tagihan.form', ['jenis' => null])
        </section>
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white" data-portal-table aria-label="Daftar jenis tagihan">
            <div class="keuangan-table-scroll keuangan-jenis-table">
                <table class="w-full text-left text-sm [&_td]:px-3 [&_td]:py-2.5 [&_th]:px-3 [&_th]:py-2.5">
                    <thead class="bg-slate-50">
                        <tr><th scope="col" data-table-sort>Nama</th><th scope="col">Periode</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarJenis as $jenis)
                            <tr data-table-row>
                                <td><strong>{{ $jenis->namaTampil() }}</strong></td>
                                <td data-label="Periode">{{ $jenis->bulanan ? 'Bulanan' : 'Sekali bayar' }}</td>
                                <td data-label="Status">{{ $jenis->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                <td data-table-exclude>
                                    <details @if ((string) old('jenis_form') === (string) $jenis->getKey()) open @endif>
                                        <summary class="cursor-pointer text-blue-700">Edit {{ $jenis->nama }}</summary>
                                        <div class="space-y-3 py-3 px-2">
                                            @include('keuangan.jenis-tagihan.form', ['jenis' => $jenis])
                                            <form method="POST" action="{{ route('keuangan.jenis-tagihan.destroy', $jenis) }}" data-confirm-action="bill-type-delete">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-button action-button--danger" type="submit">Hapus Jenis Tagihan</button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada jenis tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-controls label="Cari jenis tagihan di halaman ini" :paginated="true" />
            @if ($daftarJenis->hasPages())<div class="p-4">{{ $daftarJenis->links() }}</div>@endif
        </section>
    </section>
@endsection

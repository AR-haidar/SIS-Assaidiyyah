@extends('keuangan.layout')
@section('title', 'Jenis Tagihan')
@section('content')
    <section class="mx-auto max-w-6xl space-y-5 px-4 py-6 sm:px-6">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1>Jenis Tagihan</h1>
                <p class="text-sm text-slate-600">Kelola kategori yang digunakan saat membuat tagihan siswa.</p>
            </div>
            <a class="action-button" href="{{ route('keuangan.tagihan.create') }}">Kembali ke Input Tagihan</a>
        </header>
        <x-form-errors />
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-3">Tambah Jenis Tagihan</h2>
            @include('keuangan.jenis-tagihan.form', ['jenis' => null])
        </section>
        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white" data-portal-table aria-label="Daftar jenis tagihan">
            <div class="keuangan-table-scroll overflow-x-auto">
                <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
                    <thead class="bg-slate-50">
                        <tr><th scope="col" data-table-sort>Nama</th><th scope="col">Periode</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarJenis as $jenis)
                            <tr data-table-row>
                                <td>{{ $jenis->nama }}</td>
                                <td>{{ $jenis->bulanan ? 'Bulanan' : 'Sekali bayar' }}</td>
                                <td>{{ $jenis->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                                <td data-table-exclude>
                                    <details @if ((string) old('jenis_form') === (string) $jenis->getKey()) open @endif>
                                        <summary class="cursor-pointer text-blue-700">Edit {{ $jenis->nama }}</summary>
                                        <div class="space-y-3 py-3">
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

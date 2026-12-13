@extends('operator.layout')
@section('title', 'Penugasan Wali Kelas')
@section('content')
    <section class="space-y-5" data-portal-table>
        <header>
            <h1>Penugasan Wali Kelas</h1>
            <p class="text-sm text-slate-600">Tetapkan wali kelas untuk setiap rombongan belajar.</p>
        </header>
        <x-form-errors />
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="operator-table-scroll overflow-x-auto">
                <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
                    <thead class="bg-slate-50">
                        <tr><th scope="col" data-table-sort>Rombel</th><th scope="col">Tahun Ajaran</th><th scope="col">Wali Kelas Saat Ini</th><th scope="col">Penugasan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($rombelList as $rombel)
                            <tr data-table-row>
                                <td>{{ $rombel->nama }}</td>
                                <td>{{ $rombel->tahunAjaran?->kode ?? '—' }}</td>
                                <td>{{ $rombel->waliKelas?->nama_lengkap ?? 'Belum ditetapkan' }}</td>
                                <td data-table-exclude>
                                    <form method="POST" action="{{ route('operator.wali-kelas.update', $rombel) }}"
                                        class="flex flex-wrap gap-2" data-confirm-action="assign-homeroom">
                                        @csrf
                                        @method('PUT')
                                        <select name="wali_kelas_id" class="max-w-full rounded-md border border-slate-300 p-2" aria-label="Wali kelas untuk {{ $rombel->nama }}">
                                            <option value="">Tanpa wali kelas</option>
                                            @foreach ($daftarPegawai as $pegawai)
                                                <option value="{{ $pegawai->getKey() }}" @selected($pegawai->getKey() === $rombel->wali_kelas_id)>{{ $pegawai->nama_lengkap }}</option>
                                            @endforeach
                                        </select>
                                        <button class="action-button action-button--primary" type="submit">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Belum ada rombongan belajar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <x-table-controls label="Cari rombel di halaman ini" :paginated="true" />
            @if ($rombelList->hasPages())<div class="p-4">{{ $rombelList->links() }}</div>@endif
        </div>
    </section>
@endsection

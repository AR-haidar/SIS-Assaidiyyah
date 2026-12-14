@php($operator = request()->routeIs('operator.presensi-pegawai.*'))
@extends($operator ? 'operator.layout' : 'guru.layout')
@section('title', $operator ? 'Presensi Pegawai' : 'Presensi Mandiri')
@section('content')
    <section class="space-y-5">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <h1>{{ $operator ? 'Presensi Pegawai' : 'Presensi Mandiri' }}</h1>
            @unless ($operator)
                <a href="{{ route('guru.rekap_absensi.index') }}" class="action-button">Lihat Riwayat Saya</a>
            @endunless
        </header>
        <x-form-errors />
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="mb-3">Catat Kehadiran</h2>
            @if ($operator)
                @include('presensi.pegawai.form', ['formAction' => route('operator.presensi-pegawai.store')])
            @elseif (auth()->user()?->pegawai)
                @include('presensi.pegawai.form', ['formAction' => route('guru.presensi.pegawai.store'), 'daftarPegawai' => null])
            @else
                <p class="text-sm text-slate-600">Data pegawai belum terhubung ke akun ini. Hubungi Operator Madrasah.</p>
            @endif
        </section>

        @if ($operator)
            <section class="overflow-hidden rounded-xl border border-slate-200 bg-white" aria-label="Riwayat presensi pegawai" data-portal-table>
                <form method="GET" action="{{ route('operator.presensi-pegawai.index') }}" class="flex flex-wrap items-end gap-3 p-4">
                    <label class="text-sm">Tanggal
                        <input class="block rounded-md border border-slate-300 p-2" name="tanggal" type="date" value="{{ $filter['tanggal'] }}">
                    </label>
                    <label class="text-sm">Status Validasi
                        <select class="block rounded-md border border-slate-300 p-2" name="status_validasi">
                            <option value="">Semua status</option>
                            @foreach ($opsiStatusValidasi as $kode => $label)
                                <option value="{{ $kode }}" @selected($filter['status_validasi'] === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="action-button action-button--primary" type="submit">Terapkan Filter</button>
                    <a class="action-button" href="{{ route('operator.presensi-pegawai.index') }}">Reset</a>
                </form>
                <div class="operator-table-scroll overflow-x-auto">
                    <table class="w-full text-left text-sm [&_td]:px-4 [&_td]:py-3 [&_th]:px-4 [&_th]:py-3">
                        <thead class="bg-slate-50">
                            <tr><th scope="col" data-table-sort>Pegawai</th><th scope="col">Tanggal</th><th scope="col">Kehadiran</th><th scope="col">Keterangan</th><th scope="col">Validasi</th><th scope="col">Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPresensi as $catatan)
                                <tr data-table-row>
                                    <td>{{ $catatan->pegawai?->nama_lengkap ?? '—' }}</td>
                                    <td>{{ $catatan->tanggal?->format('d/m/Y') }}</td>
                                    <td>
                                        {{ $catatan->status?->label() }}
                                        @if ($catatan->jam_masuk)
                                            <small class="block text-slate-600">{{ substr($catatan->jam_masuk, 0, 5) }} WIB</small>
                                        @endif
                                    </td>
                                    <td>{{ $catatan->keterangan ?: '—' }}</td>
                                    <td>{{ $catatan->status_validasi?->label() }}</td>
                                    <td data-table-exclude>
                                        <form method="POST" action="{{ route('operator.presensi-pegawai.validasi', $catatan) }}" data-confirm-action="validate-attendance" class="flex flex-wrap gap-2">
                                            @csrf
                                            <select name="status_validasi" required class="rounded-md border border-slate-300 p-2" aria-label="Validasi presensi {{ $catatan->pegawai?->nama_lengkap }}">
                                                <option value="">Pilih validasi</option>
                                                <option value="valid">Valid</option>
                                                <option value="ditolak">Ditolak</option>
                                            </select>
                                            <button type="submit" class="action-button">Simpan Validasi</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6">Tidak ada catatan presensi untuk filter ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-table-controls label="Cari pegawai di halaman ini" :paginated="true" />
                @if ($daftarPresensi->hasPages())<div class="p-4">{{ $daftarPresensi->links() }}</div>@endif
            </section>
        @endif
    </section>
@endsection

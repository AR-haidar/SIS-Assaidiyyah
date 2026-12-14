@extends('keuangan.layout')
@section('title', 'Pembayaran Siswa')
@section('content')
    @php
        $parameterDaftar = array_filter([
            ...$filter,
            'page' => $daftarTagihan->currentPage() > 1 ? $daftarTagihan->currentPage() : null,
        ], fn ($nilai) => $nilai !== null && $nilai !== '');
    @endphp

    <section class="keuangan-content keuangan-recap space-y-5">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Rekapitulasi Pembayaran Siswa</h1>
                <p class="text-sm text-slate-600">Daftar seluruh tagihan dan status pembayaran siswa</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('keuangan.pembayaran.pengaturan-qris') }}"
                    class="action-button action-button--quiet inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <path d="M14 14h3v3h-3zM20 14v2M17 20h4M20 18v3" />
                    </svg>
                    <span>Atur QRIS</span>
                </a>
                <a href="{{ route('keuangan.tagihan.create') }}"
                    class="action-button action-button--primary">+ Buat Tagihan</a>
            </div>
        </header>


        @if ($errors->any())
            <div role="alert"
                class="rounded-lg border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-900 shadow-sm">
                <strong class="font-semibold">Gagal memproses tindakan:</strong>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section aria-label="Ringkasan pembayaran" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <article class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-sky-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M8 4h11v17H5V7z" />
                        <path d="M8 4v4H5M9 12h7M9 16h7M9 8h4" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Semua Pengajuan</p>
                    <p class="text-lg font-bold text-slate-900">{{ $statistik['semua_pengajuan'] ?? 0 }}</p>
                </div>
            </article>
            <article class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path
                            d="M5 2h14M5 22h14M7 2v4.5a2 2 0 0 0 .59 1.41L12 12l-4.41 4.09A2 2 0 0 0 7 17.5V22M17 2v4.5a2 2 0 0 1-.59 1.41L12 12l4.41 4.09A2 2 0 0 1 17 17.5V22" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Menunggu Verifikasi</p>
                    <p class="text-lg font-bold text-amber-700">{{ $statistik['menunggu'] ?? 0 }}</p>
                </div>
            </article>
            <article class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path
                            d="m12 3 2 1.5 2.5-.2 1 2.3 2 1.5-.8 2.4.8 2.5-2 1.5-1 2.3-2.5-.2L12 19l-2-1.5-2.5.2-1-2.3-2-1.5.8-2.5-.8-2.4 2-1.5 1-2.3 2.5.2z" />
                        <path d="m9 11 2 2 4-4" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-xs font-medium text-slate-500">Disetujui / Lunas</p>
                    <p class="text-lg font-bold text-emerald-700">{{ $statistik['disetujui'] ?? 0 }}</p>
                </div>
            </article>
        </section>

        <form method="GET" action="{{ route('keuangan.pembayaran.index') }}"
            class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Cari Siswa</span>
                    <div class="relative flex items-center">
                        <svg class="pointer-events-none absolute left-3 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                            width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" data-keuangan-live-search maxlength="100" value="{{ $filter['q'] ?? '' }}"
                            placeholder="Cari nama atau NISN siswa..." aria-label="Cari nama siswa"
                            class="w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 py-2 text-sm font-normal text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    </div>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Jenis Tagihan</span>
                    <select name="jenis_tagihan_id" aria-label="Pilih jenis tagihan"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        <option value="">Semua Jenis Tagihan</option>
                        @foreach ($daftarJenisTagihan as $jenis)
                            <option value="{{ $jenis->id }}" @selected(($filter['jenis_tagihan_id'] ?? null) === $jenis->id)>
                                {{ $jenis->nama }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Tahun Ajaran</span>
                    <select name="tahun_ajaran_id" aria-label="Pilih tahun ajaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Semua Tahun Ajaran</option>
                        @foreach ($daftarTahunAjaran as $tahunAjaran)
                            <option value="{{ $tahunAjaran->id }}" @selected(($filter['tahun_ajaran_id'] ?? null) === $tahunAjaran->id)>
                                {{ $tahunAjaran->kode }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Kelas/Rombel</span>
                    <select name="rombel_id" aria-label="Pilih kelas dan rombel"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        <option value="">Semua Kelas</option>
                        @foreach ($daftarRombel as $rombel)
                            <option value="{{ $rombel->id }}" @selected(($filter['rombel_id'] ?? null) === $rombel->id)>
                                {{ $rombel->nama }}{{ $rombel->tahunAjaran ? ' · '.$rombel->tahunAjaran->kode : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-600">
                    <span>Status Pembayaran</span>
                    <select name="status" aria-label="Pilih status pembayaran"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" @selected(($filter['status'] ?? '') === 'belum_bayar')>Belum Dibayar</option>
                        <option value="menunggu" @selected(($filter['status'] ?? '') === 'menunggu')>Menunggu Verifikasi</option>
                        <option value="disetujui" @selected(($filter['status'] ?? '') === 'disetujui')>Disetujui / Lunas</option>
                        <option value="ditolak" @selected(($filter['status'] ?? '') === 'ditolak')>Ditolak</option>
                    </select>
                </label>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5 pt-2 border-t border-slate-100">
                <a href="{{ route('keuangan.pembayaran.index') }}"
                    class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Reset Filter</span>
                </a>
                <button type="submit"
                    class="action-button action-button--primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                    </svg>
                    <span>Terapkan Filter</span>
                </button>
            </div>
        </form>

        <section id="daftar-pembayaran" aria-label="Daftar pembayaran siswa"
            class="scroll-mt-20 rounded-xl border border-slate-200 bg-white shadow-sm overflow-hidden">
            @if ($daftarTagihan->isNotEmpty())
                <p class="keuangan-scroll-hint">Geser tabel untuk melihat status dan aksi.</p>
            @endif
            <div class="keuangan-payment-table-scroll" role="region" aria-label="Tabel pembayaran siswa" tabindex="0">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-4 py-3 whitespace-nowrap">No</th>
                            <th class="px-4 py-3 whitespace-nowrap">Nama Siswa</th>
                            <th class="px-4 py-3 whitespace-nowrap">NISN</th>
                            <th class="px-4 py-3 whitespace-nowrap">Kelas/Rombel</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jenis Tagihan</th>
                            <th class="px-4 py-3 whitespace-nowrap">Nominal</th>
                            <th class="px-4 py-3 whitespace-nowrap">Jatuh Tempo</th>
                            <th class="px-4 py-3 whitespace-nowrap">Status</th>
                            <th class="px-4 py-3 whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($daftarTagihan as $index => $tagihan)
                            @php
                                $siswa = $tagihan->siswa;
                                $rombelTagihan = $siswa?->rombel->firstWhere('tahun_ajaran_id', $tagihan->tahun_ajaran_id);
                                $pembayaranAktif = $tagihan->pembayaranTerakhir;
                                $statusVerifikasi = $pembayaranAktif?->status_verifikasi?->value;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-500">
                                    {{ $daftarTagihan->firstItem() + $index }}</td>
                                <td class="px-4 py-3 whitespace-nowrap font-semibold text-slate-900">
                                    {{ $siswa?->nama_lengkap ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $siswa?->nisn ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $rombelTagihan?->nama ?? '—' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                    <span class="font-medium">{{ $tagihan->jenisTagihan?->nama ?? '—' }}</span>
                                    @if ($tagihan->periode_bulan)
                                        <span
                                            class="block text-xs text-slate-500">{{ $tagihan->periode_bulan->translatedFormat('F Y') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-900">Rp
                                    {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">
                                    {{ $tagihan->jatuh_tempo?->format('d/m/Y') ?? '—' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    @if ($statusVerifikasi === 'disetujui')
                                        <span
                                            class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">Lunas
                                            / Disetujui</span>
                                    @elseif ($statusVerifikasi === 'menunggu')
                                        <span
                                            class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-800">Menunggu
                                            Verifikasi</span>
                                    @elseif ($statusVerifikasi === 'ditolak')
                                        <span
                                            class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-semibold text-rose-800">Ditolak</span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">Belum
                                            Dibayar</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="flex flex-row flex-wrap items-center gap-2">
                                    @if ($pembayaranAktif)
                                        <a href="{{ route('keuangan.pembayaran.show', ['pembayaran' => $pembayaranAktif] + $parameterDaftar) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                            Detail
                                        </a>
                                    @endif
                                    @if (in_array($statusVerifikasi, [null, 'ditolak'], true))
                                        <select data-payment-method aria-label="Metode pembayaran" class="keuangan-payment-method-select">
                                            <option value="tunai">Tunai</option>
                                            <option value="qris" @disabled(!$qrisTersedia || !$metodeQrisId)>QRIS{{ !$qrisTersedia || !$metodeQrisId ? ' (atur QRIS dahulu)' : '' }}</option>
                                        </select>
                                        <form method="POST" action="{{ route('keuangan.tagihan.pembayaran.store', $tagihan) }}" data-confirm-action="payment" data-payment-cash>
                                            @csrf
                                            <input type="hidden" name="nominal" value="{{ (float) $tagihan->nominal }}">
                                            <input type="hidden" name="langsung_setujui" value="1">
                                            @if ($metodeTunaiId)<input type="hidden" name="metode_pembayaran_id" value="{{ $metodeTunaiId }}">@endif
                                            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition">Lunasi</button>
                                        </form>
                                        @if ($qrisTersedia && $metodeQrisId)
                                            <button type="button" data-payment-qris data-open-qris="qris-payment-{{ $tagihan->id }}" hidden class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Tampilkan QRIS</button>
                                            <dialog id="qris-payment-{{ $tagihan->id }}" class="keuangan-qris-dialog">
                                                <div class="keuangan-qris-dialog-content">
                                                    <header><h2>Pembayaran QRIS</h2><button type="button" data-close-qris aria-label="Tutup">&times;</button></header>
                                                    <p>{{ $siswa?->nama_lengkap }} · Rp {{ number_format((float) $tagihan->nominal, 0, ',', '.') }}</p>
                                                    <img src="{{ $urlQris }}" alt="QRIS pembayaran madrasah">
                                                    <p class="keuangan-qris-help">Minta siswa atau wali memindai QR ini. Setelah pembayaran berhasil dikonfirmasi, staff dapat mencatatnya sebagai lunas.</p>
                                                    <form method="POST" action="{{ route('keuangan.tagihan.pembayaran.store', $tagihan) }}">
                                                        @csrf
                                                        <input type="hidden" name="nominal" value="{{ (float) $tagihan->nominal }}">
                                                        <input type="hidden" name="langsung_setujui" value="1">
                                                        <input type="hidden" name="metode_pembayaran_id" value="{{ $metodeQrisId }}">
                                                        <button type="submit" class="keuangan-button keuangan-button-primary">Konfirmasi Pembayaran &amp; Catat Lunas</button>
                                                    </form>
                                                </div>
                                            </dialog>
                                        @endif
                                    @endif
                                </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-10 text-center text-sm text-slate-500">
                                    <strong class="font-semibold text-slate-700">Belum ada data tagihan yang sesuai
                                        filter.</strong>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($daftarTagihan->hasPages())
                <div class="keuangan-pagination border-t border-slate-200 px-4 py-3">
                    {{ $daftarTagihan->links() }}
                </div>
            @endif
        </section>
    </section>
@endsection

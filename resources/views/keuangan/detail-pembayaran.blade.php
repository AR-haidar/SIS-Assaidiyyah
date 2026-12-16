@extends('keuangan.layout')
@section('title', $pembayaran ? 'Detail Pembayaran' : 'Detail Tagihan')
@section('content')
    @php
        $siswa = $tagihan?->siswa;
        $rombelAktif = $siswa?->rombel->firstWhere('tahun_ajaran_id', $tagihan?->tahun_ajaran_id);
        $statusValue = $pembayaran?->status_verifikasi?->value;
        $berkas = $pembayaran?->buktiBerkas;
        $adalahGambar = $berkas && str_starts_with((string) $berkas->mime, 'image/');
        $dariDashboard = request('asal') === 'dashboard';
    @endphp
    <section class="keuangan-content space-y-5">
        @include('keuangan.partials.back-link', [
            'href' => $dariDashboard
                ? route('keuangan.dashboard', request()->only(['jenis', 'q']))
                : route('keuangan.pembayaran.index', request()->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page'])).'#daftar-pembayaran',
            'label' => $dariDashboard ? 'Kembali ke Dashboard Keuangan' : 'Kembali ke Pembayaran Siswa',
        ])

        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $pembayaran ? 'Detail Pembayaran' : 'Detail Tagihan' }}</h1>
                <p class="text-sm text-slate-600">{{ $pembayaran ? 'Peninjauan bukti dan status pembayaran siswa' : 'Rincian tagihan siswa yang belum dibayar' }}</p>
            </div>
            @if ($pembayaran && $statusValue === 'disetujui')
                <a href="{{ route('keuangan.pembayaran.kwitansi', $pembayaran) }}" target="_blank" rel="noopener"
                    class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6M8 13h8M8 17h5M8 9h2" />
                    </svg>
                    <span>Unduh Kwitansi (PDF)</span>
                </a>
            @endif
        </header>

        @include('keuangan.partials.flash-alert')

        @if ($errors->any())
            <div role="alert"
                class="rounded-lg border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-900 shadow-sm">
                <strong class="font-semibold">Periksa kembali isian pembayaran:</strong>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
            <div class="min-w-0 xl:col-span-2 space-y-4 sm:space-y-6">
                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                    <header class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Informasi Siswa</h2>
                        <p class="text-xs text-slate-500">Data siswa yang terkait dengan tagihan</p>
                    </header>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Nama Lengkap Siswa</span>
                            <strong
                                class="font-semibold text-slate-900 break-words">{{ $siswa?->nama_lengkap ?? '—' }}</strong>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">NISN</span>
                            <strong class="font-semibold text-slate-900">{{ $siswa?->nisn ?? '—' }}</strong>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Kelas</span>
                            <strong class="font-semibold text-slate-900">{{ $rombelAktif?->nama ?? '—' }}</strong>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Tahun Ajaran</span>
                            <strong class="font-semibold text-slate-900">{{ $tagihan?->tahunAjaran?->kode ?? '—' }}</strong>
                        </div>
                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                    <header
                        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-slate-100 pb-3">
                        <div class="flex items-start gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg"
                                style="background: #eaf2ff; color: #206bc7;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M8 4h11v17H5V7z" />
                                    <path d="M8 4v4H5M9 12h7M9 16h7" />
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-base font-bold text-slate-900">{{ $pembayaran ? 'Rincian Pembayaran' : 'Rincian Tagihan' }}</h2>
                                <p class="text-xs text-slate-500">Parameter iuran serta nominal rincian tagihan</p>
                            </div>
                        </div>
                        @php
                            $badgeClass = match ($statusValue) {
                                'disetujui' => 'keuangan-badge is-green',
                                'menunggu' => 'keuangan-badge is-amber',
                                'ditolak' => 'keuangan-badge is-red',
                                default => 'keuangan-badge',
                            };
                        @endphp
                        <span class="{{ $badgeClass }} self-start sm:self-auto">
                            Status: {{ $pembayaran?->status_verifikasi?->label() ?? 'Belum Dibayar' }}
                        </span>
                    </header>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Jenis Tagihan</span>
                            <strong
                                class="font-semibold text-slate-900">{{ $tagihan?->jenisTagihan?->namaTampil() ?? '—' }}</strong>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Periode Tagihan</span>
                            <strong
                                class="font-semibold text-slate-900">{{ $tagihan?->periode_bulan ? $tagihan->periode_bulan->locale('id')->translatedFormat('F Y') : 'Sekali Bayar' }}</strong>
                        </div>
                        <div class="sm:col-span-2 rounded-lg p-3.5 space-y-1" style="background: #f5f8fc; border: 1px solid #dce5ef;">
                            <span class="block text-xs" style="color: #60758d;">{{ $pembayaran ? 'Total Nominal Pembayaran' : 'Nominal Tagihan' }}</span>
                            <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-1">
                                <strong class="text-lg sm:text-xl font-bold" style="color: #206bc7;">Rp
                                    {{ number_format((float) ($pembayaran?->nominal ?? $tagihan?->nominal), 0, ',', '.') }}</strong>
                                @if ($pembayaran)
                                    <small class="text-xs text-slate-500">Nominal Tagihan: Rp
                                        {{ number_format((float) ($tagihan?->nominal ?? 0), 0, ',', '.') }}</small>
                                @endif
                            </div>
                        </div>
                        @if ($pembayaran)
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Metode Pembayaran</span>
                            <strong
                                class="font-semibold text-slate-900">{{ $pembayaran->metodePembayaran?->label ?? '—' }}</strong>
                        </div>
                        <div class="space-y-1">
                            <span class="block text-xs text-slate-500">Sumber Pengajuan</span>
                            <strong
                                class="font-semibold text-slate-900">{{ $pembayaran->sumber?->label() ?? ($pembayaran->sumber?->value ?? '—') }}</strong>
                        </div>
                        <div class="sm:col-span-2 space-y-1">
                            <span class="block text-xs text-slate-500">Tanggal &amp; Waktu Pengajuan</span>
                            <strong
                                class="font-semibold text-slate-900">{{ $pembayaran->tanggal_pengajuan?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') ?? '—' }}</strong>
                        </div>
                        @if ($pembayaran->tanggal_pembayaran)
                            <div class="space-y-1">
                                <span class="block text-xs text-slate-500">Tanggal Pembayaran Dikonfirmasi</span>
                                <strong
                                    class="font-semibold text-slate-900">{{ $pembayaran->tanggal_pembayaran->locale('id')->translatedFormat('d M Y') }}</strong>
                            </div>
                        @endif
                        @if ($pembayaran->diverifikasi_oleh || $pembayaran->diverifikasi_pada)
                            <div class="space-y-1">
                                <span class="block text-xs text-slate-500">Diverifikasi Oleh</span>
                                <strong class="font-semibold text-slate-900">
                                    {{ $pembayaran->verifikator?->nama_tampil ?? $pembayaran->verifikator?->username ?? 'Staf Keuangan' }}
                                </strong>
                            </div>
                            <div class="sm:col-span-2 space-y-1">
                                <span class="block text-xs text-slate-500">Waktu Verifikasi</span>
                                <strong class="font-semibold text-slate-900">
                                    {{ $pembayaran->diverifikasi_pada?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') ? $pembayaran->diverifikasi_pada->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') . ' WIB' : '—' }}
                                </strong>
                            </div>
                        @endif
                        @if ($pembayaran->alasan_penolakan)
                            <div class="sm:col-span-2 rounded-lg bg-rose-50 border border-rose-200 p-3 space-y-1">
                                <span class="block text-xs font-medium text-rose-700">Alasan Penolakan</span>
                                <strong
                                    class="block font-semibold text-rose-800 break-words">{{ $pembayaran->alasan_penolakan }}</strong>
                            </div>
                        @endif
                        @else
                            <div class="space-y-1">
                                <span class="block text-xs text-slate-500">Jatuh Tempo</span>
                                <strong class="font-semibold text-slate-900">{{ $tagihan?->jatuh_tempo?->format('d/m/Y') ?? '—' }}</strong>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            <aside class="space-y-6">
                @if ($bolehProsesPembayaran)
                    <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                        <header class="border-b border-slate-100 pb-3">
                            <h2 class="text-base font-bold text-slate-900">Pembayaran Tagihan</h2>
                            <p class="mt-1 text-xs text-slate-500">Pilih Tunai atau QRIS untuk melanjutkan proses pembayaran.</p>
                        </header>
                        <a href="{{ route('keuangan.pembayaran.pilih-metode', ['tagihan' => $tagihan->id] + request()->query()) }}"
                            class="action-button action-button--primary w-full">Proses Pembayaran</a>
                    </section>
                @endif

                @if ($bolehKelolaTagihan ?? false)
                    @php
                        $nominalEditAngka = (string) (int) round((float) old('nominal', $tagihan->nominal));
                        $nominalEditTampil = $nominalEditAngka !== '' ? number_format((int) $nominalEditAngka, 0, ',', '.') : '';
                    @endphp
                    <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                        <header class="border-b border-slate-100 pb-3">
                            <h2 class="text-base font-bold text-slate-900">Kelola Tagihan</h2>
                            <p class="mt-1 text-xs text-slate-500">Ubah nominal/jatuh tempo atau hapus tagihan sebelum dibayar.</p>
                        </header>

                        <form method="POST" action="{{ route('keuangan.tagihan.update', $tagihan) }}" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-700">
                                <span>Nominal Tagihan (Rp)</span>
                                <div class="flex items-stretch overflow-hidden rounded-lg border border-slate-300 bg-white focus-within:border-[#206bc7] focus-within:ring-2 focus-within:ring-[#206bc7]/15">
                                    <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3 text-xs font-semibold" style="color: #526a84;">Rp</span>
                                    <input id="keuangan-edit-nominal-display" type="text" inputmode="numeric" autocomplete="off" required
                                        value="{{ $nominalEditTampil }}" aria-label="Edit nominal tagihan"
                                        class="w-full border-0 bg-white px-3 py-2 text-sm font-normal text-slate-900 focus:outline-none focus:ring-0"
                                        style="border: 0 !important; box-shadow: none !important; border-radius: 0 !important;">
                                    <input type="hidden" id="keuangan-edit-nominal-raw" name="nominal" value="{{ $nominalEditAngka }}">
                                </div>
                            </label>
                            <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-700">
                                <span>Tanggal Jatuh Tempo</span>
                                <input type="date" name="jatuh_tempo" required
                                    value="{{ old('jatuh_tempo', $tagihan->jatuh_tempo?->format('Y-m-d')) }}"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">
                            </label>
                            <button type="submit" class="keuangan-button w-full">Simpan Perubahan Tagihan</button>
                        </form>

                        <div class="border-t border-slate-100 pt-3">
                            <form method="POST" action="{{ route('keuangan.tagihan.destroy', ['tagihan' => $tagihan] + request()->only(['q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page'])) }}"
                                data-confirm-dialog="hapus-tagihan-{{ $tagihan->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-button action-button--danger w-full">Hapus Tagihan</button>
                            </form>
                            <x-confirmation-dialog id="hapus-tagihan-{{ $tagihan->id }}"
                                class="confirmation-dialog--compact"
                                title="Hapus tagihan ini?"
                                :message="'Tagihan ' . ($tagihan->jenisTagihan?->namaTampil() ?? 'siswa') . ' milik ' . ($siswa?->nama_lengkap ?? 'siswa') . ' akan dihapus dari daftar tagihan.'"
                                confirm-label="Hapus Tagihan" cancel-label="Batal" tone="danger" />
                        </div>
                    </section>
                @endif

                @if ($pembayaran)
                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                    <header class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Bukti Transfer</h2>
                            <p class="text-xs text-slate-500">Pratinjau berkas digital dari pengirim</p>
                        </div>
                        <span class="shrink-0 rounded bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                            {{ $berkas ? strtoupper(pathinfo((string) $berkas->nama_asli, PATHINFO_EXTENSION)) : 'TIDAK ADA' }}
                        </span>
                    </header>

                    @if ($buktiTersedia)
                        @if ($adalahGambar)
                            <div class="overflow-hidden rounded-lg border border-slate-200 bg-slate-50 p-2 text-center">
                                <img src="{{ route('keuangan.pembayaran.bukti', $pembayaran) }}" alt="Bukti pembayaran"
                                    class="mx-auto max-h-64 w-auto rounded object-contain">
                            </div>
                        @else
                            <div
                                class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4 text-center space-y-1">
                                <strong
                                    class="block text-sm font-semibold text-slate-800 break-all">{{ $berkas->nama_asli }}</strong>
                                <span class="block text-xs text-slate-500">Ukuran berkas:
                                    {{ number_format(($berkas->ukuran_byte ?? 0) / 1024, 1) }} KB</span>
                            </div>
                        @endif
                        <a href="{{ route('keuangan.pembayaran.bukti', $pembayaran) }}" target="_blank"
                            class="keuangan-button w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <path d="m7 10 5 5 5-5M12 15V3" />
                            </svg>
                            <span>Unduh / Lihat Berkas</span>
                        </a>
                    @else
                        <div
                            class="rounded-lg border border-dashed border-slate-300 bg-slate-50 p-4 text-center space-y-1">
                            <strong class="block text-sm font-semibold text-slate-700">
                                {{ $berkas ? 'Bukti pembayaran tidak tersedia' : 'Tidak ada lampiran bukti' }}
                            </strong>
                        </div>
                    @endif
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                    <header class="border-b border-slate-100 pb-3">
                        <h2 class="text-base font-bold text-slate-900">Tindakan Verifikasi</h2>
                        <p class="text-xs text-slate-500">Otorisasi transaksi kas keuangan</p>
                    </header>

                    @if ($statusValue === 'menunggu')
                    <form method="POST" action="{{ route('keuangan.pembayaran.verifikasi', $pembayaran) }}"
                        class="space-y-3" data-confirm-action="verify-payment">
                        @csrf
                        <input type="hidden" name="status_verifikasi" value="disetujui">
                        <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-700">
                            <span>Tanggal Pembayaran Sah</span>
                            <input type="date" name="tanggal_pembayaran"
                                value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran?->format('Y-m-d') ?? now('Asia/Jakarta')->format('Y-m-d')) }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">
                        </label>
                        <button type="submit"
                            class="keuangan-button keuangan-button-primary w-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                                <path d="m8 12 3 3 5-6" />
                            </svg>
                            <span>Setujui Pembayaran</span>
                        </button>
                    </form>

                    <div class="border-t border-slate-100 pt-4">
                        <form method="POST" action="{{ route('keuangan.pembayaran.verifikasi', $pembayaran) }}"
                            class="space-y-3" data-confirm-action="return-payment">
                            @csrf
                            <input type="hidden" name="status_verifikasi" value="ditolak">
                            <label class="flex flex-col gap-1.5 text-xs font-semibold text-slate-700">
                                <span>Alasan Penolakan / Revisi</span>
                                <textarea name="alasan_penolakan" rows="2" required
                                    placeholder="Tuliskan alasan penolakan atau catatan revisi..."
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-normal text-slate-900">{{ old('alasan_penolakan', $pembayaran->alasan_penolakan) }}</textarea>
                            </label>
                            <button type="submit"
                                class="action-button action-button--danger w-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="m9 9 6 6m0-6-6 6" />
                                </svg>
                                <span>Tolak / Minta Revisi</span>
                            </button>
                        </form>
                    </div>
                    @else
                        <p class="text-sm text-slate-600">Pembayaran sudah diproses dengan status {{ $pembayaran->status_verifikasi?->label() ?? '—' }}.</p>
                    @endif
                </section>
                @endif
            </aside>
        </div>
    </section>

    @if ($bolehKelolaTagihan ?? false)
        @push('scripts')
            <script>
                (() => {
                    const disp = document.getElementById('keuangan-edit-nominal-display');
                    const raw = document.getElementById('keuangan-edit-nominal-raw');
                    if (!disp || !raw) return;
                    const fmt = (d) => d.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    const sync = () => {
                        const angka = disp.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
                        raw.value = angka;
                        disp.value = angka ? fmt(angka) : '';
                        disp.setCustomValidity(angka && Number(angka) >= 1 ? '' : 'Nominal tagihan minimal Rp 1.');
                    };
                    disp.addEventListener('input', sync);
                    disp.addEventListener('blur', sync);
                })();
            </script>
        @endpush
    @endif
@endsection

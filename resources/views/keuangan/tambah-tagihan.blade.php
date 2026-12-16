@extends('keuangan.layout')
@section('title', 'Input Tagihan')
@section('content')
    @php
        $daftarTahunAjaran = $daftarTahunAjaran ?? collect();
        $daftarJenisTagihan = $daftarJenisTagihan ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
        $daftarSiswa = $daftarSiswa ?? collect();
        $taAktifId = old('tahun_ajaran_id', $daftarTahunAjaran->firstWhere('aktif', true)?->id);
        $filterPembayaran = \Illuminate\Support\Arr::only((array) request('daftar', []), [
            'q', 'jenis_tagihan_id', 'tahun_ajaran_id', 'rombel_id', 'status', 'page',
        ]);
        $periodeAwal = old('periode_bulan', now('Asia/Jakarta')->format('Y-m'));
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $periodeAwal)) {
            $periodeAwal = substr((string) $periodeAwal, 0, 7);
        }
    @endphp
    <section class="keuangan-content space-y-5">
        @if (request('asal') === 'pembayaran')
            @include('keuangan.partials.back-link', [
                'href' => route('keuangan.pembayaran.index', $filterPembayaran).'#daftar-pembayaran',
                'label' => 'Kembali ke Pembayaran Siswa',
            ])
        @elseif (request('asal') === 'dashboard')
            @include('keuangan.partials.back-link', [
                'href' => route('keuangan.dashboard', request()->only(['jenis', 'q'])),
                'label' => 'Kembali ke Dashboard Keuangan',
            ])
        @endif

        <header class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Input Tagihan</h1>
                <p class="text-sm text-slate-600">Buat tagihan siswa per individu maupun massal per rombel</p>
            </div>
            <a class="action-button inline-flex items-center gap-2" href="{{ route('keuangan.jenis-tagihan.index') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                    <circle cx="8" cy="6" r="1.5" fill="currentColor" stroke="none" />
                    <circle cx="15" cy="12" r="1.5" fill="currentColor" stroke="none" />
                    <circle cx="10" cy="18" r="1.5" fill="currentColor" stroke="none" />
                </svg>
                <span>Kelola Jenis Tagihan</span>
            </a>
        </header>

        @include('keuangan.partials.flash-alert')

        @if ($errors->any())
            <div role="alert" class="rounded-lg border-l-4 border-rose-600 bg-rose-50 p-4 text-sm text-rose-900 shadow-sm">
                <strong class="font-semibold">Periksa kembali isian formulir:</strong>
                <ul class="mt-2 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('keuangan.tagihan.massal') }}" data-confirm-action="bill" id="keuangan-tagihan-form"
            class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Tahun Ajaran</span>
                    <select name="tahun_ajaran_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Pilih tahun ajaran</option>
                        @foreach ($daftarTahunAjaran as $ta)
                            <option value="{{ $ta->id }}" @selected((string) $taAktifId === (string) $ta->id)>
                                {{ $ta->kode }} {{ $ta->aktif ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Jenis Tagihan</span>
                    <select name="jenis_tagihan_id" required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">Pilih jenis tagihan</option>
                        @foreach ($daftarJenisTagihan as $jenis)
                            <option value="{{ $jenis->id }}" data-bulanan="{{ $jenis->bulanan ? '1' : '0' }}"
                                @selected((string) old('jenis_tagihan_id') === (string) $jenis->id)>
                                {{ $jenis->namaTampil() }} ({{ $jenis->bulanan ? 'Bulanan' : 'Sekali Bayar' }})
                            </option>
                        @endforeach
                        <option value="lainnya"
                            data-url-kelola="{{ route('keuangan.jenis-tagihan.index', request()->only(['asal', 'jenis', 'q', 'daftar'])) }}">
                            Lainnya
                        </option>
                    </select>
                </label>

                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Target Rombel (Massal Satu Kelas)</span>
                    <select name="rombel_id"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">— Pilih rombel jika buat massal —</option>
                        @foreach ($daftarRombel as $rombel)
                            <option value="{{ $rombel->id }}" data-tahun="{{ $rombel->tahun_ajaran_id }}"
                                @selected((string) old('rombel_id') === (string) $rombel->id)>
                                {{ $rombel->nama }} {{ $rombel->tahunAjaran ? '— ' . $rombel->tahunAjaran->kode : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Target Siswa Tertentu (Opsional jika Rombel dipilih)</span>
                    <select name="siswa_ids[]"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                        <option value="">— Pilih satu siswa —</option>
                        @foreach ($daftarSiswa as $siswa)
                            @php
                                $namaRombel = $siswa->keanggotaanRombel->sortByDesc('id')->first()?->rombel?->nama;
                            @endphp
                            <option value="{{ $siswa->id }}" @selected(in_array((string) $siswa->id, array_map('strval', (array) old('siswa_ids', [])), true))>
                                {{ $siswa->nama_lengkap }}
                                ({{ $siswa->nisn }})
                                {{ $namaRombel ? ' — ' . $namaRombel : '' }}
                            </option>
                        @endforeach
                    </select>
                </label>



                <label data-monthly-period class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Periode Bulan (Wajib untuk tagihan bulanan)</span>
                    <input name="periode_bulan" type="month" value="{{ $periodeAwal }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                </label>

                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Tanggal Jatuh Tempo</span>
                    <input name="jatuh_tempo" type="date" required
                        value="{{ old('jatuh_tempo', now('Asia/Jakarta')->addDays(14)->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900">
                </label>

                @php
                    $nominalLamaRaw = old('nominal');
                    $nominalLamaAngka = is_numeric($nominalLamaRaw) ? (string) (int) round((float) $nominalLamaRaw) : preg_replace('/\D+/', '', (string) $nominalLamaRaw);
                    $nominalLamaTampil = $nominalLamaAngka !== '' ? number_format((int) $nominalLamaAngka, 0, ',', '.') : '';
                @endphp
                <label class="flex flex-col gap-1.5 text-sm font-medium text-slate-700">
                    <span>Nominal Tagihan (Rp)</span>
                    <div class="keuangan-rupiah-group flex items-stretch overflow-hidden rounded-lg border border-slate-300 bg-white focus-within:border-[#206bc7] focus-within:ring-2 focus-within:ring-[#206bc7]/15">
                        <span class="flex items-center border-r border-slate-200 bg-slate-50 px-3 text-sm font-semibold" style="color: #526a84;">Rp</span>
                        <input id="keuangan-nominal-display" type="text" inputmode="numeric" autocomplete="off" required
                            placeholder="Contoh: 250.000" value="{{ $nominalLamaTampil }}"
                            aria-label="Nominal Tagihan dalam Rupiah"
                            class="w-full border-0 bg-white px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-0"
                            style="border: 0 !important; box-shadow: none !important; border-radius: 0 !important;">
                        <input type="hidden" id="keuangan-nominal-raw" name="nominal" value="{{ $nominalLamaAngka }}">
                    </div>
                </label>


            </div>

            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('keuangan.tagihan.index') }}" class="keuangan-button">
                    Batal
                </a>
                <button type="submit" class="keuangan-button keuangan-button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                    Simpan Tagihan
                </button>
            </div>
        </form>
    </section>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('keuangan-tagihan-form');
                const tahun = form.elements.tahun_ajaran_id;
                const rombel = form.elements.rombel_id;
                const siswa = form.elements.namedItem('siswa_ids[]');
                const jenis = form.elements.jenis_tagihan_id;
                const periode = form.elements.periode_bulan;
                let jenisTerakhir = jenis.value;

                function perbaruiRombel() {
                    for (const option of rombel.options) {
                        if (!option.value) continue;

                        const sesuai = option.dataset.tahun === tahun.value;
                        option.hidden = !sesuai;
                        option.disabled = !sesuai;
                        if (!sesuai && option.selected) rombel.value = '';
                    }
                }

                function perbaruiPeriode() {
                    const bulanan = jenis.selectedOptions[0]?.dataset.bulanan === '1';
                    const fieldPeriode = periode.closest('[data-monthly-period]');
                    fieldPeriode.hidden = !bulanan;
                    fieldPeriode.style.display = bulanan ? '' : 'none';
                    periode.required = bulanan;
                    periode.disabled = !bulanan;
                }

                tahun.addEventListener('change', perbaruiRombel);
                jenis.addEventListener('change', () => {
                    const urlKelola = jenis.selectedOptions[0]?.dataset.urlKelola;
                    if (urlKelola) {
                        jenis.value = jenisTerakhir;
                        window.location.assign(urlKelola);
                        return;
                    }

                    jenisTerakhir = jenis.value;
                    perbaruiPeriode();
                });
                rombel.addEventListener('change', () => {
                    if (rombel.value) siswa.value = '';
                });
                siswa.addEventListener('change', () => {
                    if (siswa.value) rombel.value = '';
                });
                perbaruiRombel();
                perbaruiPeriode();

                const nominalDisplay = document.getElementById('keuangan-nominal-display');
                const nominalRaw = document.getElementById('keuangan-nominal-raw');
                if (nominalDisplay && nominalRaw) {
                    const formatRibuan = (digits) => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                    const sinkronNominal = () => {
                        const sebelum = nominalDisplay.value;
                        const kursor = nominalDisplay.selectionStart ?? sebelum.length;
                        const digitSebelumKursor = sebelum.slice(0, kursor).replace(/\D/g, '').length;

                        const angka = sebelum.replace(/\D/g, '').replace(/^0+(?=\d)/, '');
                        const terformat = angka ? formatRibuan(angka) : '';

                        nominalRaw.value = angka;
                        nominalDisplay.value = terformat;
                        nominalDisplay.setCustomValidity(angka && Number(angka) >= 1 ? '' : 'Nominal tagihan minimal Rp 1.');

                        if (document.activeElement === nominalDisplay) {
                            let pos = 0;
                            let hitung = 0;
                            while (pos < terformat.length && hitung < digitSebelumKursor) {
                                if (/\d/.test(terformat[pos])) hitung++;
                                pos++;
                            }
                            nominalDisplay.setSelectionRange(pos, pos);
                        }
                    };

                    nominalDisplay.addEventListener('input', sinkronNominal);
                    nominalDisplay.addEventListener('blur', sinkronNominal);
                    if (nominalDisplay.value) sinkronNominal();
                }
            })();
        </script>
    @endpush
@endsection

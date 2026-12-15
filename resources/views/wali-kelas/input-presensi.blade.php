@extends('wali-kelas.layout')
@section('title', 'Input Presensi Harian Siswa')

@section('content')
    @php
        $tanggalAktif = (string) ($tanggal ?? request('tanggal', date('Y-m-d')));
        $daftarRombel = collect($daftarRombel ?? []);
        $daftarSiswa = collect($daftarSiswa ?? []);
        $rekapHarian = collect($rekapHarian ?? []);
        $opsiStatus = $opsiStatus ?? [
            'hadir' => 'Hadir',
            'izin' => 'Izin',
            'sakit' => 'Sakit',
            'alpa' => 'Alpa',
        ];

        $rombelAktif = $rombelTerpilih ?? ($rombel ?? ($daftarRombel->first() ?? null));
        $rombelNama = is_object($rombelAktif)
            ? $rombelAktif->nama ?? ($rombelLabel ?? '-')
            : (is_array($rombelAktif)
                ? $rombelAktif['nama'] ?? ($rombelLabel ?? '-')
                : $rombelLabel ?? '-');
        $rombelAktifId = is_object($rombelAktif)
            ? (int) ($rombelAktif->id ?? 0)
            : (is_array($rombelAktif)
                ? (int) ($rombelAktif['id'] ?? 0)
                : 0);

        $ambilStatusKode = static function ($item): string {
            $st = is_object($item) ? $item->status ?? null : (is_array($item) ? $item['status'] ?? null : null);
            if (is_object($st) && property_exists($st, 'value')) {
                return (string) $st->value;
            }
            return (string) ($st ?? '');
        };

        $ambilPresensiSiswaHariIni = static function ($siswa) use ($tanggalAktif): ?object {
            $raw = is_object($siswa)
                ? $siswa->presensiSiswa ?? ($siswa->presensi_siswa ?? ($siswa->presensi ?? []))
                : (is_array($siswa)
                    ? $siswa['presensiSiswa'] ?? ($siswa['presensi_siswa'] ?? ($siswa['presensi'] ?? []))
                    : []);

            $koleksi = collect($raw)->filter(function ($p) use ($tanggalAktif) {
                $tgl = is_object($p) ? $p->tanggal ?? null : (is_array($p) ? $p['tanggal'] ?? null : null);
                if (!$tgl) {
                    return true;
                }
                try {
                    return \Carbon\Carbon::parse((string) $tgl)->format('Y-m-d') === $tanggalAktif;
                } catch (\Throwable) {
                    return substr((string) $tgl, 0, 10) === $tanggalAktif;
                }
            });

            $first = $koleksi->first();
            if (is_object($first)) {
                return $first;
            }
            if (is_array($first)) {
                return (object) $first;
            }

            return null;
        };

        if ($rekapHarian->isNotEmpty()) {
            $jumlahHadir = $rekapHarian->filter(fn($p) => $ambilStatusKode($p) === 'hadir')->count();
            $jumlahIzin = $rekapHarian->filter(fn($p) => $ambilStatusKode($p) === 'izin')->count();
            $jumlahSakit = $rekapHarian->filter(fn($p) => $ambilStatusKode($p) === 'sakit')->count();
            $jumlahAlpa = $rekapHarian->filter(fn($p) => $ambilStatusKode($p) === 'alpa')->count();
        } else {
            $statusPerSiswa = $daftarSiswa->map(function ($s) use ($ambilPresensiSiswaHariIni) {
                $p = $ambilPresensiSiswaHariIni($s);
                if (!$p) {
                    return 'hadir';
                }
                $st = $p->status ?? 'hadir';
                return is_object($st) && property_exists($st, 'value') ? (string) $st->value : (string) $st;
            });
            $jumlahHadir = $statusPerSiswa->filter(fn($st) => $st === 'hadir')->count();
            $jumlahIzin = $statusPerSiswa->filter(fn($st) => $st === 'izin')->count();
            $jumlahSakit = $statusPerSiswa->filter(fn($st) => $st === 'sakit')->count();
            $jumlahAlpa = $statusPerSiswa->filter(fn($st) => $st === 'alpa')->count();
        }

        $urlIndex = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.siswa.index')
            ? route('wali_kelas.presensi.siswa.index')
            : url('/wali-kelas/presensi/siswa');
        $urlStore = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.siswa.store')
            ? route('wali_kelas.presensi.siswa.store')
            : url('/wali-kelas/presensi/siswa');
        $urlRekap = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
            ? route('wali_kelas.presensi.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi-absensi.index')
                ? route('wali_kelas.presensi-absensi.index')
                : url('/wali-kelas/presensi-absensi'));

        try {
            $tanggalLabel = \Carbon\Carbon::parse($tanggalAktif)->locale('id')->translatedFormat('d F Y');
        } catch (\Throwable) {
            $tanggalLabel = $tanggalAktif;
        }
    @endphp

    <section class="wali-section">
        <header class="wali-page-heading">
            <div>
                <h1>Input Presensi Harian Siswa</h1>
                <p>Pencatatan kehadiran harian siswa{{ $rombelNama !== '-' ? ' kelas ' . $rombelNama : '' }} pada
                    tanggal <strong>{{ $tanggalLabel }}</strong></p>
            </div>

            <a href="{{ $urlRekap }}" class="wali-btn-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke Rekapitulasi</span>
            </a>
        </header>

        @if (session('status'))
            <div class="wali-alert wali-alert--ok" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="wali-alert wali-alert--err" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="wali-card" aria-label="Pilih tanggal dan rombel presensi">
            <div class="wali-card-body">
                <form method="GET" action="{{ $urlIndex }}" class="wali-inline-filter">
                    <div class="wali-field-group">
                        <label for="tanggal_filter">Tanggal Presensi</label>
                        <input id="tanggal_filter" type="date" name="tanggal" value="{{ $tanggalAktif }}" required>
                    </div>

                    @if ($daftarRombel->count() > 1)
                        <div class="wali-field-group">
                            <label for="rombel_id">Rombel / Kelas Binaan</label>
                            <select id="rombel_id" name="rombel_id">
                                @foreach ($daftarRombel as $itemRombel)
                                    @php
                                        $rId = is_object($itemRombel)
                                            ? (int) ($itemRombel->id ?? 0)
                                            : (int) ($itemRombel['id'] ?? 0);
                                        $rNama = is_object($itemRombel)
                                            ? $itemRombel->nama ?? '-'
                                            : $itemRombel['nama'] ?? '-';
                                        $rTaKode = is_object($itemRombel)
                                            ? $itemRombel->tahunAjaran?->kode ?? null
                                            : $itemRombel['tahun_ajaran']['kode'] ?? null;
                                    @endphp
                                    <option value="{{ $rId }}" @selected($rombelAktifId === $rId)>
                                        {{ $rNama }}{{ $rTaKode ? ' (' . $rTaKode . ')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @elseif ($rombelNama !== '-')
                        <div class="wali-field-group">
                            <span class="wali-field-label">Kelas Binaan</span>
                            <span class="wali-rombel-badge">{{ $rombelNama }}</span>
                            @if ($rombelAktifId > 0)
                                <input type="hidden" name="rombel_id" value="{{ $rombelAktifId }}">
                            @endif
                        </div>
                    @endif

                    <button type="submit" class="wali-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                            <path d="M3 3v5h5" />
                            <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16" />
                            <path d="M16 16h5v5" />
                        </svg>
                        <span>Muat Daftar Siswa</span>
                    </button>
                </form>
            </div>
        </section>

        <section class="wali-kpi-grid wali-kpi-grid--4" aria-label="Ringkasan presensi hari terpilih">
            <article class="wali-kpi-card">
                <span class="wali-kpi-dot is-hadir" aria-hidden="true"></span>
                <div class="wali-kpi-meta">
                    <span>HADIR</span>
                    <strong><span data-presensi-count="hadir">{{ $jumlahHadir }}</span> <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-dot is-izin" aria-hidden="true"></span>
                <div class="wali-kpi-meta">
                    <span>IZIN</span>
                    <strong><span data-presensi-count="izin">{{ $jumlahIzin }}</span> <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-dot is-sakit" aria-hidden="true"></span>
                <div class="wali-kpi-meta">
                    <span>SAKIT</span>
                    <strong><span data-presensi-count="sakit">{{ $jumlahSakit }}</span> <small>Siswa</small></strong>
                </div>
            </article>

            <article class="wali-kpi-card">
                <span class="wali-kpi-dot is-alpa" aria-hidden="true"></span>
                <div class="wali-kpi-meta">
                    <span>ALPA</span>
                    <strong><span data-presensi-count="alpa">{{ $jumlahAlpa }}</span> <small>Siswa</small></strong>
                </div>
            </article>
        </section>

        <form method="POST" action="{{ $urlStore }}" class="wali-card" aria-labelledby="formPresensiTitle">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggalAktif }}">
            @if ($rombelAktifId > 0)
                <input type="hidden" name="rombel_id" value="{{ $rombelAktifId }}">
            @endif

            <header class="wali-card-head">
                <h2 id="formPresensiTitle">Daftar Presensi Siswa ({{ $daftarSiswa->count() }} Siswa)</h2>
                @if ($daftarSiswa->isNotEmpty())
                    <button type="button" id="btnSetSemuaHadir" class="wali-btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                            <polyline points="22 4 12 14.01 9 11.01" />
                        </svg>
                        <span>Set Semua Hadir</span>
                    </button>
                @endif
            </header>

            <div class="wali-table-wrap">
                <table class="wali-table">
                    <thead>
                        <tr>
                            <th class="is-center" style="width:52px;">No</th>
                            <th>NIS / NISN</th>
                            <th>Nama Siswa</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarSiswa as $idx => $siswa)
                            @php
                                $presensiHariIni = $ambilPresensiSiswaHariIni($siswa);

                                $siswaId = is_object($siswa)
                                    ? $siswa->id ?? null
                                    : (is_array($siswa)
                                        ? $siswa['id'] ?? null
                                        : null);
                                $nisSiswa = is_object($siswa)
                                    ? $siswa->nis ?? '-'
                                    : (is_array($siswa)
                                        ? $siswa['nis'] ?? '-'
                                        : '-');
                                $nisnSiswa = is_object($siswa)
                                    ? $siswa->nisn ?? '-'
                                    : (is_array($siswa)
                                        ? $siswa['nisn'] ?? '-'
                                        : '-');
                                $namaSiswa = is_object($siswa)
                                    ? $siswa->nama_lengkap ?? '-'
                                    : (is_array($siswa)
                                        ? $siswa['nama_lengkap'] ?? '-'
                                        : '-');

                                $statusRaw = $presensiHariIni->status ?? null;
                                $statusNilai =
                                    is_object($statusRaw) && property_exists($statusRaw, 'value')
                                        ? (string) $statusRaw->value
                                        : (string) ($statusRaw ?? 'hadir');

                                $statusDefault =
                                    old("presensi.$idx.status") ?? ($statusNilai !== '' ? $statusNilai : 'hadir');
                                $keteranganDefault =
                                    old("presensi.$idx.keterangan") ?? (string) ($presensiHariIni->keterangan ?? '');
                            @endphp
                            <tr>
                                <td class="is-center">{{ $idx + 1 }}</td>
                                <td>{{ $nisSiswa }} / {{ $nisnSiswa }}</td>
                                <td>
                                    <strong>{{ $namaSiswa }}</strong>
                                    <input type="hidden" name="presensi[{{ $idx }}][siswa_id]"
                                        value="{{ $siswaId }}">
                                </td>
                                <td>
                                    <div class="wali-radio-group" role="radiogroup"
                                        aria-label="Status kehadiran {{ $namaSiswa }}">
                                        @foreach ($opsiStatus as $kodeStatus => $labelStatus)
                                            <label class="wali-radio-pill is-{{ $kodeStatus }}">
                                                <input type="radio" name="presensi[{{ $idx }}][status]"
                                                    value="{{ $kodeStatus }}" @checked($statusDefault === $kodeStatus)
                                                    @required($loop->first)>
                                                <span>{{ $labelStatus }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="presensi[{{ $idx }}][keterangan]"
                                        class="wali-ket-input" value="{{ $keteranganDefault }}"
                                        placeholder="Opsional (mis. izin ortu / surat dokter)">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="wali-empty-cell">
                                    <strong>Belum Ada Siswa Terdaftar pada Rombel</strong>
                                    <p>Pastikan siswa sudah ditempatkan ke rombel kelas pada tahun ajaran aktif.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="wali-card-foot">
                <span>Pilih status kehadiran siswa (Hadir / Izin / Sakit / Alpa), lalu klik <strong>Simpan
                        Presensi</strong>.</span>
                @if ($daftarSiswa->isNotEmpty())
                    <button type="submit" class="wali-btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Presensi</span>
                    </button>
                @endif
            </footer>
        </form>
    </section>

    <script>
        (function() {
            const updateCounts = () => {
                const totals = { hadir: 0, izin: 0, sakit: 0, alpa: 0 };
                document.querySelectorAll('input[type="radio"][name^="presensi["]:checked').forEach((radio) => {
                    if (Object.prototype.hasOwnProperty.call(totals, radio.value)) {
                        totals[radio.value] += 1;
                    }
                });
                Object.entries(totals).forEach(([key, count]) => {
                    const el = document.querySelector('[data-presensi-count="' + key + '"]');
                    if (el) el.textContent = String(count);
                });
            };

            document.getElementById('btnSetSemuaHadir')?.addEventListener('click', function() {
                document.querySelectorAll('input[type="radio"][value="hadir"]').forEach(function(radio) {
                    radio.checked = true;
                });
                updateCounts();
            });

            document.addEventListener('change', function(event) {
                if (event.target instanceof HTMLInputElement && event.target.type === 'radio' && event.target.name.startsWith('presensi[')) {
                    updateCounts();
                }
            });
        })();
    </script>
@endsection

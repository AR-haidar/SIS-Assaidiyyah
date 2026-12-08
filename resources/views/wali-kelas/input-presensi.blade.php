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
        $urlRekap = \Illuminate\Support\Facades\Route::has('wali_kelas.presensi-absensi.index')
            ? route('wali_kelas.presensi-absensi.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index')
                ? route('wali_kelas.presensi.index')
                : url('/wali-kelas/presensi-absensi'));

        try {
            $tanggalLabel = \Carbon\Carbon::parse($tanggalAktif)->translatedFormat('d M Y');
        } catch (\Throwable) {
            $tanggalLabel = $tanggalAktif;
        }
    @endphp

    <style>
        .wali-input-presensi-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .wali-input-presensi-page .wali-page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .wali-input-presensi-page .wali-page-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-input-presensi-page .wali-page-head p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .wali-input-presensi-page .wali-stat-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .wali-input-presensi-page .wali-stat-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .wali-input-presensi-page .wali-stat-dot {
            width: 12px;
            height: 12px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .wali-input-presensi-page .wali-stat-dot.is-hadir {
            background: #10b981;
        }

        .wali-input-presensi-page .wali-stat-dot.is-izin {
            background: #3b82f6;
        }

        .wali-input-presensi-page .wali-stat-dot.is-sakit {
            background: #f59e0b;
        }

        .wali-input-presensi-page .wali-stat-dot.is-alpa {
            background: #ef4444;
        }

        .wali-input-presensi-page .wali-stat-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .wali-input-presensi-page .wali-stat-text span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .wali-input-presensi-page .wali-stat-text strong {
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .wali-input-presensi-page .wali-panel {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .wali-input-presensi-page .wali-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-input-presensi-page .wali-panel-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-input-presensi-page .wali-panel-body {
            padding: 18px 20px;
        }

        .wali-input-presensi-page .wali-filter-form {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            gap: 12px;
        }

        .wali-input-presensi-page .wali-filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
            min-width: 170px;
        }

        .wali-input-presensi-page .wali-filter-group label {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            color: #475569;
        }

        .wali-input-presensi-page .wali-filter-group select,
        .wali-input-presensi-page .wali-filter-group input {
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .wali-input-presensi-page .wali-filter-group select:focus,
        .wali-input-presensi-page .wali-filter-group input:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .wali-input-presensi-page .wali-rombel-badge {
            display: inline-flex;
            align-items: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
            font-weight: 600;
        }

        .wali-input-presensi-page .wali-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #1d4ed8;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .wali-input-presensi-page .wali-btn-primary:hover {
            background: #1e40af;
        }

        .wali-input-presensi-page .wali-btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .wali-input-presensi-page .wali-btn-reset:hover {
            background: #f1f5f9;
        }

        .wali-input-presensi-page .wali-alert-ok {
            padding: 12px 16px;
            border: 1px solid #a7f3d0;
            border-radius: 12px;
            background: #ecfdf5;
            color: #065f46;
            font-size: 13px;
            font-weight: 600;
        }

        .wali-input-presensi-page .wali-alert-err {
            padding: 12px 16px;
            border: 1px solid #fecaca;
            border-radius: 12px;
            background: #fef2f2;
            color: #991b1b;
            font-size: 13px;
        }

        .wali-input-presensi-page .wali-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .wali-input-presensi-page table.wali-grid-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .wali-input-presensi-page table.wali-grid-table thead th {
            padding: 11px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #475569;
            white-space: nowrap;
        }

        .wali-input-presensi-page table.wali-grid-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .wali-input-presensi-page table.wali-grid-table tbody tr:hover {
            background: #f8fafc;
        }

        .wali-input-presensi-page .wali-radio-group {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .wali-input-presensi-page .wali-radio-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            font-size: 12.5px;
            font-weight: 500;
            color: #1e293b;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .wali-input-presensi-page .wali-radio-pill:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .wali-input-presensi-page .wali-radio-pill input[type="radio"] {
            margin: 0;
            accent-color: #1d4ed8;
            cursor: pointer;
        }

        .wali-input-presensi-page .wali-radio-pill:has(input[type="radio"]:checked) {
            background: #eff6ff;
            border-color: #2563eb;
            color: #1e3a8a;
            font-weight: 600;
        }

        .wali-input-presensi-page .wali-ket-input {
            width: 100%;
            min-width: 180px;
            min-height: 36px;
            padding: 0 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .wali-input-presensi-page .wali-ket-input:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
        }

        .wali-input-presensi-page .wali-empty-state {
            padding: 36px 16px;
            text-align: center;
        }

        .wali-input-presensi-page .wali-empty-state strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .wali-input-presensi-page .wali-empty-state p {
            margin: 0 auto;
            max-width: 420px;
            font-size: 13px;
            color: #64748b;
        }

        .wali-input-presensi-page .wali-panel-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #64748b;
        }

        @media (max-width: 1024px) {
            .wali-input-presensi-page .wali-stat-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .wali-input-presensi-page .wali-stat-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="wali-input-presensi-page">
        <header class="wali-page-head">
            <div>
                <h1>Input Presensi Harian Siswa</h1>
                <p>Pencatatan kehadiran harian siswa{{ $rombelNama !== '-' ? ' kelas ' . $rombelNama : '' }} pada tanggal
                    <strong>{{ $tanggalLabel }}</strong>
                </p>
            </div>

            <a href="{{ $urlRekap }}" class="wali-btn-reset">Kembali ke Rekapitulasi</a>
        </header>

        @if (session('status'))
            <div class="wali-alert-ok" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="wali-alert-err" role="alert">
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="wali-panel" aria-label="Pilih tanggal dan rombel presensi">
            <div class="wali-panel-body">
                <form method="GET" action="{{ $urlIndex }}" class="wali-filter-form">
                    <div class="wali-filter-group">
                        <label for="tanggal_filter">Tanggal Presensi</label>
                        <input id="tanggal_filter" type="date" name="tanggal" value="{{ $tanggalAktif }}" required>
                    </div>

                    @if ($daftarRombel->count() > 1)
                        <div class="wali-filter-group">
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
                        <div class="wali-filter-group">
                            <span
                                style="font-size:11.5px;font-weight:700;letter-spacing:0.03em;text-transform:uppercase;color:#475569;">
                                Kelas Binaan
                            </span>
                            <span class="wali-rombel-badge">{{ $rombelNama }}</span>
                            @if ($rombelAktifId > 0)
                                <input type="hidden" name="rombel_id" value="{{ $rombelAktifId }}">
                            @endif
                        </div>
                    @endif

                    <button type="submit" class="wali-btn-primary">Muat Daftar Siswa</button>
                </form>
            </div>
        </section>

        <section class="wali-stat-row" aria-label="Ringkasan presensi hari terpilih">
            <div class="wali-stat-box">
                <span class="wali-stat-dot is-hadir" aria-hidden="true"></span>
                <div class="wali-stat-text">
                    <span>Hadir</span>
                    <strong>{{ $jumlahHadir }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-dot is-izin" aria-hidden="true"></span>
                <div class="wali-stat-text">
                    <span>Izin</span>
                    <strong>{{ $jumlahIzin }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-dot is-sakit" aria-hidden="true"></span>
                <div class="wali-stat-text">
                    <span>Sakit</span>
                    <strong>{{ $jumlahSakit }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-dot is-alpa" aria-hidden="true"></span>
                <div class="wali-stat-text">
                    <span>Alpa</span>
                    <strong>{{ $jumlahAlpa }} Siswa</strong>
                </div>
            </div>
        </section>

        <form method="POST" action="{{ $urlStore }}" class="wali-panel" aria-labelledby="formPresensiTitle">
            @csrf
            <input type="hidden" name="tanggal" value="{{ $tanggalAktif }}">
            @if ($rombelAktifId > 0)
                <input type="hidden" name="rombel_id" value="{{ $rombelAktifId }}">
            @endif

            <header class="wali-panel-head">
                <h2 id="formPresensiTitle">Daftar Presensi Siswa ({{ $daftarSiswa->count() }} Siswa)</h2>
                <button type="button" id="btnSetSemuaHadir" class="wali-btn-reset">Set Semua Hadir</button>
            </header>

            <div class="wali-table-wrap">
                <table class="wali-grid-table">
                    <thead>
                        <tr>
                            <th style="width:52px;">No</th>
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
                                <td>{{ $idx + 1 }}</td>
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
                                            <label class="wali-radio-pill">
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
                                <td colspan="5" class="wali-empty-state">
                                    <strong>Belum Ada Siswa Terdaftar pada Rombel</strong>
                                    <p>Pastikan siswa sudah ditempatkan ke rombel kelas pada tahun ajaran aktif.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="wali-panel-foot">
                <span>Pilih status kehadiran siswa (Hadir / Izin / Sakit / Alpa), lalu klik <strong>Simpan
                        Presensi</strong>.</span>
                @if ($daftarSiswa->isNotEmpty())
                    <button type="submit" class="wali-btn-primary">Simpan Presensi</button>
                @endif
            </footer>
        </form>
    </section>

    <script>
        document.getElementById('btnSetSemuaHadir')?.addEventListener('click', function() {
            document.querySelectorAll('input[type="radio"][value="hadir"]').forEach(function(radio) {
                radio.checked = true;
            });
        });
    </script>
@endsection

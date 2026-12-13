@extends('wali-kelas.layout')
@section('title', 'Data Siswa Kelas Binaan')

@section('content')
    @php
        $rombelLabel = $rombelLabel ?? ($rombel->nama ?? 'Kelas -');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($tahunAjaran->kode ?? ($tahunAjaran->nama ?? ($rombel?->tahunAjaran?->kode ?? '-')));
        $semesterLabel = $semesterLabel ?? ($semester->nama ?? 'Semester Ganjil');

        $daftarSiswa = $daftarSiswa ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;

        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count(),
            'laki_laki' => $daftarSiswa
                ->filter(function ($s) {
                    $jk = is_object($s->jenis_kelamin ?? null)
                        ? $s->jenis_kelamin->value ?? ''
                        : (string) ($s->jenis_kelamin ?? '');
                    return in_array(strtolower($jk), ['laki-laki', 'l'], true);
                })
                ->count(),
            'perempuan' => $daftarSiswa
                ->filter(function ($s) {
                    $jk = is_object($s->jenis_kelamin ?? null)
                        ? $s->jenis_kelamin->value ?? ''
                        : (string) ($s->jenis_kelamin ?? '');
                    return in_array(strtolower($jk), ['perempuan', 'p'], true);
                })
                ->count(),
        ];

        $filterSearch = (string) request('search', '');
        $filterStatus = (string) request('status', 'all');
        $filterGender = (string) request('gender', 'all');

        $indexUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.index')
            ? route('wali_kelas.siswa.index')
            : (\Illuminate\Support\Facades\Route::has('wali_kelas.data_siswa.index')
                ? route('wali_kelas.data_siswa.index')
                : url('/wali-kelas/data-siswa'));
    @endphp

    <style>
        .wali-siswa-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .wali-siswa-page .wali-page-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .wali-siswa-page .wali-page-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-siswa-page .wali-page-head p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .wali-siswa-page .wali-stat-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            width: 100%;
        }

        .wali-siswa-page .wali-stat-box {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .wali-siswa-page .wali-stat-ico {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            flex-shrink: 0;
        }

        .wali-siswa-page .wali-stat-ico.is-sky {
            background: #f0f9ff;
            color: #0284c7;
        }

        .wali-siswa-page .wali-stat-ico.is-rose {
            background: #fff1f2;
            color: #e11d48;
        }

        .wali-siswa-page .wali-stat-text {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .wali-siswa-page .wali-stat-text span {
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #64748b;
        }

        .wali-siswa-page .wali-stat-text strong {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .wali-siswa-page .wali-panel {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .wali-siswa-page .wali-panel-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-siswa-page .wali-panel-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-siswa-page .wali-panel-body {
            padding: 18px 20px;
        }

        .wali-siswa-page .wali-filter-form {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr) minmax(0, 1fr) auto auto;
            gap: 10px;
            align-items: center;
        }

        .wali-siswa-page .wali-field {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .wali-siswa-page .wali-field svg {
            position: absolute;
            left: 12px;
            color: #94a3b8;
            pointer-events: none;
        }

        .wali-siswa-page .wali-field input,
        .wali-siswa-page .wali-field select {
            width: 100%;
            box-sizing: border-box;
            min-height: 40px;
            padding: 0 12px 0 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13px;
            color: #0f172a;
        }

        .wali-siswa-page .wali-field input:focus,
        .wali-siswa-page .wali-field select:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .wali-siswa-page .wali-btn-primary {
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
            cursor: pointer;
            white-space: nowrap;
        }

        .wali-siswa-page .wali-btn-primary:hover {
            background: #1e40af;
        }

        .wali-siswa-page .wali-btn-reset {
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
            white-space: nowrap;
        }

        .wali-siswa-page .wali-btn-reset:hover {
            background: #f1f5f9;
        }

        .wali-siswa-page .wali-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .wali-siswa-page table.wali-grid-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .wali-siswa-page table.wali-grid-table thead th {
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

        .wali-siswa-page table.wali-grid-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .wali-siswa-page table.wali-grid-table tbody tr:hover {
            background: #f8fafc;
        }

        .wali-siswa-page .wali-action-group {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .wali-siswa-page .wali-action-link,
        .wali-siswa-page .wali-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            line-height: 1.25;
        }

        .wali-siswa-page .wali-detail-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
        }

        .wali-siswa-page .wali-detail-btn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .wali-siswa-page .wali-action-link {
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .wali-siswa-page .wali-action-link:hover {
            background: #dbeafe;
        }

        .wali-siswa-page .wali-empty-state {
            padding: 40px 16px;
            text-align: center;
        }

        .wali-siswa-page .wali-empty-state strong {
            display: block;
            margin-bottom: 4px;
            font-size: 14.5px;
            color: #0f172a;
        }

        .wali-siswa-page .wali-empty-state p {
            margin: 0 auto;
            max-width: 440px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .wali-siswa-page .wali-panel-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #64748b;
        }

        .wali-detail-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.5);
        }

        .wali-detail-backdrop.is-open {
            display: flex;
        }

        .wali-detail-modal {
            width: 100%;
            max-width: 600px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .wali-detail-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .wali-detail-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
        }

        .wali-detail-head p {
            margin: 3px 0 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .wali-detail-close {
            padding: 5px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .wali-detail-close:hover {
            background: #f1f5f9;
        }

        .wali-detail-body {
            padding: 18px 20px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .wali-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .wali-detail-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .wali-detail-item.is-full {
            grid-column: 1 / -1;
        }

        .wali-detail-item span {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .wali-detail-item strong {
            font-size: 13.5px;
            font-weight: 600;
            color: #0f172a;
            word-break: break-word;
        }

        @media (max-width: 1024px) {
            .wali-siswa-page .wali-stat-row {
                grid-template-columns: 1fr;
            }

            .wali-siswa-page .wali-filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {

            .wali-siswa-page .wali-filter-form,
            .wali-detail-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="wali-siswa-page">
        <header class="wali-page-head">
            <div>
                <h1>Data Siswa Kelas Binaan</h1>
                <p>Daftar peserta didik pada {{ $rombelLabel }} &bull; Tahun Ajaran {{ $tahunAjaranLabel }}
                    ({{ $semesterLabel }})</p>
            </div>
        </header>

        <section class="wali-stat-row" aria-label="Ringkasan data siswa">
            <div class="wali-stat-box">
                <span class="wali-stat-ico" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Total Siswa</span>
                    <strong>{{ $statistik['total'] ?? 0 }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-ico is-sky" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Siswa Laki-laki</span>
                    <strong>{{ $statistik['laki_laki'] ?? 0 }} Siswa</strong>
                </div>
            </div>

            <div class="wali-stat-box">
                <span class="wali-stat-ico is-rose" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                </span>
                <div class="wali-stat-text">
                    <span>Siswa Perempuan</span>
                    <strong>{{ $statistik['perempuan'] ?? 0 }} Siswi</strong>
                </div>
            </div>
        </section>

        <section class="wali-panel" aria-label="Filter dan daftar siswa kelas binaan">
            <header class="wali-panel-head">
                <h2>Filter &amp; Daftar Siswa</h2>
            </header>

            <div class="wali-panel-body" style="padding-bottom:14px;">
                <form method="GET" action="{{ $indexUrl }}" class="wali-filter-form" aria-label="Filter data siswa">
                    <label class="wali-field">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input id="studentSearch" type="search" name="search" value="{{ $filterSearch }}"
                            placeholder="Cari nama siswa atau NISN..." aria-label="Cari nama siswa atau NISN">
                    </label>

                    <label class="wali-field">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16l-6 7v6l-4 3v-9z" />
                        </svg>
                        <select id="studentStatus" name="status" aria-label="Filter status kesiswaan">
                            <option value="all" @selected($filterStatus === 'all')>Semua Status Kesiswaan</option>
                            <option value="aktif" @selected($filterStatus === 'aktif')>Aktif</option>
                            <option value="pindah" @selected($filterStatus === 'pindah')>Pindah</option>
                            <option value="lulus" @selected($filterStatus === 'lulus')>Lulus</option>
                        </select>
                    </label>

                    <label class="wali-field">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                        </svg>
                        <select id="studentGender" name="gender" aria-label="Filter jenis kelamin">
                            <option value="all" @selected($filterGender === 'all')>Jenis Kelamin (Semua)</option>
                            <option value="laki-laki" @selected($filterGender === 'laki-laki')>Laki-laki</option>
                            <option value="perempuan" @selected($filterGender === 'perempuan')>Perempuan</option>
                        </select>
                    </label>

                    <button class="wali-btn-primary" type="submit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3" />
                        </svg>
                        <span>Terapkan Filter</span>
                    </button>

                    <a class="wali-btn-reset" id="resetStudentFilters" href="{{ $indexUrl }}">Reset</a>
                </form>
            </div>

            <div class="wali-table-wrap">
                <table class="wali-grid-table">
                    <thead>
                        <tr>
                            <th style="width:52px;">No</th>
                            <th>Nama Siswa</th>
                            <th>NISN</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarSiswa as $i => $siswa)
                            @php
                                $noUrut = $isPaginator ? $daftarSiswa->firstItem() + $i : $i + 1;
                                $kelasSiswa =
                                    $siswa->rombel_nama ??
                                    (optional($siswa->keanggotaanRombel->first()?->rombel)->nama ?? $rombelLabel);
                                $statusLabel =
                                    $siswa->status_kesiswaan_nama ??
                                    ($siswa->statusKesiswaan?->nama ??
                                        ($siswa->status_data?->label() ?? ($siswa->status_data?->value ?? 'Aktif')));

                                $jkRaw = is_object($siswa->jenis_kelamin ?? null)
                                    ? $siswa->jenis_kelamin->value ?? ''
                                    : (string) ($siswa->jenis_kelamin ?? '');
                                $jkLabel = match (strtolower($jkRaw)) {
                                    'l', 'laki-laki' => 'Laki-laki',
                                    'p', 'perempuan' => 'Perempuan',
                                    default => $jkRaw !== '' ? $jkRaw : '-',
                                };

                                $ttl = collect([
                                    $siswa->tempat_lahir ?? null,
                                    !empty($siswa->tanggal_lahir)
                                        ? (is_object($siswa->tanggal_lahir) &&
                                        method_exists($siswa->tanggal_lahir, 'translatedFormat')
                                            ? $siswa->tanggal_lahir->translatedFormat('d M Y')
                                            : \Illuminate\Support\Carbon::parse(
                                                $siswa->tanggal_lahir,
                                            )->translatedFormat('d M Y'))
                                        : null,
                                ])
                                    ->filter()
                                    ->implode(', ');

                                $detailUrl = \Illuminate\Support\Facades\Route::has('wali_kelas.siswa.show')
                                    ? route('wali_kelas.siswa.show', $siswa->getKey())
                                    : null;
                            @endphp
                            <tr>
                                <td>{{ $noUrut }}</td>
                                <td><strong>{{ $siswa->nama_lengkap ?? '-' }}</strong></td>
                                <td>{{ $siswa->nisn ?? '-' }}</td>
                                <td>{{ $kelasSiswa }}</td>
                                <td>{{ $statusLabel }}</td>
                                <td>
                                    <div class="wali-action-group">
                                        @if ($detailUrl)
                                            <a class="wali-detail-btn" href="{{ $detailUrl }}">Detail</a>
                                        @else
                                            <button type="button" class="wali-detail-btn" data-buka-detail-siswa
                                                data-nama="{{ $siswa->nama_lengkap ?? '-' }}"
                                                data-nisn="{{ $siswa->nisn ?? '-' }}"
                                                data-nik="{{ $siswa->nik ?? '-' }}" data-kelas="{{ $kelasSiswa }}"
                                                data-status="{{ $statusLabel }}" data-jk="{{ $jkLabel }}"
                                                data-ttl="{{ $ttl !== '' ? $ttl : '-' }}"
                                                data-hp="{{ $siswa->no_whatsapp_orang_tua ?? ($siswa->no_hp ?? '-') }}"
                                                data-ayah="{{ $siswa->nama_ayah ?? '-' }}"
                                                data-ibu="{{ $siswa->nama_ibu ?? '-' }}"
                                                data-wali="{{ $siswa->nama_wali ?? '-' }}"
                                                data-alamat="{{ $siswa->alamat ?? '-' }}">
                                                Detail
                                            </button>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('wali_kelas.presensi.index'))
                                            <a class="wali-action-link"
                                                href="{{ route('wali_kelas.presensi.index', ['siswa_id' => $siswa->getKey()]) }}">Presensi</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="wali-empty-state">
                                    <strong>Belum Ada Data Siswa Dimuat</strong>
                                    <p>Daftar peserta didik kelas binaan akan disinkronkan langsung dari basis data
                                        kesiswaan madrasah.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="wali-panel-foot">
                <span>
                    Menampilkan
                    <strong>{{ $daftarSiswa->count() }}</strong>{{ $isPaginator ? ' dari ' . $daftarSiswa->total() : '' }}
                    siswa
                </span>
                @if ($isPaginator && $daftarSiswa->hasPages())
                    <div>{{ $daftarSiswa->withQueryString()->links() }}</div>
                @endif
            </footer>
        </section>
    </section>

    <div id="waliDetailSiswaModal" class="wali-detail-backdrop" role="dialog" aria-modal="true"
        aria-labelledby="waliDetailSiswaNama">
        <div class="wali-detail-modal">
            <div class="wali-detail-head">
                <div>
                    <h3 id="waliDetailSiswaNama">Detail Data Siswa</h3>
                    <p id="waliDetailSiswaSub"></p>
                </div>
                <button type="button" id="waliDetailSiswaTutup" class="wali-detail-close" aria-label="Tutup">
                    Tutup
                </button>
            </div>
            <div class="wali-detail-body">
                <div class="wali-detail-grid">
                    <div class="wali-detail-item">
                        <span>NISN</span>
                        <strong id="detailNisn">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>NIK</span>
                        <strong id="detailNik">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>Jenis Kelamin</span>
                        <strong id="detailJk">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>Status Kesiswaan</span>
                        <strong id="detailStatus">-</strong>
                    </div>
                    <div class="wali-detail-item is-full">
                        <span>Tempat, Tanggal Lahir</span>
                        <strong id="detailTtl">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>Nama Ayah</span>
                        <strong id="detailAyah">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>Nama Ibu</span>
                        <strong id="detailIbu">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>Nama Wali</span>
                        <strong id="detailWali">-</strong>
                    </div>
                    <div class="wali-detail-item">
                        <span>No. WA / Telepon</span>
                        <strong id="detailHp">-</strong>
                    </div>
                    <div class="wali-detail-item is-full">
                        <span>Alamat</span>
                        <strong id="detailAlamat">-</strong>
                    </div>
                    <x-sidebar-logout />
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const modal = document.getElementById('waliDetailSiswaModal');
            const tutupBtn = document.getElementById('waliDetailSiswaTutup');
            if (!modal || !tutupBtn) return;

            const setText = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val || '-';
            };

            const tutupModal = () => modal.classList.remove('is-open');

            document.querySelectorAll('[data-buka-detail-siswa]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.getAttribute('data-nama') || 'Detail Siswa';
                    const kelas = btn.getAttribute('data-kelas') || '-';
                    setText('waliDetailSiswaNama', nama);
                    setText('waliDetailSiswaSub', 'Kelas: ' + kelas);
                    setText('detailNisn', btn.getAttribute('data-nisn'));
                    setText('detailNik', btn.getAttribute('data-nik'));
                    setText('detailJk', btn.getAttribute('data-jk'));
                    setText('detailStatus', btn.getAttribute('data-status'));
                    setText('detailTtl', btn.getAttribute('data-ttl'));
                    setText('detailAyah', btn.getAttribute('data-ayah'));
                    setText('detailIbu', btn.getAttribute('data-ibu'));
                    setText('detailWali', btn.getAttribute('data-wali'));
                    setText('detailHp', btn.getAttribute('data-hp'));
                    setText('detailAlamat', btn.getAttribute('data-alamat'));
                    modal.classList.add('is-open');
                });
            });

            tutupBtn.addEventListener('click', tutupModal);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) tutupModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) tutupModal();
            });
        })();
    </script>
@endsection

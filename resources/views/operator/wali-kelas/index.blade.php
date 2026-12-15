@extends('operator.layout')
@section('title', 'Penugasan Wali Kelas')
@section('content')
    @php
        $rombelList = $rombelList ?? collect();
        $daftarPegawai = $daftarPegawai ?? collect();
        $isPaginator = $rombelList instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $totalRombel = $isPaginator ? $rombelList->total() : $rombelList->count();
        $sudahAdaWali = $rombelList->filter(fn ($r) => $r->wali_kelas_id !== null)->count();
        $belumAdaWali = $rombelList->filter(fn ($r) => $r->wali_kelas_id === null)->count();
    @endphp

    <section class="operator-dash">
        <header class="operator-page-heading">
            <h1>Penugasan Wali Kelas</h1>
            <p>Tetapkan atau perbarui wali kelas pada setiap rombongan belajar MI Assaidiyyah.</p>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="op-alert is-error">
                <div>
                    <strong>Periksa kembali penugasan:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <section class="op-stats-grid op-stats-grid--3" aria-label="Ringkasan penugasan wali kelas">
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Total Rombel</span>
                    <strong>{{ $totalRombel }}</strong>
                </div>
                <span class="op-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Sudah Ditugaskan (Halaman Ini)</span>
                    <strong>{{ $sudahAdaWali }}</strong>
                </div>
                <span class="op-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 12 2 2 4-4" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Belum Ditugaskan (Halaman Ini)</span>
                    <strong>{{ $belumAdaWali }}</strong>
                </div>
                <span class="op-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                </span>
            </article>
        </section>

        <section class="operator-panel" aria-label="Daftar rombel dan wali kelas">
            <div class="operator-panel-heading">
                <div>
                    <h2>Daftar Rombel &amp; Penugasan</h2>
                    <p>Pilih pendidik untuk ditetapkan sebagai wali kelas lalu klik Simpan.</p>
                </div>
                <form method="GET" action="{{ route('operator.wali-kelas.index') }}"
                    data-live-search-form data-live-target="#operator-wali-results"
                    style="min-width: 240px; flex: 0 1 300px;">
                    <label class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" value="{{ $cari ?? request('q') }}"
                            placeholder="Cari rombel atau wali kelas..." aria-label="Cari rombel atau wali kelas">
                    </label>
                </form>
            </div>

            <div id="operator-wali-results">
            <div class="operator-table-scroll op-wali-table-scroll">
                <table class="operator-data-table">
                    <thead>
                        <tr>
                            <th class="is-center" style="width: 56px;">No</th>
                            <th>Rombel</th>
                            <th class="is-center">Tingkat</th>
                            <th class="is-center">Tahun Ajaran</th>
                            <th>Wali Kelas Saat Ini</th>
                            <th>Atur Penugasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rombelList as $index => $rombel)
                            @php
                                $nomor = $isPaginator ? $rombelList->firstItem() + $index : $index + 1;
                                $waliSaatIni = $rombel->waliKelas;
                            @endphp
                            <tr>
                                <td class="is-center">{{ $nomor }}</td>
                                <td><strong>{{ $rombel->nama }}</strong></td>
                                <td class="is-center">Kelas {{ $rombel->tingkat ?? '-' }}</td>
                                <td class="is-center">{{ $rombel->tahunAjaran?->kode ?? '-' }}</td>
                                <td>
                                    @if ($waliSaatIni)
                                        <span class="operator-badge-status">{{ $waliSaatIni->nama_lengkap }}</span>
                                    @else
                                        <span style="color: #60758d;">Belum ditugaskan</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('operator.wali-kelas.update', $rombel) }}"
                                        class="op-wali-assign-form">
                                        @csrf
                                        @method('PUT')
                                        @php
                                            $labelTerpilih = $waliSaatIni
                                                ? $waliSaatIni->nama_lengkap . (filled($waliSaatIni->nip) ? ' (' . $waliSaatIni->nip . ')' : '')
                                                : '— Kosongkan Penugasan —';
                                        @endphp
                                        <div class="op-ss" data-searchable-select>
                                            <input type="hidden" name="wali_kelas_id" value="{{ $rombel->wali_kelas_id ?? '' }}" data-ss-value>
                                            <button type="button" class="op-ss__trigger" data-ss-trigger aria-haspopup="listbox" aria-expanded="false">
                                                <span class="op-ss__label" data-ss-label>{{ $labelTerpilih }}</span>
                                                <svg class="op-ss__chevron" xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="m6 9 6 6 6-6" />
                                                </svg>
                                            </button>
                                            <div class="op-ss__popover" data-ss-popover hidden>
                                                <div class="op-ss__search-wrap">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        aria-hidden="true">
                                                        <circle cx="11" cy="11" r="7" />
                                                        <path d="m20 20-4-4" />
                                                    </svg>
                                                    <input type="search" class="op-ss__search" data-ss-search
                                                        placeholder="Cari nama guru atau NIP..." autocomplete="off">
                                                </div>
                                                <div class="op-ss__list" role="listbox">
                                                    <button type="button" class="op-ss__option {{ $rombel->wali_kelas_id === null ? 'is-selected' : '' }}"
                                                        role="option" aria-selected="{{ $rombel->wali_kelas_id === null ? 'true' : 'false' }}"
                                                        data-ss-option data-ss-value="" data-ss-label="— Kosongkan Penugasan —"
                                                        data-ss-text="kosongkan penugasan">
                                                        — Kosongkan Penugasan —
                                                    </button>
                                                    @foreach ($daftarPegawai as $pegawai)
                                                        @php
                                                            $optLabel = $pegawai->nama_lengkap . (filled($pegawai->nip) ? ' (' . $pegawai->nip . ')' : '');
                                                            $isSel = (int) $rombel->wali_kelas_id === (int) $pegawai->id;
                                                        @endphp
                                                        <button type="button" class="op-ss__option {{ $isSel ? 'is-selected' : '' }}"
                                                            role="option" aria-selected="{{ $isSel ? 'true' : 'false' }}"
                                                            data-ss-option data-ss-value="{{ $pegawai->id }}"
                                                            data-ss-label="{{ $optLabel }}"
                                                            data-ss-text="{{ strtolower($optLabel) }}">
                                                            <strong>{{ $pegawai->nama_lengkap }}</strong>
                                                            @if (filled($pegawai->nip))
                                                                <small>NIP {{ $pegawai->nip }}</small>
                                                            @endif
                                                        </button>
                                                    @endforeach
                                                    <div class="op-ss__empty" data-ss-empty hidden>Guru tidak ditemukan.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit" class="operator-primary-button"
                                            style="min-height: 38px; padding: 0 14px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                            <span>Simpan</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="operator-empty-cell">
                                    <strong>Belum Ada Data Rombel</strong>
                                    <p>Data rombongan belajar belum tersedia untuk ditugaskan wali kelas.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="operator-table-foot">
                <span>
                    Menampilkan <strong>{{ $rombelList->count() }}</strong>{{ $isPaginator ? ' dari ' . $rombelList->total() : '' }} rombel
                </span>
                @if ($isPaginator && $rombelList->hasPages())
                    <div>{{ $rombelList->links() }}</div>
                @endif
            </footer>
            </div>
        </section>
    </section>
@endsection

@extends('operator.layout')
@section('title', 'Presensi Pegawai')
@section('content')
    @php
        $daftarPresensi = $daftarPresensi ?? collect();
        $daftarPegawai = $daftarPegawai ?? collect();
        $opsiStatusPresensi = $opsiStatusPresensi ?? [];
        $opsiStatusValidasi = $opsiStatusValidasi ?? [];
        $filter = $filter ?? [];
        $isPaginator = $daftarPresensi instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    @endphp

    <section class="operator-dash">
        <header class="operator-page-heading">
            <h1>Presensi Pegawai</h1>
            <p>Catat kehadiran harian pendidik &amp; tenaga kependidikan serta validasi log presensi.</p>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="op-alert is-error">
                <div>
                    <strong>Periksa kembali isian formulir:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Form Catat Presensi --}}
        <section class="operator-panel" aria-label="Catat presensi pegawai">
            <div class="operator-panel-heading">
                <div>
                    <h2>Catat Presensi Pegawai</h2>
                    <p>Input kehadiran manual pegawai untuk tanggal tertentu.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('operator.presensi-pegawai.store') }}" class="op-form-grid">
                @csrf
                <div class="op-field">
                    <label for="pegawai_id">Pegawai <span class="op-required">*</span></label>
                    <select id="pegawai_id" name="pegawai_id" class="op-select" required>
                        <option value="">Pilih Pegawai</option>
                        @foreach ($daftarPegawai as $pegawai)
                            <option value="{{ $pegawai->id }}" @selected((string) old('pegawai_id') === (string) $pegawai->id)>
                                {{ $pegawai->nama_lengkap }}{{ filled($pegawai->nip) ? ' · ' . $pegawai->nip : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="op-field">
                    <label for="tanggal">Tanggal <span class="op-required">*</span></label>
                    <input id="tanggal" type="date" name="tanggal" class="op-input"
                        value="{{ old('tanggal', now()->toDateString()) }}" required>
                </div>

                <div class="op-field">
                    <label for="status">Status Kehadiran <span class="op-required">*</span></label>
                    <select id="status" name="status" class="op-select" required>
                        <option value="">Pilih Status</option>
                        @foreach ($opsiStatusPresensi as $nilai => $label)
                            <option value="{{ $nilai }}" @selected((string) old('status') === (string) $nilai)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="op-field">
                    <label for="keterangan">Keterangan (Opsional)</label>
                    <input id="keterangan" type="text" name="keterangan" class="op-input"
                        value="{{ old('keterangan') }}" maxlength="500"
                        placeholder="Catatan tambahan, misal surat tugas atau izin">
                </div>

                <div class="op-field op-field--wide" style="align-items: flex-end;">
                    <button type="submit" class="operator-primary-button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Presensi</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Filter & Daftar Presensi --}}
        <section class="operator-panel" aria-label="Riwayat presensi pegawai">
            <div class="operator-panel-heading">
                <div>
                    <h2>Daftar Presensi Pegawai</h2>
                    <p>Filter berdasarkan tanggal atau status validasi, lalu lakukan validasi data.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('operator.presensi-pegawai.index') }}" class="op-presensi-filter-grid"
                data-live-search-form data-live-target="#operator-presensi-results">
                <label class="operator-input-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                        placeholder="Cari nama pegawai atau keterangan..." aria-label="Cari pegawai">
                </label>
                <input type="date" name="tanggal" value="{{ $filter['tanggal'] ?? '' }}" class="op-input"
                    aria-label="Filter tanggal">
                <select name="status_validasi" class="op-select" aria-label="Filter status validasi">
                    <option value="">Semua Status Validasi</option>
                    @foreach ($opsiStatusValidasi as $nilai => $label)
                        <option value="{{ $nilai }}" @selected((string) ($filter['status_validasi'] ?? '') === (string) $nilai)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div id="operator-presensi-results">
            <div class="operator-table-scroll">
                <table class="operator-data-table">
                    <thead>
                        <tr>
                            <th class="is-center" style="width: 56px;">No</th>
                            <th class="is-center">Tanggal</th>
                            <th>Nama Pegawai</th>
                            <th class="is-center">Status Kehadiran</th>
                            <th class="is-center">Status Validasi</th>
                            <th>Keterangan</th>
                            <th class="is-center">Validasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPresensi as $index => $item)
                            @php
                                $nomor = $isPaginator ? $daftarPresensi->firstItem() + $index : $index + 1;
                                $statusNilai = $item->status?->value ?? (string) ($item->status ?? '');
                                $statusLabel = method_exists($item->status, 'label')
                                    ? $item->status->label()
                                    : ucfirst($statusNilai ?: '-');
                                $validasiNilai = $item->status_validasi?->value ?? (string) ($item->status_validasi ?? '');
                                $validasiLabel = method_exists($item->status_validasi, 'label')
                                    ? $item->status_validasi->label()
                                    : ucfirst(str_replace('_', ' ', $validasiNilai ?: '-'));
                                $validasiBadgeClass = match ($validasiNilai) {
                                    'valid' => 'op-badge is-green',
                                    'ditolak' => 'op-badge is-red',
                                    default => 'op-badge is-amber',
                                };
                            @endphp
                            <tr>
                                <td class="is-center">{{ $nomor }}</td>
                                <td class="is-center is-nowrap">
                                    {{ $item->tanggal ? \Illuminate\Support\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td><strong>{{ $item->pegawai?->nama_lengkap ?? '—' }}</strong></td>
                                <td class="is-center">
                                    <span class="operator-badge-status">{{ $statusLabel }}</span>
                                </td>
                                <td class="is-center">
                                    <span class="{{ $validasiBadgeClass }}">{{ $validasiLabel }}</span>
                                </td>
                                <td>{{ $item->keterangan ?: '—' }}</td>
                                <td class="is-center">
                                    <div class="operator-table-actions">
                                        @if ($validasiNilai !== 'valid')
                                            <form method="POST"
                                                action="{{ route('operator.presensi-pegawai.validasi', $item) }}">
                                                @csrf
                                                <input type="hidden" name="status_validasi" value="valid">
                                                <button type="submit" class="operator-table-btn operator-table-btn--primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                        stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="20 6 9 17 4 12" />
                                                    </svg>
                                                    <span>Valid</span>
                                                </button>
                                            </form>
                                        @endif
                                        @if ($validasiNilai !== 'ditolak')
                                            <form method="POST"
                                                action="{{ route('operator.presensi-pegawai.validasi', $item) }}"
                                                data-confirm-dialog="tolak-presensi-pegawai">
                                                @csrf
                                                <input type="hidden" name="status_validasi" value="ditolak">
                                                <button type="submit"
                                                    class="operator-table-btn operator-table-btn--danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                        stroke-linejoin="round" aria-hidden="true">
                                                        <line x1="18" y1="6" x2="6" y2="18" />
                                                        <line x1="6" y1="6" x2="18" y2="18" />
                                                    </svg>
                                                    <span>Tolak</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="operator-empty-cell">
                                    <strong>Belum Ada Data Presensi Pegawai</strong>
                                    <p>Catat kehadiran pegawai melalui formulir di atas atau ubah filter pencarian.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <footer class="operator-table-foot">
                <span>
                    Menampilkan <strong>{{ $daftarPresensi->count() }}</strong>{{ $isPaginator ? ' dari ' . $daftarPresensi->total() : '' }} data presensi
                </span>
                @if ($isPaginator && $daftarPresensi->hasPages())
                    <div>{{ $daftarPresensi->links() }}</div>
                @endif
            </footer>
            </div>
        </section>
    </section>

    <x-confirmation-dialog id="tolak-presensi-pegawai" title="Tolak presensi pegawai?"
        message="Status validasi presensi pegawai ini akan diubah menjadi Ditolak."
        confirm-label="Tolak Presensi" cancel-label="Batal" tone="danger" />
@endsection

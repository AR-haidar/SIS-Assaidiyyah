@extends('operator.layout')
@section('title', 'Arsip Data Siswa')
@section('content')
    @php
        $filter = $filter ?? [];
        $opsiStatusData = $opsiStatusData ?? [];
        $daftarRombel = $daftarRombel ?? collect();
        $isPaginator = $daftarSiswa instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $totalArsip = $isPaginator ? $daftarSiswa->total() : $daftarSiswa->count();
    @endphp

    <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <a href="{{ route('operator.siswa.index') }}" class="op-back-link">&larr; Kembali ke Data Siswa Aktif</a>
                <h1>Arsip Data Siswa</h1>
                <p>Kelola data siswa yang diarsipkan untuk dipulihkan kembali ke daftar aktif atau dihapus permanen.</p>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        {{-- Live Search & Instant Filter (Tanpa tombol Reset) --}}
        <form method="GET" action="{{ route('operator.siswa.arsip') }}" class="operator-panel op-live-filter-card"
            data-live-search-form data-live-target="#operator-arsip-siswa-results">
            <div class="op-siswa-filter-grid">
                <label class="op-field">
                    <span>Cari Siswa Terarsip</span>
                    <div class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}"
                            placeholder="Nama siswa, NISN, atau NIK..." aria-label="Cari siswa terarsip">
                    </div>
                </label>

                <label class="op-field">
                    <span>Tingkat / Kelas</span>
                    <select name="kelas" aria-label="Filter Kelas" class="op-select">
                        <option value="">Semua Kelas</option>
                        @foreach (range(1, 6) as $kelas)
                            <option value="{{ $kelas }}" @selected((string) ($filter['kelas'] ?? '') === (string) $kelas)>
                                Kelas {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="op-field">
                    <span>Rombel</span>
                    <select name="rombel" aria-label="Filter Rombel" class="op-select">
                        <option value="">Semua Rombel</option>
                        @foreach ($daftarRombel as $itemRombel)
                            <option value="{{ $itemRombel->nama }}" @selected(($filter['rombel'] ?? '') === $itemRombel->nama)>
                                {{ $itemRombel->nama }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="op-field">
                    <span>Status Verifikasi</span>
                    <select name="status_data" aria-label="Filter Status Data" class="op-select">
                        <option value="">Semua Status</option>
                        @foreach ($opsiStatusData as $nilaiStatus => $labelStatus)
                            <option value="{{ $nilaiStatus }}" @selected(($filter['status_data'] ?? '') === $nilaiStatus)>
                                {{ $labelStatus }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </form>

        <div id="operator-arsip-siswa-results">
            <form id="form-bulk-arsip-siswa-restore" method="POST" action="{{ route('operator.siswa.bulk.restore') }}"
                data-confirm-dialog="bulk-restore-siswa">
                @csrf
            </form>
            <form id="form-bulk-arsip-siswa-destroy" method="POST" action="{{ route('operator.siswa.bulk.force-destroy') }}"
                data-confirm-dialog="bulk-force-destroy-siswa">
                @csrf
                @method('DELETE')
            </form>

            <div class="op-bulk-bar" data-bulk-toolbar="arsip-siswa" hidden role="region"
                aria-label="Aksi massal arsip siswa">
                <span><strong data-bulk-count>0</strong> data siswa terarsip dipilih</span>
                <div class="op-bulk-bar__actions">
                    <button type="button" class="operator-secondary-button" style="min-height: 34px; padding: 0 12px;"
                        data-bulk-clear="arsip-siswa">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <span>Batal Pilih</span>
                    </button>
                    <button type="button" class="operator-table-btn operator-table-btn--primary"
                        data-bulk-submit="arsip-siswa" data-bulk-target-form="form-bulk-arsip-siswa-restore">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        <span>Pulihkan Terpilih</span>
                    </button>
                    <button type="button" class="operator-table-btn operator-table-btn--danger-solid"
                        data-bulk-submit="arsip-siswa" data-bulk-target-form="form-bulk-arsip-siswa-destroy">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                            <path d="M10 11v6M14 11v6" />
                        </svg>
                        <span>Hapus Permanen Terpilih</span>
                    </button>
                </div>
            </div>

            <section class="operator-panel" style="padding: 0; overflow: hidden;" aria-label="Daftar arsip data siswa">
                <div class="operator-table-scroll" style="border: 0; border-radius: 0;">
                    <table class="operator-data-table">
                        <thead>
                            <tr>
                                <th class="op-check-col">
                                    <input type="checkbox" class="op-checkbox" data-bulk-select-all="arsip-siswa"
                                        aria-label="Pilih semua siswa terarsip di halaman ini">
                                </th>
                                <th class="is-center" style="width: 52px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN / NIK</th>
                                <th class="is-center">Rombel Terakhir</th>
                                <th class="is-center">Diarsipkan Pada</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarSiswa as $index => $siswa)
                                @php
                                    $nomor = $isPaginator ? $daftarSiswa->firstItem() + $index : $index + 1;
                                    $anggotaTerakhir = $siswa->keanggotaanRombel->sortByDesc('id')->first();
                                    $rombelTerakhir = $anggotaTerakhir?->rombel?->nama ?? '—';
                                @endphp
                                <tr>
                                    <td class="op-check-col">
                                        <input type="checkbox" class="op-checkbox" value="{{ $siswa->getKey() }}"
                                            data-bulk-item="arsip-siswa"
                                            aria-label="Pilih {{ $siswa->nama_lengkap ?? 'siswa' }}">
                                    </td>
                                    <td class="is-center">{{ $nomor }}</td>
                                    <td><strong style="color: #173b66; font-weight: 600;">{{ $siswa->nama_lengkap ?? '—' }}</strong></td>
                                    <td class="is-nowrap">
                                        <span style="display: block;">NISN: {{ $siswa->nisn ?? '—' }}</span>
                                        <small style="display: block; color: #60758d;">NIK: {{ $siswa->nik ?? '—' }}</small>
                                    </td>
                                    <td class="is-center">
                                        @if ($rombelTerakhir !== '—')
                                            <span class="op-badge is-blue">{{ $rombelTerakhir }}</span>
                                        @else
                                            <span style="color: #60758d;">—</span>
                                        @endif
                                    </td>
                                    <td class="is-center is-nowrap">
                                        {{ $siswa->dihapus_pada ? $siswa->dihapus_pada->translatedFormat('d M Y, H:i') : '—' }}
                                    </td>
                                    <td class="is-center">
                                        <div class="operator-table-actions">
                                            <form method="POST" action="{{ route('operator.siswa.restore', $siswa->getKey()) }}"
                                                data-confirm-dialog="pulihkan-siswa">
                                                @csrf
                                                <button type="submit" class="operator-table-btn operator-table-btn--primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                                                        <path d="M3 3v5h5" />
                                                    </svg>
                                                    <span>Pulihkan</span>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('operator.siswa.force-destroy', $siswa->getKey()) }}"
                                                data-confirm-dialog="hapus-permanen-siswa">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="operator-table-btn operator-table-btn--danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        <path d="M10 11v6M14 11v6" />
                                                    </svg>
                                                    <span>Hapus Permanen</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="operator-empty-cell">
                                        <strong>Tidak Ada Data Siswa di Arsip</strong>
                                        <p>Belum ada data siswa yang diarsipkan atau sesuai dengan filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="op-table-footer">
                    <span>
                        Menampilkan <strong>{{ $daftarSiswa->count() }}</strong> dari
                        <strong>{{ $totalArsip }}</strong> siswa terarsip
                    </span>
                    @if ($isPaginator && $daftarSiswa->hasPages())
                        <div>{{ $daftarSiswa->links() }}</div>
                    @endif
                </footer>
            </section>
        </div>
    </section>

    <x-confirmation-dialog id="pulihkan-siswa" title="Pulihkan data siswa?"
        message="Data siswa akan dikembalikan ke daftar siswa aktif." confirm-label="Pulihkan"
        cancel-label="Batal" tone="primary" />
    <x-confirmation-dialog id="hapus-permanen-siswa" title="Hapus permanen data siswa?"
        message="Data siswa akan dihapus permanen dan tidak dapat dikembalikan." confirm-label="Hapus Permanen"
        cancel-label="Batal" tone="danger" />
    <x-confirmation-dialog id="bulk-restore-siswa" title="Pulihkan seluruh siswa terpilih?"
        message="Semua data siswa yang dipilih akan dikembalikan ke daftar aktif." confirm-label="Pulihkan Terpilih"
        cancel-label="Batal" tone="primary" />
    <x-confirmation-dialog id="bulk-force-destroy-siswa" title="Hapus permanen siswa terpilih?"
        message="Seluruh data siswa yang dipilih akan dihapus permanen dan tidak dapat dikembalikan."
        confirm-label="Hapus Permanen" cancel-label="Batal" tone="danger" />

    <script>
        document.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('[data-bulk-submit="arsip-siswa"]') : null;
            if (!btn) return;
            const formId = btn.getAttribute('data-bulk-target-form');
            const form = formId ? document.getElementById(formId) : null;
            if (!form) return;

            form.querySelectorAll('input[name="ids[]"]').forEach((el) => el.remove());
            const checked = document.querySelectorAll('[data-bulk-item="arsip-siswa"]:checked');
            if (checked.length === 0) return;
            checked.forEach((cb) => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'ids[]';
                hidden.value = cb.value;
                form.appendChild(hidden);
            });
            form.requestSubmit();
        });
    </script>
@endsection

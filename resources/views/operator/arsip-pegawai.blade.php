@extends('operator.layout')
@section('title', 'Arsip Data Pegawai')
@section('content')
    @php
        $daftarPegawai = $pegawaiList ?? ($daftarSiswa ?? collect());
        $filter = $filter ?? [];
        $opsiStatus = $opsiStatusKepegawaian ?? collect();
        $opsiGtk = $opsiJenisGtk ?? collect();
        $isPaginator = $daftarPegawai instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $totalArsip = $isPaginator ? $daftarPegawai->total() : $daftarPegawai->count();
        $searchValue = $filter['search'] ?? ($filter['q'] ?? request('search', request('q', '')));
        $statusSelected = $filter['status_kepegawaian_id'] ?? request('status_kepegawaian_id', '');
        $gtkSelected = $filter['jenis_gtk_id'] ?? request('jenis_gtk_id', '');
    @endphp

    <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <a href="{{ route('operator.pegawai.index') }}" class="op-back-link">&larr; Kembali ke Data Pegawai Aktif</a>
                <h1>Arsip Data Pegawai</h1>
                <p>Kelola data pendidik dan tenaga kependidikan yang diarsipkan untuk dipulihkan atau dihapus permanen.</p>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        {{-- Live Search & Instant Filter (Tanpa tombol Reset) --}}
        <form method="GET" action="{{ route('operator.pegawai.arsip') }}" class="operator-panel op-live-filter-card"
            data-live-search-form data-live-target="#operator-arsip-pegawai-results">
            <div class="op-presensi-filter-grid" style="margin-bottom: 0;">
                <label class="op-field">
                    <span>Cari Pegawai Terarsip</span>
                    <div class="operator-input-group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="search" value="{{ $searchValue }}"
                            placeholder="Nama pegawai, NIP, NUPTK, atau NIK..." aria-label="Cari pegawai terarsip">
                    </div>
                </label>

                <label class="op-field">
                    <span>Status Kepegawaian</span>
                    <select name="status_kepegawaian_id" aria-label="Filter Status Kepegawaian" class="op-select">
                        <option value="">Semua Status</option>
                        @foreach ($opsiStatus as $statusItem)
                            <option value="{{ $statusItem->id }}" @selected((string) $statusSelected === (string) $statusItem->id)>
                                {{ $statusItem->label }}
                            </option>
                        @endforeach
                    </select>
                </label>

                <label class="op-field">
                    <span>Tugas / Jenis GTK</span>
                    <select name="jenis_gtk_id" aria-label="Filter Tugas / GTK" class="op-select">
                        <option value="">Semua Tugas / GTK</option>
                        @foreach ($opsiGtk as $gtkItem)
                            <option value="{{ $gtkItem->id }}" @selected((string) $gtkSelected === (string) $gtkItem->id)>
                                {{ $gtkItem->label }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>
        </form>

        <div id="operator-arsip-pegawai-results">
            <form id="form-bulk-arsip-pegawai-restore" method="POST" action="{{ route('operator.pegawai.bulk.restore') }}"
                data-confirm-dialog="bulk-restore-pegawai">
                @csrf
            </form>
            <form id="form-bulk-arsip-pegawai-destroy" method="POST" action="{{ route('operator.pegawai.bulk.force-destroy') }}"
                data-confirm-dialog="bulk-force-destroy-pegawai">
                @csrf
                @method('DELETE')
            </form>

            <div class="op-bulk-bar" data-bulk-toolbar="arsip-pegawai" hidden role="region"
                aria-label="Aksi massal arsip pegawai">
                <span><strong data-bulk-count>0</strong> data pegawai terarsip dipilih</span>
                <div class="op-bulk-bar__actions">
                    <button type="button" class="operator-secondary-button" style="min-height: 34px; padding: 0 12px;"
                        data-bulk-clear="arsip-pegawai">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <span>Batal Pilih</span>
                    </button>
                    <button type="button" class="operator-table-btn operator-table-btn--primary"
                        data-bulk-submit="arsip-pegawai" data-bulk-target-form="form-bulk-arsip-pegawai-restore">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                            <path d="M3 3v5h5" />
                        </svg>
                        <span>Pulihkan Terpilih</span>
                    </button>
                    <button type="button" class="operator-table-btn operator-table-btn--danger-solid"
                        data-bulk-submit="arsip-pegawai" data-bulk-target-form="form-bulk-arsip-pegawai-destroy">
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

            <section class="operator-panel" style="padding: 0; overflow: hidden;" aria-label="Daftar arsip data pegawai">
                <div class="operator-table-scroll" style="border: 0; border-radius: 0;">
                    <table class="operator-data-table">
                        <thead>
                            <tr>
                                <th class="op-check-col">
                                    <input type="checkbox" class="op-checkbox" data-bulk-select-all="arsip-pegawai"
                                        aria-label="Pilih semua pegawai terarsip di halaman ini">
                                </th>
                                <th class="is-center" style="width: 52px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NIP / NUPTK / NIK</th>
                                <th>Status &amp; Tugas</th>
                                <th class="is-center">Diarsipkan Pada</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPegawai as $index => $pegawai)
                                @php
                                    $nomor = $isPaginator ? $daftarPegawai->firstItem() + $index : $index + 1;
                                    $dihapusPada = $pegawai->dihapus_pada ?? $pegawai->deleted_at;
                                @endphp
                                <tr>
                                    <td class="op-check-col">
                                        <input type="checkbox" class="op-checkbox" value="{{ $pegawai->getKey() }}"
                                            data-bulk-item="arsip-pegawai"
                                            aria-label="Pilih {{ $pegawai->nama_lengkap ?? 'pegawai' }}">
                                    </td>
                                    <td class="is-center">{{ $nomor }}</td>
                                    <td><strong style="color: #173b66; font-weight: 600;">{{ $pegawai->nama_lengkap ?? '—' }}</strong></td>
                                    <td class="is-nowrap">
                                        <span style="display: block;">NIP: {{ $pegawai->nip ?? '—' }}</span>
                                        <small style="display: block; color: #60758d;">NUPTK: {{ $pegawai->nuptk ?? '—' }}</small>
                                        <small style="display: block; color: #60758d;">NIK: {{ $pegawai->nik ?? '—' }}</small>
                                    </td>
                                    <td>
                                        <span style="display: block; font-weight: 600; color: #173b66;">{{ $pegawai->jenisGtk?->label ?? '—' }}</span>
                                        <small style="display: block; color: #60758d;">{{ $pegawai->statusKepegawaian?->label ?? '—' }}</small>
                                    </td>
                                    <td class="is-center is-nowrap">
                                        {{ $dihapusPada ? $dihapusPada->translatedFormat('d M Y, H:i') : '—' }}
                                    </td>
                                    <td class="is-center">
                                        <div class="operator-table-actions">
                                            <form method="POST" action="{{ route('operator.pegawai.restore', $pegawai->getKey()) }}"
                                                data-confirm-dialog="pulihkan-pegawai">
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
                                            <form method="POST" action="{{ route('operator.pegawai.force-destroy', $pegawai->getKey()) }}"
                                                data-confirm-dialog="hapus-permanen-pegawai">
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
                                        <strong>Tidak Ada Data Pegawai di Arsip</strong>
                                        <p>Belum ada data pegawai yang diarsipkan atau sesuai dengan filter yang dipilih.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="op-table-footer">
                    <span>
                        Menampilkan <strong>{{ $daftarPegawai->count() }}</strong> dari
                        <strong>{{ $totalArsip }}</strong> pegawai terarsip
                    </span>
                    @if ($isPaginator && $daftarPegawai->hasPages())
                        <div>{{ $daftarPegawai->links() }}</div>
                    @endif
                </footer>
            </section>
        </div>
    </section>

    <x-confirmation-dialog id="pulihkan-pegawai" title="Pulihkan data pegawai?"
        message="Data pegawai akan dikembalikan ke daftar pegawai aktif." confirm-label="Pulihkan"
        cancel-label="Batal" tone="primary" />
    <x-confirmation-dialog id="hapus-permanen-pegawai" title="Hapus permanen data pegawai?"
        message="Data pegawai akan dihapus permanen dan tidak dapat dikembalikan." confirm-label="Hapus Permanen"
        cancel-label="Batal" tone="danger" />
    <x-confirmation-dialog id="bulk-restore-pegawai" title="Pulihkan seluruh pegawai terpilih?"
        message="Semua data pegawai yang dipilih akan dikembalikan ke daftar aktif." confirm-label="Pulihkan Terpilih"
        cancel-label="Batal" tone="primary" />
    <x-confirmation-dialog id="bulk-force-destroy-pegawai" title="Hapus permanen pegawai terpilih?"
        message="Seluruh data pegawai yang dipilih akan dihapus permanen dan tidak dapat dikembalikan."
        confirm-label="Hapus Permanen" cancel-label="Batal" tone="danger" />

    <script>
        document.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('[data-bulk-submit="arsip-pegawai"]') : null;
            if (!btn) return;
            const formId = btn.getAttribute('data-bulk-target-form');
            const form = formId ? document.getElementById(formId) : null;
            if (!form) return;

            form.querySelectorAll('input[name="ids[]"]').forEach((el) => el.remove());
            const checked = document.querySelectorAll('[data-bulk-item="arsip-pegawai"]:checked');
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

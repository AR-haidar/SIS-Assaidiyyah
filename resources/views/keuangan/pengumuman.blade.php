@extends('keuangan.layout')
@section('title', 'Pengumuman Keuangan')
@section('page-class', 'ks-announcements-page')
@section('content')
    @push('page-styles')
        @vite(['resources/css/operator/operator.css'])
    @endpush
    @php
        $daftarPengumuman = $daftarPengumuman ?? collect();
        $daftarKategori = $daftarKategori ?? collect();
        $isPaginator = $daftarPengumuman instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $statistik = $statistik ?? [
            'total' => $isPaginator ? $daftarPengumuman->total() : $daftarPengumuman->count(),
            'terbit' => 0,
            'draft' => 0,
            'arsip' => 0,
        ];
        $list = request()->only(['q', 'kategori_id', 'status', 'page']);
        $statusAktif = (string) (request('status') ?? '');
        $urlCreate = \Illuminate\Support\Facades\Route::has('keuangan.pengumuman.create')
            ? route('keuangan.pengumuman.create')
            : url('/keuangan/pengumuman/tambah');
        $urlIndex = \Illuminate\Support\Facades\Route::has('keuangan.pengumuman.index')
            ? route('keuangan.pengumuman.index')
            : url('/keuangan/pengumuman');
        $urlBulkDestroy = \Illuminate\Support\Facades\Route::has('keuangan.pengumuman.bulk.destroy')
            ? route('keuangan.pengumuman.bulk.destroy', request()->except(['_token', '_method', 'ids']))
            : url('/keuangan/pengumuman/bulk/hapus');
    @endphp

    <div class="op-content keuangan-announcement-page">
        <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <h1>Pengumuman Keuangan</h1>
                <p>Kelola informasi keuangan untuk siswa dan orang tua.</p>
            </div>
            <a class="operator-primary-button" href="{{ $urlCreate }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat Pengumuman Keuangan</span>
            </a>
        </header>

        @if (session('status'))
            <div role="status" class="op-alert is-success">
                <strong>{{ session('status') }}</strong>
            </div>
        @endif

        <section class="op-stats-grid" aria-label="Ringkasan publikasi">
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Total Publikasi</span>
                    <strong>{{ $statistik['total'] ?? 0 }}</strong>
                </div>
                <span class="op-stat-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                        <path d="M18 9a4 4 0 0 1 0 6" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Pengumuman Aktif</span>
                    <strong>{{ $statistik['terbit'] ?? 0 }}</strong>
                </div>
                <span class="op-stat-icon is-green" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 12 2.5 2.5L16 9" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Draf Internal</span>
                    <strong>{{ $statistik['draft'] ?? 0 }}</strong>
                </div>
                <span class="op-stat-icon is-amber" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <path d="M14 2v6h6" />
                        <path d="m9 15 5-5 2 2-5 5-3 1z" />
                    </svg>
                </span>
            </article>
            <article class="op-stat-card">
                <div class="op-stat-meta">
                    <span>Arsip Dokumen</span>
                    <strong>{{ $statistik['arsip'] ?? 0 }}</strong>
                </div>
                <span class="op-stat-icon is-slate" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 7h16v14H4z" />
                        <path d="M3 3h18v4H3z" />
                        <path d="M9 11h6" />
                    </svg>
                </span>
            </article>
        </section>

        {{-- Tab Status & Live Search (Tanpa tombol Reset) --}}
        <section class="operator-panel op-ann-controls-card">
            <nav class="op-filter-tabs" aria-label="Filter status pengumuman">
                @foreach (['' => 'Semua Warta', 'terbit' => 'Aktif / Terbit', 'draft' => 'Draf Internal', 'arsip' => 'Arsip Surat'] as $statusKey => $label)
                    <a href="{{ route('keuangan.pengumuman.index', array_merge($list, ['status' => $statusKey, 'page' => null])) }}"
                        class="op-filter-tab {{ $statusAktif === $statusKey ? 'is-active' : '' }}"
                        @if ($statusAktif === $statusKey) aria-current="page" @endif>
                        {{ $label }} ({{ $statistik[$statusKey ?: 'total'] ?? 0 }})
                    </a>
                @endforeach
            </nav>

            <form method="GET" action="{{ $urlIndex }}" class="op-ann-filter-grid"
                data-live-search-form data-live-target="#operator-pengumuman-results">
                <label class="operator-input-group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari judul pengumuman, nomor surat, atau kata kunci..." aria-label="Cari pengumuman">
                </label>

                <select name="kategori_id" aria-label="Filter kategori" class="op-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((string) request('kategori_id') === (string) $kat->id)>
                            {{ $kat->label ?? $kat->nama }}
                        </option>
                    @endforeach
                </select>

                <select name="status" aria-label="Filter status" class="op-select">
                    <option value="">Semua Status</option>
                    <option value="terbit" @selected($statusAktif === 'terbit')>Terbit</option>
                    <option value="draft" @selected($statusAktif === 'draft')>Draf</option>
                    <option value="arsip" @selected($statusAktif === 'arsip')>Arsip</option>
                </select>
            </form>
        </section>

        <div id="operator-pengumuman-results">
            <form id="form-bulk-pengumuman" method="POST" action="{{ $urlBulkDestroy }}"
                data-confirm-dialog="bulk-hapus-pengumuman">
                @csrf
                @method('DELETE')
            </form>
            <div class="op-bulk-bar" data-bulk-toolbar="pengumuman" hidden role="region"
                aria-label="Aksi massal pengumuman">
                <span><strong data-bulk-count>0</strong> pengumuman dipilih</span>
                <div class="op-bulk-bar__actions">
                    <button type="button" class="operator-secondary-button" style="min-height: 34px; padding: 0 12px;"
                        data-bulk-clear="pengumuman">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                        <span>Batal Pilih</span>
                    </button>
                    <button type="submit" form="form-bulk-pengumuman" class="operator-table-btn operator-table-btn--danger">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                            <path d="M10 11v6M14 11v6" />
                        </svg>
                        <span>Hapus Terpilih</span>
                    </button>
                </div>
            </div>

            <section class="operator-panel" style="padding: 0; overflow: hidden;" aria-label="Daftar pengumuman">
                <div class="operator-table-scroll" style="border: 0; border-radius: 0;">
                    <table class="operator-data-table">
                        <thead>
                            <tr>
                                <th class="op-check-col">
                                    <input type="checkbox" class="op-checkbox" data-bulk-select-all="pengumuman"
                                        aria-label="Pilih semua pengumuman">
                                </th>
                                <th class="is-center" style="width: 52px;">No</th>
                                <th>Judul Pengumuman</th>
                                <th>Kategori</th>
                                <th>Nomor Surat / Edaran</th>
                                <th class="is-center">Tanggal Terbit</th>
                                <th>Sasaran</th>
                                <th class="is-center">Status</th>
                                <th class="is-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($daftarPengumuman as $index => $item)
                                @php
                                    $nomor = $isPaginator ? ($daftarPengumuman->firstItem() + $index) : ($index + 1);
                                    $statusVal = $item->status?->value ?? (string) ($item->status ?? 'draft');
                                    $statusBadgeClass = match ($statusVal) {
                                        'terbit' => 'op-badge is-green',
                                        'draft' => 'op-badge is-amber',
                                        default => 'op-badge is-slate',
                                    };
                                    $sasaranLabels = is_array($item->sasaran_list ?? null) && count($item->sasaran_list) > 0
                                        ? $item->sasaran_list
                                        : ['Semua Warga'];
                                    $urlEdit = route('keuangan.pengumuman.edit', $item);
                                    $urlDestroy = route('keuangan.pengumuman.destroy', $item);
                                @endphp
                                <tr>
                                    <td class="op-check-col">
                                        <input type="checkbox" name="ids[]" value="{{ $item->id }}"
                                            form="form-bulk-pengumuman" class="op-checkbox" data-bulk-item="pengumuman"
                                            aria-label="Pilih {{ App\Support\IstilahTagihan::gunakanInfaq($item->judul) }}">
                                    </td>
                                    <td class="is-center">{{ $nomor }}</td>
                                    <td style="min-width: 220px;">
                                        <strong style="color: #173b66; font-weight: 600;">{{ App\Support\IstilahTagihan::gunakanInfaq($item->judul) }}</strong>
                                        @if ($item->disematkan)
                                            <span class="operator-pin-badge" style="margin-left: 6px;">Disematkan</span>
                                        @endif
                                    </td>
                                    <td class="is-nowrap">
                                        <span class="op-badge is-blue">{{ $item->kategori?->label ?? $item->kategori?->nama ?? 'Umum' }}</span>
                                    </td>
                                    <td class="is-nowrap">{{ $item->nomor_surat ?: 'â€”' }}</td>
                                    <td class="is-center is-nowrap">
                                        {{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') : 'â€”' }}
                                    </td>
                                    <td>
                                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                            @foreach ($sasaranLabels as $labelSasaran)
                                                <span class="op-badge is-slate">{{ $labelSasaran }}</span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="is-center">
                                        <span class="{{ $statusBadgeClass }}">
                                            {{ $item->status?->label() ?? ucfirst($statusVal) }}
                                        </span>
                                    </td>
                                    <td class="is-center">
                                        <div class="operator-table-actions">
                                            <a href="{{ $urlEdit }}" class="operator-table-btn operator-table-btn--primary">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                            <form method="POST" action="{{ $urlDestroy }}" class="inline"
                                                data-confirm-dialog="hapus-pengumuman-{{ $item->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="operator-table-btn operator-table-btn--danger">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        <path d="M10 11v6M14 11v6" />
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </form>
                                        </div>
                                        <x-confirmation-dialog id="hapus-pengumuman-{{ $item->id }}"
                                            title="Hapus pengumuman?"
                                            :message="'Pengumuman â€œ' . $item->judul . 'â€ akan dihapus dari daftar pengumuman.'"
                                            confirm-label="Hapus Pengumuman" tone="danger" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="operator-empty-cell">
                                        <strong>Belum Ada Pengumuman Diterbitkan</strong>
                                        <p>Seluruh pengumuman dan surat edaran resmi madrasah akan tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <footer class="op-table-footer">
                    <span>
                        Menampilkan <strong>{{ $daftarPengumuman->count() }}</strong> dari
                        <strong>{{ $isPaginator ? $daftarPengumuman->total() : $daftarPengumuman->count() }}</strong> pengumuman
                    </span>
                    @if ($isPaginator && $daftarPengumuman->hasPages())
                        <div>{{ $daftarPengumuman->links() }}</div>
                    @endif
                </footer>
            </section>
        </div>
    </section>

    <x-confirmation-dialog id="bulk-hapus-pengumuman" title="Hapus seluruh pengumuman terpilih?"
        message="Seluruh pengumuman yang dipilih akan dihapus dari daftar pengumuman."
        confirm-label="Hapus Terpilih" cancel-label="Batal" tone="danger" />
    </div>
@endsection

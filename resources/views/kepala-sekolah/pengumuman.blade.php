@extends('kepala-sekolah.layout')
@section('title', 'Pengumuman')
@section('page-class', 'ks-announcements-page')
@section('content')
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
        $statusAktif = request('status') ?? '';
        $urlIndex = route('kepala.pengumuman.index');
        $canEdit = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.edit');
        $canDelete = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.destroy');
    @endphp

    <header class="ks-page-heading ks-heading-with-action">
        <div>
            <h1>Manajemen &amp; Publikasi Pengumuman</h1>
            <p>Kanal resmi penerbitan instruksi, surat edaran, dan warta akademik Kepala Madrasah.</p>
        </div>
        @if (\Illuminate\Support\Facades\Route::has('kepala.pengumuman.create'))
            <a href="{{ route('kepala.pengumuman.create') }}" class="ks-primary-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat Pengumuman Baru</span>
            </a>
        @endif
    </header>

    @if (session('status'))
        <div role="status" class="ks-status-alert is-success">
            <strong>{{ session('status') }}</strong>
        </div>
    @endif

    <section class="ks-announcement-stats" aria-label="Ringkasan publikasi">
        <article class="ks-announcement-stat">
            <div><span>TOTAL PUBLIKASI</span><strong>{{ $statistik['total'] ?? 0 }}</strong></div>
            <i class="ks-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                    <path d="M18 9a4 4 0 0 1 0 6" />
                </svg>
            </i>
        </article>
        <article class="ks-announcement-stat">
            <div><span>PENGUMUMAN AKTIF</span><strong>{{ $statistik['terbit'] ?? 0 }}</strong></div>
            <i class="ks-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m8 12 2.5 2.5L16 9" />
                </svg>
            </i>
        </article>
        <article class="ks-announcement-stat">
            <div><span>DRAF INTERNAL</span><strong>{{ $statistik['draft'] ?? 0 }}</strong></div>
            <i class="ks-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <path d="M14 2v6h6" />
                    <path d="m9 15 5-5 2 2-5 5-3 1z" />
                </svg>
            </i>
        </article>
        <article class="ks-announcement-stat">
            <div><span>ARSIP DOKUMEN</span><strong>{{ $statistik['arsip'] ?? 0 }}</strong></div>
            <i class="ks-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M4 7h16v14H4z" />
                    <path d="M3 3h18v4H3z" />
                    <path d="M9 11h6" />
                </svg>
            </i>
        </article>
    </section>

    <section class="ks-announcement-controls">
        <div class="ks-filter-tabs">
            @foreach (['' => 'Semua Warta', 'terbit' => 'Aktif / Terbit', 'draft' => 'Draf Internal', 'arsip' => 'Arsip Surat'] as $status => $label)
                <a href="{{ route('kepala.pengumuman.index', array_merge($list, ['status' => $status, 'page' => null])) }}"
                    @class(['selected' => $statusAktif === $status]) @if ($statusAktif === $status) aria-current="page" @endif>
                    {{ $label }} ({{ $statistik[$status ?: 'total'] ?? 0 }})
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ $urlIndex }}" class="ks-announcement-filter-row">
            <label class="ks-search-field">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input type="search" name="q" value="{{ request('q') }}"
                    placeholder="Cari judul pengumuman, nomor surat, atau kata kunci" aria-label="Cari pengumuman">
            </label>

            <label class="ks-select-field">
                <span class="sr-only">Kategori</span>
                <select name="kategori_id" aria-label="Filter kategori">
                    <option value="">Semua Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((string) request('kategori_id') === (string) $kat->id)>
                            {{ $kat->label ?? $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="ks-select-field">
                <span class="sr-only">Status</span>
                <select name="status" aria-label="Filter status">
                    <option value="">Semua Status</option>
                    <option value="terbit" @selected($statusAktif === 'terbit')>Terbit</option>
                    <option value="draft" @selected($statusAktif === 'draft')>Draf</option>
                    <option value="arsip" @selected($statusAktif === 'arsip')>Arsip</option>
                </select>
            </label>
        </form>
    </section>

    @isset($pengumuman)
        <dialog id="editor-pengumuman" class="ks-editor-dialog" aria-labelledby="editor-pengumuman-title">
            <div class="ks-editor-dialog__body">
                @include('kepala-sekolah.pengumuman-form')
            </div>
        </dialog>
    @endisset

    <section class="ks-announcement-table-card">
        <div class="ks-table-scroll">
            <table class="ks-data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Pengumuman</th>
                        <th>Kategori</th>
                        <th>Nomor Surat / Edaran</th>
                        <th>Tanggal Terbit</th>
                        <th>Sasaran</th>
                        <th>Status</th>
                        @if ($canEdit || $canDelete)
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPengumuman as $index => $item)
                        @php
                            $nomor = $isPaginator ? $daftarPengumuman->firstItem() + $index : $index + 1;
                            $statusVal = $item->status?->value ?? (string) ($item->status ?? 'draft');
                            $statusClass = match ($statusVal) {
                                'terbit' => 'ks-status--positive',
                                'draft' => 'ks-status--warning',
                                default => 'ks-status--neutral',
                            };
                        @endphp
                        <tr>
                            <td>{{ $nomor }}</td>
                            <td><strong>{{ $item->judul }}</strong></td>
                            <td>{{ $item->kategori?->label ?? ($item->kategori?->nama ?? '—') }}</td>
                            <td>{{ $item->nomor_surat ?? '—' }}</td>
                            <td>{{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->format('d/m/Y') : '—' }}
                            </td>
                            <td>{{ implode(', ', $item->sasaran_list ?? ['Umum']) }}</td>
                            <td><span class="ks-status {{ $statusClass }}">{{ $item->status?->label() ?? ucfirst($statusVal) }}</span></td>
                            @if ($canEdit || $canDelete)
                                <td>
                                    <div class="ks-row-actions">
                                        @if ($canEdit)
                                            <a href="{{ route('kepala.pengumuman.edit', ['pengumuman' => $item] + $list) }}#editor-pengumuman"
                                                class="ks-row-action" aria-label="Edit pengumuman {{ $item->judul }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                        @endif
                                        @if ($canDelete)
                                            <form method="POST" action="{{ route('kepala.pengumuman.destroy', $item) }}" class="inline" data-confirm-dialog="hapus-pengumuman-{{ $item->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ks-row-action ks-row-action--danger" aria-label="Hapus pengumuman {{ $item->judul }}">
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
                                            <x-confirmation-dialog id="hapus-pengumuman-{{ $item->id }}" title="Hapus pengumuman?" :message="'Pengumuman \''.$item->judul.'\' akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.'" confirm-label="Hapus Pengumuman" tone="danger" />
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 7 + (int) ($canEdit || $canDelete) }}">
                                <div class="ks-empty-state">
                                    <div class="shared-announcement-empty">
                                        <span class="shared-announcement-icon" aria-hidden="true">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                                                <path d="M18 9a4 4 0 0 1 0 6" />
                                            </svg>
                                        </span>
                                        <strong>Belum Ada Pengumuman Diterbitkan</strong>
                                        <p>Seluruh pengumuman dan surat edaran resmi yang dibuat akan terdaftar di sini.</p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="ks-table-footer">
            <span>Menampilkan {{ $daftarPengumuman->count() }} dari
                {{ $isPaginator ? $daftarPengumuman->total() : $daftarPengumuman->count() }} pengumuman</span>
            @if ($isPaginator && $daftarPengumuman->hasPages())
                <div class="ks-pagination">{{ $daftarPengumuman->links() }}</div>
            @else
                <div class="ks-pagination"><button type="button" disabled>&lt;&lt;</button><span>1</span><button
                        type="button" disabled>&gt;&gt;</button></div>
            @endif
        </footer>
    </section>
    <script>
        (() => {
            const editor = document.querySelector('#editor-pengumuman');
            if (editor) {
                if (!editor.open) editor.showModal();
                editor.addEventListener('click', (event) => {
                    if (event.target === editor) editor.close();
                });
                editor.addEventListener('close', () => window.location.assign(@json($urlIndex)));
            }

            const form = document.querySelector('.ks-announcement-filter-row');
            if (!form) return;
            let timer;
            const search = form.querySelector('input[type="search"]');
            let pending;
            let version = 0;
            const load = async (url) => {
                const current = ++version;
                pending?.abort();
                pending = new AbortController();
                const table = document.querySelector('.ks-announcement-table-card');
                table.setAttribute('aria-busy', 'true');
                try {
                    const response = await fetch(url, { signal: pending.signal, headers: { Accept: 'text/html' } });
                    if (!response.ok || response.redirected) throw new Error('Search failed');
                    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const replacement = page.querySelector('.ks-announcement-table-card');
                    if (!replacement) throw new Error('Missing results');
                    if (current !== version) return;
                    table.replaceWith(replacement);
                    document.querySelector('.ks-filter-tabs').replaceWith(page.querySelector('.ks-filter-tabs'));
                    form.querySelector('[name="status"]').value = url.searchParams.get('status') || '';
                    history.replaceState(null, '', url);
                } catch (error) {
                    if (error.name !== 'AbortError' && current === version) window.location.assign(url);
                } finally {
                    if (current === version) document.querySelector('.ks-announcement-table-card').removeAttribute('aria-busy');
                }
            };
            const submit = () => {
                clearTimeout(timer);
                const parsedAction = new URL(form.action, window.location.origin);
                const url = new URL(parsedAction.pathname, window.location.origin);
                url.search = new URLSearchParams(new FormData(form)).toString();
                load(url);
            };
            form.addEventListener('submit', event => { event.preventDefault(); submit(); });
            search?.addEventListener('input', () => { clearTimeout(timer); pending?.abort(); version++; timer = setTimeout(submit, 350); });
            form.querySelectorAll('select').forEach(select => select.addEventListener('change', submit));
            document.addEventListener('click', event => {
                const link = event.target.closest('.ks-filter-tabs a, .ks-pagination a');
                if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                clearTimeout(timer);
                load(new URL(link.href));
            });
        })();
    </script>
@endsection
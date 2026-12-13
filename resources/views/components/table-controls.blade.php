@props(['perPage' => 10, 'label' => 'Cari dalam tabel', 'query' => '', 'paginated' => false])

<footer class="portal-table-controls" data-table-controls="{{ $perPage }}" hidden>
    <label>
        <span>{{ $label }}</span>
        <input type="search" data-table-search value="{{ $query }}">
    </label>
    <p data-table-empty hidden>Tidak ada data yang cocok dengan pencarian.</p>
    <div class="portal-table-footer">
        <span data-table-summary aria-live="polite"></span>
        <nav aria-label="Navigasi halaman tabel" @if ($paginated) hidden @endif>
            <button type="button" data-table-previous>Sebelumnya</button>
            <span data-table-page></span>
            <button type="button" data-table-next>Berikutnya</button>
        </nav>
    </div>
</footer>

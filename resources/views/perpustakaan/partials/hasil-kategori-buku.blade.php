<div class="perpustakaan-list-scroll perpustakaan-category-table-scroll" tabindex="0" role="region" aria-label="Tabel kategori buku">
    <table>
        <thead>
            <tr><th scope="col">No</th><th scope="col">Nama Kategori</th><th scope="col">Deskripsi</th><th scope="col">Jumlah Buku</th><th scope="col">Status</th><th scope="col">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($kategoriBuku as $kategori)
                <tr class="perpustakaan-list-row perpustakaan-category-row">
                    <td>{{ $kategoriBuku->firstItem() + $loop->index }}</td>
                    <td>{{ $kategori->nama }}</td>
                    <td>{{ $kategori->deskripsi ?? '—' }}</td>
                    <td class="perpustakaan-list-number">{{ $kategori->buku_count }}</td>
                    <td>
                        <span @class(['perpustakaan-list-state', 'perpustakaan-list-state--active' => $kategori->aktif])>
                            {{ $kategori->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td>
                        <x-perpustakaan.table-actions :edit-url="route('pustakawan.kategori-buku.edit', $kategori)"
                            :delete-url="route('pustakawan.kategori-buku.destroy', $kategori)" :subject="$kategori->nama"
                            dialog-id="konfirmasi-hapus-kategori" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="perpustakaan-list-empty">
                        @if (isset($filter['q']) || isset($filter['status']))
                            <strong>Kategori Buku Tidak Ditemukan</strong>
                            <p>Coba ubah atau kosongkan kata kunci, lalu terapkan kembali pencarian.</p>
                        @else
                            <strong>Belum Ada Kategori Buku Ditambahkan</strong>
                            <p>Belum ada klasifikasi bidang buku yang dibuat. Tambahkan kategori baru untuk memudahkan pengelompokan buku.</p>
                            <a href="{{ route('pustakawan.kategori-buku.create') }}" class="perpustakaan-list-add action-button action-button--primary"><x-perpustakaan.icon name="plus" />Tambah Kategori Baru</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<footer class="perpustakaan-list-footer">
    <span>
        Menampilkan <strong>{{ $kategoriBuku->count() }}</strong> dari <strong>{{ $kategoriBuku->total() }}</strong> kategori
    </span>
    <nav aria-label="Navigasi halaman">
        @if ($kategoriBuku->previousPageUrl())
            <a href="{{ $kategoriBuku->previousPageUrl() }}" class="action-button action-button--quiet" aria-label="Halaman sebelumnya">&lsaquo;</a>
        @else
            <button type="button" disabled aria-label="Halaman sebelumnya">&lsaquo;</button>
        @endif
        <span aria-current="page">{{ $kategoriBuku->currentPage() }}</span>
        @if ($kategoriBuku->nextPageUrl())
            <a href="{{ $kategoriBuku->nextPageUrl() }}" class="action-button action-button--quiet" aria-label="Halaman selanjutnya">&rsaquo;</a>
        @else
            <button type="button" disabled aria-label="Halaman selanjutnya">&rsaquo;</button>
        @endif
    </nav>
</footer>

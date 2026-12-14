@use(App\Enums\StatusPublikasiBuku)
<div class="perpustakaan-list-scroll perpustakaan-book-table-scroll" tabindex="0" role="region" aria-label="Tabel data buku">
    <table>
        <thead>
            <tr>
                <th scope="col">No</th><th scope="col">Judul Buku</th><th scope="col">Penulis</th>
                <th scope="col">Kategori</th><th scope="col">Status Publikasi</th><th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $item)
                <tr class="perpustakaan-list-row perpustakaan-book-row">
                    <td>{{ $buku->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="flex items-center gap-2" data-cover-preview>
                            @if ($item->sampul)
                                <img data-cover-image src="{{ route('pustakawan.data-buku.sampul', $item) }}" alt="Sampul {{ $item->judul }}" class="h-12 w-9 shrink-0 rounded object-cover" loading="lazy">
                            @endif
                            <span data-cover-placeholder @if ($item->sampul) hidden @endif class="h-12 w-9 shrink-0 rounded bg-slate-100 text-center leading-[3rem]" aria-label="Belum ada sampul">—</span>
                            <span>{{ $item->judul }}</span>
                        </div>
                    </td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->kategori->pluck('nama')->join(', ') ?: '—' }}</td>
                    <td>
                        <span @class(['perpustakaan-list-state', 'perpustakaan-list-state--active' => $item->status_publikasi === StatusPublikasiBuku::Aktif])>
                            {{ $item->status_publikasi->label() }}
                        </span>
                    </td>
                    <td>
                        <x-perpustakaan.table-actions :edit-url="route('pustakawan.data-buku.edit', $item)"
                            :delete-url="route('pustakawan.data-buku.destroy', $item)" :subject="$item->judul"
                            dialog-id="konfirmasi-hapus-buku" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="perpustakaan-list-empty">
                        @if ($adaFilter || $buku->total())
                            <strong>Buku Tidak Ditemukan</strong>
                            <p>Coba ubah kata kunci atau filter.</p>
                        @else
                            <strong>Belum Ada Buku</strong>
                            <p>Belum ada data koleksi buku digital yang dimuat pada sistem pustaka.</p>
                            <a href="{{ route('pustakawan.data-buku.create') }}" class="perpustakaan-list-add action-button action-button--primary"><x-perpustakaan.icon name="plus" />Tambah Buku</a>
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<footer class="perpustakaan-list-footer">
    <span>Menampilkan <strong>{{ $buku->count() }}</strong> dari <strong>{{ $buku->total() }}</strong> buku</span>
    <nav aria-label="Navigasi halaman">
        @if ($buku->previousPageUrl())
            <a href="{{ $buku->previousPageUrl() }}" class="action-button action-button--quiet" aria-label="Halaman sebelumnya">&lsaquo;</a>
        @else
            <button type="button" disabled aria-label="Halaman sebelumnya">&lsaquo;</button>
        @endif
        <span aria-current="page">{{ $buku->currentPage() }}</span>
        @if ($buku->nextPageUrl())
            <a href="{{ $buku->nextPageUrl() }}" class="action-button action-button--quiet" aria-label="Halaman selanjutnya">&rsaquo;</a>
        @else
            <button type="button" disabled aria-label="Halaman selanjutnya">&rsaquo;</button>
        @endif
    </nav>
</footer>

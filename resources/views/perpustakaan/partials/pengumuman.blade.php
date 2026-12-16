
<section id="pengumuman"
    class="perpustakaan-list perpustakaan-dashboard-announcements"
    aria-labelledby="judul-pengumuman"
    data-pustakawan-announcement-search>

    <div class="perpustakaan-news-panel">

        {{-- Header pengumuman --}}
        <header class="perpustakaan-news-header">

            <div class="perpustakaan-news-heading">

                <h2 id="judul-pengumuman">
                    Pengumuman
                </h2>

            </div>

            <p data-announcement-summary>
                {{ $totalPengumuman }} pengumuman terbit
                yang tersedia untuk Anda.
            </p>

        </header>

        {{-- Live search --}}
        <form class="perpustakaan-news-search-form"
            method="GET"
            action="{{ route('pustakawan.dashboard') }}#pengumuman"
            role="search"
            aria-label="Pencarian pengumuman"
            data-announcement-filter-form>

            <input type="hidden"
                name="q"
                value="{{ $kataKunci }}">

            <x-perpustakaan.search-field
                name="pengumuman_q"
                :value="$filterPengumuman['pengumuman_q'] ?? ''"
                :maxlength="200"
                placeholder="Cari pengumuman..."
                label="Cari pengumuman" />

        </form>

        {{-- Pesan kesalahan pencarian --}}
        <p class="perpustakaan-announcement-feedback"
            data-announcement-feedback
            role="status"
            hidden>
        </p>

        {{-- Daftar pengumuman --}}
        <div id="hasil-pengumuman"
            data-pustakawan-announcement-results
            aria-live="polite"
            aria-busy="false">

            @include('perpustakaan.partials.hasil-pengumuman')

        </div>

    </div>

</section>
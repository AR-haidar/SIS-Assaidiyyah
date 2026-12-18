@php
    $kategoriAktif = (string) (
        $filterPengumuman['pengumuman_kategori'] ?? ''
    );
@endphp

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
                {{ $daftarPengumuman->total() }} dari
                {{ $totalPengumuman }} pengumuman terbit.
            </p>

        </header>

        {{-- Pencarian dan kategori --}}
        <form class="perpustakaan-news-search-form"
            method="GET"
            action="{{ route('pustakawan.dashboard') }}#pengumuman"
            role="search"
            aria-label="Pencarian pengumuman"
            data-announcement-filter-form>

            <input type="hidden"
                name="q"
                value="{{ $kataKunci }}">

            <input type="hidden"
                name="pengumuman_kategori"
                value="{{ $kategoriAktif }}">

            <x-perpustakaan.search-field
                name="pengumuman_q"
                :value="$filterPengumuman['pengumuman_q'] ?? ''"
                :maxlength="200"
                placeholder="Cari pengumuman..."
                label="Cari pengumuman" />

            {{-- Tab kategori --}}
            <div class="perpustakaan-news-tabs"
                role="group"
                aria-label="Filter kategori pengumuman"
                data-announcement-tabs>

                @foreach ($tabPengumuman as $tab)

                    <a href="{{ route('pustakawan.dashboard', [
                            'q' => $kataKunci !== '' ? $kataKunci : null,
                            'pengumuman_q' => $filterPengumuman['pengumuman_q'] ?? null,
                            'pengumuman_kategori' => $tab['value'] !== ''
                                ? $tab['value']
                                : null,
                        ]) }}#pengumuman"

                        class="perpustakaan-news-tab {{ $kategoriAktif === $tab['value'] ? 'is-active' : '' }}"

                        data-pustakawan-category="{{ $tab['value'] }}"

                        @if ($kategoriAktif === $tab['value'])
                            aria-current="true"
                        @endif>

                        <span>
                            {{ $tab['label'] }}
                        </span>

                        <span class="perpustakaan-news-tab-count">
                            {{ $tab['count'] }}
                        </span>

                    </a>

                @endforeach

            </div>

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
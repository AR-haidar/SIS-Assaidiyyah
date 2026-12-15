@php
    $announcementStats = $announcementStats ?? [];
    $announcementTabs = $announcementTabs ?? [];
    $announcementCategories = $announcementCategories ?? collect();
    $announcementIndex = $announcementIndex ?? null;
    $announcementStatuses = $announcementStatuses ?? [
        ['value' => 'terbit', 'label' => 'Terbit'],
        ['value' => 'draft', 'label' => 'Draf'],
        ['value' => 'arsip', 'label' => 'Arsip'],
    ];
@endphp

<section class="shared-announcement-controls" aria-label="Ringkasan dan filter pengumuman">
    @unless (
        ($hideAnnouncementStats ?? false) ||
            request()->is('siswa/dashboard') ||
            request()->is('guru/dashboard') ||
            request()->is('wali-kelas/dashboard'))
        <div class="shared-announcement-stats">
            @foreach ($announcementStats as $stat)
                <article>
                    <span>{{ $stat['label'] }}</span>
                    <strong data-announcement-stat="{{ $stat['key'] }}">{{ $stat['value'] ?? 0 }}</strong>
                    <i aria-hidden="true">{{ $loop->first ? '◉' : ($loop->last ? '▤' : '✓') }}</i>
                </article>
            @endforeach
        </div>
    @endunless

    <nav class="shared-announcement-tabs" aria-label="Kategori pengumuman">
        @foreach ($announcementTabs as $tab)
            @php
                $tabVal = $tab['value'] ?? 'all';
                $isActiveTab = isset($announcementActiveTab)
                    ? (string) $announcementActiveTab === (string) $tabVal
                    : (request('status', '') === '' ? $loop->first : request('status') === $tabVal);
            @endphp
            @isset($tab['url'])
                <a href="{{ $tab['url'] }}" class="{{ $isActiveTab ? 'active' : '' }}"
                    @if ($isActiveTab) aria-current="page" @endif>
                    {{ $tab['label'] }} ({{ $tab['count'] ?? 0 }})
                </a>
            @else
                <button type="button" class="{{ $isActiveTab ? 'active' : '' }}" data-announcement-tab="{{ $tabVal }}"
                    @isset($announcementActiveTab) aria-pressed="{{ $isActiveTab ? 'true' : 'false' }}" @endisset>
                    {{ $tab['label'] }} (<span data-announcement-tab-count>{{ $tab['count'] ?? 0 }}</span>)
                </button>
            @endisset
        @endforeach
    </nav>

    <form class="shared-announcement-filters" method="GET" @if ($announcementIndex) action="{{ $announcementIndex }}" @else data-announcement-search-form @endif>
        <label class="shared-announcement-search">
            <span class="sr-only">Cari pengumuman</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-4-4" />
            </svg>
            <input type="search" name="search" @if ($announcementIndex && request()->routeIs('keuangan.pengumuman.index')) data-keuangan-live-search @endif value="{{ request('search', request('q', '')) }}"
                @isset($announcementSearchMax) maxlength="{{ $announcementSearchMax }}" @endisset
                placeholder="{{ $announcementSearch ?? 'Cari judul pengumuman atau kata kunci' }}">
        </label>

        <label>
            <span class="sr-only">Kategori</span>
            <select name="category" aria-label="Filter kategori">
                <option value="">{{ $announcementCategoryLabel ?? 'Semua Kategori' }}</option>
                @foreach ($announcementCategories as $category)
                    @php
                        $catValue = is_object($category)
                            ? $category->id ?? ($category->label ?? $category->nama)
                            : (is_array($category) ? $category['key'] : $category);
                        $catLabel = is_object($category)
                            ? $category->label ?? ($category->nama ?? $catValue)
                            : (is_array($category) ? $category['label'] : $category);
                    @endphp
                    <option value="{{ $catValue }}" @selected((string) request('category', request('kategori_id', '')) === (string) $catValue)>
                        {{ $catLabel }}
                    </option>
                @endforeach
            </select>
        </label>

        @if ($announcementIndex)
        <label>
            <span class="sr-only">Status</span>
            <select name="status" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach ($announcementStatuses as $status)
                    @php
                        $statusValue = is_array($status) ? $status['value'] ?? '' : $status;
                        $statusLabel = is_array($status) ? $status['label'] ?? $statusValue : $status;
                    @endphp
                    <option value="{{ $statusValue }}" @selected((string) request('status', '') === (string) $statusValue)>
                        {{ $statusLabel }}
                    </option>
                @endforeach
            </select>
        </label>
        @endif

        <button type="submit" class="shared-announcement-filter-button">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M4 5h16l-6.5 7.5V19l-3 1v-7.5L4 5Z" />
            </svg>
            Terapkan Filter
        </button>
    </form>
</section>

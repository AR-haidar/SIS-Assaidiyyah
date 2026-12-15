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

    $statusReq = (string) request('status', '');
    $searchReq = (string) request('search', request('q', ''));
    $categoryReq = (string) request('category', request('kategori_id', ''));
    $hasActiveFilter = $searchReq !== '' || $categoryReq !== '' || $statusReq !== '';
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
                $tabVal = (string) ($tab['value'] ?? 'all');
                $isAllTab = in_array($tabVal, ['all', ''], true);
                $isActiveTab = isset($announcementActiveTab)
                    ? (string) $announcementActiveTab === $tabVal
                    : ($isAllTab
                        ? in_array($statusReq, ['', 'all'], true)
                        : $statusReq === $tabVal ||
                            ($tabVal === 'published' && $statusReq === 'terbit') ||
                            ($tabVal === 'terbit' && $statusReq === 'published') ||
                            ($tabVal === 'archive' && $statusReq === 'arsip') ||
                            ($tabVal === 'arsip' && $statusReq === 'archive'));
            @endphp
            @isset($tab['url'])
                @php
                    $tabHref = $tab['url'];
                    $extraQuery = array_filter(
                        [
                            'search' => $searchReq,
                            'category' => $categoryReq,
                        ],
                        static fn($v) => $v !== '',
                    );
                    if ($extraQuery !== []) {
                        $tabHref .= (str_contains($tabHref, '?') ? '&' : '?') . http_build_query($extraQuery);
                    }
                @endphp
                <a href="{{ $tabHref }}" class="{{ $isActiveTab ? 'active' : '' }}"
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

    <form class="shared-announcement-filters" method="GET"
        @if ($announcementIndex) action="{{ $announcementIndex }}" @else data-announcement-search-form @endif>
        <label class="shared-announcement-search">
            <span class="sr-only">Cari pengumuman</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-4-4" />
            </svg>
            <input type="search" name="search" @if ($announcementIndex && request()->routeIs('keuangan.pengumuman.index')) data-keuangan-live-search @endif
                value="{{ $searchReq }}"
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
                            : (is_array($category)
                                ? $category['key']
                                : $category);
                        $catLabel = is_object($category)
                            ? $category->label ?? ($category->nama ?? $catValue)
                            : (is_array($category)
                                ? $category['label']
                                : $category);
                    @endphp
                    <option value="{{ $catValue }}" @selected($categoryReq === (string) $catValue)>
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
                        <option value="{{ $statusValue }}" @selected($statusReq === (string) $statusValue)>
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

        @if ($announcementIndex && $hasActiveFilter)
            <a href="{{ $announcementIndex }}" class="shared-announcement-filter-button"
                style="background:#ffffff;color:#334155;border:1px solid #cbd5e1;text-decoration:none;">
                Reset
            </a>
        @endif
    </form>
</section>

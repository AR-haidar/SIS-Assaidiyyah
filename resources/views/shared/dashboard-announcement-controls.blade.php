@php
    $announcementGroups = $announcements->countBy(fn ($item) => $item->kategori?->label ?? $item->kategori?->nama ?? $item->kategori_nama ?? 'Informasi Umum');
    $announcementTabs = [['value' => 'all', 'label' => 'Semua Warta', 'count' => $announcements->count()]];
    foreach ($announcementGroups as $category => $count) {
        $announcementTabs[] = ['value' => (string) $category, 'label' => $category, 'count' => $count];
    }
@endphp

@include('shared.announcement-controls', [
    'hideAnnouncementStats' => true,
    'announcementTabs' => $announcementTabs,
    'announcementCategories' => $announcementGroups->keys(),
])

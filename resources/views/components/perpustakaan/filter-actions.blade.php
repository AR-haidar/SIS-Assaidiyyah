@props(['resetUrl'])

<div class="perpustakaan-filter-buttons">
    <button type="submit" class="perpustakaan-list-filter-action action-button">
        <x-perpustakaan.icon name="filter" />Terapkan Filter
    </button>
    <a href="{{ $resetUrl }}" class="perpustakaan-list-filter-action action-button action-button--quiet">
        <x-perpustakaan.icon name="reset" />Reset
    </a>
</div>

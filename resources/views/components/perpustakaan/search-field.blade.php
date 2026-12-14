@props(['name' => 'q', 'value' => '', 'maxlength', 'placeholder', 'label' => null])

<label class="perpustakaan-list-search">
    <x-perpustakaan.icon name="search" />
    <input type="search" name="{{ $name }}" value="{{ $value }}" maxlength="{{ $maxlength }}"
        placeholder="{{ $placeholder }}" aria-label="{{ $label ?? $placeholder }}"
        autocomplete="off" spellcheck="false" enterkeyhint="search">
</label>

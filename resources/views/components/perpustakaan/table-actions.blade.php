@props(['editUrl', 'deleteUrl', 'subject', 'dialogId'])

<div class="perpustakaan-row-actions">
    <a href="{{ $editUrl }}" class="action-button action-button--quiet" aria-label="Edit {{ $subject }}" title="Edit {{ $subject }}">
        <x-perpustakaan.icon name="edit" />
    </a>
    <form method="POST" action="{{ $deleteUrl }}" data-confirm-dialog="{{ $dialogId }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-button action-button--quiet perpustakaan-row-delete"
            aria-label="Hapus {{ $subject }}" title="Hapus {{ $subject }}">
            <x-perpustakaan.icon name="trash" />
        </button>
    </form>
</div>

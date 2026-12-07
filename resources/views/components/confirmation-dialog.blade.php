@props([
    'id',
    'title',
    'message',
    'confirmLabel' => 'Lanjutkan',
    'cancelLabel' => 'Batal',
    'tone' => 'primary',
    'icon' => null,
    'dynamic' => false,
])

<dialog id="{{ $id }}" class="confirmation-dialog" data-tone="{{ $tone }}"
    aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-message">
    <form method="dialog">
        <div class="confirmation-dialog__icon">
            @if ($dynamic)
                @foreach (['save', 'edit', 'delete', 'book', 'receipt', 'upload', 'publish', 'draft', 'shield', 'warning', 'lock', 'exit', 'check'] as $symbol)
                    <x-feedback-icon :name="$symbol" :data-dialog-icon="$symbol" hidden />
                @endforeach
            @else
                <x-feedback-icon :name="$icon ?? ($tone === 'danger' ? 'delete' : 'check')" />
            @endif
        </div>
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
        <p id="{{ $id }}-message">{{ $message }}</p>
        <div class="confirmation-dialog__actions">
            <button type="submit" value="cancel" class="action-button" formnovalidate autofocus>{{ $cancelLabel }}</button>
            <button type="submit" value="confirm" class="action-button">
                {{ $confirmLabel }}
            </button>
        </div>
    </form>
</dialog>

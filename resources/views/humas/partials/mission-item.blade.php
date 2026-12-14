<li class="hm-mission-item" data-mission-item>
    <details class="hm-mission-order" data-mission-order>
        <summary title="Seret atau tekan untuk mengubah urutan" aria-label="Ubah urutan butir misi {{ $nomor }}"
            data-mission-grip>
            <svg viewBox="0 0 16 16" width="14" height="14" fill="currentColor" aria-hidden="true">
                <circle cx="6" cy="4" r="1" />
                <circle cx="10" cy="4" r="1" />
                <circle cx="6" cy="8" r="1" />
                <circle cx="10" cy="8" r="1" />
                <circle cx="6" cy="12" r="1" />
                <circle cx="10" cy="12" r="1" />
            </svg>
        </summary>
        <div class="hm-mission-order-menu">
            <button type="button" class="action-button action-button--quiet" data-mission-up>Geser ke atas</button>
            <button type="button" class="action-button action-button--quiet" data-mission-down>Geser ke bawah</button>
        </div>
    </details>

    <span class="hm-mission-num" data-mission-number aria-hidden="true">{{ $nomor }}</span>
    <div class="hm-mission-copy">
        <p class="hm-mission-text" data-mission-text hidden>{{ $teks }}</p>
        <textarea name="misi[]" class="hm-mission-input" rows="2" maxlength="500"
            aria-label="Butir misi ke-{{ $nomor }}" placeholder="Tulis butir misi" data-mission-input>{{ $teks }}</textarea>
        <small class="hm-mission-status @if ($tersimpan) is-saved @endif" data-mission-status>
            {{ $tersimpan ? 'Tampil di Landing Page' : 'Belum disimpan' }}
        </small>
    </div>

    <div class="hm-mission-controls">
        <button type="button" class="action-button action-button--quiet" title="Edit butir misi"
            aria-label="Edit butir misi ke-{{ $nomor }}" aria-pressed="false" data-mission-edit>
            <span data-mission-pencil><x-feedback-icon name="pencil" /></span>
            <span data-mission-done>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m5 12 5 5L19 8" />
                </svg>
            </span>
        </button>
        <button type="button" class="action-button action-button--quiet" title="Hapus butir misi"
            aria-label="Hapus butir misi ke-{{ $nomor }}" data-mission-remove>
            <x-feedback-icon name="delete" />
        </button>
    </div>
</li>

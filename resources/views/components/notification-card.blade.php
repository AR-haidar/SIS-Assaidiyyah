@props(['type' => 'success', 'title' => '', 'message' => '', 'icon' => null, 'dismissible' => true])

<div {{ $attributes->class('notification-card') }} data-notification="{{ $type }}"
    role="{{ in_array($type, ['error', 'banner'], true) ? 'alert' : 'status' }}">
    <span class="notification-card__icon">
        <x-feedback-icon :name="$icon ?? match ($type) { 'error' => 'error', 'banner' => 'warning', default => 'check' }" />
    </span>
    <div class="notification-card__content">
        <strong data-notification-title>{{ $title }}</strong>
        <p data-notification-message @if (!$message) hidden @endif>{{ $message }}</p>
    </div>
    @if ($dismissible)
        <button type="button" class="notification-card__close" data-notification-close aria-label="Tutup notifikasi">
            <x-feedback-icon name="close" />
        </button>
    @endif
    {{ $slot }}
</div>

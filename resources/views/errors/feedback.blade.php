<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | SIS Assaidiyyah</title>
    @vite('resources/css/components/feedback.css')
</head>
<body>
    <main class="feedback-error-page">
        <x-notification-card type="banner" :title="$title" :message="$message" :icon="$icon ?? 'warning'" :dismissible="false">
            @if (!empty($retry))
                <a href="{{ $retry }}" class="notification-card__retry">Coba Lagi</a>
            @endif
        </x-notification-card>
        <a href="{{ url('/') }}">Kembali ke Beranda</a>
    </main>
</body>
</html>

@props(['confirmationClass' => '', 'showFlash' => true])

@php
    $status = session('status') ?? session('success') ?? session('pesan_kontak_status');
    $statusTitle = session('status_title', $status);
    $failure = session('error') ?? ($errors ?? null)?->first('simpan');
    $details = session('status_detail') ?? match ($statusTitle) {
        'Buku berhasil ditambahkan.' => 'Buku baru telah tersedia di katalog perpustakaan.',
        'Data siswa berhasil ditambahkan.' => 'Data siswa baru telah tersimpan di daftar induk.',
        'Data siswa berhasil diperbarui.' => 'Perubahan informasi siswa telah disimpan.',
        'Tagihan berhasil dibuat.' => 'Tagihan baru telah ditambahkan ke akun siswa.',
        'Konten berhasil dipublikasikan.' => 'Pembaruan telah tayang di Landing Page publik.',
        'Pembayaran berhasil diverifikasi dan dicatat.' => 'Status tagihan siswa telah diperbarui.',
        default => null,
    };
@endphp

<div class="notification-stack" data-notification-stack>
    @if ($showFlash && is_string($status) && $status !== '')
        <x-notification-card :title="$statusTitle" :message="$details" />
    @endif
    @if ($showFlash && is_string($failure) && $failure !== '')
        <x-notification-card type="error" :title="session('error_title', 'Gagal memproses permintaan')" :message="$failure" />
    @endif
</div>
@foreach (['success', 'error', 'info'] as $kind)
    <template data-notification-template="{{ $kind }}">
        <x-notification-card :type="$kind" />
    </template>
@endforeach

<template data-field-errors data-errors="{{ json_encode(($errors ?? null)?->getBag('default')->getMessages() ?? []) }}"></template>

<x-confirmation-dialog id="site-confirmation" title="Konfirmasi" message="" :class="$confirmationClass" :dynamic="true" />

<template data-offline-notification>
    <x-notification-card type="banner" title="Koneksi bermasalah"
        message="Tidak dapat terhubung ke server. Periksa koneksi internet Anda." :dismissible="false">
        <button type="button" class="notification-card__retry" data-notification-retry>Coba Lagi</button>
    </x-notification-card>
</template>

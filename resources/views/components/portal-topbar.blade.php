@props(['roleLabel', 'name' => null, 'sidebarId' => null])

@php
    $pengguna = auth()->user();
    $displayName = $name ?? $pengguna?->nama_tampil ?? $roleLabel;
    $tahunAjaran = \App\Models\TahunAjaran::query()->aktif()->latest('tanggal_mulai')->value('kode');
    $namaSekolah = \Illuminate\Support\Facades\Schema::hasTable('sekolah')
        ? (\App\Models\Sekolah::query()->value('nama') ?: 'MI Assaidiyyah')
        : 'MI Assaidiyyah';
    $identitasTambahan = '';
    if (mb_strtolower($roleLabel) === 'siswa') {
        $nisn = $pengguna?->siswa?->nisn;
        if (filled($nisn)) {
            $identitasTambahan = 'NISN ' . $nisn;
        }
    } else {
        $pegawai = $pengguna?->pegawai;
        if (filled($pegawai?->nip)) {
            $identitasTambahan = 'NIP ' . $pegawai->nip;
        } elseif (filled($pegawai?->nuptk)) {
            $identitasTambahan = 'NUPTK ' . $pegawai->nuptk;
        }
    }
    $roleSubtitle = $identitasTambahan !== '' ? $roleLabel . ' · ' . $identitasTambahan : $roleLabel;
    $menuLabel = 'Buka menu ' . mb_strtolower($roleLabel);
@endphp

<header class="siswa-topbar portal-topbar">
    <div class="portal-topbar-start">
        @if ($sidebarId)
            <button type="button" class="portal-menu-toggle" id="sidebarToggle" aria-controls="{{ $sidebarId }}"
                title="{{ $menuLabel }}" aria-label="{{ $menuLabel }}" aria-expanded="false">
                <span class="portal-menu-open"><x-landing-icon name="menu" :size="20" /></span>
                <span class="portal-menu-close"><x-landing-icon name="close" :size="20" /></span>
            </button>
        @endif

        <a href="{{ url('/') }}" class="portal-topbar-brand" aria-label="Beranda {{ $namaSekolah }}">
            <img src="{{ asset('images/logo-assaidiyyah.png') }}" class="portal-topbar-logo" width="38" height="38" alt="">
            <div class="portal-topbar-brand-text">
                <div class="portal-topbar-school">{{ $namaSekolah }}</div>
                <div class="portal-topbar-system">Sistem Informasi Madrasah</div>
            </div>
        </a>
    </div>

    <div class="portal-topbar-end">
        <div class="portal-topbar-year">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 10v6M2 10l10-5 10 5-10 5zM6 12v5c3 3 9 3 12 0v-5" />
            </svg>
            <div>Tahun Ajaran</div>
            <div class="portal-topbar-year-value">{{ $tahunAjaran ?? '—' }}</div>
        </div>
        <div class="portal-topbar-divider" aria-hidden="true"></div>
        <div class="portal-topbar-identity">
            <div class="portal-topbar-name" title="{{ $displayName }}">{{ $displayName }}</div>
            <div class="portal-topbar-role">{{ $roleSubtitle }}</div>
        </div>
        <div class="portal-topbar-avatar" aria-hidden="true">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4" />
                <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
            </svg>
        </div>
    </div>
</header>

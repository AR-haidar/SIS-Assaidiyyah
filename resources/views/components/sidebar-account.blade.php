@props(['peran'])
@php($namaTampil = auth()->user()?->nama_tampil ?? $peran)

<div class="sidebar-footer shrink-0">
    <div class="sidebar-user-card flex items-center gap-3">
        <div class="sidebar-user-avatar shrink-0">
            {{ mb_strtoupper(mb_substr($namaTampil, 0, 1)) }}
        </div>

        <div class="min-w-0 flex-1">
            <div class="sidebar-user-name truncate">
                {{ $namaTampil }}
            </div>
            <div class="sidebar-user-meta truncate">MI Assaidiyyah</div>
        </div>

        <x-sidebar-logout />
    </div>
</div>

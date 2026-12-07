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

        <form action="{{ route('logout') }}" method="POST" class="shrink-0"
            data-confirm-action="logout">
            @csrf
            <button type="submit" title="Keluar dari sistem" aria-label="Keluar"
                class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-current opacity-65 transition-all duration-150 hover:bg-red-500/15 hover:text-red-500 hover:opacity-100 focus:outline-none focus:ring-2 focus:ring-red-500/40">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="17" height="17" class="h-4 w-4"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
            </button>
        </form>
    </div>
</div>

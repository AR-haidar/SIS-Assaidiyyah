@props(['peran'])

@php($ruteProfil = $peran.'.profil.edit')

<a href="{{ route($ruteProfil) }}" @class(['sidebar-nav-item', 'active' => request()->routeIs($ruteProfil)])
    @if (request()->routeIs($ruteProfil)) aria-current="page" @endif>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="7" r="3.5" />
        <path d="M4 20v-2c0-2.2 3.6-4 8-4s8 1.8 8 4v2z" />
    </svg>
    Profil
</a>

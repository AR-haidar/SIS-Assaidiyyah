@props(['dialog'])

@if (\Illuminate\Support\Facades\Route::has('logout'))
    <form action="{{ route('logout') }}" method="POST" data-confirm-dialog="{{ $dialog }}">
        @csrf
        <button type="submit" class="action-button portal-logout-button">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            </svg>
            Keluar
        </button>
    </form>
@endif

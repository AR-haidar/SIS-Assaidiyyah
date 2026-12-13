<form action="{{ route('logout') }}" method="POST" data-confirm-dialog="konfirmasi-keluar">
    @csrf
    <button type="submit" class="action-button action-button--danger">Keluar</button>
</form>
<x-confirmation-dialog id="konfirmasi-keluar" title="Keluar dari sistem?"
    message="Anda akan kembali ke halaman masuk." confirm-label="Keluar" cancel-label="Batal" tone="danger" />

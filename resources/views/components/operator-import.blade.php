@props(['modul', 'label'])

<section class="operator-student-import" aria-label="Impor {{ $label }}">
    <h2>Impor {{ $label }}</h2>
    <p class="my-2 text-sm">Gunakan templat yang tersedia. Format XLSX, XLS, atau CSV dengan ukuran maksimal 10 MB.</p>
    <form method="POST" action="{{ route('operator.impor.' . $modul) }}" enctype="multipart/form-data"
        data-confirm-action="import" class="flex flex-wrap items-end gap-3">
        @csrf
        <label class="text-sm">
            File {{ $label }}
            <input type="file" name="file" required accept=".xlsx,.xls,.csv"
                data-file-max-bytes="10485760" class="mt-1 block max-w-full rounded-md border border-slate-300 p-2">
        </label>
        <button type="submit" class="action-button action-button--primary">Impor Data</button>
        <a class="action-button" href="{{ route('operator.impor.template.' . $modul) }}">Unduh Templat</a>
    </form>
    @error('file')
        <p class="mt-2 text-sm text-red-700" role="alert">{{ $message }}</p>
    @enderror
    @if (session('import_warnings'))
        <details class="mt-3 text-sm">
            <summary class="cursor-pointer">Lihat catatan impor</summary>
            <ul class="list-disc pl-5">
                @foreach (session('import_warnings') as $peringatan)
                    <li>{{ $peringatan }}</li>
                @endforeach
            </ul>
        </details>
    @endif
</section>

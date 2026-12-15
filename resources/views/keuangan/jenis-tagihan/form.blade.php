@php
    $formKey = $jenis?->getKey() ?? 'tambah';
    $restore = (string) old('jenis_form') === (string) $formKey;
    $value = fn ($field, $default) => $restore ? old($field, $default) : $default;
    $namaJenis = \App\Support\IstilahTagihan::gunakanInfaq((string) $value('nama', $jenis?->namaTampil()));
@endphp
<form method="POST" action="{{ $jenis ? route('keuangan.jenis-tagihan.update', $jenis) : route('keuangan.jenis-tagihan.store') }}"
    class="keuangan-jenis-form flex flex-wrap items-end gap-3" data-confirm-action="{{ $jenis ? 'update' : 'save' }}">
    @csrf
    @if ($jenis) @method('PUT') @endif
    <input type="hidden" name="jenis_form" value="{{ $formKey }}">
    <label class="block text-sm">
        Nama
        <input class="block w-full rounded-md border border-slate-300 p-2" name="nama" required maxlength="60" value="{{ $namaJenis }}">
    </label>
    <label class="block text-sm">
        Periode
        <select class="block rounded-md border border-slate-300 p-2" name="bulanan">
            <option value="1" @selected((bool) $value('bulanan', $jenis?->bulanan ?? true))>Bulanan</option>
            <option value="0" @selected(!(bool) $value('bulanan', $jenis?->bulanan ?? true))>Sekali bayar</option>
        </select>
    </label>
    <label class="block text-sm">
        Status
        <select class="block rounded-md border border-slate-300 p-2" name="aktif">
            <option value="1" @selected((bool) $value('aktif', $jenis?->aktif ?? true))>Aktif</option>
            <option value="0" @selected(!(bool) $value('aktif', $jenis?->aktif ?? true))>Nonaktif</option>
        </select>
    </label>
    <button type="submit" class="action-button action-button--primary">{{ $jenis ? 'Simpan Perubahan' : 'Tambah Jenis Tagihan' }}</button>
</form>

@extends('keuangan.layout')
@section('title', ($pengumuman->exists ?? false) ? 'Edit Pengumuman Keuangan' : 'Tambah Pengumuman Keuangan')
@section('content')
    @php
        $isEdit = $pengumuman->exists ?? false;
        $judul = \App\Support\IstilahTagihan::gunakanInfaq((string) old('judul', $pengumuman->judul ?? ''));
        $isi = \App\Support\IstilahTagihan::gunakanInfaq((string) old('isi', $pengumuman->isi ?? ''));
        $daftarKategori = $daftarKategori ?? collect();
        $sasaranTerpilih = (array) old('sasaran', $isEdit ? $sasaranTersimpan : ['murid']);
        $sasaranPeran = [
            'murid' => 'Siswa / Wali',
            'semua' => 'Semua Penerima',
            'guru' => 'Guru',
            'wali_kelas' => 'Wali Kelas',
            'keuangan' => 'Keuangan',
            'operator' => 'Operator',
            'kepala' => 'Kepala Madrasah',
            'pustakawan' => 'Pustakawan',
            'humas' => 'Humas',
        ];
        $urlIndex = \Illuminate\Support\Facades\Route::has('keuangan.pengumuman.index')
            ? route('keuangan.pengumuman.index')
            : url('/keuangan/pengumuman');
        $formAction = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('keuangan.pengumuman.update')
                ? route('keuangan.pengumuman.update', $pengumuman)
                : url('/keuangan/pengumuman/' . $pengumuman->id))
            : (\Illuminate\Support\Facades\Route::has('keuangan.pengumuman.store')
                ? route('keuangan.pengumuman.store')
                : url('/keuangan/pengumuman'));
        $urlDestroy = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('keuangan.pengumuman.destroy')
                ? route('keuangan.pengumuman.destroy', $pengumuman)
                : url('/keuangan/pengumuman/' . $pengumuman->id))
            : null;
    @endphp
    <section class="keuangan-payments">
        @include('keuangan.partials.back-link', [
            'href' => $urlIndex,
            'label' => 'Kembali ke Pengumuman Keuangan',
        ])

        <header class="keuangan-payments-heading">
            <h1>{{ $isEdit ? 'Edit Pengumuman Keuangan' : 'Tambah Pengumuman Keuangan' }}</h1>
        </header>

        @if ($errors->any())
            <div role="alert" class="keuangan-alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-confirm-action="announcement" class="keuangan-revision-form">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <label>
                Judul
                <input type="text" name="judul" value="{{ $judul }}" required maxlength="200">
            </label>
            <label>
                Tanggal Publikasi
                <input type="date" name="tanggal_terbit"
                    value="{{ old('tanggal_terbit', isset($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->format('Y-m-d') : now()->format('Y-m-d')) }}"
                    required>
            </label>
            <label>
                Jenis Informasi
                <select name="kategori_id">
                    <option value="">Tanpa Kategori</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected((string) old('kategori_id', $pengumuman->kategori_id ?? '') === (string) $kat->id)>
                            {{ $kat->label ?? $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </label>
            <label>
                Status
                @php $statusVal = old('status', $pengumuman->status?->value ?? 'draft'); @endphp
                <select name="status">
                    <option value="terbit" @selected($statusVal === 'terbit')>Terbit</option>
                    <option value="draft" @selected($statusVal === 'draft')>Draf</option>
                    <option value="arsip" @selected($statusVal === 'arsip')>Arsip</option>
                </select>
            </label>
            <fieldset class="form-wide keuangan-announcement-targets">
                <legend class="font-semibold">Penerima Pengumuman</legend>
                <div class="mt-2 flex flex-wrap gap-x-4 gap-y-2">
                    @foreach ($sasaranPeran as $kode => $label)
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="sasaran[]" value="{{ $kode }}" @checked(in_array($kode, $sasaranTerpilih, true))>
                            {{ $label }}
                        </label>
                    @endforeach
                </div>
                @if ($daftarRombel->isNotEmpty())
                    <details class="mt-2" @if (collect($sasaranTerpilih)->contains(fn ($item) => is_string($item) && str_starts_with($item, 'rombel:'))) open @endif>
                        <summary class="cursor-pointer font-medium">Pilih rombel tertentu</summary>
                        <div class="mt-2 flex flex-wrap gap-x-4 gap-y-2">
                            @foreach ($daftarRombel as $rombel)
                                <label class="inline-flex items-center gap-2">
                                    <input type="checkbox" name="sasaran[]" value="rombel:{{ $rombel->id }}"
                                        @checked(in_array('rombel:'.$rombel->id, $sasaranTerpilih, true))>
                                    {{ $rombel->nama }} · {{ $rombel->tahunAjaran?->kode ?? '—' }}
                                </label>
                            @endforeach
                        </div>
                    </details>
                @endif
            </fieldset>
            <label class="form-wide">
                Isi Pengumuman
                <textarea name="isi" rows="5" required>{{ $isi }}</textarea>
            </label>
            <label class="form-wide">
                Lampiran (opsional)
                <input name="lampiran" type="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                <small>JPG, PNG, PDF, DOC, atau DOCX. Maksimal 15 MB.</small>
            </label>
            @if ($isEdit && $pengumuman->lampiran->isNotEmpty())
                <ul class="form-wide list-disc pl-5">
                    @foreach ($pengumuman->lampiran as $lampiran)
                        <li>
                            @if ($lampiran->tersediaDiPenyimpanan())
                                <a class="font-medium underline" href="{{ route('keuangan.pengumuman.lampiran', [$pengumuman, $lampiran]) }}">
                                    {{ $lampiran->nama_asli }}
                                </a>
                            @else
                                {{ $lampiran->nama_asli }} (berkas tidak tersedia)
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="form-wide form-actions">
                <a class="keuangan-button" href="{{ $urlIndex }}">Batal</a>
                <button type="submit" class="keuangan-button keuangan-button-primary">Simpan Pengumuman</button>
            </div>
        </form>

        @if ($isEdit && $urlDestroy)
            <form method="POST" action="{{ $urlDestroy }}" class="keuangan-delete-form" data-confirm-action="announcement-delete">
                @csrf
                @method('DELETE')
                <button type="submit" class="keuangan-button keuangan-delete-announcement">Hapus Pengumuman</button>
            </form>
        @endif
    </section>
@endsection

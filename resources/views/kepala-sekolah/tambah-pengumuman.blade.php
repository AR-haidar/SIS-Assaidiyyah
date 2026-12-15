@extends('kepala-sekolah.layout')
@section('title', $pengumuman->exists ?? false ? 'Edit Pengumuman' : 'Buat Pengumuman')
@section('page-class', 'ks-announcements-page')

@section('content')
    @php
        $isEdit = $pengumuman->exists ?? false;
        $daftarKategori = $daftarKategori ?? collect();
        $daftarRombel = $daftarRombel ?? collect();

        $urlIndex = \Illuminate\Support\Facades\Route::has('kepala.pengumuman.index')
            ? route('kepala.pengumuman.index')
            : (\Illuminate\Support\Facades\Route::has('operator.pengumuman.index')
                ? route('operator.pengumuman.index')
                : url('/kepala-sekolah/pengumuman'));

        $formAction = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('kepala.pengumuman.update')
                ? route('kepala.pengumuman.update', $pengumuman)
                : (\Illuminate\Support\Facades\Route::has('operator.pengumuman.update')
                    ? route('operator.pengumuman.update', $pengumuman)
                    : url('/operator/pengumuman/' . $pengumuman->id)))
            : (\Illuminate\Support\Facades\Route::has('kepala.pengumuman.store')
                ? route('kepala.pengumuman.store')
                : (\Illuminate\Support\Facades\Route::has('operator.pengumuman.store')
                    ? route('operator.pengumuman.store')
                    : url('/operator/pengumuman')));

        $statusDefault = $isEdit
            ? ($pengumuman->status?->value ?? (string) ($pengumuman->status ?? 'draft'))
            : 'draft';
        if (
            $statusDefault === 'terbit'
            && ! empty($pengumuman->tanggal_terbit)
            && \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->isFuture()
        ) {
            $statusDefault = 'terjadwal';
        }
        $statusSaatIni = old('mode_publikasi') === 'terjadwal'
            ? 'terjadwal'
            : old('status', $statusDefault);

        $sasaranRaw = old('sasaran', $sasaranTersimpan ?? ($isEdit ? $pengumuman->sasaran ?? [] : []));
        if ($sasaranRaw instanceof \Illuminate\Support\Collection) {
            $sasaranTerpilih = $sasaranRaw
                ->map(function ($item) {
                    if (is_string($item)) {
                        return $item;
                    }
                    $jenis = $item->jenis_sasaran ?? '';
                    return $jenis === 'rombel' && !empty($item->rombel_id) ? 'rombel:' . $item->rombel_id : $jenis;
                })
                ->filter()
                ->values()
                ->all();
        } elseif (is_string($sasaranRaw)) {
            $decoded = json_decode($sasaranRaw, true);
            $sasaranTerpilih = is_array($decoded)
                ? $decoded
                : array_filter(array_map('trim', explode(',', $sasaranRaw)));
        } elseif (is_array($sasaranRaw)) {
            $sasaranTerpilih = $sasaranRaw;
        } else {
            $sasaranTerpilih = [];
        }

        $lampiranKoleksi = $isEdit ? $pengumuman->lampiran ?? collect() : collect();
        if ($lampiranKoleksi instanceof \Illuminate\Database\Eloquent\Model) {
            $lampiranKoleksi = collect([$lampiranKoleksi]);
        } elseif (is_array($lampiranKoleksi)) {
            $lampiranKoleksi = collect($lampiranKoleksi);
        }

        $lampiranPertama = $lampiranKoleksi->first();
        $namaLampiran = is_object($lampiranPertama)
            ? $lampiranPertama->nama_asli ??
                ($lampiranPertama->nama ??
                    (isset($lampiranPertama->path) ? basename((string) $lampiranPertama->path) : null))
            : (is_string($lampiranPertama)
                ? basename($lampiranPertama)
                : null);

        $pathLampiran = is_object($lampiranPertama)
            ? $lampiranPertama->path ?? null
            : (is_string($lampiranPertama)
                ? $lampiranPertama
                : null);

        $urlLampiran = $pathLampiran
            ? (\Illuminate\Support\Str::startsWith($pathLampiran, ['http://', 'https://'])
                ? $pathLampiran
                : \Illuminate\Support\Facades\Storage::url(ltrim((string) $pathLampiran, '/')))
            : null;
    @endphp

    <style>
        .ks-ann-form-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        /* Header Halaman */
        .ks-ann-form-page .ks-page-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .ks-ann-form-page .ks-page-heading h1 {
            margin: 0;
            font-size: clamp(24px, 2.4vw, 28px);
            font-weight: 700;
            color: #173b66 !important;
        }

        .ks-ann-form-page .ks-page-heading p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #60758d;
        }

        .ks-ann-form-page .ks-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid #cbd8e7;
            border-radius: 8px;
            background: #ffffff;
            color: #405875;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .ks-ann-form-page .ks-btn-back:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #206bc7;
        }

        /* Alert Error */
        .ks-ann-form-page .ks-alert-error {
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .ks-ann-form-page .ks-alert-error strong {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .ks-ann-form-page .ks-alert-error ul {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        /* Grid Utama 2 Kolom */
        .ks-ann-form-page .ks-ann-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .ks-ann-form-page .ks-form-card {
            display: flex;
            flex-direction: column;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: none;
            overflow: visible;
        }

        .ks-ann-form-page .ks-form-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 16px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e5ebf2;
            border-radius: 10px 10px 0 0;
        }

        .ks-ann-form-page .ks-form-card-head h2 {
            margin: 0;
            font-size: 17px !important;
            font-weight: 600 !important;
            color: #173b66 !important;
        }

        .ks-ann-form-page .ks-form-card-head span {
            font-size: 12px;
            color: #64748b;
        }

        .ks-ann-form-page .ks-form-card-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px;
        }

        .ks-ann-form-page .ks-two-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        /* Field Input */
        .ks-ann-form-page .ks-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 0;
            padding: 0;
            border: 0;
            min-width: 0;
        }

        .ks-ann-form-page .ks-field-label {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .ks-ann-form-page .ks-field-label b {
            color: #dc2626;
        }

        .ks-ann-form-page .ks-field-label small {
            font-size: 11.5px;
            font-weight: 500;
            color: #64748b;
        }

        .ks-ann-form-page input[type="text"],
        .ks-ann-form-page input[type="date"],
        .ks-ann-form-page select,
        .ks-ann-form-page textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .ks-ann-form-page input[type="text"],
        .ks-ann-form-page input[type="date"],
        .ks-ann-form-page select {
            min-height: 42px;
        }

        .ks-ann-form-page textarea {
            min-height: 170px;
            resize: vertical;
            line-height: 1.55;
        }

        .ks-ann-form-page input:focus,
        .ks-ann-form-page select:focus,
        .ks-ann-form-page textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        /* Target Penerima */
        .ks-ann-form-page .ks-recipient-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 2px;
        }

        .ks-ann-form-page .ks-option-tile {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .ks-ann-form-page .ks-option-tile:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .ks-ann-form-page .ks-option-tile input[type="checkbox"],
        .ks-ann-form-page .ks-option-tile input[type="radio"] {
            margin-top: 2px;
            accent-color: #2563eb;
            flex-shrink: 0;
        }

        .ks-ann-form-page .ks-option-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ks-ann-form-page .ks-option-text strong {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }

        .ks-ann-form-page .ks-option-text small {
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.35;
        }

        /* Upload Lampiran */
        .ks-ann-form-page .ks-existing-file {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 12.5px;
            color: #334155;
        }

        .ks-ann-form-page .ks-existing-file a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .ks-ann-form-page .ks-existing-file a:hover {
            text-decoration: underline;
        }

        .ks-ann-form-page .ks-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 18px 16px;
            border: 1.5px dashed #cbd5e1;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .ks-ann-form-page .ks-upload-box:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .ks-ann-form-page .ks-upload-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .ks-ann-form-page .ks-upload-box strong {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }

        .ks-ann-form-page .ks-upload-box small {
            font-size: 12px;
            color: #64748b;
        }

        .ks-ann-form-page .ks-upload-box input[type="file"] {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        /* Sidebar Publikasi */
        .ks-ann-form-page .ks-status-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ks-ann-form-page .ks-pin-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid #c8dcf7;
            border-radius: 10px;
            background: #f4f9ff;
            cursor: pointer;
            line-height: 1.45;
        }

        .ks-ann-form-page .ks-pin-box input[type="checkbox"] {
            margin-top: 3px;
            accent-color: #206bc7;
            flex-shrink: 0;
        }

        .ks-ann-form-page .ks-option-tile:has(input:checked) {
            border-color: #206bc7;
            background: #f0f6ff;
        }

        /* Footer Aksi Form */
        .ks-ann-form-page .ks-form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
            padding: 14px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .ks-ann-form-page .ks-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #cbd8e7;
            border-radius: 8px;
            background: #ffffff;
            color: #405875;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .ks-ann-form-page .ks-btn-cancel:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #206bc7;
        }

        .ks-ann-form-page .ks-btn-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #c8dcf7;
            border-radius: 8px;
            background: #f4f9ff;
            color: #206bc7;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .ks-ann-form-page .ks-btn-draft:hover {
            background: #206bc7;
            border-color: #206bc7;
            color: #ffffff;
        }

        .ks-ann-form-page .ks-btn-publish {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 0 18px;
            border: 1px solid #206bc7;
            border-radius: 8px;
            background: #206bc7;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .ks-ann-form-page .ks-btn-publish:hover {
            background: #1956a3;
            border-color: #1956a3;
        }

        @media (max-width: 1024px) {
            .ks-ann-form-page .ks-ann-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {

            .ks-ann-form-page .ks-two-col,
            .ks-ann-form-page .ks-recipient-grid {
                grid-template-columns: 1fr;
            }

            .ks-ann-form-page .ks-form-actions {
                justify-content: stretch;
            }

            .ks-ann-form-page .ks-form-actions>* {
                flex: 1;
            }
        }
    </style>

    <section class="ks-ann-form-page">
        <header class="ks-page-heading">
            <div>
                <h1>{{ $isEdit ? 'Edit Pengumuman & Edaran' : 'Formulir Pembuatan & Publikasi Pengumuman' }}</h1>
                <p>Susun naskah edaran resmi Kepala Madrasah, tetapkan target penerima, dan atur waktu penayangan.</p>
            </div>
            <a href="{{ $urlIndex }}" class="ks-btn-back">&larr; Kembali ke Daftar Pengumuman</a>
        </header>

        @if ($errors->any())
            <div role="alert" class="ks-alert-error">
                <strong>Periksa kembali isian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="ks-ann-form">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="ks-ann-layout">
                {{-- Kolom Kiri: Konten Surat & Sasaran --}}
                <section class="ks-form-card">
                    <header class="ks-form-card-head">
                        <h2>Konten Surat &amp; Sasaran Distribusi</h2>
                        <span><strong style="color:#dc2626;">*</strong> Wajib diisi</span>
                    </header>

                    <div class="ks-form-card-body">
                        <div class="ks-field">
                            <label for="ks-ann-judul" class="ks-field-label">
                                <span>Judul Pengumuman <b>*</b></span>
                                <small>Maks. 120 karakter</small>
                            </label>
                            <input id="ks-ann-judul" type="text" name="judul" maxlength="120"
                                value="{{ old('judul', $pengumuman->judul ?? '') }}"
                                placeholder="Masukkan judul pengumuman atau surat edaran resmi..." required>
                        </div>

                        <div class="ks-two-col">
                            <div class="ks-field">
                                <label for="ks-ann-kategori" class="ks-field-label">
                                    <span>Kategori Pengumuman <b>*</b></span>
                                </label>
                                <select id="ks-ann-kategori" name="kategori_id" required>
                                    <option value="">Pilih kategori pengumuman...</option>
                                    @forelse ($daftarKategori as $kat)
                                        <option value="{{ $kat->id }}" @selected((string) old('kategori_id', $pengumuman->kategori_id ?? '') === (string) $kat->id)>
                                            {{ $kat->label ?? $kat->nama }}
                                        </option>
                                    @empty
                                        <option value="Akademik" @selected(old('kategori_id', $pengumuman->kategori_id ?? '') === 'Akademik')>Akademik</option>
                                        <option value="Kesiswaan" @selected(old('kategori_id', $pengumuman->kategori_id ?? '') === 'Kesiswaan')>Kesiswaan</option>
                                        <option value="Keuangan" @selected(old('kategori_id', $pengumuman->kategori_id ?? '') === 'Keuangan')>Keuangan</option>
                                        <option value="Informasi Umum" @selected(old('kategori_id', $pengumuman->kategori_id ?? '') === 'Informasi Umum')>Informasi Umum</option>
                                    @endforelse
                                </select>
                            </div>

                            <div class="ks-field">
                                <label for="ks-ann-nomor-surat" class="ks-field-label">
                                    <span>Nomor Surat / Edaran</span>
                                    <small>Opsional</small>
                                </label>
                                <input id="ks-ann-nomor-surat" type="text" name="nomor_surat"
                                    value="{{ old('nomor_surat', $pengumuman->nomor_surat ?? '') }}"
                                    placeholder="Contoh: 045/MI-ASD/PP.00/IX/2026">
                            </div>
                        </div>

                        <fieldset class="ks-field">
                            <legend class="ks-field-label" style="margin-bottom:4px;">
                                <span>Target Penerima Pengumuman <b>*</b></span>
                            </legend>
                            <div class="ks-recipient-grid">
                                <label class="ks-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="semua" @checked(in_array('semua', $sasaranTerpilih, true))>
                                    <span class="ks-option-text">
                                        <strong>Semua Warga Madrasah</strong>
                                        <small>Seluruh guru, staf, siswa, dan wali murid</small>
                                    </span>
                                </label>

                                <label class="ks-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="guru" @checked(in_array('guru', $sasaranTerpilih, true))>
                                    <span class="ks-option-text">
                                        <strong>Dewan Guru &amp; Staf</strong>
                                        <small>Pendidik dan tenaga kependidikan</small>
                                    </span>
                                </label>

                                <label class="ks-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="murid" @checked(in_array('murid', $sasaranTerpilih, true))>
                                    <span class="ks-option-text">
                                        <strong>Siswa &amp; Wali Murid</strong>
                                        <small>Peserta didik kelas I s.d. VI</small>
                                    </span>
                                </label>

                                <label class="ks-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="pustakawan" @checked(in_array('pustakawan', $sasaranTerpilih, true))>
                                    <span class="ks-option-text">
                                        <strong>Pustakawan</strong>
                                        <small>Staf pengelola perpustakaan</small>
                                    </span>
                                </label>

                                @foreach ($daftarRombel as $rombel)
                                    <label class="ks-option-tile">
                                        <input type="checkbox" name="sasaran[]" value="rombel:{{ $rombel->id }}"
                                            @checked(in_array('rombel:' . $rombel->id, $sasaranTerpilih, true))>
                                        <span class="ks-option-text">
                                            <strong>{{ $rombel->nama }}</strong>
                                            <small>Rombongan belajar khusus</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="ks-field">
                            <label for="ks-ann-isi" class="ks-field-label">
                                <span>Isi Naskah Pengumuman <b>*</b></span>
                            </label>
                            <textarea id="ks-ann-isi" name="isi"
                                placeholder="Tuliskan isi lengkap pengumuman atau surat edaran resmi di sini..." required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
                        </div>

                        <div class="ks-field">
                            <span class="ks-field-label">
                                <span>Dokumen Lampiran Resmi</span>
                                <small>Opsional</small>
                            </span>

                            @if (!empty($namaLampiran))
                                <div class="ks-existing-file">
                                    <span>
                                        Lampiran tersimpan: <strong>{{ $namaLampiran }}</strong>
                                        @if (is_object($lampiranPertama) && !empty($lampiranPertama->ukuran_byte))
                                            <small>({{ number_format((int) $lampiranPertama->ukuran_byte / 1024, 1) }}
                                                KB)</small>
                                        @endif
                                    </span>
                                    @if (!empty($urlLampiran))
                                        <a href="{{ $urlLampiran }}" target="_blank" rel="noopener noreferrer">Lihat
                                            Berkas</a>
                                    @endif
                                </div>
                            @endif

                            <label for="ks-ann-lampiran" class="ks-upload-box" style="position:relative;">
                                <span class="ks-upload-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 16V4" />
                                        <path d="m7 9 5-5 5 5" />
                                        <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2" />
                                    </svg>
                                </span>
                                <strong>Pilih berkas lampiran (JPG, PNG, PDF, DOC, DOCX)</strong>
                                <small id="ks-ann-lampiran-label">Belum ada berkas baru dipilih (maks. 15 MB)</small>
                                <input id="ks-ann-lampiran" type="file" name="lampiran"
                                    accept="image/jpeg,image/png,.pdf,.doc,.docx">
                            </label>
                        </div>
                    </div>
                </section>

                {{-- Kolom Kanan: Atribut Publikasi --}}
                <aside class="ks-form-card">
                    <header class="ks-form-card-head">
                        <h2>Atribut Publikasi</h2>
                    </header>

                    <div class="ks-form-card-body">
                        <fieldset class="ks-field">
                            <legend class="ks-field-label" style="margin-bottom:4px;">
                                <span>Status Naskah</span>
                            </legend>
                            <div class="ks-status-list">
                                <label class="ks-option-tile">
                                    <input type="radio" name="status" value="draft" @checked($statusSaatIni === 'draft')>
                                    <span class="ks-option-text">
                                        <strong>Simpan sebagai Draf</strong>
                                        <small>Belum tampil ke pengguna lain</small>
                                    </span>
                                </label>

                                <label class="ks-option-tile">
                                    <input type="radio" name="status" value="terbit" @checked($statusSaatIni === 'terbit')>
                                    <span class="ks-option-text">
                                        <strong>Langsung Terbitkan</strong>
                                        <small>Segera tayang sesuai jadwal</small>
                                    </span>
                                </label>

                                <label class="ks-option-tile">
                                    <input type="radio" name="status" value="terjadwal" @checked($statusSaatIni === 'terjadwal')>
                                    <span class="ks-option-text">
                                        <strong>Jadwalkan Penayangan</strong>
                                        <small>Terbit otomatis sesuai tanggal mulai tayang</small>
                                    </span>
                                </label>
                            </div>
                        </fieldset>

                        <div class="ks-field">
                            <label for="ks-ann-tanggal-terbit" class="ks-field-label">
                                <span>Tanggal Mulai Tayang <b id="ks-ann-mulai-req" @if ($statusSaatIni !== 'terjadwal') hidden @endif>*</b></span>
                            </label>
                            <input id="ks-ann-tanggal-terbit" type="date" name="tanggal_terbit"
                                @if ($statusSaatIni === 'terjadwal') required @endif
                                value="{{ old('tanggal_terbit', isset($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->format('Y-m-d') : '') }}">
                        </div>

                        <div class="ks-field">
                            <label for="ks-ann-tayang-selesai" class="ks-field-label">
                                <span>Tanggal Berakhir Tayang</span>
                            </label>
                            <input id="ks-ann-tayang-selesai" type="date" name="tayang_selesai"
                                value="{{ old('tayang_selesai', isset($pengumuman->tayang_selesai) ? \Carbon\Carbon::parse($pengumuman->tayang_selesai)->format('Y-m-d') : '') }}">
                        </div>

                        <input type="hidden" name="disematkan" value="0">
                        <label class="ks-pin-box">
                            <input type="checkbox" name="disematkan" value="1" @checked((bool) old('disematkan', $pengumuman->disematkan ?? false))>
                            <span class="ks-option-text">
                                <strong>Sematkan Pengumuman</strong>
                                <small>Tampilkan di urutan prioritas teratas</small>
                            </span>
                        </label>

                        @php
                            $defaultKirimWa = ! $isEdit || $statusSaatIni !== 'terbit';
                        @endphp
                        <input type="hidden" name="kirim_whatsapp" value="0">
                        <label class="ks-pin-box" id="ks-wa-card">
                            <input type="checkbox" id="ks-wa-checkbox" name="kirim_whatsapp" value="1" @checked((bool) old('kirim_whatsapp', $defaultKirimWa))>
                            <span class="ks-option-text">
                                <strong>Kirim Notifikasi WhatsApp</strong>
                                <small id="ks-wa-help">Kirim otomatis ke nomor WA sasaran saat pengumuman diterbitkan</small>
                            </span>
                        </label>
                    </div>
                </aside>
            </div>

            {{-- Baris Tombol Aksi --}}
            <footer class="ks-form-actions">
                <a href="{{ $urlIndex }}" class="ks-btn-cancel">Batal</a>
                <button type="submit" name="status" value="draft" class="ks-btn-draft" id="ks-btn-simpan-draf"
                    formnovalidate @if ($statusSaatIni === 'draft') hidden style="display: none;" @endif>Simpan Draf</button>
                <button type="submit" class="ks-btn-publish" id="ks-btn-publikasikan">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    <span id="ks-btn-submit-label">{{ $statusSaatIni === 'terjadwal' ? 'Jadwalkan Penayangan' : ($statusSaatIni === 'draft' ? 'Simpan sebagai Draf' : ($isEdit ? 'Simpan & Terbitkan' : 'Publikasikan Pengumuman')) }}</span>
                </button>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('ks-ann-lampiran');
            const fileLabel = document.getElementById('ks-ann-lampiran-label');

            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function() {
                    const file = this.files && this.files[0] ? this.files[0] : null;
                    fileLabel.textContent = file ?
                        'Berkas terpilih: ' + file.name :
                        'Belum ada berkas baru dipilih (maks. 15 MB)';
                });
            }

            const radios = document.querySelectorAll('input[name="status"][type="radio"]');
            const mulaiInput = document.getElementById('ks-ann-tanggal-terbit');
            const mulaiReq = document.getElementById('ks-ann-mulai-req');
            const draftBtn = document.getElementById('ks-btn-simpan-draf');
            const submitLabel = document.getElementById('ks-btn-submit-label');
            const waCard = document.getElementById('ks-wa-card');
            const waCheckbox = document.getElementById('ks-wa-checkbox');
            const waHelp = document.getElementById('ks-wa-help');
            const isEdit = @json($isEdit);
            if (!radios.length || !mulaiInput) return;

            const syncMode = (focusDate) => {
                const active = document.querySelector('input[name="status"][type="radio"]:checked')?.value || 'draft';
                const isScheduled = active === 'terjadwal';
                const isDraft = active === 'draft';

                mulaiInput.required = isScheduled;
                if (mulaiReq) mulaiReq.hidden = !isScheduled;
                if (draftBtn) {
                    draftBtn.hidden = isDraft;
                    draftBtn.style.display = isDraft ? 'none' : '';
                }
                if (waCard && waCheckbox) {
                    waCheckbox.disabled = isDraft;
                    waCard.style.opacity = isDraft ? '0.6' : '';
                    if (waHelp) {
                        waHelp.textContent = isDraft
                            ? 'Tidak dikirim saat disimpan sebagai draf'
                            : (isScheduled
                                ? 'Notifikasi WA akan mengikuti jadwal penayangan yang dipilih'
                                : 'Kirim otomatis ke nomor WA sasaran saat pengumuman diterbitkan');
                    }
                }

                if (submitLabel) {
                    if (isScheduled) {
                        submitLabel.textContent = 'Jadwalkan Penayangan';
                    } else if (isDraft) {
                        submitLabel.textContent = 'Simpan sebagai Draf';
                    } else {
                        submitLabel.textContent = isEdit ? 'Simpan & Terbitkan' : 'Publikasikan Pengumuman';
                    }
                }

                if (isScheduled && focusDate && !mulaiInput.value) {
                    mulaiInput.focus();
                }
            };

            radios.forEach((radio) => {
                radio.addEventListener('change', () => syncMode(true));
            });
            syncMode(false);
        });
    </script>
@endsection

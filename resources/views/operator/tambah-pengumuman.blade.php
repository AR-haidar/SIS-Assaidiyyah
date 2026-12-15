@extends('operator.layout')
@section('title', $pengumuman->exists ?? false ? 'Edit Pengumuman' : 'Buat Pengumuman')
@section('content')
    @php
        $isEdit = $pengumuman->exists ?? false;
        $daftarKategori = $daftarKategori ?? collect();
        $daftarRombel = $daftarRombel ?? collect();

        $urlIndex = \Illuminate\Support\Facades\Route::has('operator.pengumuman.index')
            ? route('operator.pengumuman.index')
            : url('/operator/pengumuman');

        $formAction = $isEdit
            ? (\Illuminate\Support\Facades\Route::has('operator.pengumuman.update')
                ? route('operator.pengumuman.update', $pengumuman)
                : url('/operator/pengumuman/' . $pengumuman->id))
            : (\Illuminate\Support\Facades\Route::has('operator.pengumuman.store')
                ? route('operator.pengumuman.store')
                : url('/operator/pengumuman'));

        $statusDbAwal = old(
            'status',
            $isEdit ? $pengumuman->status?->value ?? (string) ($pengumuman->status ?? 'draft') : 'draft',
        );

        $isJadwalMasaDepan =
            $isEdit &&
            $statusDbAwal === 'terbit' &&
            !empty($pengumuman->tanggal_terbit) &&
            \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->isFuture();

        $modePublikasiAwal = old('mode_publikasi', $isJadwalMasaDepan ? 'terjadwal' : $statusDbAwal);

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
        .operator-ann-form-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        /* Header Halaman */
        .operator-ann-form-page .operator-page-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .operator-ann-form-page .operator-page-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-ann-form-page .operator-page-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .operator-ann-form-page .operator-btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 38px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .operator-ann-form-page .operator-btn-back:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* Alert Error */
        .operator-ann-form-page .operator-alert-error {
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .operator-ann-form-page .operator-alert-error strong {
            display: block;
            margin-bottom: 6px;
            font-weight: 700;
        }

        .operator-ann-form-page .operator-alert-error ul {
            margin: 0;
            padding-left: 18px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        /* Grid Utama 2 Kolom */
        .operator-ann-form-page .operator-ann-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
            gap: 18px;
            align-items: start;
            width: 100%;
        }

        .operator-ann-form-page .operator-form-card {
            display: flex;
            flex-direction: column;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .operator-ann-form-page .operator-form-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .operator-ann-form-page .operator-form-card-head h2 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .operator-ann-form-page .operator-form-card-head span {
            font-size: 12px;
            color: #64748b;
        }

        .operator-ann-form-page .operator-form-card-body {
            display: flex;
            flex-direction: column;
            gap: 16px;
            padding: 20px;
        }

        .operator-ann-form-page .operator-two-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        /* Field Input */
        .operator-ann-form-page .operator-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin: 0;
            padding: 0;
            border: 0;
            min-width: 0;
        }

        .operator-ann-form-page .operator-field-label {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .operator-ann-form-page .operator-field-label b {
            color: #dc2626;
        }

        .operator-ann-form-page .operator-field-label small {
            font-size: 11.5px;
            font-weight: 500;
            color: #64748b;
        }

        .operator-ann-form-page input[type="text"],
        .operator-ann-form-page input[type="date"],
        .operator-ann-form-page select,
        .operator-ann-form-page textarea {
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

        .operator-ann-form-page input[type="text"],
        .operator-ann-form-page input[type="date"],
        .operator-ann-form-page select {
            min-height: 42px;
        }

        .operator-ann-form-page textarea {
            min-height: 170px;
            resize: vertical;
            line-height: 1.55;
        }

        .operator-ann-form-page input:focus,
        .operator-ann-form-page select:focus,
        .operator-ann-form-page textarea:focus {
            outline: 0;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .operator-ann-form-page .operator-field.is-scheduled-highlight input[type="date"] {
            border-color: #2563eb;
            background: #eff6ff;
        }

        /* Target Penerima */
        .operator-ann-form-page .operator-recipient-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 2px;
        }

        .operator-ann-form-page .operator-option-tile {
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

        .operator-ann-form-page .operator-option-tile:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .operator-ann-form-page .operator-option-tile input[type="checkbox"],
        .operator-ann-form-page .operator-option-tile input[type="radio"] {
            margin-top: 2px;
            accent-color: #2563eb;
            flex-shrink: 0;
        }

        .operator-ann-form-page .operator-option-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .operator-ann-form-page .operator-option-text strong {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }

        .operator-ann-form-page .operator-option-text small {
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.35;
        }

        /* Lampiran Tersimpan & Upload Lampiran */
        .operator-ann-form-page .operator-existing-file {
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

        .operator-ann-form-page .operator-existing-file a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .operator-ann-form-page .operator-existing-file a:hover {
            text-decoration: underline;
        }

        .operator-ann-form-page .operator-upload-box {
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

        .operator-ann-form-page .operator-upload-box:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .operator-ann-form-page .operator-upload-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #dbeafe;
            color: #1d4ed8;
        }

        .operator-ann-form-page .operator-upload-box strong {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
        }

        .operator-ann-form-page .operator-upload-box small {
            font-size: 12px;
            color: #64748b;
        }

        .operator-ann-form-page .operator-upload-box input[type="file"] {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        /* Sidebar Publikasi */
        .operator-ann-form-page .operator-status-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .operator-ann-form-page .operator-pin-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            background: #eff6ff;
            cursor: pointer;
        }

        .operator-ann-form-page .operator-pin-box input[type="checkbox"] {
            margin-top: 2px;
            accent-color: #2563eb;
            flex-shrink: 0;
        }

        /* Footer Aksi Form */
        .operator-ann-form-page .operator-form-actions {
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

        .operator-ann-form-page .operator-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .operator-ann-form-page .operator-btn-cancel:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .operator-ann-form-page .operator-btn-draft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border: 1px solid #93c5fd;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .operator-ann-form-page .operator-btn-draft:hover {
            background: #dbeafe;
        }

        .operator-ann-form-page .operator-btn-publish {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 18px;
            border: 1px solid #1d4ed8;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .operator-ann-form-page .operator-btn-publish:hover {
            background: #1d4ed8;
        }

        @media (max-width: 1024px) {
            .operator-ann-form-page .operator-ann-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {

            .operator-ann-form-page .operator-two-col,
            .operator-ann-form-page .operator-recipient-grid {
                grid-template-columns: 1fr;
            }

            .operator-ann-form-page .operator-form-actions {
                justify-content: stretch;
            }

            .operator-ann-form-page .operator-form-actions>* {
                flex: 1;
            }
        }
    </style>

    <section class="operator-ann-form-page">
        <header class="operator-page-heading">
            <div>
                <h1>{{ $isEdit ? 'Edit Pengumuman & Edaran' : 'Formulir Pembuatan & Publikasi Pengumuman' }}</h1>
                <p>Susun naskah edaran resmi, tetapkan target penerima pengumuman, dan atur waktu penayangan.</p>
            </div>
            <a href="{{ $urlIndex }}" class="operator-btn-back">&larr; Kembali ke Daftar Pengumuman</a>
        </header>

        @if ($errors->any())
            <div role="alert" class="operator-alert-error">
                <strong>Periksa kembali isian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="operator-ann-form">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="status" id="ann-status-hidden" value="{{ $statusDbAwal }}">

            <div class="operator-ann-layout">
                {{-- Kolom Kiri: Konten Surat & Sasaran --}}
                <section class="operator-form-card">
                    <header class="operator-form-card-head">
                        <h2>Konten Surat &amp; Sasaran Distribusi</h2>
                        <span><strong style="color:#dc2626;">*</strong> Wajib diisi</span>
                    </header>

                    <div class="operator-form-card-body">
                        <div class="operator-field">
                            <label for="ann-judul" class="operator-field-label">
                                <span>Judul Pengumuman <b>*</b></span>
                                <small>Maks. 120 karakter</small>
                            </label>
                            <input id="ann-judul" type="text" name="judul" maxlength="120"
                                value="{{ old('judul', $pengumuman->judul ?? '') }}"
                                placeholder="Masukkan judul pengumuman atau surat edaran resmi..." required>
                        </div>

                        <div class="operator-two-col">
                            <div class="operator-field">
                                <label for="ann-kategori" class="operator-field-label">
                                    <span>Kategori Pengumuman <b>*</b></span>
                                </label>
                                <select id="ann-kategori" name="kategori_id" required>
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

                            <div class="operator-field">
                                <label for="ann-nomor-surat" class="operator-field-label">
                                    <span>Nomor Surat / Edaran</span>
                                    <small>Opsional</small>
                                </label>
                                <input id="ann-nomor-surat" type="text" name="nomor_surat"
                                    value="{{ old('nomor_surat', $pengumuman->nomor_surat ?? '') }}"
                                    placeholder="Contoh: 045/MI-ASD/PP.00/IX/2026">
                            </div>
                        </div>

                        <fieldset class="operator-field">
                            <legend class="operator-field-label" style="margin-bottom:4px;">
                                <span>Target Penerima Pengumuman <b>*</b></span>
                            </legend>
                            <div class="operator-recipient-grid">
                                <label class="operator-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="semua" @checked(in_array('semua', $sasaranTerpilih, true))>
                                    <span class="operator-option-text">
                                        <strong>Semua Warga Madrasah</strong>
                                        <small>Seluruh guru, staf, siswa, dan wali murid</small>
                                    </span>
                                </label>

                                <label class="operator-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="guru" @checked(in_array('guru', $sasaranTerpilih, true))>
                                    <span class="operator-option-text">
                                        <strong>Dewan Guru &amp; Staf</strong>
                                        <small>Pendidik dan tenaga kependidikan</small>
                                    </span>
                                </label>

                                <label class="operator-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="murid" @checked(in_array('murid', $sasaranTerpilih, true))>
                                    <span class="operator-option-text">
                                        <strong>Siswa &amp; Wali Murid</strong>
                                        <small>Peserta didik kelas I s.d. VI</small>
                                    </span>
                                </label>

                                <label class="operator-option-tile">
                                    <input type="checkbox" name="sasaran[]" value="pustakawan" @checked(in_array('pustakawan', $sasaranTerpilih, true))>
                                    <span class="operator-option-text">
                                        <strong>Pustakawan</strong>
                                        <small>Staf pengelola perpustakaan</small>
                                    </span>
                                </label>

                                @foreach ($daftarRombel as $rombel)
                                    <label class="operator-option-tile">
                                        <input type="checkbox" name="sasaran[]" value="rombel:{{ $rombel->id }}"
                                            @checked(in_array('rombel:' . $rombel->id, $sasaranTerpilih, true))>
                                        <span class="operator-option-text">
                                            <strong>{{ $rombel->nama }}</strong>
                                            <small>Rombongan belajar khusus</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="operator-field">
                            <label for="ann-isi" class="operator-field-label">
                                <span>Isi Naskah Pengumuman <b>*</b></span>
                            </label>
                            <textarea id="ann-isi" name="isi" placeholder="Tuliskan isi lengkap pengumuman atau surat edaran resmi di sini..."
                                required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
                        </div>

                        <div class="operator-field">
                            <span class="operator-field-label">
                                <span>Dokumen Lampiran Resmi</span>
                                <small>Opsional</small>
                            </span>

                            @if (!empty($namaLampiran))
                                <div class="operator-existing-file">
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

                            <label for="ann-lampiran" class="operator-upload-box" style="position:relative;">
                                <span class="operator-upload-icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 16V4" />
                                        <path d="m7 9 5-5 5 5" />
                                        <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2" />
                                    </svg>
                                </span>
                                <strong>Pilih berkas lampiran (JPG, PNG, PDF, DOC, DOCX)</strong>
                                <small id="ann-lampiran-label">Belum ada berkas baru dipilih (maks. 15 MB)</small>
                                <input id="ann-lampiran" type="file" name="lampiran"
                                    accept="image/jpeg,image/png,.pdf,.doc,.docx">
                            </label>
                        </div>
                    </div>
                </section>

                {{-- Kolom Kanan: Atribut Publikasi --}}
                <aside class="operator-form-card">
                    <header class="operator-form-card-head">
                        <h2>Atribut Publikasi</h2>
                    </header>

                    <div class="operator-form-card-body">
                        <fieldset class="operator-field">
                            <legend class="operator-field-label" style="margin-bottom:4px;">
                                <span>Status Naskah</span>
                            </legend>
                            <div class="operator-status-list">
                                <label class="operator-option-tile">
                                    <input type="radio" name="mode_publikasi" value="draft"
                                        @checked($modePublikasiAwal === 'draft')>
                                    <span class="operator-option-text">
                                        <strong>Simpan sebagai Draf</strong>
                                        <small>Belum tampil ke pengguna lain</small>
                                    </span>
                                </label>

                                <label class="operator-option-tile">
                                    <input type="radio" name="mode_publikasi" value="terbit"
                                        @checked($modePublikasiAwal === 'terbit')>
                                    <span class="operator-option-text">
                                        <strong>Langsung Terbitkan</strong>
                                        <small>Segera tayang saat disimpan</small>
                                    </span>
                                </label>

                                <label class="operator-option-tile">
                                    <input type="radio" name="mode_publikasi" value="terjadwal"
                                        @checked($modePublikasiAwal === 'terjadwal')>
                                    <span class="operator-option-text">
                                        <strong>Jadwalkan Penayangan</strong>
                                        <small>Tentukan tanggal mulai tayang di bawah</small>
                                    </span>
                                </label>

                                @if ($isEdit)
                                    <label class="operator-option-tile">
                                        <input type="radio" name="mode_publikasi" value="arsip"
                                            @checked($modePublikasiAwal === 'arsip')>
                                        <span class="operator-option-text">
                                            <strong>Arsipkan</strong>
                                            <small>Simpan ke arsip dokumen madrasah</small>
                                        </span>
                                    </label>
                                @endif
                            </div>
                        </fieldset>

                        <div class="operator-field" id="ann-tanggal-terbit-field">
                            <label for="ann-tanggal-terbit" class="operator-field-label">
                                <span>Tanggal Mulai Tayang <b id="ann-tanggal-terbit-req"
                                        style="display:none;">*</b></span>
                                <small id="ann-tanggal-terbit-hint">Opsional</small>
                            </label>
                            <input id="ann-tanggal-terbit" type="date" name="tanggal_terbit"
                                value="{{ old('tanggal_terbit', isset($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->format('Y-m-d') : '') }}">
                        </div>

                        <div class="operator-field">
                            <label for="ann-tayang-selesai" class="operator-field-label">
                                <span>Tanggal Berakhir Tayang</span>
                                <small>Opsional</small>
                            </label>
                            <input id="ann-tayang-selesai" type="date" name="tayang_selesai"
                                value="{{ old('tayang_selesai', isset($pengumuman->tayang_selesai) ? \Carbon\Carbon::parse($pengumuman->tayang_selesai)->format('Y-m-d') : '') }}">
                        </div>

                        <label class="operator-pin-box">
                            <input type="checkbox" name="disematkan" value="1" @checked((bool) old('disematkan', $pengumuman->disematkan ?? false))>
                            <span class="operator-option-text">
                                <strong>Sematkan Pengumuman</strong>
                                <small>Tampilkan di urutan prioritas teratas</small>
                            </span>
                        </label>
                    </div>
                </aside>
            </div>

            {{-- Baris Tombol Aksi --}}
            <footer class="operator-form-actions">
                <a href="{{ $urlIndex }}" class="operator-btn-cancel">Batal</a>
                <button type="button" class="operator-btn-draft" id="btn-simpan-draf">Simpan Draf</button>
                <button type="submit" class="operator-btn-publish" id="btn-publikasikan">
                    <span
                        id="btn-publikasikan-label">{{ $isEdit ? 'Simpan & Publikasikan' : 'Publikasikan Pengumuman' }}</span>
                    <span aria-hidden="true">&rarr;</span>
                </button>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('ann-lampiran');
            const fileLabel = document.getElementById('ann-lampiran-label');

            if (fileInput && fileLabel) {
                fileInput.addEventListener('change', function() {
                    const file = this.files && this.files[0] ? this.files[0] : null;
                    fileLabel.textContent = file ?
                        'Berkas terpilih: ' + file.name :
                        'Belum ada berkas baru dipilih (maks. 15 MB)';
                });
            }

            const form = document.getElementById('operator-ann-form');
            const statusHidden = document.getElementById('ann-status-hidden');
            const modeRadios = form ? form.querySelectorAll('input[type="radio"][name="mode_publikasi"]') : [];
            const tanggalTerbitField = document.getElementById('ann-tanggal-terbit-field');
            const tanggalTerbitInput = document.getElementById('ann-tanggal-terbit');
            const tanggalTerbitReq = document.getElementById('ann-tanggal-terbit-req');
            const tanggalTerbitHint = document.getElementById('ann-tanggal-terbit-hint');
            const btnDraft = document.getElementById('btn-simpan-draf');
            const btnPublish = document.getElementById('btn-publikasikan');
            const btnPublishLabel = document.getElementById('btn-publikasikan-label');
            const isEditMode = @json($isEdit);

            function sinkronModePublikasi(focusDate) {
                if (!form || !statusHidden) return;
                const checkedRadio = form.querySelector('input[type="radio"][name="mode_publikasi"]:checked');
                const mode = checkedRadio ? checkedRadio.value : 'draft';

                if (mode === 'terjadwal') {
                    statusHidden.value = 'terbit';
                    if (tanggalTerbitInput) {
                        tanggalTerbitInput.required = true;
                        if (focusDate && !tanggalTerbitInput.value) {
                            tanggalTerbitInput.focus();
                        }
                    }
                    if (tanggalTerbitField) tanggalTerbitField.classList.add('is-scheduled-highlight');
                    if (tanggalTerbitReq) tanggalTerbitReq.style.display = 'inline';
                    if (tanggalTerbitHint) tanggalTerbitHint.textContent = 'Wajib diisi';
                    if (btnPublishLabel) btnPublishLabel.textContent = 'Jadwalkan Penayangan';
                } else {
                    statusHidden.value = mode;
                    if (tanggalTerbitInput) tanggalTerbitInput.required = false;
                    if (tanggalTerbitField) tanggalTerbitField.classList.remove('is-scheduled-highlight');
                    if (tanggalTerbitReq) tanggalTerbitReq.style.display = 'none';
                    if (tanggalTerbitHint) tanggalTerbitHint.textContent = 'Opsional';
                    if (btnPublishLabel) {
                        btnPublishLabel.textContent = mode === 'arsip' ?
                            'Simpan ke Arsip' :
                            (isEditMode ? 'Simpan & Publikasikan' : 'Publikasikan Pengumuman');
                    }
                }
            }

            modeRadios.forEach(function(radio) {
                radio.addEventListener('change', function() {
                    sinkronModePublikasi(radio.value === 'terjadwal');
                });
            });

            sinkronModePublikasi(false);

            if (form && btnDraft) {
                btnDraft.addEventListener('click', function() {
                    const draftRadio = form.querySelector(
                        'input[type="radio"][name="mode_publikasi"][value="draft"]');
                    if (draftRadio) {
                        draftRadio.checked = true;
                    }
                    sinkronModePublikasi(false);
                    if (typeof form.requestSubmit === 'function') {
                        form.requestSubmit();
                    } else {
                        form.submit();
                    }
                });
            }

            if (form && btnPublish) {
                btnPublish.addEventListener('click', function() {
                    const draftRadio = form.querySelector(
                        'input[type="radio"][name="mode_publikasi"][value="draft"]');
                    const publishRadio = form.querySelector(
                        'input[type="radio"][name="mode_publikasi"][value="terbit"]');
                    if (draftRadio && draftRadio.checked && publishRadio) {
                        publishRadio.checked = true;
                        sinkronModePublikasi(false);
                    }
                });
            }
        });
    </script>
@endsection

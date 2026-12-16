@extends('keuangan.layout')
@section('title', ($pengumuman->exists ?? false) ? 'Edit Pengumuman Keuangan' : 'Buat Pengumuman Keuangan')
@section('content')
    @push('page-styles')
        @vite(['resources/css/operator/operator.css'])
    @endpush
    @php
        $isEdit = $pengumuman->exists ?? false;
        $daftarKategori = $daftarKategori ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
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
        $statusDefault = $isEdit ? ($pengumuman->status?->value ?? (string) $pengumuman->status) : 'draft';
        if (
            $statusDefault === 'terbit'
            && ! empty($pengumuman->tanggal_terbit)
            && \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->timezone('Asia/Jakarta')->isAfter(now('Asia/Jakarta'))
        ) {
            $statusDefault = 'terjadwal';
        }
        $statusSaatIni = old('mode_publikasi') === 'terjadwal'
            ? 'terjadwal'
            : old('status', $statusDefault);
        $sasaranDefault = is_array($sasaranTersimpan ?? null)
            ? $sasaranTersimpan
            : (is_array($sasaranTerpilih ?? null) ? $sasaranTerpilih : []);
        $sasaranTerpilih = old('sasaran', $sasaranDefault);
        $sasaranTerpilih = is_array($sasaranTerpilih) ? $sasaranTerpilih : [$sasaranTerpilih];
    @endphp

    <div class="op-content keuangan-announcement-page">
        <section class="operator-dash">
        <header class="op-page-heading">
            <div>
                <a href="{{ $urlIndex }}" class="op-back-link">&larr; Kembali ke Daftar Pengumuman</a>
                <h1>{{ $isEdit ? 'Edit Pengumuman Keuangan' : 'Formulir Pengumuman Keuangan' }}</h1>
                <p>Susun naskah edaran resmi, tetapkan target penerima pengumuman, dan atur jadwal penayangan.</p>
            </div>
        </header>

        @if ($errors->any())
            <div role="alert" class="op-alert is-error">
                <div>
                    <strong>Periksa kembali isian formulir:</strong>
                    <ul style="margin: 6px 0 0 18px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="op-ann-editor-form">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="op-ann-editor-grid">
                {{-- Kolom Kiri: Konten & Sasaran --}}
                <section class="operator-panel op-ann-editor-card">
                    <div class="operator-panel-heading">
                        <div>
                            <h2>Konten Surat &amp; Sasaran Distribusi</h2>
                            <p>Lengkapi judul, kategori, penerima, dan isi naskah pengumuman resmi.</p>
                        </div>
                        <span class="op-badge is-slate"><b style="color: #dc2626;">*</b> Wajib diisi</span>
                    </div>

                    <div class="op-form-grid">
                        <div class="op-field op-field--wide">
                            <label for="ann-judul">
                                Judul Pengumuman <span class="op-required">*</span>
                                <small style="font-weight: 400; float: right;">Maks. 120 karakter</small>
                            </label>
                            <input id="ann-judul" type="text" name="judul" maxlength="120" class="op-input" required
                                value="{{ App\Support\IstilahTagihan::gunakanInfaq((string) old('judul', $pengumuman->judul ?? '')) }}"
                                placeholder="Masukkan judul pengumuman / surat edaran resmi...">
                        </div>

                        <div class="op-field">
                            <label for="ann-kategori">Kategori Pengumuman <span class="op-required">*</span></label>
                            <select id="ann-kategori" name="kategori_id" class="op-select" required>
                                <option value="">Pilih Kategori</option>
                                @forelse ($daftarKategori as $kat)
                                    <option value="{{ $kat->id }}" @selected((string) old('kategori_id', $pengumuman->kategori_id ?? '') === (string) $kat->id)>
                                        {{ $kat->label ?? $kat->nama }}
                                    </option>
                                @empty
                                    <option value="Akademik" @selected(old('kategori_id') === 'Akademik')>Akademik</option>
                                    <option value="Kesiswaan" @selected(old('kategori_id') === 'Kesiswaan')>Kesiswaan</option>
                                    <option value="Keuangan" @selected(old('kategori_id') === 'Keuangan')>Keuangan</option>
                                    <option value="Informasi Umum" @selected(old('kategori_id') === 'Informasi Umum')>Informasi Umum</option>
                                @endforelse
                            </select>
                        </div>

                        <div class="op-field">
                            <label for="ann-nomor">
                                Nomor Surat / Edaran <small style="font-weight: 400;">(Opsional)</small>
                            </label>
                            <input id="ann-nomor" type="text" name="nomor_surat" class="op-input"
                                value="{{ old('nomor_surat', $pengumuman->nomor_surat ?? '') }}"
                                placeholder="Contoh: 045/MI-ASD/PP.00/IX/2026">
                        </div>

                        <fieldset class="op-field op-field--wide op-choice-fieldset">
                            <legend>Target Penerima Pengumuman <span class="op-required">*</span></legend>
                            <div class="op-choice-grid">
                                <label class="op-choice-card">
                                    <input type="checkbox" name="sasaran[]" value="semua" @checked(in_array('semua', $sasaranTerpilih, true))>
                                    <span>
                                        <strong>Semua Warga</strong>
                                        <small>Seluruh civitas akademika</small>
                                    </span>
                                </label>
                                <label class="op-choice-card">
                                    <input type="checkbox" name="sasaran[]" value="guru" @checked(in_array('guru', $sasaranTerpilih, true))>
                                    <span>
                                        <strong>Dewan Guru &amp; Staf</strong>
                                        <small>Pendidik &amp; tenaga kependidikan</small>
                                    </span>
                                </label>
                                <label class="op-choice-card">
                                    <input type="checkbox" name="sasaran[]" value="murid" @checked(in_array('murid', $sasaranTerpilih, true))>
                                    <span>
                                        <strong>Murid &amp; Wali Murid</strong>
                                        <small>Siswa kelas 1 s.d. 6</small>
                                    </span>
                                </label>
                                @foreach ($daftarRombel as $rombel)
                                    <label class="op-choice-card">
                                        <input type="checkbox" name="sasaran[]" value="rombel:{{ $rombel->id }}"
                                            @checked(in_array('rombel:' . $rombel->id, $sasaranTerpilih, true))>
                                        <span>
                                            <strong>Kelas {{ $rombel->nama }}</strong>
                                            <small>Rombongan belajar</small>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <div class="op-field op-field--wide">
                            <label for="ann-isi">Isi Naskah Pengumuman <span class="op-required">*</span></label>
                            <textarea id="ann-isi" name="isi" rows="8" required class="op-textarea"
                                placeholder="Ketikkan isi lengkap pengumuman resmi di sini...">{{ App\Support\IstilahTagihan::gunakanInfaq((string) old('isi', $pengumuman->isi ?? '')) }}</textarea>
                        </div>

                        <div class="op-field op-field--wide">
                            <label for="ann-lampiran">Unggah Dokumen Lampiran Resmi <small style="font-weight: 400;">(Opsional)</small></label>
                            <label for="ann-lampiran" class="op-upload-dropzone">
                                <span class="op-upload-dropzone__icon" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 16V4" />
                                        <path d="m7 9 5-5 5 5" />
                                        <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2" />
                                    </svg>
                                </span>
                                <strong>Klik untuk memilih berkas lampiran (JPG, PNG, PDF, DOC, DOCX)</strong>
                                <small id="op-ann-file-label">Foto atau dokumen resmi, maksimal 15 MB</small>
                                <input id="ann-lampiran" type="file" name="lampiran"
                                    accept="image/jpeg,image/png,.pdf,.doc,.docx" hidden
                                    onchange="document.getElementById('op-ann-file-label').textContent = this.files[0]?.name || 'Foto atau dokumen resmi, maksimal 15 MB'">
                            </label>
                        </div>
                    </div>
                    @if ($isEdit && $pengumuman->lampiran->isNotEmpty())
                        <div class="op-field op-field--wide">
                            <label>Lampiran tersimpan</label>
                            <ul class="list-disc pl-5">
                                @foreach ($pengumuman->lampiran as $lampiranTersimpan)
                                    <li>
                                        @if ($lampiranTersimpan->tersediaDiPenyimpanan())
                                            <a href="{{ route('keuangan.pengumuman.lampiran', [$pengumuman, $lampiranTersimpan]) }}" class="font-medium underline">{{ $lampiranTersimpan->nama_asli }}</a>
                                        @else
                                            {{ $lampiranTersimpan->nama_asli }} (berkas tidak tersedia)
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </section>

                {{-- Kolom Kanan: Atribut Publikasi --}}
                <aside class="operator-panel op-ann-editor-side">
                    <div class="operator-panel-heading">
                        <div>
                            <h2>Atribut Publikasi</h2>
                            <p>Atur status, jadwal tayang, dan pinboard.</p>
                        </div>
                    </div>

                    <fieldset class="op-field op-choice-fieldset">
                        <legend>Status Naskah</legend>
                        <div class="op-choice-stack">
                            <label class="op-choice-card">
                                <input type="radio" name="status" value="draft" @checked($statusSaatIni === 'draft')>
                                <span>
                                    <strong>Simpan sebagai Draf</strong>
                                    <small>Hanya dapat dilihat oleh penyusun</small>
                                </span>
                            </label>
                            <label class="op-choice-card">
                                <input type="radio" name="status" value="terbit" @checked($statusSaatIni === 'terbit')>
                                <span>
                                    <strong>Langsung Terbitkan</strong>
                                    <small>Tayang langsung ke sasaran penerima</small>
                                </span>
                            </label>
                            <label class="op-choice-card">
                                <input type="radio" name="status" value="terjadwal" @checked($statusSaatIni === 'terjadwal')>
                                <span>
                                    <strong>Jadwalkan Penayangan</strong>
                                    <small>Terbit otomatis sesuai tanggal mulai tayang</small>
                                </span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="op-field">
                        <label for="ann-mulai">
                            Tanggal Mulai Tayang <span id="ann-mulai-req" class="op-required" @if ($statusSaatIni !== 'terjadwal') hidden @endif>*</span>
                        </label>
                        <input id="ann-mulai" type="date" name="tanggal_terbit" class="op-input"
                            @if ($statusSaatIni === 'terjadwal') required @endif
                            value="{{ old('tanggal_terbit', isset($pengumuman->tanggal_terbit) ? \Carbon\Carbon::parse($pengumuman->tanggal_terbit)->format('Y-m-d') : '') }}">
                    </div>

                    <div class="op-field">
                        <label for="ann-selesai">Tanggal Berakhir Tayang</label>
                        <input id="ann-selesai" type="date" name="tayang_selesai" class="op-input"
                            value="{{ old('tayang_selesai', isset($pengumuman->tayang_selesai) ? \Carbon\Carbon::parse($pengumuman->tayang_selesai)->format('Y-m-d') : '') }}">
                    </div>

                    <input type="hidden" name="disematkan" value="0">
                    <label class="op-choice-card">
                        <input type="checkbox" name="disematkan" value="1" @checked((bool) old('disematkan', $pengumuman->disematkan ?? false))>
                        <span>
                            <strong>Sematkan Pengumuman</strong>
                            <small>Tampil sebagai prioritas pada pinboard atas</small>
                        </span>
                    </label>

                    @php
                        $defaultKirimWa = ! $isEdit || $statusSaatIni !== 'terbit';
                    @endphp
                    <input type="hidden" name="kirim_whatsapp" value="0">
                    <label class="op-choice-card" id="op-wa-card">
                        <input type="checkbox" id="op-wa-checkbox" name="kirim_whatsapp" value="1" @checked((bool) old('kirim_whatsapp', $defaultKirimWa))>
                        <span>
                            <strong>Kirim Notifikasi WhatsApp</strong>
                            <small id="op-wa-help">Kirim otomatis ke nomor WA sasaran saat pengumuman diterbitkan</small>
                        </span>
                    </label>
                </aside>
            </div>

            <footer class="op-ann-editor-footer">
                <a href="{{ $urlIndex }}" class="operator-secondary-button">Batal</a>
                <button type="submit" id="op-ann-draft-btn" name="status" value="draft" class="operator-secondary-button"
                    formnovalidate @if ($statusSaatIni === 'draft') hidden style="display: none;" @endif>Simpan Draf</button>
                <button type="submit" id="op-ann-submit-btn" class="operator-primary-button">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    <span id="op-ann-submit-label">{{ $statusSaatIni === 'terjadwal' ? 'Jadwalkan Penayangan' : ($isEdit ? 'Simpan & Terbitkan' : 'Publikasikan Pengumuman') }}</span>
                </button>
            </footer>
        </form>
    </section>

    <script>
        (function() {
            const radios = document.querySelectorAll('input[name="status"][type="radio"]');
            const mulaiInput = document.getElementById('ann-mulai');
            const mulaiReq = document.getElementById('ann-mulai-req');
            const draftBtn = document.getElementById('op-ann-draft-btn');
            const submitLabel = document.getElementById('op-ann-submit-label');
            const waCard = document.getElementById('op-wa-card');
            const waCheckbox = document.getElementById('op-wa-checkbox');
            const waHelp = document.getElementById('op-wa-help');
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
        })();
    </script>
    </div>
@endsection

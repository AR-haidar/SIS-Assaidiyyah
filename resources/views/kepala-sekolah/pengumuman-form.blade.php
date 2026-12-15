<section class="ks-announcement-form-page" aria-labelledby="editor-pengumuman-title">
    @php
        $isEdit = $pengumuman->exists ?? false;
        $daftarKategori = $daftarKategori ?? collect();
        $daftarRombel = $daftarRombel ?? collect();
        $sasaranTerpilih = old('sasaran', $sasaranTerpilih ?? []);
        $sasaranTerpilih = is_array($sasaranTerpilih) ? $sasaranTerpilih : [$sasaranTerpilih];
        $statusSaatIni = old('status', $pengumuman->status?->value ?? 'draft');
        $urlIndex = route('kepala.pengumuman.index', $list);
        $formAction = route('kepala.pengumuman.update', ['pengumuman' => $pengumuman, 'list' => $list]);
        $kategoriTerpilih = old('kategori_id', $pengumuman->kategori_id ?? '');
    @endphp

    <header class="ks-page-heading">
        <h1 id="editor-pengumuman-title">{{ $isEdit ? 'Edit Pengumuman' : 'Buat Pengumuman Baru' }}</h1>
        <p>Perbarui naskah, target penerima, lampiran, dan jadwal tayang pengumuman resmi madrasah.</p>
    </header>

    @if ($errors->any())
        <div class="ks-form-alert" role="alert">
            <strong>Periksa kembali isian pengumuman:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" class="ks-announcement-form">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <section class="ks-panel ks-announcement-form-card">
            <div class="ks-announcement-form-heading">
                <div>
                    <h2>Konten &amp; Distribusi</h2>
                    <p>Isi informasi utama dan tentukan pihak yang menerima pengumuman.</p>
                </div>
            </div>

            <div class="ks-announcement-form-grid">
                <label class="ks-field ks-field--wide">
                    <span>Judul Pengumuman <b>*</b></span>
                    <input type="text" name="judul" maxlength="200" required
                        value="{{ old('judul', $pengumuman->judul ?? '') }}">
                </label>

                <label class="ks-field">
                    <span>Kategori</span>
                    <select name="kategori_id">
                        <option value="">Pilih kategori</option>
                        @forelse ($daftarKategori as $kategori)
                            <option value="{{ $kategori->id }}" @selected((string) $kategoriTerpilih === (string) $kategori->id)>
                                {{ $kategori->label ?? $kategori->nama }}
                            </option>
                        @empty
                            <option value="">Belum ada kategori</option>
                        @endforelse
                    </select>
                </label>

                <label class="ks-field">
                    <span>Nomor Surat / Edaran</span>
                    <input type="text" name="nomor_surat" maxlength="100"
                        value="{{ old('nomor_surat', $pengumuman->nomor_surat ?? '') }}">
                </label>

                <fieldset class="ks-field ks-field--wide ks-target-field">
                    <legend>Target Penerima</legend>
                    <div class="ks-target-options">
                        <label><input type="checkbox" name="sasaran[]" value="semua"
                                @checked(in_array('semua', $sasaranTerpilih, true))><span><strong>Semua
                                    warga</strong><small>Seluruh civitas akademika</small></span></label>
                        <label><input type="checkbox" name="sasaran[]" value="guru"
                                @checked(in_array('guru', $sasaranTerpilih, true))><span><strong>Dewan Guru &amp;
                                    Staff</strong><small>Pendidik dan tenaga kependidikan</small></span></label>
                        <label><input type="checkbox" name="sasaran[]" value="murid"
                                @checked(in_array('murid', $sasaranTerpilih, true))><span><strong>Murid &amp; Wali
                                    Murid</strong><small>Seluruh siswa dan wali</small></span></label>
                        @foreach ($pengumuman->sasaran as $target)
                            @if ($target->peran_id && !in_array($target->peran?->kode, ['guru', 'siswa'], true))
                                <label><input type="checkbox" name="sasaran[]" value="peran:{{ $target->peran_id }}" @checked(in_array('peran:'.$target->peran_id, $sasaranTerpilih, true))>{{ $target->peran?->nama }}</label>
                            @endif
                        @endforeach
                        @foreach ($daftarRombel as $rombel)
                            <label><input type="checkbox" name="sasaran[]" value="rombel:{{ $rombel->id }}"
                                    @checked(in_array('rombel:'.$rombel->id, $sasaranTerpilih, true))><span><strong>{{ $rombel->nama }}</strong><small>Rombongan
                                        belajar</small></span></label>
                        @endforeach
                    </div>
                </fieldset>

                <label class="ks-field ks-field--wide">
                    <span>Isi Naskah Pengumuman <b>*</b></span>
                    <textarea name="isi" rows="9" required placeholder="Tulis isi lengkap pengumuman resmi di sini...">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
                </label>

                <label class="ks-field ks-field--wide">
                    <span>Dokumen Lampiran</span>
                    <input type="file" name="lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.odt">
                    <small>Format JPG, PNG, PDF, DOC, DOCX, XLS, XLSX, atau ODT. Maksimal 15MB.</small>
                </label>

                <label class="ks-field ks-field--wide">
                    <span>Nama Berkas Khusus <small>(opsional)</small></span>
                    <input type="text" name="lampiran_nama" maxlength="200" value="{{ old('lampiran_nama') }}" placeholder="Nama berkas khusus (opsional)">
                </label>

                @if ($pengumuman->relationLoaded('lampiran') && $pengumuman->lampiran->isNotEmpty())
                    <div class="ks-field ks-field--wide">
                        <div class="ks-attachment-list">
                            <strong>Lampiran tersimpan</strong>
                            @foreach ($pengumuman->lampiran as $lampiran)
                                <a href="{{ route('kepala.pengumuman.lampiran', ['pengumuman' => $pengumuman, 'berkas' => $lampiran]) }}"
                                    target="_blank" rel="noopener">
                                    {{ $lampiran->nama_asli ?? $lampiran->nama ?? 'Berkas lampiran' }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="ks-panel ks-announcement-form-card">
            <div class="ks-announcement-form-heading">
                <div>
                    <h2>Atribut Publikasi</h2>
                    <p>Atur status, jadwal tayang, dan prioritas pengumuman.</p>
                </div>
            </div>

            <div class="ks-announcement-form-grid">
                <label class="ks-field">
                    <span>Status Naskah</span>
                    <select name="status" required>
                        <option value="draft" @selected((string) $statusSaatIni === 'draft')>Simpan sebagai Draf</option>
                        <option value="terbit" @selected((string) $statusSaatIni === 'terbit')>Langsung Terbitkan</option>
                        <option value="terjadwal" @selected((string) $statusSaatIni === 'terjadwal')>Jadwalkan Penayangan</option>
                    </select>
                </label>

                <label class="ks-field">
                    <span>Tanggal Mulai Tayang</span>
                    <input type="date" name="tanggal_terbit"
                        value="{{ old('tanggal_terbit', !empty($pengumuman->tanggal_terbit) ? \Illuminate\Support\Carbon::parse($pengumuman->tanggal_terbit)->format('Y-m-d') : '') }}">
                </label>

                <label class="ks-field">
                    <span>Tanggal Berakhir Tayang</span>
                    <input type="date" name="tayang_selesai"
                        value="{{ old('tayang_selesai', !empty($pengumuman->tayang_selesai) ? \Illuminate\Support\Carbon::parse($pengumuman->tayang_selesai)->format('Y-m-d') : '') }}">
                </label>

                <input type="hidden" name="disematkan" value="0">
                <label class="ks-switch-field ks-pin-field ks-field--wide">
                    <input type="checkbox" name="disematkan" value="1"
                        @checked((bool) old('disematkan', $pengumuman->disematkan ?? false))>
                    <span><strong>Sematkan Pengumuman</strong><small>Tampil sebagai prioritas pada pinboard
                            dashboard.</small></span>
                </label>

                <input type="hidden" name="kirim_whatsapp" value="0">
                <label class="ks-switch-field ks-pin-field ks-field--wide">
                    <input type="checkbox" name="kirim_whatsapp" value="1"
                        @checked((bool) old('kirim_whatsapp', ! $isEdit || $statusSaatIni !== 'terbit'))>
                    <span><strong>Kirim Notifikasi WhatsApp</strong><small>Kirim otomatis ke nomor WA sasaran saat
                            pengumuman diterbitkan.</small></span>
                </label>
            </div>
        </section>

        <footer class="ks-announcement-form-actions">
            <a href="{{ $urlIndex }}" class="ks-outline-button">Batal</a>
            <button type="submit" class="ks-primary-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                    <polyline points="17 21 17 13 7 13 7 21" />
                    <polyline points="7 3 7 8 15 8" />
                </svg>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
            </button>
        </footer>
    </form>
</section>

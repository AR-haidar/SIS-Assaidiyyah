@php
    $sekolah = $sekolah ?? null;
    $daftarMisi = $daftarMisi ?? ($misiSekolah ?? collect());
    $misiItems = old('misi', $daftarMisi->pluck('isi')->all());
    if (! is_array($misiItems) || count($misiItems) === 0) {
        $misiItems = [''];
    }
    $urlBerkasSk = $urlBerkasSk ?? null;
@endphp

<section class="ds-editor-wrap">
    <header class="ds-page-heading">
        <h1>Data Pokok &amp; Profil MI Assaidiyyah</h1>
        <p>Kelola informasi kelembagaan resmi, alamat &amp; saluran kontak, serta visi dan misi MI Assaidiyyah.</p>
    </header>

    @if (session('status'))
        <div role="status" class="ds-alert ds-alert--success">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="m9 12 2 2 4-4" />
            </svg>
            <strong>{{ session('status') }}</strong>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="ds-alert ds-alert--error">
            <div>
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div data-school-tabs>
        <nav class="ds-tabs" aria-label="Kategori data sekolah" data-school-tablist>
            <a id="school-identity-tab" href="#school-identity">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <circle cx="8" cy="11" r="2" />
                    <path d="M5.5 16a2.5 2.5 0 0 1 5 0M14 10h4M14 14h4" />
                </svg>
                <span>Identitas Sekolah</span>
            </a>
            <a id="school-contact-tab" href="#school-contact">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
                <span>Alamat &amp; Kontak</span>
            </a>
            <a id="school-vision-tab" href="#school-vision">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <circle cx="12" cy="12" r="5" />
                    <circle cx="12" cy="12" r="1" />
                </svg>
                <span>Visi &amp; Misi</span>
            </a>
        </nav>

        {{-- Tab 1: Identitas Satuan Pendidikan --}}
        <section id="school-identity" class="ds-card" aria-labelledby="school-identity-heading" data-school-panel>
            <div class="ds-section-head">
                <span class="ds-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8" cy="11" r="2" />
                        <path d="M5.5 16a2.5 2.5 0 0 1 5 0M14 10h4M14 14h4" />
                    </svg>
                </span>
                <div>
                    <h2 id="school-identity-heading">Identitas Satuan Pendidikan</h2>
                    <p>Isi atau perbarui nama resmi, nomor registrasi nasional, status akreditasi, serta legalitas SK madrasah.</p>
                </div>
            </div>

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-inline-validation
                data-confirm-dialog="simpan-identitas-sekolah">
                @csrf
                @method('PUT')
                <div class="ds-grid-2">
                    <label class="ds-field ds-field--wide">
                        <span class="ds-label">Nama Madrasah <b class="ds-req">*</b></span>
                        <input type="text" name="nama" class="ds-input" required
                            data-required-message="Nama madrasah wajib diisi."
                            value="{{ old('nama', $sekolah->nama ?? 'Madrasah Ibtidaiyah Assaidiyyah') }}"
                            placeholder="Contoh: Madrasah Ibtidaiyah Assaidiyyah">
                    </label>

                    <label class="ds-field">
                        <span class="ds-label">NPSN (8 Digit) <b class="ds-req">*</b></span>
                        <input type="text" name="npsn" maxlength="8" inputmode="numeric" pattern="[0-9]{8}"
                            class="ds-input" required
                            data-required-message="NPSN (8 digit) wajib diisi."
                            data-invalid-message="NPSN harus terdiri dari tepat 8 digit angka."
                            value="{{ old('npsn', $sekolah->npsn ?? '') }}" placeholder="Contoh: 20252101">
                        <small class="ds-hint">Nomor Pokok Sekolah Nasional resmi (8 digit angka).</small>
                    </label>

                    <label class="ds-field">
                        <span class="ds-label">Status Sekolah</span>
                        <input type="text" name="status_sekolah" class="ds-input"
                            value="{{ old('status_sekolah', $sekolah->status_sekolah ?? 'Swasta Terakreditasi') }}"
                            placeholder="Contoh: Swasta Terakreditasi">
                    </label>

                    <label class="ds-field">
                        <span class="ds-label">Peringkat Akreditasi</span>
                        <input type="text" name="akreditasi" class="ds-input"
                            value="{{ old('akreditasi', $sekolah->akreditasi ?? ($sekolah->status_akreditasi ?? 'A (Unggul)')) }}"
                            placeholder="Contoh: A (Unggul)">
                    </label>

                    <label class="ds-field">
                        <span class="ds-label">Lembaga Penyelenggara / Yayasan</span>
                        <input type="text" name="yayasan" class="ds-input"
                            value="{{ old('yayasan', $sekolah->yayasan ?? '') }}" placeholder="Nama yayasan penyelenggara">
                    </label>

                    <label class="ds-field">
                        <span class="ds-label">Nomor SK Izin Operasional</span>
                        <input type="text" name="nomor_sk_operasional" class="ds-input"
                            value="{{ old('nomor_sk_operasional', $sekolah->nomor_sk_operasional ?? '') }}"
                            placeholder="Nomor SK izin operasional resmi">
                    </label>

                    <div class="ds-field ds-field--wide">
                        <span class="ds-label">Berkas SK Izin Operasional</span>
                        <div class="ds-file-box">
                            <label for="ds-berkas-sk" class="ds-file-trigger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 16V4" />
                                    <path d="m7 9 5-5 5 5" />
                                    <path d="M20 16.5v2A1.5 1.5 0 0 1 18.5 20h-13A1.5 1.5 0 0 1 4 18.5v-2" />
                                </svg>
                                <span>Pilih Berkas</span>
                                <input id="ds-berkas-sk" type="file" name="berkas_sk" accept=".pdf,image/jpeg,image/png" hidden
                                    onchange="document.getElementById('ds-berkas-sk-name').textContent = this.files[0]?.name || 'Belum ada berkas dipilih (PDF, JPG, PNG)'">
                            </label>
                            <span id="ds-berkas-sk-name" class="ds-file-name">
                                @if ($urlBerkasSk)
                                    <a href="{{ $urlBerkasSk }}" target="_blank" rel="noopener" class="ds-file-link">
                                        {{ filled($sekolah?->skBerkas?->nama_asli) ? $sekolah->skBerkas->nama_asli : 'Berkas SK Tersimpan' }} (Buka)
                                    </a>
                                @elseif (!empty($sekolah?->sk_berkas_id))
                                    Berkas tersimpan (#{{ $sekolah->sk_berkas_id }})
                                @else
                                    Belum ada berkas dipilih (PDF, JPG, PNG)
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="ds-actions">
                    <button type="submit" class="ds-btn ds-btn--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Identitas Sekolah</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Tab 2: Alamat & Kontak Resmi --}}
        <section id="school-contact" class="ds-card" aria-labelledby="school-contact-heading" data-school-panel>
            <div class="ds-section-head">
                <span class="ds-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                </span>
                <div>
                    <h2 id="school-contact-heading">Alamat &amp; Kontak Resmi</h2>
                    <p>Perbarui alamat lengkap, wilayah administratif, nomor telepon, email, dan situs resmi madrasah.</p>
                </div>
            </div>

            <form method="POST" action="{{ $formAction }}#school-contact" data-inline-validation
                data-confirm-dialog="simpan-kontak-sekolah">
                @csrf
                @method('PUT')
                <div class="ds-address-highlight">
                    <span class="ds-address-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </span>
                    <div style="flex: 1;">
                        <label class="ds-label" for="ds-alamat">Alamat Lengkap Madrasah <b class="ds-req">*</b></label>
                        <textarea id="ds-alamat" name="alamat" rows="2" class="ds-textarea" required
                            data-required-message="Alamat lengkap madrasah wajib diisi."
                            placeholder="Contoh: Jl. Raya Cipanas No. 12, RT 01/RW 02...">{{ old('alamat', $sekolah->alamat ?? '') }}</textarea>
                    </div>
                </div>

                <div class="ds-grid-2" style="margin-top: 14px;">
                    <label class="ds-field">
                        <span class="ds-label">Kelurahan / Desa</span>
                        <input type="text" name="kelurahan" class="ds-input"
                            value="{{ old('kelurahan', $sekolah->kelurahan ?? '') }}" placeholder="Nama kelurahan atau desa">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Kecamatan</span>
                        <input type="text" name="kecamatan" class="ds-input"
                            value="{{ old('kecamatan', $sekolah->kecamatan ?? '') }}" placeholder="Nama kecamatan">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Kota / Kabupaten</span>
                        <input type="text" name="kota_kabupaten" class="ds-input"
                            value="{{ old('kota_kabupaten', $sekolah->kota_kabupaten ?? '') }}" placeholder="Contoh: Kabupaten Cianjur">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Provinsi</span>
                        <input type="text" name="provinsi" class="ds-input"
                            value="{{ old('provinsi', $sekolah->provinsi ?? '') }}" placeholder="Contoh: Jawa Barat">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Kode Pos</span>
                        <input type="text" name="kode_pos" class="ds-input"
                            value="{{ old('kode_pos', $sekolah->kode_pos ?? '') }}" placeholder="Contoh: 43253">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Telepon / Narahubung (Opsional)</span>
                        <input type="text" name="telepon" class="ds-input"
                            value="{{ old('telepon', $sekolah->telepon ?? '') }}" placeholder="Contoh: (0263) 512345">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Email Resmi Lembaga (Opsional)</span>
                        <input type="email" name="email" class="ds-input"
                            value="{{ old('email', $sekolah->email ?? '') }}" placeholder="info@mi-assaidiyyah.sch.id">
                    </label>
                    <label class="ds-field">
                        <span class="ds-label">Website Resmi (Opsional)</span>
                        <input type="text" name="website" class="ds-input"
                            value="{{ old('website', $sekolah->website ?? '') }}" placeholder="https://mi-assaidiyyah.sch.id">
                    </label>
                </div>

                <div class="ds-actions">
                    <button type="submit" class="ds-btn ds-btn--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Alamat &amp; Kontak</span>
                    </button>
                </div>
            </form>
        </section>

        {{-- Tab 3: Visi & Misi Madrasah (Efektif, Multi-line, Reorderable) --}}
        <section id="school-vision" class="ds-card" aria-labelledby="school-vision-heading" data-school-panel>
            <div class="ds-section-head">
                <span class="ds-section-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="12" r="5" />
                        <circle cx="12" cy="12" r="1" />
                    </svg>
                </span>
                <div>
                    <h2 id="school-vision-heading">Visi &amp; Misi Madrasah</h2>
                    <p>Susun pernyataan visi dan poin-poin misi madrasah secara terstruktur. Poin misi dapat ditambah, dihapus, atau diubah urutannya.</p>
                </div>
            </div>

            <form method="POST" action="{{ $visiMisiAction }}#school-vision" class="ds-vision-stack"
                data-inline-validation data-confirm-dialog="simpan-visi-misi">
                @csrf
                @method('PUT')

                {{-- Visi --}}
                <div class="ds-vision-box">
                    <div class="ds-vision-box__head">
                        <label for="ds-visi">Visi Madrasah <b class="ds-req">*</b></label>
                        <span>Rumusan cita-cita jangka panjang MI Assaidiyyah</span>
                    </div>
                    <textarea id="ds-visi" name="visi" rows="3" required class="ds-textarea ds-textarea--visi"
                        placeholder="Tuliskan visi madrasah secara jelas dan inspiratif...">{{ old('visi', $sekolah->visi ?? '') }}</textarea>
                </div>

                {{-- Misi --}}
                <div class="ds-mission-box">
                    <div class="ds-mission-box__head">
                        <div>
                            <h3>Daftar Poin Misi <b class="ds-req">*</b></h3>
                            <p>Setiap poin misi tampil sebagai daftar bernomor di beranda publik &amp; profil madrasah.</p>
                        </div>
                        <span class="ds-count-pill" id="ds-misi-count">{{ count($misiItems) }} Poin Misi</span>
                    </div>

                    <div id="ds-misi-list" class="ds-misi-list">
                        @foreach ($misiItems as $index => $isiMisi)
                            <div class="ds-misi-item">
                                <span class="ds-misi-num">{{ $index + 1 }}</span>
                                <textarea name="misi[]" rows="2" required class="ds-textarea ds-misi-textarea"
                                    placeholder="Tuliskan poin misi secara lengkap...">{{ $isiMisi }}</textarea>
                                <div class="ds-misi-controls">
                                    <button type="button" class="ds-icon-btn ds-move-up" title="Geser ke atas" aria-label="Geser misi ke atas">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                                    </button>
                                    <button type="button" class="ds-icon-btn ds-move-down" title="Geser ke bawah" aria-label="Geser misi ke bawah">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                    </button>
                                    <button type="button" class="ds-icon-btn ds-icon-btn--danger ds-remove-misi" title="Hapus poin misi" aria-label="Hapus poin misi">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="ds-add-misi-btn" class="ds-add-misi-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        <span>Tambah Poin Misi Baru</span>
                    </button>
                </div>

                <div class="ds-actions">
                    <button type="submit" class="ds-btn ds-btn--primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Visi &amp; Misi</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</section>

<x-confirmation-dialog id="simpan-identitas-sekolah" title="Simpan Identitas Sekolah?"
    message="Perubahan nama madrasah, NPSN, dan data identitas sekolah akan langsung diperbarui pada sistem."
    confirm-label="Simpan Perubahan" cancel-label="Batal" tone="primary" />

<x-confirmation-dialog id="simpan-kontak-sekolah" title="Simpan Alamat & Kontak?"
    message="Perubahan alamat lengkap dan saluran kontak resmi madrasah akan langsung diperbarui pada sistem."
    confirm-label="Simpan Perubahan" cancel-label="Batal" tone="primary" />

<x-confirmation-dialog id="simpan-visi-misi" title="Simpan Visi & Misi Madrasah?"
    message="Perubahan teks visi dan daftar poin misi madrasah akan langsung diterapkan pada profil sekolah."
    confirm-label="Simpan Visi & Misi" cancel-label="Batal" tone="primary" />

<x-confirmation-dialog id="hapus-poin-misi" title="Hapus poin misi?"
    message="Poin misi yang dipilih akan dihapus dari daftar. Klik Simpan Visi & Misi untuk menerapkan perubahan."
    confirm-label="Hapus Poin" cancel-label="Batal" tone="danger" />

<script>
    (() => {
        const list = document.getElementById('ds-misi-list');
        const addBtn = document.getElementById('ds-add-misi-btn');
        const countEl = document.getElementById('ds-misi-count');
        if (!list || !addBtn) return;

        const autoResize = (ta) => {
            ta.style.height = 'auto';
            ta.style.height = Math.max(64, ta.scrollHeight) + 'px';
        };

        const syncState = () => {
            const items = [...list.querySelectorAll('.ds-misi-item')];
            items.forEach((item, idx) => {
                const badge = item.querySelector('.ds-misi-num');
                if (badge) badge.textContent = String(idx + 1);
                const up = item.querySelector('.ds-move-up');
                const down = item.querySelector('.ds-move-down');
                const del = item.querySelector('.ds-remove-misi');
                if (up) up.disabled = idx === 0;
                if (down) down.disabled = idx === items.length - 1;
                if (del) del.disabled = items.length <= 1;
            });
            if (countEl) countEl.textContent = `${items.length} Poin Misi`;
        };

        list.querySelectorAll('.ds-misi-textarea').forEach(autoResize);
        syncState();

        list.addEventListener('input', (event) => {
            if (event.target.classList?.contains('ds-misi-textarea')) {
                autoResize(event.target);
            }
        });

        addBtn.addEventListener('click', () => {
            const item = document.createElement('div');
            item.className = 'ds-misi-item';
            item.innerHTML = `
                <span class="ds-misi-num"></span>
                <textarea name="misi[]" rows="2" required class="ds-textarea ds-misi-textarea" placeholder="Tuliskan poin misi secara lengkap..."></textarea>
                <div class="ds-misi-controls">
                    <button type="button" class="ds-icon-btn ds-move-up" title="Geser ke atas" aria-label="Geser misi ke atas"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg></button>
                    <button type="button" class="ds-icon-btn ds-move-down" title="Geser ke bawah" aria-label="Geser misi ke bawah"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg></button>
                    <button type="button" class="ds-icon-btn ds-icon-btn--danger ds-remove-misi" title="Hapus poin misi" aria-label="Hapus poin misi"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg></button>
                </div>
            `;
            list.appendChild(item);
            syncState();
            item.querySelector('textarea')?.focus();
        });

        list.addEventListener('click', (event) => {
            const btn = event.target.closest('button');
            if (!btn) return;
            const item = btn.closest('.ds-misi-item');
            if (!item) return;

            if (btn.classList.contains('ds-move-up') && item.previousElementSibling) {
                list.insertBefore(item, item.previousElementSibling);
                syncState();
            } else if (btn.classList.contains('ds-move-down') && item.nextElementSibling) {
                list.insertBefore(item.nextElementSibling, item);
                syncState();
            } else if (btn.classList.contains('ds-remove-misi')) {
                if (list.querySelectorAll('.ds-misi-item').length <= 1) return;
                const dialog = document.getElementById('hapus-poin-misi');
                if (dialog instanceof HTMLDialogElement) {
                    dialog.returnValue = '';
                    dialog.showModal();
                    dialog.addEventListener('close', () => {
                        if (dialog.returnValue === 'confirm') {
                            item.remove();
                            syncState();
                        }
                    }, { once: true });
                } else {
                    item.remove();
                    syncState();
                }
            }
        });
    })();
</script>

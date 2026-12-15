@extends('humas.layout')
@section('title', 'Kontak & Media Resmi')
@section('page-class', 'humas-kontak-editor')
@section('content')
    @php
        $statusSaatIni = $kontak->status ?? 'draft';
        $tautanPeta = preg_replace('#^https?://#i', '', trim((string) old('peta_url', $kontak->peta_url ?? '')));
        $saluran = [
            ['nama' => 'telepon', 'label' => 'Nomor Telepon Kantor TU', 'tipe' => 'tel', 'maks' => 50, 'contoh' => '(0263) 123456'],
            ['nama' => 'whatsapp', 'label' => 'WhatsApp Humas', 'tipe' => 'tel', 'maks' => 50, 'contoh' => '+62 812-3456-7890'],
            ['nama' => 'email', 'label' => 'Alamat Email Resmi Madrasah', 'tipe' => 'email', 'maks' => 120, 'contoh' => 'info@madrasah.sch.id'],
            ['nama' => 'email_spmb', 'label' => 'Email Khusus SPMB / Pendaftaran', 'tipe' => 'email', 'maks' => 120, 'contoh' => 'spmb@madrasah.sch.id'],
        ];
        $mediaSosial = [
            ['nama' => 'facebook', 'label' => 'Halaman Facebook Madrasah', 'singkatan' => 'FB', 'maks' => 255, 'contoh' => 'https://facebook.com/...'],
            ['nama' => 'instagram', 'label' => 'Instagram Resmi', 'singkatan' => 'IG', 'maks' => 120, 'contoh' => '@akun_madrasah'],
            ['nama' => 'youtube', 'label' => 'Saluran YouTube Madrasah', 'singkatan' => 'YT', 'maks' => 255, 'contoh' => 'https://youtube.com/...'],
            ['nama' => 'tiktok', 'label' => 'Saluran TikTok Madrasah', 'singkatan' => 'TT', 'maks' => 120, 'contoh' => '@akun_madrasah'],
        ];
    @endphp

    <style>
        .humas-kontak-editor .siswa-main.humas-main {
            background-color: #f5f7fc;
        }

        .hm-kontak-editor {
            --kontak-biru: #123c70;
            --kontak-redup: #536983;
            --kontak-input: #f4f7fa;
            display: grid;
            gap: 22px;
            min-width: 0;
            container-type: inline-size;
        }

        .hm-kontak-editor .hm-kontak-heading h1 {
            margin: 0;
            font-size: clamp(22px, 2.4vw, 28px);
            line-height: 1.25;
        }

        .hm-kontak-editor .hm-kontak-heading p {
            max-width: 64ch;
            margin: 6px 0 0;
            color: var(--kontak-redup);
            font-size: 14px;
            line-height: 1.5;
        }

        .hm-kontak-editor :is(.hm-kontak-form, .hm-kontak-row, .hm-kontak-fields, .hm-kontak-field) {
            display: grid;
            min-width: 0;
        }

        .hm-kontak-editor .hm-kontak-form {
            gap: clamp(20px, 3vw, 42px);
        }

        .hm-kontak-editor .hm-kontak-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            align-items: start;
        }

        .hm-kontak-editor .hm-kontak-row--atas {
            grid-template-columns: minmax(0, 1.42fr) minmax(0, 1fr);
            align-items: stretch;
        }

        .hm-kontak-editor .hm-kontak-card {
            display: grid;
            align-content: start;
            gap: 20px;
            min-width: 0;
            padding: clamp(16px, 2.3vw, 25px);
            border: 1px solid #edf0f6;
            border-radius: 8px;
            background: #fff;
        }

        .hm-kontak-editor .hm-kontak-card-header {
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .hm-kontak-editor .hm-kontak-card-header h2 {
            margin: 0;
            font-size: 17px;
            line-height: 1.35;
        }

        .hm-kontak-editor .hm-kontak-card-icon {
            display: grid;
            flex: none;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 5px;
            background: #e8f2ff;
            color: var(--humas-button-blue, #1c5fb4);
        }

        .hm-kontak-editor .hm-kontak-card-icon svg {
            width: 17px;
            height: 17px;
        }

        .hm-kontak-editor .hm-kontak-card-header p,
        .hm-kontak-editor .hm-kontak-hint {
            margin: 3px 0 0;
            color: var(--kontak-redup);
            font-size: 12px;
            line-height: 1.45;
        }

        .hm-kontak-editor .hm-kontak-fields {
            gap: 14px;
        }

        .hm-kontak-editor .hm-kontak-field {
            align-content: start;
            gap: 5px;
        }

        .hm-kontak-editor .hm-kontak-pair {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .hm-kontak-editor .hm-kontak-label {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 3px 8px;
            color: var(--kontak-biru);
            font-size: 13px;
        }

        .hm-kontak-editor .hm-kontak-label small {
            color: var(--kontak-redup);
            font-size: 11px;
        }

        .hm-kontak-editor .hm-kontak-label .hm-kontak-quick {
            color: var(--humas-button-blue, #1c5fb4);
        }

        .hm-kontak-editor :is(input, textarea) {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            min-height: 38px;
            padding: 8px 12px;
            border: 1px solid transparent;
            border-radius: 5px;
            background: var(--kontak-input);
            color: #20334b;
            font: inherit;
            font-size: 13px;
            line-height: 1.5;
        }

        .hm-kontak-editor textarea {
            min-height: 74px;
            resize: vertical;
        }

        .hm-kontak-editor :is(input, textarea):focus-visible {
            outline: 2px solid var(--humas-button-blue, #1c5fb4);
            outline-offset: 1px;
        }

        .hm-kontak-editor .hm-kontak-input-group {
            display: flex;
            align-items: center;
            min-width: 0;
            border-radius: 5px;
            background: var(--kontak-input);
        }

        .hm-kontak-editor .hm-kontak-input-group:focus-within {
            outline: 2px solid var(--humas-button-blue, #1c5fb4);
            outline-offset: 1px;
        }

        .hm-kontak-editor .hm-kontak-input-group input {
            flex: 1;
            padding-inline-start: 8px;
            outline: none;
            background: transparent;
        }

        .hm-kontak-editor .hm-kontak-addon {
            display: grid;
            flex: none;
            place-items: center;
            min-width: 32px;
            padding-inline: 6px;
            color: var(--kontak-biru);
            font-size: 11px;
        }

        .hm-kontak-editor .hm-kontak-addon svg {
            width: 15px;
            height: 15px;
            color: #536983;
        }

        .hm-kontak-editor .hm-kontak-addon--map {
            align-self: stretch;
            padding-inline: 9px;
            border-radius: 5px 0 0 5px;
            background: #dceaff;
        }

        .hm-kontak-editor .hm-kontak-map {
            display: flex;
            align-items: stretch;
            gap: 6px;
        }

        .hm-kontak-editor .hm-kontak-map .hm-kontak-input-group {
            flex: 1;
        }

        .hm-kontak-editor .hm-kontak-map .action-button {
            flex: none;
            width: 38px;
            min-height: 38px;
            padding: 0;
            font-size: 16px;
        }

        .hm-kontak-editor .hm-kontak-closed {
            margin: 0;
            color: var(--kontak-redup);
            font-size: 12px;
        }

        .hm-kontak-editor .hm-kontak-closed strong {
            color: var(--kontak-biru);
        }

        .hm-kontak-editor .hm-kontak-status,
        .hm-kontak-editor .hm-kontak-error {
            padding: 12px 16px;
            border-radius: 8px;
            background: #e8f2ff;
            color: var(--kontak-biru);
            font-size: 13px;
        }

        .hm-kontak-editor .hm-kontak-error {
            border: 1px solid #fecaca;
            background: #fff1f1;
            color: #991b1b;
        }

        .hm-kontak-editor .hm-kontak-error ul {
            margin: 4px 0 0;
            padding-inline-start: 19px;
        }

        .hm-kontak-editor .hm-kontak-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 18px;
            margin-top: clamp(8px, 2vw, 20px);
        }

        .hm-kontak-editor .hm-kontak-footer-note {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 9px;
            color: var(--kontak-redup);
            font-size: 12px;
        }

        .hm-kontak-editor .hm-kontak-footer-note a {
            color: var(--humas-button-blue, #1c5fb4);
            text-underline-offset: 2px;
            text-decoration: underline;
        }

        .hm-kontak-editor .hm-kontak-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 8px;
            margin-inline-start: auto;
        }

        @container (max-width: 740px) {
            .hm-kontak-editor .hm-kontak-row {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }
        }

        @container (max-width: 400px) {
            .hm-kontak-editor .hm-kontak-pair {
                grid-template-columns: minmax(0, 1fr);
            }

            .hm-kontak-editor .hm-kontak-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                width: 100%;
            }

            .hm-kontak-editor .hm-kontak-actions .action-button--primary {
                grid-column: 1 / -1;
            }
        }
    </style>

    <section class="hm-kontak-editor">
        <header class="hm-kontak-heading">
            <h1>Kelola Informasi Kontak &amp; Media Resmi</h1>
            <p>Atur alamat operasional, saluran narahubung madrasah, jam layanan, dan tautan media sosial untuk Landing Page.</p>
        </header>

        @if (session('status'))
            <div class="hm-kontak-status" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="hm-kontak-error" role="alert">
                <strong>Periksa kembali isian formulir</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('humas.kontak.update') }}" class="hm-kontak-form" data-contact-form>
            @csrf
            @method('PUT')

            <div class="hm-kontak-row hm-kontak-row--atas">
                <section class="hm-kontak-card" aria-labelledby="kontak-alamat-title">
                    <header class="hm-kontak-card-header">
                        <span class="hm-kontak-card-icon"><x-landing-icon name="pin" /></span>
                        <div>
                            <h2 id="kontak-alamat-title">Alamat Operasional &amp; Lokasi</h2>
                            <p>Lokasi madrasah untuk navigasi wali murid dan pengunjung.</p>
                        </div>
                    </header>

                    <div class="hm-kontak-fields">
                        <div class="hm-kontak-field">
                            <label for="kontak-alamat" class="hm-kontak-label">Alamat Lengkap Madrasah</label>
                            <textarea id="kontak-alamat" name="alamat" rows="2" maxlength="500" aria-describedby="kontak-alamat-hint"
                                placeholder="Masukkan alamat lengkap madrasah">{{ old('alamat', $kontak->alamat ?? '') }}</textarea>
                            <small class="hm-kontak-hint" id="kontak-alamat-hint">Sertakan nomor jalan, RT/RW, dan kode pos.</small>
                        </div>

                        <div class="hm-kontak-pair">
                            <div class="hm-kontak-field">
                                <label for="kontak-wilayah" class="hm-kontak-label">Kecamatan &amp; Kabupaten</label>
                                <input id="kontak-wilayah" type="text" name="wilayah" maxlength="120"
                                    value="{{ old('wilayah', $kontak->wilayah ?? '') }}" placeholder="Contoh: Cipanas, Cianjur">
                            </div>
                            <div class="hm-kontak-field">
                                <label for="kontak-kode-pos" class="hm-kontak-label">Kode Pos Wilayah</label>
                                <input id="kontak-kode-pos" type="text" name="kode_pos" inputmode="numeric" maxlength="15"
                                    value="{{ old('kode_pos', $kontak->kode_pos ?? '') }}" placeholder="Contoh: 43253">
                            </div>
                        </div>

                        <div class="hm-kontak-field">
                            <label for="kontak-peta-url" class="hm-kontak-label">Tautan Google Maps Embed / Shared URL</label>
                            <div class="hm-kontak-map">
                                <div class="hm-kontak-input-group">
                                    <span class="hm-kontak-addon hm-kontak-addon--map" aria-hidden="true">https://</span>
                                    <input id="kontak-peta-url" type="text" name="peta_url" inputmode="url" maxlength="255"
                                        data-validation-error="kontak-peta-error" aria-describedby="kontak-peta-error"
                                        value="{{ $tautanPeta }}" placeholder="maps.app.goo.gl/...">
                                </div>
                                <button type="button" id="kontak-open-map" class="action-button" data-contact-open-map
                                    title="Buka tautan Google Maps" aria-label="Buka tautan Google Maps">&#8599;</button>
                            </div>
                            <x-form-field-message id="kontak-peta-error" :message="$errors->first('peta_url')" />
                        </div>
                    </div>
                </section>

                <section class="hm-kontak-card" aria-labelledby="kontak-saluran-title">
                    <header class="hm-kontak-card-header">
                        <span class="hm-kontak-card-icon"><x-landing-icon name="person" /></span>
                        <h2 id="kontak-saluran-title">Saluran Narahubung Utama</h2>
                    </header>

                    <div class="hm-kontak-fields">
                        @foreach ($saluran as $kanal)
                            <div class="hm-kontak-field">
                                <label for="kontak-{{ $kanal['nama'] }}" class="hm-kontak-label">
                                    <span>{{ $kanal['label'] }}</span>
                                    @if ($kanal['nama'] === 'whatsapp')
                                        <small class="hm-kontak-quick">Layanan Cepat Tanggap</small>
                                    @endif
                                </label>
                                <div class="hm-kontak-input-group">
                                    <span class="hm-kontak-addon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                            stroke-linecap="round" stroke-linejoin="round" focusable="false">
                                            @if ($kanal['tipe'] === 'email')
                                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                                <path d="m4 7 8 6 8-6" />
                                            @elseif ($kanal['nama'] === 'whatsapp')
                                                <path d="M20 16a2 2 0 0 1-2 2H8l-4 3V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2ZM8 9h8m-8 4h5" />
                                            @else
                                                <path d="M8 3H4a1 1 0 0 0-1 1 17 17 0 0 0 17 17 1 1 0 0 0 1-1v-4l-5-2-2 2a13 13 0 0 1-6-6l2-2Z" />
                                            @endif
                                        </svg>
                                    </span>
                                    <input id="kontak-{{ $kanal['nama'] }}" type="{{ $kanal['tipe'] }}" name="{{ $kanal['nama'] }}"
                                        maxlength="{{ $kanal['maks'] }}" value="{{ old($kanal['nama'], $kontak->{$kanal['nama']} ?? '') }}"
                                        placeholder="{{ $kanal['contoh'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <div class="hm-kontak-row">
                <section class="hm-kontak-card" aria-labelledby="kontak-jam-title">
                    <header class="hm-kontak-card-header">
                        <span class="hm-kontak-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                            </svg>
                        </span>
                        <div>
                            <h2 id="kontak-jam-title">Jam Layanan &amp; Operasional Tata Usaha</h2>
                            <p>Jadwal loket pelayanan wali santri dan tamu kedinasan.</p>
                        </div>
                    </header>

                    <div class="hm-kontak-fields">
                        <div class="hm-kontak-field">
                            <label for="kontak-jam" class="hm-kontak-label">Ringkasan Hari &amp; Jam Layanan</label>
                            <input id="kontak-jam" type="text" name="jam_layanan" maxlength="255" aria-describedby="kontak-jam-hint"
                                value="{{ old('jam_layanan', $kontak->jam_layanan ?? '') }}"
                                placeholder="Senin–Kamis: 07.30–14.00 WIB | Jumat: 07.30–11.00 WIB">
                            <small class="hm-kontak-hint" id="kontak-jam-hint">Pisahkan jadwal dengan tanda pipa (|) agar mudah dibaca.</small>
                        </div>
                        <div class="hm-kontak-field">
                            <label for="kontak-catatan" class="hm-kontak-label">Keterangan Tambahan / Kebijakan Loket Layanan</label>
                            <textarea id="kontak-catatan" name="catatan_layanan" rows="2" maxlength="500"
                                placeholder="Masukkan informasi layanan tambahan">{{ old('catatan_layanan', $kontak->catatan_layanan ?? '') }}</textarea>
                        </div>
                    </div>

                    <p class="hm-kontak-closed">Hari Ahad / Libur Nasional: <strong>Tutup</strong></p>
                </section>

                <section class="hm-kontak-card" aria-labelledby="kontak-media-title">
                    <header class="hm-kontak-card-header">
                        <span class="hm-kontak-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <circle cx="18" cy="5" r="3" />
                                <circle cx="6" cy="12" r="3" />
                                <circle cx="18" cy="19" r="3" />
                                <path d="m9 10.5 6.3-4m-6.3 7 6.3 4" />
                            </svg>
                        </span>
                        <div>
                            <h2 id="kontak-media-title">Tautan Media Sosial Resmi</h2>
                            <p>Akun publikasi dan galeri kegiatan madrasah.</p>
                        </div>
                    </header>

                    <div class="hm-kontak-fields">
                        @foreach ($mediaSosial as $kanal)
                            <div class="hm-kontak-field">
                                <label for="kontak-{{ $kanal['nama'] }}" class="hm-kontak-label">
                                    <span>{{ $kanal['label'] }}</span>
                                    @if ($kanal['nama'] === 'tiktok')
                                        <small>Opsional</small>
                                    @endif
                                </label>
                                <div class="hm-kontak-input-group">
                                    <span class="hm-kontak-addon" aria-hidden="true">{{ $kanal['singkatan'] }}</span>
                                    <input id="kontak-{{ $kanal['nama'] }}" type="text" name="{{ $kanal['nama'] }}"
                                        maxlength="{{ $kanal['maks'] }}" value="{{ old($kanal['nama'], $kontak->{$kanal['nama']} ?? '') }}"
                                        placeholder="{{ $kanal['contoh'] }}">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <footer class="hm-kontak-footer">
                <div class="hm-kontak-footer-note">
                    <x-tagihan-icon name="info" aria-hidden="true" />
                    <span>Status tersimpan: {{ $statusSaatIni === 'terbit' ? 'Published' : 'Draf' }}.</span>
                    <a href="{{ url('/#kontak') }}" target="_blank" rel="noopener">Lihat kontak di Landing Page</a>
                </div>
                <div class="hm-kontak-actions">
                    <button type="reset" class="action-button">Batal</button>
                    <button type="submit" name="status" value="draft" class="action-button" data-confirm-action="draft">
                        Simpan Draf Perubahan
                    </button>
                    <button type="submit" name="status" value="terbit" class="action-button action-button--primary" data-confirm-action="publish">
                        Publikasikan Informasi Kontak
                    </button>
                </div>
            </footer>
        </form>
    </section>
@endsection

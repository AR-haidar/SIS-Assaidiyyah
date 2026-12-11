@extends('humas.layout')
@section('title', 'Kontak & Media Resmi')
@section('content')
    @php
        $kontak = $kontak ?? null;
        $formAction = \Illuminate\Support\Facades\Route::has('humas.kontak.update')
            ? route('humas.kontak.update')
            : url('/humas/kontak');
        $statusSaatIni = $kontak->status ?? 'draft';
    @endphp

    <style>
        .hm-kontak-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-kontak-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-kontak-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-kontak-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-kontak-page .hm-heading-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .hm-kontak-page .hm-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .hm-kontak-page .hm-status-pill.is-published {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .hm-kontak-page .hm-status-pill.is-draft {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .hm-kontak-page a.hm-btn-preview {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #1e293b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-kontak-page a.hm-btn-preview:hover {
            background: #f8fafc;
        }

        .hm-kontak-page .hm-alert {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            line-height: 1.5;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-kontak-page .hm-alert-body {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            min-width: 0;
        }

        .hm-kontak-page .hm-alert-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .hm-kontak-page .hm-alert-success {
            background: #f0fdf4;
            border: 1px solid #86efac;
            color: #14532d;
            font-weight: 500;
        }

        .hm-kontak-page .hm-alert-success .hm-alert-icon {
            background: #16a34a;
            color: #ffffff;
        }

        .hm-kontak-page .hm-alert-error {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #7f1d1d;
        }

        .hm-kontak-page .hm-alert-error .hm-alert-icon {
            background: #dc2626;
            color: #ffffff;
        }

        .hm-kontak-page .hm-alert-error strong {
            display: block;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .hm-kontak-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-kontak-page .hm-alert-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border: 0 !important;
            border-radius: 6px;
            background: transparent !important;
            color: inherit !important;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            opacity: 0.7;
            flex-shrink: 0;
        }

        .hm-kontak-page .hm-alert-close:hover {
            opacity: 1;
            background: rgba(15, 23, 42, 0.06) !important;
        }

        .hm-kontak-page .hm-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            width: 100%;
            align-items: stretch;
        }

        .hm-kontak-page .hm-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
            min-width: 0;
            box-sizing: border-box;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-kontak-page .hm-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .hm-kontak-page .hm-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .hm-kontak-page .hm-icon-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .hm-kontak-page .hm-card-title-wrap strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-kontak-page .hm-card-title-wrap small {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: #64748b;
        }

        .hm-kontak-page .hm-chip {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .hm-kontak-page .hm-fields {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .hm-kontak-page .hm-two-cols {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .hm-kontak-page .hm-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .hm-kontak-page .hm-field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-kontak-page .hm-field-label small {
            font-size: 11px;
            font-weight: 600;
            color: #2563eb;
        }

        .hm-kontak-page .hm-field input,
        .hm-kontak-page .hm-field textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 13.5px;
            line-height: 1.5;
            color: #0f172a;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .hm-kontak-page .hm-field textarea {
            resize: vertical;
        }

        .hm-kontak-page .hm-field input:focus,
        .hm-kontak-page .hm-field textarea:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .hm-kontak-page .hm-field-hint {
            font-size: 12px;
            color: #64748b;
        }

        .hm-kontak-page .hm-input-group {
            display: flex;
            align-items: stretch;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            overflow: hidden;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .hm-kontak-page .hm-input-group:focus-within {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .hm-kontak-page .hm-input-addon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            background: #f1f5f9;
            border-right: 1px solid #cbd5e1;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .hm-kontak-page .hm-input-group input {
            flex: 1;
            min-width: 0;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            padding: 10px 12px;
        }

        .hm-kontak-page .hm-input-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            border: 0 !important;
            border-left: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
            color: #1d4ed8 !important;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }

        .hm-kontak-page .hm-input-action:hover {
            background: #eff6ff !important;
        }

        .hm-kontak-page .hm-closed-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #475569;
        }

        .hm-kontak-page .hm-closed-note b {
            color: #dc2626;
        }

        .hm-kontak-page .hm-form-footer {
            grid-column: 1 / -1;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-kontak-page .hm-footer-note {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .hm-kontak-page .hm-footer-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-left: auto;
        }

        .hm-kontak-page button.hm-btn-reset {
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #cbd5e1 !important;
            border-radius: 10px;
            background: #ffffff !important;
            color: #334155 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-kontak-page button.hm-btn-reset:hover {
            background: #f8fafc !important;
        }

        .hm-kontak-page button.hm-btn-draft {
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #93c5fd !important;
            border-radius: 10px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-kontak-page button.hm-btn-draft:hover {
            background: #dbeafe !important;
        }

        .hm-kontak-page button.hm-btn-publish {
            min-height: 38px;
            padding: 0 18px;
            border: 1px solid #1d4ed8 !important;
            border-radius: 10px;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-kontak-page button.hm-btn-publish:hover {
            background: #1d4ed8 !important;
        }

        @media (max-width: 960px) {
            .hm-kontak-page .hm-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 560px) {
            .hm-kontak-page .hm-two-cols {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-kontak-page humas-contact-page" data-humas-contact>
        <header class="hm-heading">
            <div>
                <h1>Kelola Informasi Kontak &amp; Media Resmi</h1>
                <p>Atur alamat operasional, saluran narahubung madrasah, jam layanan, dan tautan media sosial untuk
                    Landing Page.</p>
            </div>
            <div class="hm-heading-actions">
                <span class="hm-status-pill {{ $statusSaatIni === 'terbit' ? 'is-published' : 'is-draft' }}">
                    {{ $statusSaatIni === 'terbit' ? '● Status: Published' : '● Status: Draft' }}
                </span>
                <a href="{{ url('/#kontak') }}" target="_blank" rel="noopener" class="hm-btn-preview"
                    data-contact-preview>&#9678; Pratinjau Footer &amp; Kontak</a>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="hm-alert hm-alert-success">
                <div class="hm-alert-body">
                    <span class="hm-alert-icon" aria-hidden="true">&#10003;</span>
                    <div>{{ session('status') }}</div>
                </div>
                <button type="button" class="hm-alert-close" onclick="this.parentElement.remove()"
                    aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="hm-alert hm-alert-error">
                <div class="hm-alert-body">
                    <span class="hm-alert-icon" aria-hidden="true">!</span>
                    <div>
                        <strong>Periksa kembali isian formulir:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="hm-alert-close" onclick="this.parentElement.remove()"
                    aria-label="Tutup peringatan">&times;</button>
            </div>
        @endif

        <form id="formKontakHumas" method="POST" action="{{ $formAction }}" class="hm-grid" data-contact-form>
            @csrf
            @method('PUT')

            <section class="hm-card contact-address">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9873;</span>
                        <div>
                            <strong>Alamat Operasional &amp; Lokasi</strong>
                            <small>Titik fisik kampus untuk navigasi wali murid dan publik</small>
                        </div>
                    </div>
                    <span class="hm-chip">Bagian Utama</span>
                </header>

                <div class="hm-fields">
                    <label class="hm-field">
                        <span class="hm-field-label">Alamat Lengkap Madrasah</span>
                        <textarea name="alamat" rows="2" placeholder="Masukkan alamat lengkap madrasah">{{ old('alamat', $kontak->alamat ?? '') }}</textarea>
                        <span class="hm-field-hint">Sertakan nomor jalan, kampung/desa, dan RT/RW secara lengkap.</span>
                    </label>

                    <div class="hm-two-cols">
                        <label class="hm-field">
                            <span class="hm-field-label">Kecamatan &amp; Kabupaten</span>
                            <input type="text" name="wilayah" value="{{ old('wilayah', $kontak->wilayah ?? '') }}"
                                placeholder="Contoh: Cipanas, Cianjur">
                        </label>
                        <label class="hm-field">
                            <span class="hm-field-label">Kode Pos Wilayah</span>
                            <input type="text" name="kode_pos" value="{{ old('kode_pos', $kontak->kode_pos ?? '') }}"
                                placeholder="Contoh: 43253">
                        </label>
                    </div>

                    <label class="hm-field">
                        <span class="hm-field-label">Tautan Google Maps Embed / Shared URL</span>
                        <div class="hm-input-group">
                            <span class="hm-input-addon">https://</span>
                            <input type="text" name="peta_url" id="kontak-peta-url"
                                value="{{ old('peta_url', $kontak->peta_url ?? '') }}" placeholder="maps.app.goo.gl/...">
                            <button type="button" class="hm-input-action" id="kontak-open-map" data-contact-open-map
                                title="Buka tautan Google Maps" aria-label="Buka tautan peta">&#8599;</button>
                        </div>
                    </label>
                </div>
            </section>

            <section class="hm-card contact-channels">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9742;</span>
                        <div>
                            <strong>Saluran Narahubung Utama</strong>
                            <small>Nomor telepon, WhatsApp, dan alamat surel resmi</small>
                        </div>
                    </div>
                    <span class="hm-chip">4 Saluran</span>
                </header>

                <div class="hm-fields">
                    <label class="hm-field">
                        <span class="hm-field-label">Nomor Telepon Kantor TU</span>
                        <input type="text" name="telepon" value="{{ old('telepon', $kontak->telepon ?? '') }}"
                            placeholder="(0263) 123456">
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">
                            <span>WhatsApp Humas</span>
                            <small>Layanan Cepat Tanggap</small>
                        </span>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $kontak->whatsapp ?? '') }}"
                            placeholder="+62 812-3456-7890">
                    </label>

                    <div class="hm-two-cols">
                        <label class="hm-field">
                            <span class="hm-field-label">Alamat Email Resmi Madrasah</span>
                            <input type="email" name="email" value="{{ old('email', $kontak->email ?? '') }}"
                                placeholder="info@madrasah.sch.id">
                        </label>
                        <label class="hm-field">
                            <span class="hm-field-label">Email Khusus SPMB / Pendaftaran</span>
                            <input type="email" name="email_spmb"
                                value="{{ old('email_spmb', $kontak->email_spmb ?? '') }}"
                                placeholder="spmb@madrasah.sch.id">
                        </label>
                    </div>
                </div>
            </section>

            <section class="hm-card contact-hours">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9719;</span>
                        <div>
                            <strong>Jam Layanan &amp; Operasional Tata Usaha</strong>
                            <small>Jadwal loket pelayanan wali santri dan tamu kedinasan</small>
                        </div>
                    </div>
                </header>

                <div class="hm-fields">
                    <label class="hm-field">
                        <span class="hm-field-label">Ringkasan Hari &amp; Jam Layanan</span>
                        <input type="text" name="jam_layanan"
                            value="{{ old('jam_layanan', $kontak->jam_layanan ?? '') }}"
                            placeholder="Senin – Kamis: 07.30 – 14.00 WIB | Jumat: 07.30 – 11.00 WIB">
                        <span class="hm-field-hint">Gunakan tanda pemisah pipa (|) agar rapi saat tampil di footer.</span>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">Keterangan Tambahan / Kebijakan Loket Layanan</span>
                        <textarea name="catatan_layanan" rows="3" placeholder="Masukkan informasi layanan tambahan">{{ old('catatan_layanan', $kontak->catatan_layanan ?? '') }}</textarea>
                    </label>
                </div>

                <div class="hm-closed-note">
                    <span>Hari Ahad / Libur Nasional: <b>Tutup</b></span>
                </div>
            </section>

            <section class="hm-card contact-social">
                <header class="hm-card-header">
                    <div class="hm-card-title-wrap">
                        <span class="hm-icon-badge" aria-hidden="true">&#9733;</span>
                        <div>
                            <strong>Tautan Media Sosial Resmi</strong>
                            <small>Akun publikasi &amp; galeri kegiatan madrasah</small>
                        </div>
                    </div>
                    <span class="hm-chip">4 Kanal</span>
                </header>

                <div class="hm-fields">
                    <label class="hm-field">
                        <span class="hm-field-label">Halaman Facebook Madrasah</span>
                        <div class="hm-input-group">
                            <span class="hm-input-addon">FB</span>
                            <input type="text" name="facebook" value="{{ old('facebook', $kontak->facebook ?? '') }}"
                                placeholder="https://facebook.com/...">
                        </div>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">Instagram Resmi</span>
                        <div class="hm-input-group">
                            <span class="hm-input-addon">IG</span>
                            <input type="text" name="instagram"
                                value="{{ old('instagram', $kontak->instagram ?? '') }}" placeholder="@akun_madrasah">
                        </div>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">Saluran YouTube Madrasah</span>
                        <div class="hm-input-group">
                            <span class="hm-input-addon">YT</span>
                            <input type="text" name="youtube" value="{{ old('youtube', $kontak->youtube ?? '') }}"
                                placeholder="https://youtube.com/...">
                        </div>
                    </label>

                    <label class="hm-field">
                        <span class="hm-field-label">
                            <span>Saluran TikTok Madrasah</span>
                            <small>Opsional</small>
                        </span>
                        <div class="hm-input-group">
                            <span class="hm-input-addon">TT</span>
                            <input type="text" name="tiktok" value="{{ old('tiktok', $kontak->tiktok ?? '') }}"
                                placeholder="@akun_madrasah">
                        </div>
                    </label>
                </div>
            </section>

            <footer class="hm-form-footer">
                <p class="hm-footer-note">&#9432; Perubahan dapat disimpan sebagai draf terlebih dahulu atau langsung
                    diterbitkan ke halaman depan publik.</p>
                <div class="hm-footer-buttons">
                    <button type="reset" class="hm-btn-reset">Reset</button>
                    <button type="submit" name="status" value="draft" class="hm-btn-draft"
                        data-contact-save="Draft">Simpan Draf Perubahan</button>
                    <button type="submit" name="status" value="terbit" class="hm-btn-publish"
                        data-contact-save="Published">Publikasikan Informasi Kontak</button>
                </div>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnMap = document.getElementById('kontak-open-map');
            const inputMap = document.getElementById('kontak-peta-url');

            if (btnMap && inputMap) {
                btnMap.addEventListener('click', function() {
                    const raw = inputMap.value.trim();
                    if (!raw) {
                        alert('Masukkan tautan Google Maps terlebih dahulu.');
                        inputMap.focus();
                        return;
                    }
                    const fullUrl = /^https?:\/\//i.test(raw) ? raw : 'https://' + raw;
                    window.open(fullUrl, '_blank', 'noopener');
                });
            }
        });
    </script>
@endsection

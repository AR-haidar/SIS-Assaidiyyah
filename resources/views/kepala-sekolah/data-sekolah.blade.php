@extends('kepala-sekolah.layout')
@section('title', 'Data Sekolah')
@section('page-class', 'ks-school-page')
@section('content')
    @php
        $sekolah = $sekolah ?? null;
        $misiSekolah = $misiSekolah ?? collect();
        $urlBerkasSk = $sekolah?->skBerkas && \Illuminate\Support\Facades\Route::has('kepala.sekolah.berkas')
            ? route('kepala.sekolah.berkas')
            : null;
        $identitas = [
            'nama' => 'Nama Madrasah',
            'npsn' => 'NPSN (8 Digit)',
            'nsm' => 'NSM (12 Digit)',
            'status_sekolah' => 'Status Sekolah',
            'akreditasi' => 'Peringkat Akreditasi',
            'yayasan' => 'Lembaga Penyelenggara / Yayasan',
            'nomor_sk_operasional' => 'Nomor SK Izin Operasional',
        ];
        $kontak = [
            'kelurahan' => 'Kelurahan / Desa',
            'kecamatan' => 'Kecamatan',
            'kota_kabupaten' => 'Kota / Kabupaten',
            'provinsi' => 'Provinsi',
            'kode_pos' => 'Kode Pos',
            'telepon' => 'Telepon / Narahubung',
            'email' => 'Email Resmi Lembaga',
            'website' => 'Website Resmi',
        ];
        $website = trim($sekolah?->website ?? '');
        if ($website !== '' && ! preg_match('~^[a-z][a-z0-9+.-]*://~i', $website)) {
            $website = 'https://' . $website;
        }
        $website = preg_match('~^https?://~i', $website) && filter_var($website, FILTER_VALIDATE_URL) ? $website : null;
    @endphp
    <style>
        .ks-school-page .ks-school-tabs {
            --school-tab-index: 0;
            position: relative;
            isolation: isolate;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            padding: 4px;
            margin: 0 0 18px;
            border: 1px solid #dbe4ef;
            border-radius: 10px;
            background: #f4f7fa;
        }
        .ks-school-page .ks-school-tabs::before {
            content: none;
            position: absolute;
            z-index: -1;
            inset: 4px auto 4px 4px;
            width: calc((100% - 8px) / 3);
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 1px 4px #0f172a26;
            transform: translateX(calc(var(--school-tab-index) * 100%));
            transition: transform 200ms ease;
        }
        .ks-school-page .ks-school-tabs[data-enhanced]::before { content: ''; }
        .ks-school-page .ks-school-tabs a {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 6px 10px;
            border-radius: 8px;
            color: #526a84;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            overflow-wrap: anywhere;
        }
        .ks-school-page .ks-school-tabs svg { width: 16px; height: 16px; flex: none; }
        .ks-school-page .ks-school-tabs a[aria-selected="true"],
        .ks-school-page .ks-school-tabs a:hover { color: #173b66; text-decoration: none; }
        .ks-school-page .ks-school-tabs a:focus-visible,
        .ks-school-page [data-school-panel]:focus-visible,
        .ks-school-page :is(.ks-school-identity-grid, .ks-school-contact, .ks-school-vision-grid) a:focus-visible {
            outline: 3px solid #206bc7;
            outline-offset: 3px;
        }
        .ks-school-page [data-school-panel][hidden] { display: none !important; }
        .ks-school-page .ks-school-section { padding: 20px; }
        .ks-school-page .ks-school-section-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e5ebf2;
        }
        .ks-school-page .ks-school-section-icon,
        .ks-school-page .ks-school-address-icon {
            width: 40px;
            height: 40px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eaf2ff;
            color: #206bc7;
        }
        .ks-school-page .ks-school-section-icon svg,
        .ks-school-page .ks-school-address-icon svg { width: 20px; height: 20px; }
        .ks-school-page .ks-school-section-heading h2 {
            margin: 0;
            color: #173b66 !important;
            font-size: 18px !important;
            font-weight: 600 !important;
            line-height: 1.35;
        }
        .ks-school-page .ks-school-section-heading p {
            margin: 4px 0 0;
            color: #60758d;
            font-size: 13px;
            line-height: 1.5;
        }
        .ks-school-page .ks-school-identity-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
        }
        .ks-school-page .ks-school-identity-card,
        .ks-school-page .ks-school-contact-grid > div {
            min-width: 0;
            padding: 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            border: 1px solid #e5ebf2;
            border-radius: 10px;
            background: #f8fafc;
        }
        .ks-school-page .ks-school-identity-card--wide { grid-column: 1 / -1; }
        .ks-school-page .ks-school-field-label {
            color: #60758d;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .35px;
            text-transform: uppercase;
        }
        .ks-school-page .ks-school-field-value {
            margin: 0;
            color: #263b53;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.55;
            overflow-wrap: anywhere;
            white-space: pre-line;
        }
        .ks-school-page .ks-school-pill {
            width: fit-content;
            padding: 4px 11px;
            border-radius: 999px;
            background: #eaf2ff;
            color: #173b66;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.4;
        }
        .ks-school-page .ks-school-contact { display: grid; gap: 12px; }
        .ks-school-page .ks-school-address-card {
            padding: 16px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
            border: 1px solid #cfe0f5;
            border-radius: 10px;
            background: #f8fbff;
        }
        .ks-school-page .ks-school-address-icon { background: #206bc7; color: #fff; }
        .ks-school-page .ks-school-address-card > div { min-width: 0; display: grid; gap: 5px; }
        .ks-school-page .ks-school-contact-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 0;
        }
        .ks-school-page :is(.ks-school-identity-grid, .ks-school-contact-grid) a {
            color: #206bc7;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
            overflow-wrap: anywhere;
        }
        .ks-school-page .ks-school-vision-grid {
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
            gap: 14px;
        }
        .ks-school-page .ks-school-vision-quote,
        .ks-school-page .ks-school-mission-card {
            margin: 0;
            padding: 18px;
            border: 1px solid #dce8f6;
            border-radius: 10px;
            background: #fff;
        }
        .ks-school-page .ks-school-vision-quote {
            position: relative;
            padding: 22px 20px 20px 52px;
            border-left: 4px solid #206bc7;
            background: #f8fbff;
        }
        .ks-school-page .ks-school-vision-quote::before {
            content: '“';
            position: absolute;
            top: 7px;
            left: 15px;
            color: #b5d1f1;
            font: 56px/1 Georgia, serif;
        }
        .ks-school-page .ks-school-card-title {
            margin: 0 0 10px;
            color: #173b66 !important;
            font-size: 16px;
            font-weight: 600;
        }
        .ks-school-page .ks-school-vision-quote blockquote {
            margin: 0;
            color: #344b63;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.75;
            white-space: pre-line;
        }
        .ks-school-page .ks-school-mission-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .ks-school-page .ks-school-mission-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            color: #344b63;
            line-height: 1.6;
        }
        .ks-school-page .ks-school-mission-badge {
            width: 26px;
            height: 26px;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #eaf2ff;
            color: #206bc7;
            font-size: 12px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }
        .ks-school-page .ks-document-empty { margin: 0; color: #8b9bb0; font-style: italic; }
        @media (max-width: 1000px) {
            .ks-school-page .ks-school-identity-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 700px) {
            .ks-school-page :is(.ks-school-identity-grid, .ks-school-contact-grid, .ks-school-vision-grid) { grid-template-columns: minmax(0, 1fr); }
            .ks-school-page .ks-school-address-card { flex-direction: column; }
            .ks-school-page .ks-school-tabs a { padding: 8px 5px; font-size: 12px; }
            .ks-school-page .ks-school-tabs a svg { width: 15px; height: 15px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .ks-school-page .ks-school-tabs::before { transition: none; }
        }
        @media (forced-colors: active) {
            .ks-school-page .ks-school-tabs a[aria-selected="true"] { outline: 2px solid Highlight; }
        }
    </style>

    <header class="ks-page-heading">
        <h1>Data Pokok &amp; Profil MI Assaidiyyah</h1>
        <p>Informasi kelembagaan resmi, perizinan operasional, dan parameter akreditasi MI Assaidiyyah.</p>
    </header>

    <div data-school-tabs>
        <nav class="ks-school-tabs" aria-label="Data sekolah" data-school-tablist>
            <a id="school-identity-tab" href="#school-identity">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5.5 16a2.5 2.5 0 0 1 5 0M14 10h4M14 14h4"/></svg>
                <span>Identitas Sekolah</span>
            </a>
            <a id="school-contact-tab" href="#school-contact">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                <span>Alamat &amp; Kontak</span>
            </a>
            <a id="school-vision-tab" href="#school-vision">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg>
                <span>Visi &amp; Misi</span>
            </a>
        </nav>

        <section id="school-identity" class="ks-school-section" aria-labelledby="school-identity-heading" data-school-panel>
            <div class="ks-school-section-heading">
                <span class="ks-school-section-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M5.5 16a2.5 2.5 0 0 1 5 0M14 10h4M14 14h4"/></svg></span>
                <div><h2 id="school-identity-heading">Identitas Satuan Pendidikan</h2><p>Data pokok, status, dan legalitas operasional madrasah.</p></div>
            </div>
            <div class="ks-school-identity-grid">
                @foreach ($identitas as $field => $label)
                    @php $isPill = in_array($field, ['status_sekolah', 'akreditasi'], true); @endphp
                    <article class="ks-school-identity-card">
                        <span class="ks-school-field-label">{{ $label }}</span>
                        <strong class="{{ $isPill ? 'ks-school-pill' : 'ks-school-field-value' }}">{{ filled($sekolah?->{$field}) ? $sekolah->{$field} : 'Belum diisi' }}</strong>
                    </article>
                @endforeach
                <article class="ks-school-identity-card ks-school-identity-card--wide">
                    <span class="ks-school-field-label">Berkas SK Izin Operasional</span>
                    <strong class="ks-school-field-value">@if ($urlBerkasSk)<a href="{{ $urlBerkasSk }}" target="_blank" rel="noopener">{{ filled($sekolah?->skBerkas?->nama_asli) ? $sekolah->skBerkas->nama_asli : 'Buka Berkas SK' }} (tab baru)</a>@else Belum diisi @endif</strong>
                </article>
            </div>
        </section>

        <section id="school-contact" class="ks-school-section" aria-labelledby="school-contact-heading" data-school-panel>
            <div class="ks-school-section-heading">
                <span class="ks-school-section-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                <div><h2 id="school-contact-heading">Alamat &amp; Kontak Resmi</h2><p>Lokasi, saluran komunikasi, dan kanal resmi madrasah.</p></div>
            </div>
            <div class="ks-school-contact">
                <article class="ks-school-address-card">
                    <span class="ks-school-address-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span>
                    <div><span class="ks-school-field-label">Alamat Lengkap</span><strong class="ks-school-field-value">{{ filled($sekolah?->alamat) ? $sekolah->alamat : 'Belum diisi' }}</strong></div>
                </article>
                <dl class="ks-school-contact-grid">
                    @foreach ($kontak as $field => $label)
                        <div>
                            <dt class="ks-school-field-label">{{ $label }}</dt>
                            <dd class="ks-school-field-value">
                                @if ($field === 'email' && filled($sekolah?->email))
                                    <a href="mailto:{{ $sekolah->email }}">{{ $sekolah->email }}</a>
                                @elseif ($field === 'website' && $website)
                                    <a href="{{ $website }}" target="_blank" rel="noopener">{{ $sekolah->website }}</a>
                                @else
                                    {{ filled($sekolah?->{$field}) ? $sekolah->{$field} : 'Belum diisi' }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        <section id="school-vision" class="ks-school-section" aria-labelledby="school-vision-heading" data-school-panel>
            <div class="ks-school-section-heading">
                <span class="ks-school-section-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/></svg></span>
                <div><h2 id="school-vision-heading">Visi &amp; Misi Madrasah</h2><p>Arah dan komitmen pengembangan pendidikan yang dikelola oleh Humas.</p></div>
            </div>
            <div class="ks-school-vision-grid">
                <figure class="ks-school-vision-quote">
                    <figcaption class="ks-school-card-title">Visi</figcaption>
                    <blockquote>{{ filled($sekolah?->visi) ? $sekolah->visi : 'Belum diisi' }}</blockquote>
                </figure>
                <article class="ks-school-mission-card">
                    <h3 class="ks-school-card-title">Misi</h3>
                    @if ($misiSekolah->isNotEmpty())
                        <ol class="ks-school-mission-list">
                            @foreach ($misiSekolah as $misi)
                                <li><span class="ks-school-mission-badge">{{ $loop->iteration }}</span><span>{{ $misi->isi }}</span></li>
                            @endforeach
                        </ol>
                    @else
                        <p class="ks-document-empty">Belum diisi</p>
                    @endif
                </article>
            </div>
        </section>
    </div>
@endsection

@php
    $dialogId = $dialogId ?? ('pengumuman-detail-' . ($item->id ?? uniqid()));
    $judulPengumuman = trim(html_entity_decode((string) ($judul ?? ($item->judul ?? 'Pengumuman')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $kategoriTeks = trim(html_entity_decode((string) ($kategori ?? ($item->kategori?->label ?? ($item->kategori?->nama ?? 'Informasi Umum'))), ENT_QUOTES | ENT_HTML5, 'UTF-8'));

    if (!isset($tanggal) || $tanggal === null) {
        $tanggal = !empty($item->tanggal_terbit)
            ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->locale('id')->translatedFormat('d F Y')
            : '-';
    }

    $isiMentah = (string) ($isi ?? ($item->isi ?? ($item->konten ?? ($item->deskripsi ?? ''))));
    $isiBersih = trim(html_entity_decode(strip_tags($isiMentah), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $isiTampil = $isiBersih !== '' ? $isiBersih : 'Tidak ada rincian isi pengumuman.';

    $nomorSurat = $item->nomor_surat ?? null;
    $tayangSelesai = !empty($item->tayang_selesai)
        ? \Illuminate\Support\Carbon::parse($item->tayang_selesai)->locale('id')->translatedFormat('d F Y')
        : null;
    $disematkan = (bool) ($item->disematkan ?? false);

    $lampiranRoute = $lampiranRoute ?? null;
    $daftarLampiran = ($lampiranRoute && isset($item->lampiran) && $item->lampiran instanceof \Illuminate\Support\Collection)
        ? $item->lampiran
        : collect();

    $adaInfoTambahan = filled($nomorSurat) || filled($tayangSelesai) || $daftarLampiran->isNotEmpty();
@endphp

<dialog id="{{ $dialogId }}" class="guru-announcement-dialog detail-modal-card" aria-labelledby="{{ $dialogId }}-title">
    <div class="detail-modal__header">
        <div class="detail-modal__identity">
            <span class="detail-modal__icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11v2a2 2 0 0 0 2 2h2l8 5V4l-8 5H5a2 2 0 0 0-2 2Z" />
                    <path d="M18 9a4 4 0 0 1 0 6" />
                </svg>
            </span>
            <div class="detail-modal__heading">
                <h2 id="{{ $dialogId }}-title">{{ $judulPengumuman }}</h2>
                <div class="detail-modal__badges">
                    <span class="detail-modal__pill is-blue">{{ $kategoriTeks }}</span>
                    <span class="detail-modal__pill is-neutral">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <span>{{ $tanggal }}</span>
                    </span>
                    @if ($disematkan)
                        <span class="detail-modal__pill is-amber">Disematkan</span>
                    @endif
                </div>
            </div>
        </div>
        <form method="dialog">
            <button type="submit" class="detail-modal__close" aria-label="Tutup detail pengumuman">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
                <span>Tutup</span>
            </button>
        </form>
    </div>

    <div class="detail-modal__body">
        <section class="detail-modal__section">
            <header class="detail-modal__section-head">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                </svg>
                <h3>Isi Pengumuman</h3>
            </header>
            <div class="detail-modal__prose">
                {!! nl2br(e($isiTampil)) !!}
            </div>
        </section>

        @if ($adaInfoTambahan)
            <section class="detail-modal__section">
                <header class="detail-modal__section-head">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="16" x2="12" y2="12" />
                        <line x1="12" y1="8" x2="12.01" y2="8" />
                    </svg>
                    <h3>Informasi Tambahan</h3>
                </header>
                <dl class="detail-modal__grid">
                    @if (filled($nomorSurat))
                        <div class="detail-modal__field">
                            <dt>Nomor Surat / Edaran</dt>
                            <dd>{{ $nomorSurat }}</dd>
                        </div>
                    @endif
                    @if (filled($tayangSelesai))
                        <div class="detail-modal__field">
                            <dt>Tayang Hingga</dt>
                            <dd>{{ $tayangSelesai }}</dd>
                        </div>
                    @endif
                    @if ($daftarLampiran->isNotEmpty())
                        <div class="detail-modal__field is-full">
                            <dt>Lampiran Berkas</dt>
                            <dd class="detail-modal__attachments">
                                @foreach ($daftarLampiran as $lampiran)
                                    <a href="{{ route($lampiranRoute, ['pengumuman' => $item, 'berkas' => $lampiran]) }}"
                                        target="_blank" rel="noopener" class="detail-modal__file-chip">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="7 10 12 15 17 10" />
                                            <line x1="12" y1="15" x2="12" y2="3" />
                                        </svg>
                                        <span>{{ $lampiran->nama_asli ?? ($lampiran->nama ?? 'Berkas lampiran') }}</span>
                                    </a>
                                @endforeach
                            </dd>
                        </div>
                    @endif
                </dl>
            </section>
        @endif
    </div>
</dialog>

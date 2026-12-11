@extends('humas.layout')
@section('title', 'Kelola Profil & Visi Misi')
@section('content')
    @php
        $profil = $profil ?? null;
        $daftarMisi = $daftarMisi ?? collect();
        $urlDashboard = \Illuminate\Support\Facades\Route::has('humas.dashboard')
            ? route('humas.dashboard')
            : url('/humas/dashboard');
        $formAction = \Illuminate\Support\Facades\Route::has('humas.profil.update')
            ? route('humas.profil.update')
            : url('/humas/profil');
        $misiTersimpan = $daftarMisi
            ->map(
                fn($row) => is_array($row)
                    ? $row['isi'] ?? ($row['deskripsi'] ?? '')
                    : $row->isi ?? ($row->deskripsi ?? ''),
            )
            ->all();
        $misiLama = old('misi', $misiTersimpan);
    @endphp

    <style>
        .hm-profil-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
            width: 100%;
            max-width: none;
        }

        .hm-profil-page .hm-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .hm-profil-page .hm-heading h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-profil-page .hm-heading p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .hm-profil-page .hm-alert-success {
            padding: 12px 16px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 13.5px;
            font-weight: 500;
        }

        .hm-profil-page .hm-alert-error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
        }

        .hm-profil-page .hm-alert-error ul {
            margin: 0;
            padding-left: 18px;
        }

        .hm-profil-page .hm-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
            gap: 18px;
            align-items: start;
        }

        .hm-profil-page .hm-card {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }

        .hm-profil-page .hm-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .hm-profil-page .hm-card-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .hm-profil-page .hm-icon-badge {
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

        .hm-profil-page .hm-card-title-wrap strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }

        .hm-profil-page .hm-card-title-wrap small {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            color: #64748b;
        }

        .hm-profil-page .hm-help {
            margin: 0;
            font-size: 13px;
            line-height: 1.55;
            color: #475569;
        }

        .hm-profil-page label.hm-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .hm-profil-page textarea#profileVision {
            width: 100%;
            min-height: 120px;
            box-sizing: border-box;
            padding: 12px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.6;
            color: #0f172a;
            resize: vertical;
        }

        .hm-profil-page textarea#profileVision:focus {
            outline: none;
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .hm-profil-page .hm-count-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
            color: #64748b;
        }

        .hm-profil-page .hm-count-row b {
            color: #1d4ed8;
        }

        .hm-profil-page .hm-vision-preview {
            margin: 0;
            padding: 14px 16px;
            border-left: 3px solid #2563eb;
            border-radius: 10px;
            background: #f8fafc;
            font-size: 13.5px;
            font-style: italic;
            line-height: 1.6;
            color: #1e293b;
        }

        .hm-profil-page .hm-vision-preview small {
            display: block;
            margin-bottom: 4px;
            font-style: normal;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #2563eb;
        }

        .hm-profil-page .hm-note-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            font-size: 12.5px;
            line-height: 1.5;
            color: #92400e;
        }

        .hm-profil-page .hm-note-box span:first-child {
            font-weight: 700;
            flex-shrink: 0;
        }

        .hm-profil-page button.hm-btn-add-misi {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 34px;
            padding: 0 12px;
            border: 1px solid #93c5fd !important;
            border-radius: 9px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .hm-profil-page button.hm-btn-add-misi:hover {
            background: #dbeafe !important;
        }

        .hm-profil-page ol.hm-mission-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .hm-profil-page ol.hm-mission-list li.hm-mission-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
        }

        .hm-profil-page .hm-mission-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #e2e8f0;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .hm-profil-page ol.hm-mission-list input[type="text"] {
            flex: 1;
            min-width: 0;
            height: 36px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            box-sizing: border-box;
        }

        .hm-profil-page ol.hm-mission-list input[type="text"]:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .hm-profil-page .hm-mission-controls {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex-shrink: 0;
        }

        .hm-profil-page .hm-mission-controls button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            padding: 0;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px;
            background: #ffffff !important;
            color: #475569 !important;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .hm-profil-page .hm-mission-controls button:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        .hm-profil-page .hm-mission-controls button.hm-btn-remove-misi:hover {
            background: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #dc2626 !important;
        }

        .hm-profil-page .hm-actions-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .hm-profil-page a.hm-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 14px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .hm-profil-page a.hm-btn-cancel:hover {
            background: #f8fafc;
        }

        .hm-profil-page button.hm-btn-draft {
            min-height: 38px;
            padding: 0 15px;
            border: 1px solid #93c5fd !important;
            border-radius: 10px;
            background: #eff6ff !important;
            color: #1d4ed8 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-profil-page button.hm-btn-draft:hover {
            background: #dbeafe !important;
        }

        .hm-profil-page button.hm-btn-publish {
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #1d4ed8 !important;
            border-radius: 10px;
            background: #2563eb !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .hm-profil-page button.hm-btn-publish:hover {
            background: #1d4ed8 !important;
        }

        @media (max-width: 960px) {
            .hm-profil-page .hm-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="hm-profil-page" data-profile-editor>
        <header class="hm-heading">
            <div>
                <h1>Kelola Profil &amp; Visi Misi</h1>
                <p>Atur narasi visi dan butir-butir misi madrasah yang disajikan pada portal publik kepada masyarakat.</p>
            </div>
        </header>

        @if (session('status'))
            <div role="status" class="hm-alert-success">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="hm-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" data-humas-form="profil" data-profile-form>
            @csrf
            @method('PUT')

            <div class="hm-grid">
                <section class="hm-card humas-vision-card">
                    <header class="hm-card-header">
                        <div class="hm-card-title-wrap">
                            <span class="hm-icon-badge" aria-hidden="true">&#9825;</span>
                            <div>
                                <strong>Visi Madrasah</strong>
                                <small>Arah tujuan fundamental institusi</small>
                            </div>
                        </div>
                    </header>

                    <p class="hm-help">Teks visi akan disorot pada kartu utama bagian profil landing page publik dengan
                        tipografi display.</p>

                    <label for="profileVision" class="hm-label">Teks Utama Visi</label>
                    <textarea id="profileVision" name="visi" maxlength="200" placeholder="Tuliskan visi madrasah...">{{ old('visi', $profil->visi ?? '') }}</textarea>

                    <div class="hm-count-row">
                        <span>Format: Teks lugas, inspiratif, 1&ndash;2 kalimat</span>
                        <span><b data-vision-count>{{ mb_strlen((string) old('visi', $profil->visi ?? '')) }}</b> / 200
                            karakter</span>
                    </div>

                    @php $visiAwal = trim((string) old('visi', $profil->visi ?? '')); @endphp
                    <blockquote class="hm-vision-preview" data-vision-preview
                        @if ($visiAwal === '') hidden @endif>
                        <small>Pratinjau Tampilan Visi</small>
                        <span data-vision-preview-text>{{ $visiAwal }}</span>
                    </blockquote>

                    <div class="hm-note-box">
                        <span aria-hidden="true">&#9432;</span>
                        <span>Perubahan visi memerlukan sinkronisasi kurikulum madrasah. Pastikan komite madrasah telah
                            menyetujui versi pembaruan.</span>
                    </div>
                </section>

                <section class="hm-card humas-mission-card">
                    <header class="hm-card-header">
                        <div class="hm-card-title-wrap">
                            <span class="hm-icon-badge" aria-hidden="true">&#9779;</span>
                            <div>
                                <strong>Daftar Misi Sekolah</strong>
                                <small>Langkah aksi nyata pencapaian visi</small>
                            </div>
                        </div>
                        <button type="button" class="hm-btn-add-misi" data-mission-add>+ Tambah Butir Misi</button>
                    </header>

                    <p class="hm-help">Susun urutan butir misi madrasah menggunakan tombol panah naik/turun di sebelah kanan
                        setiap butir.</p>

                    <ol class="hm-mission-list" data-mission-list>
                        @forelse ($misiLama as $idx => $teksMisi)
                            <li class="hm-mission-item">
                                <span class="hm-mission-num">{{ $idx + 1 }}</span>
                                <input type="text" name="misi[]" value="{{ $teksMisi }}"
                                    placeholder="Butir misi ke-{{ $idx + 1 }}">
                                <div class="hm-mission-controls">
                                    <button type="button" data-mission-up title="Geser ke atas"
                                        aria-label="Geser ke atas">&uarr;</button>
                                    <button type="button" data-mission-down title="Geser ke bawah"
                                        aria-label="Geser ke bawah">&darr;</button>
                                    <button type="button" class="hm-btn-remove-misi" data-mission-remove
                                        title="Hapus butir" aria-label="Hapus butir">&times;</button>
                                </div>
                            </li>
                        @empty
                            <li class="hm-mission-item">
                                <span class="hm-mission-num">1</span>
                                <input type="text" name="misi[]" value="" placeholder="Butir misi ke-1">
                                <div class="hm-mission-controls">
                                    <button type="button" data-mission-up title="Geser ke atas"
                                        aria-label="Geser ke atas">&uarr;</button>
                                    <button type="button" data-mission-down title="Geser ke bawah"
                                        aria-label="Geser ke bawah">&darr;</button>
                                    <button type="button" class="hm-btn-remove-misi" data-mission-remove
                                        title="Hapus butir" aria-label="Hapus butir">&times;</button>
                                </div>
                            </li>
                        @endforelse
                    </ol>
                </section>
            </div>

            <footer class="hm-actions-bar">
                <button type="submit" name="status" value="draft" class="hm-btn-draft" data-profile-save="Draft">Simpan
                    Draft</button>
                <button type="submit" name="status" value="terbit" class="hm-btn-publish"
                    data-profile-save="Published">Publikasikan ke Landing Page</button>
            </footer>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const visionInput = document.getElementById('profileVision');
            const visionCount = document.querySelector('[data-vision-count]');
            const visionPreview = document.querySelector('[data-vision-preview]');
            const visionPreviewText = document.querySelector('[data-vision-preview-text]');
            const missionList = document.querySelector('[data-mission-list]');
            const addMissionBtn = document.querySelector('[data-mission-add]');

            if (visionInput) {
                visionInput.addEventListener('input', function() {
                    const val = this.value;
                    if (visionCount) {
                        visionCount.textContent = String(val.length);
                    }
                    if (visionPreview && visionPreviewText) {
                        const trimmed = val.trim();
                        visionPreviewText.textContent = trimmed;
                        visionPreview.hidden = trimmed === '';
                    }
                });
            }

            function refreshMissionNumbers() {
                if (!missionList) return;
                const items = Array.from(missionList.querySelectorAll('.hm-mission-item'));
                items.forEach(function(li, index) {
                    const numBadge = li.querySelector('.hm-mission-num');
                    const input = li.querySelector('input[name="misi[]"]');
                    if (numBadge) numBadge.textContent = String(index + 1);
                    if (input) input.placeholder = 'Butir misi ke-' + (index + 1);
                });
            }

            function createMissionItem(value) {
                const li = document.createElement('li');
                li.className = 'hm-mission-item';
                li.innerHTML =
                    '<span class="hm-mission-num">1</span>' +
                    '<input type="text" name="misi[]" value="" placeholder="Butir misi">' +
                    '<div class="hm-mission-controls">' +
                    '<button type="button" data-mission-up title="Geser ke atas" aria-label="Geser ke atas">&uarr;</button>' +
                    '<button type="button" data-mission-down title="Geser ke bawah" aria-label="Geser ke bawah">&darr;</button>' +
                    '<button type="button" class="hm-btn-remove-misi" data-mission-remove title="Hapus butir" aria-label="Hapus butir">&times;</button>' +
                    '</div>';
                const input = li.querySelector('input');
                if (input) input.value = value || '';
                return li;
            }

            if (addMissionBtn && missionList) {
                addMissionBtn.addEventListener('click', function() {
                    const item = createMissionItem('');
                    missionList.appendChild(item);
                    refreshMissionNumbers();
                    const input = item.querySelector('input');
                    if (input) input.focus();
                });
            }

            if (missionList) {
                missionList.addEventListener('click', function(e) {
                    const target = e.target;
                    if (!(target instanceof HTMLElement)) return;
                    const item = target.closest('.hm-mission-item');
                    if (!item) return;

                    if (target.matches('[data-mission-up]') && item.previousElementSibling) {
                        missionList.insertBefore(item, item.previousElementSibling);
                        refreshMissionNumbers();
                    } else if (target.matches('[data-mission-down]') && item.nextElementSibling) {
                        missionList.insertBefore(item.nextElementSibling, item);
                        refreshMissionNumbers();
                    } else if (target.matches('[data-mission-remove]')) {
                        const input = item.querySelector('input[name="misi[]"]');
                        const nilaiTeks = input ? input.value.trim() : '';
                        const items = Array.from(missionList.querySelectorAll('.hm-mission-item'));
                        const nomorUrut = items.indexOf(item) + 1;

                        if (nilaiTeks !== '') {
                            const pesanKonfirmasi =
                                'Yakin ingin menghapus butir misi ke-' +
                                nomorUrut +
                                ' ("' +
                                nilaiTeks +
                                '")?';
                            if (!confirm(pesanKonfirmasi)) {
                                return;
                            }
                        }

                        if (items.length <= 1) {
                            if (input) {
                                input.value = '';
                                input.focus();
                            }
                        } else {
                            item.remove();
                            refreshMissionNumbers();
                        }
                    }
                });
            }
        });
    </script>
@endsection

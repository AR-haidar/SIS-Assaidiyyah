@extends('siswa.layout')
@section('title', 'Dashboard Siswa')

@section('content')
    @php
        $siswa = $siswa ?? null;
        $namaLengkap = $siswa->nama_lengkap ?? (auth()->user()?->nama_lengkap ?? (auth()->user()?->nama ?? 'Siswa'));
        $nis = $siswa->nis ?? null;
        $nisn = $siswa->nisn ?? '-';
        $nisNisnLabel = $nis ? "{$nis} / {$nisn}" : $nisn;

        $rombelAktif = $siswa?->keanggotaanRombel?->first()?->rombel;
        $kelasNama = $kelasNama ?? ($rombelAktif->nama ?? 'Kelas -');
        $waliKelasNama = $waliKelasNama ?? ($rombelAktif?->waliKelas?->nama_lengkap ?? '—');
        $tahunAjaranLabel =
            $tahunAjaranLabel ?? ($rombelAktif?->tahunAjaran?->kode ?? ($rombelAktif?->tahunAjaran?->nama ?? '—'));
        $statusAkademik =
            $statusAkademik ?? ($siswa?->statusKesiswaan?->label ?? ($siswa?->statusKesiswaan?->nama ?? 'Siswa Aktif'));
        $pasfotoUrl = $pasfotoUrl ?? ($siswa->pasfoto_url ?? null);

        $ringkasanPresensi = $ringkasanPresensi ?? [];
        $hadirCount = $ringkasanPresensi['hadir'] ?? '—';
        $izinCount = $ringkasanPresensi['izin'] ?? '—';
        $sakitCount = $ringkasanPresensi['sakit'] ?? '—';
        $alpaCount = $ringkasanPresensi['alpa'] ?? '—';
        $hariEfektif = $ringkasanPresensi['hari_efektif'] ?? '—';
        $persenHadir = $ringkasanPresensi['persentase'] ?? null;
        $progressWidth = min(100, max(0, (float) ($persenHadir ?? 0)));

        $ringkasanTagihan = $ringkasanTagihan ?? [];
        $jumlahTagihanBelumLunas = (int) ($ringkasanTagihan['jumlah_belum_lunas'] ?? 0);
        $statusTagihan = $ringkasanTagihan['status_tagihan'] ?? '—';
        $nominalTagihan = isset($ringkasanTagihan['nominal'])
            ? 'Rp ' . number_format((float) $ringkasanTagihan['nominal'], 0, ',', '.')
            : 'Rp —';
        $jatuhTempo = $ringkasanTagihan['jatuh_tempo'] ?? '—';
        $kodePembayaran = $ringkasanTagihan['kode_pembayaran'] ?? $nisn;

        $daftarPengumuman = $daftarPengumuman ?? collect();

        $dashboardUrl = \Illuminate\Support\Facades\Route::has('siswa.dashboard')
            ? route('siswa.dashboard')
            : url('/siswa/dashboard');
        $profilUrl = \Illuminate\Support\Facades\Route::has('siswa.profil.show')
            ? route('siswa.profil.show')
            : url('/siswa/data-diri');
        $absensiUrl = \Illuminate\Support\Facades\Route::has('siswa.absensi.index')
            ? route('siswa.absensi.index')
            : url('/siswa/absensi');
        $tagihanUrl = \Illuminate\Support\Facades\Route::has('siswa.tagihan.index')
            ? route('siswa.tagihan.index')
            : url('/siswa/tagihan-spp');
    @endphp

    <style>
        .siswa-dash,
        .siswa-dash *,
        .siswa-dash *::before,
        .siswa-dash *::after {
            box-sizing: border-box;
        }

        .siswa-dash {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            font-size: 14px;
            line-height: 1.55;
            color: #263b53;
        }

        .siswa-dash .siswa-dash-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px 16px;
            width: 100%;
            min-width: 0;
        }

        .siswa-dash .siswa-dash-title {
            min-width: 0;
            flex: 1 1 280px;
        }

        .siswa-dash .siswa-dash-heading h1 {
            margin: 0;
            font-size: clamp(22px, 2.2vw, 26px);
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -.35px;
            color: #173b66;
        }

        .siswa-dash .siswa-dash-heading p {
            margin: 5px 0 0;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.5;
            color: #60758d;
        }

        .siswa-dash .siswa-dash-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            max-width: 100%;
            margin-inline-start: auto;
        }

        .siswa-dash .siswa-dash-actions .siswa-status-pill {
            min-width: 0;
            flex: 0 1 auto;
        }

        .siswa-dash .siswa-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            max-width: 100%;
            min-height: 38px;
            padding: 7px 14px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background: #ffffff;
            color: #263b53;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.3;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
        }

        .siswa-dash .siswa-status-pill span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .siswa-dash .siswa-refresh-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            border: 1px solid #cbd8e7;
            border-radius: 8px;
            background: #ffffff;
            color: #206bc7;
            text-decoration: none;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .siswa-dash .siswa-refresh-btn:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #173b66;
        }

        .siswa-dash .siswa-mobile-nav {
            display: none;
        }

        .siswa-dash .siswa-dash-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            width: 100%;
        }

        .siswa-dash .siswa-stat-card {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 14px;
            min-width: 0;
            padding: 16px 18px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            text-align: left;
        }

        .siswa-dash .siswa-stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 8px;
            background: #ecfdf5;
            color: #059669;
            flex-shrink: 0;
        }

        .siswa-dash .siswa-stat-icon.is-blue {
            background: #eaf2ff;
            color: #206bc7;
        }

        .siswa-dash .siswa-stat-icon.is-amber {
            background: #fffbeb;
            color: #d97706;
        }

        .siswa-dash .siswa-stat-icon.is-rose {
            background: #fef2f2;
            color: #dc2626;
        }

        .siswa-dash .siswa-stat-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
            min-width: 0;
        }

        .siswa-dash .siswa-stat-meta span {
            font-size: 13px;
            font-weight: 600;
            line-height: 1.35;
            color: #60758d;
        }

        .siswa-dash .siswa-stat-meta strong {
            font-size: 23px;
            font-weight: 700;
            line-height: 1.15;
            color: #173b66;
            overflow-wrap: anywhere;
        }

        .siswa-dash .siswa-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 1px 2px rgb(15 23 42 / 4%);
            overflow: hidden;
        }

        .siswa-dash .siswa-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px 14px;
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #dce5ef;
        }

        .siswa-dash .siswa-card-head>div {
            min-width: 0;
            flex: 1 1 200px;
        }

        .siswa-dash .siswa-card > .siswa-card-head h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            color: #173b66;
        }

        .siswa-dash .siswa-card-head p {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.45;
            color: #60758d;
        }

        .siswa-dash .siswa-card-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            flex-shrink: 0;
            min-height: 36px;
            padding: 0 14px;
            border: 1px solid #cbd8e7;
            border-radius: 8px;
            background: #ffffff;
            color: #206bc7;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .siswa-dash .siswa-card-link:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #173b66;
        }

        .siswa-dash .siswa-card-body {
            padding: 20px;
            min-width: 0;
        }

        .siswa-dash .siswa-identity-wrap {
            display: grid;
            grid-template-columns: 132px minmax(0, 1fr);
            gap: 22px;
            align-items: start;
        }

        .siswa-dash .siswa-photo-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .siswa-dash .siswa-photo-frame {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 112px;
            height: 144px;
            border: 1px dashed #cbd8e7;
            border-radius: 10px;
            background: #f8fafc;
            color: #60758d;
            overflow: hidden;
        }

        .siswa-dash .siswa-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .siswa-dash .siswa-photo-frame span {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.04em;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .siswa-dash .siswa-photo-meta {
            font-size: 12.5px;
            font-weight: 500;
            line-height: 1.3;
            color: #60758d;
        }

        .siswa-dash .siswa-identity-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            min-width: 0;
        }

        .siswa-dash .siswa-info-tile {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
            padding: 13px 15px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background: #f8fafc;
        }

        .siswa-dash .siswa-info-tile span {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.35;
            color: #60758d;
        }

        .siswa-dash .siswa-info-tile strong {
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.4;
            color: #173b66;
            overflow-wrap: anywhere;
        }

        .siswa-dash .siswa-two-col {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            align-items: stretch;
            width: 100%;
        }

        .siswa-dash .siswa-progress-panel {
            padding: 16px 18px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f8fafc;
        }

        .siswa-dash .siswa-progress-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35;
            color: #173b66;
        }

        .siswa-dash .siswa-progress-percent {
            flex-shrink: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            color: #059669;
        }

        .siswa-dash .siswa-progress-track {
            width: 100%;
            height: 10px;
            border-radius: 999px;
            background: #dce5ef;
            overflow: hidden;
        }

        .siswa-dash .siswa-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: #059669;
            transition: width 0.25s ease;
        }

        .siswa-dash .siswa-progress-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            color: #60758d;
        }

        .siswa-dash .siswa-card-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding: 13px 20px;
            background: #f8fafc;
            border-top: 1px solid #dce5ef;
            font-size: 13px;
            font-weight: 400;
            line-height: 1.4;
            color: #60758d;
        }

        .siswa-dash .siswa-bill-alert {
            margin-bottom: 14px;
            padding: 12px 15px;
            border: 1px solid #fde68a;
            border-radius: 9px;
            background: #fffbeb;
            color: #92400e;
            font-size: 13.5px;
            font-weight: 500;
            line-height: 1.45;
        }

        .siswa-dash .siswa-bill-alert a {
            color: #b45309;
            font-weight: 700;
            text-decoration: underline;
        }

        .siswa-dash .siswa-spp-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .siswa-dash .siswa-spp-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
            padding: 13px 15px;
            border: 1px solid #dce5ef;
            border-radius: 8px;
            background: #f8fafc;
        }

        .siswa-dash .siswa-spp-item span {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.35;
            color: #60758d;
        }

        .siswa-dash .siswa-spp-item strong {
            font-size: 14.5px;
            font-weight: 700;
            line-height: 1.4;
            color: #173b66;
            overflow-wrap: anywhere;
        }

        .siswa-dash .siswa-spp-item strong.is-amount {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.25;
            color: #206bc7;
        }

        .siswa-dash .siswa-spp-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .siswa-dash .siswa-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #206bc7;
            border-radius: 8px;
            background: #206bc7;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .siswa-dash .siswa-btn-primary:hover {
            background: #1956a3;
            border-color: #1956a3;
        }

        .siswa-dash .siswa-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 38px;
            padding: 0 16px;
            border: 1px solid #cbd8e7;
            border-radius: 8px;
            background: #ffffff;
            color: #206bc7;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .siswa-dash .siswa-btn-secondary:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #173b66;
        }

        .siswa-dash .siswa-announcement-section .siswa-card-body {
            font-size: 14px;
        }

        .siswa-dash .siswa-announcement-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .siswa-dash .siswa-announcement-item {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
            padding: 15px 17px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #f8fafc;
        }

        .siswa-dash .siswa-announcement-item small {
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.4;
            color: #60758d;
        }

        .siswa-dash .siswa-announcement-item h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            color: #173b66;
            overflow-wrap: anywhere;
        }

        .siswa-dash .siswa-announcement-item p {
            margin: 0;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.6;
            color: #263b53;
            overflow-wrap: anywhere;
        }

        .siswa-dash .siswa-announcement-detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            align-self: flex-start;
            min-height: 32px;
            margin-top: 4px;
            padding: 0 12px;
            border: 1px solid #c8dcf7;
            border-radius: 7px;
            background: #f4f9ff;
            color: #206bc7;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.25;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
        }

        .siswa-dash .siswa-announcement-detail-btn:hover {
            background: #206bc7;
            border-color: #206bc7;
            color: #ffffff;
        }

        .siswa-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.5);
        }

        .siswa-modal-backdrop.is-open {
            display: flex;
        }

        .siswa-modal-card {
            width: 100%;
            max-width: 560px;
            border: 1px solid #dce5ef;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.18);
            overflow: hidden;
        }

        .siswa-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #dce5ef;
        }

        .siswa-modal-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #173b66;
        }

        .siswa-modal-head p {
            margin: 4px 0 0;
            font-size: 12.5px;
            color: #60758d;
        }

        .siswa-modal-close {
            min-height: 32px;
            padding: 0 12px;
            border: 1px solid #cbd8e7;
            border-radius: 7px;
            background: #ffffff;
            color: #206bc7;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
        }

        .siswa-modal-close:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #173b66;
        }

        .siswa-modal-body {
            padding: 18px 20px;
            max-height: 65vh;
            overflow-y: auto;
            font-size: 14px;
            line-height: 1.65;
            color: #263b53;
            white-space: pre-line;
        }

        .siswa-modal-extra {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 14px 20px 18px;
            border-top: 1px solid #dce5ef;
            background: #f8fafc;
            font-size: 13px;
            color: #263b53;
        }

        .siswa-modal-extra[hidden] {
            display: none;
        }

        .siswa-modal-extra-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .siswa-modal-extra-field {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .siswa-modal-extra-field span {
            font-size: 11.5px;
            font-weight: 700;
            color: #60758d;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .siswa-modal-extra-field strong {
            font-size: 13.5px;
            font-weight: 600;
            color: #173b66;
        }

        .siswa-modal-attachments {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 2px;
        }

        .siswa-modal-attachment-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 32px;
            padding: 0 11px;
            border: 1px solid #cbd8e7;
            border-radius: 7px;
            background: #ffffff;
            color: #206bc7;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .siswa-modal-attachment-link:hover {
            background: #edf4fc;
            border-color: #9eb8d5;
            color: #173b66;
        }

        .siswa-dash .siswa-empty-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 10px;
            padding: 26px 16px;
        }

        .siswa-dash .siswa-empty-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: #eaf2ff;
            color: #206bc7;
        }

        .siswa-dash .siswa-empty-box h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.35;
            color: #173b66;
        }

        .siswa-dash .siswa-empty-box p {
            margin: 0;
            max-width: 500px;
            font-size: 14px;
            font-weight: 400;
            line-height: 1.6;
            color: #60758d;
        }

        .siswa-dash .siswa-empty-box small {
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
            color: #60758d;
        }

        @media (min-width: 1440px) {
            .siswa-dash {
                gap: 22px;
            }

            .siswa-dash .siswa-dash-stats,
            .siswa-dash .siswa-two-col {
                gap: 20px;
            }
        }

        @media (max-width: 1199px) {
            .siswa-dash .siswa-dash-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .siswa-dash .siswa-identity-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (width < 900px), (1024px <= width < 1200px) {
            .siswa-dash .siswa-two-col {
                grid-template-columns: 1fr;
            }

            .siswa-dash .siswa-identity-wrap {
                grid-template-columns: 116px minmax(0, 1fr);
                gap: 16px;
            }

            .siswa-dash .siswa-photo-frame {
                width: 98px;
                height: 128px;
            }
        }

        @media (max-width: 768px) {
            .siswa-dash .siswa-mobile-nav {
                display: flex;
                align-items: center;
                gap: 6px;
                flex-wrap: wrap;
                padding: 6px;
                border: 1px solid #dce5ef;
                border-radius: 10px;
                background: #f8fafc;
            }

            .siswa-dash .siswa-mobile-nav .siswa-mobile-nav-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex: 0 0 auto;
                min-height: 40px;
                padding: 6px 12px;
                border: 1px solid transparent !important;
                border-radius: 8px !important;
                background-color: transparent !important;
                color: #526a84 !important;
                font-size: 13px;
                font-weight: 600;
                line-height: 1.25;
                white-space: nowrap;
                box-shadow: none !important;
                cursor: pointer;
                transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
            }

            .siswa-dash .siswa-mobile-nav .siswa-mobile-nav-btn:hover {
                background-color: #edf4fc !important;
                color: #206bc7 !important;
            }

            .siswa-dash .siswa-mobile-nav .siswa-mobile-nav-btn.is-active {
                background-color: #206bc7 !important;
                border-color: #206bc7 !important;
                color: #ffffff !important;
                font-weight: 600;
                box-shadow: none !important;
            }
        }

        @media (max-width: 640px) {
            .siswa-dash {
                gap: 16px;
            }

            .siswa-dash .siswa-dash-heading h1 {
                font-size: 22px;
            }

            .siswa-dash .siswa-stat-meta strong {
                font-size: 21px;
            }

            .siswa-dash .siswa-mobile-nav .siswa-mobile-nav-btn {
                flex: 1 1 calc((100% - 12px) / 3);
                padding-inline: 8px;
            }

            .siswa-dash .siswa-dash-actions {
                width: 100%;
            }

            .siswa-dash .siswa-refresh-btn {
                width: 44px;
                height: 44px;
            }

            .siswa-dash .siswa-dash-actions .siswa-status-pill {
                min-height: 44px;
            }

            .siswa-dash .siswa-identity-grid,
            .siswa-dash .siswa-spp-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .siswa-dash .siswa-identity-wrap {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .siswa-dash .siswa-card-head,
            .siswa-dash .siswa-card-body,
            .siswa-dash .siswa-card-foot {
                padding-left: 16px;
                padding-right: 16px;
            }

            .siswa-dash .siswa-card-head .siswa-card-link {
                width: 100%;
            }

            .siswa-dash .siswa-spp-actions .siswa-btn-primary,
            .siswa-dash .siswa-spp-actions .siswa-btn-secondary {
                flex: 1 1 100%;
            }

            .siswa-dash .siswa-announcement-item h4 {
                font-size: 15.5px;
            }

            .siswa-dash .siswa-announcement-item p {
                font-size: 14.5px;
            }
        }

        @media (max-width: 460px) {
            .siswa-dash .siswa-dash-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .siswa-dash .siswa-stat-card {
                padding: 14px;
                gap: 12px;
            }

            .siswa-dash .siswa-stat-icon {
                width: 40px;
                height: 40px;
            }

            .siswa-dash .siswa-stat-meta strong {
                font-size: 19px;
            }

            .siswa-dash .siswa-status-pill span {
                white-space: normal;
            }
        }
    </style>

    <section class="siswa-dash" data-siswa-dashboard>
        <header class="siswa-dash-heading">
            <div class="siswa-dash-title">
                <h1>Dashboard Siswa</h1>
                <p>Informasi akademik, presensi harian, dan administrasi kewajiban siswa{{ $semesterLabel ? ' • '.$semesterLabel : '' }}</p>
            </div>
            <div class="siswa-dash-actions">
                <span class="siswa-status-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <circle cx="12" cy="11" r="2" />
                        <path d="M8.5 15a4 4 0 0 1 7 0" />
                    </svg>
                    <span>Kartu Identitas Digital &bull; {{ $statusAkademik }}</span>
                </span>
                <a href="{{ $dashboardUrl }}" class="siswa-refresh-btn" title="Segarkan Data"
                    aria-label="Segarkan data dashboard">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                        <path d="M21 3v5h-5" />
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                        <path d="M8 16H3v5" />
                    </svg>
                </a>
            </div>
        </header>

        <nav class="siswa-mobile-nav" aria-label="Pilih bagian dashboard">
            <button type="button" class="siswa-mobile-nav-btn is-active" data-section-btn="all">Semua</button>
            <button type="button" class="siswa-mobile-nav-btn" data-section-btn="identitas">Identitas</button>
            <button type="button" class="siswa-mobile-nav-btn" data-section-btn="presensi">Presensi</button>
            <button type="button" class="siswa-mobile-nav-btn" data-section-btn="tagihan">Tagihan</button>
            <button type="button" class="siswa-mobile-nav-btn" data-section-btn="pengumuman">Pengumuman</button>
        </nav>

        <div data-section-panel="presensi">
            <section class="siswa-dash-stats" aria-label="Ringkasan presensi semester berjalan">
                <div class="siswa-stat-card">
                    <span class="siswa-stat-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>
                    <div class="siswa-stat-meta">
                        <span>Hadir</span>
                        <strong>{{ is_numeric($hadirCount) ? $hadirCount . ' Hari' : $hadirCount }}</strong>
                    </div>
                </div>

                <div class="siswa-stat-card">
                    <span class="siswa-stat-icon is-blue" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </span>
                    <div class="siswa-stat-meta">
                        <span>Izin</span>
                        <strong>{{ is_numeric($izinCount) ? $izinCount . ' Hari' : $izinCount }}</strong>
                    </div>
                </div>

                <div class="siswa-stat-card">
                    <span class="siswa-stat-icon is-amber" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                    </span>
                    <div class="siswa-stat-meta">
                        <span>Sakit</span>
                        <strong>{{ is_numeric($sakitCount) ? $sakitCount . ' Hari' : $sakitCount }}</strong>
                    </div>
                </div>

                <div class="siswa-stat-card">
                    <span class="siswa-stat-icon is-rose" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="15" y1="9" x2="9" y2="15" />
                            <line x1="9" y1="9" x2="15" y2="15" />
                        </svg>
                    </span>
                    <div class="siswa-stat-meta">
                        <span>Tanpa Keterangan (Alpa)</span>
                        <strong>{{ is_numeric($alpaCount) ? $alpaCount . ' Hari' : $alpaCount }}</strong>
                    </div>
                </div>
            </section>
        </div>

        <section class="siswa-card" data-section-panel="identitas" aria-labelledby="siswaIdentityTitle">
            <header class="siswa-card-head">
                <div>
                    <h2 id="siswaIdentityTitle">Identitas Siswa</h2>
                    <p>Data primer terdaftar pada database pokok madrasah</p>
                </div>
                <a href="{{ $profilUrl }}" class="siswa-card-link">Lihat Data Diri</a>
            </header>

            <div class="siswa-card-body">
                <div class="siswa-identity-wrap">
                    <div class="siswa-photo-box">
                        <div class="siswa-photo-frame">
                            @if (!empty($pasfotoUrl))
                                <img src="{{ $pasfotoUrl }}" alt="Pasfoto {{ $namaLengkap }}">
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                                </svg>
                                <span>PASFOTO</span>
                            @endif
                        </div>
                        <span class="siswa-photo-meta">Format 3&times;4</span>
                    </div>

                    <div class="siswa-identity-grid">
                        <div class="siswa-info-tile">
                            <span>Nama Lengkap</span>
                            <strong>{{ $namaLengkap }}</strong>
                        </div>
                        <div class="siswa-info-tile">
                            <span>NIS / NISN</span>
                            <strong>{{ $nisNisnLabel }}</strong>
                        </div>
                        <div class="siswa-info-tile">
                            <span>Kelas &amp; Rombel</span>
                            <strong>{{ $kelasNama }}</strong>
                        </div>
                        <div class="siswa-info-tile">
                            <span>Wali Kelas</span>
                            <strong>{{ $waliKelasNama }}</strong>
                        </div>
                        <div class="siswa-info-tile">
                            <span>Tahun Ajaran</span>
                            <strong>{{ $tahunAjaranLabel }}</strong>
                        </div>
                        <div class="siswa-info-tile">
                            <span>Status Akademik</span>
                            <strong>{{ $statusAkademik }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="siswa-two-col">
            <section class="siswa-card" data-section-panel="presensi" aria-labelledby="siswaAttendanceTitle">
                <header class="siswa-card-head">
                    <div>
                        <h2 id="siswaAttendanceTitle">Ringkasan Presensi</h2>
                        <p>Semester Berjalan (Aktif)</p>
                    </div>
                    <a href="{{ $absensiUrl }}" class="siswa-card-link">Rincian Harian</a>
                </header>

                <div class="siswa-card-body">
                    <div class="siswa-progress-panel">
                        <div class="siswa-progress-top">
                            <span>Tingkat Kehadiran Kumulatif</span>
                            <span class="siswa-progress-percent">
                                {{ $persenHadir !== null ? number_format((float) $persenHadir, 1) . '%' : '—%' }}
                            </span>
                        </div>
                        <div class="siswa-progress-track">
                            <div class="siswa-progress-fill" style="width: {{ $progressWidth }}%;"></div>
                        </div>
                        <div class="siswa-progress-foot">
                            <span>Target madrasah: min. 85%</span>
                            <span>Total: {{ $hariEfektif }} Hari Efektif</span>
                        </div>
                    </div>
                </div>

                <footer class="siswa-card-foot">
                    <span>Data presensi diperbarui setiap jam operasional berakhir</span>
                    <a href="{{ $absensiUrl }}" class="siswa-card-link">Lihat Rincian Harian</a>
                </footer>
            </section>

            <section class="siswa-card" data-section-panel="tagihan" aria-labelledby="siswaBillingTitle">
                <header class="siswa-card-head">
                    <div>
                        <h2 id="siswaBillingTitle">Status Tagihan Infaq &amp; Lainnya</h2>
                        <p>Administrasi pembayaran kewajiban siswa</p>
                    </div>
                    <a href="{{ $tagihanUrl }}" class="siswa-card-link">Semua Tagihan</a>
                </header>

                <div class="siswa-card-body">
                    <div class="siswa-bill-alert" @if ($jumlahTagihanBelumLunas === 0) hidden @endif>
                        Ada {{ $jumlahTagihanBelumLunas }} tagihan yang belum lunas.
                        <a href="{{ $tagihanUrl }}">Lihat detail tagihan</a>
                    </div>

                    <div class="siswa-spp-grid">
                        <div class="siswa-spp-item">
                            <span>Status Tagihan</span>
                            <strong>{{ $statusTagihan }}</strong>
                        </div>
                        <div class="siswa-spp-item">
                            <span>Batas Waktu Jatuh Tempo</span>
                            <strong>{{ $jatuhTempo }}</strong>
                        </div>
                        <div class="siswa-spp-item">
                            <span>Nominal Tagihan</span>
                            <strong class="is-amount">{{ $nominalTagihan }}</strong>
                        </div>
                        <div class="siswa-spp-item">
                            <span>Kode Pembayaran Siswa</span>
                            <strong>{{ $kodePembayaran }}</strong>
                        </div>
                    </div>

                    <div class="siswa-spp-actions">
                        <a href="{{ $tagihanUrl }}" class="siswa-btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                            <span>Rincian Tagihan</span>
                        </a>
                        <a href="{{ route('siswa.tagihan.index', ['status' => 'disetujui']) }}" class="siswa-btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>Riwayat Setoran</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>

        <section class="siswa-card siswa-announcement-section" data-section-panel="pengumuman"
            aria-labelledby="siswaAnnouncementsTitle">
            <header class="siswa-card-head">
                <div>
                    <h2 id="siswaAnnouncementsTitle">Pengumuman Madrasah</h2>
                    <p>Warta resmi terbit untuk siswa</p>
                </div>
                <span class="siswa-status-pill">Papan Informasi</span>
            </header>

            <div class="siswa-card-body">
                @if ($daftarPengumuman->isNotEmpty())
                    <div class="siswa-announcement-list">
                        @foreach ($daftarPengumuman as $item)
                            @php
                                $kategoriLabel = trim(
                                    html_entity_decode(
                                        (string) ($item->kategori?->label ??
                                            ($item->kategori?->nama ?? ($item->kategori_nama ?? 'Informasi Umum'))),
                                        ENT_QUOTES | ENT_HTML5,
                                        'UTF-8',
                                    ),
                                );
                                $tanggalLabel = !empty($item->tanggal_terbit)
                                    ? \Illuminate\Support\Carbon::parse($item->tanggal_terbit)->locale('id')->translatedFormat(
                                        'd M Y',
                                    )
                                    : '-';
                                $judulTeks = trim(
                                    html_entity_decode(
                                        (string) ($item->judul ?? 'Pengumuman'),
                                        ENT_QUOTES | ENT_HTML5,
                                        'UTF-8',
                                    ),
                                );
                                $isiBersih = trim(
                                    html_entity_decode(
                                        strip_tags(
                                            (string) ($item->isi ?? ($item->konten ?? ($item->deskripsi ?? ''))),
                                        ),
                                        ENT_QUOTES | ENT_HTML5,
                                        'UTF-8',
                                    ),
                                );
                                $judulTeks = \App\Support\IstilahTagihan::gunakanInfaq($judulTeks);
                                $isiBersih = \App\Support\IstilahTagihan::gunakanInfaq($isiBersih);
                                $metaTeks = $kategoriLabel . ' • ' . $tanggalLabel;
                                $nomorSuratTeks = trim((string) ($item->nomor_surat ?? ''));
                                $tayangSelesaiTeks = !empty($item->tayang_selesai)
                                    ? \Illuminate\Support\Carbon::parse($item->tayang_selesai)->locale('id')->translatedFormat('d F Y')
                                    : '';
                                $lampiranData = ($item->relationLoaded('lampiran') ? $item->lampiran : collect())
                                    ->filter(fn ($berkas) => $berkas->tersediaDiPenyimpanan())
                                    ->map(fn ($berkas) => [
                                        'nama' => $berkas->nama_asli ?? ($berkas->nama ?? 'Berkas lampiran'),
                                        'url' => route('siswa.pengumuman.lampiran', ['pengumuman' => $item, 'berkas' => $berkas]),
                                    ])
                                    ->values()
                                    ->all();
                            @endphp
                            <article class="siswa-announcement-item">
                                <small>{{ $kategoriLabel }} &bull; {{ $tanggalLabel }}</small>
                                <h4>{{ $judulTeks }}</h4>
                                <p>{{ \Illuminate\Support\Str::limit($isiBersih, 220) }}</p>
                                <button type="button" class="siswa-announcement-detail-btn" data-detail-pengumuman
                                    data-judul="{{ $judulTeks }}" data-meta="{{ $metaTeks }}"
                                    data-isi="{{ $isiBersih !== '' ? $isiBersih : 'Tidak ada rincian isi pengumuman.' }}"
                                    data-nomor-surat="{{ $nomorSuratTeks }}"
                                    data-tayang-selesai="{{ $tayangSelesaiTeks }}"
                                    data-lampiran='@json($lampiranData)'>
                                    Detail
                                </button>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="siswa-empty-box">
                        <span class="siswa-empty-icon" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                        </span>
                        <h4>Belum Ada Pengumuman Diterbitkan</h4>
                        <p>
                            Pengumuman resmi terbit untuk siswa akan ditampilkan di sini. Silakan periksa kembali
                            secara berkala untuk pembaruan informasi.
                        </p>
                        <small>Terakhir diperiksa: {{ now('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }}</small>
                    </div>
                @endif
            </div>
        </section>
    </section>

    <div id="siswaPengumumanModal" class="siswa-modal-backdrop" role="dialog" aria-modal="true"
        aria-labelledby="siswaPengumumanJudul">
        <div class="siswa-modal-card">
            <div class="siswa-modal-head">
                <div>
                    <h3 id="siswaPengumumanJudul"></h3>
                    <p id="siswaPengumumanMeta"></p>
                </div>
                <button type="button" id="siswaPengumumanTutup" class="siswa-modal-close" aria-label="Tutup">
                    Tutup
                </button>
            </div>
            <div id="siswaPengumumanIsi" class="siswa-modal-body"></div>
            <div id="siswaPengumumanExtra" class="siswa-modal-extra" hidden>
                <div id="siswaPengumumanMetaGrid" class="siswa-modal-extra-grid" hidden>
                    <div id="siswaPengumumanNomorWrap" class="siswa-modal-extra-field" hidden>
                        <span>Nomor Surat / Edaran</span>
                        <strong id="siswaPengumumanNomor"></strong>
                    </div>
                    <div id="siswaPengumumanTayangWrap" class="siswa-modal-extra-field" hidden>
                        <span>Tayang Hingga</span>
                        <strong id="siswaPengumumanTayang"></strong>
                    </div>
                </div>
                <div id="siswaPengumumanLampiranWrap" class="siswa-modal-extra-field" hidden>
                    <span>Lampiran Berkas</span>
                    <div id="siswaPengumumanLampiran" class="siswa-modal-attachments"></div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function() {
                const container = document.querySelector('[data-siswa-dashboard]');
                if (container) {
                    const btns = Array.from(container.querySelectorAll('[data-section-btn]'));
                    const panels = Array.from(container.querySelectorAll('[data-section-panel]'));
                    const mobileMq = window.matchMedia('(max-width: 768px)');

                    function applySectionFilter(target) {
                        btns.forEach(function(btn) {
                            btn.classList.toggle('is-active', btn.getAttribute('data-section-btn') === target);
                        });

                        if (!mobileMq.matches || target === 'all') {
                            panels.forEach(function(panel) {
                                panel.style.display = '';
                            });
                            return;
                        }

                        panels.forEach(function(panel) {
                            panel.style.display = panel.getAttribute('data-section-panel') === target ? '' : 'none';
                        });
                    }

                    btns.forEach(function(btn) {
                        btn.addEventListener('click', function() {
                            applySectionFilter(btn.getAttribute('data-section-btn') || 'all');
                        });
                    });

                    if (mobileMq.addEventListener) {
                        mobileMq.addEventListener('change', function() {
                            const activeBtn = btns.find(function(b) {
                                return b.classList.contains('is-active');
                            });
                            applySectionFilter(activeBtn ? activeBtn.getAttribute('data-section-btn') : 'all');
                        });
                    }
                }

                const modal = document.getElementById('siswaPengumumanModal');
                const judulEl = document.getElementById('siswaPengumumanJudul');
                const metaEl = document.getElementById('siswaPengumumanMeta');
                const isiEl = document.getElementById('siswaPengumumanIsi');
                const extraEl = document.getElementById('siswaPengumumanExtra');
                const metaGridEl = document.getElementById('siswaPengumumanMetaGrid');
                const nomorWrapEl = document.getElementById('siswaPengumumanNomorWrap');
                const nomorEl = document.getElementById('siswaPengumumanNomor');
                const tayangWrapEl = document.getElementById('siswaPengumumanTayangWrap');
                const tayangEl = document.getElementById('siswaPengumumanTayang');
                const lampiranWrapEl = document.getElementById('siswaPengumumanLampiranWrap');
                const lampiranEl = document.getElementById('siswaPengumumanLampiran');
                const tutupBtn = document.getElementById('siswaPengumumanTutup');

                if (modal && judulEl && metaEl && isiEl && tutupBtn) {
                    function tutupModal() {
                        modal.classList.remove('is-open');
                    }

                    document.querySelectorAll('[data-detail-pengumuman]').forEach(function(tombol) {
                        tombol.addEventListener('click', function() {
                            judulEl.textContent = tombol.getAttribute('data-judul') || 'Pengumuman';
                            metaEl.textContent = tombol.getAttribute('data-meta') || '';
                            isiEl.textContent = tombol.getAttribute('data-isi') || '';

                            const nomor = (tombol.getAttribute('data-nomor-surat') || '').trim();
                            const tayang = (tombol.getAttribute('data-tayang-selesai') || '').trim();
                            let lampiran = [];
                            try {
                                lampiran = JSON.parse(tombol.getAttribute('data-lampiran') || '[]');
                            } catch (e) {
                                lampiran = [];
                            }

                            if (nomorWrapEl && nomorEl) {
                                nomorEl.textContent = nomor;
                                nomorWrapEl.hidden = nomor === '';
                            }
                            if (tayangWrapEl && tayangEl) {
                                tayangEl.textContent = tayang;
                                tayangWrapEl.hidden = tayang === '';
                            }
                            if (metaGridEl) {
                                metaGridEl.hidden = nomor === '' && tayang === '';
                            }
                            if (lampiranWrapEl && lampiranEl) {
                                lampiranEl.innerHTML = '';
                                if (Array.isArray(lampiran) && lampiran.length > 0) {
                                    lampiran.forEach(function(berkas) {
                                        const link = document.createElement('a');
                                        link.className = 'siswa-modal-attachment-link';
                                        link.href = berkas.url;
                                        link.target = '_blank';
                                        link.rel = 'noopener';
                                        link.textContent = berkas.nama || 'Unduh lampiran';
                                        lampiranEl.appendChild(link);
                                    });
                                    lampiranWrapEl.hidden = false;
                                } else {
                                    lampiranWrapEl.hidden = true;
                                }
                            }
                            if (extraEl) {
                                extraEl.hidden = nomor === '' && tayang === '' && (!Array.isArray(lampiran) || lampiran.length === 0);
                            }

                            modal.classList.add('is-open');
                        });
                    });

                    tutupBtn.addEventListener('click', tutupModal);

                    modal.addEventListener('click', function(event) {
                        if (event.target === modal) {
                            tutupModal();
                        }
                    });

                    document.addEventListener('keydown', function(event) {
                        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                            tutupModal();
                        }
                    });
                }
            })();
        </script>
    @endpush
@endsection

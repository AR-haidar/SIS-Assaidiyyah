@extends('operator.layout')
@section('title', 'Pesan Kontak')
@section('content')
    @php
        $daftarPesan = $daftarPesan ?? collect();
        $cari = $cari ?? (string) request('q', '');
        $isPaginator = $daftarPesan instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
        $urlIndex = \Illuminate\Support\Facades\Route::has('operator.pesan-kontak.index')
            ? route('operator.pesan-kontak.index')
            : url('/operator/pesan-kontak');
    @endphp

    <style>
        .op-contact-page {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .op-contact-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .op-contact-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .op-contact-head p {
            margin: 4px 0 0;
            font-size: 13.5px;
            color: #64748b;
        }

        .op-contact-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .op-contact-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .op-contact-filter input[type="search"] {
            flex: 1;
            min-width: 220px;
            min-height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13.5px;
            color: #0f172a;
            background: #f8fafc;
        }

        .op-contact-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 14px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .op-contact-btn.primary {
            border-color: #2563eb;
            background: #2563eb;
            color: #ffffff;
        }

        .op-contact-btn.danger {
            border-color: #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }

        .op-contact-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .op-contact-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .op-contact-table th,
        .op-contact-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        .op-contact-table th {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background: #f8fafc;
        }

        .op-contact-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .op-contact-alert {
            padding: 12px 16px;
            border-radius: 10px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 13.5px;
        }

        dialog.op-contact-modal {
            max-width: 560px;
            width: calc(100% - 32px);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px 22px;
            background: #ffffff;
            color: #0f172a;
        }

        dialog.op-contact-modal::backdrop {
            background: rgba(15, 23, 42, 0.45);
        }

        .op-contact-modal-body {
            margin: 12px 0 18px;
            white-space: pre-line;
            line-height: 1.55;
            font-size: 13.5px;
            color: #334155;
        }
    </style>

    <section class="op-contact-page">
        <header class="op-contact-head">
            <div>
                <h1>Pesan Kontak Masuk</h1>
                <p>Daftar pesan yang dikirimkan pengunjung atau wali murid melalui form Hubungi Kami di beranda.</p>
            </div>
        </header>

        @if (session('status'))
            <div class="op-contact-alert" role="status">{{ session('status') }}</div>
        @endif

        <div class="op-contact-card">
            <form method="GET" action="{{ $urlIndex }}" class="op-contact-filter">
                <input type="search" name="q" value="{{ $cari }}"
                    placeholder="Cari nama pengirim, kontak/email, atau isi pesan..." aria-label="Cari pesan kontak">
                <button type="submit" class="op-contact-btn primary">Cari</button>
                @if ($cari !== '')
                    <a href="{{ $urlIndex }}" class="op-contact-btn">Reset</a>
                @endif
            </form>
        </div>

        <div class="op-contact-card">
            <div class="op-contact-table-wrap">
                <table class="op-contact-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pengirim</th>
                            <th>Kontak</th>
                            <th>Subjek &amp; Ringkasan Pesan</th>
                            <th>Waktu Kirim</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarPesan as $index => $item)
                            @php
                                $no = $isPaginator ? $daftarPesan->firstItem() + $index : $index + 1;
                                $rawIsi = (string) ($item->isi_pesan ?? '');
                                $subjek = 'Pesan Umum';
                                $isiBersih = $rawIsi;

                                if (preg_match('/^Subjek:\s*(.+?)(?:\r?\n\r?\n|\r?\n)(.*)$/s', $rawIsi, $cocok)) {
                                    $subjek = trim($cocok[1]) !== '' ? trim($cocok[1]) : 'Pesan Umum';
                                    $isiBersih = trim($cocok[2]);
                                }

                                $waktu = $item->dikirim_pada ?? ($item->dibuat_pada ?? ($item->created_at ?? null));
                                $waktuTampil = $waktu
                                    ? \Illuminate\Support\Carbon::parse($waktu)
                                        ->locale('id')
                                        ->translatedFormat('d M Y H:i')
                                    : '-';

                                $urlHapus = \Illuminate\Support\Facades\Route::has('operator.pesan-kontak.destroy')
                                    ? route('operator.pesan-kontak.destroy', $item)
                                    : url('/operator/pesan-kontak/' . $item->id);
                            @endphp
                            <tr>
                                <td>{{ $no }}</td>
                                <td><strong>{{ $item->nama_pengirim ?? '-' }}</strong></td>
                                <td>{{ $item->kontak ?? '-' }}</td>
                                <td>
                                    <div><strong>{{ $subjek }}</strong></div>
                                    <div>{{ \Illuminate\Support\Str::limit($isiBersih, 120) }}</div>
                                </td>
                                <td>{{ $waktuTampil }}</td>
                                <td>
                                    <div class="op-contact-actions">
                                        <button type="button" class="op-contact-btn" data-buka-pesan
                                            data-judul="{{ $subjek }}"
                                            data-meta="Dari: {{ $item->nama_pengirim }} ({{ $item->kontak }}) • {{ $waktuTampil }}"
                                            data-isi="{{ $isiBersih }}">
                                            Baca
                                        </button>
                                        <form method="POST" action="{{ $urlHapus }}"
                                            onsubmit="return confirm('Hapus pesan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="op-contact-btn danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Belum ada pesan kontak yang masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($isPaginator && $daftarPesan->hasPages())
                <div style="margin-top: 14px;">
                    {{ $daftarPesan->links() }}
                </div>
            @endif
        </div>
    </section>

    <dialog id="modalBacaPesan" class="op-contact-modal" aria-labelledby="modalPesanJudul">
        <h2 id="modalPesanJudul" style="margin:0;font-size:18px;"></h2>
        <p id="modalPesanMeta" style="margin:4px 0 0;font-size:12.5px;color:#64748b;"></p>
        <div id="modalPesanIsi" class="op-contact-modal-body"></div>
        <div style="display:flex;justify-content:flex-end;">
            <button type="button" id="tutupModalPesan" class="op-contact-btn primary">Tutup</button>
        </div>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('modalBacaPesan');
            const judulEl = document.getElementById('modalPesanJudul');
            const metaEl = document.getElementById('modalPesanMeta');
            const isiEl = document.getElementById('modalPesanIsi');
            const tutupBtn = document.getElementById('tutupModalPesan');

            document.querySelectorAll('[data-buka-pesan]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    if (!modal) return;
                    if (judulEl) judulEl.textContent = btn.getAttribute('data-judul') ||
                        'Detail Pesan';
                    if (metaEl) metaEl.textContent = btn.getAttribute('data-meta') || '';
                    if (isiEl) isiEl.textContent = btn.getAttribute('data-isi') || '';

                    if (typeof modal.showModal === 'function') {
                        modal.showModal();
                    } else {
                        modal.setAttribute('open', '');
                    }
                });
            });

            tutupBtn?.addEventListener('click', function() {
                if (!modal) return;
                if (typeof modal.close === 'function' && modal.open) {
                    modal.close();
                } else {
                    modal.removeAttribute('open');
                }
            });
        });
    </script>
@endsection

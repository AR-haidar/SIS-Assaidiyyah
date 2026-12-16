<?php

namespace App\Http\Controllers\Keuangan;

use App\Actions\Keuangan\CatatPembayaran;
use App\Actions\Keuangan\VerifikasiPembayaran;
use App\Enums\StatusVerifikasi;
use App\Enums\SumberPembayaran;
use App\Http\Controllers\Controller;
use App\Http\Requests\Keuangan\AjukanPembayaranRequest;
use App\Http\Requests\Keuangan\VerifikasiPembayaranRequest;
use App\Models\Pembayaran;
use App\Models\PengaturanKeuangan;
use App\Models\Pengguna;
use App\Models\Referensi;
use App\Models\Tagihan;
use App\Services\BerkasService;
use App\Services\Keuangan\KwitansiPembayaranService;
use App\Services\Keuangan\ValidasiQrisService;
use App\Services\NotifikasiWhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $statusVerifikasi = trim((string) $request->query('status_verifikasi', ''));

        $daftarPembayaran = Pembayaran::query()
            ->with([
                'tagihan.siswa',
                'tagihan.jenisTagihan',
                'metodePembayaran',
                'buktiBerkas',
                'verifikator',
            ])
            ->when($statusVerifikasi !== '', fn ($q) => $q->where('status_verifikasi', $statusVerifikasi))
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('keuangan.pembayaran-siswa', [
            'daftarPembayaran' => $daftarPembayaran,
            'opsiStatusVerifikasi' => StatusVerifikasi::opsi(),
            'filter' => [
                'status_verifikasi' => $statusVerifikasi,
            ],
        ]);
    }

    public function show(Pembayaran $pembayaran): View
    {
        return $this->renderDetail($pembayaran->tagihan, $pembayaran);
    }

    public function showTagihan(Tagihan $tagihan): View
    {
        return $this->renderDetail($tagihan, $tagihan->pembayaranTerakhir, bolehCatat: true);
    }

    private function renderDetail(?Tagihan $tagihan, ?Pembayaran $pembayaran, bool $bolehCatat = false): View
    {
        $tagihan?->loadMissing(['siswa.rombel', 'jenisTagihan', 'tahunAjaran']);
        $pembayaran?->loadMissing([
            'metodePembayaran',
            'buktiBerkas',
            'verifikator',
        ]);

        $bukti = $pembayaran?->buktiBerkas;
        $perluDicatat = $pembayaran === null || $pembayaran->status_verifikasi === StatusVerifikasi::Ditolak;

        return view('keuangan.detail-pembayaran', [
            'tagihan' => $tagihan,
            'pembayaran' => $pembayaran,
            'buktiTersedia' => $bukti !== null && $bukti->tersediaDiPenyimpanan(),
            'bolehProsesPembayaran' => $bolehCatat && $perluDicatat,
            'bolehKelolaTagihan' => $tagihan !== null && $perluDicatat,
        ]);
    }

    public function pengaturanQris(): View
    {
        $pengaturan = PengaturanKeuangan::query()->with('qris')->first();
        $berkas = $pengaturan?->qris;
        $qrisTersedia = $berkas !== null && $berkas->tersediaDiPenyimpanan();

        return view('keuangan.pengaturan-qris', compact('qrisTersedia', 'pengaturan'));
    }

    public function simpanPengaturan(
        Request $request,
        BerkasService $berkasService,
        ValidasiQrisService $validasiQris,
    ): RedirectResponse {
        $kolomRekening = ['bank_nama', 'bank_nomor_rekening', 'bank_pemilik_rekening'];
        $rekeningDiisi = collect($kolomRekening)->contains(fn (string $kolom): bool => $request->filled($kolom));
        $qrisDiunggah = $request->hasFile('qris');

        if (! $rekeningDiisi && ! $qrisDiunggah) {
            throw ValidationException::withMessages([
                'qris' => 'Isi data rekening atau pilih gambar QRIS sebelum menyimpan.',
            ]);
        }

        $validated = $request->validate([
            'bank_nama' => [$rekeningDiisi ? 'required' : 'nullable', 'string', 'max:80'],
            'bank_nomor_rekening' => [$rekeningDiisi ? 'required' : 'nullable', 'string', 'max:40'],
            'bank_pemilik_rekening' => [$rekeningDiisi ? 'required' : 'nullable', 'string', 'max:100'],
            'qris' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $catatanQris = '';
        if ($qrisDiunggah) {
            /** @var UploadedFile $fileQris */
            $fileQris = $validated['qris'];
            $hasilQris = $validasiQris->validasiGambar((string) $fileQris->getRealPath());

            if (! $hasilQris['valid']) {
                throw ValidationException::withMessages([
                    'qris' => $hasilQris['alasan'] ?? 'Gambar yang diunggah bukan QRIS resmi yang valid.',
                ]);
            }

            if (! empty($hasilQris['merchant_name'])) {
                $kota = ! empty($hasilQris['merchant_city']) ? ' — '.$hasilQris['merchant_city'] : '';
                $catatanQris = " QRIS terverifikasi ({$hasilQris['merchant_name']}{$kota}).";
            }
        }

        $pengaturan = PengaturanKeuangan::query()->first() ?? new PengaturanKeuangan;
        if ($rekeningDiisi) {
            $pengaturan->fill(collect($validated)->only($kolomRekening)->all());
        }

        if ($qrisDiunggah) {
            $berkasLama = $pengaturan->qris_berkas_id ? $pengaturan->qris : null;
            $berkasBaru = $berkasLama
                ? $berkasService->ganti($berkasLama, $validated['qris'], 'keuangan/qris')
                : $berkasService->simpan($validated['qris'], 'keuangan/qris');
            $pengaturan->qris_berkas_id = $berkasBaru->getKey();
            Referensi::pastikanMetodeQris();
        }

        $pengaturan->save();

        return back()->with('status', 'Pengaturan pembayaran berhasil disimpan.'.$catatanQris);
    }

    public function simpanQris(
        Request $request,
        BerkasService $berkasService,
        ValidasiQrisService $validasiQris,
    ): RedirectResponse {
        $validated = $request->validate([
            'qris' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        /** @var UploadedFile $fileQris */
        $fileQris = $validated['qris'];
        $hasilQris = $validasiQris->validasiGambar((string) $fileQris->getRealPath());

        if (! $hasilQris['valid']) {
            throw ValidationException::withMessages([
                'qris' => $hasilQris['alasan'] ?? 'Gambar yang diunggah bukan QRIS resmi yang valid.',
            ]);
        }

        $pengaturan = PengaturanKeuangan::query()->first() ?? new PengaturanKeuangan;
        $berkasLama = $pengaturan->qris_berkas_id ? $pengaturan->qris : null;
        $berkasBaru = $berkasLama
            ? $berkasService->ganti($berkasLama, $validated['qris'], 'keuangan/qris')
            : $berkasService->simpan($validated['qris'], 'keuangan/qris');

        $pengaturan->qris_berkas_id = $berkasBaru->getKey();
        $pengaturan->save();
        Referensi::pastikanMetodeQris();

        $infoMerchant = ! empty($hasilQris['merchant_name']) ? " ({$hasilQris['merchant_name']})" : '';

        return back()->with('status', "QRIS berhasil disimpan{$infoMerchant}.");
    }

    public function simpanRekening(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bank_nama' => ['required', 'string', 'max:80'],
            'bank_nomor_rekening' => ['required', 'string', 'max:40'],
            'bank_pemilik_rekening' => ['required', 'string', 'max:100'],
        ]);

        $pengaturan = PengaturanKeuangan::query()->first() ?? new PengaturanKeuangan;
        $pengaturan->fill($data)->save();

        return back()->with('status', 'Rekening resmi berhasil disimpan.');
    }

    public function qris(Request $request, BerkasService $berkasService): Response
    {
        $berkas = PengaturanKeuangan::query()->first()?->qris;
        abort_unless($berkas !== null, 404);

        return $berkasService->respons($berkas, $request);
    }

    public function store(
        AjukanPembayaranRequest $request,
        Tagihan $tagihan,
        CatatPembayaran $catatPembayaran,
    ): RedirectResponse {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $bukti = $request->file('bukti_berkas');

        $pembayaran = $catatPembayaran->handle(
            tagihan: $tagihan,
            data: $request->validated(),
            sumber: SumberPembayaran::InputPetugas,
            pelaku: $pengguna,
            buktiBerkas: $bukti instanceof UploadedFile ? $bukti : null,
            langsungSetujui: $request->boolean('langsung_setujui', true),
        );

        $catatanWa = '';
        if ($pembayaran->status_verifikasi === StatusVerifikasi::Disetujui) {
            try {
                $wa = app(NotifikasiWhatsAppService::class)->kirimStatusPembayaran($pembayaran);
                if ($wa['ok']) {
                    $mode = $wa['driver'] === 'log' ? ' (simulasi log)' : '';
                    $catatanWa = " Notifikasi WA{$mode} diteruskan ke orang tua siswa.";
                }
            } catch (\Throwable) {
                // Pencatatan pembayaran tetap aman meski gateway WA gagal.
            }
        }

        return redirect()
            ->route('keuangan.pembayaran.index', $request->query())
            ->with('status', 'Pembayaran petugas berhasil dicatat.'.$catatanWa);
    }

    public function verifikasi(
        VerifikasiPembayaranRequest $request,
        Pembayaran $pembayaran,
        VerifikasiPembayaran $verifikasiPembayaran,
    ): RedirectResponse {
        /** @var Pengguna $pengguna */
        $pengguna = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($pembayaran, $validated, $pengguna, $verifikasiPembayaran): void {
            // Kunci baris dulu supaya dua petugas tidak memproses pembayaran yang sama bersamaan.
            $terkunci = Pembayaran::query()->lockForUpdate()->findOrFail($pembayaran->getKey());

            if ($terkunci->status_verifikasi !== StatusVerifikasi::Menunggu) {
                throw ValidationException::withMessages([
                    'status_verifikasi' => ['Pembayaran ini sudah diproses dan tidak bisa diubah lagi.'],
                ]);
            }

            $verifikasiPembayaran->handle(
                pembayaran: $terkunci,
                statusBaru: StatusVerifikasi::from((string) $validated['status_verifikasi']),
                verifikator: $pengguna,
                tanggalPembayaran: $validated['tanggal_pembayaran'] ?? null,
                alasanPenolakan: $validated['alasan_penolakan'] ?? null,
            );
        });

        $disetujui = $validated['status_verifikasi'] === StatusVerifikasi::Disetujui->value;

        $catatanWa = '';
        try {
            $wa = app(NotifikasiWhatsAppService::class)->kirimStatusPembayaran($pembayaran->fresh() ?? $pembayaran);
            if ($wa['ok']) {
                $mode = $wa['driver'] === 'log' ? ' (simulasi log)' : '';
                $catatanWa = " Notifikasi WA{$mode} diteruskan ke orang tua siswa.";
            }
        } catch (\Throwable) {
            // Verifikasi pembayaran tetap aman meski gateway WA gagal.
        }

        return back()->with([
            'status' => 'Status verifikasi pembayaran berhasil diperbarui.',
            'status_title' => $disetujui ? 'Pembayaran berhasil diverifikasi dan dicatat.' : 'Permintaan perbaikan berhasil dicatat.',
            'status_detail' => ($disetujui ? 'Status tagihan siswa telah diperbarui.' : 'Alasan perbaikan tersedia pada tagihan siswa.').$catatanWa,
        ]);
    }

    public function bukti(
        Request $request,
        Pembayaran $pembayaran,
        BerkasService $berkasService,
    ): Response {
        $pembayaran->loadMissing('buktiBerkas');
        abort_if($pembayaran->buktiBerkas === null, 404);

        return $berkasService->respons($pembayaran->buktiBerkas, $request);
    }

    public function kwitansi(
        Pembayaran $pembayaran,
        KwitansiPembayaranService $kwitansi,
    ): Response {
        return $kwitansi->streamPdf($pembayaran);
    }
}

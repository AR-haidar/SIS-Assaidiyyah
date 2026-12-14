<?php

namespace App\Http\Controllers\Siswa;

use App\Enums\JenisBerkasSiswa;
use App\Enums\StatusPermohonan;
use App\Enums\StatusPresensiSiswa;
use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfilController extends Controller
{
    public function show(Request $request): View
    {
        $siswa = $request->user()->siswa()->with([
            'keanggotaanRombel.rombel.tahunAjaran.semester',
            'keanggotaanRombel.rombel.waliKelas',
            'berkas',
            'pekerjaanAyah',
        ])->withCount([
            'presensi',
            'presensi as hadir_count' => fn ($query) => $query->where('status', StatusPresensiSiswa::Hadir->value),
        ])->first();

        $tahunAjaran = $siswa?->keanggotaanRombel
            ->first(fn ($anggota) => $anggota->rombel?->tahunAjaran?->aktif)?->rombel?->tahunAjaran;
        $semester = $tahunAjaran?->semester->firstWhere('aktif', true);
        $pasfoto = $siswa?->berkas->firstWhere('pivot.jenis', JenisBerkasSiswa::Pasfoto->value);

        return view('siswa.data-diri', [
            'siswa' => $siswa,
            'semesterLabel' => $semester ? 'Semester '.$semester->nama->label() : null,
            'persentaseKehadiran' => $siswa?->presensi_count
                ? number_format($siswa->hadir_count * 100 / $siswa->presensi_count, 1, ',', '.').'%'
                : '—',
            'pasfotoUrl' => $this->pasfotoTersedia($pasfoto) ? route('siswa.profil.pasfoto') : null,
            'permohonanTerbaru' => $siswa?->permohonan()->latest('diajukan_pada')->limit(5)->get() ?? collect(),
        ]);
    }

    public function pasfoto(Request $request): StreamedResponse
    {
        $pasfoto = $request->user()->siswa?->berkas()
            ->wherePivot('jenis', JenisBerkasSiswa::Pasfoto->value)
            ->first();

        abort_unless($this->pasfotoTersedia($pasfoto), 404);

        return Storage::disk('local')->response($pasfoto->path, null, [
            'Content-Type' => $pasfoto->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function ajukanPerubahan(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('permohonan', [
            'keterangan' => ['required', 'string', 'max:1000'],
        ]);

        return $this->simpanPermohonan($request, $data['keterangan']);
    }

    public function ajukanPerubahanOrangTua(Request $request): RedirectResponse
    {
        $kolom = [
            'nama_ayah' => 'Nama ayah',
            'pekerjaan_ayah' => 'Pekerjaan ayah',
            'nama_ibu' => 'Nama ibu',
            'pekerjaan_ibu' => 'Pekerjaan ibu',
            'no_whatsapp_orang_tua' => 'Nomor WhatsApp',
            'alamat_orang_tua' => 'Alamat orang tua',
        ];

        $data = $request->validateWithBag('orangTua', [
            'nama_ayah' => ['nullable', 'string', 'max:150'],
            'pekerjaan_ayah' => ['nullable', 'string', 'max:100'],
            'nama_ibu' => ['nullable', 'string', 'max:150'],
            'pekerjaan_ibu' => ['nullable', 'string', 'max:100'],
            'no_whatsapp_orang_tua' => ['nullable', 'string', 'regex:/^\+?[0-9() -]{7,19}$/', 'max:20'],
            'alamat_orang_tua' => ['nullable', 'string', 'max:500'],
        ], [], $kolom);

        $siswa = $request->user()->siswa()->with('pekerjaanAyah')->firstOrFail();
        $nilaiSaatIni = [
            'nama_ayah' => $siswa->nama_ayah,
            'pekerjaan_ayah' => $siswa->pekerjaanAyah?->label,
            'nama_ibu' => $siswa->nama_ibu,
            'pekerjaan_ibu' => null,
            'no_whatsapp_orang_tua' => $siswa->no_whatsapp_orang_tua,
            'alamat_orang_tua' => null,
        ];
        $perubahan = [];
        foreach ($kolom as $nama => $label) {
            $nilai = $data[$nama] ?? null;
            if ($nilai !== null && $nilai !== $nilaiSaatIni[$nama]) {
                $perubahan[] = $label.': '.$nilai;
            }
        }

        if ($perubahan === []) {
            return back()->withErrors(['orang_tua' => 'Isi minimal satu data orang tua yang ingin diperbarui.'], 'orangTua')->withInput();
        }

        return $this->simpanPermohonan($request, "Pembaruan data orang tua:\n".implode("\n", $perubahan));
    }

    private function simpanPermohonan(Request $request, string $keterangan): RedirectResponse
    {
        $pengguna = $request->user();
        $siswa = $pengguna->siswa()->firstOrFail();

        $siswa->permohonan()->create([
            'diajukan_oleh' => $pengguna->getKey(),
            'keterangan' => $keterangan,
            'status' => StatusPermohonan::Diajukan,
        ]);

        return redirect()->route('siswa.profil.show')
            ->with('status', 'Permohonan pembaruan data berhasil diajukan.');
    }

    private function pasfotoTersedia(?Berkas $berkas): bool
    {
        return $berkas !== null
            && in_array($berkas->mime, ['image/jpeg', 'image/png', 'image/webp'], true)
            && $berkas->tersediaDiPenyimpanan();
    }
}

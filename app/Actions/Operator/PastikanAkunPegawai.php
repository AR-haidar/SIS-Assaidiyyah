<?php

namespace App\Actions\Operator;

use App\Enums\JenisAkun;
use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PastikanAkunPegawai
{
    public function handle(Pegawai $pegawai, ?string $kataSandiAwal = null): Pengguna
    {
        if ($pegawai->pengguna_id) {
            $akunSudahAda = Pengguna::query()->find($pegawai->pengguna_id);
            if ($akunSudahAda instanceof Pengguna) {
                return $akunSudahAda;
            }
        }

        $username = $this->buatUsernameUnik($pegawai);
        $sandiAwal = filled($kataSandiAwal)
            ? trim((string) $kataSandiAwal)
            : Pengguna::PASSWORD_DEFAULT_STAF;

        $pengguna = Pengguna::query()->create([
            'username' => $username,
            'email' => $pegawai->email,
            'password_hash' => Hash::make($sandiAwal),
            'jenis_akun' => JenisAkun::Staf->value,
            'aktif' => (bool) ($pegawai->aktif ?? true),
            'wajib_ganti_sandi' => true,
        ]);

        $peranGuru = Peran::query()->where('kode', 'guru')->first();
        if ($peranGuru) {
            $pengguna->peran()->syncWithoutDetaching([$peranGuru->id]);
        }

        $pegawai->forceFill(['pengguna_id' => $pengguna->id])->save();

        return $pengguna;
    }

    private function buatUsernameUnik(Pegawai $pegawai): string
    {
        $dasar = trim((string) ($pegawai->nip ?: ($pegawai->nuptk ?: ($pegawai->nik ?: ''))));

        if ($dasar === '') {
            if (filled($pegawai->email)) {
                $dasar = Str::before((string) $pegawai->email, '@');
            } else {
                $dasar = Str::slug((string) $pegawai->nama_lengkap, '.');
            }
        }

        $dasar = Str::of($dasar)
            ->lower()
            ->replaceMatches('/[^a-z0-9._-]/', '')
            ->trim('._-')
            ->value();

        if ($dasar === '') {
            $dasar = 'pegawai';
        }

        $kandidat = $dasar;
        $urutan = 1;

        while (Pengguna::query()->where('username', $kandidat)->exists()) {
            $kandidat = "{$dasar}_{$urutan}";
            $urutan++;
        }

        return $kandidat;
    }
}

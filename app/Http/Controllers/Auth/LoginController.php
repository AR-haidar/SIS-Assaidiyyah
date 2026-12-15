<?php

namespace App\Http\Controllers\Auth;

use App\Enums\JenisAkun;
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('login', [
            'opsiJenisAkun' => JenisAkun::opsi(),
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'jenis_akun' => ['required', Rule::enum(JenisAkun::class)],
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ], [
            'jenis_akun.required' => 'Pilih jenis akun terlebih dahulu.',
            'username.required' => 'Nama pengguna / NISN wajib diisi.',
            'password.required' => 'Kata sandi / PIN wajib diisi.',
        ]);

        $this->ensureIsNotRateLimited($request);

        $pengguna = Pengguna::query()
            ->where('jenis_akun', $credentials['jenis_akun'])
            ->where('username', trim((string) $credentials['username']))
            ->where('aktif', true)
            ->first();

        $sandiInput = (string) $credentials['password'];
        $sandiTersimpan = $pengguna instanceof Pengguna ? (string) $pengguna->password_hash : '';
        $sandiSudahDiHash = Hash::isHashed($sandiTersimpan);

        $sandiCocok = $pengguna instanceof Pengguna
            && $sandiTersimpan !== ''
            && ($sandiSudahDiHash
                ? password_verify($sandiInput, $sandiTersimpan)
                : hash_equals($sandiTersimpan, $sandiInput));

        if (! $sandiCocok) {
            RateLimiter::hit($this->throttleKey($request));

            throw ValidationException::withMessages([
                'username' => 'Nama pengguna atau kata sandi salah.',
            ]);
        }

        if (! $sandiSudahDiHash && strlen($sandiInput) <= 72 && ! str_contains($sandiInput, "\0")) {
            // Upgrade legacy credentials without replacing a password reset made concurrently.
            Pengguna::query()->whereKey($pengguna->getKey())->where('password_hash', $sandiTersimpan)
                ->update(['password_hash' => Hash::make($sandiInput)]);
            $pengguna->refresh();
        }

        RateLimiter::clear($this->throttleKey($request));

        Auth::login($pengguna, $request->boolean('remember'));
        $request->session()->regenerate();

        $pengguna->forceFill(['terakhir_login' => now()])->save();

        return redirect()->route('peran.pilih');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $peranAktif = $request->session()->get('peran_aktif');
        $pengguna = $request->user();

        if ($pengguna !== null) {
            LogAktivitas::create([
                'pengguna_id' => $pengguna->id,
                'modul' => 'auth',
                'aksi' => 'logout',
                'objek' => 'pengguna',
                'objek_id' => $pengguna->id,
                'ringkasan' => 'Keluar dari sistem',
                'waktu' => now(),
            ]);
        }

        $request->session()->forget('peran_aktif');
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $response = redirect()->route('login')->with('status', 'Anda berhasil keluar dari sistem.');

        if (in_array($peranAktif, ['guru', 'pustakawan'], true)) {
            $response->with('logout_status', 'Anda berhasil keluar dari sistem.');
        }

        return $response;
    }

    /**
     * @throws ValidationException
     */
    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            return;
        }

        event(new Lockout($request));

        $seconds = RateLimiter::availableIn($this->throttleKey($request));

        throw ValidationException::withMessages([
            'username' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    protected function throttleKey(Request $request): string
    {
        $username = Str::transliterate(Str::lower(trim((string) $request->input('username'))));

        return $username.'|'.$request->ip();
    }
}

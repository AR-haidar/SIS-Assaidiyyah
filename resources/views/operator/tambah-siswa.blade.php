@extends('operator.layout')
@section('title', 'Tambah Siswa')
@section('content')
    @php
        $statusMasuk = $opsiStatusMasuk;
        $sections = [
            'Identitas Akademik & Registrasi' => [
                'nisn' => ['NISN', 'text', 10, '[0-9]{10}'],
                'tahun_masuk' => ['Tahun Masuk / Angkatan', 'number'],
                'status_masuk_id' => ['Status Masuk', 'select', $statusMasuk],
            ],
            'Biodata Diri Siswa' => [
                'nama_lengkap' => ['Nama Lengkap Sesuai Akta', 'text', 150],
                'nik' => ['NIK Siswa', 'text', 16, '[0-9]{16}'],
                'tempat_lahir' => ['Tempat Lahir', 'text', 80],
                'tanggal_lahir' => ['Tanggal Lahir', 'date'],
                'jenis_kelamin' => ['Jenis Kelamin', 'select', $opsiJenisKelamin],
                'alamat' => ['Alamat Tempat Tinggal Lengkap', 'textarea', 2000],
            ],
            'Data Orang Tua' => [
                'nama_ayah' => ['Nama Lengkap Ayah Kandung', 'text', 150],
                'nama_ibu' => ['Nama Lengkap Ibu Kandung', 'text', 150],
                'no_whatsapp_orang_tua' => ['Nomor WhatsApp / HP Orang Tua', 'tel', 20, '[0-9+\-\s\(\)]{6,20}'],
            ],
        ];
        $verification = ['nisn', 'nik', 'nama_lengkap', 'jenis_kelamin', 'status_masuk_id'];
        $controlClass = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-emerald-600';
    @endphp
    <section class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <a href="{{ route('operator.siswa.index') }}" class="text-sm font-medium text-slate-600">Kembali ke Data Siswa</a>
        <h1 class="text-xl sm:text-2xl font-bold text-slate-900">Formulir Tambah Data Siswa</h1>
        <p class="text-sm text-slate-600">Draf dapat disimpan sebelum data lengkap. Kolom bertanda * wajib diisi untuk verifikasi.</p>
        @if ($errors->any())
            <ul role="alert" class="rounded-lg bg-rose-50 p-4 text-sm text-rose-900">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form id="create-student" method="POST" action="{{ route('operator.siswa.store') }}" class="space-y-6" data-inline-validation>
            @csrf
            @foreach ($sections as $heading => $fields)
                <section class="rounded-xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm space-y-4">
                    <h2 class="text-base font-bold text-slate-900">{{ $heading }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        @foreach ($fields as $name => $field)
                            @php
                                [$label, $type] = $field;
                                $value = old($name, $name === 'tahun_masuk' ? now()->year : '');
                                $attrs = new \Illuminate\View\ComponentAttributeBag(array_filter([
                                    'id' => $name, 'name' => $name, 'class' => $controlClass,
                                    'data-validation-error' => $name.'-error', 'aria-describedby' => $name.'-error',
                                    'aria-invalid' => $errors->has($name) ? 'true' : null,
                                    'data-verify-required' => in_array($name, $verification, true) ? 'true' : null,
                                    'maxlength' => $type !== 'select' ? ($field[2] ?? null) : null,
                                    'pattern' => $field[3] ?? null,
                                    'inputmode' => in_array($name, ['nisn', 'nik'], true) ? 'numeric' : null,
                                    'data-invalid-message' => match ($name) {
                                        'nisn' => 'NISN harus terdiri dari tepat 10 digit angka.',
                                        'nik' => 'NIK harus terdiri dari tepat 16 digit angka.',
                                        'no_whatsapp_orang_tua' => 'Gunakan 6–20 karakter: angka, spasi, +, -, atau tanda kurung.',
                                        default => null,
                                    },
                                ], fn ($item) => $item !== null));
                            @endphp
                            <div class="flex flex-col gap-1.5">
                                <label for="{{ $name }}" class="font-medium text-slate-700">{{ $label }}{{ in_array($name, $verification, true) ? ' *' : '' }}</label>
                                @if ($type === 'select')
                                    <select {{ $attrs }}>
                                        <option value="">Pilih {{ $label }}</option>
                                        @foreach ($field[2] as $key => $option)
                                            <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($type === 'textarea')
                                    <textarea {{ $attrs }} rows="2">{{ $value }}</textarea>
                                @else
                                    <input {{ $attrs }} type="{{ $type }}" value="{{ $value }}" @if ($type === 'number') min="1900" max="{{ now()->year + 1 }}" step="1" @elseif ($type === 'date') max="{{ today()->toDateString() }}" @endif>
                                @endif
                                <span id="{{ $name }}-error" class="text-xs text-rose-600" aria-live="polite" @unless ($errors->has($name)) hidden @endunless>{{ $errors->first($name) }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">
                <a href="{{ route('operator.siswa.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-center text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" name="status_data" value="draf" class="action-button action-button--warning inline-flex items-center justify-center rounded-lg border border-amber-300 px-4 py-2.5 text-sm font-semibold">Simpan sebagai Draf</button>
                <button type="submit" name="status_data" value="terverifikasi" class="action-button action-button--primary inline-flex items-center justify-center gap-2 rounded-lg px-5 py-2.5 text-sm font-semibold">Simpan &amp; Verifikasi Data Siswa</button>
            </div>
        </form>
    </section>
    <script>
        (() => {
            const form = document.getElementById('create-student');
            const snapshot = () => new URLSearchParams(new FormData(form)).toString();
            const initial = snapshot();
            const restored = @js($errors->any());
            let submission;

            form.addEventListener('submit', event => {
                submission = event;
                for (const field of form.querySelectorAll('[data-verify-required]')) {
                    field.required = event.submitter?.value === 'terverifikasi';
                }
            }, true);
            window.addEventListener('beforeunload', event => {
                if ((!submission || submission.defaultPrevented) && (restored || snapshot() !== initial)) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            });
            window.addEventListener('pageshow', () => { submission = null; });
        })();
    </script>
@endsection

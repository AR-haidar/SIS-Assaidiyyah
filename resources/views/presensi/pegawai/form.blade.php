<form method="POST" action="{{ $formAction }}" data-confirm-action="attendance"
    class="flex flex-wrap items-end gap-3 [&_input]:block [&_input]:rounded-md [&_input]:border [&_input]:border-slate-300 [&_input]:p-2 [&_select]:block [&_select]:rounded-md [&_select]:border [&_select]:border-slate-300 [&_select]:p-2">
    @csrf
    @isset($daftarPegawai)
        <label>Pegawai
            <select name="pegawai_id" required>
                <option value="">Pilih pegawai</option>
                @foreach ($daftarPegawai as $pegawai)
                    <option value="{{ $pegawai->getKey() }}" @selected((string) old('pegawai_id') === (string) $pegawai->getKey())>{{ $pegawai->nama_lengkap }}</option>
                @endforeach
            </select>
        </label>
    @endisset
    <label>Tanggal Presensi
        <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
    </label>
    <label>Status Kehadiran
        <select name="status" required>
            <option value="">Pilih status</option>
            @foreach ($opsiStatusPresensi as $kode => $label)
                <option value="{{ $kode }}" @selected(old('status') === $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>Jam Masuk (WIB, jika hadir)
        <input type="time" name="jam_masuk" value="{{ old('jam_masuk') }}">
    </label>
    <label>Keterangan
        <input name="keterangan" maxlength="500" value="{{ old('keterangan') }}">
    </label>
    <button type="submit" class="action-button action-button--primary">Simpan Presensi</button>
</form>

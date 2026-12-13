<section data-tagihan-page="detail" hidden>
    <header class="tagihan-heading">
        <div>
            <h1 tabindex="-1" data-tagihan-title>Pembayaran Tagihan</h1>
            <p data-tagihan-subtitle>Periksa rincian tagihan siswa dan pilih metode pembayaran yang tersedia.</p>
        </div>
    </header>

    <section class="tagihan-card tagihan-panel" aria-labelledby="ringkasan-tagihan">
        <header class="tagihan-panel-header">
            <h2 id="ringkasan-tagihan"><x-tagihan-icon name="receipt" /> Ringkasan Tagihan</h2>
            <span class="tagihan-badge" data-bill-status data-bill-value="label"></span>
        </header>
        <dl class="tagihan-detail-grid">
            <div><dt>Nama Siswa</dt><dd>{{ $siswa->nama_lengkap }}</dd></div>
            <div><dt>NISN</dt><dd>{{ $siswa->nisn ?? '—' }}</dd></div>
            <div><dt>Kelas</dt><dd>{{ $kelas }}</dd></div>
            <div><dt>Jenis Tagihan</dt><dd data-bill-value="jenis"></dd></div>
            <div><dt>Periode</dt><dd data-bill-value="periode"></dd></div>
            <div><dt>Tanggal Jatuh Tempo</dt><dd data-bill-value="tempo"></dd></div>
            <div><dt>Nominal Tagihan</dt><dd class="tagihan-highlight" data-bill-value="rupiah"></dd></div>
            <div><dt>Status Pembayaran</dt><dd data-bill-value="label"></dd></div>
            <div data-bill-optional="metode" hidden><dt>Metode Pembayaran</dt><dd data-bill-value="metode"></dd></div>
            <div data-bill-optional="tanggal" hidden><dt>Tanggal Pembayaran</dt><dd data-bill-value="tanggal"></dd></div>
            <div class="tagihan-field-wide" data-bill-optional="alasan" hidden><dt>Alasan Penolakan</dt><dd data-bill-value="alasan"></dd></div>
        </dl>
    </section>

    <form data-metode-form>
        <fieldset class="tagihan-methods">
            <legend>Pilih Metode Pembayaran</legend>
            <div class="tagihan-method-grid">
                <label class="tagihan-method">
                    <input type="radio" name="metode" value="transfer" checked>
                    <span class="tagihan-icon"><x-landing-icon name="building" /></span>
                    <strong>Transfer Bank</strong>
                    <span>Pembayaran melalui transfer ke rekening sekolah</span>
                </label>
                <label class="tagihan-method">
                    <input type="radio" name="metode" value="tunai">
                    <span class="tagihan-icon"><x-tagihan-icon name="cash" /></span>
                    <strong>Cash / Tunai</strong>
                    <span>Pembayaran langsung melalui bagian Tata Usaha (TU) sekolah</span>
                </label>
                <label class="tagihan-method">
                    <input type="radio" name="metode" value="qris">
                    <span class="tagihan-icon"><x-tagihan-icon name="qris" /></span>
                    <strong>QRIS</strong>
                    <span>Pembayaran dengan memindai QRIS resmi sekolah</span>
                </label>
            </div>
        </fieldset>
        <footer class="tagihan-actions">
            <a href="{{ $daftarUrl }}#daftar-tagihan" class="tagihan-button"><x-landing-icon name="arrow-left" :size="16" /> Kembali ke Tagihan</a>
            <button type="submit" class="tagihan-button tagihan-button-primary">Lanjutkan <x-landing-icon name="arrow" :size="16" /></button>
        </footer>
    </form>
</section>

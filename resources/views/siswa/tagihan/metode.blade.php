@php
    $metodePembayaran = [
        'transfer' => [
            'judul' => 'Detail Transfer Bank',
            'deskripsi' => 'Lihat informasi rekening dan siapkan bukti transaksi.',
            'unggah' => 'Unggah Bukti Transfer',
            'format' => 'Format JPG, PNG, atau PDF',
            'accept' => '.jpg,.jpeg,.png,.pdf',
        ],
        'tunai' => [
            'judul' => 'Detail Cash / Tunai',
            'deskripsi' => 'Konfirmasi pembayaran tagihan yang dilakukan langsung di Tata Usaha (TU).',
            'unggah' => 'Unggah Foto Kuitansi',
            'format' => 'Format JPG, JPEG, atau PNG',
            'accept' => '.jpg,.jpeg,.png',
        ],
        'qris' => [
            'judul' => 'Detail QRIS Pembayaran',
            'deskripsi' => 'Lihat petunjuk pemindaian QRIS dan siapkan bukti transaksi.',
            'unggah' => 'Unggah Bukti Transaksi QRIS',
            'format' => 'Format JPG, PNG, atau WEBP',
            'accept' => '.jpg,.jpeg,.png,.webp',
        ],
    ];
@endphp

@foreach ($metodePembayaran as $metode => $pengaturan)
    <section data-tagihan-page="{{ $metode }}" hidden>
        <header class="tagihan-heading">
            <div>
                <h1 tabindex="-1">{{ $pengaturan['judul'] }}</h1>
                <p>{{ $pengaturan['deskripsi'] }}</p>
            </div>
            <a href="{{ $daftarUrl }}" class="tagihan-button" data-back-detail><x-landing-icon name="arrow-left" :size="16" /> Kembali</a>
        </header>

        @if ($metode === 'tunai')
            <aside class="tagihan-note">
                <span class="tagihan-icon"><x-tagihan-icon name="info" /></span>
                <div>
                    <h2>Instruksi Pembayaran Tunai (Cash)</h2>
                    <p>Pembayaran tunai dilakukan di <strong>Tata Usaha (TU) MI Assaidiyyah</strong> pada jam operasional sekolah. Minta kuitansi resmi dari petugas dan siapkan fotonya untuk konfirmasi.</p>
                </div>
            </aside>
        @endif

        <form class="tagihan-payment tagihan-payment-{{ $metode }}" data-proof-form data-confirm-action="simulate-proof">
            <div class="tagihan-payment-columns">
                <div class="tagihan-column">
                    @if ($metode === 'transfer')
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header">
                                <span class="tagihan-icon"><x-landing-icon name="building" /></span>
                                <div><h2>Informasi Rekening Sekolah</h2><p>Tujuan transfer MI Assaidiyyah Cipanas</p></div>
                            </header>
                            <dl class="tagihan-bank">
                                <div><dt>Nama Bank</dt><dd>Belum tersedia</dd></div>
                                <div><dt>Nomor Rekening</dt><dd>Belum tersedia</dd></div>
                                <div><dt>Nama Pemilik Rekening</dt><dd>MI Assaidiyyah Cipanas</dd></div>
                            </dl>
                            <div class="tagihan-bank-amount">
                                <div><p>Nominal yang Harus Dibayar</p><strong data-bill-value="rupiah"></strong></div>
                                <button type="button" class="tagihan-button" data-copy-amount><x-tagihan-icon name="copy" :size="16" /> Salin Nominal</button>
                            </div>
                            <p class="tagihan-muted" data-copy-feedback role="status"></p>
                            <input type="text" aria-label="Nominal yang bisa disalin" data-copy-fallback readonly hidden>
                        </section>
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header">
                                <span class="tagihan-icon"><x-tagihan-icon name="info" /></span>
                                <div><h2>Instruksi Transfer</h2><p>Langkah pembayaran melalui rekening resmi</p></div>
                            </header>
                            <ol class="tagihan-steps">
                                <li>Buka mobile banking, internet banking, atau ATM dan pilih menu transfer.</li>
                                <li>Gunakan nomor rekening resmi yang diberikan pihak sekolah.</li>
                                <li>Masukkan nominal sesuai tagihan sebesar <strong data-bill-value="rupiah"></strong>.</li>
                                <li>Simpan struk atau tangkapan layar transaksi untuk konfirmasi.</li>
                            </ol>
                        </section>
                    @elseif ($metode === 'qris')
                        <section class="tagihan-card tagihan-panel">
                            <dl class="tagihan-qris-summary">
                                <div><dt>Nama Penerima</dt><dd>MI Assaidiyyah Cipanas</dd></div>
                                <div><dt>Nominal Tagihan</dt><dd class="tagihan-qris-amount" data-bill-value="rupiah"></dd></div>
                                <div><dt>Keterangan Tagihan</dt><dd data-bill-value="deskripsi"></dd></div>
                            </dl>
                        </section>
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-qris-header"><h2>Kode QRIS Resmi</h2><span class="tagihan-muted">QRIS Statis Sekolah</span></header>
                            <div class="tagihan-code">
                                <x-tagihan-icon name="qris" :size="34" />
                                <strong>Foto QRIS Sekolah</strong>
                                <p>Gambar QRIS resmi belum tersedia.</p>
                            </div>
                            <p class="tagihan-code-caption">Periksa nama penerima sebelum membayar melalui QRIS resmi sekolah.</p>
                        </section>
                    @else
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header">
                                <h2><x-tagihan-icon name="receipt" /> Form Konfirmasi Pembayaran Tunai</h2>
                            </header>
                            <div class="tagihan-form-grid">
                                <label>Nama Siswa<input type="text" value="{{ $siswa->nama_lengkap }}" readonly></label>
                                <label>Kelas<input type="text" value="{{ $kelas }}" readonly></label>
                                <label class="tagihan-field-wide">Tagihan<input type="text" data-bill-input="deskripsi" readonly></label>
                                <label>Nominal Pembayaran<input type="text" data-bill-input="rupiah" readonly></label>
                                <label>Tanggal Pembayaran <span aria-hidden="true">*</span><input type="date" required data-bill-date></label>
                                <div class="tagihan-field-wide">
                                    <h3>{{ $pengaturan['unggah'] }} <span aria-hidden="true">*</span></h3>
                                    @include('siswa.tagihan.bukti', ['accept' => $pengaturan['accept'], 'format' => $pengaturan['format'], 'pilih' => 'Klik untuk memilih foto kuitansi'])
                                </div>
                            </div>
                            @include('siswa.tagihan.tindakan')
                        </section>
                    @endif
                </div>

                <div class="tagihan-column">
                    @if ($metode === 'qris')
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header"><h2><x-tagihan-icon name="info" /> Instruksi Pemindaian</h2></header>
                            <ol class="tagihan-steps">
                                <li>Buka aplikasi mobile banking atau dompet digital.</li>
                                <li>Pilih menu <strong>Scan / Bayar QRIS</strong>.</li>
                                <li>Arahkan kamera ke QRIS resmi sekolah.</li>
                                <li>Masukkan nominal sebesar <strong data-bill-value="rupiah"></strong>.</li>
                                <li>Simpan tangkapan layar bukti transaksi.</li>
                            </ol>
                        </section>
                    @else
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header"><h2><x-tagihan-icon name="receipt" /> Ringkasan Tagihan</h2></header>
                            <dl class="tagihan-recap">
                                <div><dt>Nama Siswa</dt><dd>{{ $siswa->nama_lengkap }}</dd></div>
                                <div><dt>Kelas</dt><dd>{{ $kelas }}</dd></div>
                                <div><dt>Jenis Tagihan</dt><dd data-bill-value="jenis"></dd></div>
                                <div><dt>Periode Tagihan</dt><dd data-bill-value="periode"></dd></div>
                                <div><dt>Total Tagihan</dt><dd data-bill-value="rupiah"></dd></div>
                            </dl>
                        </section>
                    @endif

                    @if ($metode === 'tunai')
                        <section class="tagihan-card tagihan-panel">
                            <h2>Alur Pembayaran Tunai</h2>
                            <ol class="tagihan-steps">
                                <li>Bayar langsung ke bagian Tata Usaha (TU) MI Assaidiyyah Cipanas.</li>
                                <li>Terima kuitansi resmi dari petugas TU.</li>
                                <li>Isi formulir konfirmasi dan siapkan foto kuitansi.</li>
                                <li>Serahkan bukti pembayaran kepada petugas keuangan untuk diperiksa.</li>
                            </ol>
                        </section>
                    @else
                        <section class="tagihan-card tagihan-panel">
                            <header class="tagihan-panel-header">
                                <span class="tagihan-icon"><x-perpustakaan.icon name="file-up" :size="20" /></span>
                                <div><h2>{{ $pengaturan['unggah'] }}</h2><p>{{ $pengaturan['format'] }} (maks. 5 MB)</p></div>
                            </header>
                            @include('siswa.tagihan.bukti', ['accept' => $pengaturan['accept'], 'format' => $pengaturan['format'], 'pilih' => 'Pilih atau seret file ke sini'])
                            @if ($metode === 'qris')
                                @include('siswa.tagihan.tindakan')
                            @endif
                        </section>
                    @endif
                </div>
            </div>
            @if ($metode === 'transfer')
                @include('siswa.tagihan.tindakan')
            @endif
        </form>
    </section>
@endforeach

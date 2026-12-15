import { validateInlineForm } from './inline-validation';

const actions = {
    save: ['Simpan Data?', 'Pastikan informasi yang diisi sudah benar sebelum disimpan.', 'Simpan Data', 'save'],
    update: ['Perbarui Data?', 'Perubahan akan disimpan pada data yang sudah ada.', 'Perbarui', 'edit'],
    delete: ['Hapus Data?', 'Data akan dihapus dari daftar.', 'Hapus Data', 'delete', 'danger'],
    student: ['Simpan Data Siswa?', 'Pastikan seluruh data identitas dan rombel siswa sudah benar sebelum disimpan ke sistem.', 'Simpan Data', 'save'],
    'student-update': ['Perbarui Data Siswa?', 'Perubahan informasi siswa akan disimpan ke daftar induk.', 'Perbarui', 'edit'],
    'student-delete': ['Arsipkan Data Siswa?', 'Siswa akan dihapus dari daftar siswa aktif dan datanya akan diarsipkan.', 'Arsipkan Data', 'delete', 'danger'],
    teacher: ['Simpan Data Guru?', "Data pendidik akan ditambahkan ke daftar induk kepegawaian MI Assa’diyah.", 'Simpan Data', 'check'],
    'teacher-update': ['Perbarui Data Guru?', 'Perubahan data pendidik akan disimpan di daftar induk kepegawaian.', 'Perbarui', 'edit'],
    'teacher-delete': ['Hapus Data Pegawai?', 'Data pegawai akan dihapus dari daftar aktif.', 'Hapus Data', 'delete', 'danger'],
    school: ['Perbarui Data Sekolah?', 'Perubahan profil dan informasi resmi madrasah akan langsung diperbarui pada sistem.', 'Perbarui', 'edit'],
    book: ['Simpan Data Buku?', 'Informasi buku dan kategori akan diperbarui pada katalog Perpustakaan Digital.', 'Simpan Buku', 'book'],
    category: ['Simpan Kategori Buku?', 'Kategori ini akan tersedia untuk pengelompokan buku pada katalog.', 'Simpan Kategori', 'book'],
    'category-delete': ['Hapus Kategori Buku?', 'Kategori akan dihapus dari daftar jika sudah tidak digunakan oleh buku.', 'Hapus Kategori', 'delete', 'danger'],
    'content-archive': ['Arsipkan Konten?', 'Konten yang dipilih akan disembunyikan dari halaman publik.', 'Arsipkan', 'draft'],
    'content-draft': ['Jadikan Draf?', 'Konten yang dipilih akan disimpan sebagai draf.', 'Jadikan Draf', 'draft'],
    'remove-banner': ['Hapus Banner Utama?', 'Banner akan dihapus saat perubahan disimpan.', 'Hapus Banner', 'delete', 'danger'],
    'remove-mission': ['Hapus Butir Misi?', 'Butir misi akan dihapus saat perubahan disimpan.', 'Hapus Butir', 'delete', 'danger'],
    'content-delete': ['Hapus Konten Landing Page?', 'Konten yang dihapus akan langsung hilang dari tampilan halaman publik sekolah.', 'Hapus Konten', 'delete', 'danger'],
    'local-delete': ['Hapus Konten?', 'Konten akan dihapus dari pratinjau di browser ini.', 'Hapus Konten', 'delete', 'danger'],
    'local-publish': ['Publikasikan Konten?', 'Perubahan akan disimpan sebagai pratinjau pada browser ini.', 'Publikasikan', 'publish'],
    'local-preview': ['Simpan Pratinjau?', 'Perubahan hanya akan tersimpan di browser ini.', 'Simpan Pratinjau', 'save'],
    'reset-form': ['Batalkan Perubahan?', 'Formulir akan kembali ke isian terakhir yang tersimpan.', 'Batalkan Perubahan', 'warning', 'warning'],
    publish: ['Publikasikan Konten?', "Konten ini akan langsung tampil pada Landing Page publik MI Assa’diyah.", 'Publikasikan', 'publish'],
    announcement: ['Publikasikan Pengumuman?', 'Pengumuman akan ditampilkan kepada penerima yang dipilih.', 'Publikasikan', 'publish'],
    'announcement-delete': ['Hapus Pengumuman?', 'Pengumuman ini akan dihapus dari daftar dan tidak lagi tampil kepada penerima.', 'Hapus Pengumuman', 'delete', 'danger'],
    'announcement-preview': ['Simpan Pengumuman?', 'Pengumuman ini akan disimpan di browser yang sedang digunakan.', 'Simpan Pengumuman', 'draft'],
    draft: ['Simpan Sebagai Draft?', 'Perubahan disimpan sebagai draft internal dan belum ditampilkan di website publik.', 'Simpan Draft', 'draft'],
    bill: ['Simpan Tagihan Siswa?', 'Tagihan baru akan tercatat pada rekapitulasi pembayaran siswa terkait.', 'Simpan Tagihan', 'receipt'],
    'bill-type-delete': ['Hapus Jenis Tagihan?', 'Jenis ini akan dihapus dari pilihan saat membuat tagihan baru.', 'Hapus Jenis Tagihan', 'delete', 'danger'],
    payment: ['Catat Pembayaran?', 'Periksa nominal, tanggal, dan metode pembayaran sebelum mencatat transaksi.', 'Catat Pembayaran', 'receipt'],
    'verify-payment': ['Verifikasi Pembayaran?', 'Pembayaran akan diverifikasi dan dicatat sebagai lunas pada buku kas.', 'Verifikasi & Catat', 'shield'],
    'return-payment': ['Minta Perbaikan Pengajuan?', 'Alasan perbaikan akan tampil pada tagihan agar siswa atau wali dapat mengajukan kembali pembayaran.', 'Kirim Permintaan', 'warning', 'warning'],
    'send-proof': ['Kirim Bukti Pembayaran?', 'Bukti akan dikirim dan berstatus Menunggu Verifikasi.', 'Kirim Bukti', 'upload'],
    'simulate-proof': ['Kirim Bukti Pembayaran?', 'Konfirmasi ini adalah simulasi. Bukti hanya dipratinjau di browser.', 'Kirim Bukti', 'upload'],
    'remove-proof': ['Hapus Bukti Pembayaran?', 'File yang dipilih akan dihapus dari formulir ini.', 'Hapus File', 'delete', 'danger'],
    attendance: ['Simpan Presensi?', 'Periksa tanggal dan status kehadiran sebelum menyimpan rekap presensi.', 'Simpan Presensi', 'check'],
    'validate-attendance': ['Simpan Validasi Presensi?', 'Status validasi akan diperbarui sesuai pilihan Anda.', 'Simpan Validasi', 'shield'],
    'verify-student': ['Verifikasi Data Siswa?', 'Status verifikasi data siswa akan diperbarui.', 'Simpan Verifikasi', 'shield'],
    class: ['Perbarui Rombel?', 'Penempatan rombongan belajar siswa akan diperbarui.', 'Perbarui Rombel', 'edit'],
    'assign-homeroom': ['Simpan Penugasan Wali Kelas?', 'Penugasan wali kelas untuk rombel ini akan diperbarui.', 'Simpan Penugasan', 'edit'],
    'student-account': ['Buat Akun Siswa?', 'Akun baru akan dibuat untuk siswa ini.', 'Buat Akun', 'save'],
    pin: ['Reset PIN Siswa?', 'PIN lama akan diganti dengan PIN yang baru.', 'Reset PIN', 'warning', 'warning'],
    password: ['Perbarui Kata Sandi?', 'Kata sandi yang baru akan digunakan untuk masuk berikutnya.', 'Perbarui Kata Sandi', 'lock'],
    import: ['Impor Data?', 'Data dari berkas akan ditambahkan atau diperbarui pada daftar yang terkait.', 'Impor Data', 'upload'],
    contact: ['Kirim Pesan ke Tata Usaha?', 'Pesan dan detail kontak yang diisi akan diteruskan ke Tata Usaha.', 'Kirim Pesan', 'upload'],
    logout: ['Keluar dari Sistem?', 'Sesi akan diakhiri. Anda dapat masuk kembali melalui halaman login.', 'Keluar', 'exit'],
};

let activeDialog;

function openDialog(dialog) {
    if (!(dialog instanceof HTMLDialogElement) || activeDialog) return Promise.resolve(false);

    activeDialog = dialog;
    dialog.returnValue = '';
    dialog.showModal();

    return new Promise((resolve) => {
        dialog.addEventListener('close', () => {
            activeDialog = undefined;
            resolve(dialog.returnValue === 'confirm');
        }, { once: true });
    });
}

function prepareDialog(title, message, label, icon, tone = 'primary') {
    const dialog = document.getElementById('site-confirmation');
    if (!dialog || activeDialog) return null;

    dialog.dataset.tone = tone;
    dialog.querySelector('h2').textContent = title;
    dialog.querySelector('[id$="-message"]').textContent = message;
    dialog.querySelector('button[value="confirm"]').textContent = label;
    for (const symbol of dialog.querySelectorAll('[data-dialog-icon]')) {
        symbol.toggleAttribute('hidden', symbol.dataset.dialogIcon !== icon);
    }
    return dialog;
}

export function confirmAction(action, message) {
    const [title, defaultMessage, label, icon, tone] = actions[action] ?? actions.save;
    return openDialog(prepareDialog(title, message ?? defaultMessage, label, icon, tone));
}

export async function requestText(title, value = '') {
    const dialog = prepareDialog(title, 'Masukkan teks yang akan disimpan.', 'Simpan', 'edit');
    if (!dialog) return null;

    const label = document.createElement('label');
    const input = document.createElement('input');
    input.type = 'text';
    input.value = value;
    input.required = true;
    label.textContent = 'Butir misi';
    label.append(input);
    dialog.querySelector('.confirmation-dialog__actions').before(label);
    const answer = openDialog(dialog);
    input.focus();
    const accepted = await answer;
    label.remove();
    return accepted ? input.value.trim() : null;
}

document.addEventListener('click', async (event) => {
    const link = event.target instanceof Element && event.target.closest('a[data-confirm-dialog]');
    if (!link || event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const dialog = document.getElementById(link.dataset.confirmDialog);
    if (!(dialog instanceof HTMLDialogElement)) return;

    event.preventDefault();
    if (await openDialog(dialog)) window.location.assign(link.href);
});

const acceptedForms = new WeakSet();
const handledMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];

document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || event.defaultPrevented || acceptedForms.has(form)) return;

    const isRevampRole = document.body?.matches('.guru-page, .kepala-sekolah-page, .operator-page, .wali-page') ?? false;
    const submitter = event.submitter;
    const isDraft = form.elements.namedItem('status_publikasi')?.value === 'draft';
    const dialogId = (isDraft ? form.dataset.confirmDraftDialog : undefined) ?? form.dataset.confirmDialog;
    const customDialog = document.getElementById(dialogId ?? '');
    let action = submitter?.dataset.confirmAction ?? form.dataset.confirmAction;
    if (action === 'announcement') {
        const status = form.elements.namedItem('status')?.value;
        if (status === 'draft') action = 'draft';
        if (status === 'arsip') action = 'update';
    }
    const method = (form.elements.namedItem('_method')?.value || form.method).toUpperCase();
    const isMutation = handledMethods.includes(method);
    const skipConfirmation = form.id === 'loginForm' || form.hasAttribute('data-skip-confirmation');
    const requiresConfirmation = isRevampRole
        ? Boolean(customDialog)
        : Boolean(customDialog || action || (isMutation && !skipConfirmation));
    if (requiresConfirmation && !customDialog && !document.getElementById('site-confirmation')) return;
    const shouldInlineValidate = isRevampRole
        ? form.hasAttribute('data-inline-validation')
        : (requiresConfirmation || isMutation || form.hasAttribute('data-inline-validation'));
    if (shouldInlineValidate && !validateInlineForm(form)) {
        event.preventDefault();
        event.stopImmediatePropagation();
        return;
    }
    if (!requiresConfirmation) return;

    event.preventDefault();
    event.stopImmediatePropagation();
    const fallback = method === 'DELETE' ? 'delete' : ['PUT', 'PATCH'].includes(method) ? 'update' : 'save';
    const message = submitter?.dataset.confirmMessage ?? form.dataset.confirmMessage;
    const confirmed = await (customDialog ? openDialog(customDialog) : confirmAction(action ?? fallback, message));
    if (!confirmed || !form.isConnected || (submitter && submitter.form !== form)) return;
    if (!form.dispatchEvent(new CustomEvent('confirmation:accepted', { cancelable: true }))) return;

    acceptedForms.add(form);
    try {
        form.requestSubmit(submitter ?? undefined);
    } finally {
        acceptedForms.delete(form);
    }
}, true);

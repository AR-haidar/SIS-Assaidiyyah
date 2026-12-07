import { getFileValidationMessage } from './file-validation';
import { confirmAction } from './confirmation-dialog';
import { notify } from './notifications';

const portal = document.querySelector('[data-tagihan]');

if (portal) {
    const pages = new Map([...portal.querySelectorAll('[data-tagihan-page]')].map((page) => [page.dataset.tagihanPage, page]));
    const invoices = new Map([...portal.querySelectorAll('[data-tagihan-item]')].map((row) => {
        const invoice = JSON.parse(row.dataset.tagihanItem);
        return [invoice.id, { ...invoice, deskripsi: [invoice.jenis, invoice.periode].join(' — ') }];
    }));
    const methodForm = portal.querySelector('[data-metode-form]');
    const methodChoices = methodForm.querySelector('fieldset');
    const continueButton = methodForm.querySelector('button[type="submit"]');
    const resetPaymentForms = new Map();
    let currentInvoice;
    let currentPage;

    for (const form of portal.querySelectorAll('[data-proof-form]')) {
        const page = form.closest('[data-tagihan-page]');
        const fileInput = form.querySelector('input[type="file"]');
        const dropArea = form.querySelector('[data-proof-drop]');
        const preview = form.querySelector('[data-proof-preview]');
        const picture = form.querySelector('[data-proof-image]');
        const image = picture.querySelector('img');
        const fileName = form.querySelector('[data-proof-name]');
        const invalidFileName = dropArea.querySelector('[data-proof-invalid-name]');
        const error = form.querySelector('[data-proof-error]');
        const dateInput = form.querySelector('[data-bill-date]');
        const copyFeedback = form.querySelector('[data-copy-feedback]');
        const copyFallback = form.querySelector('[data-copy-fallback]');
        let imageUrl;

        function showError(message) {
            error.textContent = message;
            error.hidden = !message;
            fileInput.setCustomValidity(message);
            if (message) fileInput.setAttribute('aria-invalid', 'true');
            else fileInput.removeAttribute('aria-invalid');
        }

        function updateProof() {
            if (imageUrl) URL.revokeObjectURL(imageUrl);
            imageUrl = undefined;
            image.removeAttribute('src');
            picture.hidden = true;
            dropArea.hidden = false;
            preview.hidden = true;

            const validationMessage = getFileValidationMessage(fileInput);
            showError(validationMessage);
            const file = fileInput.files[0];
            invalidFileName.textContent = file?.name ?? '';
            invalidFileName.hidden = !validationMessage;
            if (!file || validationMessage) return;

            fileName.textContent = `${file.name} • ${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(Math.max(0.1, file.size / 1024))} KB`;
            if (!file.name.toLowerCase().endsWith('.pdf')) {
                imageUrl = URL.createObjectURL(file);
                image.src = imageUrl;
                picture.hidden = false;
            }
            dropArea.hidden = true;
            preview.hidden = false;
        }

        fileInput.addEventListener('change', updateProof);
        fileInput.addEventListener('invalid', () => {
            if (!fileInput.files.length) {
                error.textContent = 'Pilih bukti pembayaran terlebih dahulu.';
                error.hidden = false;
                fileInput.setAttribute('aria-invalid', 'true');
            }
        });
        image.addEventListener('error', () => { picture.hidden = true; });

        for (const eventName of ['dragover', 'dragleave', 'drop']) {
            dropArea.addEventListener(eventName, (event) => {
                event.preventDefault();
                dropArea.classList.toggle('is-dragging', eventName === 'dragover');
                if (eventName !== 'drop' || !event.dataTransfer.files.length) return;

                const selection = new DataTransfer();
                selection.items.add(event.dataTransfer.files[0]);
                fileInput.files = selection.files;
                updateProof();
            });
        }

        form.querySelector('[data-proof-replace]').addEventListener('click', () => fileInput.click());
        form.querySelector('[data-proof-remove]').addEventListener('click', async () => {
            if (!await confirmAction('remove-proof')) return;
            fileInput.value = '';
            updateProof();
            fileInput.focus();
        });

        resetPaymentForms.set(page.dataset.tagihanPage, () => {
            form.reset();
            updateProof();
            if (dateInput) {
                const today = new Intl.DateTimeFormat('sv-SE', { timeZone: 'Asia/Jakarta' }).format(new Date());
                dateInput.value = today;
                dateInput.max = today;
            }
            if (copyFeedback) {
                copyFeedback.textContent = '';
                copyFallback.hidden = true;
            }
        });

        form.querySelector('button[type="submit"]').disabled = false;
        form.addEventListener('submit', (event) => {
            event.preventDefault();
            notify('success', 'Simulasi konfirmasi berhasil', 'Bukti pembayaran hanya dipratinjau di browser.');
        });

        form.querySelector('[data-copy-amount]')?.addEventListener('click', async () => {
            const amount = String(Number(currentInvoice.nominal));
            try {
                await navigator.clipboard.writeText(amount);
                copyFallback.hidden = true;
                copyFeedback.textContent = 'Nominal disalin.';
            } catch {
                copyFeedback.textContent = 'Salin nominal dari kolom di bawah ini.';
                copyFallback.value = amount;
                copyFallback.hidden = false;
                copyFallback.focus();
                copyFallback.select();
            }
        });
    }

    function showPage(moveFocus) {
        const [section, id, method, ...extra] = location.hash.slice(1).split('/');
        const invoice = section === 'tagihan' ? invoices.get(id) : undefined;
        const canPay = ['belum', 'ditolak'].includes(invoice?.status);
        const validMethod = canPay && resetPaymentForms.has(method);
        const invalidLink = section === 'tagihan' && (!invoice || extra.length || (method && !validMethod));
        const nextPage = invoice ? (validMethod && !extra.length ? method : 'detail') : 'daftar';
        if (invalidLink) history.replaceState(null, '', invoice ? `#tagihan/${invoice.id}` : '#daftar-tagihan');

        if (nextPage === currentPage && invoice === currentInvoice) return;
        resetPaymentForms.get(currentPage)?.();
        resetPaymentForms.get(nextPage)?.();
        if (invoice !== currentInvoice) methodForm.reset();
        if (validMethod) methodForm.elements.metode.value = method;

        currentInvoice = invoice;
        currentPage = nextPage;
        const activePage = pages.get(nextPage);
        for (const page of pages.values()) page.hidden = page !== activePage;

        if (invoice) {
            for (const element of activePage.querySelectorAll('[data-bill-value]')) {
                element.textContent = invoice[element.dataset.billValue] ?? '—';
            }
            for (const element of activePage.querySelectorAll('[data-bill-input]')) {
                element.value = invoice[element.dataset.billInput];
            }
            for (const element of activePage.querySelectorAll('[data-bill-optional]')) {
                element.hidden = !invoice[element.dataset.billOptional];
            }

            if (nextPage === 'detail') {
                activePage.querySelector('[data-bill-status]').dataset.status = invoice.status;
                activePage.querySelector('[data-tagihan-title]').textContent = canPay ? 'Pembayaran Tagihan' : 'Detail Tagihan';
                activePage.querySelector('[data-tagihan-subtitle]').textContent = canPay
                    ? 'Periksa rincian tagihan siswa dan pilih metode pembayaran yang tersedia.'
                    : 'Periksa rincian tagihan dan status pembayarannya.';
                methodChoices.hidden = !canPay;
                continueButton.hidden = !canPay;
            } else {
                activePage.querySelector('[data-back-detail]').href = `#tagihan/${invoice.id}`;
            }
        }

        const heading = activePage.querySelector('h1');
        document.title = `${heading.textContent} — SIS MI Assa'idiyyah`;
        if (moveFocus || nextPage !== 'daftar') {
            heading.focus({ preventScroll: true });
            if (nextPage === 'daftar' && location.hash === '#daftar-tagihan') {
                portal.querySelector('#daftar-tagihan').scrollIntoView();
            } else {
                window.scrollTo(0, 0);
            }
        }
    }

    methodForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (continueButton.hidden || !currentInvoice) return;
        location.hash = `tagihan/${currentInvoice.id}/${methodForm.elements.metode.value}`;
    });
    portal.querySelector('[data-tagihan-filter] select').addEventListener('change', (event) => event.target.form.requestSubmit());
    window.addEventListener('hashchange', () => showPage(true));
    showPage(false);

    const sidebar = document.querySelector('#siswaSidebar');
    const toggle = document.querySelector('#sidebarToggle');
    const compact = matchMedia('(max-width: 768px)');
    function setSidebarExpanded(expanded) {
        sidebar.classList.toggle('collapsed', !expanded);
        sidebar.toggleAttribute('data-sidebar-open', expanded);
        sidebar.inert = !expanded;
        toggle.setAttribute('aria-expanded', String(expanded));
    }
    setSidebarExpanded(!compact.matches);
    compact.addEventListener('change', () => setSidebarExpanded(!compact.matches));
    toggle.addEventListener('click', () => setSidebarExpanded(sidebar.classList.contains('collapsed')));
}

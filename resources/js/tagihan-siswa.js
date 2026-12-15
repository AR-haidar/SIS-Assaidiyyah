import { getFileValidationMessage } from './file-validation';
import { confirmAction } from './confirmation-dialog';

const form = document.querySelector('[data-proof-form]');

if (form) {
    const fileInput = form.elements.bukti_berkas;
    const dropArea = form.querySelector('[data-proof-drop]');
    const preview = form.querySelector('[data-proof-preview]');
    const picture = form.querySelector('[data-proof-image]');
    const image = picture.querySelector('img');
    const fileName = form.querySelector('[data-proof-name]');
    const fileSize = form.querySelector('[data-proof-size]');
    const error = form.querySelector('[data-proof-error]');
    const replace = form.querySelector('[data-proof-replace]');
    const formatter = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 });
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

        const file = fileInput.files[0];
        const message = getFileValidationMessage(fileInput);
        showError(message);
        if (!file || message) return;

        fileName.textContent = file.name;
        fileSize.textContent = file.size >= 1048576
            ? `${formatter.format(file.size / 1048576)} MB`
            : `${formatter.format(file.size / 1024)} KB`;
        if (file.type.startsWith('image/')) {
            imageUrl = URL.createObjectURL(file);
            image.src = imageUrl;
            picture.hidden = false;
        }
        dropArea.hidden = true;
        preview.hidden = false;
        if (document.activeElement === fileInput) replace.focus();
    }

    fileInput.addEventListener('change', updateProof);
    fileInput.addEventListener('invalid', () => {
        if (!fileInput.files.length) showError('Pilih bukti pembayaran terlebih dahulu.');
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

    replace.addEventListener('click', () => fileInput.click());
    form.querySelector('[data-proof-remove]').addEventListener('click', async () => {
        if (!await confirmAction('remove-proof')) return;
        fileInput.value = '';
        updateProof();
        fileInput.focus();
    });

    const copyFeedback = form.querySelector('[data-copy-feedback]');
    const copyFallback = form.querySelector('[data-copy-fallback]');
    form.querySelectorAll('[data-copy-value]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.dataset.copyValue;
            try {
                await navigator.clipboard.writeText(value);
                copyFallback.hidden = true;
                copyFeedback.textContent = button.dataset.copyMessage;
            } catch {
                copyFeedback.textContent = 'Salin dari kolom di bawah ini.';
                copyFallback.value = value;
                copyFallback.hidden = false;
                copyFallback.focus();
                copyFallback.select();
            }
        });
    });
}

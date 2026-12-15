import { getFileValidationMessage } from './file-validation';

const input = document.querySelector('[data-manuscript-input]');
const existing = document.querySelector('[data-manuscript-existing]');

if (input) {
    const preview = document.querySelector('[data-manuscript-preview]');
    const name = preview.querySelector('[data-manuscript-name]');
    const status = preview.querySelector('[data-manuscript-status]');
    const media = preview.querySelector('[data-manuscript-image]');

    input.addEventListener('change', async () => {
        const file = input.files[0];
        media.replaceChildren();
        preview.hidden = !file || Boolean(getFileValidationMessage(input));

        if (existing) {
            existing.hidden = !preview.hidden;
        }

        if (preview.hidden) return;

        name.textContent = file.name;
        const pdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name);
        const size = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(file.size / 1048576);
        const info = `${pdf ? 'PDF' : 'EPUB'} · ${size} MB`;
        status.textContent = `${info} · Memuat pratinjau…`;

        try {
            const image = await (pdf ? previewPdf(file) : previewEpub(file));
            if (input.files[0] !== file) return;

            if (image) media.replaceChildren(image);
            const label = pdf ? 'Halaman pertama' : image ? 'Sampul EPUB' : 'EPUB tanpa sampul pratinjau';
            status.textContent = `${info} · ${label}`;
        } catch {
            if (input.files[0] === file) status.textContent = `${info} · Pratinjau tidak dapat dimuat`;
        }
    });
}

async function previewPdf(file) {
    const [{ getDocument, GlobalWorkerOptions, AnnotationMode }, { default: workerUrl }] = await Promise.all([
        import('pdfjs-dist'),
        import('pdfjs-dist/build/pdf.worker.min.mjs?worker&url'),
    ]);
    GlobalWorkerOptions.workerSrc = workerUrl;
    const task = getDocument({ data: await file.arrayBuffer(), isEvalSupported: false });
    try {
        const book = await task.promise;
        const page = await book.getPage(1);
        const original = page.getViewport({ scale: 1 });
        const viewport = page.getViewport({ scale: 420 / Math.max(original.width, original.height) });
        const canvas = document.createElement('canvas');
        canvas.width = Math.ceil(viewport.width);
        canvas.height = Math.ceil(viewport.height);
        canvas.setAttribute('aria-label', 'Pratinjau halaman pertama PDF');
        await page.render({ canvasContext: canvas.getContext('2d'), viewport, annotationMode: AnnotationMode.DISABLE }).promise;
        return canvas;
    } finally {
        await task.destroy();
    }
}

async function previewEpub(file) {
    const { default: ePub } = await import('epubjs');
    const book = ePub({ replacements: 'none' });
    const opening = book.open(await file.arrayBuffer(), 'binary');
    try {
        await opening;
        const url = await book.coverUrl();
        if (!url) return null;

        const image = new Image();
        image.alt = 'Pratinjau sampul EPUB';
        image.src = url;
        await image.decode();
        return image;
    } finally {
        opening.then(() => book.opened).finally(() => book.destroy()).catch(() => { });
    }
}

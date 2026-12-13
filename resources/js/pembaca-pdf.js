import { AnnotationMode, getDocument, GlobalWorkerOptions } from 'pdfjs-dist';
import workerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?worker&url';

GlobalWorkerOptions.workerSrc = workerUrl;

const reader = document.querySelector('[data-pdf-url]');
const stage = reader.querySelector('.digital-reader-pdf-page');
const canvas = reader.querySelector('[data-pdf-canvas]');
const status = reader.querySelector('[data-pdf-status]');
const errorPanel = reader.querySelector('[data-pdf-error]');
const pageLabel = reader.querySelector('[data-pdf-page]');
const pageTotal = reader.querySelector('[data-pdf-total]');
const picker = reader.querySelector('[data-pdf-picker]');
const target = reader.querySelector('[data-pdf-target]');
const previous = reader.querySelector('[data-pdf-prev]');
const next = reader.querySelector('[data-pdf-next]');
const zoomOut = reader.querySelector('[data-pdf-zoom-out]');
const zoomIn = reader.querySelector('[data-pdf-zoom-in]');
const zoomLabel = reader.querySelector('[data-pdf-zoom]');
const fitButtons = reader.querySelectorAll('[data-pdf-fit]');
const controls = [previous, next, zoomOut, zoomIn, target];
const minZoom = 75;
const maxZoom = 300;

let pdf;
let loadingTask;
let pageNumber = 1;
let zoom = 100;
let fitMode = 'width';
let rendering = false;
let rerender = false;

function showError() {
    status.hidden = true;
    canvas.hidden = true;
    errorPanel.hidden = false;
}

function refreshControls() {
    previous.disabled = pageNumber <= 1;
    next.disabled = pageNumber >= pdf.numPages;
    zoomOut.disabled = zoom <= minZoom;
    zoomIn.disabled = zoom >= maxZoom;
    target.disabled = false;
    for (const button of fitButtons) button.disabled = false;
    target.max = pdf.numPages;
    target.value = pageNumber;
    pageTotal.textContent = pdf.numPages;
    pageLabel.textContent = `Halaman ${pageNumber} dari ${pdf.numPages}`;
    zoomLabel.textContent = `${zoom}%`;
}

async function renderPage() {
    if (!pdf) return;

    if (rendering) {
        rerender = true;
        return;
    }

    rendering = true;
    errorPanel.hidden = true;
    for (const control of controls) control.disabled = true;

    try {
        const page = await pdf.getPage(pageNumber);
        const natural = page.getViewport({ scale: 1 });
        const style = getComputedStyle(stage);
        const width = Math.max(1, stage.clientWidth - parseFloat(style.paddingLeft) - parseFloat(style.paddingRight));
        const height = Math.max(1, stage.clientHeight - parseFloat(style.paddingTop) - parseFloat(style.paddingBottom));
        const maxWidth = parseFloat(style.getPropertyValue('--reader-max-width')) || width;
        const fit = fitMode === 'page'
            ? Math.min(width / natural.width, height / natural.height)
            : Math.min(maxWidth, width) / natural.width;
        const viewport = page.getViewport({ scale: fit * zoom / 100 });
        // Render tajam pada layar biasa sambil membatasi ukuran canvas pada zoom tinggi.
        const pixelRatio = Math.min(2, 4096 / Math.max(viewport.width, viewport.height));

        canvas.width = Math.ceil(viewport.width * pixelRatio);
        canvas.height = Math.ceil(viewport.height * pixelRatio);
        canvas.style.width = `${viewport.width}px`;
        canvas.style.height = `${viewport.height}px`;

        await page.render({
            canvasContext: canvas.getContext('2d'),
            viewport,
            transform: [pixelRatio, 0, 0, pixelRatio, 0, 0],
            annotationMode: AnnotationMode.DISABLE,
        }).promise;

        canvas.hidden = false;
        status.hidden = true;
        error.hidden = true;
    } catch {
        showError();
    } finally {
        rendering = false;

        if (rerender) {
            rerender = false;
            renderPage();
        } else {
            refreshControls();
        }
    }
}

function goToPage(number) {
    if (!pdf || rendering) return;

    if (Number.isInteger(number) && number >= 1 && number <= pdf.numPages && number !== pageNumber) {
        pageNumber = number;
        stage.scrollTo(0, 0);
        renderPage();
    }

    target.value = pageNumber;
}

async function changeZoom(step) {
    if (!pdf || rendering) return;

    const nextZoom = Math.min(maxZoom, Math.max(minZoom, zoom + step));
    const mode = fitMode;
    const before = canvas.getBoundingClientRect();
    const area = stage.getBoundingClientRect();
    const centerX = area.left + stage.clientLeft + stage.clientWidth / 2;
    const centerY = area.top + stage.clientTop + stage.clientHeight / 2;
    const anchorX = Math.max(before.left, Math.min(centerX, before.right));
    const anchorY = Math.max(before.top, Math.min(centerY, before.bottom));

    zoom = nextZoom;
    await renderPage();
    if (canvas.hidden || !before.width || !before.height || zoom !== nextZoom || fitMode !== mode) return;

    const after = canvas.getBoundingClientRect();
    stage.scrollBy(
        after.left + (anchorX - before.left) * after.width / before.width - anchorX,
        after.top + (anchorY - before.top) * after.height / before.height - anchorY,
    );
}

previous.addEventListener('click', () => goToPage(pageNumber - 1));
next.addEventListener('click', () => goToPage(pageNumber + 1));
picker.addEventListener('submit', (event) => {
    event.preventDefault();
    goToPage(target.valueAsNumber);
});
zoomOut.addEventListener('click', () => changeZoom(-25));
zoomIn.addEventListener('click', () => changeZoom(25));
for (const button of fitButtons) {
    button.addEventListener('click', () => {
        fitMode = button.dataset.pdfFit;
        zoom = 100;
        for (const option of fitButtons) option.setAttribute('aria-pressed', option === button);
        stage.scrollTo(0, 0);
        renderPage();
    });
}
new ResizeObserver(renderPage).observe(stage);

async function loadPdf() {
    pdf = undefined;
    errorPanel.hidden = true;
    status.hidden = false;
    for (const control of [...controls, ...fitButtons]) control.disabled = true;

    // Pemuatan baru tetap berjalan jika tugas yang gagal tidak dapat dibersihkan.
    await loadingTask?.destroy().catch(() => {});
    try {
        loadingTask = getDocument({ url: reader.dataset.pdfUrl, isEvalSupported: false });
        pdf = await loadingTask.promise;
        await renderPage();
    } catch {
        showError();
    }
}

reader.querySelector('[data-pdf-retry]').addEventListener('click', () => {
    stage.focus({ preventScroll: true });
    loadPdf();
});
loadPdf();

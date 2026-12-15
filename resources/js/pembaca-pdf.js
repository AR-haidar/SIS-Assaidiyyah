import { AnnotationMode, getDocument, GlobalWorkerOptions } from 'pdfjs-dist';
import workerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?worker&url';

GlobalWorkerOptions.workerSrc = workerUrl;

const reader = document.querySelector('[data-pdf-url]');
const stage = reader.querySelector('.digital-reader-pdf-page');
let canvas = reader.querySelector('[data-pdf-canvas]');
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
let wheelZoom;
let wheelZoomFrame;
let zoomRenderTimer;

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

async function renderPage(keepPreview = false) {
    clearTimeout(zoomRenderTimer);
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

        // Tampilkan pratinjau sampai kanvas tajam selesai dirender.
        const surface = keepPreview ? canvas.cloneNode(false) : canvas;
        surface.width = Math.ceil(viewport.width * pixelRatio);
        surface.height = Math.ceil(viewport.height * pixelRatio);
        surface.style.width = `${viewport.width}px`;
        surface.style.height = `${viewport.height}px`;

        await page.render({
            canvasContext: surface.getContext('2d'),
            viewport,
            transform: [pixelRatio, 0, 0, pixelRatio, 0, 0],
            annotationMode: AnnotationMode.DISABLE,
        }).promise;

        surface.hidden = false;
        if (keepPreview) {
            canvas.replaceWith(surface);
            canvas = surface;
        }
        status.hidden = true;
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
        wheelZoom = undefined;
        stage.scrollTo(0, 0);
        renderPage();
    }

    target.value = pageNumber;
}

function changeZoom(step, point) {
    if (!pdf || rendering || canvas.hidden) return;
    if (!point) wheelZoom = undefined;

    const nextZoom = Math.min(maxZoom, Math.max(minZoom, zoom + step));
    if (nextZoom === zoom) return;

    const before = canvas.getBoundingClientRect();
    const area = stage.getBoundingClientRect();
    const centerX = point?.clientX ?? (area.left + stage.clientLeft + stage.clientWidth / 2);
    const centerY = point?.clientY ?? (area.top + stage.clientTop + stage.clientHeight / 2);
    const anchorX = Math.max(before.left, Math.min(centerX, before.right));
    const anchorY = Math.max(before.top, Math.min(centerY, before.bottom));

    const ratio = nextZoom / zoom;
    zoom = nextZoom;
    canvas.style.width = `${before.width * ratio}px`;
    canvas.style.height = `${before.height * ratio}px`;
    zoomLabel.textContent = `${zoom}%`;

    const after = canvas.getBoundingClientRect();
    stage.scrollBy(
        after.left + (anchorX - before.left) * after.width / before.width - anchorX,
        after.top + (anchorY - before.top) * after.height / before.height - anchorY,
    );

    clearTimeout(zoomRenderTimer);
    if (point) {
        zoomRenderTimer = setTimeout(() => renderPage(true), 140);
    } else {
        renderPage(true);
    }
}

function applyWheelZoom() {
    wheelZoomFrame = undefined;
    if (!wheelZoom || canvas.hidden) return;
    if (rendering) {
        wheelZoomFrame = requestAnimationFrame(applyWheelZoom);
        return;
    }

    const step = Math.round(wheelZoom.level) - zoom;
    if (step) changeZoom(step, wheelZoom);
}

stage.addEventListener('wheel', (event) => {
    // Browser mengirim cubitan touchpad sebagai wheel dengan ctrlKey.
    if (!event.ctrlKey || !pdf || canvas.hidden) return;
    event.preventDefault();
    let unit = 1;
    if (event.deltaMode === WheelEvent.DOM_DELTA_LINE) unit = 16;
    if (event.deltaMode === WheelEvent.DOM_DELTA_PAGE) unit = stage.clientHeight;
    if (!event.deltaY) return;

    const level = (wheelZoom?.level ?? zoom) * Math.exp(-event.deltaY * unit / 100);
    wheelZoom = {
        level: Math.min(maxZoom, Math.max(minZoom, level)),
        clientX: event.clientX,
        clientY: event.clientY,
    };
    wheelZoomFrame ??= requestAnimationFrame(applyWheelZoom);
}, { passive: false });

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
        wheelZoom = undefined;
        zoom = 100;
        for (const option of fitButtons) option.setAttribute('aria-pressed', option === button);
        stage.scrollTo(0, 0);
        renderPage();
    });
}
// Abaikan perubahan ruang dalam saat scrollbar muncul selama zoom.
new ResizeObserver(() => renderPage()).observe(stage, { box: 'border-box' });

async function loadPdf() {
    pdf = undefined;
    wheelZoom = undefined;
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

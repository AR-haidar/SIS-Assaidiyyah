import ePub from 'epubjs';
import '../css/pembaca-epub.css';

const reader = document.querySelector('[data-epub-url]');
const progressKey = 'sis:epub:progress:' + reader.dataset.epubProgressKey;
const find = (name) => reader.querySelector('[data-epub-' + name + ']');
const content = find('content');
const status = find('status');
const errorPanel = find('error');
const imageError = find('image-error');
const toc = find('toc');
const chapter = find('chapter');
const previous = find('prev');
const next = find('next');
const smaller = find('smaller');
const larger = find('larger');
const font = find('font');

let book;
let rendition;
let section;
let target;
let fontSize = 100;
let busy = false;

function lastReadChapter() {
    try {
        const saved = localStorage.getItem(progressKey);
        if (saved && book.spine.get(saved)?.href === saved) return saved;
    } catch {
        // Penyimpanan browser bersifat opsional.
    }
}

async function withDeadline(task) {
    let timer;
    try {
        return await Promise.race([task, new Promise((_, reject) => {
            timer = setTimeout(() => reject(new Error('Waktu pemuatan EPUB habis.')), 20000);
        })]);
    } finally {
        clearTimeout(timer);
    }
}

function protectChapter(doc) {
    const head = doc.querySelector('html > head');
    if (!head || !doc.querySelector('html > body')) {
        throw new Error('Bab EPUB tidak valid.');
    }

    doc.querySelectorAll('script, iframe, frame, object, embed, form, meta[http-equiv], link:not([rel="stylesheet"]), area')
        .forEach((node) => node.remove());
    doc.querySelectorAll('a').forEach((link) => {
        const href = link.getAttribute('href')?.replace(/[\t\r\n]/g, '').trim() ?? '';
        if (/^(?:[a-z][a-z0-9+.-]*:|[/\\])/i.test(href)) {
            link.removeAttribute('href');
        }
        link.removeAttributeNS('http://www.w3.org/1999/xlink', 'href');
        link.removeAttribute('target');
        link.removeAttribute('download');
    });

    const policy = doc.createElementNS(head.namespaceURI, 'meta');
    policy.setAttribute('http-equiv', 'Content-Security-Policy');
    policy.setAttribute('content', "default-src 'none'; img-src blob: data:; style-src 'unsafe-inline' blob: data:; font-src blob: data:; base-uri 'none'; form-action 'none'");
    head.prepend(policy);

    const styles = doc.createElementNS(head.namespaceURI, 'style');
    styles.textContent = 'body { overflow-wrap: anywhere; } img, svg, video { max-width: 100% !important; height: auto !important; }';
    head.append(styles);
}

function addTocEntries(entries, depth = 0) {
    const tocBase = new URL(book.packaging.navPath || book.packaging.ncxPath || '', 'https://epub.invalid/');
    for (const entry of entries) {
        const url = new URL(entry.href, tocBase);
        const href = url.pathname.slice(1) + url.hash;
        const item = url.origin === tocBase.origin && (book.spine.get(href) || book.spine.get(entry.href));
        if (item) {
            const destination = item.href + url.hash;
            toc.add(new Option('\u00a0\u00a0'.repeat(depth) + entry.label.trim(), destination));
        }
        addTocEntries(entry.subitems || [], depth + 1);
    }
}

function updateControls() {
    const unavailable = busy || !errorPanel.hidden || !section;
    previous.disabled = unavailable || !section.prev();
    next.disabled = unavailable || !section.next();
    toc.disabled = unavailable || toc.options.length < 2;
    smaller.disabled = unavailable || fontSize <= 80;
    larger.disabled = unavailable || fontSize >= 200;
}

function showError() {
    content.setAttribute('aria-busy', 'true');
    status.hidden = true;
    imageError.hidden = true;
    errorPanel.hidden = false;
    updateControls();
}

async function display(destination) {
    busy = true;
    target = destination;
    updateControls();
    let rejectDisplay;
    const failed = new Promise((_, reject) => { rejectDisplay = reject; });
    rendition.on('displayError', rejectDisplay);
    try {
        await withDeadline(Promise.race([rendition.display(destination), failed]));
    } catch {
        showError();
    } finally {
        rendition.off('displayError', rejectDisplay);
        busy = false;
        updateControls();
    }
}

async function loadBook() {
    if (busy) return;
    busy = true;
    errorPanel.hidden = true;
    imageError.hidden = true;
    status.hidden = false;
    content.setAttribute('aria-busy', 'true');
    section = null;
    updateControls();

    try {
        book?.destroy();
        rendition = null;
        content.replaceChildren();
        const response = await fetch(reader.dataset.epubUrl, { signal: AbortSignal.timeout(30000), cache: 'no-store' });
        if (!response.ok || response.headers.get('Content-Type') !== 'application/epub+zip') {
            throw new Error('Naskah EPUB tidak tersedia.');
        }

        book = ePub({ replacements: 'blobUrl' });
        await withDeadline(book.open(await response.arrayBuffer(), 'binary'));
        await withDeadline(Promise.all([book.opened, book.loaded.navigation]));
        if (book.packaging.metadata.layout === 'pre-paginated' || book.displayOptions.fixedLayout === 'true'
            || book.spine.spineItems.some((item) => item.properties.includes('rendition:layout-pre-paginated'))) {
            throw new Error('EPUB tata letak tetap belum didukung.');
        }

        toc.options.length = 1;
        addTocEntries(book.navigation.toc);
        if (toc.options.length === 1) {
            book.spine.each((item) => {
                if (item.linear) toc.add(new Option('Bab ' + (item.index + 1), item.href));
            });
        }

        book.spine.hooks.content.register(protectChapter);
        rendition = book.renderTo(content, { flow: 'scrolled-doc', spread: 'none', width: '100%', height: '100%', method: 'srcdoc' });
        rendition.themes.fontSize(fontSize + '%');
        rendition.hooks.content.register(({ document: doc }) => {
            imageError.hidden = true;
            const checkImage = (image) => {
                if (image.localName === 'img' && image.complete && !image.naturalWidth && image.getAttribute('src')) {
                    imageError.hidden = false;
                }
            };
            doc.addEventListener('error', (event) => {
                if (['img', 'image'].includes(event.target.localName)) imageError.hidden = false;
            }, true);
            doc.querySelectorAll('img').forEach(checkImage);
        });
        rendition.on('displayError', () => {
            if (!busy) showError();
        });
        rendition.on('displayed', (item) => {
            section = item;
            if (book.spine.get(target) !== item) target = item.href;
            try {
                localStorage.setItem(progressKey, item.href);
            } catch {
                // Buku tetap bisa dibaca saat penyimpanan browser tidak tersedia.
            }
            const options = Array.from(toc.options).slice(1);
            const entry = options.find((option) => option.value === target)
                ?? options.find((option) => book.spine.get(option.value) === item);
            toc.value = entry?.value ?? '';
            chapter.textContent = entry?.text.trim() || 'Bab ' + (item.index + 1);
            status.hidden = true;
            content.setAttribute('aria-busy', 'false');
            updateControls();
        });
        await display(target ?? lastReadChapter());
    } catch {
        busy = false;
        showError();
    }
}

reader.querySelectorAll('[data-epub-retry]').forEach((button) => button.addEventListener('click', loadBook));
previous.addEventListener('click', () => display(section.prev().href));
next.addEventListener('click', () => display(section.next().href));
toc.addEventListener('change', () => {
    if (toc.value) display(toc.value);
});
for (const [button, step] of [[smaller, -10], [larger, 10]]) {
    button.addEventListener('click', () => {
        fontSize += step;
        rendition.themes.fontSize(fontSize + '%');
        font.value = fontSize + '%';
        updateControls();
    });
}

loadBook();

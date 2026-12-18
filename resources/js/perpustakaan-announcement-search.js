const panel = document.querySelector(
    '[data-pustakawan-announcement-search]'
);

if (panel) {
    const form = panel.querySelector(
        '[data-announcement-filter-form]'
    );

    const results = panel.querySelector(
        '[data-pustakawan-announcement-results]'
    );

    const feedback = panel.querySelector(
        '[data-announcement-feedback]'
    );

    const summary = panel.querySelector(
        '[data-announcement-summary]'
    );

    const tabs = panel.querySelector(
        '[data-announcement-tabs]'
    );

    const input = form.elements.pengumuman_q;
    const category = form.elements.pengumuman_kategori;

    const queryKeys = [
        'pengumuman_q',
        'pengumuman_kategori',
        'pengumuman_halaman',
    ];

    let timer;
    let pending;

    // Mengatur parameter URL.
    function setParam(url, key, value) {
        if (value !== null && value !== '') {
            url.searchParams.set(key, value);
        } else {
            url.searchParams.delete(key);
        }
    }

    // Sinkronisasi filter pengumuman dengan katalog.
    function syncCatalogForm(url) {

        const catalogForm = document.querySelector(
            '[data-catalog-search]'
        );

        if (!catalogForm) return;

        for (const key of queryKeys) {

            catalogForm
                .querySelectorAll(`input[type="hidden"][name="${key}"]`)
                .forEach(element => element.remove());

            const value = url.searchParams.get(key);

            if (value !== null) {

                const hidden = document.createElement('input');

                hidden.type = 'hidden';
                hidden.name = key;
                hidden.value = value;

                catalogForm.appendChild(hidden);
            }
        }
    }

    // Live search dan filter kategori.
    function search(delay = 300, page = null) {

        clearTimeout(timer);
        pending?.abort();

        const request = new AbortController();
        pending = request;

        const url = new URL(window.location.href);
        url.hash = '';

        // Pertahankan pencarian katalog.
        const catalogInput = document.querySelector(
            '[data-catalog-search] input[name="q"]'
        );

        if (catalogInput) {

            const keyword = catalogInput.value.trim();

            form.elements.q.value = keyword;

            setParam(url, 'q', keyword);
        }

        // Bersihkan parameter sebelumnya.
        for (const key of queryKeys) {
            url.searchParams.delete(key);
        }

        setParam(
            url,
            'pengumuman_q',
            input.value.trim()
        );

        setParam(
            url,
            'pengumuman_kategori',
            category.value
        );

        setParam(
            url,
            'pengumuman_halaman',
            page
        );

        feedback.hidden = true;

        results.setAttribute('aria-busy', 'true');

        timer = setTimeout(async () => {

            try {

                const response = await fetch(url.toString(), {
                    method: 'GET',
                    credentials: 'same-origin',

                    headers: {
                        'X-Pustakawan-Announcement-Fragment': '1',
                        Accept: 'text/html',
                    },

                    signal: request.signal,
                });

                if (!response.ok || response.redirected) {
                    throw new Error('Gagal memuat pengumuman');
                }

                const html = await response.text();

                if (request.signal.aborted) return;

                const parsed = new DOMParser()
                    .parseFromString(html, 'text/html');

                const freshResults = parsed.querySelector(
                    '[data-pustakawan-announcement-results]'
                );

                const freshTabs = parsed.querySelector(
                    '[data-announcement-tabs]'
                );

                const freshSummary = parsed.querySelector(
                    '[data-announcement-summary]'
                );

                if (!freshResults || !freshTabs) {
                    throw new Error(
                        'Hasil pengumuman tidak ditemukan'
                    );
                }

                const restoreFocus = tabs.contains(
                    document.activeElement
                );

                // Perbarui daftar pengumuman dan tab.
                results.innerHTML = freshResults.innerHTML;
                tabs.innerHTML = freshTabs.innerHTML;

                if (restoreFocus) {
                    tabs.querySelector('.is-active')
                        ?.focus({ preventScroll: true });
                }

                // Perbarui jumlah pengumuman.
                if (freshSummary && summary) {
                    summary.textContent =
                        freshSummary.textContent;
                }

                // Pertahankan URL katalog terbaru.
                const currentUrl = new URL(
                    window.location.href
                );

                for (const key of queryKeys) {
                    setParam(
                        currentUrl,
                        key,
                        url.searchParams.get(key)
                    );
                }

                history.replaceState(
                    history.state,
                    '',
                    currentUrl.toString()
                );

                syncCatalogForm(currentUrl);

            } catch (error) {

                if (request.signal.aborted) return;

                feedback.textContent =
                    'Pengumuman gagal dimuat. Silakan coba kembali.';

                feedback.hidden = false;

            } finally {

                if (pending === request) {
                    results.setAttribute(
                        'aria-busy',
                        'false'
                    );
                }
            }

        }, delay);
    }

    // Live search ketika mengetik.
    input.addEventListener('input', () => {
        search(300);
    });

    // Pencarian ketika menekan Enter.
    form.addEventListener('submit', event => {
        event.preventDefault();
        search(0);
    });

    // Filter kategori tanpa reload halaman.
    tabs.addEventListener('click', event => {

        const link = event.target.closest(
            '[data-pustakawan-category]'
        );

        if (!link) return;

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) return;

        event.preventDefault();

        category.value =
            link.dataset.pustakawanCategory ?? '';

        search(0);
    });

    // Pagination tanpa reload halaman.
    results.addEventListener('click', event => {

        const link = event.target.closest(
            '[data-announcement-pagination] a[href]'
        );

        if (!link) return;

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) return;

        event.preventDefault();

        const url = new URL(link.href);

        const page = url.searchParams.get(
            'pengumuman_halaman'
        );

        search(0, page);
    });
}
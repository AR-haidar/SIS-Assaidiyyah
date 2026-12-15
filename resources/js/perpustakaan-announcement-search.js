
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

    const input = form.elements.pengumuman_q;
    const category = form.elements.pengumuman_kategori;

    const queryKeys = [
        'pengumuman_q',
        'pengumuman_kategori',
        'pengumuman_halaman',
    ];

    let timer;
    let pending;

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

            if (keyword) {
                url.searchParams.set('q', keyword);
            } else {
                url.searchParams.delete('q');
            }
        }

        // Bersihkan parameter pengumuman sebelumnya.
        for (const key of queryKeys) {
            url.searchParams.delete(key);
        }

        // Kata kunci pengumuman.
        const keyword = input.value.trim();

        if (keyword) {
            url.searchParams.set('pengumuman_q', keyword);
        }

        // Filter kategori pengumuman.
        if (category.value) {
            url.searchParams.set(
                'pengumuman_kategori',
                category.value
            );
        }

        // Pagination pengumuman.
        if (page) {
            url.searchParams.set(
                'pengumuman_halaman',
                page
            );
        }

        timer = setTimeout(async () => {
            feedback.hidden = true;
            results.setAttribute('aria-busy', 'true');

            try {
                const response = await fetch(url.toString(), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'text/html',
                    },
                    signal: request.signal,
                });

                if (!response.ok || response.redirected) {
                    throw new Error('Gagal memuat pengumuman');
                }

                const html = await response.text();

                if (request.signal.aborted) return;

                const parsed = new DOMParser().parseFromString(
                    html,
                    'text/html'
                );

                const freshResults = parsed.querySelector(
                    '[data-pustakawan-announcement-results]'
                );

                if (!freshResults) {
                    throw new Error('Hasil pengumuman tidak ditemukan');
                }

                // Hanya memperbarui hasil pengumuman.
                results.innerHTML = freshResults.innerHTML;

                // Pertahankan parameter katalog terbaru.
                const currentUrl = new URL(
                    window.location.href
                );

                for (const key of queryKeys) {
                    const value = url.searchParams.get(key);

                    if (value !== null) {
                        currentUrl.searchParams.set(key, value);
                    } else {
                        currentUrl.searchParams.delete(key);
                    }
                }

                history.replaceState(
                    history.state,
                    '',
                    currentUrl.toString()
                );

            } catch (error) {
                if (request.signal.aborted) return;

                feedback.textContent =
                    'Pengumuman gagal dimuat. Silakan coba kembali.';

                feedback.hidden = false;

            } finally {
                if (pending === request) {
                    results.setAttribute('aria-busy', 'false');
                }
            }

        }, delay);
    }

    // Live search ketika pengguna mengetik.
    input.addEventListener('input', () => {
        search(300);
    });

    // Filter otomatis ketika kategori berubah.
    category.addEventListener('change', () => {
        search(0);
    });

    // Tombol Terapkan Filter.
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0);
    });

    // Reset pencarian dan kategori.
    const reset = panel.querySelector(
        '[data-announcement-reset]'
    );

    reset?.addEventListener('click', (event) => {
        event.preventDefault();

        input.value = '';
        category.value = '';

        search(0);
    });

    // Pagination tanpa reload halaman.
    results.addEventListener('click', (event) => {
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
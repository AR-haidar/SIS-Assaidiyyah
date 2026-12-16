import { initializeCoverPreviews } from './file-validation';

const form = document.querySelector('[data-catalog-search]');

if (form) {
    const input = form.elements.q;
    const results = document.querySelector('[data-catalog-results]');
    let timeout;
    let pending;

    function search(delay, submitted = false) {
        clearTimeout(timeout);
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(window.location.href);
        const keyword = input.value.trim();
        url.searchParams.delete('page');
        if (keyword) {
            url.searchParams.set('q', keyword);
        } else {
            url.searchParams.delete('q');
        }

        timeout = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Catalog-Fragment': '1', Accept: 'text/html' },
                });
                if (!response.ok || response.redirected) {
                    throw new Error('Failed to load catalog');
                }
                const html = await response.text();
                if (request.signal.aborted) return;

                results.innerHTML = html;
                initializeCoverPreviews(results);
                const currentUrl = new URL(window.location.href);

                currentUrl.searchParams.delete('page');

                if (keyword) {
                    currentUrl.searchParams.set('q', keyword);
                } else {
                    currentUrl.searchParams.delete('q');
                }

                history.replaceState(
                    history.state,
                    '',
                    currentUrl
                );

                const announcementForm = document.querySelector(
                    '[data-announcement-filter-form]'
                );

                if (announcementForm) {
                    announcementForm.elements.q.value = keyword;
                }
            } catch {
                if (submitted && !request.signal.aborted) window.location.assign(url);
            }
        }, delay);
    }

    input.addEventListener('input', () => search(300));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
}

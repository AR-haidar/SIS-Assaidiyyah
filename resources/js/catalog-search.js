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
                history.replaceState(history.state, '', url);
            } catch {
                if (request.signal.aborted) return;
                if (submitted) window.location.assign(url);
                else {
                    const message = document.createElement('p');
                    message.setAttribute('role', 'alert');
                    message.textContent = 'Katalog gagal dimuat. Tekan Enter untuk mencoba lagi.';
                    results.replaceChildren(message);
                }
            }
        }, delay);
    }

    input.addEventListener('input', () => search(300));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
}

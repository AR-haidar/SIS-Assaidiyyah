import { initializeCoverPreviews } from './file-validation';

const form = document.querySelector('[data-book-search]');

if (form) {
    const results = document.querySelector('[data-book-results]');
    let timeout;
    let pending;

    function search(delay, submitted = false) {
        clearTimeout(timeout);
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(form.action);

        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(name, value.trim());
        }

        timeout = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Book-List-Fragment': '1', Accept: 'text/html' },
                });
                if (!response.ok || response.redirected) throw new Error('Failed to load books');

                const html = await response.text();
                if (request.signal.aborted) return;

                results.innerHTML = html;
                initializeCoverPreviews(results);
                history.replaceState(history.state, '', url);
            } catch {
                if (submitted && !request.signal.aborted) window.location.assign(url);
            }
        }, delay);
    }

    form.elements.q.addEventListener('input', () => search(300));
    for (const filter of form.querySelectorAll('select')) {
        filter.addEventListener('change', () => search(0));
    }
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
}

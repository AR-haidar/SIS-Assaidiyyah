const form = document.getElementById('pencarian-kategori');
const notice = document.querySelector('[data-category-notice]');

notice?.showModal();

if (form) {
    const results = document.querySelector('[data-category-results]');
    const count = document.querySelector('[data-category-count]');
    let timer;
    let pending;

    function search(delay, submitted = false) {
        clearTimeout(timer);
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(form.action);

        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(name, value.trim());
        }

        timer = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Category-List-Fragment': '1', Accept: 'text/html' },
                });
                if (!response.ok || response.redirected) throw new Error('Failed to load categories');

                const html = await response.text();
                if (request.signal.aborted) return;

                results.innerHTML = html;
                count.textContent = response.headers.get('X-Category-Total') + ' Item';
                history.replaceState(history.state, '', url);
            } catch {
                if (submitted && !request.signal.aborted) window.location.assign(url);
            }
        }, delay);
    }

    form.elements.q.addEventListener('input', () => search(300));
    form.elements.status.addEventListener('change', () => search(0));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
}

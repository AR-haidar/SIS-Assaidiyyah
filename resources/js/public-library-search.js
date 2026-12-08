const form = document.querySelector('[data-public-library-search]');

if (form) {
    const results = document.querySelector('[data-public-library-results]');
    const categories = form.querySelectorAll('.dlib-category');
    let timer;
    let pending;

    function search(delay, submitted = false) {
        clearTimeout(timer);
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(form.action);
        const category = form.elements.kategori.value;
        const keyword = form.elements.q.value.trim();

        if (keyword) url.searchParams.set('q', keyword);
        if (category) url.searchParams.set('kategori', category);

        timer = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Public-Library-Fragment': '1', Accept: 'text/html' },
                });
                if (!response.ok || response.redirected) throw new Error('Failed to load catalog');

                const html = await response.text();
                if (request.signal.aborted) return;

                results.innerHTML = html;
                for (const button of categories) {
                    button.setAttribute('aria-pressed', String(button.value === category));
                }
                history.replaceState(history.state, '', url);
            } catch {
                if (submitted && !request.signal.aborted) window.location.assign(url);
            }
        }, delay);
    }

    form.elements.q.addEventListener('input', () => search(300));
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
}

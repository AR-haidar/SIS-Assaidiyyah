const panel = document.querySelector('[data-guru-announcement-search]');

if (panel) {
    const form = panel.querySelector('[data-announcement-filter-form]');
    const results = panel.querySelector('[data-guru-announcement-results]');
    const tabs = panel.querySelectorAll('[data-announcement-tab]');
    let timer;
    let pending;

    function search(delay, submitted = false) {
        clearTimeout(timer);
        pending?.abort();
        const request = new AbortController();
        pending = request;
        const url = new URL(form.action);
        url.search = '';
        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(name, value.trim());
        }
        const category = form.elements.category.value || 'all';

        timer = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    signal: request.signal,
                    headers: { 'X-Guru-Announcement-Fragment': '1', Accept: 'text/html' },
                });
                if (!response.ok || response.redirected) throw new Error('Failed to load announcements');

                const html = await response.text();
                if (request.signal.aborted) return;
                results.innerHTML = html;
                for (const tab of tabs) {
                    const active = tab.dataset.announcementTab === category;
                    tab.classList.toggle('active', active);
                    tab.setAttribute('aria-pressed', String(active));
                }
                history.replaceState(history.state, '', url);
            } catch {
                if (submitted && !request.signal.aborted) window.location.assign(url);
            }
        }, delay);
    }

    form.elements.search.addEventListener('input', () => search(300));
    form.addEventListener('change', (event) => {
        if (event.target.matches('select')) search(0, true);
    });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        search(0, true);
    });
    for (const tab of tabs) {
        tab.addEventListener('click', () => {
            const category = tab.dataset.announcementTab;
            form.elements.category.value = category === 'all' ? '' : category;
            search(0, true);
        });
    }
}

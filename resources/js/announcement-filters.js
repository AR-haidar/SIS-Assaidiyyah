document.querySelectorAll('[data-announcement-panel]').forEach(panel => {
    const form = panel.querySelector('[data-announcement-search-form]');
    const rows = Array.from(panel.querySelectorAll('[data-announcement-card]'));
    const tabs = panel.querySelectorAll('[data-announcement-category-tab]');
    const empty = panel.querySelector('[data-announcement-no-match]');
    if (!form || !empty) return;

    function filter() {
        const query = form.elements.search.value.trim().toLocaleLowerCase('id');
        const category = form.elements.category.value;
        let matches = 0;
        rows.forEach(row => {
            const visible = (!category || row.dataset.announcementCard === category)
                && row.textContent.toLocaleLowerCase('id').includes(query);
            row.hidden = !visible;
            matches += Number(visible);
        });
        tabs.forEach(tab => {
            const active = tab.dataset.announcementCategoryTab === (category || 'all');
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-pressed', String(active));
        });
        empty.hidden = matches > 0 || rows.length === 0;
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        filter();
    });
    form.elements.category.addEventListener('change', filter);
    tabs.forEach(tab => tab.addEventListener('click', () => {
        const category = tab.dataset.announcementCategoryTab;
        form.elements.category.value = category === 'all' ? '' : category;
        filter();
    }));
    filter();
});

document.querySelectorAll('[data-portal-table]').forEach(region => {
    const table = region.querySelector('table');
    const controls = region.querySelector('[data-table-controls]');
    if (!table || !controls) return;

    const body = table.tBodies[0];
    const rows = Array.from(body?.querySelectorAll(':scope > tr[data-table-row]') ?? []);
    if (!rows.length) return;

    const search = controls.querySelector('[data-table-search]');
    const previous = controls.querySelector('[data-table-previous]');
    const next = controls.querySelector('[data-table-next]');
    const pageLabel = controls.querySelector('[data-table-page]');
    const summary = controls.querySelector('[data-table-summary]');
    const empty = controls.querySelector('[data-table-empty]');
    const pageSize = previous.closest('nav').hidden ? rows.length : Number(controls.dataset.tableControls) || 10;
    const collator = new Intl.Collator('id', { numeric: true, sensitivity: 'base' });
    const searchableText = new Map(rows.map(row => {
        const cells = Array.from(row.cells).filter(cell => !cell.hasAttribute('data-table-exclude'));
        return [row, cells.map(cell => cell.textContent.trim()).join(' ').toLocaleLowerCase('id')];
    }));
    let page = 1;
    let sortHeader = null;
    let direction = 'ascending';
    let orderedRows = rows;

    function render() {
        const query = search.value.trim().toLocaleLowerCase('id');
        const filtered = orderedRows.filter(row => searchableText.get(row).includes(query));
        const lastPage = Math.max(1, Math.ceil(filtered.length / pageSize));
        page = Math.min(page, lastPage);
        const offset = (page - 1) * pageSize;
        const visible = filtered.slice(offset, offset + pageSize);
        const visibleRows = new Set(visible);

        rows.forEach(row => {
            row.hidden = !visibleRows.has(row);
        });
        summary.textContent = visible.length
            ? `Menampilkan ${offset + 1}–${offset + visible.length} dari ${filtered.length} data`
            : 'Menampilkan 0 data';
        empty.hidden = filtered.length > 0;
        previous.disabled = page === 1;
        next.disabled = page === lastPage;
        pageLabel.textContent = `${page} / ${lastPage}`;
    }

    search.addEventListener('input', () => {
        page = 1;
        render();
    });
    previous.addEventListener('click', () => {
        page -= 1;
        render();
    });
    next.addEventListener('click', () => {
        page += 1;
        render();
    });

    table.querySelectorAll('th[data-table-sort]').forEach(header => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'portal-table-sort';
        button.textContent = header.textContent.trim();
        button.addEventListener('click', () => {
            direction = sortHeader === header && direction === 'ascending' ? 'descending' : 'ascending';
            sortHeader?.removeAttribute('aria-sort');
            sortHeader = header;
            header.setAttribute('aria-sort', direction);
            page = 1;
            const index = header.cellIndex;
            const value = row => row.cells[index]?.dataset.sortValue ?? row.cells[index]?.textContent.trim() ?? '';
            orderedRows = [...rows].sort((first, second) => {
                const comparison = collator.compare(value(first), value(second));
                return direction === 'ascending' ? comparison : -comparison;
            });
            orderedRows.forEach(row => body.append(row));
            render();
        });
        header.replaceChildren(button);
    });

    render();
    controls.hidden = false;
});

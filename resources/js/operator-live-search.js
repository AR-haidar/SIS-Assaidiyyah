// Live search, instant filter, searchable select, & bulk selection lintas peran (Operator, Wali Kelas, Kepala Sekolah, Guru)
function initLiveSearchForms() {
    for (const form of document.querySelectorAll('[data-live-search-form]')) {
        if (form.dataset.liveSearchBound === '1') continue;
        form.dataset.liveSearchBound = '1';

        const targetSelector = form.getAttribute('data-live-target');
        if (!targetSelector) continue;

        const targetSelectors = targetSelector
            .split(',')
            .map((item) => item.trim())
            .filter(Boolean);
        if (targetSelectors.length === 0) continue;

        let debounceTimer = null;
        let activeController = null;
        let requestVersion = 0;

        const executeSearch = async () => {
            const targets = targetSelectors
                .map((sel) => [sel, document.querySelector(sel)])
                .filter(([, el]) => Boolean(el));
            if (targets.length === 0) return;

            const rawAction = form.getAttribute('action') || window.location.pathname;
            let pathname = window.location.pathname;
            try {
                pathname = new URL(rawAction, window.location.origin).pathname;
            } catch {
                pathname = window.location.pathname;
            }

            const url = new URL(pathname, window.location.origin);
            const formData = new FormData(form);

            for (const [key, value] of formData.entries()) {
                const text = String(value).trim();
                if (text !== '' && text !== 'all') {
                    url.searchParams.set(key, text);
                }
            }

            const version = ++requestVersion;
            if (activeController) {
                activeController.abort();
            }
            activeController = new AbortController();

            for (const [, el] of targets) {
                el.style.opacity = '0.6';
                el.style.transition = 'opacity 120ms ease';
            }

            try {
                const response = await fetch(url.toString(), {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'text/html' },
                    signal: activeController.signal,
                });
                if (!response.ok || version !== requestVersion) return;

                const html = await response.text();
                const parsed = new DOMParser().parseFromString(html, 'text/html');

                if (version === requestVersion) {
                    for (const [sel, el] of targets) {
                        const freshTarget = parsed.querySelector(sel);
                        if (freshTarget) {
                            el.innerHTML = freshTarget.innerHTML;
                        }
                    }
                    window.history.replaceState({}, '', url.toString());
                    syncAllBulkToolbars();
                }
            } catch (err) {
                if (err && err.name === 'AbortError') return;
            } finally {
                if (version === requestVersion) {
                    for (const [, el] of targets) {
                        el.style.opacity = '1';
                    }
                }
            }
        };

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            clearTimeout(debounceTimer);
            executeSearch();
        });

        for (const input of form.querySelectorAll('input[type="search"], input[type="text"], input[type="number"]')) {
            input.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(executeSearch, 220);
            });
        }

        for (const control of form.querySelectorAll('select, input[type="date"]')) {
            control.addEventListener('change', () => {
                clearTimeout(debounceTimer);
                executeSearch();
            });
        }
    }
}

// =========================================================================
// Searchable Combobox Dropdown (Atur Penugasan Wali Kelas) — Viewport-safe
// =========================================================================
function closeSearchableBox(box) {
    if (!box) return;
    const popover = box.querySelector('[data-ss-popover]');
    const trigger = box.querySelector('[data-ss-trigger]');
    if (popover) {
        popover.hidden = true;
        popover.style.position = '';
        popover.style.top = '';
        popover.style.left = '';
        popover.style.right = '';
        popover.style.bottom = '';
        popover.style.width = '';
    }
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
    box.classList.remove('is-open');
}

function closeAllSearchableBoxes(exceptBox = null) {
    for (const openBox of document.querySelectorAll('[data-searchable-select].is-open')) {
        if (openBox !== exceptBox) {
            closeSearchableBox(openBox);
        }
    }
}

function positionSearchablePopover(box) {
    const trigger = box.querySelector('[data-ss-trigger]');
    const popover = box.querySelector('[data-ss-popover]');
    if (!trigger || !popover || popover.hidden) return;

    const rect = trigger.getBoundingClientRect();
    const popWidth = Math.min(Math.max(rect.width, 300), window.innerWidth - 24);
    const spaceBelow = window.innerHeight - rect.bottom - 12;
    const spaceAbove = rect.top - 12;
    const openUp = spaceBelow < 240 && spaceAbove > spaceBelow;

    let left = rect.right - popWidth;
    if (left < 12) left = Math.max(12, rect.left);
    if (left + popWidth > window.innerWidth - 12) {
        left = window.innerWidth - popWidth - 12;
    }

    popover.style.position = 'fixed';
    popover.style.zIndex = '9999';
    popover.style.width = `${popWidth}px`;
    popover.style.left = `${left}px`;
    popover.style.right = 'auto';

    if (openUp) {
        popover.style.top = 'auto';
        popover.style.bottom = `${window.innerHeight - rect.top + 6}px`;
    } else {
        popover.style.bottom = 'auto';
        popover.style.top = `${rect.bottom + 6}px`;
    }
}

function filterSearchableOptions(box, keyword) {
    const q = String(keyword || '').trim().toLowerCase();
    const options = box.querySelectorAll('[data-ss-option]');
    const emptyState = box.querySelector('[data-ss-empty]');
    let shown = 0;

    for (const opt of options) {
        const text = (opt.getAttribute('data-ss-text') || opt.textContent || '').toLowerCase();
        const isReset = opt.getAttribute('data-ss-value') === '';
        const matched = q === '' || text.includes(q) || (isReset && q === '');
        opt.hidden = !matched;
        if (matched) shown += 1;
    }
    if (emptyState) {
        emptyState.hidden = shown > 0;
    }
}

function openSearchableBox(box) {
    const trigger = box.querySelector('[data-ss-trigger]');
    const popover = box.querySelector('[data-ss-popover]');
    const searchInput = box.querySelector('[data-ss-search]');
    if (!trigger || !popover) return;

    closeAllSearchableBoxes(box);
    popover.hidden = false;
    trigger.setAttribute('aria-expanded', 'true');
    box.classList.add('is-open');
    positionSearchablePopover(box);

    if (searchInput) {
        searchInput.value = '';
        filterSearchableOptions(box, '');
        requestAnimationFrame(() => searchInput.focus());
    }
}

// Delegasi event untuk Searchable Select (kebal DOM reload dari live search)
document.addEventListener('click', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target) return;

    const trigger = target.closest('[data-ss-trigger]');
    if (trigger) {
        const box = trigger.closest('[data-searchable-select]');
        if (!box) return;
        const popover = box.querySelector('[data-ss-popover]');
        if (popover && popover.hidden) {
            openSearchableBox(box);
        } else {
            closeSearchableBox(box);
        }
        return;
    }

    const option = target.closest('[data-ss-option]');
    if (option) {
        const box = option.closest('[data-searchable-select]');
        if (!box) return;
        const hiddenInput = box.querySelector('[data-ss-value]');
        const labelEl = box.querySelector('[data-ss-label]');
        const value = option.getAttribute('data-ss-value') ?? '';
        const text = option.getAttribute('data-ss-label') || option.textContent.trim();

        if (hiddenInput) hiddenInput.value = value;
        if (labelEl) labelEl.textContent = text;

        for (const item of box.querySelectorAll('[data-ss-option]')) {
            const selected = item === option;
            item.classList.toggle('is-selected', selected);
            item.setAttribute('aria-selected', String(selected));
        }
        closeSearchableBox(box);
        return;
    }

    // Tutup searchable select jika klik di luar
    if (!target.closest('[data-searchable-select]')) {
        closeAllSearchableBoxes();
    }

    // Modal mengambang (floating card) untuk Kelola / Edit Siswa & Baca Pesan
    const opener = target.closest('[data-student-modal-open]');
    if (opener) {
        const dialogId = opener.getAttribute('data-student-modal-open');
        const dialog = dialogId ? document.getElementById(dialogId) : null;
        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }
        return;
    }

    const closer = target.closest('[data-student-modal-close]');
    if (closer) {
        const dialog = closer.closest('dialog');
        if (dialog instanceof HTMLDialogElement && dialog.open) {
            dialog.close();
        }
        return;
    }

    if (event.target instanceof HTMLDialogElement && event.target.classList.contains('op-floating-modal')) {
        event.target.close();
        return;
    }

    // Klik area sel checkbox (.op-check-col) untuk memperluas area klik
    const checkCell = target.closest('.op-check-col');
    if (checkCell && !target.matches('input[type="checkbox"]')) {
        const cb = checkCell.querySelector('input[type="checkbox"]');
        if (cb instanceof HTMLInputElement && !cb.disabled) {
            cb.click();
        }
        return;
    }

    // Tombol Batal Pilih pada bulk toolbar
    const clearBtn = target.closest('[data-bulk-clear]');
    if (clearBtn) {
        const group = clearBtn.getAttribute('data-bulk-clear');
        if (group) {
            for (const cb of document.querySelectorAll(`[data-bulk-item="${group}"], [data-bulk-select-all="${group}"]`)) {
                cb.checked = false;
                cb.indeterminate = false;
            }
            syncBulkToolbar(group);
        }
    }
});

document.addEventListener('input', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (!target || !target.matches('[data-ss-search]')) return;
    const box = target.closest('[data-searchable-select]');
    if (box) filterSearchableOptions(box, target.value);
});

document.addEventListener('keydown', (event) => {
    const target = event.target instanceof Element ? event.target : null;
    if (event.key === 'Escape') {
        const openBoxes = document.querySelectorAll('[data-searchable-select].is-open');
        if (openBoxes.length > 0) {
            const lastTrigger = openBoxes[0].querySelector('[data-ss-trigger]');
            closeAllSearchableBoxes();
            if (lastTrigger instanceof HTMLElement) lastTrigger.focus();
            return;
        }
    }
    if (target && target.matches('[data-ss-search]') && event.key === 'Enter') {
        event.preventDefault();
        const box = target.closest('[data-searchable-select]');
        const firstVisible = box ? [...box.querySelectorAll('[data-ss-option]')].find((opt) => !opt.hidden) : null;
        if (firstVisible instanceof HTMLElement) firstVisible.click();
    }
});

window.addEventListener('scroll', () => {
    for (const openBox of document.querySelectorAll('[data-searchable-select].is-open')) {
        positionSearchablePopover(openBox);
    }
}, true);

window.addEventListener('resize', () => {
    for (const openBox of document.querySelectorAll('[data-searchable-select].is-open')) {
        positionSearchablePopover(openBox);
    }
});

// =========================================================================
// Bulk Selection Delegation (Data Siswa, Pegawai, Pengumuman, Arsip)
// =========================================================================
function syncBulkToolbar(group) {
    const items = [...document.querySelectorAll(`[data-bulk-item="${group}"]`)];
    const selectAll = document.querySelector(`[data-bulk-select-all="${group}"]`);
    const toolbar = document.querySelector(`[data-bulk-toolbar="${group}"]`);
    const countEl = toolbar ? toolbar.querySelector('[data-bulk-count]') : null;
    let checkedCount = 0;

    for (const cb of items) {
        if (cb.checked) checkedCount += 1;
        cb.closest('tr')?.classList.toggle('is-selected', cb.checked);
    }

    if (countEl) countEl.textContent = String(checkedCount);
    if (toolbar) toolbar.hidden = checkedCount === 0;

    if (selectAll) {
        selectAll.checked = items.length > 0 && checkedCount === items.length;
        selectAll.indeterminate = checkedCount > 0 && checkedCount < items.length;
    }
}

function syncAllBulkToolbars() {
    const groups = new Set();
    for (const el of document.querySelectorAll('[data-bulk-toolbar]')) {
        const g = el.getAttribute('data-bulk-toolbar');
        if (g) groups.add(g);
    }
    for (const group of groups) {
        syncBulkToolbar(group);
    }
}

document.addEventListener('change', (event) => {
    const target = event.target;
    if (!(target instanceof HTMLInputElement)) return;

    const allGroup = target.getAttribute('data-bulk-select-all');
    if (allGroup) {
        for (const cb of document.querySelectorAll(`[data-bulk-item="${allGroup}"]`)) {
            cb.checked = target.checked;
        }
        syncBulkToolbar(allGroup);
        return;
    }

    const itemGroup = target.getAttribute('data-bulk-item');
    if (itemGroup) {
        syncBulkToolbar(itemGroup);
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initLiveSearchForms();
        syncAllBulkToolbars();
    });
} else {
    initLiveSearchForms();
    syncAllBulkToolbars();
}

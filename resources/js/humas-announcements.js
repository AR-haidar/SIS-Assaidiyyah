import { confirmAction } from './confirmation-dialog';
import { notify } from './notifications';

const region = document.querySelector('[data-humas-announcements]');
if (region) {
    const storageKey = `sis-humas-announcements-${region.dataset.humasAnnouncements}`;
    const editor = region.querySelector('[data-announcement-editor]');
    const controls = region.querySelector('[data-announcement-controls]');
    const create = region.querySelector('[data-announcement-new]');
    const body = region.querySelector('[data-announcement-rows]');
    const actionTemplate = region.querySelector('[data-announcement-actions]');
    const search = region.querySelector('[data-announcement-search]');
    const category = region.querySelector('[data-announcement-category]');
    const status = region.querySelector('[data-announcement-status]');
    const previous = region.querySelector('[data-announcement-previous]');
    const next = region.querySelector('[data-announcement-next]');
    const pageSize = 10;
    let announcements = [];
    let editingId = null;
    let returnFocus = create;
    let page = 1;

    const gunakanIstilahInfaq = teks => String(teks ?? '').replace(/\bSPP\b/gi, 'Infaq');

    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) ?? '[]');
        if (!Array.isArray(saved)) throw new Error('Format penyimpanan tidak valid');
        announcements = saved.map(item => ({
            ...item,
            judul: gunakanIstilahInfaq(item.judul),
            isi: gunakanIstilahInfaq(item.isi)
        }));
        create.hidden = false;
    } catch {
        notify('error', 'Gagal memuat draf pengumuman', 'Periksa pengaturan penyimpanan browser.');
    }

    function edit(item, trigger) {
        editingId = item?.id ?? null;
        returnFocus = trigger;
        editor.reset();
        editor.querySelector('[data-editor-heading]').textContent = item ? 'Edit Pengumuman' : 'Buat Pengumuman';
        if (item) {
            ['judul', 'kategori', 'nomor', 'isi', 'status'].forEach(field => {
                editor.elements.namedItem(field).value = item[field];
            });
        }
        editor.hidden = false;
        editor.elements.namedItem('judul').focus();
    }

    function closeEditor() {
        editor.hidden = true;
        editingId = null;
        (returnFocus.isConnected ? returnFocus : create).focus();
    }

    function save(items) {
        try {
            localStorage.setItem(storageKey, JSON.stringify(items));
            announcements = items;
            return true;
        } catch {
            notify('error', 'Gagal menyimpan pengumuman', 'Periksa ruang penyimpanan browser dan coba lagi.');
            return false;
        }
    }

    function render() {
        const query = gunakanIstilahInfaq(search.value.trim()).toLocaleLowerCase('id');
        const matches = announcements.filter(item =>
            (!category.value || item.kategori === category.value)
            && (!status.value || item.status === status.value)
            && [item.judul, item.nomor, item.isi].join(' ').toLocaleLowerCase('id').includes(query)
        );
        const lastPage = Math.max(1, Math.ceil(matches.length / pageSize));
        page = Math.min(page, lastPage);
        const start = (page - 1) * pageSize;
        body.replaceChildren();

        matches.slice(start, start + pageSize).forEach(item => {
            const row = body.insertRow();
            const details = document.createElement('details');
            const heading = document.createElement('summary');
            heading.className = 'cursor-pointer font-medium';
            heading.textContent = item.judul;
            const content = document.createElement('p');
            content.className = 'mt-2 max-w-lg whitespace-pre-wrap break-words';
            content.textContent = item.isi;
            details.append(heading, content);
            row.insertCell().append(details);
            [item.kategori, item.nomor || '—', item.status].forEach(value => {
                row.insertCell().textContent = value;
            });
            const actions = actionTemplate.content.firstElementChild.cloneNode(true);
            const editButton = actions.querySelector('[data-announcement-edit]');
            const deleteButton = actions.querySelector('[data-announcement-delete]');
            editButton.addEventListener('click', () => edit(item, editButton));
            deleteButton.addEventListener('click', async () => {
                if (!await confirmAction('local-delete') || !save(announcements.filter(entry => entry.id !== item.id))) return;
                if (editingId === item.id) closeEditor();
                render();
                create.focus();
                notify('success', 'Pengumuman dihapus dari browser');
            });
            row.insertCell().append(actions);
        });

        if (!matches.length) {
            const cell = body.insertRow().insertCell();
            cell.colSpan = 5;
            cell.textContent = announcements.length ? 'Tidak ada pengumuman yang cocok dengan filter.' : 'Belum ada draf pengumuman.';
        }
        region.querySelector('[data-announcement-summary]').textContent = matches.length
            ? `Menampilkan ${start + 1}–${Math.min(start + pageSize, matches.length)} dari ${matches.length} pengumuman`
            : 'Menampilkan 0 pengumuman';
        region.querySelector('[data-announcement-page]').textContent = `${page} / ${lastPage}`;
        previous.disabled = page === 1;
        next.disabled = page === lastPage;
    }

    create.addEventListener('click', () => edit(null, create));
    editor.querySelectorAll('[data-announcement-cancel]').forEach(button => {
        button.addEventListener('click', closeEditor);
    });
    editor.addEventListener('submit', async event => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(editor));
        data.judul = gunakanIstilahInfaq(data.judul.trim());
        data.isi = gunakanIstilahInfaq(data.isi.trim());
        if (!data.judul || !data.isi) {
            notify('error', 'Lengkapi judul dan isi pengumuman');
            editor.elements.namedItem(data.judul ? 'isi' : 'judul').focus();
            return;
        }
        if (!await confirmAction('announcement-preview')) return;
        const id = editingId ?? String(Math.max(0, ...announcements.map(entry => Number(entry.id) || 0)) + 1);
        const item = { ...data, id };
        if (!save([item, ...announcements.filter(entry => entry.id !== item.id)])) return;
        page = 1;
        render();
        closeEditor();
        notify('success', 'Pengumuman tersimpan di browser');
    });

    function resetPage() {
        page = 1;
        render();
    }

    search.addEventListener('input', resetPage);
    category.addEventListener('change', resetPage);
    status.addEventListener('change', resetPage);
    previous.addEventListener('click', () => {
        page -= 1;
        render();
    });
    next.addEventListener('click', () => {
        page += 1;
        render();
    });
    controls.hidden = false;
    render();
}

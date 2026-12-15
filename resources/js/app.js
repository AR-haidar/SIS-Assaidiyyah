import './bootstrap';
import './confirmation-dialog';
import './feedback-toast';
import './inline-validation';
import './catalog-search';
import './book-list-search';
import './manuscript-preview';
import './category-search';
import './guru-announcement-search';
import './notifications';
import './portal-tables';
import './announcement-filters';
import './keuangan-live-search';
import './keuangan-method-choice';
import './dashboard-nav';
import './school-tabs';
import './operator-live-search';

// Tab kategori pengumuman di Dashboard Guru (identik dengan revamp/juan)
for (const group of document.querySelectorAll('.guru-dashboard-page .shared-announcement-tabs')) {
    const tabs = group.querySelectorAll('[data-announcement-tab]');
    for (const button of tabs) {
        button.addEventListener('click', () => {
            for (const tab of tabs) {
                tab.classList.toggle('active', tab === button);
                tab.setAttribute('aria-pressed', String(tab === button));
            }
        });
    }
}

// Dialog detail pengumuman (Guru, Kepala Sekolah, Operator)
document.addEventListener('click', (event) => {
    const trigger = event.target instanceof Element
        ? event.target.closest('[data-announcement-detail]')
        : null;

    if (trigger) {
        const dialog = document.getElementById(trigger.dataset.announcementDetail);
        if (dialog instanceof HTMLDialogElement && !dialog.open) {
            dialog.showModal();
        }
        return;
    }

    if (event.target instanceof HTMLDialogElement
        && event.target.classList.contains('guru-announcement-dialog')) {
        event.target.close();
    }
});

// Live search riwayat absensi Guru
const guruAttendanceSearch = document.querySelector('[data-guru-attendance-search]');
if (guruAttendanceSearch) {
    const rows = [...document.querySelectorAll('[data-guru-attendance-row]')];
    const count = document.querySelector('[data-guru-attendance-count]');
    const empty = document.querySelector('[data-guru-attendance-empty]');
    let timer;

    const applyFilter = () => {
        const query = guruAttendanceSearch.value.trim().toLowerCase();
        let visible = 0;
        for (const row of rows) {
            const match = query === '' || (row.dataset.search ?? '').includes(query);
            row.hidden = !match;
            if (match) {
                visible += 1;
                const number = row.querySelector('td');
                if (number) number.textContent = String(visible);
            }
        }
        if (count) count.textContent = `${visible} data dimuat`;
        if (empty) empty.hidden = visible > 0;
    };

    guruAttendanceSearch.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(applyFilter, 100);
    });
    applyFilter();
}

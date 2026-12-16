import './bootstrap';
import './confirmation-dialog';
import './feedback-toast';
import './inline-validation';
import './catalog-search';
import './book-list-search';
import './manuscript-preview';
import './category-search';
import './guru-announcement-search';
import './perpustakaan-announcement-search';
import './notifications';
import './portal-tables';
import './announcement-filters';
import './keuangan-live-search';
import './keuangan-method-choice';
import './keuangan-qris-validator';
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

// Floating tooltip anti-tertimpa & anti-terpotong untuk grafik Kepala Sekolah & Wali Kelas
(() => {
    const selector = '.ks-chart-bar[data-tooltip]:not(.is-empty), .wali-bar[data-tooltip]:not(.is-zero)';
    let tip = null;
    let activeBar = null;

    const ensureTip = () => {
        if (!tip) {
            tip = document.createElement('div');
            tip.className = 'chart-floating-tooltip';
            tip.setAttribute('role', 'tooltip');
            document.body.appendChild(tip);
        }
        return tip;
    };

    const showTip = (bar) => {
        const text = bar.getAttribute('data-tooltip');
        if (!text) return;
        activeBar = bar;
        const el = ensureTip();
        el.textContent = text;
        el.classList.add('is-visible');

        const rect = bar.getBoundingClientRect();
        const tipRect = el.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const left = Math.min(
            Math.max(10, centerX - tipRect.width / 2),
            window.innerWidth - tipRect.width - 10,
        );
        const topAbove = rect.top - tipRect.height - 10;
        const top = topAbove >= 10 ? topAbove : rect.bottom + 10;

        el.style.left = `${left}px`;
        el.style.top = `${top}px`;
    };

    const hideTip = () => {
        activeBar = null;
        if (tip) tip.classList.remove('is-visible');
    };

    document.addEventListener('mouseover', (event) => {
        const bar = event.target instanceof Element ? event.target.closest(selector) : null;
        if (bar) {
            showTip(bar);
        } else if (activeBar) {
            hideTip();
        }
    });

    document.addEventListener('mouseout', (event) => {
        if (!activeBar) return;
        const related = event.relatedTarget instanceof Element ? event.relatedTarget.closest(selector) : null;
        if (!related) hideTip();
    });

    document.addEventListener('focusin', (event) => {
        const bar = event.target instanceof Element ? event.target.closest(selector) : null;
        if (bar) showTip(bar);
    });

    document.addEventListener('focusout', (event) => {
        const bar = event.target instanceof Element ? event.target.closest(selector) : null;
        if (bar) hideTip();
    });

    window.addEventListener('scroll', hideTip, true);
    window.addEventListener('resize', hideTip);
})();

// Auto-dismiss banner notifikasi sukses (hilang halus setelah 5,5 detik, jeda saat di-hover)
(() => {
    const isScopedRole = document.body.matches('.operator-page, .kepala-sekolah-page, .guru-page, .wali-page, .keuangan-page, .humas-page, .siswa-student-page');
    if (!isScopedRole) return;

    const selector = [
        '.op-alert.is-success[role="status"]',
        '.ks-status-alert.is-success[role="status"]',
        '.keuangan-status-alert.is-success[role="status"]',
        '.siswa-status-alert.is-success[role="status"]',
        '.dd-alert-status[role="status"]',
        '.spp-alert-status[role="status"]',
        '.tagihan-alert[role="status"]:not(.is-error)',
        '.hm-alert-success[role="status"]',
        '.hm-kontak-status[role="status"]',
        '.hm-form-message[role="status"]',
        '.ds-alert--success[role="status"]',
        '.wali-alert--ok[role="status"]',
        '.operator-alert-box.status[role="status"]',
        '.lp-preview-toast[role="status"]',
        '[role="status"].bg-emerald-50',
    ].join(', ');

    const DELAY_MS = 5500;

    document.querySelectorAll(selector).forEach((banner) => {
        if (!(banner instanceof HTMLElement) || banner.dataset.noAutoDismiss !== undefined) return;

        let timerId = null;
        let dismissed = false;

        const dismiss = () => {
            if (dismissed) return;
            dismissed = true;

            const currentHeight = banner.offsetHeight;
            banner.style.boxSizing = 'border-box';
            banner.style.overflow = 'hidden';
            banner.style.maxHeight = `${currentHeight}px`;
            banner.style.transition = 'opacity 0.35s ease, transform 0.35s ease, max-height 0.35s ease, margin 0.35s ease, padding 0.35s ease, border-width 0.35s ease';

            requestAnimationFrame(() => {
                banner.style.opacity = '0';
                banner.style.transform = 'translateY(-6px)';
                banner.style.maxHeight = '0px';
                banner.style.marginTop = '0px';
                banner.style.marginBottom = '0px';
                banner.style.paddingTop = '0px';
                banner.style.paddingBottom = '0px';
                banner.style.borderWidth = '0px';
            });

            window.setTimeout(() => {
                banner.remove();
            }, 380);
        };

        const startTimer = () => {
            if (dismissed) return;
            window.clearTimeout(timerId);
            timerId = window.setTimeout(dismiss, DELAY_MS);
        };

        banner.addEventListener('mouseenter', () => window.clearTimeout(timerId));
        banner.addEventListener('mouseleave', startTimer);

        startTimer();
    });
})();

import './bootstrap';
import './confirmation-dialog';
import './inline-validation';
import './dashboard-nav';
import './catalog-search';
import './book-list-search';
import './category-search';

for (const group of document.querySelectorAll('.guru-dashboard-page .shared-announcement-tabs, .wali-dashboard .shared-announcement-tabs')) {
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

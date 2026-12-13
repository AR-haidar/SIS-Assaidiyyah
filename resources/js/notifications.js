const stack = document.querySelector('[data-notification-stack]');
const storageKey = 'sis-notifikasi-pindah-halaman';

export function notify(type, title, message = '') {
    const template = document.querySelector(`template[data-notification-template="${type}"]`);
    if (!stack || !template) return;

    const card = template.content.firstElementChild.cloneNode(true);
    card.querySelector('[data-notification-title]').textContent = title;
    const description = card.querySelector('[data-notification-message]');
    description.textContent = message;
    description.hidden = !message;
    stack.prepend(card);
    while (stack.childElementCount > 4) stack.lastElementChild.remove();
}

export function notifyOnNavigation(type, title, message = '') {
    sessionStorage.setItem(storageKey, JSON.stringify({ type, title, message }));
}

if (stack) {
    const pending = sessionStorage.getItem(storageKey);
    if (pending) {
        sessionStorage.removeItem(storageKey);
        const { type, title, message } = JSON.parse(pending);
        notify(type, title, message);
    }

    stack.addEventListener('click', (event) => {
        if (event.target.closest('[data-notification-close]')) event.target.closest('.notification-card').remove();
    });

    const offlineTemplate = document.querySelector('[data-offline-notification]');
    if (offlineTemplate) {
        const offline = offlineTemplate.content.firstElementChild.cloneNode(true);
        const retry = offline.querySelector('[data-notification-retry]');
        const offlineMessage = offline.querySelector('[data-notification-message]');
        const updateConnection = () => navigator.onLine ? offline.remove() : stack.prepend(offline);
        window.addEventListener('offline', updateConnection);
        window.addEventListener('online', updateConnection);
        retry.addEventListener('click', async () => {
            retry.disabled = true;
            try {
                const url = new URL('.', location.origin);
                await fetch(url, { method: 'HEAD', cache: 'no-store', signal: AbortSignal.timeout(5000) });
                offline.remove();
            } catch {
                offlineMessage.textContent = 'Server masih belum dapat dihubungi. Periksa koneksi lalu coba lagi.';
            } finally {
                retry.disabled = false;
            }
        });
        updateConnection();
    }
}

const toggle = document.querySelector('#sidebarToggle');
const sidebar = document.querySelector('.siswa-sidebar');

if (toggle && sidebar && !sidebar.contains(toggle)) {
    const mobile = matchMedia('(max-width: 768px)');
    toggle.setAttribute('aria-controls', sidebar.id);

    function setOpen(open) {
        if (!open && sidebar.contains(document.activeElement)) toggle.focus();
        sidebar.classList.toggle('collapsed', !open);
        sidebar.inert = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
    }

    setOpen(!mobile.matches);
    mobile.addEventListener('change', () => setOpen(!mobile.matches));
    toggle.addEventListener('click', () => {
        setOpen(sidebar.inert);
        if (mobile.matches && !sidebar.inert) sidebar.querySelector('a[href]')?.focus();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && mobile.matches && !sidebar.inert && !document.querySelector('dialog[open]')) {
            setOpen(false);
            toggle.focus();
        }
    });
    document.addEventListener('click', event => {
        if (mobile.matches && !sidebar.inert && !sidebar.contains(event.target) && !toggle.contains(event.target) && !event.target.closest('dialog')) setOpen(false);
    });
}

<script>
    (function() {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebarId = toggleBtn?.getAttribute('aria-controls');
        const sidebar = document.getElementById(sidebarId);
        const backdrop = document.getElementById(sidebarId + 'Backdrop');
        const main = document.querySelector('main');
        if (!sidebar || !backdrop || !main) return;

        const menuName = @js($menuName);
        const compactViewport = window.matchMedia('(width < 1024px)');

        function setSidebarOpen(open) {
            const isOpen = compactViewport.matches && open;
            if (compactViewport.matches && !isOpen && sidebar.contains(document.activeElement)) {
                toggleBtn.focus();
            }

            sidebar.classList.toggle('is-open', isOpen);
            sidebar.inert = compactViewport.matches && !isOpen;
            backdrop.classList.toggle('is-open', isOpen);
            main.inert = isOpen;
            toggleBtn.setAttribute('aria-expanded', String(isOpen));
            const label = (isOpen ? 'Tutup menu ' : 'Buka menu ') + menuName;
            toggleBtn.setAttribute('aria-label', label);
            toggleBtn.title = label;
        }

        toggleBtn.addEventListener('click', () => setSidebarOpen(!sidebar.classList.contains('is-open')));
        backdrop.addEventListener('click', () => setSidebarOpen(false));
        compactViewport.addEventListener('change', () => setSidebarOpen(false));

        sidebar.addEventListener('click', (event) => {
            if (event.target.closest('a[href]') && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
                setSidebarOpen(false);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && sidebar.classList.contains('is-open') && !document.querySelector('dialog[open]')) {
                setSidebarOpen(false);
                toggleBtn.focus();
            }
        });

        setSidebarOpen(false);
    })();
</script>

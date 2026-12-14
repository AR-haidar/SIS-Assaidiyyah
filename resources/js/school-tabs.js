for (const group of document.querySelectorAll('[data-school-tabs]')) {
    const list = group.querySelector('[data-school-tablist]');
    const tabs = [...list.querySelectorAll('a')];
    const panels = [...group.querySelectorAll('[data-school-panel]')];

    if (tabs.length !== 3 || panels.length !== tabs.length
        || tabs.some((tab, index) => tab.hash !== `#${panels[index].id}`)) continue;

    const activate = (index, focus = false) => {
        tabs.forEach((tab, position) => {
            const selected = position === index;
            tab.setAttribute('aria-selected', String(selected));
            tab.tabIndex = selected ? 0 : -1;
            panels[position].hidden = !selected;
        });
        list.style.setProperty('--school-tab-index', String(index));
        if (focus) tabs[index].focus();
    };

    tabs.forEach((tab, index) => {
        tab.setAttribute('role', 'tab');
        tab.setAttribute('aria-controls', panels[index].id);
        panels[index].setAttribute('role', 'tabpanel');
        panels[index].setAttribute('aria-labelledby', tab.id);
        panels[index].tabIndex = 0;
        tab.addEventListener('click', (event) => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            activate(index);
        });
        tab.addEventListener('keydown', (event) => {
            let next;
            switch (event.key) {
                case 'ArrowRight': next = (index + 1) % tabs.length; break;
                case 'ArrowLeft': next = (index + tabs.length - 1) % tabs.length; break;
                case 'Home': next = 0; break;
                case 'End': next = tabs.length - 1; break;
                case ' ': next = index; break;
                default: return;
            }
            event.preventDefault();
            activate(next, true);
        });
    });

    const selectHash = () => activate(Math.max(0, tabs.findIndex((tab) => tab.hash === window.location.hash)));
    list.setAttribute('role', 'tablist');
    list.setAttribute('aria-orientation', 'horizontal');
    selectHash();
    list.setAttribute('data-enhanced', '');
    window.addEventListener('hashchange', selectHash);
}

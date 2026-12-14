import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';

const element = (id) => Object.assign(new EventTarget(), {
    id,
    attributes: {},
    setAttribute(name, value) { this.attributes[name] = value; },
    focus() { this.focused = true; },
});
const panels = ['identity', 'contact', 'vision'].map((name) => element(`school-${name}`));
const tabs = panels.map((panel) => Object.assign(element(`${panel.id}-tab`), { hash: `#${panel.id}` }));
const list = Object.assign(element('list'), {
    querySelectorAll: () => tabs,
    style: { setProperty(name, value) { this[name] = value; } },
});
const group = {
    querySelector: () => list,
    querySelectorAll: () => panels,
};
const window = Object.assign(new EventTarget(), { location: { hash: '#school-contact' } });
const source = readFileSync(new URL('../resources/js/school-tabs.js', import.meta.url), 'utf8');
runInNewContext(source, { document: { querySelectorAll: () => [group] }, window });

function selected(index) {
    assert.equal(list.attributes.role, 'tablist');
    assert.equal(list.style['--school-tab-index'], String(index));
    tabs.forEach((tab, position) => {
        assert.equal(tab.attributes.role, 'tab');
        assert.equal(tab.attributes['aria-controls'], panels[position].id);
        assert.equal(tab.attributes['aria-selected'], String(position === index));
        assert.equal(tab.tabIndex, position === index ? 0 : -1);
        assert.equal(panels[position].hidden, position !== index);
        assert.equal(panels[position].attributes.role, 'tabpanel');
        assert.equal(panels[position].attributes['aria-labelledby'], tab.id);
        assert.equal(panels[position].tabIndex, 0);
    });
}
function key(index, key, expected) {
    const event = Object.assign(new Event('keydown', { cancelable: true }), { key });
    tabs[index].dispatchEvent(event);
    assert.equal(event.defaultPrevented, true);
    assert.equal(tabs[expected].focused, true);
    selected(expected);
}
selected(1);
key(1, 'ArrowRight', 2);
key(2, 'ArrowRight', 0);
key(0, 'ArrowLeft', 2);
key(2, 'Home', 0);
key(0, 'End', 2);
key(2, ' ', 2);
tabs[1].dispatchEvent(new Event('click', { cancelable: true }));
selected(1);
const modified = Object.assign(new Event('click', { cancelable: true }), { ctrlKey: true });
tabs[0].dispatchEvent(modified);
assert.equal(modified.defaultPrevented, false);
selected(1);
const tabKey = Object.assign(new Event('keydown', { cancelable: true }), { key: 'Tab' });
tabs[1].dispatchEvent(tabKey);
assert.equal(tabKey.defaultPrevented, false);
window.location.hash = '#school-vision';
window.dispatchEvent(new Event('hashchange'));
selected(2);
window.location.hash = '#unknown';
window.dispatchEvent(new Event('hashchange'));
selected(0);
runInNewContext(source, { document: { querySelectorAll: () => [] } });

const view = readFileSync(new URL('../resources/views/kepala-sekolah/data-sekolah.blade.php', import.meta.url), 'utf8');
assert.equal((view.match(/data-school-panel>/g) ?? []).length, 3);
assert.doesNotMatch(view, /<input|<form|<fieldset|\bold\(|\bdisabled\b|\bhidden\b(?=\s*data-school-panel)/);
assert.match(view, /prefers-reduced-motion/);
assert.match(view, /focus-visible/);
assert.match(view, /kepala\.sekolah\.berkas/);
assert.match(view, /Belum diisi/);

import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { runInNewContext } from 'node:vm';

const tabs = Array.from({ length: 4 }, () => Object.assign(new EventTarget(), {
    classList: { toggle(name, active) { assert.equal(name, 'active'); this.active = active; } },
    setAttribute(name, value) { assert.equal(name, 'aria-pressed'); this.pressed = value; },
}));
const document = { querySelectorAll(selector) {
    assert.deepEqual(selector.split(', '), ['.guru-dashboard-page .shared-announcement-tabs', '.wali-dashboard .shared-announcement-tabs']);
    return [{ querySelectorAll: () => tabs }];
} };
const source = readFileSync(new URL('../resources/js/app.js', import.meta.url), 'utf8');
runInNewContext(source.replace(/^import '.*';$/gm, ''), { document });
for (const index of [0, 2, 2, 1, 3, 0]) {
    tabs[index].dispatchEvent(new Event('click'));
    tabs.forEach((tab, i) => {
        assert.equal(tab.classList.active, i === index);
        assert.equal(tab.pressed, String(i === index));
    });
}

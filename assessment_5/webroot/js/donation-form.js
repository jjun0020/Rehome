'use strict';

(() => {
    const container = document.getElementById('items-container');
    const add = document.getElementById('add-item');
    const template = document.getElementById('item-template');
    const announcement = document.getElementById('item-announcement');
    if (!container || !add || !template) return;

    function update() {
        const cards = [...container.querySelectorAll('[data-item]')];
        cards.forEach((card, index) => {
            card.querySelector('[data-item-number]').textContent = String(index + 1);
            card.querySelector('[data-remove]').hidden = cards.length === 1;
            card.querySelector('[data-remove]').setAttribute('aria-label', `Remove item ${index + 1}`);
            card.querySelectorAll('input, select, textarea, label, [id], [aria-describedby]').forEach(element => {
                for (const attribute of ['name', 'id', 'for', 'aria-describedby']) {
                    const value = element.getAttribute(attribute);
                    if (value !== null) {
                        element.setAttribute(attribute, value
                            .replace(/items\[(?:\d+|__INDEX__)\]/g, `items[${index}]`)
                            .replace(/item-(?:\d+|__INDEX__)-/g, `item-${index}-`));
                    }
                }
            });
        });
        add.disabled = cards.length >= 5;
    }

    add.addEventListener('click', () => {
        if (container.querySelectorAll('[data-item]').length >= 5) return;
        const fragment = template.content.cloneNode(true);
        container.append(fragment);
        update();
        const last = container.lastElementChild;
        last.querySelector('select, input, textarea').focus();
        announcement.textContent = `Item ${container.children.length} added.`;
    });

    container.addEventListener('click', event => {
        const button = event.target.closest('[data-remove]');
        if (!button || container.querySelectorAll('[data-item]').length <= 1) return;
        button.closest('[data-item]').remove();
        update();
        add.focus();
        announcement.textContent = `Item removed. ${container.children.length} items remaining.`;
    });
    update();
    document.getElementById('error-summary')?.focus();
})();

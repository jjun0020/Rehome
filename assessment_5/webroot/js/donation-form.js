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

(() => {
    const form = document.getElementById('donation-form');
    if (!form) return;

    let submitting = false;

    function messages(value) {
        if (typeof value === 'string') return [value];
        if (!value || typeof value !== 'object') return [];
        return Object.values(value).flatMap(messages);
    }

    function clearErrors() {
        form.querySelectorAll('.field-error').forEach(node => node.remove());

        form.querySelectorAll('[aria-invalid]').forEach(input => {
            input.removeAttribute('aria-invalid');

            const ids = (input.getAttribute('aria-describedby') || '')
                .split(/\s+/)
                .filter(id => id && document.getElementById(id));

            if (ids.length) {
                input.setAttribute('aria-describedby', ids.join(' '));
            } else {
                input.removeAttribute('aria-describedby');
            }
        });

        document.getElementById('error-summary')?.remove();
    }

    function showErrors(errors) {
        clearErrors();

        const general = [];

        function fieldError(name, errors) {
            const input = Array.from(form.elements).find(element =>
                element.name === name && element.type !== 'hidden'
            );

            const field = input?.closest('.field');

            if (!field) {
                general.push(...messages(errors));
                return;
            }

            const paragraph = document.createElement('p');
            paragraph.className = 'field-error';
            paragraph.id = `${input.id}-error`;
            paragraph.textContent = messages(errors).join(' ');

            input.setAttribute('aria-invalid', 'true');
            input.setAttribute(
                'aria-describedby',
                [
                    input.getAttribute('aria-describedby'),
                    paragraph.id,
                ].filter(Boolean).join(' ')
            );

            field.appendChild(paragraph);
        }

        Object.entries(errors).forEach(([key, value]) => {
            if (key === '_form') {
                general.push(...messages(value));
            } else if (key === 'items') {
                Object.entries(value).forEach(([index, itemErrors]) => {
                    if (!/^\d+$/.test(index)) {
                        general.push(...messages(itemErrors));
                        return;
                    }

                    Object.entries(itemErrors).forEach(([field, errors]) => {
                        fieldError(`items[${index}][${field}]`, errors);
                    });
                });
            } else {
                fieldError(key, value);
            }
        });

        const summary = document.createElement('div');
        summary.id = 'error-summary';
        summary.className = 'error-summary';
        summary.setAttribute('role', 'alert');
        summary.tabIndex = -1;

        const heading = document.createElement('strong');
        heading.textContent = 'Please check your offer.';
        summary.appendChild(heading);

        const explanation = document.createElement('p');
        explanation.textContent =
            'Correct the errors below. Your selected photos have been kept.';
        summary.appendChild(explanation);

        general.forEach(text => {
            const paragraph = document.createElement('p');
            paragraph.textContent = text;
            summary.appendChild(paragraph);
        });

        form.before(summary);
        summary.focus();
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (submitting) return;

        submitting = true;

        const button = form.querySelector('button[type="submit"]');
        const data = new FormData(form);

        if (button) button.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const result = await response.json();

            if (response.status === 422 && result.errors) {
                showErrors(result.errors);
                return;
            }

            if (!response.ok || !result.success) {
                throw new Error('Unexpected response');
            }

            clearErrors();

            // Show confirmation and keep the form available.
            document.getElementById('donation-success')?.remove();

            const confirmation = document.createElement('div');
            confirmation.id = 'donation-success';
            confirmation.className = 'message success';
            confirmation.setAttribute('role', 'status');
            confirmation.tabIndex = -1;
            confirmation.textContent = result.message;

            form.before(confirmation);

// Clear the submitted details and photos.
            form.reset();

// Keep only the first item.
            const container = document.getElementById('items-container');

            container.querySelectorAll('[data-item]').forEach((card, index) => {
                if (index > 0) card.remove();
            });

            const firstCard = container.querySelector('[data-item]');

            if (firstCard) {
                firstCard.querySelector('[data-item-number]').textContent = '1';
                firstCard.querySelector('[data-remove]').hidden = true;
            }

            document.getElementById('add-item').disabled = false;

            const announcement = document.getElementById('item-announcement');
            if (announcement) announcement.textContent = '';

            confirmation.focus();
        } catch (error) {
            showErrors({
                _form: {
                    request:
                        'We could not confirm whether your offer was submitted. '
                        + 'Your details and photos are still selected. '
                        + 'Check with ReHome before retrying if the connection failed.',
                },
            });
        } finally {
            submitting = false;
            if (button) button.disabled = false;
        }
    });
})();

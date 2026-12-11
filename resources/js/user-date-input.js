// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * A browser draws a date input in the format of its own language and ignores the format chosen in
 * the preferences. Every date input is therefore kept, hidden, as the holder of the value (the
 * form, Alpine and the server still read year-month-day from it) and a text field in the chosen
 * format is drawn beside it.
 */
const numericOrders = { 'd/m/Y': ['d', 'm', 'y'], 'm/d/Y': ['m', 'd', 'y'], 'Y-m-d': ['y', 'm', 'd'] };

const pad = (number) => String(number).padStart(2, '0');

const isRealDate = (year, month, day) => {
    const date = new Date(Date.UTC(year, month - 1, day));

    return year >= 1000 && date.getUTCFullYear() === year && date.getUTCMonth() === month - 1 && date.getUTCDate() === day;
};

const monthNames = (language) => {
    const formatter = new Intl.DateTimeFormat(language, { calendar: 'gregory', month: 'long', timeZone: 'UTC' });

    return Array.from({ length: 12 }, (_, index) => formatter.format(new Date(Date.UTC(2000, index, 1))));
};

const readerFor = (format, language) => {
    if (format === 'j F Y') {
        const normalize = (name) => name.toLocaleLowerCase(language).replace(/\s+/gu, ' ');
        const names = monthNames(language).map(normalize);

        return (text) => {
            const match = text.trim().match(/^(\d{1,2})\s+(.+?)\.?\s+(\d{4})$/u);

            if (! match) {
                return null;
            }

            const word = normalize(match[2]);
            let month = names.indexOf(word) + 1;

            if (month === 0 && word.length >= 3) {
                const matches = names.filter((name) => name.startsWith(word));
                month = matches.length === 1 ? names.indexOf(matches[0]) + 1 : 0;
            }

            return month > 0 && isRealDate(Number(match[3]), month, Number(match[1]))
                ? `${match[3]}-${pad(month)}-${pad(Number(match[1]))}`
                : null;
        };
    }

    const order = numericOrders[format] ?? numericOrders['Y-m-d'];

    return (text) => {
        const match = text.trim().match(/^(\d{1,4})\D+(\d{1,2})\D+(\d{1,4})$/);

        if (! match) {
            return null;
        }

        const parts = Object.fromEntries(order.map((key, index) => [key, Number(match[index + 1])]));

        return isRealDate(parts.y, parts.m, parts.d) ? `${parts.y}-${pad(parts.m)}-${pad(parts.d)}` : null;
    };
};

const writerFor = (format, language) => {
    const names = monthNames(language);

    return (iso) => {
        const [year, month, day] = iso.split('-');

        if (format === 'j F Y') {
            return `${Number(day)} ${names[Number(month) - 1]} ${year}`;
        }

        const parts = { d: day, m: month, y: year };

        return (numericOrders[format] ?? numericOrders['Y-m-d']).map((key) => parts[key]).join(format === 'Y-m-d' ? '-' : '/');
    };
};

const valueSetter = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');

const enhance = (native, settings) => {
    const { read, write, invalidMessage, example, inputMode } = settings;
    const text = document.createElement('input');
    let typing = false;

    text.type = 'text';
    text.className = native.className;
    text.placeholder = example;
    text.autocomplete = 'off';
    text.inputMode = inputMode;
    text.dataset.userDateText = '';
    text.setAttribute('data-1p-ignore', '');

    const showValue = () => {
        if (! typing) {
            text.value = native.value === '' ? '' : write(native.value);
        }

        text.setCustomValidity('');
        text.setCustomValidity(native.validationMessage);
    };

    const mirror = () => {
        if (native.hasAttribute('required')) {
            text.required = true;
            native.removeAttribute('required');
        }

        text.disabled = native.disabled;
        text.toggleAttribute('aria-invalid', native.getAttribute('aria-invalid') === 'true');

        if (text.hasAttribute('aria-invalid')) {
            text.setAttribute('aria-invalid', 'true');
        }

        ['aria-describedby'].forEach((name) => {
            native.hasAttribute(name) ? text.setAttribute(name, native.getAttribute(name)) : text.removeAttribute(name);
        });

        showValue();
    };

    Object.defineProperty(native, 'value', {
        configurable: true,
        get() {
            return valueSetter.get.call(this);
        },
        set(value) {
            valueSetter.set.call(this, value);
            typing = false;
            showValue();
        },
    });

    Object.defineProperty(native, 'required', {
        configurable: true,
        get: () => text.required,
        set(value) {
            text.required = Boolean(value);
        },
    });

    const label = native.id ? document.querySelector(`label[for="${CSS.escape(native.id)}"]`) : null;

    if (label) {
        label.id ||= `${native.id}-label`;
        text.setAttribute('aria-labelledby', label.id);
        label.addEventListener('click', () => text.focus());
    } else if (native.getAttribute('aria-label')) {
        text.setAttribute('aria-label', native.getAttribute('aria-label'));
    }

    native.style.cssText = 'position:absolute;width:1px;height:1px;opacity:0;pointer-events:none;';
    native.tabIndex = -1;
    native.setAttribute('aria-hidden', 'true');
    native.before(text);

    const announce = () => {
        native.dispatchEvent(new Event('input', { bubbles: true }));
        native.dispatchEvent(new Event('change', { bubbles: true }));
    };

    text.addEventListener('input', () => {
        typing = true;

        const iso = text.value.trim() === '' ? '' : read(text.value);

        valueSetter.set.call(native, iso ?? '');
        text.setCustomValidity(iso === null ? invalidMessage : native.validationMessage);
        announce();
    });

    text.addEventListener('blur', () => {
        typing = false;

        if (text.value.trim() !== '' && read(text.value) === null) {
            text.reportValidity();

            return;
        }

        showValue();
    });

    text.addEventListener('keydown', (event) => {
        if (event.altKey && event.key === 'ArrowDown') {
            event.preventDefault();

            try {
                native.showPicker();
            } catch {
                // The browser refuses a picker it cannot draw; typing still works.
            }
        }
    });

    new MutationObserver(mirror).observe(native, {
        attributes: true,
        attributeFilter: ['required', 'disabled', 'min', 'max', 'aria-invalid', 'aria-describedby'],
    });

    mirror();
};

export default () => {
    const root = document.documentElement;
    const selector = 'input[type="date"]:not([data-user-date-enhanced])';

    const enhanceWithin = (node) => {
        if (! (node instanceof Element) || ! document.body?.contains(node)) {
            return;
        }

        // Turbo replaces the body. Read the settings from the page that owns the new fields.
        const { dateFormat, dateInvalid, dateExample } = document.body.dataset;
        const inputs = node.matches(selector) ? [node] : node.querySelectorAll(selector);

        if (! dateFormat || inputs.length === 0) {
            return;
        }

        const language = root.lang || 'en';
        const settings = {
            read: readerFor(dateFormat, language),
            write: writerFor(dateFormat, language),
            invalidMessage: dateInvalid ?? '',
            example: dateExample ?? '',
            inputMode: dateFormat === 'j F Y' ? 'text' : 'numeric',
        };

        inputs.forEach((input) => {
            input.dataset.userDateEnhanced = '';
            enhance(input, settings);
        });
    };

    enhanceWithin(document.body);

    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => mutation.addedNodes.forEach(enhanceWithin));
    }).observe(root, { childList: true, subtree: true });
};

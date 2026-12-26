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

const digitsIn = { d: 2, m: 2, y: 4 };

const separatorFor = (format) => (format === 'Y-m-d' ? '-' : '/');

const pad = (number) => String(number).padStart(2, '0');

const isRealDate = (year, month, day) => {
    const date = new Date(Date.UTC(year, month - 1, day));

    return year >= 1000 && date.getUTCFullYear() === year && date.getUTCMonth() === month - 1 && date.getUTCDate() === day;
};

const monthNames = (language, withDay) => {
    const formatter = new Intl.DateTimeFormat(language, withDay ? { day: 'numeric', month: 'long', timeZone: 'UTC' } : { month: 'long', timeZone: 'UTC' });

    return Array.from({ length: 12 }, (_, index) => {
        const parts = formatter.formatToParts(new Date(Date.UTC(2000, index, 1)));

        return parts.find((part) => part.type === 'month').value;
    });
};

export const readerFor = (format, language) => {
    if (format === 'j F Y') {
        const normalize = (name) => name.toLocaleLowerCase(language).replace(/\s+/gu, ' ');
        // Russian, Polish and Greek bend the month after a day number, so both forms are read.
        const names = [...monthNames(language, false), ...monthNames(language, true)].map(normalize);

        return (text) => {
            const match = text.trim().match(/^(\d{1,2})\s+(.+?)\.?\s+(\d{4})$/u);

            if (! match) {
                return null;
            }

            const word = normalize(match[2]);
            let month = names.indexOf(word) % 12 + 1;

            if (names.indexOf(word) === -1) {
                const months = new Set(names.flatMap((name, index) => (name.startsWith(word) ? [index % 12 + 1] : [])));

                month = word.length >= 3 && months.size === 1 ? [...months][0] : 0;
            }

            return month > 0 && isRealDate(Number(match[3]), month, Number(match[1]))
                ? `${match[3]}-${pad(month)}-${pad(Number(match[1]))}`
                : null;
        };
    }

    const order = numericOrders[format] ?? numericOrders['Y-m-d'];
    // Eight digits in a row can only be split one way, and a phone's number pad offers nothing else.
    const digitsOnly = new RegExp(`^${order.map((key) => `(\\d{${digitsIn[key]}})`).join('')}$`);

    return (text) => {
        const typed = text.trim();
        const match = typed.match(/^(\d{1,4})\D+(\d{1,2})\D+(\d{1,4})$/) ?? typed.match(digitsOnly);

        if (! match) {
            return null;
        }

        const parts = Object.fromEntries(order.map((key, index) => [key, Number(match[index + 1])]));

        return isRealDate(parts.y, parts.m, parts.d) ? `${parts.y}-${pad(parts.m)}-${pad(parts.d)}` : null;
    };
};

const writerFor = (format, language) => {
    const names = monthNames(language, true);

    return (iso) => {
        const [year, month, day] = iso.split('-');

        if (format === 'j F Y') {
            return `${Number(day)} ${names[Number(month) - 1]} ${year}`;
        }

        const parts = { d: day, m: month, y: year };

        return (numericOrders[format] ?? numericOrders['Y-m-d']).map((key) => parts[key]).join(separatorFor(format));
    };
};

/**
 * The number pad of a phone has no separator key. When the digit just typed no longer fits in the
 * day, month or year before it, the separator goes in front of that digit.
 */
export const separatorFillerFor = (format) => {
    const order = numericOrders[format];

    if (! order) {
        return (text) => text;
    }

    return (text) => {
        const parts = text.trimStart().split(/\D+/);
        const isLast = parts.length >= order.length;

        return ! isLast && parts.at(-1).length === digitsIn[order[parts.length - 1]] + 1
            ? `${text.slice(0, -1)}${separatorFor(format)}${text.slice(-1)}`
            : text;
    };
};

const valueSetter = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');

// Both the hidden date input and its text field point at what was built for them. Alpine's morph can
// keep, drop or rewrite either of them, so a field is released before it is built again.
const built = new WeakMap();

const release = (element) => {
    const parts = built.get(element);

    if (! parts) {
        return;
    }

    parts.abort.abort();
    parts.observer.disconnect();
    delete parts.native.value;
    delete parts.native.required;
    parts.text.setCustomValidity('');

    if (parts.text.type === 'text' && parts.text.hasAttribute('data-user-date-text')) {
        parts.text.remove();
    }

    built.delete(parts.native);
    built.delete(parts.text);
};

const enhance = (native, settings) => {
    const { read, write, fillSeparator, invalidMessage, example, inputMode } = settings;
    const text = document.createElement('input');
    const pickerButton = native.parentElement.querySelector('[data-user-date-picker]');
    const canOpenPicker = typeof native.showPicker === 'function';
    const abort = new AbortController();
    const { signal } = abort;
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
        if (pickerButton) {
            pickerButton.hidden = ! canOpenPicker;
            pickerButton.disabled = native.disabled;
        }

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
        label.addEventListener(
            'click',
            (event) => {
                event.preventDefault();
                text.focus();
            },
            { signal },
        );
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

    text.addEventListener('input', (event) => {
        typing = true;

        // Only while typing at the end: deleting, pasting or correcting the middle is left alone.
        if (event.inputType === 'insertText' && ! event.isComposing && text.selectionStart === text.value.length) {
            const filled = fillSeparator(text.value);

            if (filled !== text.value) {
                text.value = filled;
            }
        }

        const iso = text.value.trim() === '' ? '' : read(text.value);

        valueSetter.set.call(native, iso ?? '');
        text.setCustomValidity(iso === null ? invalidMessage : native.validationMessage);
        announce();
    }, { signal });

    text.addEventListener('blur', () => {
        typing = false;

        if (text.value.trim() !== '' && read(text.value) === null) {
            text.reportValidity();

            return;
        }

        showValue();
    }, { signal });

    native.addEventListener('change', (event) => {
        if (event.isTrusted) {
            typing = false;
            showValue();
        }
    }, { signal });

    const openPicker = () => {
        try {
            native.showPicker();
        } catch {
            text.focus();
        }
    };

    pickerButton?.addEventListener('click', openPicker, { signal });

    text.addEventListener('keydown', (event) => {
        if (canOpenPicker && event.altKey && event.key === 'ArrowDown') {
            event.preventDefault();
            openPicker();
        }
    }, { signal });

    const observer = new MutationObserver(mirror);

    observer.observe(native, {
        attributes: true,
        attributeFilter: ['required', 'disabled', 'min', 'max', 'aria-invalid', 'aria-describedby'],
    });

    built.set(native, { native, text, abort, observer });
    built.set(text, built.get(native));

    mirror();
};

export default () => {
    const root = document.documentElement;
    const selector = 'input[type="date"]';

    const enhanceWithin = (node, rebuild = false) => {
        if (! (node instanceof Element) || ! document.body?.contains(node)) {
            return;
        }

        // Turbo replaces the body. Read the settings from the page that owns the new fields.
        const { dateFormat, dateInvalid, dateExample } = document.body.dataset;
        const found = node.matches(selector) ? [node] : Array.from(node.querySelectorAll(selector));

        if (! dateFormat) {
            return;
        }

        const language = root.lang || 'en';
        const settings = {
            read: readerFor(dateFormat, language),
            write: writerFor(dateFormat, language),
            fillSeparator: separatorFillerFor(dateFormat),
            invalidMessage: dateInvalid ?? '',
            example: dateExample ?? '',
            inputMode: dateFormat === 'j F Y' ? 'text' : 'numeric',
        };

        found.forEach((input) => {
            if (built.has(input) && ! rebuild) {
                return;
            }

            release(input);
            enhance(input, settings);
        });
    };

    enhanceWithin(document.body);

    new MutationObserver((mutations) => {
        mutations.forEach((mutation) => mutation.addedNodes.forEach((node) => enhanceWithin(node)));
    }).observe(root, { childList: true, subtree: true });

    // A morph rewrites the fields it keeps back to what the server sent, and may turn the text field
    // of one into a date input of another, so everything it touched is built again.
    document.addEventListener('ajax:merged', (event) => enhanceWithin(event.target, true), true);
};

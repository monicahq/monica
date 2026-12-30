// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { afterEach, beforeEach, expect, test } from 'bun:test';

const originals = {};
let text;
let native;

class FakeElement extends EventTarget {
    dataset = {};
    style = {};
    reports = 0;

    setAttribute() {}
    removeAttribute() {}
    toggleAttribute() {}
    hasAttribute() {
        return false;
    }
    getAttribute() {
        return null;
    }
    setCustomValidity() {}
    before() {}
    matches() {
        return false;
    }
    reportValidity() {
        this.reports++;
    }
}

class FakeInput extends FakeElement {
    #value = '';
    validationMessage = '';
    parentElement = { querySelector: () => null };

    get value() {
        return this.#value;
    }

    set value(value) {
        this.#value = value;
    }
}

const leaveWith = (value) => {
    text.value = value;
    text.dispatchEvent(new Event('input'));
    text.dispatchEvent(new Event('blur'));
};

beforeEach(async () => {
    const body = new FakeElement();
    body.dataset = { dateFormat: 'd/m/Y', dateInvalid: 'Enter a date such as 29/12/2026.', dateExample: '29/12/2026' };
    body.contains = () => true;
    native = new FakeInput();
    body.querySelectorAll = () => [native];
    text = new FakeInput();

    const globals = {
        Element: FakeElement,
        HTMLInputElement: FakeInput,
        MutationObserver: class {
            observe() {}
            disconnect() {}
        },
        document: { documentElement: { lang: 'en' }, body, createElement: () => text, addEventListener() {} },
    };

    Object.entries(globals).forEach(([name, value]) => {
        originals[name] = globalThis[name];
        globalThis[name] = value;
    });

    // The script reads HTMLInputElement when it loads, so it is imported once the stand-ins are in place.
    const { default: userDateInput } = await import('../../resources/js/user-date-input.js');

    userDateInput();
});

afterEach(() => {
    Object.entries(originals).forEach(([name, value]) => {
        globalThis[name] = value;
    });
});

test('an unreadable date is reported once, so the keyboard can leave the field', () => {
    leaveWith('2020');
    expect(text.reports).toBe(1);

    text.dispatchEvent(new Event('blur'));
    expect(text.reports).toBe(1);
});

test('another unreadable date is reported again', () => {
    leaveWith('2020');
    leaveWith('2021');
    expect(text.reports).toBe(2);
});

test('an unreadable date typed again after a correction is reported again', () => {
    leaveWith('2020');
    leaveWith('05/05/2020');
    leaveWith('2020');
    expect(text.reports).toBe(2);
});

test('an unreadable date typed again after the value was replaced from outside is reported again', () => {
    leaveWith('2020');
    native.value = '2020-05-05';
    leaveWith('2020');
    expect(text.reports).toBe(2);
});

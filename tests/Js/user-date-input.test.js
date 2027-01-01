// SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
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

const drawIn = async (dateFormat) => {
    const body = new FakeElement();
    body.dataset = { dateFormat, dateInvalid: 'Enter a date such as 29/12/2026.', dateExample: '29/12/2026' };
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
        originals[name] ??= globalThis[name];
        globalThis[name] = value;
    });

    // The script reads HTMLInputElement when it loads, so it is imported once the stand-ins are in place.
    const { default: userDateInput } = await import('../../resources/js/user-date-input.js');

    userDateInput();
};

beforeEach(() => drawIn('d/m/Y'));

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

test.each([
    ['d/m/Y', '05/01/2027'],
    ['m/d/Y', '01/05/2027'],
    ['Y-m-d', '2027-01-05'],
    ['j F Y', '5 January 2027'],
    ['d.m.Y', '05.01.2027'],
    ['d-m-Y', '05-01-2027'],
    ['j.n.Y', '5.1.2027'],
    ['j. n. Y', '5. 1. 2027'],
    ['j. n. Y.', '5. 1. 2027.'],
    ['d. m. Y.', '05. 01. 2027.'],
    ['Y/m/d', '2027/01/05'],
    ['Y. m. d.', '2027. 01. 05.'],
])('a date in the format %s is written and read as %s', async (format, written) => {
    await drawIn(format);

    native.value = '2027-01-05';
    expect(text.value).toBe(written);

    native.value = '';
    leaveWith(written);
    expect(native.value).toBe('2027-01-05');
});

test.each(['5.1.2027', '05/01/2027', '5-1-2027', '05 01 2027', '5. 1. 2027.'])('%s is read whatever its separators and padding', async (typed) => {
    await drawIn('d.m.Y');

    leaveWith(typed);
    expect(native.value).toBe('2027-01-05');
});

test.each([
    ['d.m.Y', '31.02.2027'],
    ['j. n. Y', '31. 2. 2027'],
    ['Y. m. d.', '2027. 02. 31.'],
    ['Y/m/d', '2027/13/01'],
])('an impossible date in the format %s is refused', async (format, typed) => {
    await drawIn(format);

    leaveWith(typed);
    expect(native.value).toBe('');
    expect(text.reports).toBe(1);
});

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { expect, test } from 'bun:test';

// The module reads the value property of inputs as it loads, and there is no browser here.
class FakeInput {
    get value() {
        return '';
    }
}

const originalInput = globalThis.HTMLInputElement;
globalThis.HTMLInputElement = FakeInput;
const { readerFor, separatorFillerFor } = await import('../../resources/js/user-date-input.js');
globalThis.HTMLInputElement = originalInput;

const type = (format, keys) => {
    const fill = separatorFillerFor(format);

    return [...keys].reduce((text, key) => fill(text + key), '');
};

test.each([
    ['d/m/Y', '25122026'],
    ['m/d/Y', '12252026'],
    ['Y-m-d', '20261225'],
])('a %s date is read without separators', (format, digits) => {
    expect(readerFor(format, 'en')(digits)).toBe('2026-12-25');
});

test.each([
    ['d/m/Y', '31022026'],
    ['m/d/Y', '25122026'],
    ['d/m/Y', '2512202'],
    ['d/m/Y', '251220261'],
])('a %s date typed as %s is still refused', (format, digits) => {
    expect(readerFor(format, 'en')(digits)).toBeNull();
});

test.each([
    ['d/m/Y', '25122026', '25/12/2026'],
    ['m/d/Y', '12252026', '12/25/2026'],
    ['Y-m-d', '20261225', '2026-12-25'],
])('separators appear while typing digits in a %s date', (format, keys, expected) => {
    expect(type(format, keys)).toBe(expected);
});

test.each([
    ['d/m/Y', '25/12/2026'],
    ['d/m/Y', '5/1/2026'],
    ['d/m/Y', '25.12.2026'],
    ['Y-m-d', '2026-1-5'],
    ['j F Y', '25 December 2026'],
])('a %s date typed with its own separators is left alone', (format, keys) => {
    expect(type(format, keys)).toBe(keys);
});

test.each([
    ['d/m/Y', ' 25122026', ' 25/12/2026'],
    ['Y-m-d', ' 20261225', ' 2026-12-25'],
])('a space before a %s date does not move the separators', (format, keys, expected) => {
    expect(type(format, keys)).toBe(expected);
    expect(readerFor(format, 'en')(expected)).toBe('2026-12-25');
});

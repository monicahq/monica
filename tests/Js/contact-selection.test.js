// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { afterEach, expect, test } from 'bun:test';
import contactSelection from '../../resources/js/contact-selection.js';

const realDocument = globalThis.document;

afterEach(() => {
    globalThis.document = realDocument;
});

function control() {
    const attributes = [];

    return { attributes, setAttribute: (name) => attributes.push(name) };
}

function replaceList({ focused, insideList = true, answer }) {
    globalThis.document = { activeElement: focused };

    const selection = contactSelection({});
    selection.list = { contains: () => insideList };
    selection.keepFocus({ detail: { content: { querySelector: (selector) => answer[selector] ?? null } } });
}

test('the control in use is focused again in the new list', () => {
    const heading = control();
    const selectAll = control();

    replaceList({ focused: { id: 'contact-sort-1' }, answer: { '[id="contact-sort-1"]': heading, '[data-select-all]': selectAll } });

    expect(heading.attributes).toEqual(['x-autofocus']);
    expect(selectAll.attributes).toEqual([]);
});

test('a control missing from the new list hands over to the box at its head', () => {
    const selectAll = control();

    replaceList({ focused: { id: '' }, answer: { '[data-select-all]': selectAll } });

    expect(selectAll.attributes).toEqual(['x-autofocus']);
});

test('focus outside the list is left alone', () => {
    const selectAll = control();

    replaceList({ focused: { id: 'elsewhere' }, insideList: false, answer: { '[data-select-all]': selectAll } });

    expect(selectAll.attributes).toEqual([]);
});

test('picking a filter returns the focus to the button of its menu', () => {
    let focused = false;
    const trigger = { focus: () => { focused = true; } };
    const menu = { parentElement: { querySelector: () => trigger } };

    contactSelection({}).leaveMenu({ target: { closest: () => menu } });

    expect(focused).toBe(true);
});

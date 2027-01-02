// SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { afterEach, beforeEach, expect, test } from 'bun:test';
import formSubmission from '../../resources/js/form-submission.js';

const realWindow = globalThis.window;
const realDocument = globalThis.document;
const realMutationObserver = globalThis.MutationObserver;

let listeners;

const listen = (type, listener) => (listeners[type] ??= []).push(listener);

beforeEach(() => {
    listeners = {};
    globalThis.window = { addEventListener: listen, navigation: { addEventListener: listen } };
    globalThis.document = {
        createElement: () => ({ setAttribute: () => {}, remove: () => {} }),
        querySelector: () => ({ content: 'Working…' }),
    };

    formSubmission();
});

afterEach(() => {
    globalThis.window = realWindow;
    globalThis.document = realDocument;
    globalThis.MutationObserver = realMutationObserver;
});

function button() {
    const attributes = new Map();

    return {
        type: 'submit',
        attributes,
        hasAttribute: (name) => attributes.has(name),
        setAttribute: (name, value) => attributes.set(name, value),
        removeAttribute: (name) => attributes.delete(name),
    };
}

function form({ method = 'post', dataset = {}, elements = [] } = {}) {
    return { dataset, elements, getAttribute: () => method, append: () => {} };
}

function fire(type, event = {}) {
    listeners[type].forEach((listener) => listener(event));
}

function isSent(target) {
    const event = {
        target,
        defaultPrevented: false,
        preventDefault() {
            this.defaultPrevented = true;
        },
    };

    fire('submit', event);

    return !event.defaultPrevented;
}

test('a form is sent once', () => {
    const contact = form();

    expect([isSent(contact), isSent(contact), isSent(form())]).toEqual([true, false, true]);
});

test.each(['pageshow', 'navigateerror'])('a form can be sent again after %s', (type) => {
    const contact = form();

    isSent(contact);
    fire(type);

    expect([isSent(contact), isSent(contact)]).toEqual([true, false]);
});

test('a form that only reads, or whose page stays open, can be sent as often as wanted', () => {
    const search = form({ method: 'get' });
    const authorization = form({ dataset: { keepsPage: '' } });

    expect([isSent(search), isSent(search)]).toEqual([true, true]);
    expect([isSent(authorization), isSent(authorization)]).toEqual([true, true]);
});

test('the button shows that it is working only when the answer is slow, until the form is released', async () => {
    const save = button();

    isSent(form({ elements: [save] }));
    expect(save.attributes.has('aria-busy')).toBe(false);

    await Bun.sleep(200);
    expect(save.attributes.get('aria-busy')).toBe('true');

    fire('navigateerror');
    expect(save.attributes.has('aria-busy')).toBe(false);
});

test('a button whose form Alpine Ajax sends shows that it is working until Alpine Ajax gives it back', async () => {
    let attributesChanged;
    globalThis.MutationObserver = class {
        constructor(callback) {
            attributesChanged = () => callback([], this);
        }

        observe() {}

        disconnect() {}
    };

    const favorite = button();
    const target = form({ elements: [favorite] });

    fire('submit', { target, defaultPrevented: true });
    favorite.setAttribute('aria-disabled', 'true');
    fire('ajax:send', { target });
    await Bun.sleep(200);
    attributesChanged();
    expect(favorite.attributes.get('aria-busy')).toBe('true');

    favorite.removeAttribute('aria-disabled');
    attributesChanged();
    expect(favorite.attributes.has('aria-busy')).toBe(false);
});

test('a request Alpine Ajax sends without its button leaves the button alone', async () => {
    const favorite = button();
    const target = form({ elements: [favorite] });

    fire('submit', { target, defaultPrevented: true });
    fire('ajax:send', { target });
    await Bun.sleep(200);

    expect(favorite.attributes.has('aria-busy')).toBe(false);
});

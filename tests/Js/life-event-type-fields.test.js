// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { expect, test } from 'bun:test';
import lifeEventTypeFields from '../../resources/js/life-event-type-fields.js';

/** The few parts of a page element the editor uses, found by the attributes it carries. */
class Element {
    constructor(attributes, children = [], value = '') {
        this.attributes = attributes;
        this.children = [];
        this.value = value;
        this.dataset = { reference: value };
        this.classList = { toggle: () => {} };
        this.append(...children);
    }

    matches(selector) { return this.attributes.some((name) => selector.endsWith(`[${name}]`)); }
    closest(selector) { return this.matches(selector) ? this : this.parentElement?.closest(selector) ?? null; }
    querySelectorAll(selector) { return this.children.flatMap((child) => [...(child.matches(selector) ? [child] : []), ...child.querySelectorAll(selector)]); }
    querySelector(selector) { return this.querySelectorAll(selector)[0] ?? null; }
    insert(index, nodes) { nodes.forEach((node) => { node.remove(); node.parentElement = this; }); this.children.splice(index, 0, ...nodes); }
    append(...nodes) { this.insert(this.children.length, nodes); }
    prepend(...nodes) { this.insert(0, nodes); }
    before(node) { node.remove(); this.parentElement.insert(this.parentElement.children.indexOf(this), [node]); }
    after(node) { node.remove(); this.parentElement.insert(this.parentElement.children.indexOf(this) + 1, [node]); }
    focus() { Element.focused = this; }

    remove() {
        if (this.parentElement) {
            this.parentElement.children = this.parentElement.children.filter((child) => child !== this);
        }

        Element.focused = null;
    }
}

const field = (name) => new Element(['data-field'], [
    new Element(['data-field-position']),
    new Element(['data-field-group']),
    new Element(['data-move']),
], name);

const block = (name, fields, attributes = []) => new Element(['data-block', ...attributes], [
    new Element(['data-block-name'], [], name),
    new Element(['data-fields'], fields),
], name);

function open() {
    const ticks = [];
    const dinner = field('Dinner');
    const page = new Element(['data-field-editor'], [new Element(['data-blocks'], [
        block('Morning', [field('Breakfast'), dinner]),
        block('Evening', [field('Dessert')]),
        block('Not in a block', [], ['data-loose']),
    ])]);

    return {
        editor: Object.assign(lifeEventTypeFields(), { $nextTick: (callback) => ticks.push(callback) }),
        ticks,
        dinner,
        button: dinner.querySelector('[data-move]'),
        layout: () => page.querySelectorAll('[data-block]').map((one) => one.querySelectorAll('[data-field]').map((row) => row.dataset.reference)),
    };
}

test('moving the last field of a block down puts it first in the next block', () => {
    const { editor, ticks, dinner, button, layout } = open();
    editor.announcement = 'Evening';
    editor.moveField(button, 1);
    expect(layout()).toEqual([['Breakfast'], ['Dinner', 'Dessert'], []]);
    expect(dinner.querySelector('[data-field-group]').value).toBe('Evening');
    expect(dinner.querySelector('[data-field-position]').value).toBe(1);
    expect(editor.announcement).toBe('');
    ticks.forEach((tick) => tick());
    expect(editor.announcement).toBe('Evening');
    expect(Element.focused).toBe(button);
});

test('a field goes down out of every block and back up into the one above', () => {
    const { editor, dinner, button, layout } = open();
    [1, 1, 1].forEach((delta) => editor.moveField(button, delta));
    expect(layout()).toEqual([['Breakfast'], ['Dessert'], ['Dinner']]);
    expect(dinner.querySelector('[data-field-group]').value).toBe('');
    editor.moveField(button, -1);
    expect(layout()).toEqual([['Breakfast'], ['Dessert', 'Dinner'], []]);
});

test('a field stays where it is at either end of the editor', () => {
    const { editor, button, layout } = open();
    [-1, -1].forEach((delta) => editor.moveField(button, delta));
    expect(layout()).toEqual([['Dinner', 'Breakfast'], ['Dessert'], []]);
    [1, 1, 1, 1, 1].forEach((delta) => editor.moveField(button, delta));
    expect(layout()).toEqual([['Breakfast'], ['Dessert'], ['Dinner']]);
});

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { expect, test } from 'bun:test';
import smartListBuilder from '../../resources/js/smart-list-builder.js';

function reopen(condition) {
    const editor = smartListBuilder({
        tree: { match: 'all', conditions: [condition] },
        chosenRecordNames: {},
        catalogue: { domains: { templates: [{ id: 'current' }], relationship_types: [] } },
        templateIds: ['deleted', 'current'],
        scope: 'some',
    });
    editor.$nextTick = editor.$watch = () => {};
    editor.init();

    return editor;
}

test('a relationship selected after reopening survives preview and save', () => {
    const editor = reopen({ criterion: 'relationship', operator: 'has', parameters: [] });
    editor.chooseRecord(editor.tree.conditions[0], { uuid: 'pam', name: 'Pam' }, true);
    expect(JSON.parse(editor.definition).conditions[0].parameters).toEqual({ contact: 'pam' });
});

test('reopening preserves existing parameters when adding a life event date', () => {
    const editor = reopen({ criterion: 'life_event', operator: 'has', parameters: { type: 'travel' } });
    editor.tree.conditions[0].parameters.from = '2026-01-01';
    expect(JSON.parse(editor.definition).conditions[0].parameters).toEqual({ type: 'travel', from: '2026-01-01' });
});

test('clearing a relationship type removes the hidden role and keeps the related person', () => {
    const editor = reopen({ criterion: 'relationship', parameters: { type: 'parent', role: 'a', contact: 'pam' } });
    editor.chooseRelationshipType(editor.tree.conditions[0], '');
    expect(JSON.parse(editor.definition).conditions[0].parameters).toEqual({ type: '', contact: 'pam' });
});

test('a deleted template can be removed without broadening the scope', () => {
    const editor = reopen({ criterion: 'favourite', operator: 'is_true' });
    expect(editor.missingTemplateIds).toEqual(['deleted']);
    editor.toggleTemplate('deleted');
    expect(editor.missingTemplateIds).toEqual([]);
    expect(editor.templateIds).toEqual(['current']);
    expect(editor.scope).toBe('some');
});

function refuse(tree, issues, refused = true) {
    const editor = smartListBuilder({ tree, issues, refused, chosenRecordNames: {}, templateIds: [], scope: 'all' });
    const focused = [];
    editor.$nextTick = editor.$watch = () => {};
    editor.focusRow = (el, key) => focused.push(key);
    editor.init();

    return { editor, focused };
}

test('a refused save moves focus to the first condition to correct', () => {
    const { editor, focused } = refuse(
        { match: 'all', conditions: [{ criterion: 'favourite', operator: 'is_true' }, { match: 'any', conditions: [{ criterion: 'relationship', operator: null }] }] },
        [{ path: [1, 0], kind: 'incomplete', reason: 'Choose how to compare.' }],
    );
    expect(focused).toEqual([`c${editor.tree.conditions[1].conditions[0].rowKey}`]);
});

test('a refused group moves focus to the buttons that add to it', () => {
    const { editor, focused } = refuse(
        { match: 'all', conditions: [{ match: 'any', conditions: [] }] },
        [{ path: [0], kind: 'incomplete', reason: 'Add a condition to this group, or remove it.' }],
    );
    expect(focused).toEqual([`e${editor.tree.conditions[0].rowKey}`]);
});

test('a list refused for having no condition moves focus to the button adding one', () => {
    const { editor, focused } = refuse({ match: 'all', conditions: [] }, []);
    expect(focused).toEqual([`e${editor.tree.rowKey}`]);
});

test('opening a list whose condition needs correcting leaves focus alone', () => {
    const { focused } = refuse({ match: 'all', conditions: [{ criterion: null }] }, [{ path: [0], kind: 'incomplete', reason: 'Choose.' }], false);
    expect(focused).toEqual([]);
});

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

let made = 0;

const reference = () => `n${Date.now().toString(36)}${made++}`;

/**
 * The editor for what a life event of one nature asks for: its groups, the
 * fields nobody grouped, and the choices a field offers.
 *
 * Every method is handed the element that was acted on and finds the editor
 * from there. Neither $el nor $root can be trusted for that: inside a handler
 * $el is whatever was clicked, and several of the controls are components of
 * their own, which makes $root the control rather than the editor.
 */
const lifeEventTypeFields = () => ({
    draggedField: null,
    draggedBlock: null,
    announcement: '',

    editor(el) {
        return el.closest('[data-field-editor]');
    },

    holder(editor) {
        return editor.querySelector('[data-blocks]');
    },

    blocks(editor) {
        return Array.from(this.holder(editor).children).filter((block) => block.matches('[data-block]'));
    },

    groups(editor) {
        return this.blocks(editor).filter((block) => ! block.matches('[data-loose]'));
    },

    loose(editor) {
        return this.holder(editor).querySelector('[data-block][data-loose]');
    },

    build(editor, template, ref) {
        const source = editor.querySelector(`[${template}]`);
        const holder = document.createElement('div');

        holder.innerHTML = source.innerHTML.split('__ref__').join(ref);

        return holder.firstElementChild;
    },

    addBlock(el) {
        const editor = this.editor(el);
        const block = this.build(editor, 'data-block-template', reference());

        this.holder(editor).insertBefore(block, this.loose(editor));
        this.settle(el);

        block.querySelector('input[type="text"]')?.focus();
    },

    removeBlock(el) {
        const editor = this.editor(el);
        const block = el.closest('[data-block]');
        const landing = this.loose(editor).querySelector('[data-fields]');

        block.querySelectorAll('[data-field]').forEach((field) => landing.append(field));
        block.remove();

        this.settle(editor);
    },

    moveBlock(el, delta) {
        const block = el.closest('[data-block]');
        const groups = this.groups(this.editor(el));
        const target = groups[groups.indexOf(block) + delta];

        if (! target) {
            return;
        }

        delta < 0 ? target.before(block) : target.after(block);
        this.settle(el);
    },

    addField(el) {
        const block = el.closest('[data-block]');
        const field = this.build(this.editor(el), 'data-field-template', reference());

        block.querySelector('[data-fields]').append(field);
        this.settle(el);

        field.querySelector('input[type="text"]')?.focus();
    },

    removeField(el) {
        const editor = this.editor(el);

        el.closest('[data-field]').remove();
        this.settle(editor);
    },

    /**
     * Past the first or the last field of a block, the field goes on into the
     * block next to it: dragging must not be the only way between two blocks.
     */
    moveField(el, delta) {
        const field = el.closest('[data-field]');
        const siblings = Array.from(field.parentElement.children);
        const target = siblings[siblings.indexOf(field) + delta];

        if (target) {
            delta < 0 ? target.before(field) : target.after(field);
        } else {
            const blocks = this.blocks(this.editor(el));
            const block = blocks[blocks.indexOf(el.closest('[data-block]')) + delta];

            if (! block) {
                return;
            }

            const landing = block.querySelector('[data-fields]');
            const name = block.querySelector('[data-block-name]');

            delta < 0 ? landing.append(field) : landing.prepend(field);
            this.announce(name.value ?? name.textContent);
        }

        this.settle(el);

        // Moving a row in the page takes the focus away from the button inside it.
        el.focus();
    },

    // Emptied first, so the same block is read out again for the next field that lands in it.
    announce(text) {
        this.announcement = '';
        this.$nextTick(() => {
            this.announcement = text;
        });
    },

    /**
     * Copy in the icon and the settings of the kind just picked, the first time
     * it is picked for this row. What was copied stays, hidden and switched off,
     * so going back to a kind keeps what was typed in it.
     */
    pickKind(el) {
        const editor = this.editor(el);
        const field = el.closest('[data-field]');

        [['data-field-mark', 'data-mark-template'], ['data-field-settings', 'data-settings-template']].forEach(([holder, template]) => {
            const target = field.querySelector(`[${holder}]`);

            if (target.querySelector(`:scope > [data-kind="${el.value}"]`) || ! editor.querySelector(`[${template}="${el.value}"]`)) {
                return;
            }

            target.append(this.build(editor, `${template}="${el.value}"`, field.dataset.reference));
        });
    },

    addChoice(el) {
        const field = el.closest('[data-field]');
        const choice = this.build(this.editor(el), 'data-choice-template', field.dataset.reference);

        field.querySelector('[data-choices]').append(choice);
        choice.querySelector('input')?.focus();
    },

    removeChoice(el) {
        el.closest('[data-choice]').remove();
    },

    startField(event, el) {
        event.stopPropagation();
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', el.dataset.reference);
        this.draggedField = el;
    },

    overField(event, el) {
        if (this.draggedField && this.draggedField !== el) {
            event.stopPropagation();
            event.dataTransfer.dropEffect = 'move';
        }
    },

    dropField(event, el) {
        const dragged = this.draggedField;

        if (! dragged) {
            return;
        }

        // Stop the row's own container from also taking the drop and sending the field to the end.
        event.stopPropagation();
        this.stopDragging();

        if (dragged === el) {
            return;
        }

        el.before(dragged);
        this.settle(el);
    },

    overFields(event) {
        if (this.draggedField) {
            event.dataTransfer.dropEffect = 'move';
        }
    },

    dropFields(event, el) {
        const dragged = this.draggedField;

        this.stopDragging();

        if (! dragged) {
            return;
        }

        el.append(dragged);
        this.settle(el);
    },

    startBlock(event, el) {
        if (this.draggedField) {
            return;
        }

        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', el.dataset.reference);
        this.draggedBlock = el;
    },

    overBlock(event, el) {
        if (this.draggedBlock && this.draggedBlock !== el) {
            event.dataTransfer.dropEffect = 'move';
        }
    },

    dropBlock(event, el) {
        const dragged = this.draggedBlock;

        this.stopDragging();

        if (! dragged || dragged === el || el.matches('[data-loose]')) {
            return;
        }

        el.before(dragged);
        this.settle(el);
    },

    stopDragging() {
        this.draggedField = null;
        this.draggedBlock = null;
    },

    /**
     * Rewrite what every row says about where it sits, which is the only thing
     * the server reads the order from. The block holding the fields nobody
     * grouped always stays last on screen and first in the saved order.
     */
    settle(el) {
        const editor = this.editor(el);

        this.blocks(editor).forEach((block, index) => {
            const isLoose = block.matches('[data-loose]');
            const own = block.querySelector('[data-block-position]');

            if (own) {
                own.value = index + 1;
            }

            const fields = Array.from(block.querySelectorAll('[data-field]'));

            fields.forEach((field, place) => {
                field.querySelector('[data-field-position]').value = place + 1;
                field.querySelector('[data-field-group]').value = isLoose ? '' : block.dataset.reference;
            });

            const count = block.querySelector('[data-count]');

            if (count) {
                count.textContent = String(fields.length);
            }

            block.querySelector('[data-empty]')?.classList.toggle('hidden', fields.length > 0);
        });
    },

    init() {
        this.settle(this.$el);
    },
});

export default lifeEventTypeFields;

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The Keep in touch board: a card dragged from one lane to another is sent through the same form
 * the Move menu uses, so both reach the same outcome. A card leaving a rhythm for Not decided yet
 * loses that rhythm, so the warning dialog asks first. After a move the board is redrawn by the
 * server, and focus goes back to the Move button of the card that moved.
 *
 * A card is `{ id, lane, url, warning }`: its contact, the lane it is in, the address of its move,
 * and the sentence the dialog shows before its rhythm is removed, null without a rhythm. The card
 * waiting on the dialog also carries the words of the filter, so the board comes back filtered.
 */
export default (phoneLane) => ({
    dragging: null,
    over: null,
    pending: null,
    phoneLane,

    start(event, card) {
        event.dataTransfer.setData('text/plain', String(card.id));
        event.dataTransfer.effectAllowed = 'move';
        this.dragging = card;
    },

    stop() {
        this.dragging = null;
        this.over = null;
    },

    enter(event, lane, accepts) {
        if (this.dragging === null) {
            return;
        }

        if (accepts && lane !== this.dragging.lane) {
            event.preventDefault();
        }

        this.over = lane;
    },

    leave(event, lane) {
        if (event.currentTarget.contains(event.relatedTarget)) {
            return;
        }

        if (this.over === lane) {
            this.over = null;
        }
    },

    drop(lane, accepts) {
        const card = this.dragging;

        this.stop();

        if (card === null || ! accepts || lane === card.lane) {
            return;
        }

        this.move(card, lane);
    },

    isOver(lane) {
        return this.dragging !== null && this.over === lane && lane !== this.dragging.lane;
    },

    move(card, lane) {
        // The filter is redrawn without these forms, so the words in it are read at the moment of the move.
        const query = document.getElementById('keep-in-touch-filter')?.value ?? '';

        if (lane === 'undecided' && card.warning !== null) {
            this.pending = { ...card, query };
            // The dialog gives focus back to what held it, and the menu item that opened it is hidden by then.
            document.getElementById(`keep-in-touch-move-${card.id}`)?.focus();
            window.dispatchEvent(new CustomEvent('keep-in-touch-confirm'));

            return;
        }

        const form = this.$refs.moveForm;

        form.action = card.url;
        form.elements.lane.value = lane;
        form.elements.query.value = query;
        form.requestSubmit();
    },

    focusMoved(event) {
        if (event.target.id !== 'keep-in-touch-status') {
            return;
        }

        // The status line is merged by its children only, so the moved contact is read from inside it.
        const sentence = event.target.querySelector('[data-moved]');

        if (! sentence) {
            return;
        }

        // On a phone one lane shows at a time, so the lane the person landed in is shown first.
        this.phoneLane = sentence.dataset.lane;

        this.$nextTick(() => {
            const button = document.getElementById(`keep-in-touch-move-${sentence.dataset.moved}`);

            // The person may sort beyond the first page of their new lane, where no button is drawn.
            if (button && button.offsetParent !== null) {
                button.focus();

                return;
            }

            sentence.focus();
        });
    },
});

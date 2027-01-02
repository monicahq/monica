// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The people ticked on one page of the contact list, and the toolbar that acts on them. The count is
 * worded in the reader's language from wordings the server translated, one per plural category, so
 * nothing here compares a number to one.
 */
const contactSelection = (config) => ({
    selected: [],
    category: null,
    list: null,
    touched: false,

    init() {
        this.list = this.$el;
    },

    get count() {
        return this.selected.length;
    },

    get uuids() {
        return [...this.list.querySelectorAll('[data-contact-uuid]')].map((row) => row.dataset.contactUuid);
    },

    get allChecked() {
        return this.uuids.length > 0 && this.uuids.every((uuid) => this.selected.includes(uuid));
    },

    get overLimit() {
        return this.count > config.limit;
    },

    get someChecked() {
        return this.count > 0 && !this.allChecked;
    },

    get headingState() {
        if (this.allChecked) {
            return 'true';
        }

        return this.someChecked ? 'mixed' : 'false';
    },

    get announcement() {
        if (this.overLimit) {
            return `${this.label} ${config.limitLine}`;
        }

        if (this.count > 0) {
            return this.label;
        }

        return this.touched ? config.nothingSelected : '';
    },

    get label() {
        const category = new Intl.PluralRules(config.locale).select(this.count);
        const wording = config.wordings[category] ?? config.wordings.other ?? Object.values(config.wordings)[0];

        return wording.replace(':n', this.count);
    },

    isSelected(uuid) {
        return this.selected.includes(uuid);
    },

    toggle(uuid) {
        this.touched = true;
        this.selected = this.isSelected(uuid)
            ? this.selected.filter((selected) => selected !== uuid)
            : [...this.selected, uuid];
    },

    toggleAll() {
        this.touched = true;
        this.selected = this.allChecked ? [] : this.uuids;
    },

    clear() {
        this.touched = true;
        this.selected = [];
        this.$nextTick(() => this.list.querySelector('[data-select-all]')?.focus());
    },

    escape() {
        if (this.count === 0 || this.list.querySelector('[aria-haspopup="menu"][aria-expanded="true"]')) {
            return;
        }

        this.clear();
    },

    // A filter menu closes as its request leaves, which would drop the focus held by the entry picked.
    leaveMenu(event) {
        event.target.closest('[role="menu"]')?.parentElement.querySelector('[aria-haspopup="menu"]')?.focus();
    },

    // The answer replaces the whole list, so the control in use is found again in it, for Alpine Ajax to focus.
    // One the answer no longer holds (a page link, "Clear") hands over to the box at the head of the people.
    keepFocus(event) {
        const focused = document.activeElement;

        if (!this.list.contains(focused)) {
            return;
        }

        const { content } = event.detail;
        const same = focused.id ? content.querySelector(`[id="${focused.id}"]`) : null;

        (same ?? content.querySelector('[data-select-all]'))?.setAttribute('x-autofocus', '');
    },

    // The row listens rather than a stretched link, since Safari does not position against a <tr>.
    rowClick(event, uuid) {
        const link = event.currentTarget.querySelector('a[href]');
        const onLink = link.contains(event.target);

        if (!onLink && event.target.closest('a, button, input, label')) {
            return;
        }

        const fromKeyboard = event.detail === 0;
        const opensElsewhere = event.metaKey || event.ctrlKey || event.shiftKey;

        if (this.count > 0 && !fromKeyboard && !opensElsewhere) {
            event.preventDefault();
            this.toggle(uuid);

            return;
        }

        if (!onLink) {
            link.click();
        }
    },

    changeCategory(category, form) {
        if (this.overLimit) {
            return;
        }

        this.category = category;
        this.$nextTick(() => form.requestSubmit());
    },
});

export default contactSelection;

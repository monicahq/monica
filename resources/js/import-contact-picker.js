// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import searchableList from './searchable-list';

const fold = (text) =>
    text
        .toLocaleLowerCase()
        .normalize('NFD')
        .replace(/\p{Diacritic}/gu, '');

const importContactPicker = (options) =>
    searchableList({
        id: options.id,
        none: { value: '', label: options.labels.none, folded: fold(options.labels.none) },
        contacts: options.contacts.map((contact) => ({ ...contact, value: contact.uuid, label: contact.name, folded: fold(contact.name) })),
        labels: options.labels,
        value: options.value,

        get chosenLabel() {
            if (this.value === '') {
                return this.none.label;
            }

            return this.contacts.find((contact) => contact.value === this.value)?.label ?? this.none.label;
        },

        get groups() {
            const query = fold(this.query.trim());
            const matches = (option) => query === '' || option.folded.includes(query);

            return [
                { key: 'noneOption', items: [this.none].filter(matches) },
                { key: 'contacts', items: this.contacts.filter(matches) },
            ].filter((group) => group.items.length > 0);
        },

        get noMatchLine() {
            if (!this.open || this.query.trim() === '' || this.groups.length > 0) {
                return '';
            }

            return this.labels.nothingMatches;
        },

        pick(value) {
            this.value = value;
            this.close();
        },
    });

export default importContactPicker;

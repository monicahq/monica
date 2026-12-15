// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

const recordPicker = (projection) => ({
    url: projection.url,
    listId: projection.listId,
    chosen: projection.chosen,
    chosenName: projection.chosenName,
    query: '',
    searched: false,

    get hasChosen() {
        return this.chosen !== '';
    },

    search() {
        this.searched = true;

        this.$ajax(`${this.url}?query=${encodeURIComponent(this.query)}`, {
            target: `${this.listId}:record-choices`,
            focus: false,
        });
    },

    open() {
        if (!this.searched) {
            this.search();
        }
    },

    choose(uuid, name) {
        this.chosen = uuid;
        this.chosenName = name;
        this.$dispatch('record-chosen', { uuid, name });
    },

    forget() {
        this.chosen = '';
        this.chosenName = '';
        this.$dispatch('record-chosen', { uuid: '', name: '' });
    },
});

export default recordPicker;

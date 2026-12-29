// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

// The state behind the end date of a life event, shared by the life event panel and the group
// composer. The component using it holds the start date in `date`. Methods only, no getters: a
// getter would be read once when this is spread.
const lifeEventPeriodState = (period) => ({
    hasEndDate: period.endDate !== '',
    endDate: period.endDate,
    offersEndDate: period.isOffered,

    addEndDate(el) {
        const field = el.closest('[data-end-date]');

        this.hasEndDate = true;
        this.$nextTick(() => this.focusEndDate(field));
    },

    focusEndDate(field) {
        // The text field drawn over the date input is the one a person types in.
        (field.querySelector('[data-user-date-text]') ?? field.querySelector('input[type="date"]')).focus();
    },

    removeEndDate(el) {
        const field = el.closest('[data-end-date]');

        this.resetEndDate();
        this.$nextTick(() => field.querySelector('[data-add-end-date]').focus());
    },

    resetEndDate() {
        this.hasEndDate = false;
        this.endDate = '';
    },

    // A half typed date leaves `endDate` empty, so emptying it changes nothing. Without this, the
    // hidden field would stay invalid and the form could not be sent.
    clearRemovedEndDate(input) {
        if (!this.hasEndDate) {
            input.value = '';
        }
    },

    dayCountLabel() {
        // Dates without a time are read as UTC, where every day lasts 24 hours.
        const count = (Date.parse(this.endDate) - Date.parse(this.date)) / 86400000 + 1;

        if (!this.hasEndDate || !(count >= 1)) {
            return '';
        }

        const category = new Intl.PluralRules(period.locale).select(count);
        const wording = period.wordings[category] ?? period.wordings.other ?? Object.values(period.wordings)[0];

        return wording.replace(':n', count);
    },
});

export default lifeEventPeriodState;

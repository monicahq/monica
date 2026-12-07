// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * A browser's date input cannot hold a day and a month without a year, so while the year is
 * unknown the month and the day are picked on their own and written into that input in a leap
 * year, which the server replaces anyway. The request keeps its shape.
 */
export default (config) => ({
    yearUnknown: false,
    month: '',
    day: '',

    init() {
        const date = document.getElementById(config.dateId);
        const year = document.getElementById(config.yearId);

        this.yearUnknown = year?.checked ?? false;

        if (this.yearUnknown) {
            this.readFrom(date);
        }

        year?.addEventListener('change', () => {
            this.yearUnknown = year.checked;
            date.required = config.required && ! this.yearUnknown;

            if (this.yearUnknown) {
                this.readFrom(date);
                this.write(date);

                return;
            }

            this.month = '';
            this.day = '';
            date.value = '';
            date.dispatchEvent(new Event('input'));
        });

        this.$watch('month', () => {
            if (this.day !== '' && Number(this.day) > this.daysIn()) {
                this.day = '';
            }

            this.write(date);
        });

        this.$watch('day', () => this.write(date));
    },

    daysIn() {
        if (this.month === '') {
            return 31;
        }

        return new Date(config.leapYear, Number(this.month), 0).getDate();
    },

    readFrom(date) {
        const [, month, day] = (date?.value ?? '').split('-');

        this.month = month ? String(Number(month)) : '';
        this.day = day ? String(Number(day)) : '';
    },

    write(date) {
        if (! this.yearUnknown || ! date) {
            return;
        }

        const pad = (part) => String(part).padStart(2, '0');

        date.value = this.month !== '' && this.day !== ''
            ? `${config.leapYear}-${pad(this.month)}-${pad(this.day)}`
            : '';

        date.dispatchEvent(new Event('input'));
    },
});

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * A browser's date input cannot hold a day and a month without a year, so while the year is
 * unknown the month and the day are picked on their own and written into that input in a leap
 * year, which the server replaces anyway. The request keeps its shape.
 */
const dateWithoutYear = (config) => ({
    yearUnknown: false,
    knownYear: '',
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
                this.knownYear = date.value.split('-')[0] ?? '';
                this.readFrom(date);
                this.write(date);

                return;
            }

            date.value = this.dateIn(this.knownYear);
            date.dispatchEvent(new Event('input'));
            this.month = '';
            this.day = '';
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

    /**
     * The chosen month and day in the given year, or nothing when one of the three is missing or
     * the year has no such day, since a date input silently empties itself on a date that does
     * not exist.
     */
    dateIn(year) {
        if (year === '' || this.month === '' || this.day === '') {
            return '';
        }

        if (Number(this.day) > new Date(Number(year), Number(this.month), 0).getDate()) {
            return '';
        }

        const pad = (part) => String(part).padStart(2, '0');

        return `${year}-${pad(this.month)}-${pad(this.day)}`;
    },

    write(date) {
        if (! this.yearUnknown || ! date) {
            return;
        }

        date.value = this.dateIn(String(config.leapYear));
        date.dispatchEvent(new Event('input'));
    },
});

export default dateWithoutYear;

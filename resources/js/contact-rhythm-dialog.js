// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The dialog that sets how often to keep in touch with somebody. The server works out the next
 * suggested moment of every predefined rhythm; a number of days is counted here, from the same day,
 * so the preview follows the field as it is typed.
 */
export default ({ frequency, days, previews, from, locale }) => ({
    frequency,
    days,

    next() {
        if (this.frequency !== 'days') {
            return previews[this.frequency] ?? '';
        }

        const count = Number.parseInt(this.days, 10);

        if (! Number.isInteger(count) || count < 1) {
            return '';
        }

        const day = new Date(`${from}T00:00:00Z`);
        day.setUTCDate(day.getUTCDate() + count);

        return new Intl.DateTimeFormat(locale, { dateStyle: 'long', timeZone: 'UTC' }).format(day);
    },
});

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

const fieldReminder = (config) => ({
    on: config.on,
    repeat: config.repeat,
    time: config.time,
    date: '',
    yearUnknown: false,
    touched: false,
    calendar: 'gregorian',
    calendarNextOn: null,
    calendarGregorian: null,

    init() {
        const date = document.getElementById(config.dateId);
        const year = config.yearId ? document.getElementById(config.yearId) : null;

        this.date = date?.value ?? '';
        this.yearUnknown = year?.checked ?? false;

        date?.addEventListener('input', () => {
            this.date = date.value;
            this.touched = true;
        });

        year?.addEventListener('change', () => {
            this.yearUnknown = year.checked;
            this.touched = true;
        });

        window.addEventListener('calendar-date-changed', (event) => {
            if (event.detail.dateId !== config.dateId) {
                return;
            }

            this.calendar = event.detail.calendar;
            this.calendarNextOn = event.detail.nextOn;
            this.calendarGregorian = event.detail.gregorian;
            this.touched = this.touched || event.detail.changed;
        });

        this.$watch('repeat', () => { this.touched = true; });
        this.$watch('time', () => { this.touched = true; });
    },

    escape(text) {
        const span = document.createElement('span');
        span.textContent = text;

        return span.innerHTML;
    },

    /**
     * The next day the reminder falls on, worked out the way the server's schedule does for the
     * choices this list offers: once, or every so many years counted from the date. A rhythm the
     * list only keeps for an older reminder is left to the server's own sentence.
     */
    nextDate() {
        if (this.calendar !== 'gregorian') {
            return this.nextDateInAnotherCalendar();
        }

        const [year, month, day] = this.date.split('-').map(Number);

        if (! month || ! day) {
            return undefined;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const on = (y) => new Date(y, month - 1, Math.min(day, new Date(y, month, 0).getDate()));
        const anchor = this.yearUnknown || ! year ? today.getFullYear() : year;

        if (this.repeat === 'once') {
            const date = on(anchor);

            return date < today ? null : date;
        }

        const [cadence, interval] = this.repeat.split(':');

        if (cadence !== 'yearly') {
            return undefined;
        }

        const step = Math.max(1, Number(interval) || 1);
        let candidate = anchor;

        while (on(candidate) < today) {
            candidate += step;
        }

        return on(candidate);
    },

    /**
     * A date in another calendar comes round on a day only the server knows, which the control
     * beside it announces. Once, without its year, it falls on the next of those days, as the
     * server schedules it. Every so many years is counted from a year only the server knows too,
     * so that rhythm is left to its own sentence.
     */
    nextDateInAnotherCalendar() {
        const local = (written) => {
            const [year, month, day] = written.split('-').map(Number);

            return new Date(year, month - 1, day);
        };

        if (this.repeat === 'once' && ! this.yearUnknown) {
            if (! this.calendarGregorian) {
                return undefined;
            }

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            return local(this.calendarGregorian) < today ? null : local(this.calendarGregorian);
        }

        if (this.repeat !== 'once' && this.repeat !== 'yearly:1') {
            return undefined;
        }

        return this.calendarNextOn ? local(this.calendarNextOn) : undefined;
    },

    /**
     * A date in another calendar comes back once a year, so only once and yearly rhythms fit it.
     */
    fitsTheCalendar(repeat) {
        return this.calendar === 'gregorian' || repeat === 'once' || repeat.startsWith('yearly:');
    },

    get nextLine() {
        if (! this.fitsTheCalendar(this.repeat)) {
            return this.escape(config.words.onlyYearly);
        }

        if (! this.touched && config.next !== null) {
            return config.next;
        }

        const date = this.nextDate();

        if (date === undefined) {
            const hasNoDate = this.calendar === 'gregorian' ? this.date === '' : ! this.calendarNextOn;

            return hasNoDate ? this.escape(config.words.noDate) : (config.next ?? '');
        }

        if (date === null) {
            return this.escape(config.words.nothing);
        }

        const written = new Intl.DateTimeFormat(config.locale, { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
        const when = config.words.when.replace(':date', written).replace(':time', this.time || '09:00');

        return this.escape(config.words.next).replace(':when', `<strong class="font-semibold text-ink">${this.escape(when)}</strong>`);
    },
});

export default fieldReminder;

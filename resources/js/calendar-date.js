// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * A recurring date written in another calendar. Its months, their lengths and the day it next
 * falls on come from the server, which alone knows each calendar. A complete date keeps its day
 * when the calendar changes; a partial one is asked for again, since it has no single day to keep.
 * It sits inside dateWithoutYear, whose yearUnknown and Gregorian month and day it reads.
 */
const calendarDate = (config) => ({
    calendar: config.state.calendar,
    picking: config.state.calendar !== 'gregorian',
    calendarYear: config.state.year === null ? '' : String(config.state.year),
    calendarMonth: config.state.month === null ? '' : `${config.state.month}${config.state.isLeapMonth ? 'L' : ''}`,
    calendarDay: config.state.day === null ? '' : String(config.state.day),
    months: config.state.months,
    next: config.state.next,
    refusal: config.state.refusal,
    gregorian: config.state.gregorian,
    nextOn: config.state.nextOn,
    asked: 0,
    yearTimer: null,
    pending: null,
    choice: 0,

    init() {
        queueMicrotask(() => this.announce(false));

        this.$watch('yearUnknown', () => {
            if (this.calendar !== 'gregorian') {
                void this.refresh();
            }
        });
    },

    /**
     * Tells the reminder beside the date which calendar it is written in and the day it next
     * falls on, since only this control knows them.
     */
    announce(changed) {
        window.dispatchEvent(new CustomEvent('calendar-date-changed', {
            detail: { dateId: config.dateId, calendar: this.calendar, nextOn: this.nextOn, gregorian: this.gregorian, changed },
        }));
    },

    get daysInMonth() {
        return this.months.find((month) => month.value === this.calendarMonth)?.days ?? 31;
    },

    /**
     * Closing the disclosure puts the date back in the Gregorian calendar, as choosing it does.
     * A date still in the Gregorian calendar is left as it is.
     */
    toggle() {
        if (! this.picking) {
            this.picking = true;
            this.$nextTick(() => this.$refs.calendarChoice.focus());

            return;
        }

        if (this.calendar === 'gregorian') {
            this.picking = false;
            this.$nextTick(() => this.$refs.calendarToggle.focus());

            return;
        }

        void this.choose('gregorian');
    },

    typeYear() {
        this.asked++;
        clearTimeout(this.yearTimer);
        this.yearTimer = setTimeout(() => this.refresh(), 400);
    },

    async choose(calendar) {
        const choice = ++this.choice;

        // Flush a debounced edit and wait for the server to convert the latest date.
        if (this.yearTimer !== null) {
            void this.refresh();
        }

        if (this.pending) {
            const ready = await this.pending;

            if (choice !== this.choice) {
                return;
            }

            if (! ready) {
                this.$refs.calendarChoice.value = this.calendar;

                return;
            }
        }

        const date = document.getElementById(config.dateId);
        const from = this.calendar === 'gregorian'
            ? (this.yearUnknown ? '' : (date?.value ?? ''))
            : (this.gregorian ?? '');

        clearTimeout(this.yearTimer);
        this.asked++;

        this.calendar = calendar;
        this.calendarYear = '';
        this.calendarMonth = '';
        this.calendarDay = '';
        this.months = [];
        this.next = null;
        this.nextOn = null;
        this.gregorian = null;
        this.refusal = null;

        if (calendar !== 'gregorian') {
            void this.refresh(from);

            return;
        }

        this.picking = false;
        this.$nextTick(() => this.$refs.calendarToggle.focus());
        this.announce(true);

        this.month = '';
        this.day = '';

        if (date) {
            date.value = this.yearUnknown ? '' : from;
            date.dispatchEvent(new Event('input'));
        }
    },

    refresh(from = '') {
        clearTimeout(this.yearTimer);
        this.yearTimer = null;
        const pending = this.preview(from);
        this.pending = pending;

        return pending.finally(() => {
            if (this.pending === pending) {
                this.pending = null;
            }
        });
    },

    async preview(from) {
        const asked = ++this.asked;
        const query = new URLSearchParams({ calendar: this.calendar });

        if (from !== '') {
            query.set('from', from);
        }

        if (from === '' && ! this.yearUnknown && /^\d+$/.test(this.calendarYear)) {
            query.set('year', this.calendarYear);
        }

        if (from === '' && this.calendarMonth !== '') {
            query.set('month', this.calendarMonth.replace('L', ''));
            query.set('is_leap_month', this.calendarMonth.endsWith('L') ? '1' : '0');
        }

        if (from === '' && this.calendarDay !== '') {
            query.set('day', this.calendarDay);
        }

        let response;
        let state;

        try {
            response = await fetch(`${config.url}?${query}`, { headers: { Accept: 'application/json' } });
            state = await response.json();
        } catch {
            if (asked === this.asked) {
                this.fail(config.words.failed);
            }

            return;
        }

        if (asked !== this.asked) {
            return;
        }

        // A Gregorian day the other calendar cannot hold has no day to keep, so the date is asked for again.
        if (! response.ok && from !== '') {
            return this.refresh();
        }

        if (! response.ok) {
            this.fail(state?.errors?.year?.[0] ?? config.words.failed);

            return;
        }

        this.months = state.months;
        this.next = state.next;
        this.nextOn = state.nextOn;
        this.refusal = state.refusal;
        this.gregorian = state.gregorian;

        if (from !== '') {
            this.calendarYear = state.year === null ? '' : String(state.year);
            this.calendarMonth = state.month === null ? '' : `${state.month}${state.isLeapMonth ? 'L' : ''}`;
            this.calendarDay = state.day === null ? '' : String(state.day);
        }

        if (! this.months.some((month) => month.value === this.calendarMonth)) {
            this.calendarMonth = '';
        }

        if (this.calendarDay !== '' && Number(this.calendarDay) > this.daysInMonth) {
            this.calendarDay = '';
        }

        this.announce(true);

        return true;
    },

    fail(refusal) {
        this.months = [];
        this.calendarMonth = '';
        this.next = null;
        this.nextOn = null;
        this.gregorian = null;
        this.refusal = refusal;
        this.announce(true);
    },
});

export default calendarDate;

// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The dialogs that mark a contact as deceased and change the date of death. They say, as the date
 * is typed, what is wrong with it and which options it allows: a life event needs the year, a yearly
 * reminder needs the day and the month. The server checks the same rules again.
 */
const input = (part) => typeof part === 'string' || typeof part === 'number' ? String(part) : '';

const deceasedDialog = (config) => ({
    day: input(config.current.day),
    month: input(config.current.month),
    year: input(config.current.year),
    choices: { ...config.choices },
    lifeEvent: config.lifeEvent,
    lifeEventType: input(config.lifeEventType),
    remembrance: config.remembrance,
    existingEventPrefix: config.existingEventPrefix,
    lifeEvents: [],
    loadingLifeEvents: false,
    loadedLifeEvents: false,
    failedToLoadLifeEvents: false,

    async loadLifeEvents(retry = false) {
        if (this.loadingLifeEvents || this.loadedLifeEvents || (this.failedToLoadLifeEvents && ! retry)) {
            return;
        }

        this.loadingLifeEvents = true;
        this.failedToLoadLifeEvents = false;

        try {
            const response = await fetch(config.lifeEventsUrl, { headers: { Accept: 'application/json' } });

            if (! response.ok) {
                throw new Error();
            }

            this.lifeEvents = await response.json();
            this.loadedLifeEvents = true;

            this.$nextTick(() => {
                const select = this.$refs.lifeEventChoice;

                if (select) {
                    select.value = this.lifeEventType;
                }
            });
        } catch {
            this.failedToLoadLifeEvents = true;
        } finally {
            this.loadingLifeEvents = false;
        }
    },

    daysIn(month, year) {
        return new Date(year || 2024, month, 0).getDate();
    },

    get error() {
        const day = Number(this.day) || 0;
        const month = Number(this.month) || 0;
        const year = Number(this.year) || 0;

        if (this.year !== '' && ! /^[1-9]\d{3}$/.test(this.year)) {
            return config.text.fourDigits;
        }

        if (day && ! month) {
            return config.text.monthForDay;
        }

        if (day && month && day > this.daysIn(month, year)) {
            return config.text.daysInMonth[this.daysIn(month, year)].replace(':month', config.months[month - 1]);
        }

        if (month && ! year && ! day) {
            return config.text.yearForMonth;
        }

        if (! year) {
            return null;
        }

        if (this.key(year, month || 1, day || 1) > config.today) {
            return config.text.future;
        }

        const birth = config.birth;

        if (birth.year && this.key(year, month || 12, day || 31) < this.key(birth.year, birth.month || 1, birth.day || 1)) {
            return config.text.beforeBirth;
        }

        return null;
    },

    get preview() {
        if (this.error !== null) {
            return '';
        }

        const day = Number(this.day) || 0;
        const month = Number(this.month) || 0;
        const year = Number(this.year) || 0;

        if (! day && ! month && ! year) {
            return config.text.noDate;
        }

        const parts = [];

        if (day) {
            parts.push(day);
        }

        if (month) {
            parts.push(config.months[month - 1]);
        }

        parts.push(year ? year : config.text.yearUnknown);

        const birth = config.birth;
        const beforeBirthday = month && birth.month && (month < birth.month
            || (month === birth.month && day && birth.day && day < Math.min(birth.day, this.daysIn(month, year))));
        const age = year && birth.year ? year - birth.year - Number(Boolean(beforeBirthday)) : null;

        return age === null ? parts.join(' ') : `${parts.join(' ')} · ${config.text.age} ${age}`;
    },

    get allowsLifeEvent() {
        return this.error === null && this.year !== '';
    },

    get allowsRemembrance() {
        return this.error === null && this.day !== '' && this.month !== '';
    },

    get remembranceLabel() {
        if (! this.allowsRemembrance) {
            return config.text.remembranceLater;
        }

        return config.text.remembranceOn.replace(':date', `${Number(this.day)} ${config.months[Number(this.month) - 1]}`);
    },

    chooseAll(choice) {
        Object.keys(this.choices).forEach((uuid) => {
            this.choices[uuid] = choice;
        });
    },

    key(year, month, day) {
        return `${String(year).padStart(4, '0')}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    },
});

export default deceasedDialog;

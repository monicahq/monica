// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import meetingModeState from './meeting-mode';

const lifeEventPanel = (projection) => ({
    ...meetingModeState(projection.meeting),
    subjectIsMe: projection.subjectIsMe,
    open: projection.open,
    step: projection.step,
    category: projection.category,
    type: projection.type,
    subject: projection.subject,
    people: projection.people,
    openPieces: projection.openPieces,
    date: projection.date,
    types: projection.types,
    resultHeadings: projection.resultHeadings,
    candidatesUrl: projection.candidatesUrl,
    copy: projection.copy,
    cancelUrl: projection.cancelUrl,
    newUrl: projection.newUrl,
    today: projection.today,
    userWasThere: projection.userWasThere,
    presenceTouched: projection.presenceTouched,
    durationUnit: projection.duration.unit,
    durationAmount: projection.duration.amount,
    flashing: null,
    flashTimer: null,
    wideViewport: window.matchMedia('(width >= 40rem)').matches,
    catalogueOpen: window.matchMedia('(width >= 40rem)').matches,

    init() {
        this.watchMeetingEligibility();

        window.matchMedia('(width >= 40rem)').addEventListener('change', (event) => {
            this.wideViewport = event.matches;
        });

        if (this.open && this.step === 'pick') {
            this.focusOn('life-event-type-search');
        }

        if (this.cancelUrl && this.open) {
            this.$nextTick(() => {
                document.getElementById('life-event-panel')?.scrollIntoView({ block: 'start' });
                document.getElementById('life-event-date')?.focus({ preventScroll: true });
            });
        }
    },

    query: '',
    personQuery: '',
    adding: false,
    changing: false,
    dropNote: '',

    meetingEligible() {
        if (!this.userWasThere) {
            return false;
        }

        return this.people.length > 0 || (this.subject !== null && !this.subjectIsMe);
    },

    get presenceLine() {
        if (!this.userWasThere) {
            return this.copy.toldAbout;
        }

        return this.copy.tookPart.replace(':type', this.type ? this.type.name.toLocaleLowerCase() : '');
    },

    get durationInMinutes() {
        const amount = Number.parseInt(this.durationAmount, 10);

        if (Number.isNaN(amount)) {
            return '';
        }

        return String(this.durationUnit === 'hours' ? amount * 60 : amount);
    },

    get searching() {
        return this.query.trim() !== '';
    },

    get resultCount() {
        return this.types.filter((type) => this.matches(type.name, type.categoryName)).length;
    },

    get resultHeading() {
        return this.resultHeadings[this.resultCount] ?? '';
    },

    get noMatchLine() {
        return this.copy.noMatch.replace(':query', this.query.trim());
    },

    matches(name, categoryName) {
        const query = this.query.trim().toLocaleLowerCase();

        return name.toLocaleLowerCase().includes(query) || categoryName.toLocaleLowerCase().includes(query);
    },

    focusOn(id) {
        this.$nextTick(() => document.getElementById(id)?.focus());
    },

    show() {
        if (this.newUrl) {
            this.$ajax(this.newUrl, { target: 'contact-timeline' });

            return;
        }

        this.open = true;
        this.focusOn('life-event-type-search');
    },

    pick(id, name, categoryName, fieldsUrl) {
        const sameType = this.type?.id === id;

        const known = this.types.find((type) => type.id === id);

        this.type = { id, name, categoryName, faintTint: known?.faintTint ?? '', ink: known?.ink ?? '' };
        this.step = 'details';
        this.changing = false;
        this.query = '';
        this.followPresenceSuggestion(known);
        this.followMeetingSuggestion(id);
        this.focusOn('life-event-date');

        if (sameType) {
            return;
        }

        this.openPieces = this.openPieces.filter((piece) => !piece.startsWith('field-'));
        this.$ajax(fieldsUrl, { target: 'life-event-custom-fields' });
    },

    followPresenceSuggestion(type) {
        if (this.presenceTouched || this.subjectIsMe || type === undefined) {
            return;
        }

        this.userWasThere = type.wasThere;
    },

    changeType(el) {
        const panel = el.closest('[data-life-event-panel]');
        const written = Array.from(panel.querySelectorAll('[data-custom-field]'))
            .filter((field) => this.isOpen(field.dataset.piece) && this.holdsSomething(field))
            .map((field) => field.dataset.label);

        this.dropNote = written.length === 0 ? '' : this.copy.drop.replace(':fields', written.join(this.copy.or));
        this.changing = true;
        this.step = 'pick';
        this.focusOn('life-event-type-search');
    },

    holdsSomething(field) {
        return Array.from(field.querySelectorAll('input, textarea, select')).some((input) => {
            if (input.type === 'hidden') {
                return false;
            }

            if (input.type === 'checkbox' || input.type === 'radio') {
                return input.checked;
            }

            return input.value !== '';
        });
    },

    isOpen(piece) {
        return this.openPieces.includes(piece);
    },

    openPiece(piece, moveFocus = true) {
        if (this.isOpen(piece)) {
            return;
        }

        this.openPieces.push(piece);

        if (moveFocus) {
            this.$nextTick(() => {
                document
                    .querySelector(`#life-event-panel [data-piece="${piece}"]`)
                    ?.querySelector('input:not([type="hidden"]), textarea, select, button')
                    ?.focus();
            });
        }

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        this.flashing = piece;
        clearTimeout(this.flashTimer);
        this.flashTimer = setTimeout(() => {
            this.flashing = null;
        }, 900);
    },

    closePiece(piece) {
        this.openPieces = this.openPieces.filter((open) => open !== piece);
        this.$nextTick(() => document.querySelector(`#life-event-panel [data-offer="${piece}"]`)?.focus());
    },

    isChosen(id) {
        return this.people.some((person) => person.id === id);
    },

    choose(id, name) {
        if (!this.subject) {
            this.subject = { id, name };
        } else if (!this.isChosen(id)) {
            this.people.push({ id, name });
        }

        this.personQuery = '';
        this.searchPeople();
    },

    removeSubject() {
        this.subject = this.people.shift() ?? null;
    },

    remove(id) {
        this.people = this.people.filter((person) => person.id !== id);
    },

    startAdding() {
        this.adding = true;
        this.searchPeople();
    },

    searchPeople() {
        const parameters = new URLSearchParams({ query: this.personQuery });

        if (this.subject) {
            parameters.append('except[]', this.subject.id);
        }

        this.people.forEach((person) => parameters.append('except[]', person.id));

        this.$ajax(`${this.candidatesUrl}?${parameters}`, { target: 'life-event-candidates' });
    },

    cancel(el) {
        if (this.cancelUrl) {
            this.$ajax(this.cancelUrl, { target: 'contact-timeline' });

            return;
        }

        el.closest('form').reset();

        this.open = false;
        this.step = 'pick';
        this.type = null;
        this.subject = projection.subject;
        this.userWasThere = projection.userWasThere;
        this.presenceTouched = projection.presenceTouched;
        this.durationUnit = 'hours';
        this.durationAmount = '';
        this.people = [];
        this.openPieces = [];
        this.date = projection.today;
        this.query = '';
        this.personQuery = '';
        this.adding = false;
        this.changing = false;
        this.dropNote = '';
        this.resetMeetingMode();
        this.$nextTick(() => this.$refs.addButton?.focus());
    },
});

export default lifeEventPanel;

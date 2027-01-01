// SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import 'instant.page';

import * as Turbo from '@hotwired/turbo';
import Alpine from 'alpinejs';
import morph from '@alpinejs/morph';
import focus from '@alpinejs/focus';
import anchor from '@alpinejs/anchor';
import ajax from '@imacrayon/alpine-ajax';

import acquisitionChart from './acquisition-chart';
import apiChangelog from './api-changelog';
import confirmPassword from './confirm-password';
import contactListColumns from './contact-list-columns';
import contactMarkdownCopy from './contact-markdown-copy';
import contactRhythmDialog from './contact-rhythm-dialog';
import keepInTouchBoard from './keep-in-touch-board';
import keepInTouchStrip from './keep-in-touch-strip';
import contactNameEditor from './contact-name-editor';
import contactSelection from './contact-selection';
import codePicker from './code-picker';
import calendarDate from './calendar-date';
import dateWithoutYear from './date-without-year';
import deceasedDialog from './deceased-dialog';
import docsPageActions from './docs-page-actions';
import fieldReminder from './field-reminder';
import formSubmission from './form-submission';
import headerMenu from './header-menu';
import importContactPicker from './import-contact-picker';
import knowledgeNoteEditor from './knowledge-note-editor';
import groupComposer from './group-composer';
import lifeEventPanel from './life-event-panel';
import lifeEventTypeFields from './life-event-type-fields';
import mcpDocs from './mcp-docs';
import mcpToolSearch from './mcp-tool-search';
import mcpTools from './mcp-tools';
import passkey from './passkey';
import portalDocs from './portal-docs';
import possessionPhotos from './possession-photos';
import possessionTagPicker from './possession-tag-picker';
import possessionTypePicker from './possession-type-picker';
import recordPicker from './record-picker';
import relationshipForm from './relationship-form';
import reminderInterval from './reminder-interval';
import searchShortcut from './search-shortcut';
import securityRows from './security-rows';
import smartListBuilder from './smart-list-builder';
import tagInput from './tag-input';
import timezonePicker from './timezone-picker';
import userDateInput from './user-date-input';

window.Turbo = Turbo;

Turbo.session.drive = false;
Turbo.config.drive.progressBarDelay = 100;

// A link Turbo drives is preloaded on hover by Turbo itself, and Turbo cannot reuse what instant.page
// fetched, so instant.page is told to leave that link alone before its own listeners look at it.
const leaveTurboLinksToTurbo = (event) => {
    const link = event.target instanceof Element ? event.target.closest('a[href]') : null;

    if (link && Turbo.session.elementIsNavigatable(link)) {
        link.dataset.noInstant = '';
    }
};

window.addEventListener('mouseover', leaveTurboLinksToTurbo, { capture: true, passive: true });
window.addEventListener('touchstart', leaveTurboLinksToTurbo, { capture: true, passive: true });

// The docs offer each page as Markdown. Turbo would fetch it as a page, get text back, then load it a second time.
Turbo.config.drive.unvisitableExtensions.add('.md');

Alpine.data('acquisitionChart', acquisitionChart);
Alpine.data('apiChangelog', apiChangelog);
Alpine.data('carddavDocs', (options) => mcpDocs({ ...options, endpoint: '/dav' }));
Alpine.data('confirmPassword', confirmPassword);
Alpine.data('contactNameEditor', contactNameEditor);
Alpine.data('contactSelection', contactSelection);
Alpine.data('codePicker', codePicker);
Alpine.data('contactListColumns', contactListColumns);
Alpine.data('calendarDate', calendarDate);
Alpine.data('dateWithoutYear', dateWithoutYear);
Alpine.data('deceasedDialog', deceasedDialog);
Alpine.data('contactMarkdownCopy', contactMarkdownCopy);
Alpine.data('contactRhythmDialog', contactRhythmDialog);
Alpine.data('keepInTouchBoard', keepInTouchBoard);
Alpine.data('keepInTouchStrip', keepInTouchStrip);
Alpine.data('docsPageActions', docsPageActions);
Alpine.data('fieldReminder', fieldReminder);
Alpine.data('headerMenu', headerMenu);
Alpine.data('importContactPicker', importContactPicker);
Alpine.data('knowledgeNoteEditor', knowledgeNoteEditor);
Alpine.data('groupComposer', groupComposer);
Alpine.data('lifeEventPanel', lifeEventPanel);
Alpine.data('lifeEventTypeFields', lifeEventTypeFields);
Alpine.data('mcpDocs', mcpDocs);
Alpine.data('mcpToolSearch', mcpToolSearch);
Alpine.data('mcpTools', mcpTools);
Alpine.data('passkey', passkey);
Alpine.data('portalDocs', portalDocs);
Alpine.data('possessionPhotos', possessionPhotos);
Alpine.data('possessionTagPicker', possessionTagPicker);
Alpine.data('possessionTypePicker', possessionTypePicker);
Alpine.data('recordPicker', recordPicker);
Alpine.data('relationshipForm', relationshipForm);
Alpine.data('reminderInterval', reminderInterval);
Alpine.data('searchShortcut', searchShortcut);
Alpine.data('securityRows', securityRows);
Alpine.data('smartListBuilder', smartListBuilder);
Alpine.data('tagInput', tagInput);
Alpine.data('timezonePicker', timezonePicker);

window.Alpine = Alpine;

Alpine.plugin(morph);
Alpine.plugin(ajax);

Alpine.plugin(focus);

Alpine.plugin(anchor);

ajax.configure({ mergeStrategy: 'morph' });

// Alpine Ajax reloads on back or forward only to an entry it pushed itself, so the page first loaded is
// marked as one before the first push; otherwise going back to it would change the address and nothing else.
const pushesHistory = (element) =>
    element instanceof Element &&
    Array.from(element.attributes).some((attribute) => attribute.name.startsWith('x-target') && attribute.name.split('.').includes('push'));

window.addEventListener('ajax:send', (event) => {
    const link = event.target;

    if (!pushesHistory(link)) {
        return;
    }

    if (!window.history.state?.__ajax) {
        window.history.replaceState({ ...window.history.state, __ajax: true }, '');
    }

    // A link no longer in the page when its answer arrives was replaced by a later pick, whose address must stay.
    // Alpine Ajax pushes right after ajax:sent, in the same task, so the push is skipped until the next microtask.
    link.addEventListener(
        'ajax:sent',
        () => {
            if (link.isConnected) {
                return;
            }

            window.history.pushState = () => {};
            queueMicrotask(() => delete window.history.pushState);
        },
        { once: true },
    );
});

// Alpine Ajax leaves the tab's title alone, so a page reached by a push keeps the title of the one before.
window.addEventListener('ajax:after', (event) => {
    const { response } = event.detail;
    const title = response.html?.querySelector('title')?.textContent;

    if (title && response.url === window.location.href) {
        document.title = title;
    }
});

window.oversizedFiles = (fileList, maxKilobytes) =>
    Array.from(fileList ?? []).filter((file) => file.size > maxKilobytes * 1024);

window.keepAcceptedFiles = (input, maxKilobytes, maxCount) => {
    const kept = new DataTransfer();
    const refused = [];

    Array.from(input.files ?? []).forEach((file) => {
        if (file.size > maxKilobytes * 1024) {
            refused.push({ name: file.name, reason: 'size' });

            return;
        }

        if (kept.files.length >= maxCount) {
            refused.push({ name: file.name, reason: 'count' });

            return;
        }

        kept.items.add(file);
    });

    input.files = kept.files;

    return refused;
};

window.slugify = (value) =>
    (value ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '')
        .slice(0, 64);

window.copyText = async (text) => {
    if (window.isSecureContext && navigator.clipboard) {
        try {
            await navigator.clipboard.writeText(text);

            return true;
        } catch {
        }
    }

    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.top = '0';
    area.style.opacity = '0';

    document.body.appendChild(area);
    area.select();

    let copied = false;

    try {
        copied = document.execCommand('copy');
    } catch {
        copied = false;
    }

    area.remove();

    return copied;
};

Alpine.data('sortableRows', () => ({
    draggingId: null,
    hoveringId: null,

    start(event, id) {
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', String(id));
        this.draggingId = id;
    },

    over(event, id) {
        event.dataTransfer.dropEffect = 'move';
        this.hoveringId = id;
    },

    stop() {
        this.draggingId = null;
        this.hoveringId = null;
    },

    drop(event, targetId) {
        const draggedId = this.draggingId;
        const rows = event.currentTarget.closest('[data-sortable]');
        this.stop();

        if (! draggedId || draggedId === targetId || ! rows) {
            return;
        }

        const ids = Array.from(rows.querySelectorAll('[data-row-id]'))
            .filter((row) => row.parentElement.closest('[data-sortable]') === rows)
            .map((row) => Number(row.dataset.rowId));
        const from = ids.indexOf(draggedId);
        const to = ids.indexOf(targetId);

        if (from < 0 || to < 0) {
            return;
        }

        const form = rows.querySelector(`[data-position-form="${draggedId}"]`);
        form.querySelector('input[name="position"]').value = to > from ? to : to + 1;
        form.requestSubmit();
    },
}));

Alpine.store('theme', {
    dark: document.documentElement.classList.contains('dark'),

    set(dark) {
        this.dark = dark;

        // Every colour changes in the same frame. Otherwise the controls fade while the page behind them has already changed.
        const root = document.documentElement;
        root.classList.add('changing-theme');
        root.classList.toggle('dark', dark);
        requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('changing-theme')));

        try {
            localStorage.setItem('theme', dark ? 'dark' : 'light');
        } catch (e) {
        }
    },

    toggle() {
        this.set(! this.dark);
    },
});

// Started at once rather than on turbo:load, which only fires once every image has loaded. Alpine
// watches the document, so it also sets up the body a Turbo visit swaps in.
userDateInput();
formSubmission();

Alpine.start();

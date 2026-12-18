// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import { expect, test } from 'bun:test';
import calendarDate from '../../resources/js/calendar-date.js';

test('switching calendars uses the year just typed even before its preview arrives', async () => {
    const date = { value: '', dispatchEvent() {} };
    const originalDocument = globalThis.document;
    const originalFetch = globalThis.fetch;
    const editor = calendarDate({
        dateId: 'birthday',
        url: '/preview',
        state: { calendar: 'chinese', year: 2027, month: 1, day: 1, gregorian: '2027-02-06' },
    });
    editor.announce = () => {};
    editor.$nextTick = () => {};
    globalThis.document = { getElementById: () => date };
    globalThis.fetch = async (url) => Response.json({
        months: [{ value: '1', days: 30 }],
        gregorian: url.includes('year=2030') ? '2030-02-03' : null,
    });

    try {
        editor.calendarYear = '2030';
        editor.typeYear();
        await editor.choose('gregorian');
        expect(date.value).toBe('2030-02-03');
    } finally {
        clearTimeout(editor.yearTimer);
        globalThis.document = originalDocument;
        globalThis.fetch = originalFetch;
    }
});

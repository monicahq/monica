// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The Keep in touch strip of a contact page, which folds to one line. The choice is remembered in
 * this browser, for every contact at once, since it is about how much room the strip takes.
 */
const key = 'keep-in-touch-strip-collapsed';

export default () => ({
    collapsed: localStorage.getItem(key) === 'true',

    toggle() {
        this.collapsed = ! this.collapsed;
        localStorage.setItem(key, this.collapsed ? 'true' : 'false');
    },
});

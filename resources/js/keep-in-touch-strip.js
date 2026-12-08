// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The Keep in touch strip of a contact page, which folds to one line. The choice is remembered in
 * this browser, for every contact at once, since it is about how much room the strip takes. The
 * folding itself is a class on the root element, set by partials/meta before the page is drawn, so a
 * folded strip does not open for the moment Alpine takes to start.
 */
const key = 'keep-in-touch-strip-collapsed';
const rootClass = 'keep-in-touch-collapsed';

export default () => ({
    collapsed: document.documentElement.classList.contains(rootClass),

    toggle() {
        this.collapsed = ! this.collapsed;
        document.documentElement.classList.toggle(rootClass, this.collapsed);
        localStorage.setItem(key, this.collapsed ? 'true' : 'false');
    },
});

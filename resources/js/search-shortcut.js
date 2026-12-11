// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The keyboard shortcut to search, Command K on Apple devices and Control K elsewhere. The server
 * decides which from the browser it is talking to, so the key the sidebar shows is the key that
 * works. On the search screen it puts the cursor in the field; anywhere else it opens that screen.
 */
const searchShortcut = (config) => ({
    open(event) {
        const modifier = config.usesCommandKey ? event.metaKey : event.ctrlKey;

        if (!modifier || event.altKey || event.shiftKey || event.key.toLowerCase() !== 'k') {
            return;
        }

        event.preventDefault();

        const field = document.getElementById(config.fieldId);

        if (field) {
            field.focus();
            field.select();

            return;
        }

        window.location.assign(config.url);
    },
});

export default searchShortcut;

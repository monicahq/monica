// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

// The rows of the security screen: one unfolded at a time, chosen by the server when a form came back
// with something to show, otherwise by the fragment of the address.
const securityRows = (config) => ({
    open: null,

    init() {
        const fromAddress = this.keyFromHash();
        const initial = config.open ?? fromAddress;

        if (initial !== null) {
            this.$nextTick(() => this.reveal(initial, false));
        }

        window.addEventListener('hashchange', () => {
            const key = this.keyFromHash();

            if (key !== null) {
                this.reveal(key, false);
            }
        });
    },

    keyFromHash() {
        const key = window.location.hash.replace('#', '');

        return config.keys.includes(key) ? key : null;
    },

    isOpen(key) {
        return this.open === key;
    },

    toggle(key) {
        this.open = this.open === key ? null : key;

        // Folding a taller row above can carry the button that was pressed out of sight.
        this.$nextTick(() => {
            document.getElementById(`security-${key}-toggle`)?.scrollIntoView({ block: 'nearest', behavior: 'auto' });
        });
    },

    reveal(key, focus = true) {
        if (!config.keys.includes(key)) {
            return;
        }

        this.open = key;

        this.$nextTick(() => {
            const toggle = document.getElementById(`security-${key}-toggle`);

            toggle?.scrollIntoView({ block: 'start', behavior: 'auto' });

            if (focus) {
                toggle?.focus();
            }
        });
    },
});

export default securityRows;

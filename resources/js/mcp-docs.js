// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The connection guides: the address the reader types, the client tab
 * they chose, the section they are reading, and what the last copy did.
 *
 * Every address on the page is rendered with the instance's own, so the page
 * reads right without JavaScript. Typing another one swaps it in the shown
 * text and in what the copy buttons put on the clipboard.
 */
const mcpDocs = ({ instance, server, tabs, sections, endpoint = '/mcp' }) => ({
    address: instance,
    tab: tabs[0],
    current: sections[0],
    copied: null,
    failed: null,

    init() {
        const observer = new IntersectionObserver((entries) => {
            entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
                this.current = entry.target.id;
            });
        }, { rootMargin: '-80px 0px -70% 0px' });

        sections.forEach((id) => {
            const section = document.getElementById(id);

            if (section) {
                observer.observe(section);
            }
        });
    },

    get serverAddress() {
        let typed = this.address.trim();

        while (typed.endsWith('/')) {
            typed = typed.slice(0, -1);
        }

        return `${typed === '' ? instance : typed}${endpoint}`;
    },

    swap(text) {
        return text.replaceAll(server, this.serverAddress);
    },

    copy(key, text) {
        window.copyText(this.swap(text)).then((ok) => {
            this.copied = ok ? key : null;
            this.failed = ok ? null : key;
            setTimeout(() => {
                if (this.copied === key) {
                    this.copied = null;
                }
            }, 1600);
        });
    },

    label(key, idle) {
        if (this.copied === key) {
            return 'Copied';
        }

        if (this.failed === key) {
            return 'Could not copy. Select the text and copy it by hand.';
        }

        return idle;
    },

    select(key) {
        this.tab = key;
        this.$nextTick(() => document.getElementById(`client-tab-${key}`)?.focus());
    },

    move(event) {
        const index = tabs.indexOf(this.tab);
        const forward = document.documentElement.dir === 'rtl' ? 'ArrowLeft' : 'ArrowRight';
        const backward = forward === 'ArrowRight' ? 'ArrowLeft' : 'ArrowRight';
        const targets = {
            [forward]: (index + 1) % tabs.length,
            [backward]: (index - 1 + tabs.length) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        };

        if (! (event.key in targets)) {
            return;
        }

        event.preventDefault();
        this.select(tabs[targets[event.key]]);
    },
});

export default mcpDocs;

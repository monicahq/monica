// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

/**
 * The bar chart of the admin overview. Each bar is a button that names its own count and date. The
 * readout above the chart follows the bar that is pointed at, focused or tapped, and returns to the
 * best bar when none is. The chart is one tab stop: the arrow keys, Home and End move between bars.
 */
const acquisitionChart = ({ readout }) => ({
    resting: readout,
    shown: readout,

    show(bar) {
        this.shown = { phrase: bar.dataset.phrase, when: bar.dataset.when };
    },

    rest() {
        this.shown = this.resting;
    },

    leave(event) {
        if (this.$refs.bars.contains(event.relatedTarget)) {
            return;
        }

        this.rest();
    },

    move(event) {
        const bars = Array.from(this.$refs.bars.querySelectorAll('button'));
        const current = bars.indexOf(document.activeElement);
        const reading = getComputedStyle(this.$refs.bars).direction === 'rtl' ? -1 : 1;

        const targets = {
            ArrowRight: current + reading,
            ArrowLeft: current - reading,
            Home: 0,
            End: bars.length - 1,
        };

        if (current === -1 || !(event.key in targets)) {
            return;
        }

        event.preventDefault();

        const target = bars[Math.max(0, Math.min(bars.length - 1, targets[event.key]))];

        bars.forEach((bar) => bar.setAttribute('tabindex', bar === target ? '0' : '-1'));
        target.focus();
    },
});

export default acquisitionChart;

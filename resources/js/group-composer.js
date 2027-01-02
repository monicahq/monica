// SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

import lifeEventPeriodState from './life-event-period';
import meetingModeState from './meeting-mode';

const groupComposer = (projection) => ({
    ...meetingModeState(projection.meeting),
    ...lifeEventPeriodState(projection.period),
    date: projection.date,
    kind: projection.kind,
    noteUrl: projection.noteUrl,
    lifeEventUrl: projection.lifeEventUrl,
    typeId: projection.typeId,
    ticked: projection.ticked,
    meId: projection.meId,

    init() {
        this.watchMeetingEligibility();
    },

    meetingEligible() {
        return this.kind === 'activity'
            && this.meId !== ''
            && this.ticked.includes(this.meId)
            && this.ticked.some((id) => id !== this.meId);
    },
});

export default groupComposer;

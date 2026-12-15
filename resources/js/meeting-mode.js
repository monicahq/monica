// SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
//
// SPDX-License-Identifier: AGPL-3.0-or-later

// The state behind the "We met in person" question, shared by the life event panel and the group
// composer. The component using it defines `meetingEligible()` and calls `watchMeetingEligibility()`
// from `init()`. Methods only, no getters: a getter would be read once when this is spread.
const meetingModeState = (meeting) => ({
    meetingMode: meeting.mode,
    meetingTouched: meeting.touched,
    savedMeetingMode: meeting.saved,
    editingMeeting: meeting.editing,
    meetingSuggestions: meeting.suggestions,
    meetingCopy: meeting.copy,
    meetingNote: '',

    suggestedMeetingMode(typeId) {
        return this.meetingSuggestions[typeId] ?? 'unspecified';
    },

    followMeetingSuggestion(typeId) {
        if (!this.meetingTouched) {
            this.meetingMode = this.suggestedMeetingMode(typeId);
        }
    },

    chooseMeetingMode(mode) {
        this.meetingMode = mode;
        this.meetingTouched = true;
    },

    showsMeetingSuggestion(typeId) {
        return this.editingMeeting
            && this.savedMeetingMode === 'unspecified'
            && this.meetingMode === 'unspecified'
            && this.suggestedMeetingMode(typeId) !== 'unspecified';
    },

    clearsMeetingAnswer() {
        return this.editingMeeting && this.savedMeetingMode !== 'unspecified' && !this.meetingEligible();
    },

    resetMeetingMode() {
        this.meetingMode = meeting.mode;
        this.meetingTouched = meeting.touched;
        this.meetingNote = '';
    },

    watchMeetingEligibility() {
        this.$watch(
            () => this.meetingEligible(),
            (eligible) => {
                if (eligible) {
                    this.meetingNote = this.meetingCopy.asked;

                    return;
                }

                this.meetingNote = this.clearsMeetingAnswer() ? this.meetingCopy.clears : this.meetingCopy.gone;
            },
        );
    },
});

export default meetingModeState;

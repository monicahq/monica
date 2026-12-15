# Feature Specification: Keep in touch

**Feature Branch**: `2026-12-07-keep-in-touch` | **Created**: 2026-12-07 | **Status**: Draft

**Input**: “Implement Keep in touch on top of Last in touch: a rhythm per contact, a suggested moment to reconnect derived from Last in touch, a snooze, a Keep in touch page per vault, a dashboard block, an optional email digest, the same capabilities through the API and MCP, and the API, MCP and end user documentation. Match the design at https://claude.ai/code/artifact/6083be14-82e4-4880-8ad9-dcc130f5ae29.” The full brief (sections 1 to 16) was pasted with the command.

**Context**: Last in touch (spec 141, spec 171) answers “when did I last see this person?”. Keep in touch answers “when should I see them again?” and reads Last in touch as its only source. Nothing here records an interaction.

**Design**: copied in `design/`. Its **Flow** page is built: header button (`Flow1`), rhythm dialog (`Flow2`), a strip above the timeline that collapses (`Flow3`, `Flow4`), “it’s been a while” with a Snooze menu (`Snooze1`, `Snooze2`), snoozed with Undo (`Snooze3`). **Réglages** draws the digest setting (`Settings`). The four options of **Pistes** are not built. The Keep in touch page and the dashboard tab have no artboard.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Choose a rhythm for one person (Priority: P1)

Michael wants to see Jim every month. On Jim’s page he presses **Keep in touch**, picks **Every month**, reads “Next suggested moment: 6 January 2027”, and confirms. A strip above the timeline reads “Keep in touch · every month”, “Next in 4 weeks”, with Last in touch and the next date on a line running to today. He can change the rhythm or turn it off there at any time.

**Why this priority**: every other surface reads this configuration. **Independent Test**: turn it on with each rhythm, change it, turn it off, and read the header and the strip.

1. **Given** no rhythm, **Then** the header shows a plain **Keep in touch** button and there is no strip.
2. **Given** the dialog, **When** a rhythm is picked, **Then** Last in touch and the resulting next date show before saving.
3. **Given** **Every 45 days**, **Then** the next date is Last in touch plus 45 days; 0, a fraction or more than 3650 is refused with a reason.
4. **Given** a rhythm, **When** it is turned off, **Then** the strip goes, and the contact leaves every list, count, tab and digest.
5. **Given** the strip, **When** it is collapsed, **Then** one line shows the rhythm and the next date, and the device remembers it.

### User Story 2 - See who to reconnect with (Priority: P1)

**Keep in touch** in the vault navigation opens on **Needs attention** (Dwight, five weeks overdue, then Pam, due today), with **Upcoming** and **All**, and counters for needs attention, upcoming and snoozed. Rows show avatar and name (opening the contact), Last in touch and the time since, the rhythm, the next date, the status and quick actions.

**Why this priority**: it is what the feature exists for. **Independent Test**: place contacts in every status and read each view, its order, the counters and the empty states.

1. **Needs attention** lists due today and overdue, the longest overdue first; **Upcoming** lists effective dates after today, snoozed included, the soonest first; **All** lists every eligible configured contact by name.
2. Nobody needs attention but rhythms exist: “You’re all caught up”. Nobody has a rhythm: an explanation of how to choose one from a contact page.
3. A contact of another vault is neither listed nor counted.

### User Story 3 - Snooze without touching the history (Priority: P1)

Lorraine’s strip reads “It’s been a while · every month”, “2 weeks past”. Michael picks **Snooze › For one week (27 Jan)**. The strip reads “Snoozed until 27 January”, a confirmation offers **Undo**, and she leaves Needs attention, the tab and the digest until then.

**Why this priority**: an unactionable suggestion becomes pressure, which the brief forbids. **Independent Test**: snooze, cancel, and move the clock past the end.

1. The menu offers **Until tomorrow**, **For one week**, **For one month** and **Pick a date…** (after today only), each with its date.
2. A snooze changes neither Last in touch, nor the rhythm, nor the next date, nor any life event.
3. **Cancel snooze** or **Undo** removes it; recording a life event does not.
4. On its end date, with no new life event, she needs attention again with nobody acting.

### User Story 4 - Suggestions follow Last in touch (Priority: P1)

Recording, deleting or editing a life event, changing who was there, a type that stops updating Last in touch (once the existing recount ran), a future event reaching its day, a group event: each moves the suggestion exactly as it moves Last in touch, and the life event flow, endpoints and tools behave as before. **Independent Test**: for each way Last in touch changes, read the suggestion before and after.

### User Story 5 - Dashboard tab (Priority: P2)

The vault dashboard gains a **Keep in touch** tab, “People you might want to reconnect with”: up to five who need attention, longest overdue first, each with the time since Last in touch, the total, and a link to the page. Absent when nobody has a rhythm; “You’re all caught up” when nobody needs attention.

### User Story 6 - Email digest (Priority: P2)

In **Settings › Last in touch**, Michael chooses **Off** (default), **Daily** or **Weekly** (marked suggested), beside a preview built from sample people. One email lists, by vault, who needs attention with their Last in touch and a link to each vault’s page. It is never sent when nobody needs attention, is recorded in the account’s journal of emails, and creates no reminder.

**Independent Test**: set each choice, arrange contacts in every status in two vaults, run the digest.

### User Story 7 - API and assistants (Priority: P2)

An assistant answers “Who should I reconnect with this week?”, “stay in touch with Jim every three months”, “snooze Dwight until next Monday”. Every screen capability exists in the API and MCP, documented, and gives the same contacts, order and dates as the screens. Another account’s or another vault’s contact answers not found.

### User Story 8 - Help centre (Priority: P3)

A help centre page explains Keep in touch in the screens’ words, linked from help bubbles in the dialog and the settings page.

### Edge Cases

- No qualifying life event: count from the day it was turned on. Turned off then on: starts over, old snooze gone.
- 31 January monthly gives 28 (or 29) February; 29 February yearly gives 28 February.
- Five months without contact on a monthly rhythm is one suggestion, not five.
- A snooze ending before the next date changes nothing shown but its own end. A past snooze is ignored.
- Archived, partial or trashed: hidden everywhere, configuration kept, back on restore. Deleted for good: configuration goes too.
- On the user’s own contact the button stays, disabled, with the reason beside it.
- “Today” is the user’s today, in their timezone, as for reminders. The digest reads Last in touch as it stands; it never waits for or triggers a recount.

## Requirements *(mandatory)*

- **FR-001**: Users MUST be able to turn Keep in touch on per contact with every week, two weeks, month, three months, six months, year, or every N days (1 to 3650), change it, and turn it off. Off is the default; turning off removes the configuration and its snooze.
- **FR-002**: A configuration MUST store only its rhythm, its activation day and an optional snooze end. Next date, effective date, overdue duration and status MUST be computed.
- **FR-003**: The user’s own, archived, partial and trashed contacts MUST be refused and left out everywhere.
- **FR-004**: Next date = (Last in touch, else activation day) + rhythm, months and years landing on the last day of a shorter month. Effective date = later of the next date and the snooze end.
- **FR-005**: Status, in order: disabled (no configuration); snoozed (snooze end after today and after the next date); upcoming (effective date after today); due today; overdue. Needs attention = due today or overdue.
- **FR-006**: One computation MUST serve the contact page, the page, the dashboard, the digest, the API and MCP.
- **FR-007**: Keep in touch MUST NOT add anything that maintains Last in touch or a copy of it, and MUST NOT change the life event flow.
- **FR-008**: Snooze per story 3. The contact page and the rows offer Snooze only when the contact needs attention and Cancel snooze when snoozed; the API and MCP accept a snooze in any status.
- **FR-009**: Contact page per `Flow1` to `Snooze3`: header button carrying the rhythm when set, the dialog (offering turn off when set, and saying the digest will include the contact when it is on), the collapsible strip in the design’s words.
- **FR-010**: Keep in touch page per story 2, paged like other vault lists, with Snooze, Cancel snooze, Change rhythm and Turn off (confirmed first). It MUST NOT offer to record a life event or mark someone contacted.
- **FR-011**: Dashboard tab per story 5.
- **FR-012**: Digest per story 6, one email per period, through the existing digest delivery, at the account’s digest hour and timezone, weekly on Monday.
- **FR-013**: API endpoints and one MCP tool each for: list by view, read one, turn on, change rhythm, snooze, cancel snooze, turn off, read and set the digest choice. Every change is written to the account log with its source.
- **FR-014**: The API reference, the MCP catalogue and the help centre (story 8) MUST document it; the life event help pages mention that Last in touch feeds Keep in touch.
- **FR-015**: Every string translated (counted phrases by the rules), dark mode, phone width, WCAG 2.2 AA. No score, streak, percentage or reproach; wording such as “Time to reconnect”, “It’s been a while”, “You’re all caught up”.

### Key Entities

- **Keep in touch configuration**: one per contact at most; rhythm (count and unit day, week, month, year), activation day, optional snooze end.
- **Digest choice**: per account, beside its notification preferences; off, daily or weekly.

## Success Criteria *(mandatory)*

- **SC-001**: Turning it on takes under 30 seconds and three actions from the contact page.
- **SC-002**: Every surface gives the same status and dates for every contact: zero disagreements in the suite.
- **SC-003**: No ineligible or snoozed contact reaches Needs attention, the dashboard or a digest: zero in the suite.
- **SC-004**: Calendar boundaries (month ends, 29 February, year end) give the documented date in every tested case.
- **SC-005**: At most one digest per period, none in a period with nobody to list.
- **SC-006**: The page answers in under one second for a vault of 5,000 contacts with 1,000 rhythms.

## Assumptions

- Monica records no deceased state (only the Monica 4 importer reads one), so none is excluded or added. Partial contacts are excluded like in the main lists. Nothing archives a contact yet; the stored state is honoured.
- The Add a life event button the options draw in the strip is not built: the timeline’s own sits right under it.
- No feature flag. The collapsed strip is remembered on the device only.
- The brief’s table and column names are checked against the migration skill in the plan.

## Out of Scope

Automatic interaction detection, bulk configuration, rhythms inherited from groups or tags, AI suggestions, messages to contacts, scores, push notifications, a separate interaction record, recording from the Keep in touch page, a deceased state.

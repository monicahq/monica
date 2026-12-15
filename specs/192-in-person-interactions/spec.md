# Feature Specification: In-person interactions

**Feature Branch**: `main` (specification only)

**Created**: 2026-12-14

**Status**: Draft

**Input**: In-person interactions. A daily call can hide three years without a visit. Show when we last met and let me find people by that date, using the life events I already record.

## User Scenarios & Testing *(mandatory)*

### User Story 1: Tell a visit from a call (Priority: P1)

Pam wants to know when she last saw Jim without reading through months of messages.

**Why this priority**: One entry must answer both questions without extra work. **Independent Test**: Record a meal on 4 May and a call on 8 May with Jim, then open his page on 9 May.

**Acceptance Scenarios**:

1. **Given** Pam took part in both, **When** she accepts the supplied choices, **Then** Last in touch shows 8 May and Last seen points to the meal on 4 May.
2. **Given** the meal was over video, **When** she changes its answer to No, **Then** Jim shows “No recorded meeting” without a link and the call still sets Last in touch.
3. **Given** an interview whose type does not update Last in touch, **When** Pam records meeting Jim in person on 9 May, **Then** Last seen advances alone.
4. **Given** Pam records Jim and Dwight’s group dinner, **When** she selects only them, **Then** no question appears and neither date changes; selecting Me as well offers the same choice as on the dashboard and contact page.

### User Story 2: Keep an honest history (Priority: P1)

Pam usually plays games online but sometimes meets friends around a table.

**Why this priority**: A useful shortcut for tomorrow can give a wrong answer about yesterday. **Independent Test**: Change the Game default and compare an old game of unknown mode with a new one.

**Acceptance Scenarios**:

1. **Given** Game now defaults to remote, **When** Pam edits only the old game’s title, **Then** it remains unspecified and a new game starts at No.
2. **Given** Pam overrides No with Yes for Jim and Dwight, **When** she removes Jim, **Then** his previous meeting returns and Dwight keeps the game.
3. **Given** the game is Dwight’s latest meeting, **When** Pam deletes it and later restores it, **Then** his previous result returns first and the game returns on restoration.
4. **Given** an old supplied Visit and a custom type also called Visit, **When** Pam confirms only the supplied visit happened in person, **Then** only that event contributes, including after export and reimport.

### User Story 3: Record and find meetings outside the form (Priority: P1)

Pam logs calls from a client and asks her assistant which visit she recorded last.

**Why this priority**: The answer must travel with the event. **Independent Test**: Save three shared meals with the answer omitted, cleared and set to No respectively, then filter by each mode.

**Acceptance Scenarios**:

1. **Given** the supplied Meal default, **When** Pam runs the three filters, **Then** each finds exactly one meal and only the first supplies Last seen.
2. **Given** an older client edits the first meal without sending an answer, **When** Pam asks for Last seen, **Then** she gets the same date, precision and event as on the profile.
3. **Given** a more recent event outside the reader’s access, **When** the reader requests dates, links, lists or counts, **Then** every answer is identical to one without that event and public shares reveal neither mode nor Last seen.
4. **Given** the same three meals recorded through a group, **When** Pam filters the group history and the vault history, **Then** both return the same modes and totals for those meals.

### User Story 4: Find people I call but seldom see (Priority: P2)

Pam builds a Smart List of people in touch this month whom she last saw over a year ago.

**Why this priority**: The profile works without Smart Lists. **Independent Test**: On 14 December 2026 use four contacts called today, last seen on 13 December 2025, 14 December 2025, 1 December 2026 and unknown respectively.

**Acceptance Scenarios**:

1. **Given** those contacts, **When** Pam combines both conditions, **Then** only the first matches, with the anniversary itself excluded.
2. **Given** the same contacts, **When** she switches Last seen to this month and then unknown, **Then** only the third and then only the fourth match.

### Edge Cases

- A trip from 4 to 7 May contributes nothing before the 4th, shows exactly 6 May after the morning refresh on the 6th and exactly 7 May from the final refresh onward, even after a missed refresh.
- A meeting known only as April 2025 cannot establish a past meeting in mid-April; from 1 May it can show “April 2025”, never “1 April” or an exact elapsed day count.
- An April meeting and a meeting on 20 April establish at least 20 April, but no certain order: show April, link to the dated meeting as supporting evidence and do not claim it came last.
- A meeting without a usable date remains searchable by mode; with no dated result show “Meeting recorded, date unknown” and link to it rather than claiming none exists.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: In life event type settings, **Interaction** MUST retain **Updates “Last in touch”** and ask **Does this usually happen in person?** with the choices below and “You can change this when recording an event.”

| Initial choice | Supplied types, identified by origin rather than display name |
| --- | --- |
| Yes, in person | Meal, Restaurant, Visit, Time together, Concert, Cinema, Trip, Holiday, Hike, Excursion |
| No, remotely | Call, Message |
| It depends on the event | Argument, Marriage, Birth, Separation, Meeting, Interview, New job, Class, Training, Graduation, Medical appointment, Therapy, Illness, Hospital stay, Exercise, Move, Home improvement, Major purchase, Household task, Reading, Game, Hobby, Reflection, Decision, Achievement, Memory, Spiritual event, Other life event |

- **FR-002**: New and existing custom types MUST start at “It depends on the event” and subsequent default changes MUST leave all saved event answers untouched.
- **FR-003**: Contact, dashboard and group entry MUST offer **We met in person** with Yes, No and Unspecified only when the user participates with at least one other contact under the [presence rules](../181-life-event-presence/spec.md).
- **FR-004**: A new eligible event MUST suggest the selected type’s current choice until the user chooses an answer, including Unspecified, and saving without intervention MUST accept the suggestion.
- **FR-005**: Editing MUST retain the saved answer even across a type change unless explicitly replaced or cleared, and losing eligibility MUST explain and clear the answer on save without reapplying a default on a later edit.
- **FR-006**: Last seen MUST consider only visible, undeleted events in the contact’s vault marked Yes where both the user and that other contact participated, regardless of the type’s Last in touch setting.
- **FR-007**: An event with exact dates MUST count only from its start day and contribute one day: the start day for a single day or the earlier of today and the end day for any multi-day event, ignoring time and zone as Last in touch does.
- **FR-008**: A month, year or decade MUST qualify only once the whole period has elapsed and retain its full range of possible days, ignoring any placeholder day or time.
- **FR-009**: Last seen MUST show the smallest calendar unit covering all possible dates of the last meeting, from the latest of the meetings’ earliest possible days to the latest of their possible final days.
- **FR-010**: Every contact page except Me MUST show Last seen beside Last in touch even without a rhythm, linking to the meeting with the latest guaranteed day, breaking ties by finer precision then creation order and using the first recorded undated meeting only if no dated one qualifies.
- **FR-011**: All affected contacts MUST reflect saved changes, deletion, restoration, merges and imports immediately, with calendar changes applied by the morning refresh and any missed days caught up on the next successful run.
- **FR-012**: Existing history MUST remain unspecified unless the user confirms a classification, with the table offered as a suggestion only on explicit review of an eligible supplied event with a definite default.
- **FR-013**: Exports and imports MUST preserve defaults, answers, date precision and end dates before deriving Last seen, treating missing historical answers including Monica 4 imports as unknown regardless of the destination default.
- **FR-014**: The API, MCP and CLI MUST support reading and changing defaults and answers, retrieving Last seen with precision and source, and filtering vault and group histories by mode before counting and paging.
- **FR-015**: All entry points MUST keep omitted answers on edit, use FR-004 only for eligible new entries, treat explicit clearing as unspecified, reject invalid modes and preserve existing participation rules and unfiltered results.
- **FR-016**: Only accessible records MUST contribute to any result, including totals and links, and public shares MUST expose none of the new information.
- **FR-017**: Smart Lists MUST offer Last seen with the same date operators as Last in touch, including known and unknown, combinable with other criteria and reevaluated as time passes.
- **FR-018**: A comparison MUST hold for every possible latest day, with both no meeting and only undated meetings matching only “date unknown”, while a dated range crossing a cutoff is known but matches neither side.
- **FR-019**: All new controls and results MUST meet WCAG 2.2 AA, announce changes of eligibility and support every shipped language, including right to left layouts.

### Key Entities

- **Life event type** suggests a mode; **life event** records one answer for all its contact participants.
- **Contact** derives Last seen from those events and cannot have it edited independently.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Recording an ordinary shared meal or call takes zero additional actions compared with today.
- **SC-002**: At least four of five first-time readers identify both dates in Story 1 and explain that an empty history does not prove two people never met, without help.
- **SC-003**: Every dated, undated and day boundary example yields the same answer across readers, with zero future days, invented exact dates or inaccessible events disclosed.
- **SC-004**: All four Story 4 contacts match the expected sets and no existing Last in touch date or Keep in touch schedule changes solely from classifying an event.

## Assumptions

- An old meal may have been shared by video, and imported history may use a supplied type as a fallback, so [principle VI](../../.specify/memory/constitution.md) rules out silently backfilling even likely meetings.
- One answer covers the whole event and its duration; for mixed attendance the user can leave it unspecified or record separate events, with no per-person or per-day attendance tracking.
- [Smart Lists](https://github.com/monicahq/monica/tree/2026-12-10-smart-lists/specs/186-smart-lists) is a separate prerequisite for Story 4; [CLI support](https://github.com/monicahq/cli) requires a coordinated release in its own repository.
- No separate meeting records, scores, statistics, group summaries or new reminder objectives are in scope.

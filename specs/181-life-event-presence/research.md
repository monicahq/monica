# Research: Make “I was there” decide whether the user took part

Read from `main` on 2026-12-07 (`ef243f41d`, spec 180 merged). The column and the rows touched are in
[data-model.md](data-model.md).

## R1. Where the rule lives

- **Decision**: in `CreateLifeEvent` and `UpdateLifeEvent`, which every way in already reaches. After
  the people are gathered, the vault’s `is_me` contact is appended when presence is on and dropped when
  it is off. `UpdateLifeEvent::syncParticipants()` receives the list already corrected.
- **Rationale**: one place, so the form, the API, an assistant, a group and both imports cannot drift
  (FR-002). Principle I.
- **Rejected**: correcting the list in each controller (seven callers, the drift this spec removes); a
  model observer (hidden, and a backfill must not trigger it).

## R2. Presence nobody stated

- **Decision**: `CreateLifeEvent` takes `?bool $userWasThere = null`. Null means “nobody said”: the
  user was there exactly when their own contact is among the people given, the subject included. The
  group composer, the group API and both imports pass nothing. The API and an assistant pass null when
  the field is omitted. `UpdateLifeEvent` keeps a required `bool`; omitted on an update, the API passes
  the stored value, as today.
- **Rationale**: answers Q2 (people decide) and FR-011 (not there unless something says so) with one
  rule. A Monica 4 journal entry is recorded on the user’s own contact, so it comes out as attended
  without a special case.
- **Rejected**: a `false` default (a journal entry on the user’s own contact would then be refused);
  computing it in each caller.

## R3. Refusing “I was not there” on the user’s own life event

- **Decision**: a new ability `recordAbsence` on `ContactPolicy`, denied when the contact `is_me`, with
  the sentence “This is the contact that represents you, so you were there.” The actions call
  `$this->user->authorize('recordAbsence', $subject)` when presence is off, the subject being the
  contact the event is recorded on (on update, its participant at position 0). The form asks
  `inspect()` for the same sentence and draws the switch on, `aria-disabled`, described by it.
- **Rationale**: the rule is stated twice, once where the screen offers the switch and once where the
  action refuses, which is what `.claude/rules/policies.md` says a policy is for. Its neighbours
  `delete` and `demote` already deny on `is_me`.
- **Controllers**: the two web controllers catch `AuthorizationException` into
  `withErrors(['user_was_there' => ...])`; the API answers 422 with the message on `user_was_there`;
  the assistant relays the 422 through `answerThroughApi()`.
- **Rejected**: an exception class of its own (the policies rule removes those).

## R4. Who else was there

- **Decision**: `ContactLifeEventCandidateController` and `VaultLifeEventCandidateController` add
  `->where('is_me', false)`. On the dashboard, `contact_id` becomes required unless `user_was_there` is
  on; without it, `VaultLifeEventController::create()` records the event on the vault’s `is_me` contact.
  In `life-event-panel.js` the submit button is enabled by a subject or by the switch.
- **Rejected**: offering the user only as the first person (two ways to say one thing again, Q1 B).

## R5. The user’s own contact

- **Decision**: looked up as `Contact::query()->where('vault_id', ...)->where('is_me', true)->first()`.
  Appended after the people chosen (FR-004). When a vault has none, nothing is appended: no vault the
  application creates is in that state, but a vault built by a factory in the tests is, and failing
  there would have meant giving hundreds of tests a contact they do not care about.
- **Found while implementing**: `ReadMonicaFile::LIFE_EVENT_KEYS` lists the keys an import keeps, so
  `user_was_there` had to be added there as well as to the export (R6). The edit form also leaves the
  user's own contact out of the people it lists, since they can no longer be chosen there.
- **Rationale**: `CreateVault` creates it and `ContactPolicy` forbids deleting or demoting it, so the
  second reason spec 171 R1 gave (“a vault may have none”) no longer holds.

## R6. Export and import

- **Decision**: `WriteAccountExport` writes `user_was_there` next to `happened_on`. `WritesMonicaItems`
  passes `payload('user_was_there')`, null when absent, so an older export falls under R2.
  `WritesMonicaFourItems` passes nothing.

## R7. The stored default

- **Decision**: a new migration changes the column default to `false` with `->change()`, keeping its
  comment. The migration of 2026-11-29 stays as it is (the migrations skill).

## R8. Life events that already exist

- **Decision**: a backfill migration touching only life events created since the pull request of spec
  171 (#8086) was merged, `2026-11-29 23:39:56` UTC, trashed ones included so a restore stays
  consistent. Older ones are left exactly as they are (clarification of 2026-12-07).
  - Created from `contact`, `dashboard`, `api`, `mcp`: the participants follow the switch. When the
    participant at position 0 is the `is_me` contact, the switch is set on first.
  - Created from `group`, `import`, `day`, `module`: the switch follows the participants.
  - `participant_count` is written again for every event touched.
  - The counts, latest life event and Last in touch of every contact of a touched event are worked
    out again by a new job, `RecountLifeEventsOfContacts`, which uses `RecountsLifeEvents`. The
    migration dispatches it on `low`, delayed five minutes, as the migrations skill requires; the
    recount is safe to run twice.
- **Rationale**: query builder only, as the skill asks of a backfill. The recount stays in the one
  trait that owns it instead of a second SQL copy.
- **Rejected**: aligning everything (Q3 options A and B): before spec 171 every event says “was there”
  and almost none lists the user, so either the user lands on nearly every event or Last in touch moves
  back for almost every contact.

## R9. Display

- **Decision**: nothing changes. With the participants agreeing with the switch, the two view models
  merged with spec 180 already give every row of the table in the spec: on the dashboard the `is_me`
  contact is left out of `with` when the switch is on, on the user’s own page it is the page’s contact.
- **Verified by**: the view model tests gain the rows the spec lists, which cover it without new code.

## R10. Words

- New: the refusal sentence (R3). The API reference (`22-life-events.php`, `29-group-activities.php`),
  the API changelog of 2026-12-07, the two MCP tool descriptions and the portal page
  `4-record-a-life-event.md` change their sentence about the default and about being listed.

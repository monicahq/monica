# Research: Say whether you were there

Read from `main` on 2026-11-29. The column and the rule are in [data-model.md](data-model.md).
## R1. Storage

A boolean `user_was_there` on `life_events`, default `true`, so existing rows and every caller unaware
of it (API, group composer, both importers) behave as today. Rejected: adding the `is_me` contact as a
participant (puts the user on every timeline, and a vault may have none); a nullable “unknown” state.

## R2. Where the rule is read

`updates_last_in_touch` is read in three places, and each gains `user_was_there = true`:
`CreateLifeEvent::countOn()`, `RecountsLifeEvents::recountLifeEventsOf()` (used by update, destroy,
restore, merge, undo merge, import roll back and `RecountLastInTouchOfType`) and
`RecordLastInTouchOfTheDay::handle()`. `UpdateLifeEvent` already recounts on every save, so editing
presence needs only the column in its `update()`. Rejected: a model scope for a rule read three times.

## R3. Defaults

| Entry point | Field absent |
| --- | --- |
| Panel, creation | `false` (`$request->boolean()`; an unchecked switch is not sent) |
| Panel, editing | The switch always carries the stored value |
| API and MCP, creation / update | `true` / stored value kept |
| Group composer, group API, importers | `true`, no field |

So `CreateLifeEvent` takes `bool $userWasThere = true` and `UpdateLifeEvent` a required `bool`.

## R4. Dashboard

`VaultDashboardViewModel::lifeEventForm()` stops requiring the `is_me` contact; `LifeEventFormBlock`
takes `?Contact`, and with no `old('contact_id')` its projection gives `step: 'who'`, `subject: null`.
Its URLs already go through the `choosesSubject` branch. `life-event-panel.js` starts on `who` and
searches at once, resets to `who` on cancel, and guards `subject.id` in `searchPeople()`. A vault
without an `is_me` contact now gets the button too.

## R5. Departures from 3a, for the reviewer

| Departure | Why |
| --- | --- |
| Switch starts off | Clarification of 2026-11-29 |
| Type tile at 12%, not 16% | `x-section-mark` is the one tile a type wears everywhere. Rejected: a `strength` prop for one screen |
| Product labels instead of the Meal sample | Spec Assumptions |
| One column below `sm` | 3a is drawn at 620px only |

Every other value is copied from 3a; the header's 6% colour is `VaultColourEnum::faintTint()`.

## R6. The switch

`x-switch` gains `size` (`default`, `small`: 36 × 20 track, 16px knob) and `tone` (`primary`,
`success`), each property set in every `match` branch and never in the base
(`.claude/rules/components.md`). It already carries the contract; redrawing one would copy it into a
second file. The left `<label for="user-was-there">` names it; the sentence sits in a second label so
it is clickable, `aria-hidden` since the state is announced.

## R7. The sentence with the type

`Yes, I took part in this :type` is built in Alpine from the projection's copy, with the type name in
lower case, since the type changes without a reload. `monica:localize --check` checks `:count` only,
so a language with gendered demonstratives or capitalised nouns drops `:type` (French “Oui, j’y
étais”, German “Ja, ich war dabei”). The translation subagents are told so.

## R8. Duration, choices and labels

- **Duration** (fixed detail only): a number without `name`, a minutes or hours radio group, and a
  hidden `duration_in_minutes` computed in Alpine. Starts on hours; a stored value opens on hours when
  it divides by 60. Custom `duration` fields are unchanged.
- **Choices**: custom `radio` fields become pills, real radios visually hidden in a `role="radiogroup"`
  named by the left label. `select` and `multiselect` keep their controls. One file, no component.
- **Labels**: `x-field-input` is unchanged, so each control keeps its label, its optional mark and
  every reference to them. The row hides those labels visually (`[&_.text-label]:sr-only`, only the
  top legend for an address or a repeating group) and prints the label and the optional mark in its
  left column, `aria-hidden`. Rejected: a `labelHidden` prop, which lost the name of three field types.
- An optional radio field keeps a **Not recorded** pill; a click that clears cannot be reached by a screen reader.

## R9. API, MCP, documentation

The API, MCP and form changes are in [contracts/](contracts/api.md). Both MCP tools answer through the
API (`.claude/rules/mcp.md`), so only their schemas change. Documentation: the two portal pages, the
screenshot `1-contacts.lifeEvents.edit.webp` (`take-screenshot`), the API reference, the changelog.

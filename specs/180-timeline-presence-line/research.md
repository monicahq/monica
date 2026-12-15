# Research: Name the user last on a timeline when they were there

## R1. Where “you” comes from

- **Decision**: from `life_events.user_was_there`, read by the two timeline view models. The `is_me`
  contact is removed from the list of people when the flag is on, so the user is named once (FR-003).
  On the `is_me` contact’s own timeline the flag is ignored, since that contact is already excluded.
- **Rationale**: spec 171 keeps presence out of the participants; the flag is the stored truth.
- **Rejected**: adding the `is_me` contact as a participant (spec 171, research R1); reading only the
  `is_me` participant (a vault may have none, and the switch would still say nothing).

## R2. How the line is worded

- **Decision**: two new phrases, `With you` and `With :names and you`, beside the existing
  `With :names`. The view picks one of the three.
- **Rationale**: “you” after “with” takes a case in several shipped locales (German `Ihnen`, Russian
  `вами`), and the word before it changes too (`und`, `и`). Only a whole phrase lets a translator get
  both right, which the translations rule requires.
- **Rejected**: appending a translated `you` as one more name joined by `, ` (wrong case, no “and”).

## R3. What the view model hands the view

- **Decision**: each life event entry gains `userWasThere: bool`. `with` keeps its shape.
- **Rationale**: the names are links assembled in Blade today; the view model keeps saying who, and
  the view keeps choosing the phrase that wraps the links, as it already does with `With :names`.
- **Rejected**: the view model returning the finished line (moves HTML out of Blade).

## R4. Cost on the dashboard

- **Decision**: add `life_events.user_was_there` to the column list the dashboard already selects.
  No new query; `DashboardTimelineBlockBenchmarkTest` must still pass.

## R5. Scope

The group history is unchanged (FR-007). The details screen, the Markdown export and the delete
sentence stay as they are (spec, Assumptions). No API, MCP, schema or action change.

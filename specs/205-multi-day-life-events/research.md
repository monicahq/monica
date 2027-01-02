# Research: Life events that last several days

## R1. The rule on dates lives in the two actions

- **Decision**: `CreateLifeEvent` and `UpdateLifeEvent` throw `LifeEventPeriodIsInvalid` when the end is before the start, and store null when they are equal. `UpdateLifeEvent` takes `changesEndedOn` with `endedOn`, like `changesInPerson` with `inPerson`, and checks the kept end against the new start. It also refuses an end date that differs from the stored one when `date_precision` is not `day`. Every controller turns the exception into an error on `ended_on`.
- **Rationale**: an API update may send one date only, so request rules alone cannot compare them. A creation from the forms or the API always has day precision, so only the update checks it.
- **Imports**: an end date that is not after the start is dropped and the life event is kept. An exception would make the import leave out the whole life event.
- **Rejected**: `after_or_equal` in the requests, a second copy of the rule that misses the update of one date.

## R2. Last in touch is the latest last day, capped at today

- **Decision**: among the life events that count and have started, take the greatest of `ended_on` (day precision, when later than the start) or `happened_on`, then cap it at today in PHP. `CreateLifeEvent::countOn()` applies the same to its one life event. `last_life_event_at` keeps the start.
- **Rationale**: capping the greatest value equals taking the greatest capped value, so the query stays one aggregate that runs on every database. A day by day count over 20,000 random cases gave no difference.
- **Rejected**: `least()` or `min()` per row, spelled differently by each database.

## R3. The nightly job follows periods under way

- **Decision**: `lastInTouchContactIds()` also selects periods the user was there for that have started and whose `ended_on` is on or after the last finished run, or yesterday if that is earlier. With no remembered run, it takes every started period.
- **Rationale**: today it selects only starts of yesterday and today, so Last in touch would stop on the second day. The remembered run already exists for Last seen, and covers a trip that ended while the job was down.

## R4. One place words a period

- **Decision**: `App\ViewModels\Vaults\LifeEventPeriod`, beside `GroupPeriod`, gives the dates and the number of days. Dates reuse the translated `:start to :end`, without the year where the screen leaves it out today, and with it on both sides when the years differ. A period less precise than the day is worded by `GroupPeriod::between()`, with no count.
- **Consequence**: the dashboard reads "19 December to 22 December", then "4 days" under it.
- **Rejected**: the shorter "December 19–22". PHP has no interval formatter, and the order of day and month changes with the language and the chosen format.
- **Relative line** (dashboard): "Happening now" from the first to the last day, then "Yesterday" or "3 days ago" counted from the last day. Before the start, as today.
- **Duration beside a period**: written "Duration: 3 days" on the contact timeline and in the Markdown export. Without a period it stays "3 days".

## R5. The two forms share the end date field

- **Decision**: the component `x-life-event-end-date` and the module `life-event-period.js`, used by the life event panel and the group composer, as `x-meeting-mode` and `meeting-mode.js` are.
- **What it holds**: the Add button, the date input, the count and Remove. A hidden `ended_on` always goes with the form, empty without an end date, so removing it reaches the server as null.
- **Count**: worked out from the two days read as UTC, so a clock change never loses one. Its wordings come from `CountedPhraseWordings`, chosen with `Intl.PluralRules`, and sit in a polite live region.
- **End before start**: no count is shown and the server refuses. No `min` on the input: the browser would block the form with its own message.
- **Imprecise date**: the end date shows only if one is stored, so it can be kept or removed.

## R6. Days in the duration are a matter of form

- **Decision**: a third unit in the panel, 1,440 minutes each. A stored duration opens in the largest unit that divides it, so 24 hours reopens as 1 day. Storage, limit, API and `Duration` stay as they are. The group composer asks no duration and gains none.
- **Out of scope**: duration fields people add to their own types, which have their own input.

## R7. The MCP tool list is almost full

- **Measured on 2026-12-29**: 199,981 bytes for an ordinary account, for a cap of 200,000. The full list is at 213,982 for 230,000.
- **Decision**: `ended_on` costs about 75 bytes in each of the three tools. Shorten the descriptions of the same three tools by at least as much, starting with the second sentence of `create-group-life-event` and its repeated "As in create-life-event.". The cap stays.
- **Rejected**: raising the cap, which [spec 200](../200-mcp-tool-list-size/spec.md) set to keep a margin.

## R8. Open pull requests on the same files

| Pull request | Overlap |
| --- | --- |
| [#8421](https://github.com/monicahq/monica/pull/8421) | Changes what "today" is in `RecountsLifeEvents` and `CreateLifeEvent`. The cap of R2 must use that same today. |
| [#8362](https://github.com/monicahq/monica/pull/8362), [#8366](https://github.com/monicahq/monica/pull/8366) | The life event panel. |
| [#8364](https://github.com/monicahq/monica/pull/8364) | The date column of the dashboard, which a period makes wider. |

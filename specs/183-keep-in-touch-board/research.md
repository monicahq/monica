# Research: Keep in touch board

## R1. No declined state

**Decision**: no new column. Not decided yet holds every eligible contact without a rhythm (answer of
2026-12-09, merging the design’s Don’t keep in touch into it).

## R2. One move, one action

**Decision**: `MoveContactToKeepInTouchLane` takes the lane and dispatches to the existing
`CreateContactRhythm`, `UpdateContactRhythm` and `DestroyContactRhythm`. It returns a snapshot of the state before the move.
**Rationale**: the existing actions keep their rules and their log entries (FR-014); the API and MCP
already expose them, so a move needs no endpoint of its own (FR-015).
**Rejected**: the board posting to three different rhythm routes from JavaScript (the lane rule would
live in the browser).

## R3. Undo restores a snapshot held in the session

**Decision**: the move controller flashes the snapshot (rhythm frequency, days, `started_on`,
`snoozed_until`, or no rhythm) under one session key; Undo posts to a route that reads it and calls
`RestoreContactKeepInTouch`. Only the last move of the session can be undone (spec, Edge Cases).
Undo of a removal recreates the rhythm with its old start and snooze.
**Rationale**: the snapshot never travels through the browser, so it cannot be forged into another
contact or a date somebody never had.
**Rejected**: Undo as a plain move back (loses `started_on` and the snooze, against FR-011).
The API has no Undo: a client sets the state it wants.

## R4. A move between rhythm lanes ends the snooze

**Decision**: `MoveContactToKeepInTouchLane` clears `snoozed_until` when the frequency changes.
`UpdateContactRhythm` is not changed, so the contact page keeps its behaviour (answer of 2026-12-09).
Through the API a client ends the snooze with the existing `DELETE …/rhythm/snooze`.

## R5. The board is rendered by the server, the drag is Alpine

**Decision**: a Blade page; each lane is a `<section>` with a form per card holding a hidden `lane`
field. Drag and drop, the Move menu and the phone chips are one Alpine component
(`resources/js/keep-in-touch-board.js`) that fills the field and submits with Alpine Ajax, targeting
the board and the status line.
**Rationale**: no new package; the move works without JavaScript through the menu (it is a form).
`x-sortable-row` reorders inside one list and is not reused: a lane change is not a position.

## R6. Lanes, paging and filter

**Decision**: `KeepInTouchLaneEnum` (eight cases). A `KeepInTouchBoard` helper reads in one query the
vault’s eligible contacts (eligibility from `KeepInTouchList`) with their rhythm, then groups them. Each lane pages by 20 (`VaultKeepInTouchViewModel::PER_PAGE`); Show
more is `x-load-more` on a lane route. The filter is the `query` parameter the People list already
uses, on name and nickname, debounced, re-rendering the board.
**Rationale**: a vault holds hundreds of contacts (spec 181, R3); grouping in PHP is fine there.

## R7. Confirmation

**Decision**: the existing `x-modal.warning` opens before a move from a rhythm lane to Not decided yet, since
it deletes the rhythm (the contact page confirms Turn off, and CLAUDE.md asks for a warning). Every
other move is immediate. The API and MCP delete as `DELETE …/rhythm` already does.

## R8. Navigation

**Decision**: the sidebar entry is added as the first entry of the People group, key `keep-in-touch`,
icon `reload` (the one removed in `3de301606`), with no badge.

## R9. Dashboard

**Decision**: the dashboard Keep in touch tab stays and gains a “See them by rhythm” link (answer of
2026-12-09).

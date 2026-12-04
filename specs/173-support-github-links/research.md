# Research: Support requests redrawn, and linked to GitHub issues

## R1. One table keeps the links and their history

**Decision**: a `support_issue_links` row per linking. Unlinking sets `unlinked_at` and who did it, and
never deletes the row. A link is active while `unlinked_at` is null.
**Rationale**: the history needs both events with their author, and the row already holds them. Relinking
writes a new row, so each linking appears once in the history (spec edge case).
**Rejected**: hard delete plus a separate event table (two tables for one fact); adding link events to
`support_status_changes` (its `to_status` is required, and the user side may read it later).

## R2. The reference is parsed once, in the action

**Decision**: `App\Helpers\GithubIssueReference::parse(string): ?array{owner, repository, number}` reads
`owner/repository#number` and `https://github.com/owner/repository/issues|pull/number`, query string and
fragment ignored. `LinkSupportIssue` calls it and throws `ValidationException` on `reference` when it
returns null or when the issue is already active on the request (compared lower case).
**Rationale**: the web form, the API and the MCP tool must refuse with the same words; the controllers
only check `required|string|max:255`.
**Rejected**: a validation rule class in each controller (two copies of the rule).

## R3. Owner and repository are stored as typed, compared lower case

**Decision**: store what was typed after parsing; the duplicate check lowers both sides. The address is
built from the stored parts, `/issues/` always: GitHub redirects an issue number to its pull request.
**Rejected**: storing the kind (issue or pull request), since nothing reads it.

## R4. The history merges two sources in the view model

**Decision**: `SupportRequestViewModel::history()` reads the status changes and the link rows (a
linking at `created_at`, an unlinking at `unlinked_at`), sorted newest first as today. Lines: “Linked
:reference”, “Unlinked :reference”, neutral tone.
**Rejected**: a shared history model (abstraction for one screen).

## R5. Two screens, two view models

**Decision**: `SupportQueueViewModel` keeps the list only (rows gain `reference`, `plan`, drop `current`).
A new `SupportRequestViewModel` takes the summary, thread, status options, history, context and links.
`SupportController::show` renders `app.admin.support.show`. The route name and address do not change.
**Rationale**: one view model per screen (view-models skill). The queue parameters ride along on the
request URL, so the breadcrumb and the forms return to the same filtered view.

## R6. The GitHub filter

**Decision**: `SupportQueue` gains `linked` (`''`, `yes`, `no`) through `whereHas`/`whereDoesntHave` on
active links. The screen drops the **User** select; `SupportQueue` keeps `user` for the API and MCP.
`ListSupportQueue` gains a `linked` schema property.

## R7. Removing asks first

**Decision**: each row's remove control is `x-delete-action` with `:irreversible="false"`, size small,
ghost variant, `trigger-label` “Unlink :reference”. Linking again is the way back.
**Rationale**: `CLAUDE.md` asks a warning before every destructive control; `components.md` names this one.

## R8. Design to components

| Artboard part | Component |
| --- | --- |
| Tabs with counts | `x-tabs`, `x-tabs.item` |
| Filters | `x-input`, `x-select`, `x-button.secondary` |
| List panel, empty state, paging | `x-list-panel`, `x-empty-state` |
| Category, status | `x-badge` |
| Initials | `x-avatar-initials` |
| Panels | `x-panel` |
| Link field | `x-input` size small with `x-button.secondary` |
| Breadcrumb | a `nav` written in the view: one screen uses it, below the three file bar |

The list header row (Request, From, Opened) uses `x-caption`. The `x-help` skill is not needed: the
empty sentence of the panel says what a link is for.

## R9. MCP reach

**Decision**: `LinkSupportIssue` and `UnlinkSupportIssue` tools mirror the two API routes, gated by
`administers()` like the other admin support tools, so they answer only to an administrator's key
carrying the administration scope. `GetSupportQueueRequest` returns the links through the resource.
`UnlinkSupportIssue` answers its own sentence, the API answering 204.

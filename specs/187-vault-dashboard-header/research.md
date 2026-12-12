# Research: Remove the vault dashboard header

## R1. Heading of the page

- **Decision**: keep `<h1 class="sr-only">` with the vault name.
- **Rationale**: principle IX; every screen keeps one level one heading. The pattern already exists (`knowledge/note.blade.php`, `support/new.blade.php`). The breadcrumb and the page title name the vault for sighted readers.
- **Rejected**: promote the Timeline `<h2>` to `<h1>`, which fails on the four other views.

## R2. Where the paywall prompt goes

- **Decision**: inside the Timeline block, under the row holding the two buttons.
- **Rationale**: `.claude/rules/policies.md` keeps a refused control on screen with `aria-describedby` pointing at its reason; the reason must be on the same view as the control.
- **Rejected**: keep it above the views, where it would show on four views that have no button to explain.

## R3. Button order and style

- **Decision**: **Add somebody** first, primary; **Add a life event** second, secondary.
- **Rationale**: keeps today's styles, so the two remain distinct; one primary action per row.
- **Rejected**: both secondary, which loses the screen's main action.

## R4. Code that only fed the header

- **Decision**: delete `tile()`, `figures()`, `description()` and `lifeEventsSince()` from `VaultDashboardViewModel`.
- **Rationale**: spec FR-007; each is called only from the removed header (checked with grep over `app`, `resources` and `tests`). The phrases `:count reminder this week`, `:count favourite` and `:count life event in the last three months` are used nowhere else; `:count person|:count people` stays, used by four other files.

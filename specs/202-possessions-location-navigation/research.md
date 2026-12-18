# Research: Moving through the possessions screens without reloading

Alpine Ajax 0.12.7 is read from `node_modules/@imacrayon/alpine-ajax/src/index.js`; line numbers below refer to it.

## R1. Alpine Ajax `x-target.push`, not Turbo

- **Decision**: each entry of the two lists becomes a link with `x-target.push` aimed at one container.
- **Rationale**: the contacts list and the reminders already do this; it swaps one region, pushes the address,
  leaves new tab clicks alone (line 131) and works as a plain link with scripts off.
- **Rejected**: Turbo frames (no frame anywhere in the app); Turbo drive on these links (redraws the whole body,
  vault navigation included, against SC-001).

## R2. One container per screen, replaced rather than morphed

- **Decision**: the grid holding the list and its content gets an id (`possessions-browser` on All possessions,
  `possession-section` in the nine section views) and `x-merge="replace"`.
- **Rationale**: the app merges by morph by default. Morphing one section into another keeps elements whose
  `x-data` changed without starting them again, which breaks forms, menus and the photo viewer (FR-010). Replacing
  starts every component fresh, as `#contacts` and `#reminders-list` already do.
- **Rejected**: two targets (list and content) per screen: twice the ids for the same result.

## R3. Focus on the picked entry

- **Decision**: the current entry of each list carries `x-autofocus`.
- **Rationale**: after a merge the library focuses the first `[x-autofocus]` in the target (lines 442 to 449);
  replacing would otherwise drop focus to the body. Focusing it also scrolls it into view, so the page does not jump.
- `aria-current="page"` already marks the entry; the screen reader reads its name and state on focus (FR-005).

## R4. The tab's title

- **Decision**: one listener in `resources/js/app.js` on `ajax:after` copies the response's `<title>` into
  `document.title` when the request pushed history.
- **Rationale**: the library never touches the title, and `partials.meta` writes it through `Head::title()`, which
  takes no id. The fetched page is parsed into a template, which keeps `<title>`.
- Contacts and reminders gain the same behaviour; their titles do not change between picks, so nothing moves there.

## R5. Back and forward

- The library answers `popstate` on an entry it pushed with a full reload (line 127): the right page, not in place.
  The spec asks only for the right location or section, so this is kept.
- **Gap**: the entry the reader started on is not marked as the library's, so going back to it changes the address
  and nothing else. **Decision**: the same listener, on `ajax:send` for a pushing link, marks the current entry with
  `history.replaceState({ ...history.state, __ajax: true }, '')` once. Contacts and reminders are fixed too.

## R6. Failures and overlapping picks

- Not found or server error: the response lacks the target, so the library loads the address as a full page
  (`RenderError`, line 164): FR-008 holds unchanged.
- No connection: `fetch` rejects, the target keeps `aria-busy` (shown by `dim-when-busy`), and the failed request
  stays cached under its address, so only a reload retries. The spec's edge case says so.
- Overlap: the second pick takes over the target, the first response renders nothing (`PendingTargets`), but the
  address is pushed when each response arrives. A slow first response can leave the address bar on it. The
  quickstart checks it; if it shows, the R5 listener ignores a push from a response whose target was taken over.

# Research: Main photo in the list of possessions

## R1. Loading the main photo without a query per possession

- **Decision**: eager load `photos` in `PossessionsViewModel::possessions()`, constrained with
  `wherePivot('is_main', true)`, beside `possessionType` and `activeLoan`. One more query for the
  whole page, whatever the number of possessions.
- **Rationale**: `Possession::photos()` already orders the main photo first, and the pivot holds
  `is_main`; a possession holding photos has exactly one main photo (spec 201, FR-007). Constraining
  the eager load keeps the page from loading up to nine secondary files per possession.
- **Alternatives**: a new `mainPhoto` relation (a second name for what a constraint says); an
  unconstrained `with('photos')` (up to ten rows per possession for one used).

## R2. Which image and how it is served

- **Decision**: `route('files.variants.show', [$vault, $file, Possession::PHOTO_PREVIEW_PIXELS])`, the
  256 pixel square preview, exactly as `PossessionViewModel::mainPhotoUrl()` builds it for the header.
- **Rationale**: the route already scopes the file to the account and the vault, and is cached a
  year as immutable; the preview is square, so `object-cover` crops nothing and stays sharp at 2x in a
  32 pixel slot.
- **Alternatives**: the full photo (FR-002 forbids it); a smaller variant (not generated today, would
  need a migration of existing photos).

## R3. How it is drawn

- **Decision**: in `index.blade.php`, where a row's `photoUrl` is set, `<x-image>` replaces the
  type icon `<span>` at `size-8`, `rounded-md`, `object-cover`, on `bg-card` with a hairline ring,
  `alt=""`, `width` and `height` 32, default `loading="lazy"`. Otherwise the icon is drawn as today.
- **Rationale**: same slot and shape as the icon, so rows and cards keep their height (spec edge
  case on a failed load: the reserved size holds). `alt=""` because the name beside it is the link
  and says everything (FR-004); the existing `after:absolute` link already covers the photo, so a
  click on it opens the possession with no new focus stop. `<x-image>` lazy loads by default (FR-005).
- **Alternatives**: the header's round 64 pixel frame (too tall for a list row); a shared component
  (two uses, both in one file: under the extraction threshold of `.claude/rules/components.md`).

## R4. The flag

- **Decision**: no check of `file-upload` in the list.
- **Rationale**: the flag gates adding photos, not showing them; the possession's page shows existing
  photos with the flag off (spec 201 edge cases).

## R5. Proving the query count

- **Decision**: a view model test comparing the number of queries of `featured()` and `others()` for
  3 and 12 possessions with photos, as `ContactsViewModelTest` does with `DB::getQueryLog()`.

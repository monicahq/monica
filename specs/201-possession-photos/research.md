# Research: Photos of a possession

## R1. Where a photo is recorded

**Decision**: a pivot `possession_file` (possession, file, `is_main`, timestamps, unique pair), read through
`Possession::photos()`, a `BelongsToMany` of `File` ordered by the pivot's `created_at`.
**Rationale**: it is how transaction and valuation documents already attach files (`possession_transaction_file`,
`possession_valuation_file`), so reference counting, the grace period and the sweep of `AttachFile`/`DetachFile` apply
unchanged (constitution VIII).
**Rejected**: a `PossessionPhoto` model (nothing of its own beyond the pivot); `main_photo_file_id` on `possessions`
(a second source of truth for membership).

## R2. Scaling every photo

**Decision**: `ResizeImage` gains `bool $crop = true`. With `false` it calls `scaleDown()` instead of `cover()`, so it
never enlarges and keeps proportions. `AttachPossessionPhotos` writes the 2,048 pixel WebP to a scratch file on the
`local` disk and hands it to `CreateFile`, exactly as `UpdateContactAvatar` does.
**Rationale**: `ResizeImage` already refuses images over 8,192 pixels or too large for the memory left, orients after
resizing, drops EXIF (GD re-encodes) and keeps the first frame of an animation. `CreateFile` keeps the storage ceiling,
the checksum and the log. Its own shrink (`photo_max_side_in_pixels`) then only acts if an instance sets less than 2,048.
**Rejected**: a new scaling action (duplicates the memory guard); forcing the shrink inside `CreateFile` (changes image
fields for every caller).

## R3. The preview

**Decision**: one square variant of 256 pixels, suffix `_256`, recorded in `File::$variants` and served by the existing
`files.variants.show` route. The main photo on the page is the photo itself.
**Rationale**: the same mechanism as contact avatar thumbnails. Like them, the variant is not added to
`storage_used_in_bytes` (about 15 KB) and `DestroyFile` already deletes variants.

## R4. The limit of ten under concurrency

**Decision**: the action counts once before processing (cheap refusal), then, inside the transaction that attaches,
locks the possession row (`lockForUpdate()`) and counts again. A refusal at that point leaves the new files orphaned,
which the sweep removes like any orphan.
**Rejected**: a database constraint (none counts rows portably across SQLite, MySQL and PostgreSQL).

## R5. Who decides that a possession is full

**Decision**: `PossessionPolicy::addPhoto`, denying with "This possession already holds 10 photos." when it holds ten.
The screen inspects it to show the add control refused; the action authorizes it. That several files would overflow
stays in the action, since the screen cannot know how many will be picked.
**Rationale**: `.claude/rules/policies.md`, a rule written twice earns a policy. This is the first `PossessionPolicy`.

## R6. The full screen view

**Decision**: extract the dialog of `x-screenshot-gallery` (Alpine state, `x-trap`, Escape, arrows mirrored in right
to left, live announcement, position) into `x-image-dialog`; the gallery and the possession photos both use it. A
photo's `src` is set only once it has been shown, so opening the page loads no secondary photo at full size (SC-003).
**Rationale**: `.claude/rules/components.md`, two files sharing an accessibility contract are extracted. The copy that
differs ("Previous screenshot" or "Previous photo") becomes props.

## R7. Web interaction

**Decision**: plain multipart forms redirecting to the possession's page with a status, as
`PossessionTransactionDocumentController` does; the file field takes `multiple`. Removal uses `x-delete-action`.
**Rejected**: Alpine Ajax partial updates (the page already reloads for every other possession change).

## R8. Wording

The refusal over ten goes through `trans_choice(...)` with `:count` in every segment. Formats accepted are named once,
reused by the field hint, the validation and the API.

## R9. Constitution

Principle VII lists what a Possession holds. Photos are files attached to it, not a new fixed concept, but the
sentence goes stale: the change amends it (MINOR) to add "up to ten photos, one of them main", and
`spec/models/062-possession-in-progress.md` describes them.

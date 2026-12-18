# Data model: Photos of a possession

## `possession_file` (new pivot)

| Column | Type | Rule |
| --- | --- | --- |
| `id` | id | primary key |
| `possession_id` | foreign id, cascade on delete | the possession the photo belongs to |
| `file_id` | foreign id, cascade on delete | the photo, same account and vault, counted once by this row |
| `is_main` | boolean, default false | exactly one row is true per possession holding any |
| `created_at`, `updated_at` | timestamps | `created_at` orders the secondary photos |

Unique on (`possession_id`, `file_id`). Each column carries a `comment()`, as the sibling pivots do.

## `Possession`

- `photos()`: `BelongsToMany<File, $this>` through `possession_file`, `withPivot('is_main')`, `withTimestamps()`,
  ordered main first, then by `possession_file.created_at` and `possession_file.id`.
- `MAX_PHOTOS = 10`, `PHOTO_MAX_SIDE_IN_PIXELS = 2048`, `PHOTO_PREVIEW_PIXELS = 256`.

## `File` (unchanged)

A photo is a `File` with `mime_type` `image/webp`, `width` and `height` of the scaled photo, `size_in_bytes` counted
against the account, and `variants` holding `[{suffix: "_256", pixels: 256}]`.

## Invariants kept by the actions

| Action | Effect |
| --- | --- |
| `AttachPossessionPhotos` | refuses past ten; the first photo of a possession with none gets `is_main` true |
| `SetMainPossessionPhoto` | in one transaction, clears `is_main` on the others and sets it on this one |
| `DetachPossessionPhoto` | detaches and releases the file; if it was main, the earliest remaining becomes main |
| `DestroyPossession` | releases every photo with `DetachFile`, as it does for documents |

## Account log

`UserActionEnum` gains `PossessionPhotoAddition`, `PossessionPhotoRemoval` and `PossessionMainPhotoChange`, each with
the possession's name, logged on the `low` queue against the possession.

# Implementation Plan: Photos of a possession

**Branch**: `2026-12-17-possession-photos` | **Date**: 2026-12-17 | **Spec**: [spec.md](./spec.md)

## Summary

A possession holds up to ten photos through a `possession_file` pivot with an `is_main` flag. Every upload is scaled
to 2,048 pixels and written as WebP by `ResizeImage`, with a 256 pixel square preview, then stored through `CreateFile`
and counted by `AttachFile`. The possession's page replaces its placeholder with the main photo, the previews and a
full screen dialog extracted from `x-screenshot-gallery`. The API mirrors it; MCP reads it through `get-possession`.
Decisions: [research.md](./research.md). Schema: [data-model.md](./data-model.md). API: [contracts/api.md](./contracts/api.md).

## Technical Context

| | |
| --- | --- |
| Stack | PHP 8.4, Laravel, Blade, Tailwind CSS, Alpine.js; Intervention Image on GD (already installed) |
| Storage | one new pivot; files on the configured disk under `File::directoryFor()` |
| Testing | PHPUnit, `Storage::fake()`, `UploadedFile::fake()->image()` |
| Constraints | SQLite, MySQL, PostgreSQL; memory guard of `ImageDecodingMemory`; WCAG 2.2 AA; right to left |
| Scale | at most 10 photos and about 6 MB per possession |

## Constitution Check

| Principle | How it is met |
| --- | --- |
| I. Actions | three actions; web and API controllers only validate and translate refusals |
| II. Simplicity | reuses `ResizeImage`, `CreateFile`, `AttachFile`, `DetachFile`, the variant route; one boolean added to `ResizeImage` |
| III. Tests | every action, the policy, both controllers, the view model, the component, the migration's effect |
| IV. Laravel | pivot `BelongsToMany`, inline validation, `up()` only migration |
| V. Localized, safe | every string through `__()` or `trans_choice()`, `monica:localize`; removal warns first |
| VI. Nothing changes | no structure version is touched |
| VII. Stable core | not a new concept; the Possession sentence is amended (research R9) |
| VIII. Nothing disappears | detached photos follow the existing grace period and sweep |
| IX. Accessible | the dialog keeps the gallery's contract; refused add control per `policies.md` |
| X. API | contract in `contracts/api.md`; MCP through the possession resource |
| XI. Short | within every cap; `quickstart.md` omitted, the spec's independent tests carry it |

Gates pass, before and after design. No complexity to justify.

## Project Structure

```text
database/migrations/2026_12_17_000001_create_possession_file_table.php
app/Models/Possession.php                         photos(), three constants
app/Actions/ResizeImage.php                       bool $crop = true
app/Actions/AttachPossessionPhotos.php            new
app/Actions/SetMainPossessionPhoto.php            new
app/Actions/DetachPossessionPhoto.php             new
app/Actions/DestroyPossession.php                 releases photos
app/Policies/PossessionPolicy.php                 new, addPhoto
app/Enums/UserActionEnum.php                      three cases and their labels
app/Http/Controllers/App/Vaults/PossessionPhotoController.php        create, destroy
app/Http/Controllers/App/Vaults/PossessionMainPhotoController.php    update
app/Http/Controllers/Api/Possessions/PossessionPhotoController.php   index, create, destroy
app/Http/Controllers/Api/Possessions/PossessionMainPhotoController.php
app/Http/Controllers/Api/Possessions/PossessionPhotoContentController.php
app/Http/Controllers/Api/Possessions/PossessionPhotoPreviewController.php
app/Http/Resources/PossessionPhotoResource.php    new; PossessionResource gains photos
app/ViewModels/Vaults/PossessionViewModel.php     photos(), addPhotoAnswer(), upload URLs
resources/views/components/image-dialog.blade.php new, extracted from screenshot-gallery
resources/views/components/screenshot-gallery.blade.php   uses x-image-dialog
resources/views/app/vaults/possessions/_photos.blade.php  rewritten: main, previews, add, make main, remove
resources/views/app/vaults/possessions/show.blade.php     placeholder replaced by _photos
resources/views/app/vaults/possessions/form.blade.php     placeholder removed
routes/web.php, routes/api.php                    contract routes; web writes under flag:file-upload
resources/docs (API reference), docs/portal/*/9-templates-and-customisation/16-possessions.md
.specify/memory/constitution.md, spec/models/062-possession-in-progress.md
tests/Unit/Actions, tests/Unit/Policies/PossessionPolicyTest.php, tests/Unit/ViewModels,
tests/Feature/Controllers/App/Vaults, tests/Feature/Controllers/Api/Possessions,
tests/Feature/Views/Components/ImageDialogTest.php, tests/Feature/RouteProtectionTest.php
```

Web display needs no new route: the page links to `files.show` and `files.variants.show` (size 256), which already
check the account and the vault.

## Order of work

1. Pivot, relation, `ResizeImage` option, `PossessionPolicy`, the three actions, `DestroyPossession`, log cases.
2. Web controllers and routes, view model, `x-image-dialog` extraction (whole suite, as it changes a shared component),
   `_photos` and the page; the form loses its placeholder.
3. API controllers, resource, routes, API reference; `get-possession` checked through its existing test.
4. Help centre page and help bubble beside the add control, changelog entry, constitution and `spec/models` amendment,
   translations, `definition-of-done`.

## Risks

- `ResizeImage` is used by avatars and testimonials: the new parameter defaults to today's behaviour, and its existing
  tests stay green unchanged.
- A refused upload after processing leaves orphan files until the sweep; their size counts against storage for that
  time, as for any orphan.

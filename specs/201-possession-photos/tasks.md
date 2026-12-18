---

description: "Task list for photos of a possession"
---

# Tasks: Photos of a possession

**Input**: [plan.md](plan.md), [spec.md](spec.md), [research.md](research.md), [data-model.md](data-model.md), [contracts/api.md](contracts/api.md)

**Tests**: required by principle III, in the layer that owns each rule (`.claude/rules/testing.md`). Each test is written before the code it proves.

## Phase 1: Setup

- [X] T001 Create the pivot of data-model.md `possession_file` (`possession_file.possession_id`, `possession_file.file_id`, `possession_file.is_main`, `possession_file.created_at`, unique pair, column comments) with the migrations skill in database/migrations/2026_12_17_000001_create_possession_file_table.php
- [X] T002 Add data-model.md `Possession.photos` and the constants `Possession.MAX_PHOTOS`, `Possession.PHOTO_MAX_SIDE_IN_PIXELS`, `Possession.PHOTO_PREVIEW_PIXELS`, with their docblocks, in app/Models/Possession.php
- [X] T003 Test that `photos()` orders by data-model.md `possession_file.created_at` then id and exposes `possession_file.is_main` in tests/Unit/Models/PossessionTest.php

## Phase 2: Foundational

- [X] T004 [P] Test that `crop: false` scales down without cropping or enlarging and keeps the proportions, and that the default still crops (research R2) in tests/Unit/Actions/ResizeImageTest.php
- [X] T005 [P] Add `bool $crop = true`, choosing `scaleDown()` or `cover()` (research R2) in app/Actions/ResizeImage.php
- [X] T006 [P] Add `PossessionPhotoAddition`, `PossessionPhotoRemoval`, `PossessionMainPhotoChange` and their log labels (data-model.md Account log) in app/Enums/UserActionEnum.php
- [X] T007 [P] Test `addPhoto` permitted under ten, refused at ten with its sentence, refused when nobody is signed in (research R5) in tests/Unit/Policies/PossessionPolicyTest.php
- [X] T008 Create `PossessionPolicy::addPhoto` against data-model.md `Possession.MAX_PHOTOS` (research R5) in app/Policies/PossessionPolicy.php

**Checkpoint**: the schema, the scaling option and the policy exist; stories can start.

## Phase 3: User Story 1, putting a face on a possession (P1) MVP

**Independent Test**: `php artisan test --filter='AttachPossessionPhotos|PossessionPhotoController|PossessionViewModel|DestroyPossession'` passes; a possession with none shows its first photo large and the next ones as previews.

- [X] T009 [P] [US1] Test `AttachPossessionPhotos`: WebP at most 2,048 pixels and a `_256` variant, first photo main per data-model.md `possession_file.is_main`, several files in one call, refusal past ten with the `trans_choice` sentence (research R8), refusal of other formats, storage counted at the kept size, another account not found, the log asserted, the scratch file deleted in tests/Unit/Actions/AttachPossessionPhotosTest.php
- [X] T010 [US1] Create `AttachPossessionPhotos` (research R2, R3, R4): authorize `addPhoto`, check formats and count, scale through `ResizeImage` to a scratch file, `CreateFile`, preview variant, then lock, recount and attach with `AttachFile` in app/Actions/AttachPossessionPhotos.php
- [X] T011 [P] [US1] Test that deleting a possession releases its photos in tests/Unit/Actions/DestroyPossessionTest.php
- [X] T012 [US1] Release every photo with `DetachFile` beside the documents in app/Actions/DestroyPossession.php
- [X] T013 [P] [US1] Test `create`: redirect with status, inline validation of `photos` and `photos.*` (file, formats, `max_file_size_in_kilobytes`), the policy refusal and the storage refusal shown under the field, the wrong vault not found, not found with `file-upload` off in tests/Feature/Controllers/App/Vaults/PossessionPhotoControllerTest.php
- [X] T014 [US1] Create `PossessionPhotoController::create`, translating `AuthorizationException` and `NotEnoughStorageLeft` as `PossessionTransactionDocumentController` does, in app/Http/Controllers/App/Vaults/PossessionPhotoController.php
- [X] T015 [US1] Add `possessions.photos.create` under `flag:file-upload` in routes/web.php and to tests/Feature/RouteProtectionTest.php
- [X] T016 [P] [US1] Test `photos()` (main first, then by data-model.md `possession_file.created_at`, URLs from `files.show` and `files.variants.show` at 256, alternatives "Name, photo 2 of 3"), `addPhotoAnswer()` and the empty case in tests/Unit/ViewModels/Vaults/PossessionViewModelTest.php
- [X] T017 [US1] Add `photos()`, `addPhotoAnswer()` (inspecting `addPhoto`), `canUploadPhotos()` (`FlagState::isOn('file-upload', ...)`) and `addPhotosUrl()` in app/ViewModels/Vaults/PossessionViewModel.php
- [X] T018 [US1] Rewrite the partial: main photo large, previews below, the invitation when empty, the multiple file field with its hint that photos are made smaller and lose their location, the add control refused per `policies.md` at ten, an `x-help` bubble, in resources/views/app/vaults/possessions/_photos.blade.php
- [X] T019 [US1] Replace the placeholder with `_photos` in resources/views/app/vaults/possessions/show.blade.php, and remove its include in resources/views/app/vaults/possessions/form.blade.php
- [X] T020 [US1] Assert the page shows the photos block, the add form `action`, and the refused control's `aria-disabled` and `aria-describedby` in tests/Feature/Controllers/App/Vaults/PossessionControllerTest.php

## Phase 4: User Story 2, looking closely (P1)

**Independent Test**: `php artisan test --filter='ImageDialog|ScreenshotGallery|PossessionController'` passes and the whole suite stays green; with three photos the dialog opens, moves and closes with the keyboard.

- [X] T021 [P] [US2] Test the contract of the dialog (`role="dialog"`, `aria-modal`, `aria-labelledby` naming title and position, previous and next labels from props, absent for one image, live region) in tests/Feature/Views/Components/ImageDialogTest.php
- [X] T022 [US2] Extract the dialog and its Alpine state from `x-screenshot-gallery`, the labels as props and each `src` set only once shown (research R6), in resources/views/components/image-dialog.blade.php
- [X] T023 [US2] Use `x-image-dialog` in resources/views/components/screenshot-gallery.blade.php and rewrite any test asserting its old markup
- [X] T024 [US2] Open the dialog from the main photo and every preview, focus returning to the photo opened, in resources/views/app/vaults/possessions/_photos.blade.php
- [X] T025 [US2] Run the whole suite, since a shared component changed (`.claude/rules/components.md`)

## Phase 5: User Story 3, choosing the main photo (P2)

**Independent Test**: `php artisan test --filter='SetMainPossessionPhoto|PossessionMainPhotoController'` passes; a secondary photo made main swaps places.

- [X] T026 [P] [US3] Test that exactly one photo keeps data-model.md `possession_file.is_main`, a photo of another possession is not found, another account not found, the log asserted, in tests/Unit/Actions/SetMainPossessionPhotoTest.php
- [X] T027 [US3] Create `SetMainPossessionPhoto` in one transaction in app/Actions/SetMainPossessionPhoto.php
- [X] T028 [P] [US3] Test `update` (redirect with status, wrong vault not found) in tests/Feature/Controllers/App/Vaults/PossessionMainPhotoControllerTest.php
- [X] T029 [US3] Create `PossessionMainPhotoController::update` in app/Http/Controllers/App/Vaults/PossessionMainPhotoController.php, its route `possessions.photos.main.update` in routes/web.php and tests/Feature/RouteProtectionTest.php
- [X] T030 [US3] Offer "Make main photo" on every secondary photo only, in resources/views/app/vaults/possessions/_photos.blade.php

## Phase 6: User Story 4, removing a photo (P2)

**Independent Test**: `php artisan test --filter='DetachPossessionPhoto|PossessionPhotoController'` passes; removing the main photo promotes the earliest remaining one.

- [X] T031 [P] [US4] Test that the file is released, the earliest remaining by data-model.md `possession_file.created_at` becomes main, removing the last leaves none, a photo of another possession not found, the log asserted, in tests/Unit/Actions/DetachPossessionPhotoTest.php
- [X] T032 [US4] Create `DetachPossessionPhoto` in app/Actions/DetachPossessionPhoto.php
- [X] T033 [US4] Add `destroy` with its test (redirect with status, wrong vault not found) in app/Http/Controllers/App/Vaults/PossessionPhotoController.php and tests/Feature/Controllers/App/Vaults/PossessionPhotoControllerTest.php, its route outside the flag in routes/web.php and tests/Feature/RouteProtectionTest.php
- [X] T034 [US4] Add an `x-delete-action` per photo, warning that the removal is final, in resources/views/app/vaults/possessions/_photos.blade.php

## Phase 7: User Story 5, photos through the API (P3)

**Independent Test**: `php artisan test --filter='Api.*PossessionPhoto|Api.*PossessionMainPhoto|Api.*PossessionController'` passes; a photo is added, read, promoted and removed through the API alone.

- [X] T035 [P] [US5] Create `PossessionPhotoResource` (contracts/api.md Photo, data-model.md `possession_file.is_main`) in app/Http/Resources/PossessionPhotoResource.php, and add `photos`, main first, in app/Http/Resources/PossessionResource.php
- [X] T036 [P] [US5] Test index, create (201, `photos[]`, every refusal of contracts/api.md Upload with its field), destroy (204), another account's possession not found, with a shared `$jsonStructure`, in tests/Feature/Controllers/Api/Possessions/PossessionPhotoControllerTest.php
- [X] T037 [US5] Create `PossessionPhotoController` (index, create, destroy) in app/Http/Controllers/Api/Possessions/PossessionPhotoController.php
- [X] T038 [P] [US5] Test and create `PossessionMainPhotoController::update` in tests/Feature/Controllers/Api/Possessions/PossessionMainPhotoControllerTest.php and app/Http/Controllers/Api/Possessions/PossessionMainPhotoController.php
- [X] T039 [P] [US5] Test and create the content and preview controllers (inline WebP, `nosniff`, another vault not found) in tests/Feature/Controllers/Api/Possessions/PossessionPhotoContentControllerTest.php, app/Http/Controllers/Api/Possessions/PossessionPhotoContentController.php and app/Http/Controllers/Api/Possessions/PossessionPhotoPreviewController.php
- [X] T040 [US5] Add the six routes of contracts/api.md, writes under `flag:file-upload`, in routes/api.php and tests/Feature/RouteProtectionTest.php
- [X] T041 [US5] Assert `photos` (main first, contracts/api.md Photo) in the possession show test, which `get-possession` answers through, in tests/Feature/Controllers/Api/Possessions/PossessionControllerTest.php
- [X] T042 [US5] Document the endpoints and the `photos` attribute with the api-docs-writer skill in resources/docs

## Phase 8: Polish

- [X] T043 [P] Add a Photos section to the possessions help page, linked from the `x-help` bubble, with the writer and help-bubbles skills, in docs/portal/en/9-templates-and-customisation/16-possessions.md
- [X] T044 [P] Amend principle VII (MINOR, Sync Impact Report, version and date) in .specify/memory/constitution.md and describe photos in spec/models/062-possession-in-progress.md (research R9)
- [X] T045 [P] Write the What's new entry with the changelog skill in changelog/
- [X] T046 Run `php artisan monica:localize` and translate every new string with the translations skill in lang/*.json, and the help page in every docs/portal locale
- [X] T047 Review the changed views with the accessibility-reviewer agent and the change with the rules-reviewer agent, fixing what they confirm, in resources/views/app/vaults/possessions/_photos.blade.php and resources/views/components/image-dialog.blade.php
- [X] T048 Run the definition-of-done skill (tests, Pint, PHPStan, `reuse lint`) over the branch

## Dependencies

- Phase 1, then Phase 2, block everything.
- US1 needs Phase 2. US2 needs T018. US3 and US4 need T010 and T018, and are independent of each other. US5 needs T010, T027 and T032.
- Every task writing `_photos.blade.php` (T018, T024, T030, T034) runs in that order.
- Polish runs last; T046 after every string exists, T048 after everything.

## Parallel examples

- Phase 2: T004, T006, T007 together.
- US1: T009, T011, T013, T016 together, then their implementations.
- US5: T035, T036, T038, T039 together.

## Implementation strategy

MVP is Phases 1 to 4: photos added, shown and opened full screen. US3 and US4 follow, then the API, then Polish. Each phase ends green.

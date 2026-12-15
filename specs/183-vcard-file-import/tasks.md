---
description: "Tasks for importing a vCard file"
---

# Tasks: Import a vCard file

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: required by constitution III, each rule tested once, in the layer that owns it.

## Phase 1: Setup

- [X] T001 [P] Add fixture files `vcard-one.vcf`, `vcard-many.vcf` (The Office, mixed versions 2.1, 3.0 and 4.0, one embedded photo, one photo given as a web address, one sensitive value, one card with no `UID`, one `UID` carried by two cards), `vcard-apple.vcf`, `vcard-google.vcf` and `vcard-microsoft.vcf` (each written the way that application exports, with The Office as data), `vcard-partly-damaged.vcf` (a truncated card, a card with nothing to name it, a group card, a Latin-1 card, CRLF endings, lowercase markers) and `not-a-card.txt` in tests/Fixtures/Imports

## Phase 2: Foundational

- [X] T002 Generate `add_vcard_uid_to_contacts_table` with `php artisan make:migration`: nullable `string('vcard_uid')` with a comment, and an index on `['vault_id', 'vcard_uid']`, in database/migrations (research R6, migrations skill)
- [X] T003 Generate `backfill_contact_vcard_uids`: with `DB::table('contacts')`, in chunks by id, set `vcard_uid` from the unfolded `UID` line of `vcard` where a card is kept, in database/migrations (research R6)
- [X] T042 [P] Test the backfill: a kept card's `UID` reaches `vcard_uid`, a folded line is unfolded, a contact with no card stays null, in tests/Unit/Migrations/BackfillContactVcardUidsTest.php
- [X] T004 Add `vcard_uid` to the `#[Fillable]` list and the docblock of app/Models/Contact.php
- [X] T005 In `keepTheCard()` of app/Actions/ImportVCard.php, record the card's `UID` in `vcard_uid`; when the action was given no DAV address and no contact, remove the `UID` from the kept text (research R4, R6)
- [X] T006 Count the properties written to no field in app/Actions/ImportVCard.php and expose the number through a public read-only method (research R8)
- [X] T007 [P] Tests for T005 and T006: the identifier is recorded, a card with no DAV address loses its `UID` in the kept text, a device's card keeps it, the count of what no field took, in tests/Unit/Actions/ImportVCardTest.php
- [X] T008 [P] Add the case `VCard = 'vcard'`, its label "vCard" and its `accept()` branch in app/Enums/AccountImportSourceEnum.php, and `visitVCard(): void` in app/Contracts/SourceFormatVisitor.php. In the same task give both implementers the method, so the application still loads: app/Jobs/ReadAccountImport.php refuses the file and app/Actions/WriteAccountImportItem.php leaves the item out as `RefusedWhileWriting`, until T011 and T012 replace them. The enum's test is in tests/Unit/Enums/AccountImportSourceEnumTest.php
- [X] T009 [P] Add the cases `CardNotReadable`, `CardWithoutAName`, `GroupCardNotImported` and `ContactAlreadyHeld` with their labels in app/Enums/AccountImportReasonEnum.php

## Phase 3: User Story 1 - Bring a contacts export into a vault (P1) MVP

**Independent test**: quickstart steps 1 to 6 and 9.

- [X] T010 [US1] Create app/Actions/ReadVCardFile.php with `php artisan make:class`: cut the stream into cards on the `BEGIN:VCARD` and `END:VCARD` lines, insert one `contact` item per card (`source_uuid`, `name`, payload `{card, photo_bytes, counts}` with `card` base64 encoded, and a `position` whose remainder by `RANK_SPAN` is the card's number in the file, whatever its kind). A photo given as a web address, and every photo when the `file-upload` flag is off for the account, is counted in the summary as a photo found and left out, with no `photo_bytes`. Flush at 75 rows or 4 MB, then write the summary, `source_format`, `items_total` and a null `me_source_uuid` on the import (research R3, R4, R9)
- [X] T026 [US1] In app/Actions/ReadVCardFile.php, insert already left out, with their `name` when they have one: as kind `contact`, a card `VCardReader` refuses and any text after the last `END:VCARD` (`CardNotReadable`) and a card with no name, organisation, nickname, email address or phone number (`CardWithoutAName`); as kind `group`, a group card (`GroupCardNotImported`). Each card is one item, so found minus left out is what will be imported (FR-003, FR-009, SC-002)
- [X] T011 [US1] In app/Jobs/ReadAccountImport.php, make `formatOf()` return `VCard` when the first bytes after a byte order mark and white space are `BEGIN:VCARD` in any case, and add `visitVCard()` running `ReadVCardFile` (research R2)
- [X] T012 [US1] Add `visitVCard()` to app/Actions/WriteAccountImportItem.php: decode the card, call `ImportVCard` with the import's vault, `reachesSensitiveFields: true`, no contact and no DAV address, set the record, and keep under `written` the count of T006 and nothing else, since `written` is a map of counts that `writtenInsideItems()` sums (research R5, R8)
- [X] T013 [US1] Add `contactsAlreadyHeld()` to app/Models/AccountImport.php: the contact items with no outcome whose `source_uuid` is the `vcard_uid` or the uuid of a contact of this account, grouped by vault, the soft delete scope kept. It answers an empty list for an import that is not a vCard file. It is the one statement of research R6, read by T014, T015 and T033
- [X] T014 [US1] In app/Actions/StartAccountImport.php, add `addsContactsAlreadyHeld` (false by default). Inside the transaction, after the claim: when the import is a vCard file, the answer is false and the vault exists, mark the items of T013 for that vault as left out with `ContactAlreadyHeld` and clear their payload; then run `refuseAboveALimit()`, which moves into the transaction so a refused start marks nothing, counts only contact items with no outcome, and adds their `photo_bytes` to the storage total (research R7)
- [X] T015 [US1] In app/ViewModels/Settings/Account/Transfer/AccountImportViewModel.php, add `contactsAlreadyHeld()` (vault id, vault name and count, from T013), make the Me picker absent for a vCard import, and label the kind `values_kept_on_cards`
- [X] T016 [US1] In resources/views/app/settings/account/transfer/import.blade.php, inside the form's existing Alpine state (`vault`), add a `fieldset` shown and enabled only while the selected vault is one of T015: its legend says how many people of the file that vault already holds (`trans_choice`, one line per vault, shown for the selected one), and it holds two radios named `add_contacts_already_held` (`0` selected, `1`). Hide the Me picker for a vCard import (FR-007, components.md on `fieldset`)
- [X] T017 [US1] In `update()` of app/Http/Controllers/App/Settings/Account/Transfer/AccountImportController.php, validate `add_contacts_already_held` (`boolean`) inline, pass it to `StartAccountImport`, and refuse `me` for a vCard import
- [X] T018 [US1] In resources/views/app/settings/account/transfer/index.blade.php, widen the file control's `accept` (today `.json,application/json`) to `.vcf`, `.vcard` and `text/vcard`, and name the vCard file in the copy, there and where app/ViewModels/Settings/Account/Transfer/AccountTransferViewModel.php lists formats (FR-011)
- [X] T019 [P] [US1] Tests: one card, many cards, mixed versions, the same card twice gives two items, the Apple, Google and Microsoft files read with every name, email address, phone number, postal address, birthday and photo (SC-003), a photo's bytes, a web address photo and a photo with the flag off counted as left out, the summary, no Me, in tests/Unit/Actions/ReadVCardFileTest.php
- [X] T020 [P] [US1] Tests: a vCard file is recognised by its content, with and without a byte order mark, and a JSON file still is, in tests/Unit/Jobs/ReadAccountImportTest.php
- [X] T021 [P] [US1] Tests: a card becomes a contact of the default template with a new uuid and its kept card, a sensitive value is written, a web address photo is not fetched, what stayed on the card is counted, in tests/Unit/Actions/WriteAccountImportItemTest.php
- [X] T022 [P] [US1] Tests: cards already in the vault are left out by default with the reason and added when asked, a start refused by a limit marks nothing, the contact and storage limits count what is left, a card with no `UID` is never taken for Me, and a Monica export imported into the vault it came from still writes every contact, in tests/Unit/Actions/StartAccountImportTest.php
- [X] T023 [P] [US1] Tests: `contactsAlreadyHeld()` matches by `vcard_uid` and by uuid, never counts another account's contacts or one in the trash, in tests/Unit/Models/AccountImportTest.php; the counts per vault and no Me picker for a vCard import, in tests/Unit/ViewModels/Settings/Account/Transfer/AccountImportViewModelTest.php
- [X] T024 [P] [US1] Tests: `add_contacts_already_held` is validated and reaches the action, and the screen of a read vCard import holds the choice only when a vault holds a card, in tests/Feature/Controllers/App/Settings/Account/Transfer/AccountImportControllerTest.php
- [X] T025 [P] [US1] Test that rolling back a vCard import removes its contacts and their photo files and gives the storage back, in tests/Unit/Actions/RollBackAccountImportTest.php

## Phase 4: User Story 2 - A file that is only partly usable (P2)

**Independent test**: quickstart steps 7 and 8.

- [X] T027 [US2] In app/Actions/ReadVCardFile.php, throw `ImportFileIsNotReadable` with a translated sentence when the file holds no card that can be imported (FR-004)
- [X] T028 [US2] In app/Actions/ReadVCardFile.php, count per card the properties of a kind `VCardFieldMatching` maps to no field, as `values_kept_on_cards` in the summary (research R8)
- [X] T029 [US2] In app/ViewModels/Settings/Account/Transfer/AccountImportViewModel.php, name a left out card of a vCard import "Card :number: :name" (or "Card :number" with no name) from the item's `position` and `name` columns, since the payload is gone once an item is written or refused, and count in the report the values that stayed on their card from `writtenInsideItems()`
- [X] T030 [P] [US2] Tests: a damaged card, a truncated last card, a card with nothing to name it, a group card, a Latin-1 card, CRLF endings, lowercase markers, the count of values with no field, a file with no importable card refused, in tests/Unit/Actions/ReadVCardFileTest.php
- [X] T031 [P] [US2] Tests: the report line of a left out card and the count of values kept on cards, in tests/Unit/ViewModels/Settings/Account/Transfer/AccountImportViewModelTest.php

## Phase 5: User Story 3 - Import a vCard file through the API (P3)

**Independent test**: quickstart step 10.

- [X] T032 [US3] In `update()` of app/Http/Controllers/Api/AccountImportController.php, validate `add_contacts_already_held` (`boolean`) inline, pass it to `StartAccountImport`, and refuse `me_contact` for a vCard import
- [X] T033 [US3] In `show()` of app/Http/Controllers/Api/AccountImportController.php, add `contacts_already_held` (a list of `{vault, count}`, from T013) to the answer of every read import, empty when there is none, so the shape is the same for every kind of file (plan, Interface)
- [X] T043 [US3] In app/Http/Controllers/Api/AccountImportReportController.php, add to each left out item its `name` and its `card_number` (null for an import that is not a vCard file), and prove both in tests/Feature/Controllers/Api/AccountImportReportControllerTest.php (FR-003)
- [X] T034 [P] [US3] Tests: a vCard file is accepted, `add_contacts_already_held` is validated and reaches the action, the `show` structure with `contacts_already_held`, in tests/Feature/Controllers/Api/AccountImportControllerTest.php
- [X] T035 [P] [US3] Document the vCard file, `add_contacts_already_held`, `contacts_already_held` and the report's `name` and `card_number` in the import sections of resources/docs/api, and add the entry to resources/docs/api-changelog, following the api-docs-writer skill

## Phase 6: Polish

- [X] T036 [P] Add a guide page on importing a vCard file under docs/portal/en/8-sharing-export-and-sync, linked from its introduction, following the writer skill (FR-011)
- [X] T037 Run `php artisan monica:localize` and have Sonnet subagents translate the new strings in every locale under lang/, then `php artisan monica:localize --check`
- [X] T038 [P] Write the What's new entry in changelog/ following the changelog skill
- [X] T039 Run `vendor/bin/pint --dirty --format agent`, `vendor/bin/phpstan` and `PAO_DISABLE=1 php artisan test --parallel`, since `ImportVCard`, `StartAccountImport` and the import pipeline are shared by the other formats and by CardDAV
- [ ] T040 Walk quickstart.md in a browser, keyboard and screen reader included, and time the import of 1,000 cards against SC-001
- [X] T041 Run the definition-of-done skill, and the accessibility-reviewer and rules-reviewer agents on the diff

## Phase 7: Amendment of 2026-12-11 (FR-011, FR-013 to FR-015, user story 4)

**Goal**: Export and Import are two screens, the import screen names each accepted kind of file, and a vCard file can be imported from the People page of a vault, into that vault.

- [X] T044 Add `index()` to app/Http/Controllers/App/Settings/Account/Transfer/AccountExportController.php with the route `GET settings/account/exports` (`settings.accountExports.index`), the view resources/views/app/settings/account/transfer/export.blade.php and app/ViewModels/Settings/Account/Transfer/AccountExportsViewModel.php, holding the export form, the earlier exports and their polling
- [X] T045 Reduce resources/views/app/settings/account/transfer/index.blade.php to the import (upload, earlier imports) with app/ViewModels/Settings/Account/Transfer/AccountImportsViewModel.php, and delete AccountTransferViewModel and its test
- [X] T046 In resources/views/components/settings/sidebar.blade.php replace the one entry by Export and Import, and repoint every `settings.accountImports.index`, `current="transfer"`, export redirect, polling address, notification link and guide link that meant the export
- [X] T047 On the import screen, list the accepted kinds of file from the view model (name, one line, extension), built on app/Enums/AccountImportSourceEnum.php
- [X] T048 In app/Actions/CreateAccountImport.php take an optional vault, check it is of the account, and write `vault_id` at creation. Check every reader of `account_imports.vault_id` before the start, as plan.md lists them
- [X] T049 In app/Actions/StartAccountImport.php refuse another vault or a new vault for a bound import and use the bound vault when none is named. In app/Jobs/ReadAccountImport.php refuse a bound import that is not a vCard file
- [X] T050 Add app/Http/Controllers/App/Vaults/ContactImportController.php (`new`, `create`), its two routes, app/ViewModels/Vaults/ContactImportViewModel.php and resources/views/app/vaults/contacts/import.blade.php with the password confirmation modal, and link to it from the actions menu of resources/views/app/vaults/contacts/index.blade.php
- [X] T051 On the review screen and in `update()` of the settings controller, handle a bound import: the vault as text, no select, no new vault, the fieldset of FR-007 for that vault, no `vault` required
- [X] T052 In app/Http/Controllers/Api/AccountImportController.php take an optional `vault` on `POST /imports` and let `PUT` start a bound import without one. Update resources/docs/api/25-account-imports.php and the entry of resources/docs/api-changelog following the api-docs-writer skill
- [X] T053 [P] Tests, each in the layer that owns the rule: the two actions (bound vault, refusals, vault of another account), the job (bound and not a vCard file), the three view models, the controllers (the two settings screens answer, the vault form answers, wrong vault 404, upload redirects to the review, a bound start), the API (`vault` on POST, 422 on another vault), and tests/Feature/RouteProtectionTest.php for the new routes
- [X] T054 [P] Update the guide pages under docs/portal/en (the two screens, the import from a vault) and the What's new entry, redated to the day
- [X] T055 Run `php artisan monica:localize`, have Sonnet subagents translate the new strings, then pint, phpstan, the full suite and the definition-of-done skill

## Dependencies

- T002 → T003 → T042. T002 → T004 → T005. T006 after T005 (same file). T008 and T009 before any story.
- US1: T010 → T011 → T012; T013 → T014; T013 → T015 → T016 → T017. Its tests follow the task they prove.
- T026 sits in US1, after T010, and keeps its number: its tests are in T030. US2 needs T010, T026 and T015. US3 needs T013, T014 and T015.
- T037 after every story; T039 to T041 last.
- Phase 7: T044 → T045 → T046 → T047. T048 → T049 → T050 → T051 → T052. T053 follows each task it proves. T054 and T055 last.

## Parallel

- T001, T008 and T009 beside the migrations. T019 to T025 touch eight files and can run together once US1 is written.
- T019 and T030 share a file, as do T023 and T031: run each pair in sequence.
- T035, T036 and T038 beside any story phase.

## Strategy

MVP is US1: a file imports end to end with the choice of FR-007, and a card that cannot be imported is already an item left out with its reason (T026), so no card is ever skipped without a trace. US2 adds the refusal of a file with nothing to import, the count of values with no field, and the report line.

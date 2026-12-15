# Implementation Plan: Import a vCard file

**Branch**: `claude/carddav-file-import-7951e3` | **Date**: 2026-12-07 | **Spec**: [spec.md](spec.md)

## Summary

The import of 082 learns a third format. `ReadAccountImport` recognises a vCard file by its first
bytes, a new `ReadVCardFile` action cuts it into one item per card, and `WriteAccountImportItem`
writes each item through `ImportVCard`, the action a CardDAV save already uses. `StartAccountImport`
takes one new answer: whether to add the cards the vault already holds, which a new column
`contacts.vcard_uid` makes recognisable. Decisions are in
[research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel, Blade, Alpine.js, Tailwind CSS

**Primary Dependencies**: none added. `sabre/vobject` is already installed and used through `VCardReader`

**Storage**: one nullable column, `contacts.vcard_uid`, indexed with `vault_id`, and its backfill (R6). One new value of `account_imports.source_format` and new reasons on `account_import_items.reason`

**Testing**: PHPUnit. Action tests for the reader, the writer and the start; view model and controller tests for the choice; fixture files under `tests/Fixtures/Imports`

**Performance Goals / Constraints / Scale**: a file of 1,000 cards read and written within the existing batches (50 items or 30 seconds a run); the 512 MB upload limit is unchanged

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions hold the logic | Pass. `ReadVCardFile` is new; the writing reuses `ImportVCard`; controllers gain one validated input |
| II. Simplicity | Pass. No table, no new screen. One column, one enum case, one visitor method, one action |
| III. Tested | Pass. Each rule is tested in the layer that owns it, listed below |
| V. Localized | Pass. New strings through `__()` and `trans_choice()`, translated by Sonnet subagents |
| VI. Nothing changes under anybody's feet | Pass. An import only adds (FR-012); the rollback removes what the items created |
| VIII. Nothing disappears silently | Pass. Every card is an item with an outcome, and the report lists each one left out |
| IX. Accessible | Pass. The choice is a `fieldset` of two radios with a legend, disabled while hidden so it is neither read nor sent |
| X. API | Pass. The same endpoints accept the file and the choice; the API reference is updated. No MCP tool exists for imports, so none is added |
| XI. Short record | Pass. No data model or contract file: the one column is in R6 and the interface is four lines below |

Re-checked after design: no change.

## Project Structure

```text
app/Enums/AccountImportSourceEnum.php            # case VCard, label "vCard", accept() calls visitVCard()
app/Enums/AccountImportReasonEnum.php            # CardNotReadable, CardWithoutAName, GroupCardNotImported, ContactAlreadyHeld
app/Contracts/SourceFormatVisitor.php            # visitVCard()
app/Jobs/ReadAccountImport.php                   # formatOf() sniffs BEGIN:VCARD; visitVCard() runs ReadVCardFile
app/Actions/ReadVCardFile.php                    # new: cut the stream into cards, one item each, the summary
app/Actions/WriteAccountImportItem.php           # visitVCard(): ImportVCard, keeps what stayed on the card
database/migrations/, app/Models/Contact.php     # add_vcard_uid_to_contacts_table, backfill_contact_vcard_uids, the property
app/Actions/ImportVCard.php                      # records vcard_uid; drops UID from a card with no DAV address; counts what no field took
app/Models/AccountImport.php                     # contactsAlreadyHeld(), the one statement of R6
app/Actions/StartAccountImport.php               # addsContactsAlreadyHeld; marks items; limits count what is left
app/ViewModels/Settings/Account/Transfer/AccountImportViewModel.php   # contactsAlreadyHeld(), no Me for vCard, kind labels
app/ViewModels/Settings/Account/Transfer/AccountTransferViewModel.php # names vCard among the accepted files
resources/views/app/settings/account/transfer/import.blade.php        # the choice, the per vault counts
resources/views/app/settings/account/transfer/index.blade.php         # the upload card says a vCard file is accepted
app/Http/Controllers/App/Settings/Account/Transfer/AccountImportController.php  # update: add_contacts_already_held
app/Http/Controllers/Api/AccountImportController.php                  # update: add_contacts_already_held; show: contacts_already_held
app/Http/Controllers/Api/AccountImportReportController.php            # name and card_number of a left out item
docs/portal/en/8-sharing-export-and-sync/, resources/docs/api/        # the guide page, the API reference
lang/*.json, changelog/                          # strings, What's new entry
tests/Fixtures/Imports/*.vcf                      # one card, many cards, mixed versions, damaged, group, photo
```

## Design notes

- **Interface**: the web form and the API `PUT` take `add_contacts_already_held`, a boolean, false by
  default. It is ignored when the import is not a vCard file (guarded in the action) or the vault is
  new. The API `show` answer of every read import gains `contacts_already_held`, a list of
  `{vault, count}`, empty when there is none. `me` and `me_contact` are refused for a vCard import.
- **The screen**: the form already holds the selected vault in Alpine. A `fieldset` of two radios is
  shown and enabled only while that vault holds a card of the file, and its legend says how many
  (`trans_choice`). A new vault, or one holding none, asks nothing, as FR-007 says.
- **The summary** uses the existing kinds so the screen needs no new label except one: `contacts`,
  `contact_fields`, `addresses`, `photos`, `groups` (found and left out), plus `values_kept_on_cards`. An unreadable card is a
  `contact` found and left out.
- **The report**: a left out card shows as "Card 14: Jim Halpert", from the item's `position` (its
  remainder by `RANK_SPAN` is the card's number) and `name`, which outlive the payload.
- **Storage**: `photo_bytes` of the contact items still to write is added to the bytes
  `refuseAboveALimit()` compares with the storage limit.
- **Order in `StartAccountImport`**: validate, then inside the transaction: claim, mark the cards
  already there, check the limits, settle the vault, start. A start a limit refuses marks nothing.
- **One query**: `AccountImport::contactsAlreadyHeld()` states R6 once, for the start, the screen and the API.

## Amendment of 2026-12-11

Three changes asked for after the first implementation: FR-011 reworded, FR-013 to FR-015 and user story 4 added.

- **Two screens (FR-013)**: `GET settings/account/exports` is `AccountExportController::index` (`settings.accountExports.index`) with its own view `transfer/export.blade.php` and view model `AccountExportsViewModel`. `settings/account/imports` keeps the upload and the earlier imports, in `transfer/index.blade.php` with `AccountImportsViewModel`. `AccountTransferViewModel` is deleted, one view model per screen. The settings sidebar gets two entries, Export and Import. Every redirect, polling address, notification link and guide link that pointed at the shared screen for an export points at the export screen.
- **The accepted kinds (FR-011)**: the import screen lists the three kinds above the upload, one item each: its name, one line saying what it is, its extension. The list comes from the view model, built on `AccountImportSourceEnum`, so a fourth kind appears without touching the view.
- **Import from a vault (FR-014, FR-015)**: `GET vaults/{vault}/contacts/import` (`contacts.imports.new`) and `POST vaults/{vault}/contacts/import` (`contacts.imports.create`, in the `password.confirm` group, throttled as the settings upload) in a new `App\Http\Controllers\App\Vaults\ContactImportController`, with `ContactImportViewModel` and `app/vaults/contacts/import.blade.php`. The People page links to it from its actions menu. The form carries `x-modal.confirm-password`, as the settings form does, since a redirect to the confirmation screen would lose the file. After the upload the person is sent to the existing review screen.
- **Where the vault is remembered**: `CreateAccountImport` takes an optional vault, checks it belongs to the account, and writes it to `account_imports.vault_id` at creation. An import that is read and already has a `vault_id` is bound to it. No new column, provided every reader of `vault_id` tolerates a value before the start (`AccountImport::vaultIds()`, the "already imported into" query, the API resource, the discard path, the rollback). If one does not, a nullable `bound_vault_id` column is added instead and the plan says so.
- **The lock is in the action**: `StartAccountImport` refuses a start that names another vault or a new vault for a bound import, and uses the bound vault when none is named. `ReadAccountImport` refuses a bound import whose file is not a vCard file.
- **The review screen** for a bound import shows the vault as text in place of the select and the new vault field, and shows the fieldset of FR-007 for that vault without the Alpine condition. `update()` does not require `vault` or `vault_name` then.
- **API (principle X)**: `POST /imports` takes an optional `vault` (slug or id). The import then answers `vault` from the start, and `PUT /imports/{accountImport}` needs neither `vault` nor `vault_name` and refuses another one with 422. Reference and API changelog updated.

Defaults taken without asking: the vault is locked, not merely preselected, and the review stays the existing settings screen.

## Tests

Listed once, in [tasks.md](tasks.md), each in the layer that owns the rule.

## Complexity Tracking

None.

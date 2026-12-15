# Implementation Plan: Mark a contact as deceased

**Branch**: `2026-12-11-mark-contact-deceased` | **Date**: 2026-12-11 | **Spec**: [spec.md](spec.md)

## Summary

A contact gains a deceased state and a partial date of death on its own row. Three actions mark, edit
and remove it, each in one transaction, reusing `DeactivateReminders`, `ReactivateReminders` (a new
`contact_deceased` reason), `CreateLifeEvent` and `CreateManualReminder`. Keep in touch and birthdays read
the state; ten screens show it; the API, MCP, export and both importers carry it. Decisions:
[research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.4+, current Laravel. **Frontend**: Blade, Tailwind, Alpine, Alpine Ajax, no new package.
**Storage**: five columns on `contacts`, two enum cases, one backfill, [data-model.md](data-model.md).
**Interfaces**: [contracts/api.md](contracts/api.md), [contracts/web.md](contracts/web.md).
**Testing**: PHPUnit, `RefreshDatabase`, `travelTo` for every date rule. **Scale**: per contact; list filter indexed.

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | Three transition actions; controllers, tools and the import call them |
| II. Simplicity | Columns on `contacts`, an existing reason mechanism, no observer, no new table |
| III. Tested | Tests below |
| IV. Laravel | `up()` only migrations, inline validation, one named route per line |
| V. Localized | Strings through `__()`, neutral wording, `monica:localize`; removal is confirmed in its dialog |
| VI. Nothing changes under feet | Fields, relationships, life events and Last in touch untouched (data-model, Untouched) |
| VII. Stable core | A contact attribute, independent of templates |
| VIII. Nothing disappears silently | Suspended reminders say why and come back; the rhythm row is kept |
| IX. Accessible | [contracts/web.md](contracts/web.md); refused options stay with their reason |
| X. API | Four endpoints and four tools in the same change |
| XI. Short record | Within caps |

No violation, no complexity tracking.

## Project Structure

```text
database/migrations/*_add_deceased_to_contacts_table.php, *_backfill_deceased_contacts_from_imports.php
app/Models/Contact.php; database/factories/ContactFactory.php (deceased() state)
app/Enums/ReminderInactiveReasonEnum.php, ReminderOccurrenceCancelledReasonEnum.php, UserActionEnum.php
app/Helpers/DeathDate.php                                         # parts, validation, age at death, wording
app/Actions/MarkContactAsDeceased.php, UpdateContactDeath.php, RemoveContactDeceasedStatus.php
app/Policies/ContactPolicy.php                                    # keepInTouch() refuses a deceased contact
app/Helpers/KeepInTouchList.php, KeepInTouchBoard.php, VaultReminderDates.php
app/Http/Controllers/App/Vaults/ContactDeceasedController.php, ContactReminderActivationController.php
app/Http/Controllers/Api/ContactDeceasedController.php, ContactReminderActivationController.php,
  ContactController.php, ContactSummaryController.php; app/Http/Resources/ContactResource.php
app/Mcp/Tools/MarkContactAsDeceased.php, UpdateContactDeath.php, RemoveContactDeceasedStatus.php,
  ReactivateContactReminder.php; app/Mcp/Servers/MonicaServer.php
app/ViewModels/Vaults/ContactViewModel.php, ContactDeceasedBlock.php, ContactRemindersViewModel.php,
  ContactDeadlinesBlock.php, ReminderViewModel.php, FieldReminderBlock.php, ContactsViewModel.php,
  SearchViewModel.php, RelationshipsBlock.php, ImmediateFamilyBlock.php, FamilyTreeBlock.php
app/ViewModels/Vaults/RelationshipFormViewModel.php; app/Http/Controllers/App/Vaults/Contact/VaultLifeEventCandidateController.php
app/Actions/WriteAccountExport.php, ReadMonicaFile.php, ReadMonicaFourFile.php, WritesMonicaItems.php,
  WriteAccountImportItem.php; app/Models/AccountImportItem.php (rank of `deceased`)
resources/views/app/vaults/contacts/show.blade.php, _deceased.blade.php, _facts.blade.php, _reminders.blade.php,
  reminders/_row.blade.php, _relationships.blade.php, _immediate-family.blade.php, _family-tree-node.blade.php,
  _groups.blade.php, index.blade.php, relationships/_candidates.blade.php, _life-event-candidates.blade.php
resources/views/app/vaults/search/_row.blade.php; resources/js/deceased-dialog.js (registered in app.js)
resources/docs/api/06-contacts.php, the reminders file, api-changelog/2026-12-11.php; lang/*.json
docs/portal/en (help page and bubble), changelog entry, docs/FEATURES.md
```

**Structure Decision**: existing folders only; tests sit beside the existing tests of each class.
`ContactDeceasedBlock` builds the three dialogs so `ContactViewModel` grows by one method.

## Order of work

1. Migration, model, factory state, enums, `DeathDate` with its calendar tests first (FR-002, FR-007).
2. The three actions, the `keepInTouch` refusal, the reactivation of one reminder.
3. Keep in touch, board, digest and birthdays exclusions (R3).
4. Web controllers, the dialogs, the contact page and its reminders block.
5. The indicator on the other screens and the contact list filter.
6. API controllers, resource, filter, docs; then the four MCP tools.
7. Export, import, Monica 4 reader, backfill (R7, R8).
8. Strings and translations, help page, changelog, FEATURES.md; side by side check with the design
   (quickstart), the whole suite, `definition-of-done`.

## Tests

| Test | Proves |
| --- | --- |
| `DeathDateTest` | Each precision; future and before birth refused at shared precision; 29 February; month alone refused; age at death |
| `MarkContactAsDeceasedTest` | Defaults, chosen suspensions, life event (new type, existing, no year), Last in touch kept, remembrance, partial contact, not archived, twice refused, rollback on failure, log, another account |
| `UpdateContactDeathTest`, `RemoveContactDeceasedStatusTest` | Remembrance moved or stopped; only `contact_deceased` reactivated; rhythm eligible again; life event kept; log |
| `ContactPolicyTest` | `keepInTouch` refused for a deceased contact |
| `KeepInTouchListTest`, `KeepInTouchBoardTest`, `SendKeepInTouchDigestTest`, `VaultReminderDatesTest` | Deceased left out; kept reminders still listed |
| View model tests | Badge wording per precision, no current age, Died fact, suspended reminders and reason, `isDeceased` on each screen, filter |
| Web and API controller tests | Routes answer, validation, 422 refusals, flash or resource shape, wrong vault 404, filter leaves living out |
| Export, import, `ReadMonicaFourFileTest`, backfill test | Round trip; `is_dead` with and without date; only the importer’s death events mark |
| View tests | The contract of [contracts/web.md](contracts/web.md) |

MCP tools get no file of their own (`.claude/rules/mcp.md`); the catalogue and compartment walks cover them.

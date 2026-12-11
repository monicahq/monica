# Research: Import a vCard file

Read in the code on 2026-12-07. Each entry is a decision the plan rests on.

## R1. A vCard file is a third source of the same import

**Decision**: add `AccountImportSourceEnum::VCard` and a `visitVCard()` to `SourceFormatVisitor`. `ReadAccountImport` and `WriteAccountImportItem` are its two implementers and each gains one method.
**Rationale**: the upload, the reading job, the items, the batches, the rollback, the report, the email and the changelog entries are all keyed on the import, not on the format. `account_imports.source_format` is a string of 32, so the new format needs no migration of its own.
**Alternatives**: a separate "import contacts" screen in the vault. Rejected: a second preview, report and undo to keep in step.

## R2. Telling the format apart

**Decision**: `ReadAccountImport::formatOf()` reads the first bytes of the stream, skipping a byte order mark and white space. `BEGIN:VCARD` in any case means vCard. Anything else goes to the JSON reader as today.
**Rationale**: both controllers validate `file` and a size only, and the upload is stored under one name, so the content is the only thing that tells. A `.vcf` renamed `.json` still works, and the reverse.

## R3. Splitting the file into cards

**Decision**: a new action `ReadVCardFile` cuts the stream into cards itself, line by line, from a `BEGIN:VCARD` to its `END:VCARD`, and hands each text to `VCardReader`.
**Rationale**: `Sabre\VObject\Splitter\VCard` parses as it splits and throws on the first card it cannot read, which would refuse the whole file and break FR-003. Cutting on the two marker lines needs no parsing, so a damaged card costs one card. Text after the last `END:VCARD` is one more unreadable card (the card "cut off in the middle" of story 2).
**Alternatives**: the Sabre splitter with a catch. Rejected: after a parse error the position in the stream is not defined.

## R4. One item per card, the card text in the payload

**Decision**: each card is one `account_import_items` row of kind `contact`: `source_uuid` is the card's `UID` when it fits 64 characters, `name` the name `ImportVCard` would give it, `payload` is `{card, photo_bytes, counts}`, with `card` base64 encoded, and `position` carries the card's number in the file. A card `VCardReader` refuses, or with nothing to name it, is inserted already left out with a reason. A group card is kind `group`, left out. Rows are inserted when 75 wait or when they hold 4 MB, whichever comes first.
**Rationale**: this is what `ReadMonicaFile::add()` does, and the writer, the report and the rollback read these columns already. A card with an embedded photo can weigh megabytes, hence the second threshold. The payload is JSON, which refuses bytes that are not UTF-8, and a 2.1 card may be Latin-1: base64 keeps one such card from refusing the file. The `name` comes from the parsed card and is scrubbed to valid UTF-8.
**The `UID` of a kept card**: `VCardMerger::forKeeping()` keeps a card's own `UID`, which is right for a card a device owns. A card that arrives with no DAV address is nobody's card, so `ImportVCard` records its `UID` in `vcard_uid` (R6) and removes it from the kept text. The contact then exports under its own uuid, as FR-012 asks, and two contacts added from one card never reach a device under one identifier.
**Alternatives**: one file per card on the disk. Rejected: a thousand objects on S3 to delete again.

## R5. Writing a card

**Decision**: `WriteAccountImportItem::visitVCard()` calls `ImportVCard` with the vault, the card text, `reachesSensitiveFields: true`, no contact and no DAV address, which is what makes it drop the `UID` from the kept text (R4). A refusal becomes `RefusedWhileWriting`, as the existing `catch` already does.
**Rationale**: `ImportVCard` is the one implementation of 074, already creates a contact of the vault's default template with a new uuid, keeps the card, and never fetches a photo given as an address (`VCardReader::photo()` returns null for `http`). `VCardMerger::forKeeping()` removes every `PHOTO` from the kept card, so such a photo is gone: the reader counts it as a photo left out, which keeps the kept card as CardDAV expects it. Sensitive values are written because a Monica export writes them too: the import routes sit behind password confirmation on the web and a dedicated scope on the API. This settles FR-008: always written.
**Not done**: the creation date. `KINDS_KEEPING_THEIR_CREATION_DATE` applies only when the payload has `created_at`, and a card has none.

## R6. What "already in the vault" means

**Decision** (chosen by the maintainer on 2026-12-07): every contact made from a card remembers that card's identifier in a new column, `contacts.vcard_uid`, indexed with `vault_id`. A card is already in a vault when a contact of that vault has its `UID` as `vcard_uid`, or as its uuid when the `UID` is a uuid, which is the rule `AddressBookBackend::contactNamedBy()` already applies.
**Who writes it**: `ImportVCard::keepTheCard()`, the one place a card is kept, so a CardDAV save and an import both record it. A backfill migration fills it for contacts that already keep a card, reading the `UID` line of `contacts.vcard` with the query builder.
**Rationale**: matching on the uuid alone recognises only a card Monica exported, so a changed export from a phone would never offer the choice of FR-007. The uuid rule stays for a contact made here, which has no card of its own.
**Details**: a contact in the trash does not count, since the query keeps the soft delete scope. A contact added again carries the same `vcard_uid` as the first: the column says where a contact came from and is not unique. An identifier longer than 64 characters is not recognised, because `account_import_items.source_uuid` is that wide; none of the applications of SC-003 writes one.
**Not exposed**: the column is in no API resource and no Monica export, like `dav_uri` and `vcard`.

## R7. Where the choice is applied

**Decision**: `StartAccountImport` takes `addsContactsAlreadyHeld` (false by default). When the import is a vCard file, it is false and the vault exists, it marks the matching items left out with a new reason `ContactAlreadyHeld`, inside its transaction, before the batch is dispatched, and clears their payload. Nothing is stored on the import.
**Rationale**: the writer skips an item that has an outcome, and the report lists left out items with their reason, so the choice needs no column and no code in the writer. The count shown on the screen joins the import's items to `contacts` on `vcard_uid` and on the uuid, grouped by vault.
**Consequence**: `refuseAboveALimit()` must count only contact items with no outcome, and run after the marking, inside the same transaction, so a start a limit refuses rolls the marking back. Today it counts every contact item; for the two Monica formats this stops counting contacts the reader already left out, which is the correct number.

## R8. Counting what stays on a card

**Decision**: the preview counts, per card, the properties of a kind `VCardFieldMatching` maps to no field at all. The report counts what really stayed: `ImportVCard` exposes how many properties it wrote to no field, and the item keeps it under `payload.written`, which `AccountImport::writtenInsideItems()` already sums.
**Rationale**: before a vault is chosen there is no template to match against, so the preview cannot know which fields a vault lacks. Spec FR-005 is worded to match.

## R9. No Me step

**Decision**: `ReadVCardFile` leaves `me_source_uuid` null, and the screen and the API refuse `me` for a vCard import.
**Rationale**: FR-006. The picker is driven by `contactsOfTheFile()`, so the view hides it on the source format.

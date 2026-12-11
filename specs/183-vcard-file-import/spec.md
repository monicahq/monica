# Feature Specification: Import a vCard file

**Feature Branch**: `claude/carddav-file-import-7951e3`

**Created**: 2026-12-07

**Status**: Draft

**Input**: User description: "Import a carddav file with 1 or more vcf cards"

## Context

The input says "carddav file". CardDAV is the protocol a device synchronises over; the file a contacts application exports is a vCard file (`.vcf`), holding one card or many. This spec says vCard file throughout.

Somebody arriving from a phone, a mail provider or another contacts application holds such a file. Today the only ways in are a Monica 4 file, a Monica export, or connecting a device over CardDAV. This feature makes the vCard file a third kind of file the import of [082](../082-account-export-import/spec.md) reads. Everything 082 says of an import holds here unless a requirement below says otherwise: the preview before anything is written, the choice of vault, the caps, the password confirmation, the background run, the report, the undo, the changelog. How one card becomes one contact is what [074](../074-carddav-accept-any-vcard/spec.md) already decided for a card a device saves, and this spec does not restate it.

**Out of scope**: exporting a vault as one vCard file; updating a contact the vault already holds from a card; importing group cards as groups; CSV files.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Bring a contacts export into a vault (Priority: P1)

Pam exports her 240 contacts from her phone as one file and uploads it on the Export and import screen. Monica reads it and shows 240 contacts, with how many emails, phones, addresses and photos they carry. She chooses the vault Dunder Mifflin and confirms. When the import ends, the vault holds 240 new contacts, Jim Halpert with his two phone numbers and his photo among them, and the report accounts for every card.

**Why this priority**: it is the whole feature. Without it, somebody with a contacts export types each person in by hand.

**Independent Test**: import a file of several cards into an empty vault, then compare the report and the contact pages with the file.

**Acceptance Scenarios**:

1. **Given** a file holding one card, **When** it is imported into a vault, **Then** the vault gains one contact carrying the card's name and values.
2. **Given** a file holding 240 cards, **When** it is read, **Then** the preview shows 240 contacts and the count of each kind of value before anything is written.
3. **Given** an import that fails or that Pam cancels, **When** it stops, **Then** the vault is as it was before, as 082 FR-008 says.
4. **Given** a file already imported into that vault, **When** Pam uploads it again, **Then** she is told so before starting, as 082 FR-006 says.
5. **Given** a file where 12 cards carry the identifier of a contact Dunder Mifflin already holds, **When** Pam chooses that vault, **Then** she is told 12 people are already there and asked whether to add them again or leave them out, and the import does what she chose.

---

### User Story 2 - A file that is only partly usable (Priority: P2)

Michael's file was stitched together by hand. Of its 50 cards, 47 are sound, 2 carry nothing that could name a contact, and 1 is cut off in the middle. The preview says 47 contacts will be imported and 3 cards will not, and why. He confirms, and the report lists the 3 cards with their position in the file and whatever name they carried.

**Why this priority**: real exports are imperfect, and refusing 47 good cards because of 3 bad ones sends the person back to typing.

**Independent Test**: import a file mixing sound cards, a card with nothing to name it and a damaged card; the sound ones arrive and the report names the others.

**Acceptance Scenarios**:

1. **Given** a file where some cards cannot be read, **When** it is read, **Then** the preview counts them apart, with the reason, and the rest remain importable.
2. **Given** a file where no card can be read, or which is not a vCard file, **When** it is read, **Then** it is refused and nothing is written.
3. **Given** a card with a value no field of the template takes, **When** it is imported, **Then** the contact is created, the value stays on its card, and the report counts it.

---

### User Story 3 - Import a vCard file through the API (Priority: P3)

Dwight runs a script that sends a vCard file to the import endpoint, reads the preview, confirms the vault and reads the report, exactly as it already does for a Monica export.

**Why this priority**: principle X of the constitution makes it a condition of delivery, but nobody is blocked while only the screen exists.

**Independent Test**: run a whole import of a vCard file with an API key holding the import scope, with no browser.

**Acceptance Scenarios**:

1. **Given** an API key allowed to import, **When** a vCard file is sent, read, confirmed and reported, **Then** each answer has the shape it has for the other kinds of file, the report names each card left out, and the vault holds the contacts.

---

### User Story 4 - Import a vCard file from a vault (Priority: P2)

Pam is on the People page of her Scranton vault and wants the contacts of a `.vcf` file in it. She opens the import from that page, chooses the file, and reviews what it holds. The vault is already Scranton: nothing asks her where the contacts go.

**Why this priority**: it is where somebody looks for the import, and it removes the one choice that has an obvious answer there.

**Independent Test**: from the People page of a vault, upload a vCard file and start the import. Every contact lands in that vault and no screen offered another one.

**Acceptance Scenarios**:

1. **Given** the People page of a vault, **When** Pam chooses to import a vCard file, **Then** she reaches an upload form that names the vault the contacts will go into.
2. **Given** a file uploaded from a vault, **When** it is read, **Then** the review names that vault, offers no other vault and no new vault, and asks the question of FR-007 when that vault holds cards of the file.
3. **Given** an import started from a vault, **When** a request names another vault or a new one, **Then** it is refused and nothing is written.
4. **Given** an export of Monica uploaded from a vault, **When** it is read, **Then** it is refused with a reason that points to the import screen of the settings.

### Edge Cases

- The same card twice in one file: both are imported, and the pair appears on the Duplicates screen (082 FR-012).
- A card whose identifier a contact of the vault already carries: the person chooses, as FR-007 says. Added again, the pair appears on the Duplicates screen. Left out, the report lists the card as already in the vault.
- A group card (a card listing other cards as its members): not imported, counted in the report as a kind this import does not bring over.
- Cards of versions 2.1, 3.0 and 4.0 mixed in one file, in old encodings (quoted printable, a character set other than UTF-8): each is read as its own version says.
- A photo embedded in a card counts against the storage cap; a photo given as a web address is not fetched and not kept, and the preview and the report count it as not brought over.
- A file whose contacts or photos would cross a cap of the account is refused before anything is written (082 FR-002).

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The import of 082 MUST accept a vCard file holding one or more cards, of versions 2.1, 3.0 or 4.0, from the web and through the API, and name its kind "vCard" wherever an import names its source.
- **FR-002**: Each card MUST become one new contact of the vault's default contact template, read and named as 074 FR-001 to FR-005 and FR-009 say. What a card carries that no field takes MUST stay on the contact's card, and is not turned into a note (which is where this differs from 082 FR-005).
- **FR-003**: A card that 074 FR-007 would refuse MUST be left out without stopping the import. The preview MUST count such cards with the reason, and the report MUST list each with its position in the file and the name it carried, when it carried one.
- **FR-004**: A file MUST be refused before anything is written when it cannot be read as a vCard file or when none of its cards can be imported.
- **FR-005**: The preview MUST show the number of contacts and, per kind, the number of values and photos the file holds, and the number of values of a kind Monica has no field for. The report MUST count the values that stayed on their card once written.
- **FR-006**: A vCard import MUST land in one vault the person chooses, a new one or one of theirs, and MUST NOT ask which contact is Me, since the file names none.
- **FR-007**: When cards carry the identifier of a contact the chosen vault already holds, the import MUST say how many before it starts and ask the person to choose for all of them at once: add them as new contacts, or leave them out. Leaving them out MUST be the choice already selected. The API MUST take the same choice. With no such card, nothing is asked.
- **FR-008**: A card's values for a sensitive field MUST be written, as an import of the other kinds of file writes them.
- **FR-009**: A group card MUST NOT be imported and MUST be counted in the preview and the report.
- **FR-010**: A photo given as an address MUST NOT be fetched from the network, and MUST be counted as not brought over.
- **FR-011**: The import screen MUST name each kind of file it accepts (an export of Monica 4, an export of Monica, a vCard file) as an item of its own, with what the kind is and the extension it carries, and its guide MUST say the same.
- **FR-012**: An imported contact MUST receive a new identifier, and an import MUST NOT change, merge into or replace a contact the vault already holds, whichever choice is made.
- **FR-013**: Exporting and importing MUST be two screens of the settings, each with its own entry in the list of settings. The export screen holds the export form and the earlier exports. The import screen holds the upload and the earlier imports.
- **FR-014**: A vCard file MUST be importable from inside a vault, at least from its People page. The import then lands in that vault: the vault is not asked for, cannot be changed on the review screen or through the API, and no new vault is offered. FR-007 still applies, for that vault alone.
- **FR-015**: An import started from a vault MUST accept a vCard file only. Another kind of file MUST be refused once read, with a reason that sends the person to the import screen of the settings.

### Key Entities *(include if feature involves data)*

- **Import**: the import of 082, gaining vCard as a third kind of source file.
- **Card**: one person in the file. An imported contact keeps its card, as a contact saved over CardDAV does, without the card's identifier and photo.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Somebody with a contacts export of 1,000 cards goes from choosing the file to a finished import in under 5 minutes, without typing a contact.
- **SC-002**: Every card of a file is accounted for: imported contacts plus cards listed as left out, whatever the reason, equals the number of cards in the file, for every file.
- **SC-003**: A file exported by the contacts applications of Apple, Google and Microsoft, and by Monica itself (039), imports with every name, email address, phone number, postal address, birthday and embedded photo in place.
- **SC-004**: No content of a file makes an import end in a server error; a file is either imported, imported in part with the rest explained, or refused with a reason.
- **SC-005**: After an import fails or is cancelled, the vault holds exactly what it held before.

## Assumptions

- Updating existing contacts from a file is not offered as a third choice: it is a synchronisation, which CardDAV already provides, and 082 FR-006 says an import only adds. The Duplicates screen is where the person merges.
- The choice of FR-007 is one answer for the whole file, not one per card, and a card is matched by its identifier only, never by name. A contact remembers the identifier of the card it was made from, so a file imported again after being changed is still recognised.
- Group cards are left out because a group card names its members by the identifiers FR-012 replaces. The report says so, so nothing disappears silently.
- The file size limit, the one import at a time rule and the caps of 082 apply unchanged.
- A file whose content opens as a card is treated as a vCard file, whatever its extension, since the upload screen has one file control for every kind.
- 082 FR-010 has nothing to keep here: a card carries no creation date, so the contact is created on the day of the import. A revision date stays on the card.

# Feature Specification: Read a contact's sheet through the API and MCP

**Feature Branch**: `2026-12-03-contact-sheet-api` | **Created**: 2026-12-03 | **Status**: Draft

**Input**: User description: "je veux pouvoir permettre à un user de lire la fiche d'un contact via l'api et mcp, avec les differents tab, sections et valeur de champs."

## Context

A contact's page shows an Overview tab, one tab per page of the contact's template, and a Relationships tab. Each template tab holds sections, and each section holds fields with their values. Today the API returns the contact's header (names, favourite, age, categories), a Markdown export meant for reading, and a way to write one section. Nothing returns the tabs, sections and values in a structure a program can act on, so an assistant cannot find the field it wants to change without guessing, which breaks principle X of the constitution.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Read every value of a contact, organised as the page shows it (Priority: P1)

Jim Halpert connects an assistant to Monica and asks it what he knows about Dwight Schrute. The assistant reads Dwight's sheet and gets every tab of his template, in order, each with its sections, in order, each with its fields, their labels and their values.

**Why this priority**: This is the request. Without it, nothing else in the spec matters.

**Independent Test**: Fill a few fields on two tabs of a contact, read the sheet through the API, and check every tab, section, field and value is there, in the order the contact page shows them.

**Acceptance Scenarios**:

1. **Given** a contact whose template has two pages, **When** the sheet is read, **Then** the answer lists both tabs in template order, each with its sections in template order, each with its fields in template order.
2. **Given** a section renamed for this template, **When** the sheet is read, **Then** the section carries the name the contact page shows, not the original one.
3. **Given** a field left empty, **When** the sheet is read, **Then** the field is listed with an empty value, so the reader knows it can be filled.
4. **Given** a repeating field holding three rows, **When** the sheet is read, **Then** the field lists the three rows in their order, each with the values of its own fields.
5. **Given** the same contact read through the MCP server, **When** the assistant calls the matching tool, **Then** it receives exactly what the API returns.

---

### User Story 2 - Read a value, then write it back (Priority: P2)

The assistant learns that Dwight changed phone numbers. It reads the sheet, finds the phone field and the section holding it, and updates that section with the identifiers it just read.

**Why this priority**: Reading is most useful when it leads to a correct change. It depends on story 1.

**Independent Test**: Read the sheet, send one value back unchanged through the existing section update with the identifiers and the value shape the sheet gave, and check nothing changes.

**Acceptance Scenarios**:

1. **Given** a sheet just read, **When** a value is sent back to the section update exactly as it was read, **Then** the update succeeds and the stored value is unchanged.
2. **Given** a field offering a choice from a value list, **When** the sheet is read, **Then** the value names the chosen item by its identifier and by its label.

---

### User Story 3 - Sensitive values stay behind their key scope (Priority: P2)

Michael Scott's assistant uses a key without the sensitive fields scope. It reads Toby's sheet. Fields marked sensitive are listed, but their values are withheld and marked as withheld.

**Why this priority**: The scope already protects sensitive values on every other read. A new read that ignored it would leak them.

**Independent Test**: Read the same sheet with a key that has the scope and with one that lacks it, and compare.

**Acceptance Scenarios**:

1. **Given** a key without the sensitive fields scope, **When** the sheet is read, **Then** every sensitive field is listed, its value is absent, and it is marked as withheld.
2. **Given** a key with the scope, **When** the sheet is read, **Then** sensitive values are returned like any other.

### Edge Cases

- A template page holding no section is listed as a tab with no sections, as the contact page lists it.
- Fields that hold no value (a divider, a heading, a help text) are left out.
- A file or an image field returns the file's identifier, name and download address, never its contents.
- A field linking to another contact returns that contact's identifier and name.
- A date whose year or month is unknown says which part is unknown rather than inventing one.
- A contact or a vault of another account does not exist: the answer is not found.
- A vault whose People section is hidden in its settings still answers, since hiding only affects the interface.
- A partial contact answers like any other contact.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The API MUST offer one read of a contact's sheet, separate from the contact's header, returning its template tabs, their sections and their fields.
- **FR-002**: Tabs, sections and fields MUST come in the order the contact page shows them, each with its identifier and the label the page shows.
- **FR-003**: Each field MUST carry its type, whether it is required, and its value, empty when nothing is stored.
- **FR-004**: Each value MUST be given in the shape the section update accepts, together with the wording the contact page shows for it.
- **FR-005**: A repeating field MUST return its rows in order, each with its own field values.
- **FR-006**: A sensitive value MUST be withheld and marked as such unless the key carries the sensitive fields scope.
- **FR-007**: The Overview and Relationships tabs MUST NOT be part of this read; the existing endpoints for relationships, reminders, life events and groups cover them.
- **FR-008**: The MCP server MUST expose the read as one tool that answers exactly as the API does.
- **FR-009**: The read MUST answer not found for a contact outside the key's account or outside the vault named.
- **FR-010**: The API reference MUST describe the read and its answer, and the API changelog MUST carry its entry.
- **FR-011**: The MCP documentation MUST list the new tool in the Contacts family, with its description and parameters.

### Key Entities

- **Sheet**: what a contact's template tabs hold for that contact.
- **Tab**: a page of the contact's template version, with its label and position.
- **Section**: a block on a tab, with the name the template gives it.
- **Field**: a labelled input of a section, with its type, its requirement and its value or rows.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every value visible on a contact's template tabs is present in the sheet, for every field type that holds a value.
- **SC-002**: An assistant changes a named field of a contact in two calls (read the sheet, update the section), with no other lookup.
- **SC-003**: No sensitive value is returned to a key lacking the sensitive fields scope.
- **SC-004**: A contact with every template tab filled is read in one request, with no further request per tab or per section.

## Assumptions

- Reading the sheet does not count as a visit to the contact and writes nothing to the account log; the contact read already records the visit.
- Values set aside by a template change are not part of the sheet; they belong to the template change flow.
- The read follows the rate limits and authentication every other API read already has.

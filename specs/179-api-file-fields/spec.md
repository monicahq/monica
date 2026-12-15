# Feature Specification: File and image fields across the API

**Feature Branch**: `2026-12-07-api-file-fields` | **Created**: 2026-12-07 | **Status**: Draft

**Input**: “rends les champs image cohérents dans toute l’API”, answered “Accepter partout” (multipart).

**Context**: the API refuses file and image values on contact sections and life events
(`specs/075-life-events-api` R4) but accepts them on entity creation (`specs/053-entity-list-and-creation`).
An entity update is a `PUT`, which carries no uploaded file. Only a contact's files can be downloaded; a
life event or an entity gives a file's name and nothing more. Principle X requires both through the API.

## Clarifications

### Session 2026-12-07

- Q: Does reading become consistent too? → A: Yes. Every file field reads as the file object a contact's
  pages give, and every such file can be downloaded (option B).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Attach a file or a picture to a contact section (Priority: P1)

An integration sends a document or a photo to a file or image field of a contact's section.

**Why this priority**: contacts are the core record, and this is the endpoint integrations use most.

**Independent Test**: send a section update carrying an image, read the contact's pages, download it.

**Acceptance Scenarios**:

1. **Given** a section with an image field, **When** an image is sent for it, **Then** the contact's
   pages show the image and it can be downloaded.
2. **Given** a field holding a file, **When** the update leaves it out, sends it empty, or sends a new
   file, **Then** the file is kept, removed, or replaced.

---

### User Story 2 - Attach files to life events (Priority: P2)

An integration records a life event of a contact or of a group with the photo its type asks for, later
replaces or removes it, and downloads it.

**Why this priority**: life event types carry file fields, and only the API lets an import tool fill them.

**Independent Test**: create a life event with an image, download it, update without it, then empty it.

**Acceptance Scenarios**:

1. **Given** a type with a file field, **When** a contact's or a group's life event is created with a
   file for it, **Then** reading the life event gives that file and it can be downloaded.
2. **Given** a life event holding a file, **When** it is updated with other fields but not that one,
   **Then** the file is kept.

---

### User Story 3 - Change and download the files of an entity (Priority: P3)

An integration that created a record with a picture reads it back, downloads it, then replaces or removes it.

**Why this priority**: creating already works; reading the file back and changing it are missing.

**Independent Test**: create an entity with an image, download it, update it with another, then with none.

**Acceptance Scenarios**:

1. **Given** an entity holding an image, **When** it is read, **Then** the image can be downloaded.
2. **Given** an entity holding an image, **When** an update sends another image or sends the field
   empty, **Then** the image is replaced or removed.

### Edge Cases

- A value that is not a file, such as anything in a JSON body, is refused on its field.
- A field inside a repeating group follows the same rules as a field outside one.
- File upload switched off, or the storage full: refused as in the interface, and nothing is written.
- A sensitive field the token cannot see is neither written, nor read, nor downloadable.
- A download of a file the record does not hold, of another account, or no longer stored is not found.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every API endpoint that writes field values (contact section update, contact life event
  create and update, group life event create, entity create and update) MUST accept a file for a file,
  image or avatar field.
- **FR-002**: A file MUST be sent as multipart form data under the field's key.
- **FR-003**: An update MUST be reachable as a `POST` that declares it is a `PUT`, so a file can travel
  with it, and MUST answer exactly as the `PUT` does.
- **FR-004**: A file field left out of an update MUST keep its file, on every endpoint, including the
  life event update whose other fields are replaced as a set.
- **FR-005**: A file field sent empty MUST remove its file; a file sent MUST replace the one held.
- **FR-006**: The checks applied to a file MUST be those of the interface: the file upload flag, the
  storage quota, the kinds the field accepts, the instance's maximum size, and the shrinking of large
  photos when the instance configures it.
- **FR-007**: A value for a file field that is not a file MUST be refused on that field with a 422.
- **FR-008**: Reading a life event or an entity MUST give each file field the same file object a
  contact's pages give: its id, name, type, size, its address in the application and its download address.
- **FR-009**: The file of a life event field and of an entity field MUST be downloadable through the API,
  with the same refusals as a contact's file.
- **FR-010**: The MCP tools mirroring these endpoints MUST answer as the endpoint does; since they cannot
  carry a file, a file value reaches them refused (FR-007).
- **FR-011**: The API reference MUST describe, for each endpoint, how a file is sent, kept, replaced,
  removed, read and downloaded, and the API changelog MUST carry the change.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Every write endpoint of FR-001 accepts, keeps, replaces and removes a file, each tested.
- **SC-002**: Every file a record of the API holds can be downloaded, proven for contacts, life events and
  entities.
- **SC-003**: No endpoint refuses a file field the interface accepts for the same record.
- **SC-004**: An integration author attaches and downloads a photo from the reference alone.

## Assumptions

- The interface's behaviour is the reference: what it accepts, keeps and removes, the API does too.
- Files sent as base64 inside JSON stay out of scope, as decided in `specs/075-life-events-api`.
- The MCP server gains no way to send or receive a file's content.
- A file field of a life event or an entity keeps its name in `value` and gains the file object beside
  it, as on a contact's pages, so no integration reading it today breaks.

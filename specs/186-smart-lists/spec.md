# Feature Specification: Smart lists

**Feature Branch**: `2026-12-10-smart-lists` | **Created**: 2026-12-10 | **Status**: Draft

**Input**: the Smart Lists brief of 2026-12-10 (24 sections, kept in `brief.md`), “feature extrêmement difficile”.

**Design**: `design/Smart Lists.dc.html`, from claude.ai/design project `2539c0b9-28c9-4a0b-8266-e26adbdb2d1c`. Where design and brief disagree the brief wins: the design’s Reminders criteria are out of scope (brief §24), its “saving updates the list for everybody who uses this vault” contradicts the mono-user invariant, and its Add to a group and Export bulk actions do not exist today.

**Context**: Monica has no structured or saved filter; the contacts list narrows by grouping, search, category and template only. This adds a filtering engine, independent of its first consumer, and smart lists on top of it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Save a list of who belongs (Priority: P1)

Lucie opens Smart lists in the contacts area of her vault, names a list, adds conditions on native properties and template fields in nested “all” or “any” groups, watches the preview, and saves. The list sits in the sidebar and shows the usual contact table.

**Why this priority**: it is the feature. Everything else refines what a condition can say.

**Independent Test**: build `Match ALL (Template is any of Friend, Family) (Last in touch more than 90 days ago)`, save, and compare the table with the contacts that qualify.

**Acceptance Scenarios**:

1. **Given** a list whose conditions all are complete, **When** it is saved, **Then** it appears in the sidebar and its table shows each matching contact once.
2. **Given** a saved list, **When** a contact’s data, group, relationship or life event changes, or a day passes, **Then** the next view reflects it without any refresh.
3. **Given** a list being edited, **When** Cancel is chosen, **Then** the saved definition is unchanged; leaving with unsaved changes asks first.
4. **Given** a saved list, **When** it is deleted after the confirmation, **Then** no contact changes.

### User Story 2 - Fields that changed, across templates and versions (Priority: P1)

Lucie selects Birthday, Date of birth and Born on, three fields from three templates, in one condition “is in month December”. Contacts on older template versions are evaluated against their own version. A field later deleted or retyped puts the list on hold with a sentence naming the field and the date, never a silent skip.

**Why this priority**: Monica has no fixed schema, so a list that breaks when a template evolves is worse than none.

**Independent Test**: contacts on V1 and V2 of one section, the field renamed in V2: one condition matches both.

**Acceptance Scenarios**:

1. **Given** a field renamed or moved to a new section version, **When** the list is viewed, **Then** the condition still resolves it.
2. **Given** an independent field with the same label in another section, **When** fields are discovered, **Then** it appears separately and is not included.
3. **Given** a field whose type changed so the operator no longer applies, **When** the list is viewed, **Then** results are on hold and the condition says why.

### User Story 3 - Relationships and life events (Priority: P2)

Lucie finds everybody with a current Colleague relationship to Alice, and everybody who took part in a Moved life event in the last year.

**Why this priority**: relationships and life events are what Monica is for, but a list is useful on fields alone. **Independent Test**: two contacts, each holding the type and the person on different relationships: neither matches.

**Acceptance Scenarios**:

1. **Given** one relationship condition naming type, contact and status, **When** evaluated, **Then** all three must hold on the same relationship.
2. **Given** a symmetric type, **When** either side is the contact, **Then** the condition matches.

### User Story 4 - The same through the API and MCP (Priority: P2)

An assistant discovers the criteria, the fields with their identities and value domains, previews a definition, saves it and pages through its contacts, with the same answers the screen gives.

**Why this priority**: principle X; the engine is shared, so this is transport. **Independent Test**: one definition through the screen, the API and MCP returns the same members.

### User Story 5 - Suggestions to start from (Priority: P3)

A vault without lists offers examples (upcoming birthdays, people to reconnect with, recently added, never in touch, incomplete, without a group, without a category). A suggestion needing template fields asks Lucie to pick them before it can be saved.

**Why this priority**: discovery only. **Independent Test**: create “Upcoming birthdays” and confirm it refuses to save until a date field is chosen.

### Edge Cases

- A date with an unknown year matches month and occurrence operators, and never a chronological one; the placeholder year is never read.
- A recurring 29 February occurs on 28 February in other years, as reminders already do.
- `City is not Montreal` does not match a contact with Montreal and Paris addresses, nor one with no city.
- `Company is Google` and `Position is Director` may match different repeater rows; the builder says so when both come from one repeater.
- Archived, deleted and detached data never match; a restored contact comes back.
- An API key without the sensitive fields scope reads a list using a sensitive field: it gets a refusal, not a filtered count.
- A query exceeding the time budget answers “could not be computed”, never a partial page.

## Requirements *(mandatory)*

### Functional Requirements

**Lists**
- **FR-001**: A smart list MUST belong to one vault and carry a name, an optional description, an optional icon, a vault colour, a position and a definition.
- **FR-002**: Users MUST be able to create, edit, rename, reorder and delete smart lists, and deleting MUST be confirmed and touch no contact.
- **FR-003**: A list MUST target every template of the vault, including future ones, or a chosen set of templates.
- **FR-004**: Membership MUST be computed from the saved definition and current data at read time; nothing is stored per contact and no manual membership exists.
- **FR-005**: Archived and deleted contacts MUST never be members.

**Definition**
- **FR-010**: A definition MUST be a tree of groups (all or any) and conditions, at most five levels deep, with no empty group.
- **FR-011**: A condition MUST hold a criterion, an operator, a value when the operator needs one, and parameters when the criterion has any.
- **FR-012**: A definition MUST hold at least one condition and no incomplete or invalid one to be saved.
- **FR-013**: A condition MAY name several template fields, meaning “any of them”, only when they share type, operator, value input and, for choices, value list; for a negative operator the builder MUST say it matches when any one field satisfies it.
- **FR-014**: Operators MUST be those of brief §6 and §8 to §14 as adapted below, and an operator a criterion lacks MUST NOT be offered or accepted.

**Criteria**
- **FR-020**: Native criteria MUST cover name, template, favourite, partial, creation date, last modification, Last in touch (as Monica computes it) and profile picture.
- **FR-021**: Every field type that stores a value MUST have defined operators, including types added later; address parts MUST be filterable one at a time.
- **FR-022**: Template fields MUST also offer is empty, is not empty, exists in template, does not exist in template and has no known value.
- **FR-023**: Groups MUST support belongs to any, all, none of, and belongs to no group; contact categories MUST support has any, all, none of.
- **FR-024**: A relationship condition MUST match type, related contact and status on one relationship, respecting direction and symmetric types.
- **FR-025**: Life event criteria MUST cover has any, type, category, last life event date and participation within a period, matched on one event.
- **FR-026**: Date operators MUST include is on, before, after, between, in month, today, past, future, within the last or next N days, more than N days ago or from now, and distinct occurrence operators ignoring the year.

**Semantics**
- **FR-030**: Text MUST compare case-insensitively and Unicode-aware; numbers numerically; choices, groups, categories and relations by identity; between inclusively; relative dates in the user’s timezone.
- **FR-031**: Positive and negative comparisons MUST match only applicable fields holding a comparable value; with several values, a positive one matches if any value does and a negative one only if none does.
- **FR-032**: A field MUST be identified by Monica’s existing identity (section, parent field, key, type), as list columns are, and resolved across every published or retired version contacts still use.
- **FR-033**: Each contact MUST be evaluated against the field definitions of its own structure version; drafts are never discovered.
- **FR-034**: A condition whose field, value list item, group, category or template is gone or incompatible in every applicable version MUST become invalid, keep its reference, and put the list’s results on hold with a sentence naming the cause.

**Screens**
- **FR-040**: Smart lists MUST appear in the vault’s contacts navigation, without a count of their members, so that no page of the vault runs a query per list. They ship to every account, without a flag.
- **FR-041**: A list MUST reuse the contact table, sorting, pagination, columns, search and existing bulk actions, with sort and columns saved per list; a column a contact’s template lacks shows as unavailable.
- **FR-042**: The preview MUST distinguish no condition, no match, incomplete conditions (left out and counted aloud), invalid conditions (on hold) and updating (last result marked outdated).

**API, MCP and access**
- **FR-050**: The API MUST list, read, create, update, reorder and delete lists, page through members, count them, preview an unsaved definition, and discover criteria, operators, fields and value domains; MCP tools mirror those endpoints.
- **FR-051**: Without the sensitive fields scope, sensitive fields MUST be absent from discovery, refused in a definition, and a list using one MUST refuse to answer.
- **FR-052**: Creating, changing and deleting a list MUST be written to the account log.

### Key Entities

- **Smart list**: vault, name, description, icon, colour, position, template scope, definition, sort and columns.
- **Definition**: the group and condition tree; the engine reads it and knows nothing of smart lists.
- **Criterion**: something a condition can ask about, with its operators, value input and value domain.

## Success Criteria *(mandatory)*

- **SC-001**: Lucie builds and saves the reconnect example in under two minutes on first attempt.
- **SC-002**: In a vault of 10,000 contacts and 200 field versions, a page and its count arrive within two seconds, and the preview within one.
- **SC-003**: Every scenario of brief §18 (template and field lifecycle) has a passing test.
- **SC-004**: The screen, the API and MCP return identical members for the same definition in every test that compares them.
- **SC-005**: No contact appears twice in any list or count.

## Assumptions

- Tags in the brief are Monica’s contact categories (spec 085); there is no other contact tag.
- Relationship status is current or ended; there is no probable or uncertain status to filter.
- The Me contact is a member like any other when it matches.
- Bulk actions are the existing ones (delete, change categories); none is added.
- A field recreated with a deleted field’s key in the same section is the same field and inherits its conditions (answer of 2026-12-10). This departs from brief §7.3 and §18 knowingly: a new label never redirects a condition, a reused key does.
- Duration fields compare as numbers; avatar, file and image fields as has a file or not.

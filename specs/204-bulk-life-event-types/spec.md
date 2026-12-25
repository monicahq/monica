# Feature Specification: Create the default life event types with fewer queries

**Feature Branch**: `2026-12-25-default-life-event-types-bulk-insert`

**Created**: 2026-12-25

**Status**: Draft

**Input**: User description: "Create the default life event types of a new account with one insert per table instead of type by type (CreateDefaultLifeEventTypes): same rows as today, far fewer database queries"

## User Scenarios & Testing *(mandatory)*

A new account receives 40 life event types, each with the fields it asks for. They are created in the background after sign up, one type at a time, which takes 929 database queries per account. It is the largest single step of the background work that prepares an account. This feature creates the same types in groups. Nothing a person sees or does changes.

### User Story 1 - A new account is prepared with less work (Priority: P1)

Somebody signs up. The background work gives their account the 40 life event types they would receive today, with far fewer queries, so the account is complete sooner and the database does less for each sign up.

**Why this priority**: it is the whole request.

**Independent Test**: prepare one account with the current code and one with the new code, compare everything the two accounts hold, and count the queries of each run.

**Acceptance Scenarios**:

1. **Given** a new account holding its life event categories, **When** its types are created, **Then** it holds the same types, blocks, fields and choices as today, in the same order and with the same wording.
2. **Given** an account prepared this way, **When** its owner records a life event of any supplied type, **Then** the form asks for the same fields and offers the same choices as today.
3. **Given** an account prepared this way, **When** its owner tries to change a published version of a supplied type, **Then** the change is refused as it is today.

---

### Edge Cases

- The account already holds the supplied types, even deleted ones: nothing is written and nothing is logged.
- The account holds only types of its own: it still receives the 40 supplied types, and its own stay as they are.
- A category is missing: its types are left out and the others are created. With no category at all, no type is created.
- The work fails partway: the account keeps none of it, so running it again starts from nothing.
- Two accounts are prepared at the same time: each receives its own types, and neither refers to anything of the other.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The work MUST create the same types, structures, pages, blocks, fields and lists of choices as today, with the same values, order and links between them. Only identifiers and dates may differ.
- **FR-002**: The number of queries MUST NOT grow with the number of types, blocks, fields or choices supplied.
- **FR-003**: Every record that has a public identifier today MUST still receive a unique one, and every record MUST carry its creation and update dates.
- **FR-004**: Every supplied type MUST be published and ready to use when the work ends, with its lists of choices frozen in the published version as they are today.
- **FR-005**: The work MUST be written entirely or not at all.
- **FR-006**: Running the work again on an account that already holds the supplied types MUST change nothing.
- **FR-007**: The account's journal MUST record the creation once, as today.
- **FR-008**: The protection of published versions MUST stay unchanged for every other part of the product.

### Key Entities

- **Life event type**: one of the 40 kinds of event supplied, filed under a category.
- **Structure and its version**: what a type asks for, in its published state.
- **Block and field**: a group of questions and each question in it (49 blocks and 140 fields today).
- **List of choices**: the answers one field offers, belonging to that field alone (12 lists and 43 choices today).

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: Creating the types of one account takes at most 30 queries, against 929 today.
- **SC-002**: It takes at most half the time it takes today, measured on the same machine and database.
- **SC-003**: A comparison of an account prepared before and after shows no difference besides identifiers and dates.
- **SC-004**: The same result is obtained on every database Monica supports.

## Assumptions

- Sign up itself does not become faster, since this work already runs in the background on an instance with a queue. An instance without one does it during sign up, and gains there too.
- Accounts that already exist are not touched.
- Types, fields and wording supplied stay as they are.
- The other default data (vault, contact and animal templates, possession types, relationship types) is out of scope.
- The targets come from a prototype that wrote identical rows, measured in [research.md](./research.md) (R7).
- The frozen lists of choices keep their current format. [#8453](https://github.com/monicahq/monica/pull/8453) already lets it be written from lists read once.

# Feature Specification: Reliable account deletion

**Feature Branch**: `2026-11-29-robust-account-deletion`

**Created**: 2026-11-29 | **Status**: Draft

**Input**: "reglons le probleme sur sentry, et faisons du processus de suppression de compte quelque chose de solide"

**Context**: Sentry issue MY-MONICA-2G. On 2026-11-29 an owner's deletion was refused by the database: a default template chosen for a vault still pointed at a template version being removed. Before refusing, it had stopped the subscription and deleted the files, API keys and sessions, so the account stayed, stripped of all of it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Deleting an account always works (Priority: P1)

An owner confirms the deletion in their settings and the account is gone with everything it held,
whatever the shape of its data: contacts linked to one another, records of several kinds, a default
template chosen for a vault, snapshots of earlier states.

**Independent Test**: delete an account with a relation between two contacts and a vault default.

**Acceptance Scenarios**:

1. **Given** an account with a default template chosen in a vault, **When** the owner confirms, **Then**
   the account is deleted and the owner lands on the sign in screen with the message saying it is gone.
2. **Given** contacts whose relation fields point at one another, **When** the account is deleted,
   **Then** it succeeds whichever contact would have been removed first.

---

### User Story 2 - A failed deletion changes nothing (Priority: P1)

When a deletion cannot be completed, the account is as it was: files in place, API keys and sessions
working, flags kept. The person is told nothing was deleted and can try again.

**Independent Test**: make the removal of the data fail, then check files, API keys, sessions and flags.

**Acceptance Scenarios**:

1. **Given** the removal of the data fails, **When** the owner confirms, **Then** nothing of the account
   changed and the screen says nothing was deleted.
2. **Given** a failed deletion, **When** the owner confirms again once the cause is gone, **Then** it
   succeeds.

---

### User Story 3 - Files go last (Priority: P1)

Files on disk are removed only once the account itself is gone. Nobody loses a file to a deletion that
did not happen.

**Independent Test**: delete an account holding files, once with the data removal failing, once not.

**Acceptance Scenarios**:

1. **Given** photos, uploads, exports, imports and support attachments, **When** the deletion succeeds,
   **Then** every one is gone from disk.
2. **Given** the same files, **When** the deletion fails, **Then** every one is still on disk.
3. **Given** the account is deleted but one file cannot be removed, **When** the deletion ends, **Then**
   the person is told the account is gone and the file is reported to the people who run the instance.

---

### User Story 4 - An administrator gets the same guarantees (Priority: P2)

Deleting from the admin space works whatever the account holds, and a failure changes nothing and writes
no deletion in the administrator log.

**Acceptance Scenarios**:

1. **Given** an account holding every kind of data, **When** an administrator deletes it, **Then** it is
   deleted and the administrator log records it.
2. **Given** the removal fails, **When** an administrator deletes it, **Then** nothing changes and the
   log records no deletion.

### Edge Cases

- No person, or none left, and no subscription or an ended one: deleted as today, Stripe asked nothing.
- A request pressed twice: the second finds nothing to delete and MUST NOT report a failure.
- A subscription stopped and then a failed removal: the next attempt finds it stopped and goes on.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Deleting an account MUST succeed whatever it holds. No kind of record, link between
  records or default chosen for a vault MAY cause a refusal.
- **FR-002**: The removal of the account's data MUST be all or nothing.
- **FR-003**: The deletion MUST NOT depend on the order in which related records are removed.
- **FR-004**: When the removal of the data fails, files, API keys, sessions and flags MUST be unchanged.
- **FR-005**: Files on disk MUST be removed only after the removal of the data has succeeded.
- **FR-006**: The subscription MUST still be stopped first, and the deletion MUST refuse when the payment
  provider cannot be reached.
- **FR-007**: A stopped subscription is the one effect a failed deletion MAY leave, since it cannot be
  taken back. A later attempt MUST find it stopped and proceed.
- **FR-008**: A failed deletion MUST tell the person nothing was deleted and that they can try again,
  in the same words for an owner and for an administrator.
- **FR-009**: A file that cannot be removed after the account is gone MUST be reported to the people who
  run the instance, with enough to find it, and the deletion is still reported as done.
- **FR-010**: A failed deletion MUST reach the people who run the instance, with its cause, at its
  first occurrence.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: An account holding every kind of data is deleted in 100% of attempts, MY-MONICA-2G included.
- **SC-002**: When a deletion fails, 0 files, 0 API keys, 0 sessions and 0 flags of the account change.
- **SC-003**: After a successful deletion, 0 records and 0 files of the account remain.
- **SC-004**: The deletion is proven on the database kinds the product supports, with records whose order
  of removal differs from their order of creation.

## Assumptions

- Immediate and final, with no grace period and no refund, as in `specs/166-admin-account-deletion`.
- The payment provider cannot join an all or nothing removal. Stopping the subscription first, and
  accepting it stays stopped after a failure, is the one deliberate exception to "a failed deletion
  changes nothing". Deleting first and stopping later could leave somebody charged for nothing.
- No new screen. Only the failure message is new.
- Out of scope: retrying a failed file removal, and any change to who may delete, the typed
  confirmation or the administrator log beyond not recording a deletion that did not happen.

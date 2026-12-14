# Feature Specification: Testimonials

**Feature Branch**: `main` (specification only)

**Created**: 2026-12-14

**Status**: Draft

**Input**: User description: "fais le speckit specify pour la fonctionnalité testimonials. ajoute que cette feature doit etre pilotable dans le panneau admin/configuration", from the written brief "Testimonials" and the seven designs in `Monica Testimonials` (user: share, pending review, published and withdraw; admin: pending queue, review, approved and ready to publish, removal requests).

## Context

A testimonial is a short text a user writes about Monica, which an administrator reads, approves and, by hand, adds to the marketing website (monicahq.com). It is private until then, nothing goes public without the author's explicit agreement, and the author can take it back at any time. The instance configuration switches the feature on or off for everybody, and it is off by default, so a self hosted instance never shows it unless its operator wants it. Like support (`specs/114-support-requests`), it is absent when off, except for what somebody already submitted.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - An operator switches testimonials on from the configuration (Priority: P1)

The configuration screen of the admin space (`/admin/configuration`) lists Testimonials as a setting in its own group, like every other capability the operator may switch. The environment variable `TESTIMONIALS_ENABLED` supplies the value it ships with, which is off.

**Why this priority**: nothing else is reachable until it is on, and the operator must be able to stop new submissions at any moment without losing anything. **Independent Test**: switch the setting on and off and watch the Settings navigation and the submission form.

**Acceptance Scenarios**:

1. **Given** a fresh instance, **When** an administrator opens the configuration, **Then** Testimonials reads Off, names `TESTIMONIALS_ENABLED` as where the default comes from, and no user sees Settings > Testimonials.
2. **Given** it is off, **When** the administrator switches it on and confirms, **Then** every user sees the entry within one minute and the change is in the administrator record.
3. **Given** a stored value that differs from the environment variable, **When** the screen renders, **Then** it says the variable is not the value obeyed, and reverting returns authority to the variable.
4. **Given** testimonials exist, **When** the administrator switches it off, **Then** the screen first warns how many are pending, approved and published and that all are kept, and after confirmation nobody can submit or resubmit.

### User Story 2 - A user shares a testimonial and follows it (Priority: P1)

Under Settings > Testimonials a user who has none sees "Share your experience": a display name, the testimonial, an optional website and photo, and an unchecked agreement box naming monicahq.com as where it may appear. After submitting they see their testimonial as it would appear, its status, and the date their agreement was recorded.

**Why this priority**: it is the source of every testimonial. **Independent Test**: submit as a user and read the status screen.

**Acceptance Scenarios**:

1. **Given** the feature is on and the box is ticked, **When** the user submits, **Then** a pending testimonial exists, the agreement and its moment are recorded for that text, a confirmation shows, and administrators are emailed.
2. **Given** the box is unticked, or the text exceeds 1,000 characters, or the website is not http or https, or the photo is not a JPG, PNG or WebP of at most 2 MB, **When** the user submits, **Then** nothing is saved and the reason shows beside the field.
3. **Given** a user who already has a testimonial, **When** they open the screen, **Then** they see it with its status (Pending review, Approved, Rejected, Published), and a rejected one shows the administrator's reason.

### User Story 3 - An administrator reviews and publishes (Priority: P1)

The admin space gets a Testimonials section with five views: Pending review, Approved, Published, Rejected and Removal requests, oldest first, with counts on the first and last. A testimonial opens with its text as it would appear, its details and its history. The administrator approves it or rejects it with a required reason the user can read, and the user is emailed either way. An approved testimonial offers a copyable block holding only the testimonial, display name, website and photo, and "Mark as published" once it is on the website.

**Why this priority**: it is the only way a testimonial reaches the website. **Independent Test**: approve one, copy it, mark it published, then reject another.

**Acceptance Scenarios**:

1. **Given** a pending testimonial, **When** the administrator approves it, **Then** it moves to Approved, stays unpublished, and its author is emailed.
2. **Given** a pending testimonial, **When** the administrator rejects it without a reason, **Then** it is refused; with one, it moves to Rejected, the author is emailed the reason, and the author can edit and resubmit it.
3. **Given** an approved testimonial, **When** the administrator copies the block, **Then** it holds no email address, account number or other private detail, and the photo is downloaded separately.
4. **Given** an approved testimonial, **When** the administrator marks it published, **Then** its publication date is recorded and the author sees it as Published.
5. **Given** a testimonial, **When** the administrator reads it, **Then** there is no way to change its words.

### User Story 4 - An author withdraws, or leaves, and it is removed from the website (Priority: P1)

An author can withdraw their testimonial after a warning. One that never reached the website is deleted at once with its photo. A published one has its agreement revoked at once and joins Removal requests, where administrators are emailed. After removing it from the website an administrator confirms, and the text and photo are deleted for good. Deleting the account does the same, and a published testimonial waits in the queue with no link left to the account.

**Why this priority**: consent that cannot be withdrawn is not consent. **Independent Test**: withdraw a published and an unpublished testimonial, then delete an account holding a published one.

**Acceptance Scenarios**:

1. **Given** a pending, approved or rejected testimonial, **When** its author withdraws it, **Then** it and its photo are deleted immediately.
2. **Given** a published testimonial, **When** its author withdraws it, **Then** the author sees it as removal requested, it can no longer be approved or published, and administrators are emailed.
3. **Given** a removal request, **When** the administrator confirms after a final warning, **Then** the text and photo are deleted and the confirmation is in the administrator record.
4. **Given** a user with a published testimonial, **When** their account is deleted, by them or by an administrator, **Then** the testimonial stays in Removal requests marked "Account deleted", with no email or account number, until confirmed.

### User Story 5 - An author edits and resubmits (Priority: P2)

**Why this priority**: it is how a rejection is answered. **Independent Test**: edit a rejected, an approved and a published testimonial.

**Acceptance Scenarios**:

1. **Given** a pending or rejected testimonial, **When** the author edits and resubmits with the box ticked, **Then** it is pending again, shown as Resubmitted, with a new agreement recorded.
2. **Given** an approved unpublished testimonial, **When** it is edited, **Then** the approval is void and it is pending, shown as Edited after approval.
3. **Given** a published testimonial, **When** it is edited, **Then** the published version joins Removal requests, and the new version cannot be marked published until that removal is confirmed.

### Edge Cases

- An administrator decides on a testimonial its author edited meanwhile: the decision is refused, since agreement belongs to the version read.
- The feature is off: authors still see, withdraw and delete their testimonial, administrators still decide, publish and confirm removals, and nobody can submit, edit or resubmit.
- The instance has no active administrator: Testimonials is not offered, since nobody would read it.
- A website of another scheme (`javascript:`, `ftp:`) is refused, and every text is shown as plain text, never as markup.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The configuration MUST list a Testimonials setting, off by default through `TESTIMONIALS_ENABLED`, that follows the rules of every other setting there: stored value governs, revert, administrator record, proof before saving.
- **FR-002**: Switching the setting MUST NOT delete, hide from its author or change any existing testimonial, and switching it off MUST warn with counts first.
- **FR-003**: A testimonial MUST belong to a user, never a vault, and each user MUST have at most one live testimonial.
- **FR-004**: A submission MUST hold a display name (required, 100 characters, free to differ from the account name and the only name ever shown), a testimonial (required, plain text, 1,000), an optional http or https website, an optional photo (JPG, PNG or WebP, 2 MB) and a ticked agreement, which MUST NOT be ticked by default.
- **FR-005**: The agreement MUST name monicahq.com before it is given, and MUST be recorded with its moment, its destination and the exact version it covers.
- **FR-006**: The testimonial photo MUST be independent of the account photo, stored privately until published, verified as an image, and stripped of its metadata.
- **FR-007**: A testimonial MUST carry a moderation status (pending, approved, rejected) and a separate publication status (unpublished, published, removal requested).
- **FR-008**: Every moderation, publication and removal action MUST be in the administrator record, and every submission, edit, agreement and withdrawal in the author's account log.
- **FR-009**: Submitting and editing MUST be rate limited, and moderation MUST be refused to anybody who is not an administrator.
- **FR-010**: Every user and administrator capability MUST exist in the API and MCP, documented in the docs portal.
- **FR-011**: All copy MUST be translated into every configured locale, while a testimonial itself is never translated, and every screen MUST meet WCAG 2.2 AA, with statuses told by words and not colour alone.

### Key Entities

- **Testimonial**: one user's text, display name, website and photo, with a moderation status, a publication status, a rejection reason and its dates.
- **Agreement**: the author's consent for one version, with its moment and destination.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A user submits a testimonial in under 2 minutes.
- **SC-002**: An administrator takes a pending testimonial to published in under 6 actions.
- **SC-003**: In 100% of cases, nothing private about an author reaches the copyable block or any public surface.
- **SC-004**: A withdrawn unpublished testimonial and its photo are gone at once, and a published one is out of the publishable states at once.

## Assumptions

- The destination is monicahq.com, as in the designs; letting an operator name another website is out of scope.
- Out of scope: ratings, several testimonials per user, solicitation, review platforms, automatic website sync, public submission pages, authored or AI generated testimonials.
- Administrators are all active administrators of the instance, and the feature is an instance setting, not an account flag.

# Feature Specification: Security screen grouping

**Feature Branch**: `2026-12-10-security-screen-grouping`

**Created**: 2026-12-10

**Status**: Draft

**Input**: User description: "nouveau design pour l'ecran settings/account/security, il faut grouper les actions qui font du sens ensemble". Design: claude.ai/design project `b421096a`, file `Security options.dc.html`, variant **1c, one page, folded, with a next step** (chosen over 1a tabs and 1b sub-pages).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See the state of every protection at a glance (Priority: P1)

Somebody opens Security and access and sees three groups instead of eight stacked sections: **Signing in** (password, passkeys, two-factor authentication, outside providers), **Where you are signed in** (devices), **What acts as you** (connected apps, API keys, contacts and calendar applications). Each setting is one line carrying its name, a short summary and its state in words.

**Why this priority**: the grouping is the request. Without it nothing else has a place.

**Independent Test**: open the screen for an account with a password, no passkey, two-factor off, one device and one connected app, and read each line's state.

**Acceptance Scenarios**:

1. **Given** an account with two-factor off, **When** the screen opens, **Then** the two-factor line says "Off" without being opened.
2. **Given** an instance with contacts and calendar sync switched off, **When** the screen opens, **Then** that line is absent from "What acts as you".
3. **Given** an account with two devices signed in, **When** the screen opens, **Then** the devices line shows "2".

---

### User Story 2 - Open one setting and act on it (Priority: P1)

Each line unfolds in place to explain the setting and show every control it has today: change or remove the password, add, rename and remove passkeys, turn the authenticator app on and off, add, rename and remove security keys, see and regenerate recovery codes, connect and disconnect outside providers, sign out a device or every other device, disconnect a connected app, create and revoke API keys, copy the contacts and calendar address.

**Why this priority**: folding must not remove anything somebody can do today.

**Independent Test**: unfold each line in turn and perform its action; every one reaches the same route as before.

**Acceptance Scenarios**:

1. **Given** the passkeys line is folded, **When** somebody activates it, **Then** it unfolds and shows the passkeys list and "Add a passkey".
2. **Given** somebody submits the password form with a wrong current password, **When** the screen comes back, **Then** the password line is unfolded and shows the error.
3. **Given** somebody creates an API key, **When** the screen comes back, **Then** the API keys line is unfolded and shows the new key, which is shown only once.
4. **Given** a link ending in `#api-keys` (the CardDAV documentation has one), **When** it is followed, **Then** the API keys line is unfolded and scrolled into view.

---

### User Story 3 - Be told what is missing (Priority: P2)

When a password is the only thing protecting the account, a notice at the top says so and offers two next steps: add a passkey, or turn on two-factor authentication. Each step unfolds the matching line.

**Why this priority**: it is the design's "next step", and it nudges toward stronger protection, but the screen works without it.

**Independent Test**: open the screen for an account with a password, no passkey and no second step, then for one with a passkey.

**Acceptance Scenarios**:

1. **Given** an account with a password, no passkey and two-factor off, **When** the screen opens, **Then** the notice is shown.
2. **Given** the same account adds a passkey or turns on two-factor, **When** the screen comes back, **Then** the notice is gone.
3. **Given** the notice is shown, **When** somebody activates "Add a passkey", **Then** the passkeys line unfolds and receives focus.

### Edge Cases

- An account without a password (passkeys or outside providers only): the password line says "Not set" and offers to set one; the notice is not shown, because its sentence would be false.
- Passkeys or sessions unavailable on this instance: the line stays, says why when unfolded, and its state reads "Unavailable".
- No outside provider offered: the line stays, folded content says whoever runs the instance decides, state "Not offered".
- A refused control (for instance removing the last way to sign in) stays rendered as today, disabled with its reason.
- A flash or an error for a setting arriving with no fragment: the line it concerns is unfolded, never left folded over its own message.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The screen MUST present the three groups above, in that order, each with a title and one sentence saying what it is for.
- **FR-002**: Each setting MUST be one line with a name, a one-line summary and its state written as text, never by colour alone.
- **FR-003**: Each line MUST unfold and fold in place, and at most one line MUST be unfolded at a time.
- **FR-004**: Every control and piece of copy the screen offers today MUST remain reachable inside its line, including the help bubbles, the connected apps notice and the link to integration activity.
- **FR-005**: The screen MUST unfold the line a URL fragment names (`#password`, `#passkeys`, `#two-factor`, `#providers`, `#devices`, `#connected-apps`, `#api-keys`, `#dav`).
- **FR-006**: Every redirect that returns to this screen after an action MUST land with the line that action concerns unfolded, its flash or its errors visible.
- **FR-007**: With no fragment and no returning action, every line MUST start folded.
- **FR-008**: The protection notice MUST appear only when the account has a password, no passkey and no second step, and its two actions MUST unfold and focus the matching line.
- **FR-009**: Each line MUST be operable with the keyboard alone, announce whether it is unfolded, and unfold without animation when reduced motion is requested.
- **FR-010**: The change MUST NOT alter any route, any action, any refusal or the API: it regroups what exists.

### Key Entities

None. No data is added or changed.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: The folded screen shows the state of all eight settings within the first screen height on a 1280 by 800 window.
- **SC-002**: Every capability listed in User Story 2 is performed successfully from the new screen, with no capability lost (zero regressions in the existing security feature tests apart from markup assertions).
- **SC-003**: Every one of the existing redirects to this screen shows its message without the reader unfolding anything.
- **SC-004**: The screen passes the accessibility review (keyboard, screen reader announcement of the folded state, focus, 200% zoom, reduced motion).

## Assumptions

- The look follows the design's variant 1c; the exact copy of summaries and explanations comes from the design, adapted to existing strings where they already say the same thing.
- The two-factor line keeps today's three parts (authenticator app, security keys, recovery codes) together, since the design merges them.
- The "Remove the password" control lives in the password line.
- The integration activity screen and the MCP history screen are unchanged and stay where they are.
- New strings are translated into every shipped locale as part of the change.

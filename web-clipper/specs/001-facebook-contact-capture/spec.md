# Feature Specification: Monica Web Clipper V1, Facebook Contact Capture

**Feature Branch**: `001-facebook-contact-capture` · **Created**: 2027-01-01 · **Status**: Draft · **Input**: "Monica Web Clipper V1": create or enrich Monica contacts from information a person explicitly selects on a social network, Facebook first, on Chrome and Firefox, self-hosted instances included, with a CI specific to the extension.

## Strategic alignment

- **Problem**: what somebody reads about a friend online is retyped by hand into Monica, or never recorded.
- **Primary audience**: [individuals](https://github.com/monicahq/monica/blob/main/docs/STRATEGY.md#individuals) who keep a record of the people they care about.
- **Strategic pillar**: [personal relationship management](https://github.com/monicahq/monica/blob/main/docs/STRATEGY.md#1-personal-relationship-management).
- **User benefit**: a few selected words become a contact detail without leaving the page or copying field by field.
- **Privacy and ownership**: the data goes from the browser to the person's own instance and nowhere else. Monica's export and deletion rules apply unchanged.
- **Boundaries**: Monica is [not a surveillance tool](https://github.com/monicahq/monica/blob/main/docs/STRATEGY.md#what-monica-is-not). The extension records what the person selected, once, when asked. It never reads a profile, watches it or refreshes it.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Connect to an instance (Priority: P1)

A person enters the address of their Monica (`https://my.monicahq.com` by default), signs in on that instance's usual page, allows the extension and picks a default vault. They can change instance or vault, or disconnect, in the settings.

**Why this priority**: nothing can be saved without it. **Independent Test**: connect to the hosted instance and to a self-hosted one, change vault, then disconnect.

1. **Given** a first use, **When** the person gives an address, signs in and allows access, **Then** the browser has asked for access to that address only, and their vaults are listed.
2. **Given** an address that is not a Monica, an instance too old for the extension, a refused browser permission, or access not allowed on the consent page, **When** they connect, **Then** nothing is stored and the message says which it was.
3. **Given** a connected extension, **When** the person disconnects or changes instance, **Then** the connection is ended in Monica, its tokens, the default vault and any draft are erased, and access to the old address is given back.
4. **Given** a connection ended from Monica or unused for 30 days, **When** the person saves, **Then** they are asked to sign in again and the draft is kept.

### User Story 2 - Save a selection as a new contact (Priority: P1)

On a Facebook profile, a person selects text, right-clicks and chooses "Save to Monica". A window shows the original text, the proposed values and the profile link. They correct, confirm, and get a link to the new contact.

**Why this priority**: it is the product. **Independent Test**: select text holding an email on a profile, save, and find the contact in Monica with that email, the confirmed link and the remaining text as a note.

1. **Given** a selection on a supported profile, **When** the person chooses "Save to Monica", **Then** the window opens with the original text, editable proposals and the cleaned profile link, and nothing has been sent to Monica about this person.
2. **Given** text that matches no recognizable pattern, **When** the window opens, **Then** that text is proposed as a note and no field is guessed from it.
3. **Given** a value the chosen template has no field for, **When** the window shows it, **Then** it says the value will go into the note, and the person can remove it.
4. **Given** a reviewed draft, **When** the person confirms, **Then** the contact is created once and a link opens it in Monica.

### User Story 3 - Enrich an existing contact (Priority: P1)

The person searches the vault, picks a contact, and sees each current value beside the proposed one before deciding.

**Why this priority**: most people looked up are already in Monica. **Independent Test**: propose a new employer and a second email on a contact holding both, accept only the email, and check that the employer and the first email are unchanged.

1. **Given** a field that already holds another value, **When** the comparison shows, **Then** the current value is kept unless the person chooses to replace it.
2. **Given** a field that holds several values (emails, phones, addresses, notes, profiles), **When** a value is accepted, **Then** it is added and every existing one is kept, in order.
3. **Given** the contact changed in Monica since it was displayed, **When** the person confirms, **Then** nothing is overwritten and the comparison is shown again.

### User Story 4 - Type or paste without a selection (Priority: P2)

From the toolbar button, a person types or pastes information, or adds more from the same profile to the open draft.

**Why this priority**: useful where a selection is awkward, and not needed for a first save. **Independent Test**: open the toolbar on a profile, paste two passages one after the other, and save one contact.

1. **Given** an open draft, **When** more text from the same profile is added, **Then** it joins the draft and no value already edited changes.
2. **Given** an open draft, **When** a selection comes from another profile, **Then** the person chooses between keeping the draft and starting a new one.
3. **Given** a site without an adapter, **When** the toolbar or the menu is used, **Then** a message says the site is not supported and nothing is captured.

### User Story 5 - Recover from a failed save (Priority: P2)

When a save fails halfway, the person keeps their draft and tries again without creating the same person twice.

**Why this priority**: a duplicate person is tedious to clean up. **Independent Test**: cut the network during each step of a save, retry, and count one contact and one note.

1. **Given** a save that failed, **When** the window reports it, **Then** the draft is intact, and the message says what was saved and what was not.
2. **Given** a contact created before the failure, **When** the person retries, **Then** only the missing values are sent, to that contact.
3. **Given** a creation whose answer never arrived, **When** the person retries, **Then** the extension looks for the contact first and asks before creating another.

### Edge Cases

- Chrome gives a selection to the context menu [without its line breaks](https://issues.chromium.org/issues/40740672), Firefox with them: parsing gives the same proposals for both, and pasted text keeps its lines.
- A Facebook Page and a profile can have addresses of the same shape. The address alone cannot tell them apart, so the person confirms the link; known non-profile addresses (groups, events, posts, marketplace) are refused.
- A selection made in a form field is refused. An ambiguous date such as 04/05 stays text. A birthday without a year is accepted.
- The template requires a field the draft lacks, or hides a sensitive one: the window says so before saving and never sends an empty value in its place.
- The account reached its contact limit, or the instance limits the rate: Monica's reason is shown and the draft is kept.
- The instance cannot be reached while disconnecting: everything is erased locally, and the message says to end the connection under "Connected apps" in Monica.
- The browser stops the background process or the person closes the source tab: the open draft survives.

## Requirements *(mandatory)*

### Functional Requirements

**Connection**
- **FR-001**: The extension MUST connect through Monica's OAuth sign-in with PKCE, as a public client without a secret, asking for the `api` scope only. It MUST NOT ask for a password or an API key itself.
- **FR-002**: The address MUST use HTTPS, except on the loopback addresses of the same computer. A token MUST never follow a redirect to another origin.
- **FR-003**: Tokens MUST stay in the extension's local storage, and MUST NOT be synchronized, logged, shown or readable by a web page.
- **FR-003a**: Access MUST be renewed without the person noticing, one renewal at a time: Monica ends a connection whose replaced token comes back.

**Capture**
- **FR-004**: Capture MUST start from the context menu or the toolbar only, and read only the selected or typed text and the address of the current page.
- **FR-005**: The extension MUST NOT inject code into a page, read its content or cookies, navigate, or make any request to a social network.
- **FR-006**: Proposals MUST come from fixed, documented patterns. Anything uncertain MUST stay in the note, and every proposal MUST be editable and removable.
- **FR-007**: The Facebook link MUST keep what identifies the profile (user name or numeric identifier), lose tracking parameters, and be saved only once confirmed.

**Review and save**
- **FR-008**: The window MUST offer, where the template has the field: first name, last name, job title, employer, email, phone, city and country, birthday, Facebook link and note.
- **FR-009**: The profile link MUST go to the template's list of online profiles, or else into the note. It MUST NOT replace the contact's website.
- **FR-010**: Nothing MUST be written to Monica before an explicit confirmation, and no existing value MUST be replaced without a choice made for that value.
- **FR-011**: A write whose result is unknown MUST NOT be sent again automatically.
- **FR-012**: The draft MUST be erased on success, cancellation, disconnection and when the browser closes.

**Architecture and quality**
- **FR-013**: One codebase MUST produce a Chrome and a Firefox package, from three separate parts: the core, the Monica API client and the platform adapters.
- **FR-014**: Every adapter MUST offer the same three operations (recognize an address, normalize a profile link, parse given text) and return a shared draft: proposed fields, platform, source address, original text. An adapter MUST NOT reach the network or Monica.
- **FR-015**: Adding a platform MUST need a new adapter and its registration only.
- **FR-016**: Permissions MUST be limited to the context menu, storage, the browser's sign-in window (`identity`), the active tab on a user action, and optional access requested for the configured instance alone. There MUST be no telemetry, third-party service or extension backend.
- **FR-017**: Every screen MUST meet WCAG 2.2 AA, and every string MUST come from a catalogue, English first.

**Continuous integration and release**
- **FR-018**: Every pull request MUST check format, lint, types and tests, build both packages, validate the Firefox package with Mozilla's linter, and audit dependencies, licences and workflows.
- **FR-019**: CI MUST fail when a built package asks for a permission outside FR-016, declares a content script, or requires access to a site at installation.
- **FR-020**: Tests MUST reach neither Facebook nor a real Monica, and their profiles MUST be fictional.
- **FR-021**: Store packages MUST be built by CI from a tag, signed by each store, and published by a maintainer with a privacy policy and accurate disclosures, after a legal review.

### Key Entities

- **Connection**: an instance address, the tokens of one sign-in and a default vault. One at a time.
- **Draft**: proposed fields, platform, source address, original text, and what has already been saved.
- **Adapter**: what the extension knows about one platform.

## Changes in Monica

**M-1 blocks V1**: nobody can sign in without it. The rest works with today's API (status, vaults, search, templates, contact creation, name, pages and sections), and the extension falls back when an instance lacks M-2 to M-4. Each change goes to `monicahq/monica` under its own specification.

| # | Change | Why | Until then |
| --- | --- | --- | --- |
| M-1 | One OAuth client for the extension on every instance, created by setup like the mobile one, with its Chrome and Firefox return addresses. It may ask for the `api` scope, today reserved to the mobile client, and never for `mcp:use`. `GET /api/v1/status` gives its identifier. This amends FR-002 of `166-unified-oauth-login`. | Sign-in (FR-001). Consent, renewal, revocation and "Connected apps" exist already. | **Blocking.** An instance without it is reported as too old. |
| M-2 | The contact pages give a fingerprint for each section, and the section update accepts it and refuses when the section changed. The web form already does this; the API does not. | Saving a repeated field replaces all its rows, so an email added elsewhere in the meantime would be deleted. | The extension reads the section again just before writing and stops on a difference. A short gap remains. |
| M-3 | Contact creation accepts an idempotency key. | A lost answer cannot be told from a failed creation. | US5, scenario 3: search, then ask. |
| M-4 | The vault gives its default template for contacts. | The window must know which fields exist before the contact does. | The person picks a template from the active ones, and the extension remembers it for each vault. |
| M-5 | A page in the user guide: install, connect, disconnect. | People look for help in Monica. | The README of this repository. |

Monica's supplied "Basic contact" template has no job title, employer or online profiles field, so by default these three go into the note. Adding them to the template is a product decision this specification does not take.

## Success Criteria *(mandatory)*

- **SC-001**: A person with a Monica account connects and saves a first contact in under 3 minutes, and a later selection in under 30 seconds.
- **SC-002**: Across every interrupted save tested, a retry leaves exactly one contact and one note.
- **SC-003**: No existing value is lost or changed without a choice in 100% of the enrichment cases tested.
- **SC-004**: During a whole capture, the only destination the extension contacts is the configured instance.
- **SC-005**: A second, trial adapter is added without changing a file of the core or of the API client.
- **SC-006**: The same selection gives the same proposals in Chrome and Firefox.

## Assumptions

- The extension starts in the `web-clipper` folder of `monicahq/monica` and moves to its own public repository, `monicahq/web-clipper`, under AGPL-3.0-or-later like Monica. Desktop Chrome and Firefox only.
- The connection reaches everything its owner reaches, sensitive fields and administration aside: Monica has no scope limited to one vault or to contacts.
- The extension keeps one fixed identifier per browser, development builds included, since the return addresses of M-1 depend on it.
- API keys are not offered as a second way in, so a self-hosted instance must be updated to a Monica that has M-1.
- Hints about possible duplicates are left to Monica, which already looks for them after a creation.
- Out of scope: other platforms, generic capture, AI extraction, merging, images, scraping, bulk import, synchronization, Safari and mobile.

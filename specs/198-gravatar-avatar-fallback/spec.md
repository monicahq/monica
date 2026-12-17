# Feature Specification: Show a contact's Gravatar when they have no photo

**Created**: 2026-12-17 · **Status**: Draft

**Input**: User description: "Issue 8295: when a contact doesn't have any avatar, search for an existing avatar on
gravatar.com using their email addresses. A new setting on `/settings/account/preferences`, under Links, asks whether
to use gravatar.com when a contact has no photo; if yes, show it instead of the initials. Off by default. Changing it
goes through the API and MCP. End-user documentation explains what Gravatar is and what the setting does, and a help
bubble sits beside the control." Amended: the API answers a contact's avatar, photo, Gravatar or initials alike.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Faces instead of initials (Priority: P1)

Pam has uploaded a photo for six of her eighty contacts. Right below Links on Preferences, she turns on a new setting
to look for a contact's picture on Gravatar when they have no photo. Jim, whose address has a Gravatar, now appears
with it wherever his initials were drawn. Dwight, whose addresses have none, keeps his initials.

**Why this priority**: it is the whole feature; everything else makes it reachable or understandable.

**Independent Test**: with the setting on, Jim shows his Gravatar, Dwight his initials, and Michael his photo.

**Acceptance Scenarios**:

1. **Given** the setting is off, **When** Pam opens any screen, **Then** contacts without a photo show initials and
   nothing is asked of Gravatar.
2. **Given** the setting is on and Jim has no photo but a Gravatar, **When** Pam views Jim anywhere his avatar is drawn,
   **Then** his Gravatar is shown in place of his initials.
3. **Given** the setting is on and Michael has an uploaded photo, **When** Pam views Michael, **Then** the uploaded photo
   is shown, never the Gravatar.
4. **Given** the setting is on and none of Dwight's addresses has a Gravatar, **When** Pam views Dwight, **Then** his
   initials are shown, with no broken image or placeholder from Gravatar.

### User Story 2 - Understanding before choosing (Priority: P2)

Before turning it on, Pam wants to know what Gravatar is and what it learns. A help bubble beside the setting explains
it and links to a page saying what Gravatar is, what the setting does, and what is and is never sent to it.

**Why this priority**: the setting reaches a service outside Monica, so nobody should turn it on unknowingly.

**Independent Test**: open the help bubble, follow its link, and find each of those answers on the page.

**Acceptance Scenarios**:

1. **Given** Pam is on Preferences, **When** she opens the help bubble beside the setting, **Then** she reads a short
   explanation and follows its link to a section covering what Gravatar is, the default, and what Gravatar receives.

### User Story 3 - The API and assistants (Priority: P3)

Oscar manages his account from a script and an assistant connected through MCP, and switches the setting with the rules
of the Preferences screen. His app draws each contact by asking for their avatar, never knowing what it will get.

**Independent Test**: change the setting through the API and MCP and see the screen follow; ask the API for the avatar
of a contact with a photo, one with a Gravatar and one with neither, and receive an image each time.

**Acceptance Scenarios**:

1. **Given** a valid token, **When** Oscar reads his own user, **Then** the answer says whether the setting is on.
2. **Given** a valid token, **When** Oscar changes only this setting, **Then** it is saved and every other preference is
   left as it was.
3. **Given** an assistant connected through MCP, **When** it asks to turn the setting on, **Then** it gets the same
   answer the API gives.
4. **Given** a valid token, **When** Oscar asks for any contact's avatar, **Then** he receives the picture the web screen
   shows for that contact, and the image's answer says whether it is a photo, a Gravatar or the initials.

### Edge Cases

- Several email addresses: tried in the order the contact shows them; the first with a Gravatar is used.
- No email address: initials, and nothing is asked of Gravatar. An edited address is followed on the next display.
- Gravatar is slow or unreachable: the page is not held up; the screen and the API show the initials.
- A shared link: shows initials whatever the owner's setting, since a share is closed by default.
- The Me contact follows the same rule as every other contact.
- Exports and CardDAV carry only uploaded photos; a Gravatar is never written into a contact's data.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Preferences MUST offer an on or off setting below Links to use Gravatar when a contact has no photo.
- **FR-002**: The setting MUST be off for every existing and new user until they turn it on.
- **FR-003**: When the setting is on, a contact without an uploaded photo MUST show the Gravatar of their first email
  address that has one, everywhere the contact's avatar is drawn for that user.
- **FR-004**: An uploaded photo MUST always take precedence over a Gravatar.
- **FR-005**: When no address has a Gravatar, or Gravatar cannot be reached, the contact MUST show their initials.
- **FR-006**: When the setting is off, Monica MUST NOT contact Gravatar for that user's contacts.
- **FR-007**: Gravatar MUST receive only a one-way hash of an email address: never the address in clear, the contact's
  name, or the reader's own IP address.
- **FR-008**: A Gravatar MUST be shown only, never stored as the contact's photo, exported or synchronised.
- **FR-009**: A help bubble beside the setting MUST explain it briefly and link to its documentation section.
- **FR-010**: The Preferences guide MUST explain what Gravatar is, the setting, its default, and what Gravatar receives.
- **FR-011**: The API MUST expose the setting on the user and change it alone, with the Preferences screen's validation.
- **FR-012**: MCP MUST let an assistant read and change the setting, answering exactly as the API does.
- **FR-013**: The API reference and its changelog MUST document every new field and the avatar's new answers.
- **FR-014**: Every string the setting adds MUST be translated into every configured locale.
- **FR-015**: The API's avatar of a contact MUST always answer an image: the uploaded photo, else the Gravatar when the
  setting is on and one exists, else the contact's initials drawn on their colour.
- **FR-016**: A contact read through the API or MCP MUST carry the address of that image, and the image MUST say which
  of photo, Gravatar or initials it is; reading a contact MUST NOT wait on Gravatar; the photo field keeps its meaning.
- **FR-017**: The web screens and the API MUST pick the same picture for the same contact.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: With the setting off, zero requests reach Gravatar from any screen.
- **SC-002**: With the setting on, 100% of contacts without a photo whose first matching address has a Gravatar show it,
  and 100% of contacts with an uploaded photo keep it.
- **SC-003**: A screen listing contacts takes no visibly longer to appear with the setting on than with it off.
- **SC-004**: Someone new to Gravatar can say what it is and what it learns within one minute of opening the help bubble.
- **SC-005**: The setting can be read and changed through the API and MCP with results identical to the screen.
- **SC-006**: 100% of avatar requests for a contact the token can reach answer an image, never not found.

## Assumptions

- "Under the Links section" means directly below the Links row of "Language and formats"; Links is not a section.
- The setting belongs to the user, as the other preferences do; with one user per account, it covers every vault.
- No MCP tool changes the user's preferences today, so one is added that mirrors the API's preferences update.
- Gravatar is asked for a picture only when one exists, so it never supplies its own generated placeholder; the
  initials picture is drawn by the instance.
- The instance reaches Gravatar on the reader's behalf, which is how FR-007 keeps the reader's IP address away from it.

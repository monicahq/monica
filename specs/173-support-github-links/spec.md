# Feature Specification: Support requests redrawn, and linked to GitHub issues

**Feature Branch**: `2026-12-03-support-github-links` | **Created**: 2026-12-03 | **Status**: Draft

**Input**: “Voici le nouveau design pour les tickets de support dans l’espace admin. Implement this design in this codebase: https://claude.ai/code/artifact/c188688a-7e68-4aa5-9610-f44dda3c43fc. Match how it looks, using this codebase’s own components and conventions. Ajoute la fonctionnalité de pouvoir lier un (ou plusieurs) ticket GitHub à un ticket dans Monica. On doit pouvoir ajouter et enlever un lien.”

**Design reference**: artboards `Main.dc.html` (the list) and `Detail.dc.html` (one request) of the design above.

**Context**: today the admin support screen is one page, the list on the left and the selected request beside it. Many requests wait on work tracked in GitHub, and nothing in Monica says which issue a request waits on, so an administrator cannot tell whom to write back to when an issue closes.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Link a request to the GitHub issues it waits on (Priority: P1)

Scott asks for birthday reminders on animals. Michael opens the request, types `monicahq/erica#1287` under **Link an issue** and presses **Link**. The issue appears in the panel as a link to GitHub, and the history reads “Linked monicahq/erica#1287”, with his name and the time.

**Independent Test**: link one, then two issues to a request, in both accepted forms, and read the panel and the history.

1. **Given** a request with no link, **Then** the panel says “Not linked to anything yet. Link the issue this request waits on, so you know when to write back.”
2. **Given** `owner/repo#123`, **When** linked, **Then** the panel lists it, opening `https://github.com/owner/repo/issues/123`.
3. **Given** a GitHub issue or pull request address, **When** linked, **Then** it is stored and shown as `owner/repo#123`, opening that address.
4. **Given** a request already linked to one issue, **When** a second is linked, **Then** both are listed, oldest first.
5. **Given** an issue already linked to this request, **When** linked again, **Then** it is refused with a message under the field, and nothing changes.
6. **Given** anything else (empty, `#123`, a non GitHub address), **When** submitted, **Then** it is refused with a message under the field that names the two accepted forms.

### User Story 2 - Remove a link (Priority: P1)

Michael linked the wrong issue. He presses the remove control beside it, confirms, and it leaves the panel; the history reads “Unlinked monicahq/erica#1287”.

**Independent Test**: remove one of two links, cancel once, then remove the last one.

1. **Given** a linked issue, **When** its remove control is pressed, **Then** a confirmation names the issue before anything changes.
2. **Given** the confirmation, **When** accepted, **Then** the link is gone from the panel and the unlinking is in the history; **When** cancelled, **Then** nothing changes.
3. **Given** the last link removed, **Then** the panel shows its empty sentence again.

### User Story 3 - The list and the request look like the design (Priority: P1)

The queue becomes two screens. The list keeps the title, the view tabs with their counts, the filters and paging; each row shows the subject, the number, the category badge and the last message line, then who asked (initials, name, access), then how long ago it was opened. A row opens the request on its own screen: a breadcrumb back to the list and its view, the subject, the status badge, number, category and age, the status control with **Move**, the thread, the reply and internal note composer, and beside it the linked issues, who asked, and the status history.

**Independent Test**: compare both screens with the two artboards side by side, light and dark, desktop and phone width, with the keyboard alone and a screen reader.

1. **Given** the list, **Then** the **User** filter is replaced by a **GitHub** filter: “Linked or not”, “Linked to an issue”, “Not linked yet”.
2. **Given** a filter, **When** applied, **Then** the tab counts and the rows obey it, as the other filters do.
3. **Given** a request opened from a filtered view, **When** the breadcrumb is followed, **Then** the list comes back with the same view and filters.
4. **Given** a request, **Then** every capability the current screen offers (reply and move, internal note, move, attachments, account facts, history) is still there.

### User Story 4 - Through the API and the MCP server (Priority: P2)

An administrator’s assistant reads a request with its links, links an issue and removes one, with the same rules and refusals as the screen.

**Independent Test**: repeat stories 1 and 2 through the API and the MCP server, then compare with the screen.

1. **Given** the administrator API, **When** a request is read, **Then** its links are part of the answer, each with its reference and address.
2. **Given** the same API, **When** an issue is linked or unlinked, **Then** the answer and the refusals match the screen’s.
3. **Given** the queue through the API or the MCP server, **When** filtered by linked or not linked, **Then** it returns what the screen returns.
4. **Given** an assistant connected over MCP by an administrator, **When** it links or unlinks an issue, **Then** the screen shows the change and the history names that administrator.
5. **Given** an assistant connected by somebody who is not an administrator, **Then** it can neither read, link nor unlink.

### Edge Cases

- The same issue may be linked to several requests; each request lists it, and each history records its own linking.
- In this change a link is shown to administrators only; the person who asked sees neither it nor the history lines about it yet.
- A request whose user was deleted can still be linked and unlinked.
- Linking or unlinking does not change the request’s status, nor its place in the queue.
- Letter case: `MonicaHQ/Erica#1287` and `monicahq/erica#1287` are the same issue and count as a duplicate.
- An issue removed then linked again shows in the history twice, once per linking.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: An administrator MUST be able to link a support request to any number of GitHub issues or pull requests.
- **FR-002**: The link MUST accept `owner/repository#number` and a `https://github.com/owner/repository/issues/number` or `/pull/number` address, and refuse anything else.
- **FR-003**: A link MUST be stored and shown as `owner/repository#number` and open its GitHub address in a new tab.
- **FR-004**: The same issue MUST NOT be linked twice to one request, letter case ignored.
- **FR-005**: An administrator MUST be able to remove a link after confirming, as every destructive control in the product asks.
- **FR-006**: Linking and unlinking MUST each add a line to the request’s history with the administrator and the time, and MUST be written to the administrator log.
- **FR-007**: In this change, links and their history lines MUST NOT be shown to the person who asked, on any user screen, email, API or MCP answer.
- **FR-008**: The queue MUST be filterable by linked, not linked, or either, on the screen, the API and the MCP server alike.
- **FR-009**: The queue MUST become a list screen and a request screen, laid out as the two artboards, built from the existing components.
- **FR-010**: The request screen MUST keep every capability of today’s selected request panel.
- **FR-011**: The links MUST be readable, added and removed through the administrator API.
- **FR-012**: The MCP server MUST let an administrator read, add and remove links, answering as the API does, and MUST refuse these to anybody who is not an administrator.
- **FR-013**: Nothing MUST be fetched from GitHub; Monica stores and shows the reference only.
- **FR-014**: Every new string MUST be translated in every shipped locale.

### Key Entities

- **Support request link**: one GitHub issue or pull request a support request waits on. Holds the owner, repository, number, who linked it and when. Belongs to one request; removed when unlinked, its trace kept in the history.
- **Status history**: today’s list of status changes, which now also records each linking and unlinking.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: An administrator links an issue to a request in under 15 seconds from opening it.
- **SC-002**: From the list alone, an administrator can show every request still waiting on GitHub in one filter.
- **SC-003**: Both screens match their artboards in layout, content and order, reviewed side by side, and pass WCAG 2.2 AA.
- **SC-004**: An administrator links and unlinks an issue from an assistant connected over MCP, and the screen shows the same result.

## Assumptions

- Showing the links to the person who asked is a later change, out of scope here.
- The issue’s title and state are not shown, since FR-013 keeps GitHub out; the artboard shows only the reference.
- The **User** filter leaves the screen as the design shows, and stays available on the API, whose callers may rely on it.
- A row’s second line stays the last message line it shows today; the artboard’s excerpt is sample text.
- The request screen keeps today’s address, so links already sent between administrators still work.
- The link section has no heading of its own, as in the artboard; its region is named for screen readers.

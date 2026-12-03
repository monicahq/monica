# Feature Specification: A support request as its author reads it, with its GitHub issues

**Feature Branch**: `2026-12-03-support-issues-user-side` | **Created**: 2026-12-03 | **Status**: Draft

**Input**: “Basé sur le travail de la PR précédente qu’on vient de merger sur l’introduction de GitHub issue dans un ticket de support, fais ce nouveau design pour une issue côté utilisateur: https://claude.ai/code/artifact/c188688a-7e68-4aa5-9610-f44dda3c43fc. Match how it looks, using this codebase’s own components and conventions. Considère le cas si une issue est liée à GitHub ou pas.”

**Design reference**: artboards `UserRequest.dc.html` (linked to GitHub) and `UserRequestNoIssue.dc.html` (not linked) of the design above.

**Context**: [specs/173-support-github-links](../173-support-github-links/spec.md) let administrators link a request to GitHub issues and kept the links from the person who asked (its FR-007). This change lifts that: the person who asked sees where the request stands, including the issues it waits on.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See where a request stands when it waits on GitHub (Priority: P1)

Scott asked for birthday reminders on animals. Michael answered and linked three issues. When Scott opens the request, a panel at the top shows its status, number, category and date, a four step progress line (Received, Answered, In progress on GitHub, Shipped), and the issues, each opening on GitHub. A notice above the reply form tells him nothing is needed from him.

**Why this priority**: it is the reason for the change; without it the links stay invisible to the person they concern.

**Independent Test**: link issues to a request as an administrator, then open it as its author and compare with `UserRequest.dc.html`.

1. **Given** a request with active links, **Then** the panel lists each as `owner/repository#number`, oldest first, opening its GitHub address in a new tab.
2. **Given** a request with active links, **Then** the panel says “Tracked on GitHub” and how many issues it waits on.
3. **Given** a request with active links, **Then** each issue shows its reference only: no title, no state, no shipped count, since Monica asks GitHub nothing.
4. **Given** a request with active links that is not solved, **Then** the badge reads “In progress”, the third step is the current one, and the notice above the form reads “Nothing needed from you.”
5. **Given** a link removed by an administrator, **Then** the issue is no longer listed; **Given** the last one removed, **Then** the screen becomes the one of story 2.

### User Story 2 - See where a request stands when nothing is linked (Priority: P1)

Pam’s request has not been linked to anything. The same panel shows a progress line of Received, With our team, Answered and Solved, and below it a line saying the team will answer here and email her, at her address, so she need not keep the page open.

**Why this priority**: most requests are never linked; the redesign must hold for them too.

**Independent Test**: open an unlinked request in each status as its author and compare with `UserRequestNoIssue.dc.html`.

1. **Given** a request waiting for support, **Then** Received is done, With our team is current, and the notice above the form reads “Forgot something? Add it below; it joins this request rather than opening a new one.”
2. **Given** a request answered by support, **Then** Received, With our team and Answered are done.
3. **Given** a solved request, **Then** every step is done and today’s solved notice stays.
4. **Given** the panel, **Then** it names the email address of the signed in user, never another one.

### User Story 3 - The thread records the linking (Priority: P2)

Between the messages, a quiet line reads “Linked to 3 GitHub issues · 4:05 PM” at the moment the administrator linked them.

**Independent Test**: link two issues at once and one later, then read the thread as the author.

1. **Given** links added in one sitting, **Then** one line in the thread counts them, at the time of the first.
2. **Given** a link removed, **Then** nothing in the thread says so; the issue simply leaves the panel.
3. **Given** internal notes or status changes, **Then** they stay out of the thread, as today.

### User Story 4 - Through the API and the MCP server (Priority: P2)

Scott’s assistant reads his request and gets the same issues the screen shows.

1. **Given** the user API or the MCP tool reading a request, **Then** its active links are part of the answer, each with its reference and address.
2. **Given** a link of another person’s request, **Then** it is never part of the answer.

### Edge Cases

- The administrator’s name and the time a link was made are never shown to the author; only the issue is.
- A link to a private repository is still listed; GitHub decides whether the author can open it.
- A solved request keeps its links listed, and every step, Shipped included, is done: solving is what marks it shipped.
- The reply form, attachments, Markdown hint and “Mark as solved” keep working exactly as today in both layouts.
- Phone width: the four steps and the issue rows stay readable without horizontal scrolling.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The author of a request MUST see its active GitHub links on the request screen; unlinked ones MUST NOT be shown.
- **FR-002**: The screen MUST show one of two layouts, chosen by whether the request has at least one active link.
- **FR-003**: Each layout MUST show a four step progress line derived from the request’s status and its links, its current step named for screen readers.
- **FR-004**: The thread MUST show one line per sitting in which issues were linked, counting them, and nothing about unlinking.
- **FR-005**: The author MUST NOT see who linked an issue, nor any administrator history.
- **FR-006**: The user API and its MCP tool MUST return the active links of a request, as the screen shows them.
- **FR-007**: The administrator screens, API and MCP tools of spec 173 MUST be unchanged, apart from its FR-007 being lifted.
- **FR-008**: The screen MUST be built from the existing components and match the two artboards in layout, content and order, light and dark.
- **FR-009**: Every new string MUST be translated in every shipped locale.

### Key Entities

- **Support request link** (from spec 173): read here, never written. Only its reference, address and creation time reach the author.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: An author tells from the top of the screen, without scrolling, whether the request waits on GitHub and which step it is at.
- **SC-002**: Both layouts match their artboards, reviewed side by side, and pass WCAG 2.2 AA.
- **SC-003**: The issues an author reads on the screen, the API and the MCP server are the same, for every request.

## Assumptions

- “Mark as solved” stays the wording in both layouts; the artboard’s “Close this request” is the same capability and is not a second one.
- The support navigation column, breadcrumb and page shell stay today’s `x-support.page`; the artboard’s sidebar is that shell.
- Linking still sends the author no email; they learn of it on the screen.
- Issue titles, states and the “1 of 3 shipped” line of the artboard are left out, as decided on 2026-12-03; the third step reads “In progress on GitHub” until the request is solved.
- The “In progress” badge is a presentation of the request while it has active links, not a new status.

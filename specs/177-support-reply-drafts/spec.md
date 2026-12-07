# Feature Specification: Draft replies to support requests

**Feature Branch**: `2026-12-06-support-reply-drafts` | **Created**: 2026-12-06 | **Status**: Draft

**Input**: “implemente la fonctionnalité dispo uniquemnet pour les admins d’une instance, de pouvoir ecrire une reponse à un ticket de support en draft. tant que c draft, c’est pas ENVOYER au user. il faut que ce soit dispo via mcp.”

**Context**: today an administrator’s reply is sent the moment it is written: it is emailed, shown to the user and moves the request (`specs/114-support-requests`). There is no way to prepare an answer, let an assistant connected over MCP write one, and read it before it reaches anybody.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Save a reply as a draft without sending it (Priority: P1)

Pam asks why her reminders arrive a day late. Michael starts an answer, is not sure of the cause yet, and presses **Save draft** instead of **Send**. The request shows the draft above the composer, marked as a draft, with his name and the time. Pam receives nothing and her request shows nothing new.

**Independent Test**: save a draft, then open the request as the user, read the user API and MCP answers, and check the mailbox.

1. **Given** a request, **When** an administrator saves a draft, **Then** it is shown on the request as a draft, with who saved it last and when.
2. **Given** a saved draft, **Then** the user sees no trace of it on screen, through the API or through MCP, and receives no email.
3. **Given** a saved draft, **Then** the request keeps its status and its last activity, and no other administrator is notified.
4. **Given** an empty body, or one over the reply’s length limit, **When** saved, **Then** it is refused with the reply’s own message.

### User Story 2 - Edit, send or discard the draft (Priority: P1)

The next morning Dwight opens the request, finds Michael’s draft in the composer, corrects one sentence and presses **Send**. Pam receives exactly what a reply sends today, signed by Dwight, and the draft is gone.

**Independent Test**: edit a draft, send it, then save another and discard it, cancelling once.

1. **Given** a draft, **When** an administrator opens the request, **Then** the reply composer holds the draft’s text.
2. **Given** a draft, **When** saved again by any administrator, **Then** it replaces the previous text and records that administrator and the time.
3. **Given** a draft, **When** sent, **Then** it behaves exactly as a reply sent today (email, thread, chosen status, log), signed by whoever sends it, and the draft no longer exists.
4. **Given** a draft, **When** **Discard** is pressed, **Then** a confirmation warns that the text is lost for good; accepted, the draft is gone; cancelled, nothing changes.

### User Story 3 - Know which requests hold a draft (Priority: P2)

Michael opens the queue in the morning and sees at a glance which requests already hold an answer waiting for review.

**Independent Test**: save a draft on one of two requests and read the queue.

1. **Given** a request holding a draft, **Then** its row in the queue says so, in words and not by colour alone.
2. **Given** a request holding a draft, **Then** the last message line of its row is unchanged.

### User Story 4 - Through the API and the MCP server (Priority: P1)

Michael asks his assistant to answer the requests of the night as drafts. The assistant reads each request, saves a draft, and Michael reviews and sends them from the screen. He can also ask the assistant to send or discard one.

**Independent Test**: repeat stories 1 and 2 through the administrator API and through MCP, then compare with the screen.

1. **Given** the administrator API or MCP, **When** a request is read, **Then** its draft is part of the answer, with its text, who saved it last and when.
2. **Given** the administrator API or MCP, **When** a draft is saved, sent or discarded, **Then** the result and the refusals match the screen’s.
3. **Given** a draft saved over MCP, **Then** the screen shows it, saved by the administrator who connected the assistant.
4. **Given** an assistant connected by somebody who is not an administrator, **Then** it can neither see, save, send nor discard a draft, and the capabilities are not offered to it.

### Edge Cases

- A request already holding a draft: saving again replaces it; there is never more than one draft per request.
- Two administrators save the same draft one after the other: the last save wins, and the draft names its author.
- Sending a reply from the composer while a draft exists: the draft is the composer’s text, so sending it sends the draft and removes it.
- A draft saved or saved again after the composer was opened: the composer never showed it, so sending a reply leaves it in place.
- Sending a draft when the draft was discarded or already sent in the meantime: refused as not found, nothing is sent twice.
- A solved request: a draft can be saved on it; sending moves the request to the status chosen, as a reply does today.
- A user who no longer exists: the draft is sent into the thread without an email, as a reply is today.
- An administrator who loses the role: their draft stays, still naming them, and other administrators can edit, send or discard it.
- Internal notes are not drafted: they never reach the user, so there is nothing to hold back.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Only an administrator of the instance MUST be able to see, save, send or discard a draft; anybody else gets not found.
- **FR-002**: A support request MUST hold at most one draft reply, shared by every administrator.
- **FR-003**: A draft MUST hold a Markdown body under the same rules as a reply, and record who saved it last and when.
- **FR-004**: Saving a draft MUST NOT email anybody, notify anybody, change the request’s status or last activity, or appear in the thread.
- **FR-005**: A draft MUST NOT reach the user through any surface: screen, API, MCP, email or counts.
- **FR-006**: Sending a draft MUST do exactly what sending a reply does today, signed by the administrator who sends it, and remove the draft in the same operation.
- **FR-007**: Discarding a draft MUST ask for confirmation on screen and warn that the text cannot be recovered.
- **FR-008**: The reply composer MUST open with the draft’s text when one exists, and offer Send, Save draft and, when a draft exists, Discard.
- **FR-009**: The queue MUST say, in words, which requests hold a draft.
- **FR-010**: Saving, sending and discarding a draft MUST be written in the administrator log, naming the request.
- **FR-011**: Reading, saving, sending and discarding a draft MUST be available through the administrator API and the MCP server, with the screen’s rules and refusals.
- **FR-012**: Every new string MUST be translated in every shipped locale.

### Key Entities

- **Draft reply**: the answer an administrator is preparing for one support request. Its body, the administrator who saved it last (name kept if they leave), when. One per request, gone once sent or discarded, deleted with its request.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In every test of a saved draft, the user receives zero emails and sees zero trace of it on any surface.
- **SC-002**: A draft written by an assistant over MCP can be reviewed and sent from the screen in under one minute, with no copy and paste.
- **SC-003**: A sent draft is indistinguishable, for the user, from a reply sent directly.
- **SC-004**: Every action on a draft gives the same result and the same refusal on screen, through the API and through MCP.

## Assumptions

- One draft per request, shared across administrators, rather than one per administrator: the support team works one queue.
- The status the request moves to is chosen when the draft is sent, as with a reply; the draft does not carry it.
- Replies carry no attachments today, so drafts carry none.
- There is no automatic saving; a draft is saved when an administrator or an assistant asks for it.
- No webhook: the application sends no outbound webhook for anything yet.

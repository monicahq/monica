# Feature Specification: Newest support requests first

**Feature Branch**: `2026-12-31-support-queue-newest-first`

**Created**: 2026-12-31

**Status**: Draft

**Input**: User description: "Dans l'espace d'administration de l'instance dans l'onglet support, on a plusieurs options via des tabs waiting on the user, all, solved. Chaque onglet trie par plus ancien thread d'abord. J'aime pas. Mets plus récents en haut."

Replaces the "oldest first" order of the administrators' queue set in `114-support-requests` (User Story 2).

## User Scenarios & Testing *(mandatory)*

### User Story 1 - The newest request is on top (Priority: P1)

Michael administers the instance. He opens Support in the admin space and sees the request opened last at the top of the
list, whichever view he picks: To handle, Waiting on the user, Solved or All.

**Why this priority**: It is the whole request.

**Independent Test**: Open three requests on different days in each status, then read the four views from top to bottom.

**Acceptance Scenarios**:

1. **Given** requests opened 8 days, 2 days and 3 hours ago in one status, **When** Michael opens the view of that
   status, **Then** they are listed 3 hours, 2 days, 8 days, and the line above the list says "Newest first".
2. **Given** requests in several statuses, **When** he opens All, **Then** they are listed by opening date alone, the
   newest first, whatever their status.
3. **Given** a search or a filter, **When** the list narrows, **Then** the remaining requests keep the same order.
4. **Given** more requests than one page holds, **When** he asks for more, **Then** older requests follow, with none
   repeated or missing.

---

### User Story 2 - The same order through the API and MCP (Priority: P2)

Dwight reads the administrators' queue with a token or an assistant and gets the requests in the order the screen shows.

**Why this priority**: The three surfaces show one queue, and their documentation states its order.

**Independent Test**: List the same view on the screen, through the API and through MCP, and compare the order.

**Acceptance Scenarios**:

1. **Given** the same view and filters, **When** Dwight lists the queue through the API or MCP, **Then** the order is the
   one on the screen.
2. **Given** the API reference and the description of the MCP tool, **When** he reads them, **Then** both say newest first.

### Edge Cases

- Two requests opened at the same moment: the one recorded last comes first, and the order is the same on every load.
- An old request receives a reply or changes status: it keeps its place by opening date in the view it is now in.
- An old request is still to handle: it sits at the bottom of To handle. The Age filter "Older than 7 days" finds it.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The administrators' support queue MUST list requests by the date they were opened, the newest first, in the
  To handle, Waiting on the user, Solved and All views.
- **FR-002**: Requests opened at the same moment MUST be ordered by the order they were recorded, the last one first.
- **FR-003**: The order MUST hold under every search and filter, and across pages.
- **FR-004**: The line above the list MUST say "Newest first", translated in every configured locale.
- **FR-005**: The API and the MCP server MUST list the queue in the same order, and their documentation MUST say so.
- **FR-006**: The views, their counts, the filters, the view selected on arrival and the content of each row MUST NOT
  change.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: In all four views, the request opened last is the first row, without scrolling or changing page.
- **SC-002**: The screen, the API and MCP return the same order for the same view and filters.
- **SC-003**: No text on the screen or in the documentation still says the queue is oldest first.

## Assumptions

- "Most recent" means opened most recently, not most recently active: today's order uses the opening date, and it is the
  date each row shows.
- To handle follows the same rule, since the request covers every tab, although it was not named.
- The order is fixed: no control to choose it.
- Out of scope: the messages inside a request, which stay oldest first, the user's own list of requests, which stays
  sorted by latest activity, and the other admin queues (testimonials, agent reports, changelog feedback).

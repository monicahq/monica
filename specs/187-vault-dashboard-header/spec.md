# Feature Specification: Remove the vault dashboard header

**Feature Branch**: `2026-12-11-vault-dashboard-header` | **Created**: 2026-12-11 | **Status**: Draft

**Input**: “enleve ca [screenshot of the vault dashboard header: the vault tile, the name Personal, the Add somebody button, and the line 27 people, 1 reminder this week, 3 favourites, 5 life events in the last three months]. mets le bouton Add somebody à coté du bouton Add a life event. ca prend trop de place.”

**Context**: the vault dashboard (`vaults.show` and its views Needs your attention, Keep in touch, Favourite people, Recently viewed) opens with a header holding the vault tile, the vault name as the page heading, the vault description when there is one, four figures, and **Add somebody**. When the account has reached its contact ceiling, the button is refused (`aria-disabled`) and a paywall prompt under the header gives the reason. **Add a life event** is a secondary button next to the **Timeline** heading, shown only on the Timeline view and only when the life event form is offered. The breadcrumb already names the vault.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - The dashboard opens on its content (Priority: P1)

Jim opens the vault Personal. The page starts with the list of views and the Timeline, without the tile, the large vault name or the line of figures above them.

**Why this priority**: this is the request: the header takes space that the content needs. **Independent Test**: open each view of the dashboard and check that none of the removed parts is drawn.

**Acceptance Scenarios**:

1. **Given** any view of the dashboard, **When** it opens, **Then** the vault tile, the visible vault name heading and the four figures are not shown.
2. **Given** any view of the dashboard, **When** a screen reader user lists the headings, **Then** the page still has one level one heading naming the vault, read but not drawn.
3. **Given** a vault with a description, **When** the dashboard opens, **Then** the description is not shown. It stays stored and editable in the vault form.

---

### User Story 2 - Add somebody sits next to Add a life event (Priority: P1)

On the Timeline view, **Add somebody** stands next to **Add a life event**, at the right of the Timeline heading, in the same size.

**Why this priority**: removing the header must not remove the way to add a person. **Independent Test**: open the Timeline view, follow **Add somebody**, and land on the form for a new contact in this vault.

**Acceptance Scenarios**:

1. **Given** the Timeline view, **When** it opens, **Then** **Add somebody** is shown next to **Add a life event**, both small, and leads to the new contact form of the vault.
2. **Given** the Timeline view where the life event form is not offered, **When** it opens, **Then** **Add somebody** is still shown next to the Timeline heading.
3. **Given** the account has reached its contact ceiling, **When** the Timeline view opens, **Then** **Add somebody** stays on the screen, refused, and points at the paywall reason, which is still shown on the page.
4. **Given** a narrow screen, **When** the Timeline view opens, **Then** both buttons stay usable and wrap under the heading rather than overflow.
5. **Given** the views Needs your attention, Keep in touch, Favourite people and Recently viewed, **When** they open, **Then** **Add somebody** is not shown; the reader adds somebody from the Timeline view.

### Edge Cases

- The paywall prompt lived under the header. It moves to the Timeline view with the button, so the refused control and its reason stay together.
- A vault whose name is long no longer wraps a large heading, since the heading is no longer drawn.
- Opening the life event panel disables **Add a life event**; **Add somebody** stays available.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The vault dashboard MUST NOT draw the vault tile, the visible vault name heading or the line of figures, on any of its views.
- **FR-002**: The dashboard MUST keep one level one heading naming the vault for assistive technology.
- **FR-003**: On the Timeline view, **Add somebody** MUST be shown next to **Add a life event**, at the same size, whether or not the life event form is offered.
- **FR-004**: **Add somebody** MUST keep its current behaviour: it leads to the new contact form of the vault, and when the contact ceiling is reached it is refused, stays visible and points at the reason, which stays on the page.
- **FR-005**: The dashboard MUST NOT show the vault description. The description stays stored and editable in the vault form.
- **FR-006**: The views Needs your attention, Keep in touch, Favourite people and Recently viewed MUST NOT show **Add somebody**.
- **FR-007**: The figures that are no longer shown MUST no longer be computed for the page.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: On a desktop screen, the first line of content of the dashboard (the list of views and the Timeline heading) starts at least 120 pixels higher than today.
- **SC-002**: Adding a person from the Timeline view still takes one action from the dashboard.
- **SC-003**: A screen reader user still finds the vault name as the page heading on every view.
- **SC-004**: No other screen changes.

## Clarifications

### Session 2026-12-11

- Q: Is the vault description kept on the dashboard? → A: No, removed with the header; it stays editable in the vault form.
- Q: Is Add somebody shown on the views other than Timeline? → A: No, only on the Timeline, next to Add a life event.

## Assumptions

- The figures are dropped, not moved: the request says they take too much room, and each figure has its own place already (the view counts in the list of views, the contact list, the reminders screen).
- The visible heading goes, and a heading read only by assistive technology stays, because WCAG 2.2 AA is a delivery condition of the constitution and the page title and breadcrumb already name the vault visually.
- **Add somebody** keeps the primary style and **Add a life event** keeps the secondary one, so the two remain distinct.
- No API, MCP tool or documentation page describes this header, so none changes. The changelog gets an entry, since readers will notice.

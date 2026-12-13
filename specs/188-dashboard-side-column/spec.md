# Feature Specification: Dashboard with a side column

**Feature Branch**: `2026-12-11-vault-dashboard-header` | **Created**: 2026-12-12 | **Status**: Draft

**Input**: “toujours dans cette branche, implémente ce nouveau design pour le dashboard: `Dashboard.dc.html` (Claude Design project 8bdb0839…, variant *Side column*, the default). Il faut pouvoir sauvegarder pour un user, quand on expand ou collapse une section sur le côté (Needs your attention, etc.), afin qu’on affiche le bon état pour une section quand on revient sur le dashboard. Ça veut donc dire une migration pour ajouter ça à la table user. En revanche garde le design ACTUEL de la timeline.”

**Context**: spec 187, on this branch, removed the header and put **Add somebody** beside **Add a life event** above the timeline. This spec supersedes that layout. Today the dashboard is a vertical list of five views (Timeline, Needs your attention, Keep in touch, Favourite people, Recently viewed), one shown at a time, each at its own address.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Everything on one screen (Priority: P1)

Jim opens the vault Personal. The page is titled **Dashboard**, with **Add a life event** and **Add somebody** at its right. The timeline fills the main column, as it looks today. A side column lists Needs your attention, Keep in touch, Favourite people and Recently viewed, each with up to five people when expanded and **View all** where available.

**Why this priority**: it is the design. **Independent test**: open the dashboard and find the timeline and all four sections without changing page.

**Acceptance Scenarios**:

1. **Given** the dashboard, **When** it opens, **Then** the heading reads “Dashboard” with no subtitle. **Add somebody** is the primary action.
2. **Given** the dashboard, **When** it opens, **Then** the timeline, its filters and its entries look and behave exactly as today.
3. **Given** an expanded section, **Then** it shows its name, at most five people with one short line each, and **View all**; Needs your attention is framed in the warning tint.
4. **Given** an expanded section holding nobody, **Then** it says so in one line rather than disappearing.
5. **Given** a vault where nobody has a rhythm, **When** the dashboard opens, **Then** Keep in touch is not shown, as today.
6. **Given** the account is at its contact ceiling, **When** the dashboard opens, **Then** **Add somebody** is refused and the reason is shown under the heading.
7. **Given** a narrow screen, **When** the dashboard opens, **Then** the side column moves under the timeline.
8. **Given** **View all** of Needs your attention, Keep in touch or Favourite people, **When** selected, **Then** it opens Reminders, the Keep in touch board or People filtered on favourites; Recently viewed has none.

---

### User Story 2 - A collapsed section stays collapsed (Priority: P1)

Jim expands Needs your attention. He opens a contact, comes back, and it is still expanded while the others stay collapsed. On another computer, signed in as Jim, it is expanded too.

**Why this priority**: the request names it. **Independent test**: expand a section, reload, and find it expanded; collapse it, reload, and find it collapsed.

**Acceptance Scenarios**:

1. **Given** a section, **When** Jim selects its name, **Then** its list shows or hides, the chevron turns, and the choice is saved for Jim.
2. **Given** a saved choice, **When** Jim opens the dashboard of any vault, **Then** each section opens in the state he left it.
3. **Given** a user who never toggled a section, **When** the dashboard opens, **Then** every section is collapsed, showing its name and any available **View all** link.
4. **Given** the API, **When** Jim reads or writes his preferences, **Then** the collapsed sections are part of them.

### User Story 3 - The new shell (Priority: P2)

Every screen drawn in the shared shell (vault screens, settings, support) takes the design's frame. The sidebar opens with the vault switcher and the plan badge, then search and the vault navigation, the plan card on the free offer, and Jim with notifications and the theme at its foot. The top bar keeps the breadcrumb and the links to What’s new, Docs, Marketplace and Admin space.

**Why this priority**: the dashboard is drawn in it, but every other screen shares it. **Independent test**: open the dashboard, a contact and the settings of a vault, and find the same shell with every control of today still reachable.

1. **Given** any screen in the shell, **When** it opens, **Then** every control of today's shell is still reachable: vault switcher, search, navigation, plan usage and upgrade, notifications, theme, account menu, What’s new, Docs, Marketplace, Admin space for an administrator.
2. **Given** the plan card is dismissed, **When** the next screen opens, **Then** it stays dismissed as today's plan bar does.
3. **Given** a narrow screen, **When** a screen in the shell opens, **Then** the sidebar folds behind a menu button as today.

### Edge Cases

- The choice is per user and per section, the same in every vault (assumption below).
- A section that does not show (Keep in touch with no rhythm) keeps its saved state for when it returns.
- A failed save leaves the section as Jim set it on screen; the next visit shows what was last saved.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The dashboard MUST show the heading, the line under it and the two buttons as in the design.
- **FR-002**: The timeline MUST keep its current look and behaviour, filters included.
- **FR-003**: The four sections MUST stand in a side column beside the timeline, without counts. Load up to five people only for expanded sections, show an empty line when an open section holds nobody and offer **View all** where available. Toggling a section with Alpine Ajax must return only that section.
- **FR-004**: Each section MUST collapse and expand from its name, announced as expanded or collapsed, and MUST start collapsed for a user who never toggled it.
- **FR-005**: The collapsed sections MUST be saved per user and restored on every later visit, in every vault, and readable and writable through the API.
- **FR-006**: The shared shell MUST follow the design on every screen that uses it: the vault switcher with the plan badge at the top of the sidebar, then search and the vault navigation; the plan card, dismissible, in the sidebar; the user, notifications and theme at its foot; a top bar holding the breadcrumb, What’s new, Docs, Marketplace and Admin space.
- **FR-007**: The four separate view pages MUST be removed. **View all** MUST lead to Reminders, the Keep in touch board and People filtered on favourites; Recently viewed has no **View all**.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: From the dashboard, every one of the five views is visible without a click on a wide screen.
- **SC-002**: A section’s state survives a reload, a sign out and a second device, every time.
- **SC-003**: The timeline is unchanged: the same entries, filters and actions as before.
- **SC-004**: A screen reader user can reach and toggle each section with the keyboard alone.

## Key Entities

- **User preference: collapsed dashboard sections**: which of the four sections a user keeps expanded; empty means all collapsed.

## Assumptions

- The *Side column* variant is the one to build; the design offers five others as editor options.
- One saved state per user, not per vault: the request says “pour un user”.
- Five people per section, as the design shows at most five.
- The design’s placeholder data (Friends characters, counts) is illustrative.
- Spec 187’s hidden heading and the Add somebody placement are replaced by this design.
- The shell is one, shared by the vault screens, the settings and support: the frame changes everywhere it is drawn, and each screen keeps the navigation it shows in the sidebar today. The admin space and the marketplace have shells of their own and do not change.

## Clarifications

### Session 2026-12-12

- Q: Does the shell change too? → A: Yes, the design's shell for vault screens.
- Q: What happens to the four view pages? → A: Removed; View all leads to Reminders, the Keep in touch board and People filtered on favourites; Recently viewed has no View all.
- Q: Default state of a section? → A: Collapsed, until the user expands it.

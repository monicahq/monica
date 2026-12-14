# Feature Specification: Contact list filters in dropdowns

**Feature Branch**: `190-contact-list-filter-dropdowns`

**Created**: 2026-12-14

**Status**: Draft

**Input**: User description: “dans l’écran https://monica.test/vaults/personal/contacts/all?sort=name&direction=asc, on a plein de filtres qui sont un peu dans tous les sens. je veux qu’on les mette dans des dropdowns comme le design suivant 1b. des fois on a aussi des groupes qui apparaissent, je crois - si c’est le cas, fais en un dropdown aussi. fais attention à la version mobile, qu’elle soit parfaite.” The design attached is variant **1b, One dropdown per filter**, from *Variantes filtres contacts*: “Three compact dropdowns on one row. Groups only appear if the vault has some.”

**Context**: the People screen of a vault lists everybody in it. Above the list it shows today, each on its own line:

- three chips choosing who is listed: **Everybody**, **Favourites** and **Partial contacts**, each with how many people it holds;
- three chips choosing **All**, **Living** or **Deceased**;
- when somebody in the list holds a category, a **Categories** block of checkboxes, one per category with how many people hold it, and a **Show these people** button. Ticking several categories lists the people holding any of them. This block appears only when somebody holds a category;
- on the right of the first line, **Customise view** and the search field.

A vault also holds groups, such as a family or a team, each with its members; a member who left the group keeps a date of leaving. The list cannot be narrowed to a group today. The public API lists the people of a vault with the same filters as the screen, and the assistants connected through MCP list them through that API.

On a phone the first row of chips scrolls sideways and the other blocks stack under it. **Statistics** is a button next to **Add somebody** on a wide screen and an entry of the **More actions** menu on a phone. When people are selected, a toolbar of actions on the selection takes the place of the filters.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Narrow the list from one row of dropdowns (Priority: P1)

Pam opens the people of the vault Personal. Above the list she sees one row: a dropdown reading **Everybody**, a dropdown reading **Living and deceased**, and, since some people hold a category, a dropdown reading **Any category**. The search field sits at the end of the row. She opens the first dropdown, picks **Favourites**, and the list shows her favourites; the dropdown now reads **Favourites**.

**Why this priority**: this is the request. The filters stop taking three lines and read back what is shown.

**Independent Test**: open the People screen of a vault where somebody holds a category, use each dropdown, and check that the list and the dropdown’s wording follow each choice.

**Acceptance Scenarios**:

1. **Given** the People screen, **When** it opens with no filter chosen, **Then** one row shows a dropdown for who is listed reading **Everybody**, a dropdown for living or deceased reading **Living and deceased**, and the search field, and no chip of the old layout is shown.
2. **Given** the dropdown for who is listed is open, **When** it opens, **Then** it is titled **Show** and offers **Everybody**, **Favourites** and **Partial contacts**, each with how many people it holds when that number is not zero, and the current one is marked as chosen.
3. **Given** the dropdown for living or deceased is open, **When** it opens, **Then** it is titled **Status** and offers **Living and deceased**, **Living** and **Deceased**, the current one marked as chosen.
4. **Given** any dropdown is open, **When** Pam picks an entry, **Then** the list is narrowed to it, the dropdown closes, and the dropdown reads the entry picked.
5. **Given** Pam has picked **Favourites** and **Deceased** and typed a search, **When** she picks another entry in either dropdown, **Then** the other choices, the search, the sort and the page size are kept.

---

### User Story 2 - Categories become a dropdown, only when there are some (Priority: P1)

When somebody in the list holds a category, a third dropdown appears after the other two. Dwight opens it, picks **Beet farmers**, and the list shows the people holding that category. He opens it again and picks **Paper salesmen** as well; the list shows the people holding either, and the dropdown reads **2 categories**.

**Why this priority**: the categories block is the largest of the scattered filters and the one the request names.

**Independent Test**: in a vault where people hold two categories, choose one, then both, then **Any category**, and check the list and the dropdown’s wording each time; in a vault where nobody holds a category, check that the dropdown is absent.

**Acceptance Scenarios**:

1. **Given** nobody in the list holds a category, **When** the screen opens, **Then** no category dropdown is shown.
2. **Given** somebody holds a category, **When** the category dropdown opens, **Then** it is titled **Category** and offers **Any category**, then each category held, with how many people hold it, the chosen ones marked.
3. **Given** no category is chosen, **When** Dwight picks one, **Then** the list shows the people holding it and the dropdown reads its name.
4. **Given** one category is chosen, **When** Dwight picks another, **Then** both are chosen, the list shows the people holding either, and the dropdown reads how many categories are chosen.
5. **Given** a category is chosen, **When** Dwight picks it again, **Then** it is no longer chosen.
6. **Given** categories are chosen, **When** Dwight picks **Any category**, **Then** none is chosen and the list is no longer narrowed by category.
7. **Given** the old **Show these people** button, **When** the screen opens, **Then** it is gone: a choice in the dropdown applies at once.

---

### User Story 3 - Narrow the list to a group (Priority: P1)

When the vault holds at least one group, a dropdown reading **Any group** appears after the others. Angela opens it, picks **Party Planning Committee**, and the list shows the people who are members of it today; the dropdown reads **Party Planning Committee**. She picks **Accounting** as well, and the list shows the members of either, the dropdown reading **2 groups**.

**Why this priority**: the request asks for the groups to become a filter. Groups are how people in a vault are gathered, and the list cannot be narrowed to one today.

**Independent Test**: in a vault holding two groups, one member of both and one former member, choose one group, then both, then **Any group**, and check the list and the dropdown’s wording each time; in a vault without any group, check that the dropdown is absent.

**Acceptance Scenarios**:

1. **Given** the vault holds no group, **When** the screen opens, **Then** no group dropdown is shown.
2. **Given** the vault holds groups, **When** the group dropdown opens, **Then** it is titled **Group** and offers **Any group**, then each group of the vault in alphabetical order with how many of its current members the list holds, the chosen ones marked.
3. **Given** no group is chosen, **When** Angela picks one, **Then** the list shows the people who are current members of it, and the dropdown reads its name.
4. **Given** one group is chosen, **When** Angela picks another, **Then** both are chosen, the list shows the current members of either, and the dropdown reads how many groups are chosen.
5. **Given** a group is chosen, **When** Angela picks it again, **Then** it is no longer chosen; **When** she picks **Any group**, **Then** none is.
6. **Given** somebody left the group, **When** the group is chosen, **Then** that person is not listed.
7. **Given** a group and a category are both chosen, **When** the list shows, **Then** it holds only the people matching both.
8. **Given** a group deleted from the vault, **When** the dropdown opens, **Then** it is not offered.

---

### User Story 4 - Narrow the list to a group through the API (Priority: P2)

A developer lists the people of a vault through the API and narrows the list to one or several groups, exactly as the screen does. An assistant connected through MCP can do the same.

**Why this priority**: everything the interface does must be doable through the API, and the API already offers every other filter of this list.

**Independent Test**: list the people of a vault through the API with one group, with two groups, and with a group of another vault, and compare with the screen.

**Acceptance Scenarios**:

1. **Given** a vault holding groups, **When** its people are listed through the API with one or several groups, **Then** the answer holds the current members of any of them, combined with every other filter as on the screen.
2. **Given** a group of another vault or another account, **When** it is sent, **Then** the request is refused as invalid and nothing of the other vault is revealed.
3. **Given** the public API documentation, **When** a developer reads the list of people, **Then** it describes the group filter.

---

### User Story 5 - Clear every filter at once (Priority: P2)

Once Pam has narrowed the list, a **Clear** button appears after the dropdowns. She uses it, and the dropdowns return to **Everybody**, **Living and deceased**, **Any category** and **Any group**. Her search stays.

**Why this priority**: the dropdowns read back their choices, but undoing them one by one takes as many trips as there are dropdowns.

**Independent Test**: choose an entry in each dropdown, type a search, use **Clear**, and check the dropdowns and the search.

**Acceptance Scenarios**:

1. **Given** every dropdown reads its default, **When** the screen opens, **Then** **Clear** is not shown.
2. **Given** at least one dropdown differs from its default, **When** the screen opens, **Then** **Clear** is shown after the dropdowns.
3. **Given** **Clear** is shown, **When** Pam uses it, **Then** the dropdowns return to their defaults, and the search, the sort and the page size are kept.

---

### User Story 6 - A phone gets the same filters, without a sideways scroll (Priority: P1)

Jim opens the people of his vault on a phone. The dropdowns come first, wrapping onto a second line when they do not fit, and the search field takes the full width under them. Nothing scrolls sideways and nothing is wider than the screen. When he opens a dropdown, its menu opens under the row of dropdowns and spans the width of the content, so nothing of it is cut by the edge of the screen. He picks with his thumb without hitting the wrong entry.

**Why this priority**: the request asks for the phone to be perfect, and today the first row of chips scrolls sideways out of sight.

**Independent Test**: on a screen 320 and 375 pixels wide, with all four dropdowns shown, open each one, with short and long category and group names and with many categories and groups, and check that every entry is visible or reachable by scrolling inside the menu, and that the page never scrolls sideways.

**Acceptance Scenarios**:

1. **Given** a screen 320 pixels wide, **When** the People screen opens, **Then** no part of the filters or the search is outside the screen and the page does not scroll sideways.
2. **Given** a phone, **When** any dropdown opens, **Then** its menu lies entirely inside the screen, whichever dropdown opened it.
3. **Given** a category or a group whose name is long, **When** it is chosen, **Then** the dropdown shortens its name with an ellipsis instead of growing past the screen, and the full name stays readable in the menu.
4. **Given** twenty categories or twenty groups, **When** their dropdown opens on a phone, **Then** the menu scrolls inside itself and its first and last entries can both be reached.
5. **Given** a phone, **When** any entry or trigger is tapped, **Then** it is at least 24 by 24 pixels, as WCAG 2.2 target size asks.
6. **Given** a phone and a menu open, **When** Jim taps outside it, **Then** it closes without choosing anything.

---

### User Story 7 - Statistics joins the More actions menu (Priority: P3)

The **Statistics** button next to **Add somebody** moves into the **More actions** menu on every screen size, as the design shows, so the header holds **Add somebody** and the menu.

**Why this priority**: it is part of design 1b and frees the header, but nothing depends on it.

**Independent Test**: on a wide screen and on a phone, open **More actions** and follow **Statistics**.

**Acceptance Scenarios**:

1. **Given** any screen width, **When** the People screen opens, **Then** no **Statistics** button stands in the header, and **More actions** offers **Statistics** first, leading to the statistics of the vault.

### Edge Cases

- A vault with nobody in it keeps its empty state; the dropdowns stay usable and read their defaults.
- A choice matching nobody keeps the existing **Nothing matches** state; the dropdowns read the choice so it can be undone.
- Changing who is listed changes which categories are held. A chosen category nobody in the new list holds stays chosen, as it does today, and the list shows nobody matching it; picking **Any category** or **Clear** undoes it.
- A chosen group whose members are all outside the current choice of who is listed stays chosen, and the list shows nobody matching it, as for a category.
- Somebody who is a member of a group twice, having left and joined again, is listed once.
- A link from a template change adds its own removable filters. That row is unchanged, keeps its own **Clear filters**, and **Clear** after the dropdowns leaves it alone.
- When people are selected, the selection toolbar still takes the place of the whole filter row, dropdowns included.
- A keyboard user opens a dropdown with Enter or Space, moves through its entries, picks with Enter, and closes it with Escape, which returns focus to the dropdown that opened it.
- A screen reader announces each dropdown by its title and current wording, says that it opens a menu and whether it is open, and announces each entry as chosen or not.
- The page reloads the list in place on a choice, as the chips do today; the address keeps every choice, so the browser’s back button and a shared link restore them.
- Every wording is translated in every shipped language, and a count of categories reads correctly at every number.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The People screen MUST replace the chips for who is listed with one dropdown titled **Show**, offering **Everybody**, **Favourites** and **Partial contacts**, each with its count when not zero, reading the current choice.
- **FR-002**: The People screen MUST replace the chips for living or deceased with one dropdown titled **Status**, offering **Living and deceased**, **Living** and **Deceased**, reading the current choice. **Living and deceased** replaces the former **All**.
- **FR-003**: The People screen MUST replace the categories block with one dropdown titled **Category**, shown only when somebody in the list holds a category, offering **Any category** and each category held with its count.
- **FR-004**: Picking a category MUST add it to the chosen categories, or remove it when already chosen. Several chosen categories MUST keep listing the people holding any of them. Picking **Any category** MUST remove every chosen category.
- **FR-005**: The category dropdown MUST read **Any category** when none is chosen, the category’s name when one is, and how many are chosen when several are.
- **FR-005a**: The People screen MUST offer one dropdown titled **Group**, shown only when the vault holds at least one group not deleted, offering **Any group** and each group of the vault in alphabetical order, with how many of its current members the list holds.
- **FR-005b**: Choosing groups MUST list the people who are current members of any chosen group, a current member being one who has not left it. Picking a group MUST toggle it, and **Any group** MUST remove every chosen group. The dropdown MUST read **Any group**, the group’s name, or how many are chosen, as the category dropdown does.
- **FR-005c**: The group filter MUST combine with every other filter, each narrowing the list further.
- **FR-005d**: The public API listing the people of a vault MUST accept the same group filter, refuse a group outside the vault as invalid, describe it in its documentation, and the MCP tool listing contacts MUST offer it through that API.
- **FR-006**: Each dropdown MUST mark its chosen entries, close once an entry is picked, and apply the choice at once, keeping every other choice, the search, the sort and the page size.
- **FR-007**: A **Clear** control MUST appear after the dropdowns whenever one of them differs from its default, and MUST return every dropdown to its default while keeping the search, the sort, the page size and any filter from a template change.
- **FR-008**: The dropdowns, **Clear**, **Customise view** and the search MUST share one row on a wide screen, the dropdowns first and the search last.
- **FR-009**: On a phone, the filters MUST wrap rather than scroll sideways, MUST fit a screen 320 pixels wide, and each menu MUST open entirely inside the screen.
- **FR-010**: A long chosen category or group name MUST be shortened in its dropdown rather than widen it, and a long list of categories or groups MUST scroll inside its menu.
- **FR-011**: Each dropdown MUST meet WCAG 2.2 AA: reachable and usable by keyboard, closed by Escape with focus returned, announced as a menu with its state, entries announced as chosen or not, and targets at least 24 by 24 pixels.
- **FR-012**: The **Statistics** button MUST leave the header and become the first entry of **More actions** on every screen size.
- **FR-013**: Every choice MUST stay in the address of the page, so reloading, going back and sharing the link restore it, as today.
- **FR-014**: Every new wording MUST be translated in every shipped language, and the counts of chosen categories and groups MUST read correctly at every number.

### Key Entities

- **Who is listed**: everybody, favourites or partial contacts; one at a time.
- **Living or deceased**: both, living or deceased; one at a time.
- **Category**: an entry of the account’s list of contact categories that somebody in the list holds; none, one or several at a time.
- **Group**: a group of the vault, such as a family or a team, whose current members are the people who have not left it; none, one or several at a time.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: On a wide screen, the filters take one line above the list instead of up to three, even with all four dropdowns shown.
- **SC-002**: Changing any one filter takes two taps or clicks: open the dropdown, pick the entry.
- **SC-003**: On screens 320, 375 and 430 pixels wide, the page never scrolls sideways and every menu entry is visible or reachable by scrolling inside its menu.
- **SC-004**: Every filter available today, including several categories at once, is still reachable after the change, and the list can be narrowed to the members of any group of the vault, on the screen and through the API.
- **SC-005**: An automated accessibility check of the screen with each menu open reports no WCAG 2.2 AA violation.

## Assumptions

- The groups of the request are the groups of the vault (a family, a team), which become a new filter. The categories block, which also appears only sometimes, becomes its own dropdown.
- A group filter lists current members only; somebody who left a group is not one of its people any more. Several groups can be chosen at once and list the members of any of them, as categories do.
- The group dropdown is offered when the vault holds a group, even if none of its members is in the current list, as design 1b says: “Groups only appear if the vault has some.”
- Several categories stay choosable at once, since the screen allows it today, although design 1b shows a single choice; groups follow the same rule. Each pick toggles one category and closes the menu.
- The **Living** and **Deceased** entries show no count, since the screen does not compute them today; design 1b shows one, and adding them is left out to keep the page’s queries as they are.
- **Statistics** moves into **More actions**, as design 1b shows for every variant. **Manage duplicates** and **Import a vCard file** stay in the menu after it.
- **Customise view** stays next to the search, as today; design 1b does not show it.
- The search keeps its current behaviour; only its place in the row changes.
- The same dropdown pattern already used by the trash screen of a vault is reused, so the dropdowns look and behave like the rest of the product.

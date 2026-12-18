# Feature Specification: Main photo in the list of possessions

**Feature Branch**: `2026-12-18-possession-list-photo` · **Created**: 2026-12-18 · **Status**: Draft

**Input**: "Now that a possession holds photos, show the main photo of a possession in the list of a vault's
possessions (/vaults/personal/possessions)."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Recognising a possession at a glance (Priority: P1)

Dwight opens the possessions of his vault. His Ford Crown Victoria, which has photos, shows its main photo where the
coloured type icon used to be, both in the featured cards and in the list below. His stapler, which has none, keeps its
type icon as before.

**Independent Test**: one possession with photos and one without, both featured and not; the first shows its main
photo, the second its type icon, in both places.

1. **Given** a possession with photos, **When** Dwight opens the list, **Then** its main photo shows, square, at the
   place of the type icon, in its featured card or its row.
2. **Given** a possession without a photo, **When** he opens the list, **Then** it shows its type icon and colour,
   exactly as today.
3. **Given** he makes another photo the main one on the possession's page, **When** he comes back to the list, **Then**
   the new main photo shows.
4. **Given** he removes the only photo, **When** he comes back to the list, **Then** the type icon is back.
5. **Given** he picks a location in the tree, **When** the list narrows to it, **Then** the photos show the same way.

### User Story 2 - The photo leads to the possession (Priority: P2)

Angela clicks the photo of the espresso machine in the list and lands on its page, as a click on its name does.

1. **Given** a row or card with a photo, **When** Angela clicks the photo, **Then** the possession's page opens; the
   photo adds no stop of its own to the keyboard order.

### Edge Cases

- A photo taken in portrait or landscape: cropped to a square, never stretched.
- A possession no longer held, or lent: its photo shows like any other; the Lent badge and value stay.
- The `file-upload` flag off for the account: photos already added still show, as they do on the possession's page.
- A photo whose file cannot be loaded: the space keeps its size, and the row or card does not jump.
- A vault of hundreds of possessions with photos: the list loads previews only, and those below the fold load as the
  reader scrolls.
- Light and dark themes, and right to left languages: the photo sits at the start of the row, like the icon.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: Every possession holding photos MUST show its main photo in the list of a vault's possessions, in the
  featured cards and in the other rows, for all locations and for one location.
- **FR-002**: The list MUST show the square preview of the main photo, never the photo at full size.
- **FR-003**: The photo MUST take the place and the size of the type icon; a possession without a photo MUST keep its
  type icon and colour unchanged.
- **FR-004**: The photo MUST be decorative to assistive technology, since the possession's name sits beside it; the row
  or card MUST keep exactly one link, its name, covering the whole row or card.
- **FR-005**: Previews out of view MUST load only when scrolled to.
- **FR-006**: Showing the photos MUST NOT add a query per possession to the page.
- **FR-007**: The help centre page about possessions MUST say that the main photo appears in the list.

### Key Entities

- **Possession**: already holds up to ten photos, exactly one of them the main photo, each with a square preview
  (`specs/201-possession-photos`).

## Success Criteria *(mandatory)*

- **SC-001**: A reader finds a possession with photos in a list of 50 by sight, without reading its name.
- **SC-002**: A list of 100 possessions, each with photos, downloads no file at full size and no more than the previews
  in view on first paint.
- **SC-003**: The number of database queries of the page is the same with 1 or 100 possessions holding photos.
- **SC-004**: A screen reader reads each row or card exactly as before the change.

## Assumptions

- The list is the screen at `/vaults/{vault}/possessions` and its narrowing to one location; the possession's own page,
  the contact's loans block, search results and the API are out of scope (the API already lists photos).
- The main photo replaces the type icon rather than sitting beside it: the row keeps its width, and the row already names
  the type in the list below. Featured cards do not name the type; the photo stands for it there.
- No new setting: the photo shows whenever there is one.

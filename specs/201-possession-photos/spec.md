# Feature Specification: Photos of a possession

**Feature Branch**: `2026-12-17-possession-photos` · **Created**: 2026-12-17 · **Status**: Draft

**Input**: "Photo uploads on a possession, careful with size (we are not Google Photos): recompress to WebP like the other
photos. Up to 10 per possession, one main shown large on its page, the others below as previews. Clicking a photo shows
it full screen in a modal."

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Putting a face on a possession (Priority: P1)

Dwight adds three phone photos of his Ford Crown Victoria from its page. The first becomes the main photo, shown large;
the two others appear below it as previews. Each was made smaller before it was kept.

**Independent Test**: add photos to a possession that has none; the first is large, the others are previews.

1. **Given** no photo, **When** Dwight adds one, **Then** it is the main photo, shown large.
2. **Given** a main photo, **When** he adds two more, picked together, **Then** they appear as previews in the order added.
3. **Given** a 12 megapixel photo of 6 MB, **When** he adds it, **Then** what is kept is scaled down, WebP, without its
   location data, and counted against the account's storage at its new size.
4. **Given** no photo, **When** he opens the page, **Then** he sees an invitation to add one, not an empty frame.

### User Story 2 - Looking closely (Priority: P1)

Angela clicks the preview of a scratch. It opens full screen over the page; she moves through the photos and closes it.

**Independent Test**: with three photos, open one, move through all three, close, and find the page unchanged.

1. **Given** photos, **When** Angela clicks the main photo or a preview, **Then** it opens full screen, fitted, uncropped.
2. **Given** it is open, **When** she uses the arrow keys or the next and previous buttons, **Then** the next or previous
   photo shows; the buttons are absent for a single photo.
3. **Given** it is open, **When** she presses Escape, the close button or outside the photo, **Then** it closes and focus
   returns to the photo she opened.
4. **Given** it is open, **When** a screen reader reads it, **Then** it announces a dialog naming the possession and the
   position ("2 of 3").

### User Story 3 - Choosing the main photo (Priority: P2)

Oscar's first photo was the receipt. He makes the photo of the espresso machine the main one; the receipt follows.

1. **Given** secondary photos, **When** Oscar makes one the main photo, **Then** the two swap places; the main photo
   offers no such control.

### User Story 4 - Removing a photo (Priority: P2)

Kevin removes a blurry photo, after a warning that it cannot be undone.

1. **Given** photos, **When** Kevin asks to remove one, **Then** he is warned before anything is removed.
2. **Given** he removes the main photo and others remain, **Then** the earliest added remaining photo becomes the main one.
3. **Given** he removes the only photo, **Then** the invitation to add one comes back.

### User Story 5 - Photos through the API (Priority: P3)

Toby's script lists, adds, promotes and removes photos through the API; an assistant reading a possession sees them.

1. **Given** photos, **When** Toby reads the possession, **Then** each photo comes with whether it is the main one, its
   dimensions, its size and where to fetch it and its preview.
2. **Given** ten photos, **When** he adds one, **Then** it is refused with the sentence the web shows.

### Edge Cases

- Ten photos: the add control is shown refused, saying the limit is reached; an upload is refused.
- Several files that would exceed ten: nothing is added, and the reader is told how many more fit.
- Not a JPEG, PNG or WebP (PDF, HEIC, video): refused, naming the formats accepted.
- Heavier than the largest file the instance accepts, wider or taller than 8,192 pixels, or too many pixels to process:
  refused with the sentences other photos already use.
- A photo already small: still written as WebP without its location data, at its own size, even if that is larger.
- An animated image keeps its first frame; a photo taken sideways is shown upright.
- The account would pass its storage ceiling: refused with the existing sentence, nothing added.
- The `file-upload` flag off for the account: no add control, and no Photos block at all while there is no photo.
- Two uploads to the same possession at once: the limit of ten still holds.
- A possession deleted: its photos are released with it.
- Another vault in the URL, or another account's photo: not found.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: A person MUST be able to add one or several photos to a possession from its page.
- **FR-002**: A possession MUST hold at most 10 photos; an upload taking it past 10 MUST be refused whole.
- **FR-003**: Only JPEG, PNG and WebP files MUST be accepted.
- **FR-004**: Every photo MUST be scaled to at most 2,048 pixels on its longest side, turned upright, stripped of EXIF
  data and written as WebP at the quality of contact photos, whatever the instance's setting for image fields; the
  original MUST NOT be kept.
- **FR-005**: A square preview MUST be kept beside each photo, so previews never load the photo itself.
- **FR-006**: The size counted against the account's storage MUST be the size of the photo kept, not the size uploaded.
- **FR-007**: A possession holding photos MUST have exactly one main photo; the first photo added becomes it.
- **FR-008**: The page MUST show one photo large, the main one first, the others beside it as previews in the order
  added; a preview or previous and next show it large. Photos are sent one by one, picked or dropped, with progress.
- **FR-009**: A person MUST be able to make any secondary photo the main one.
- **FR-010**: A person MUST be able to remove a photo after a warning; removing the main photo MUST promote the earliest
  added remaining one.
- **FR-011**: A removed photo, or the photos of a deleted possession, MUST be released like any other detached file.
- **FR-012**: Clicking the large photo MUST open it full screen in a modal dialog with next, previous (buttons, arrows)
  and close (button, Escape, a click outside), returning focus to the photo opened.
- **FR-013**: Every photo MUST carry a text alternative naming the possession and its position.
- **FR-014**: Adding, removing and changing the main photo MUST be written to the account log.
- **FR-015**: Adding photos MUST sit behind the `file-upload` flag, as every other upload does.
- **FR-016**: The JSON API MUST list, add, promote and remove photos and serve them, with the web's limits and refusals;
  the possession's representation, which MCP reads, MUST include its photos.
- **FR-017**: The page and the help centre MUST say that photos are made smaller and lose their location data.

## Success Criteria *(mandatory)*

- **SC-001**: A 12 megapixel phone photo of 3 to 6 MB is kept at under 600 KB.
- **SC-002**: A possession holding ten photos uses under 6 MB of the account's storage.
- **SC-003**: The page loads the main photo and nine previews, never a secondary photo at full size until it is opened.
- **SC-004**: Every action of the full screen view can be done with the keyboard alone.
- **SC-005**: No photo kept carries the location where it was taken.

## Assumptions

- Possession photos are always scaled, unlike image field photos, which an instance keeps as uploaded unless its
  administrator sets a longest side: the request puts size first. 2,048 pixels is fixed, not a setting.
- Secondary photos follow the order they were added; reordering, captions and the main photo in the listing are out of
  scope.
- Removing a photo does not go through the trash, as deleting a possession does not. HEIC is refused.
- The placeholder saying photos come later, on the possession's page and its form, is replaced; photos are managed from
  the page only.

# Research: Contact list filters in dropdowns

## R1. Which dropdown

- **Decision**: reuse `x-actions-menu` with `x-actions-menu.item :checked`, as the trash screen of a vault does for its **Show** menu.
- **Rationale**: it already carries the accessibility contract (`aria-haspopup`, `aria-expanded`, `menuitemradio`, Escape returning focus, closing on `ajax:before`). `.claude/rules/components.md` forbids a second copy of that contract.
- **Rejected**: `x-dropdown`, which submits a form and saves a preference; a new `x-filter-menu` component, which would duplicate the contract.

## R2. Keeping a menu on screen on a phone

- **Decision**: a `filter` width on `x-actions-menu` that anchors the panel with `x-anchor.bottom-start.offset.6`, caps its width at the viewport less 2 rem, and scrolls inside past `min(24rem, 60vh)`.
- **Rationale**: the anchor plugin is installed and applies `flip()` and `shift({ padding: 5 })`, so the third or fourth dropdown on a 320 px screen opens shifted inside the screen instead of past its edge. The vault switcher and the searchable list already anchor this way.
- **Rejected**: making the menu span the row on phones, which needs a static wrapper and breaks the component's `relative` root; a bottom sheet, which is a new pattern for one screen.

## R3. Applying a choice

- **Decision**: every entry is a link, reloaded into `#contacts` with `x-target.push`, as the chips are today.
- **Rationale**: the address keeps every choice (spec FR-013) with no JavaScript of its own. Toggling a category or a group is a link whose URL holds the toggled list.
- **Rejected**: a checkbox form with **Show these people**, which is the second step the request removes.

## R4. What a group filter means

- **Decision**: current members only (`left_on` null), of groups not deleted, memberships not deleted; several groups list members of any.
- **Rationale**: spec assumptions; `Group::currentMembers()` already defines a current member this way.
- **Rejected**: every member ever, which would list people who left a team years ago.

## R5. How a group travels

- **Decision**: by `uuid`, as `groups[]`.
- **Rationale**: the API names a group by its uuid everywhere (`GroupResource::id`). The slug changes with the name, so a shared link would break on a rename.
- **Rejected**: numeric id, which the API never exposes for a group; slug.

## R6. The groups flag

- **Decision**: with `groups` off, no dropdown, and the parameter is dropped on the screen and the API without a refusal.
- **Rationale**: `.claude/rules/flags.md`: a capability that is off does not exist. `VaultReminderController` drops group reminders the same way rather than refusing.
- **Rejected**: a 422, which would tell an API client about a capability that does not exist for it.

## R7. Counts

- **Decision**: **Show** and **Category** keep the counts they show today; **Group** counts current members within the grouping, in one grouped query; **Status** shows none.
- **Rationale**: the spec's assumption for Status; groups mirror categories, whose counts follow the grouping.

## R8. Wording

- **Decision**: new phrases **Living and deceased**, **Any category**, **Any group**, `:count category|:count categories`, `:count group|:count groups`. **Show**, **Status**, **Category**, **Group** and **Clear** exist. **Show these people** falls out.
- **Rationale**: `.claude/rules/code-style.md` counted phrase rules: the label for several only appears from two, but the phrase still carries `:count` in every segment.

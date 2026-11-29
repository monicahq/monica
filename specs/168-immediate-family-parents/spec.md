# Feature Specification: Parents in the immediate family

**Feature Branch**: `2026-11-29-immediate-family-parents`

**Created**: 2026-11-29

**Status**: Draft

**Input**: User description: "check issue https://github.com/monicahq/monica/issues/8069 and verify it's a legitimate issue. then if so, suggest a fix."

## Verdict on the issue

The issue is legitimate, with a narrower cause than its title says.

- A father is given a child who is only a name (a partial contact). The relationship is stored correctly and the father's overview lists the child.
- Opened on the child, the Relationships tab lists the father as *Parent* and the family tree shows him. The Overview tab, however, draws the *Immediate family* block as if the child had nobody: an empty diagram with a dashed *+ Parent* slot.
- The block selects children and current partners only. Spec 030 states "the block looks one way only", and its SC-007 says no parent ever appears. A contact whose only relationship is a parent therefore reads as having no family.
- The "relationship already exists" refusal is correct. It is the consequence of the display: the *+ Parent* slot invites the reader to record a parent who is already recorded.
- Partial status is not the cause. A full contact with only a parent shows the same empty block. Commit `951d78a62` added the *+ Parent* link to the empty diagram and left this unchanged.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - See a parent on the overview (Priority: P1)

Somebody opens a contact who has a recorded parent and sees that parent in the *Immediate family* block, without opening another tab.

**Why this priority**: Today the block states, by what it shows, that the contact has no parent when one is recorded. That is false, and it leads to the duplicate refusal reported in the issue.

**Independent Test**: Record a parent for a contact with no children and no partner, open the contact's overview, and confirm the parent is named in the block and the block does not offer to add one.

**Acceptance Scenarios**:

1. **Given** a contact whose only relationship is a parent, **When** the overview opens, **Then** the block is not the empty diagram, and it names the parent.
2. **Given** a contact with a parent, children and a current partner, **When** the overview opens, **Then** *Parents*, *Children* and *Current partner* are shown, each with its own count.
3. **Given** a parent who is only a name (a partial contact), **When** the overview opens, **Then** the parent is named, marked as name only, and offered no link, as children are.
4. **Given** a contact with two recorded parents, **Then** both are named once each and the list says there are two.

---

### User Story 2 - Offer to add a parent only when none is recorded (Priority: P2)

The way to add a parent is not offered as if nobody were recorded.

**Why this priority**: It removes the path to the duplicate refusal, and is the smaller part of the fix.

**Independent Test**: Open a contact with no relationships and confirm the empty diagram still offers *+ Parent*. Open a contact with a parent and confirm the block lists the parent and the block's *Add* control opens the relationship form.

**Acceptance Scenarios**:

1. **Given** a contact with no children, no partner and no parent, **Then** the empty diagram is shown exactly as today.
2. **Given** a contact with a parent, **Then** the block offers the same *Add* control it offers when it holds anybody, through the form that already exists.

---

### Edge Cases

- A parent reached through a link recorded as ended is still listed, as an ended link with a child is today. Ending contact with a parent does not undo parentage.
- A person who is both parent and partner of the contact appears once in each list they qualify for, and counts once in each.
- A deleted relationship, or one in another vault or account, never lists anybody.
- A parent link written with a type the account has switched off, or renamed, still lists the parent. Membership follows the protected parentage behaviour, never a type's name.
- Grandparents, siblings and a partner's children are not listed.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The block MUST list the contact's parents: the people a parentage relationship reaches with the contact on the child side, by the same rules the family tree already uses for parents (account and vault scoped, deleted excluded, partial and archived kept, each person once).
- **FR-002**: When the block holds anybody, it MUST present three named lists in a fixed order, **Parents**, **Children**, **Current partner**, each with its own distinct count. An empty list MUST say what is written down, in the manner of *No parents recorded*.
- **FR-003**: The empty diagram MUST appear only when the contact has no parent, no child and no current partner.
- **FR-004**: A parent MUST be shown as a child is: named, linked to their own record unless they are only a name, with age when a birthday with a known year is recorded.
- **FR-005**: The block MUST NOT list siblings, grandparents, a partner's children or a person linked through a user-invented type.
- **FR-006**: The block MUST be drawn at a query count that does not grow with the number of people listed.
- **FR-007**: Every new string MUST be translatable in every configured locale, and every phrase carrying a number MUST follow the counted-phrase rules.
- **FR-008**: The block MUST stay operable by keyboard and screen reader and carry no meaning in colour alone.

### Key Entities

- **Contact**: the person on screen, with zero or more parents.
- **Relationship** and **RelationshipType**: read as they stand. No new entity and no stored data changes, so no migration and no data repair.

## Success Criteria *(mandatory)*

### Measurable Outcomes

- **SC-001**: A recorded parent is visible on the overview without opening or clicking anything.
- **SC-002**: The block never shows the empty diagram for a contact that has a recorded parent, child or current partner.
- **SC-003**: With the parent visible, the reporter's steps no longer lead a reader to record a second parent.
- **SC-004**: A contact with 10,000 relationships opens as fast as one with none.
- **SC-005**: Every new string exists in every configured locale after the change.

## Assumptions

- The fix lists parents, instead of only making the empty diagram aware of them. It is one more list in a block that already carries two, and it reads with the same selection rules as the family tree's parents.
- Spec 030 is amended: its rule "the block looks one way only" (acceptance scenario 3 of its first story) and its SC-007 as far as parents are concerned. Its rules on siblings, partner's children and invented types stand.
- The reporter's wording "limited contact" means a partial contact. The fix does not depend on that status.
- The error shown when a second parent is recorded stays as it is.
- Mobile layout follows the existing lists in the block.

---
description: "Task list for parents in the immediate family"
---

# Tasks: Parents in the immediate family

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md)

**Tests**: required, written to `.claude/rules/testing.md`. No `data-model.md`: no entity or field changes.

**Format**: `[ID] [P?] [Story?] Description with file path`. `[P]` means a different file with nothing incomplete in front of it.

## Phase 1: Setup

- [X] T001 Confirm `Contact::scopeParentsOf` in `app/Models/Contact.php` and its test in `tests/Unit/Models/ContactTest.php` need no change

## Phase 2: Foundational

None. Both stories change the same view model and partial, so they run in order.

## Phase 3: User Story 1 - See a parent on the overview (P1) 🎯 MVP

**Goal**: a recorded parent is named in the block, and a contact with only a parent no longer draws as empty.
**Independent test**: record a parent for a contact with no children and no partner, open the overview, confirm the parent is named.

- [X] T002 [US1] Add `parents()`, `parentCount()` and a private `parentContacts()` calling `Contact::query()->parentsOf()` in `app/ViewModels/Vaults/ImmediateFamilyBlock.php`
- [X] T003 [US1] Include the parent ids in `ages()`, and make `holdsNothing()` false when a parent exists, in `app/ViewModels/Vaults/ImmediateFamilyBlock.php`
- [X] T004 [US1] Add `noParentsLine()` returning `__('No parents recorded')` in `app/ViewModels/Vaults/ImmediateFamilyBlock.php`
- [X] T005 [US1] Put Parents first in `$lists` in `resources/views/app/vaults/contacts/_immediate-family.blade.php`
- [X] T006 [P] [US1] Test in `tests/Unit/ViewModels/Vaults/ImmediateFamilyBlockTest.php`: parent listed and counted, two parents ordered by name, name only parent without link, ended link still listed, grandparent and sibling absent
- [X] T007 [P] [US1] Extend the query count test for twenty people to include parents, in `tests/Unit/ViewModels/Vaults/ImmediateFamilyBlockTest.php`
- [X] T008 [P] [US1] Screen test: a contact with only a parent shows the parent's name and not the *Add a parent* diagram link, in `tests/Feature/Views/Vaults/ImmediateFamilyTest.php`

**Checkpoint**: the issue's steps show the father on the child's overview.

## Phase 4: User Story 2 - Offer to add a parent only when none is recorded (P2)

**Goal**: the empty diagram and its *+ Parent* slot appear only when nobody close is recorded.
**Independent test**: a contact with no relationships still shows the diagram. A contact with a parent shows the *Add* control.

- [X] T009 [US2] Test in `tests/Unit/ViewModels/Vaults/ImmediateFamilyBlockTest.php` that `holdsNothing()` stays true with no parent, child or partner, and that the existing opens-the-form test still passes unchanged
- [X] T010 [US2] Test in `tests/Feature/Views/Vaults/ImmediateFamilyTest.php` that a contact with nobody recorded still shows the *Add a parent* link and a contact with a parent shows the block's *Add* control to the relationship form

## Phase 5: Polish

- [X] T011 Run `php artisan monica:localize` for `No parents recorded` and follow the translations skill, in `lang/*.json`
- [X] T012 Write the changelog entry, type fix, area Contacts, with the changelog skill, in `changelog/`
- [X] T013 Amend `specs/030-immediate-family-widget/spec.md`: replace story 1 scenario 3 and SC-007 so parents are listed and siblings, a partner's children and invented types stay out
- [X] T014 Run `vendor/bin/pint --dirty --format agent`, PHPStan, and the narrow tests `ImmediateFamilyBlockTest` and `ImmediateFamilyTest`
- [X] T015 Run the `definition-of-done` skill before the commit

## Dependencies

T002 to T004 before T005. T005 before T008 and T010. T006 and T007 follow T003. T011 follows T004 and T005. T014 and T015 last.

## Implementation strategy

Phase 3 alone fixes the issue. Phase 4 adds the proof that the empty diagram is unchanged where it still applies. Phase 5 follows once both are green.

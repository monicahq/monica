# Implementation Plan: Parents in the immediate family

**Branch**: `2026-11-29-immediate-family-parents` | **Date**: 2026-11-29 | **Spec**: [spec.md](spec.md)

## Summary

The block reads children and current partners and ignores parents, so a contact whose only relationship is a parent draws as empty. Add a third list, Parents, fed by the `parentsOf` scope the family tree already uses. No table, no column, no migration. Decisions are in [research.md](research.md).

## Technical Context

| | |
|---|---|
| Language | PHP 8.4, Laravel 12 |
| Frontend | Blade, Tailwind 4, no JavaScript |
| Storage | `relationships`, `relationship_types`, `contacts`, unchanged |
| Testing | PHPUnit, `RefreshDatabase`, the `parentage()` factory state |
| Scope | One view model, one partial, one phrase, three test files, one changelog entry |
| Performance | One more query for the parents. Ages stay one query for everybody listed. |

No unknowns remain.

## Constitution Check

| Principle | Verdict |
|---|---|
| I. Actions hold the business logic | Pass. Nothing is written. The selection stays in a `Contact` scope. |
| II. Simplicity over abstraction | Pass. The list repeats the two that exist and stays in the loop already in the partial. |
| III. Tested before merged | Pass. See Testing. |
| V. Localized and safe | Pass. One new phrase, `monica:localize` before done. |
| VI. Nothing changes underfoot | Pass. Read only. |
| VIII. Nothing disappears silently | Pass. This plan removes the case where a recorded parent disappears. |
| IX. Accessible to everybody | Pass. Same list markup, same headings, same row. |
| X. Everything goes through the API | Pass, no new interface. The block is a view, and relationships are already readable through the API. |
| XI. The written record is short | Pass. `data-model.md`, `contracts/` and `quickstart.md` are omitted: no entity, no interface, and the quickstart is Testing below. |

## Project Structure

```text
app/ViewModels/Vaults/ImmediateFamilyBlock.php        # + parents(), parentCount(), noParentsLine(); holdsNothing() counts parents
resources/views/app/vaults/contacts/_immediate-family.blade.php   # + Parents as the first entry of $lists
lang/*.json                                           # + "No parents recorded"
changelog/<date>-<id>-immediate-family-parents.md     # via the changelog skill

tests/Unit/ViewModels/Vaults/ImmediateFamilyBlockTest.php   # parents, name only, count, empty state
tests/Feature/Views/Vaults/ImmediateFamilyTest.php          # one screen test: parent only is not the empty diagram
```

**Structure Decision**: the existing layout, no new file under `app`. `Contact::scopeParentsOf` already exists and has its own test, so nothing is added there.

## Approach

1. In `ImmediateFamilyBlock`, add `parents()` and `parentCount()` beside the children methods, with a private `parentContacts()` that calls `Contact::query()->parentsOf()` the way `childContacts()` does. Rows go through the existing `rows()`, so name only, no link and age follow for free.
2. Include the parent ids in `ages()`, so the age of a parent costs no extra query.
3. `holdsNothing()` returns true only when parents, children and partners are all empty. This is the fix for the issue.
4. Add `noParentsLine()` returning `__('No parents recorded')`.
5. In the partial, put Parents first in `$lists`. The empty diagram branch is untouched. Its `addParentUrl()` stays, because it is still the right control when nobody is recorded.
6. Add the phrase to every `lang/*.json` with `php artisan monica:localize`, following the translations skill.
7. Write the changelog entry. Type `fix`, area Contacts.
8. Amend spec 030 where it said parents never appear: its first story, scenario 3, and SC-007. Replace the sentence, do not annotate it.

## Testing

Each rule once, in the layer that owns it ([testing rules](../../.claude/rules/testing.md)).

| Layer | Proves |
|---|---|
| View model | A parent is listed and counted. A name only parent has no link and a note. Two parents come back once each, ordered by name. A contact with only a parent no longer holds nothing. An ended link still lists. A grandparent and a sibling do not. The query count for twenty people matches the count for one (extend the existing test). |
| Screen | One test: a contact with only a parent shows the parent's name and not the *Add a parent* diagram link. |

The scope's account, vault and deletion rules are the scope's test and are not repeated. No controller, action or API test: nothing there changes.

To check by hand, follow the issue's steps and open the child's overview. The father appears under Parents.

## Complexity Tracking

None.

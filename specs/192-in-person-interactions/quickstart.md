# Quickstart: In-person interactions

Validation guide. Details live in the [spec](spec.md), [data model](data-model.md) and [contract](contracts/api.md).

## Automated

```bash
php artisan test --compact --filter='LifeEvent|LastSeen|InPerson|LastInTouch|ContactViewModel|WriteAccount|RollBackAccountImport|MergeContacts|UndoContactMerge|RestoreContact|SharedContact|ContactController|KeepInTouch'
php artisan monica:localize --check
vendor/bin/pint --test && vendor/bin/phpstan analyse --memory-limit=2G
```

Tests to expect, each at the layer that owns the rule:

| Layer | Proves |
| --- | --- |
| Action (`RecountsLifeEvents` through create, update, destroy, restore, merge) | Qualification (FR-006), range per precision (FR-007 to FR-009), tie order (FR-010), Story 2 scenarios 2 to 4 |
| Action (create, update) | Omitted, null, false, ineligible (FR-004, FR-005, FR-015) |
| Job | Freeze the clock for a 4 to 7 May trip. Check both bounds on 6 May and after skipping 7 and 8 May. Cover month, year and decade rollovers, failed batches, missing marker and replay. |
| Migration | Supplied types filled by `key`; a custom type named Visit stays null; events untouched |
| Export and import | Round trip true, false and null, a conflicting destination default, a completed trip and a month. Check the result immediately. Older exports and Monica 4 synthetic events stay unspecified. |
| API and MCP | Run the write matrix for types, vault and group events, checking 422s, omission, null, false and unfiltered compatibility. With one item per page verify totals and links exclude other vaults and accounts. Check public shares separately. |
| View model and view | Last seen line, link, empty and undated wording; the control appears only when eligible |

## Manual, in the browser

Use a disposable local database, run `php artisan migrate --seed` and build the assets. Sign in and use a fresh contact and a group containing Me and another contact.

1. Settings, Life event types, Meal: section reads **Interaction**, answer is **Yes, in person**. Open a custom type: **It depends on the event**.
2. On a contact, record a Meal on 4 May and a Call on 8 May. The facts list shows Last in touch from the call and Last seen from the meal, linking to it.
3. Change the meal to No: **No recorded meeting**, no link. Record the event without the user: no question appears.
4. Import a prepared account export with an eligible in-person event of month precision in April of last year. Open that contact immediately: Last seen reads the month, not a day. Use the automated import fixture for this case, not the day-only form.
5. Tab through the control with the keyboard, toggle the "you were there" switch and listen for the announcement of the question appearing and leaving.
6. Repeat from the dashboard and the group composer. Toggle Me and the last other participant, switch types after clearing the choice and trigger a validation error. Check the answer survives and hidden inputs are omitted.
7. Repeat in a right-to-left locale (`ar_SA`) and at 200% zoom and 320 px width. Check the extra-action count and run the five-reader check in SC-002 separately.

Capture a screenshot of the type form, the life event panel and the contact facts list.

## API

```bash
curl -H "Authorization: Bearer $TOKEN" "$APP/api/v1/vaults/$VAULT/life-events?in_person=unspecified"
```

Expect only events with `is_in_person: null`, and totals that match.

# Quickstart: Contact list filters in dropdowns

## Automated

```bash
php artisan test --compact tests/Unit/Models/ContactTest.php tests/Unit/ViewModels/Vaults/ContactsViewModelTest.php tests/Feature/Controllers/App/Vaults/ContactControllerTest.php tests/Feature/Controllers/Api/ContactControllerTest.php tests/Feature/Views/Components/ActionsMenuTest.php
php artisan monica:localize --check
composer test:parallel
```

## By hand

Prerequisites: a vault with a favourite, a partial contact, a deceased contact, two categories held, and two groups (one person in both, one who left a group).

1. Open the People screen at 1280 px. One row shows **Everybody**, **Living and deceased**, **Any category**, **Any group**, then **Customise view** and the search. No **Statistics** button in the header.
2. Pick **Favourites**, then **Deceased**: the list follows, the triggers read the choices, **Clear** appears, the address holds both.
3. Pick both categories: the trigger reads **2 categories**. Pick one again: it reads the other's name.
4. Pick a group: its current members only; the person who left is absent. Pick the second: **2 groups**, the person in both listed once.
5. **Clear**: the four triggers return to their defaults; the search stays.
6. At 320, 375 and 430 px: no sideways scroll; open the last dropdown, its menu stays inside the screen; with twenty groups the menu scrolls inside.
7. Keyboard only: Tab to a trigger, Enter opens, Tab reaches the entries, Enter picks, Escape closes and focus returns to the trigger.
8. Switch the `groups` flag off for the account: the **Group** dropdown is gone; `groups[]` in the address is ignored.
9. API: `GET /api/v1/vaults/{vault}/contacts?groups[]=<uuid>` lists the members; a uuid of another vault answers 422.

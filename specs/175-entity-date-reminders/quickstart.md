# Quickstart: check reminders on entity dates

## Tests

```bash
php artisan test --compact tests/Unit/Actions/CreateEntityTest.php tests/Unit/Actions/UpdateEntityTest.php tests/Unit/ViewModels/Vaults tests/Feature/Controllers/App/Vaults/EntityControllerTest.php tests/Feature/Controllers/Api/EntityControllerTest.php tests/Feature/Controllers/Api/VaultReminderControllerTest.php tests/Unit/Actions/NotifyReminderOccurrenceTest.php
```

## By hand

1. In a vault, open Animals, create Mose Junior with a date of birth. The date shows "Remind me about this date".
2. Tick it, keep "Every year", save. Reopen the form: the box is ticked with the same settings.
3. Open Mose Junior's page: the date carries the reminder mark.
4. Open the vault's reminders: the row says Mose Junior and the name opens his page.
5. Untick the box: the warning appears before saving. Save: the reminder is gone, the date stays.
6. Repeat 1 and 2 on a type other than Animals, with a specific date.
7. Through the API, update the record's name only (see [contracts/api.md](contracts/api.md)): the reminder is still there.

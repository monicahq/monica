# Quickstart: Verify the currency picker

## Automated checks after implementation

```sh
php artisan test tests/Unit/Helpers/CurrencyCodesTest.php tests/Feature/Views/Components/CurrencyPickerTest.php tests/Feature/Controllers/Api/CurrencyControllerTest.php
```

- The helper test covers a supplied currency, one added later, and a code without a separate name. The component test covers visible option text, accessible selection and the submitted value. The existing API test still expects the translated name with its code in parentheses.
- Run the full suite for the shared component, plus `php artisan monica:localize --check`, Pint and PHPStan before delivery.

## Browser checks after implementation

1. Prepare a local instance with `composer install`, `bun run build` and `php artisan migrate`. Sign in to a test account and leave only CAD, IDR and XOF active in its Currencies list, in that order.
2. Open the six forms named in [SC-001](spec.md#measurable-outcomes). Inspect the open list and closed trigger, then select and save one IDR amount and reopen it. Check the code and the original option order.
3. In French and Arabic, use the keyboard and a screen reader to open the picker, move between options, select one and dismiss with Escape. Check that the announced option matches the visible label and selected state and that focus returns to the trigger.
4. Check desktop, tablet and phone widths, 200% zoom and reduced motion. Capture and inspect representative open and closed states; record a short pointer interaction with the list.
5. Disable the currency on an existing insurance record and edit it. It remains available for that record and absent from a new one. Disable all currencies and check that a new form still points to the Currencies list.

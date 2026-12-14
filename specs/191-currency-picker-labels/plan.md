# Implementation Plan: Clear labels in the currency picker

**Branch**: `2026-12-14-currency-picker-labels` | **Date**: 2026-12-14 | **Spec**: [spec.md](spec.md)

## Summary

Change the option data and the shared Possessions picker in place. Keep the account currency rules and the public API label unchanged. See [research](research.md) for the name source and [picker contract](contracts/picker.md) for the component interface.

## Technical Context

| Area | Context |
| --- | --- |
| Stack | PHP 8.4 or newer, Laravel 13, Blade, Tailwind and Alpine.js |
| Dependencies | Existing PHP `intl` currency names and ISO currency list; no additions |
| Storage | No schema, model or data changes |
| Scope | One web component shared by six Possessions forms |
| Performance | Reuse the existing locale cache; no new database queries or network requests |
| Verification | Existing PHPUnit suites and the browser checks in [quickstart.md](quickstart.md) |

## Constitution Check

| Principle | Result |
| --- | --- |
| I, II, IV | Pass. Presentation stays in the helper and component; no new actions or abstractions. |
| III, IX | Pass at design. The quickstart lists the test, browser and accessibility gates required before delivery. |
| V | Pass. Use the current locale, keep code direction stable in RTL and reuse existing copy. |
| VI, VII, VIII | Pass. Stored values, concepts, availability and order are unchanged. |
| X | Pass. No capability or transport change; the existing currency endpoint stays covered by its feature test. |
| XI | Pass. No data model document because no entity or state transition changes. |

Rechecked after design: no exceptions or unresolved decisions.

## Project Structure

1. Update `app/Helpers/CurrencyCodes.php::pickerOptions()` to supply the component's new option shape; leave `label()`, `offeredTo()` and `takeOffered()` unchanged.
2. Update the option shape annotations in the six Possessions view models. Remove `CurrencyEnum::flag()` once its last caller and test reference are gone; retain the enum and translated labels used by the value list.
3. Update `resources/views/components/currency-picker.blade.php` in place. Let the open list accommodate wrapping names within the viewport, including on narrow screens and in RTL. Keep the closed control at its current width.
4. Update `CurrencyCodesTest` and `CurrencyPickerTest` at their existing ownership boundaries. Check other tests for old option shape assumptions. Record the user facing change in the changelog and `docs/FEATURES.md`.

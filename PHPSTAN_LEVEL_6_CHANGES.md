# Raising PHPStan from level 5 to level 6

Branch: `2026-12-01-phpstan-level-6`

## In one sentence

The application behaves exactly as before. The code now says what every list contains, so the checking tool can find more mistakes.

## What PHPStan is

PHPStan reads the code without running it and looks for mistakes, such as calling a method that does not exist or passing text where a number is expected. It has a strictness scale from 0 to 10. This project was set to 5. This branch sets it to 6.

## What level 6 asks for

Level 6 wants to know what is inside every array. Before, a parameter could say only "an array":

```php
private readonly ?array $options = null,
```

PHPStan cannot tell what that array holds, so it cannot check how the code uses it. This branch adds a line that states it:

```php
/** @param  array<string, mixed>|null  $options */
private readonly ?array $options = null,
```

Read it as "an array whose keys are text and whose values can be anything, or null". PHP ignores this line when the application runs. Only PHPStan reads it.

## The four kinds of change

| Kind | Where | Effect on the application |
| --- | --- | --- |
| A docblock that states what an array holds | About 25 parameters in 13 files | None |
| `collect(...)` given its value through `Arr::array()` or `Arr::wrap()` | 5 lines in 5 files | None for valid input. `Arr::array()` now stops with a clear error if the value is not an array, where `collect()` would have wrapped it silently |
| A native `: void` return type | `CardDavPlugin::validateVCard()` | None. The method already returned nothing |
| `level: 5` changed to `level: 6` | `phpstan.neon` | PHPStan is stricter for every future change |

## File by file

| File | What changed |
| --- | --- |
| `app/Actions/CreateContact.php` | `$nameRepresentations` is a list of rows, each row keyed by text |
| `app/Actions/UpdateContactNameRepresentations.php` | The same for `$nameRepresentations` |
| `app/Actions/CreateField.php` | `$options` and `$validation` are keyed by text. `$defaultValue` uses the same type as the `Field` model |
| `app/Actions/UpdateField.php` | The same three parameters |
| `app/Actions/MergeContacts.php` | Each method names only the parts of the merge preview it reads (`fingerprint`, `conflicts`, `collisions`). `$decisions` maps text to text |
| `app/Http/Dav/AddressBookBackend.php` | `$properties` and `$uris` typed |
| `app/Http/Dav/CalendarBackend.php` | `$properties`, `$uris` and `$filters` typed |
| `app/Http/Dav/PrincipalBackend.php` | `$searchProperties` and `$members` typed |
| `app/Http/Dav/CardDavPlugin.php` | `validateVCard()` declares `: void` |
| `app/Helpers/MaterializedDatabaseEngine.php` | The Scout `Builder` names the models it searches: `Contact`, `Entity`, `LifeEvent` |
| `app/ViewModels/Auth/OAuthAuthorizationViewModel.php` | `$scopes` is a list of Passport `Scope` objects |
| `app/Http/Controllers/App/Vaults/ContactCategoryController.php` | `collect(Arr::array($validated, 'contacts'))` |
| `app/Http/Controllers/App/Vaults/ContactGroupController.php` | `collect(Arr::wrap($validated['groups'] ?? []))`, so a missing or empty value still gives an empty list |
| `app/Providers/AppServiceProvider.php` | `collect(Arr::array($parameters, 'scopes'))` |
| `app/ViewModels/Settings/Account/Templates/ImportFileViewModel.php` | `collect(Arr::array($this->checked, 'template.pages'))`, reading the nested key with dot notation |
| `app/ViewModels/Vaults/RecordStatisticsViewModel.php` | `collect(Arr::array($this->statistics(), 'templates'))` |
| `phpstan.neon` | `level: 6` |

## Why it is worth doing

1. PHPStan found 33 places at level 6 where it could not check the code. All 33 are fixed.
2. From now on, a change that adds an untyped array fails PHPStan before it is merged, so the gaps do not come back.
3. It is a small, safe change: nothing a person using Monica sees or does is different.

## How it was checked

| Check | Result |
| --- | --- |
| `vendor/bin/phpstan analyse --no-progress` | 0 errors at level 6 |
| `vendor/bin/pint --dirty --format agent` | Passed |
| The 29 test files that cover the changed classes | 541 passed, 4 failed. The 4 also fail on `main` |
| The whole suite on this branch and on `main` | The same 542 tests fail on both, so this change causes none of them |

The 542 failures come from this computer, not from the code. 497 need the built frontend files (`public/build/manifest.json`), which require `bun install` and `bun run build`. 45 need an OpenSSL configuration that this Windows PHP cannot find.

## How to see the changes yourself

```powershell
git diff main
```

```powershell
vendor/bin/phpstan analyse --no-progress
```

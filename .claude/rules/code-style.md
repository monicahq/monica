# Code Style

Write things the way Laravel documents them; justify any deviation. The structure of the application is in the skills (`actions`, `controllers`, `models`, `view-models`, `views`, `routes`, `migrations`, `middlewares`), policies in [policies.md](policies.md), tests in [testing.md](testing.md). Precedence is in `CLAUDE.md`.

## PHP

- One class, interface, trait or enum per file, tests included.
- PSR-12. No `final`, except test classes. `?string` over `string|null`. Every property, parameter and return typed, `void` included, rather than a `@var`.
- PascalCase classes and enum cases, camelCase methods, variables and internal string keys.
- String interpolation over concatenation.
- Constructor promotion when every property can be promoted, one parameter per line with a trailing comma.
- One `use` statement per trait.
- `#[Override]` on every overriding method, `#[Fillable]` for mass assignable fields, `#[RouteKey]` for the route key.
- Curly braces always. Unhappy path first with early returns, no `else`, separate `if`s over compound conditions. A long ternary puts each part on its own line.
- Blank lines between statements; short equivalent statements may be grouped. No empty line just inside braces.
- An exception thrown from a `catch` carries the one it replaces: `throw new CannotRestoreFromTheTrash($e->getMessage(), previous: $e);`.

## Dates and time zones

The database stores instants in UTC. A person reads them, and lives their day, in `$user->timezone`.

- An instant shown to somebody (`created_at`, `published_at`, `expires_at`, `deleted_at`) is moved first: `$version->published_at?->setTimezone($this->user->timezone)->isoFormat('LL')`. In UTC the day printed is wrong for part of every day.
- Today is `CarbonImmutable::now($user->timezone)`, then `->toDateString()` or `->startOfDay()`. Never `today()`, `CarbonImmutable::today()` or `now()->startOfDay()` where the answer depends on who asks. A job or a command with no reader takes the time zone of the record's owner.
- A calendar date (a column cast to `date`: a birthday, `joined_on`, `starts_on`) has no time zone and is never moved. Two of them, or one and today, are compared as strings: `$startsOn->toDateString() < CarbonImmutable::now($timezone)->toDateString()`. `isBefore()` compares instants and gets the boundary day wrong.
- "Days ago" and "days left" are counted between two `startOfDay()` taken in the reader's time zone (`VaultTrashViewModel::ago()`).

## Docblocks

Only when they carry a type static analysis reads, or a description adds context to a fully typed method. Always keep the generic on relationships, accessors and factory traits (`@return BelongsTo<Vault, $this>`, `@return Attribute<string, never>`, `@use HasFactory<ContactFactory>`). Imported class names, one line when possible, the most common type first, key and value types on iterables, `{}` shapes for fixed keys, complete sentences. Document one parameter and you document them all.

## Comments

None by default: a name and a signature say what the code does. A comment only explains a non-obvious why, never the what; prefer a better name or a named function. Single line `// text`; multi-line `/*` then ` *`. Six exceptions, and nothing else:

1. **Typed docblocks** (`@param`, `@return`, `@var`, `@template`, `@throws`, `@mixin`, `@use`): tags only, no prose, one line when a single tag is left.
2. **`app/Models`**: docblocks in full, they are the model's documentation.
3. **`app/Actions`**: one class docblock of a sentence or two; none on private methods.
4. **`app/Jobs`**: the same, adding why it is queued or what its cadence guarantees when not obvious.
5. **Blade**: every template opens with one `{{-- --}}` line under 110 characters saying what the view is, then the licence notice, then the `@var` block (one per prop for a component, the view model for a screen). Nothing else.
6. **The licence notice**, in every file Monica writes, tests included:

```blade
{{-- Where somebody lands after signing in: the compartments their account is divided into. --}}
{{--
  SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
  SPDX-License-Identifier: AGPL-3.0-or-later
--}}
{{-- @var \App\ViewModels\Vaults\VaultsViewModel $viewModel --}}
```

**Every time you modify a file carrying the Monica notice, set the end year of that notice to the current calendar year, in the same edit**, whatever older year it shows: `2016-<any past year>` becomes `2016-<current year>`. A new file gets the current year too, even where an example or a neighbouring file shows an older one. When the `header` of `pint.json` shows a past year, update it first: Pint and `composer licence:year` read the year there. Change only the Monica line, never another holder's, and never touch a file only to change its year. `composer licence:year` corrects the uncommitted files you missed.

Pint writes the notice into PHP files after `declare(strict_types=1);`. Views published from Laravel under `resources/views/vendor` add Taylor Otwell as holder and declare `MIT AND AGPL-3.0-or-later`. Markdown carries it as an `<!-- -->` block on its first lines or after its front matter. Declared in `REUSE.toml` instead, carrying no notice: files that cannot hold a comment or that a tool rewrites, `.claude/`, `.github/`, `.specify/`, `specs/`, root files, `changelog/` and `docs/portal/`. `reuse lint` fails on a file without one.

Tests get no comment besides the notice.

## Tests

A test file holds its class only. Every helper class (stub, fake, stand-in notification) lives in its own file under `tests/Fixtures`, in a namespace mirroring the application (`Tests\Fixtures\Notifications\SomethingHappened`). Arrange, act, assert.

## Configuration and commands

- Config files kebab-case, keys snake_case. `env()` only inside config files. Service credentials in `config/services.php`.
- Command names kebab-case. Print a line before each item processed, a count at the end, and a confirmation on success.

## Routes and controllers

- URLs kebab-case, API resources plural; nest only for needed context. Route names and parameters camelCase. No leading `/` except the root. No query strings without a good reason.
- Controller array notation `[HomeController::class, 'index']`, HTTP verb first.
- Controllers named after the singular resource (`ContactController`) or, when not resourceful, the action. Only `index`, `new`, `create`, `show`, `edit`, `update`, `destroy`; anything else gets its own controller.

## Views, migrations, validation

- View files kebab-case, Blade indented with two spaces, no space after control keywords.
- Migrations: `up()` only, never `down()`; foreign keys per the `migrations` skill.
- Validation rules as arrays, never pipe strings. Custom rules snake_case.

## Translations

`__()` in Blade, never `@lang`.

### Phrases that show a number

`php artisan monica:localize --check` enforces all of these except the comparison with one.

- A phrase with `:count` goes through `trans_choice()` (which supplies `count`), never `__()` or `trans()`: `trans_choice(':count value written in :label|:count values written in :label', $count, ['label' => $label])`.
- Every segment interpolates `:count`, never a digit: French groups zero with the singular, so `1 personne|:count personnes` shows "1 personne" at zero.
- A wording that never changes with the number says so with `[0,*]` and still uses `trans_choice()`: `trans_choice('[0,*]Show :count more', $count)`. Check first: `1 lines` reads wrong, and English invariance proves nothing for other languages.
- `{1}` pins a wording to exactly one, without `:count`, where the copy spells the number as a word: `trans_choice('{1}Opened once|Opened :count times', $count)`. At zero the plural rules can land on it, so the method building the phrase returns early on zero, never the screen. Never a pinned wording in Blade.
- A wording with a condition, or several wordings, always go through `trans_choice()`: `__()` prints the condition or every wording with its pipes.
- Never pick a wording by comparing a count with one (`$count === 1 ? ... : ...`). Comparing with zero for an empty state sentence is fine:

```php
if ($vault->contact_count === 0) {
    return __('Nobody in it yet');
}

return trans_choice(':count person|:count people', $vault->contact_count);
```

Supply as many segments as the locale's plural rules ask, recorded per locale in `tests/Unit/Translation/CountedPhraseTest.php`: one for Turkish, Japanese, Korean, Chinese; three for Polish, Lithuanian, Irish; two for most others.

## Naming classes

- Controllers: singular resource plus `Controller`; non-resourceful or invokable ones, the action plus `Controller`.
- Resources and transformers: plural plus `Resource` or `Transformer`.
- Jobs describe the action. Events use tense for timing. Listeners say what they do, no suffix (`RecordEmailSent`).
- Commands end in `Command`.
- Enums singular with `Enum` (`GenderEnum`), except the older `EmailType`.

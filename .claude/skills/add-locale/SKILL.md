---
name: add-locale
description: Add a new locale (language) to the application, from its lang files to its configuration. Use when adding a language or a locale.
---

# Add a locale

Name it in ISO 15897 (`fr_FR`, `es_ES`). `App\Helpers\AvailableLocales` reads `lang/*.json`: the files make the locale exist, `config/localization.php` describes it. Language pickers and validation follow on their own; do not touch them.

1. If laravel-lang names it differently (`nl` against `nl_NL`), add the alias to `aliases` in `config/localization_main.php`: `'nl' => 'nl_NL',`.
2. `php artisan lang:add {locale} --no-interaction` writes `lang/{locale}.json` and `lang/{locale}/` (framework strings). It refuses a locale laravel-lang does not know.
3. Describe it in `locales` of `config/localization.php` (`AvailableLocalesTest` fails otherwise):
   ```php
   'nl_NL' => [
       'label' => 'Nederlands',          // the language in its own words
       'region' => 'Nederland',          // the country in its own words
       'date_format' => 'd-m-Y',
       'number_format' => 'dot_comma',   // a NumberFormatEnum value
       'flag' => 'linear-gradient(to bottom, #ae1c28 0 33%, #fff 33% 66%, #21468b 66%)', // CSS gradients, never an image
   ],
   ```
4. `php artisan monica:localize`, then translate what it reports per the [translations skill](../translations/SKILL.md), until `php artisan monica:localize --check` passes.
5. In [`.claude/rules/translations.md`](../../rules/translations.md): fill the locale's glossary column and add its row to the native speaker table.
6. Add it to `WORDINGS_PER_LOCALE` in `tests/Unit/Translation/CountedPhraseTest.php` with the number of wordings its plural rules need.
7. `composer test:parallel`: a test counting the locales may need updating.

Optional, only if you read the language: declare its punctuation under `typography` in its `config/localization.php` entry and write its section in `.claude/rules/translations.md`, copying French. The check then refuses every value breaking it, already translated ones included.

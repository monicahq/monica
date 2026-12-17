---
name: translations
description: Keep lang/*.json in step with the code through monica:localize, and translate with Sonnet subagents only. Use when copy changes, strings are added, or translation keys, lang files, i18n or __() strings are mentioned.
---

# Translations

**Every translated value is written by subagents launched with `model: "sonnet"`**, whatever the session's model and however few strings, in `lang/*.json`, documentation or anywhere else. The session never writes one. Several subagents, one per group of locales.

Keys are the English strings, one JSON file per locale in `lang/`. A missing key renders the English.

## monica:localize

Never add, remove or reorder a key by hand, and never open a `lang/*.json` file: each holds every string, several hundred thousand tokens.

- Collects `__()`, `trans()`, `trans_choice()`, `@lang()` in `app/` and `resources/views/`, plus every case of enums implementing `App\Contracts\Translatable` (their strings go in `translationKeys()`).
- Rewrites `lang/en.json`; in the other locales drops keys the code no longer uses, and reports them.
- `--check` writes nothing and fails on a missing or stale string; a test runs it.
- `--missing=fr_FR` prints, as a JSON object, what that locale still has to translate (value `""`) or correct (its current value, which breaks a typography or counted phrase rule). It writes nothing.
- `--merge=fr_FR --from=<file>` writes the translations of a JSON object of the same shape into the locale file, in order, and says how many are still to do. It refuses a string the code does not ask for and writes nothing then.

## When copy changes

1. Write the string in the code.
2. `php artisan monica:localize`, read what it added and removed.
3. Launch the Sonnet subagents, each with its locales, the rules below, the locale's section of `.claude/rules/translations.md`, and only that locale's column of its glossary (never the whole file). Each subagent, for each locale:
   1. `php artisan monica:localize --missing=<locale> > <scratch>/<locale>.json`, in a scratch directory outside the repository;
   2. fills in the values of that file, and nothing else;
   3. `php artisan monica:localize --merge=<locale> --from=<scratch>/<locale>.json`, until it reports nothing left.
4. Check: placeholders kept, the right number of wordings per locale, `php artisan monica:localize --check` passing.

## Rules for the translator

- Placeholders exactly as they are (`:name`, `:count`, `:app`, `:time`), HTML and Markdown identical.
- Plain and calm like the English, with the locale's glossary words.
- The language's conventions in [`.claude/rules/translations.md`](../../rules/translations.md); `--check` enforces them.
- Never an empty value: Laravel renders it as nothing. Leave the key out.
- Logs say what somebody did: "Created the account", « A créé le compte », „Hat das Konto erstellt“.

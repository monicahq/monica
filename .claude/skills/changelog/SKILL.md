---
name: changelog
description: Write a What's new entry for every change a user will notice (feature, improvement, behaviour change, visible fix). Use before opening the pull request that carries it.
---

# Changelog

What's new (`/changelog`) reads one Markdown file per entry from `changelog/`. Comments, votes and seen marks hang on the entry's `id`, never on its file name.

## When

One entry per change a user notices: not per commit, not per pull request. None for copy or styling tweaks, refactoring, tests, invisible dependency updates, CI or tooling. When unsure, leave it out. Never derive entries from commit messages.

## Steps

1. ULID: `php artisan tinker --execute 'echo Str::ulid();'`. `grep -r "<ulid>" changelog/` must find nothing.
2. File: `changelog/<YYYY-MM-DD>-<ulid>-<slug>.md`, dated today in UTC.
3. Content, in English:

```markdown
---
id: 01KB1J7XY8M4NPQ2RST6VW9ABC
title: Upcoming age is now shown next to a birthday
type: feature
area: Contacts
published_at: 2026-11-17T10:00:00Z
link: /vaults
---
Until now, a birthday on a contact page showed only the date, so you had to work out
how old the person was turning. Now Monica shows the age right next to it, and the
reminder email mentions it too.
```

   - `type`: `feature`, `improvement` or `fix`.
   - `published_at`: `date -u +%Y-%m-%dT%H:%M:%SZ`, same day as the file name.
   - Optional: `area` (as the reader names it), `link` (a path starting with `/`, never a full URL), `screenshot_1` to `screenshot_6`.
   - Every front matter value on one line.
4. Screenshots when the change can be seen, see below.
5. `php artisan monica:localize`, then translate what it reports, per the [translations skill](../translations/SKILL.md) (Sonnet subagents). Title, area, body and screenshot descriptions are translation keys.
6. `php artisan test --compact tests/Unit/Helpers/ChangelogEntriesTest.php`. It validates fields, ULID, type, dates, link and screenshots.
7. Commit the entry, its screenshots and its translations in the pull request of the change.

## The date is the day the change reaches `main`

Until merged, the file name date and the day of `published_at` MUST be today in UTC (`date -u +%Y-%m-%d`). The test fails otherwise, but only when the suite runs: check both before each commit, each push and the merge.

When the day has changed: `git mv` the file to the new date (date only), reset `published_at` to now, touch nothing else. Never redate an entry already in `main`.

## Screenshots

Only when something visible changed. None for an email, a performance gain or an API change.

- One screenshot. A second only if it shows what the first cannot.
- The step where the reader sees the gain, never a final confirmation screen.
- Framed on the changed region with enough context to place it. No top bar or sidebar unless they changed.
- Example account, English, light theme.

Capture as the [take-screenshot skill](../take-screenshot/SKILL.md) says, with these settings:

```bash
php artisan monica:screenshot-link monica.geller@centralperk.example --to=/vaults/<vault>/contacts/<contact>
iris '<link>' --selector '<css of the changed part>' --padding 24 --scale 2 --size 720x900 -o /tmp/<id>-1.png
magick /tmp/<id>-1.png -quality 82 public/images/changelog/<id>-1.webp
```

- Always `--scale 2` and never resize: What's new draws images at half their pixel size.
- Width about 720, never over 800: the column is about 690 wide and a wide strip becomes unreadable.
- No single element holds the change: drop `--selector`, give `--size` the region.
- Declare it as `screenshot_1: <what it shows>`, in display order.

## Wording

Title: the thing the reader gets, then what is now true of it, with "now". Short and concrete.

| Write | Not |
| --- | --- |
| Template name is now shown on a contact page | A contact page names its template |
| Nicknames and companies now show up in search | Search finds nicknames and companies |
| Reminders for 29 February now arrive on 28 February | Improved reminders |

Body: before ("Until now, …"), then now ("Now …"). A fix: what went wrong, then what happens now. Address the reader as "you", short friendly sentences, nothing about how it was built.

## Never

- Change the `id` of an entry in `main`: comments and votes hang on it.
- Delete an entry to hide it. Correct its text; `monica:localize` then asks for its translations again.

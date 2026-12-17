---
name: pull-requests
description: Title, scope, description and screenshots of a pull request, and the scope of every commit message. Use when creating a pull request or writing a commit message or a PR title or description.
---

# Pull requests

Write for somebody who never read the code: outcomes over implementation, plain English over jargon. Technical words are fine where they are needed (infrastructure, security, API contracts), never at the cost of accuracy.

## Title

`type(scope): sentence`, under 70 characters, lowercase except proper nouns and acronyms. One idea, starting with a simple verb, saying what the change does, specific rather than vague. If it sounds unnatural in everyday English, rewrite it.

| Bad | Good |
| --- | --- |
| `feat(contacts): implement contact relationship management` | `feat(contacts): manage relationships between contacts` |
| `fix(reminders): resolve incorrect occurrence computation` | `fix(reminders): fix reminders appearing on the wrong day` |
| `feat(vaults): introduce vault-level search functionality` | `feat(vaults): search within a vault` |
| `fix(auth): address session invalidation on credential update` | `fix(auth): prevent unexpected logout after changing a password` |

Simpler words: add (not implement, introduce), allow (not enable the ability to), use (not utilize, leverage), improve (not enhance), fix (not resolve an issue where), display (not render), support (not provide support for), remember (not persist).

## Scope

One scope per commit message and PR title, lowercase, from this list. The area the reader would look for when several apply. None fits: ask before adding one.

| Scope | Area |
| --- | --- |
| `reminders` | Reminders, dates, occurrences, the reminder detail page |
| `notifications` | Notification channels and settings, in-app notifications, quiet hours, daily summary |
| `contacts` | Contact record, contact list, timeline, duplicates, relationships, favourites |
| `templates` | Templates, pages, sections, fields, entity types, value lists |
| `vaults` | Vaults, vault dashboard, settings and navigation |
| `i18n` | Locales, translations, pluralization, number and date formats, time zone |
| `api` | JSON API, OpenAPI document, API keys, CardDAV and CalDAV |
| `mcp` | MCP server, its OAuth flow and its tools |
| `auth` | Sign in, passkeys, passwords, two factor, magic link, security emails |
| `ui` | Design system, layout, header, buttons, Tailwind, empty states, print stylesheet |
| `docs` | Documentation portal, product guide, constitution, specifications, project rules |
| `billing` | Stripe, paywall, subscription and purchase, storage quota |
| `admin` | Administrator space, instance configuration |
| `marketplace` | Marketplace, sharing a template or a section |
| `locations` | Places of an account, their tree and addresses |
| `possessions` | Possessions, possession types and their fields |
| `tests` | Test suite and fixtures, when no area of the application changes |

No area of the application (dependencies, build, CI): `deps`, `build` or `ci`.

## Description

- Only bullets, short headings (two or three words, only when several areas need grouping) and images. No intro or closing paragraph.
- What changes for the people affected: what users can now do, what no longer goes wrong, what apps can do through the API, what becomes simpler or safer internally.
- One idea per bullet, most important first, usually 3 to 6, one is fine for a small PR. No filler, no repeat of the title.
- No files, classes, columns or routine test and doc updates unless essential.
- Keep limitations, compatibility notes and behaviour changes. No unsupported claim (performance, security, reliability), no marketing language.
- `- Closes #1234` when the PR closes an issue; no other issue mention.

| Bad | Good |
| --- | --- |
| Implement a new endpoint that streams contact field file content. | Apps can now download files attached to contacts. |
| Implement validation logic for duplicate email addresses. | Prevent contacts from being created with duplicate email addresses. |
| Introduce a configurable notification delivery scheduling mechanism. | Choose when to receive notifications. |

## Push

`git push --set-upstream origin <branch>`, outside the Bash sandbox: inside it `.git/config` cannot be written and the upstream is not recorded.

## Screenshots

- Anything a person sees in a browser changed: a screenshot of the screen as the branch draws it, never the before state. Exception: the generated pages of `/docs/api` (describe the endpoints in a bullet); a change to the portal's own components or layout still needs one.
- Take it with the [take-screenshot skill](../take-screenshot/SKILL.md), after `bun run build`, from the address the local server answers on (`APP_URL` can name another host).
- Write it to `/tmp/<feature>.png`, never to the repository or Git.
- Attach it with `gh` 2.99.0 or newer (`gh pr create --help` lists `--attach`; otherwise upgrade, never commit the image). One shot per screen or state, alt text after `#` saying what it shows:

```bash
gh pr create \
  --title "feat(templates): improve the field type picker" \
  --body-file /tmp/pr-body.md \
  --attach '/tmp/field-type-picker.png#The field type picker showing a preview of the chosen type'
```

- Then `gh pr view --json body,url`: every screenshot must appear as an attachment.

## Before creating it

Reread title and description: understandable without the code, specific, natural, every claim supported, right scope, screenshots and `Closes` present.

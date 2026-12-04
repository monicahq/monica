---
name: pull-requests
description: Conventions for writing clear, human-friendly pull requests, including Conventional Commits titles, descriptions, scopes, and screenshots. Use when the user wants to create or open a pull request, or write a PR title or description. Trigger whenever a pull request, PR, or merge request is mentioned.
---

<!--
SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Create a pull request

A pull request should be easy to understand at a glance, even for someone who has never read the codebase.

Write like a human explaining what changed to another human.

Clarity over brevity. Outcomes over implementation. Plain English over technical jargon.

## Title

- The title MUST follow the Conventional Commits format: `type(scope): sentence`.
- Use simple, natural English.
- Describe what the change does, not how it is implemented.
- Use the shortest title that accurately describes the change.
- Aim for fewer than 70 characters, including the prefix.
- Prefer a single clear idea over a list of changes.
- Start the sentence with a simple action verb.
- Avoid uppercase except for proper nouns and acronyms.
- Avoid unnecessary technical vocabulary and robotic phrasing.
- Avoid words such as "implement", "introduce", "enhance", "leverage", "utilize", and "capabilities" when a simpler word works.
- If the title sounds unnatural in everyday English, rewrite it.
- Avoid vague titles such as "improve contact management" when a more specific title is possible.

### Title examples

Bad:
- `feat(contacts): implement contact relationship management`
- `fix(reminders): resolve incorrect occurrence computation`
- `feat(templates): introduce field reordering capabilities`
- `feat(api): draw each field of a contact's pages and read its files`
- `feat(vaults): introduce vault-level search functionality`
- `fix(auth): address session invalidation on credential update`

Good:
- `feat(contacts): manage relationships between contacts`
- `fix(reminders): fix reminders appearing on the wrong day`
- `feat(templates): reorder fields in a template`
- `feat(api): improve access to contact details and files`
- `feat(vaults): search within a vault`
- `fix(auth): prevent unexpected logout after changing a password`

## Description

The description explains what this PR brings to users, developers, or administrators, depending on who is affected by the change.

- The description MUST contain only bullet points, optional short headings, and images.
- Every line containing content MUST be a bullet, a short heading, or an image.
- Never write introductory or closing paragraphs.
- Explain what changes concretely for the people affected.
- Prefer outcomes over implementation details.
- Explain what users can now do, what works better, or what has been fixed.
- For bug fixes, describe the problem that no longer happens.
- For API changes, explain what applications and integrations can now do.
- For internal changes, explain what becomes simpler, safer, faster, or easier to maintain, when supported by the actual changes.
- Use everyday English and short, natural sentences.
- Use one idea per bullet.
- Keep each bullet concise without sacrificing clarity.
- Aim for 3 to 6 bullets for a typical PR.
- Smaller PRs may need only one bullet.
- Do not add filler to reach a minimum number of bullets.
- Put the most important changes first.
- Do not repeat the title.
- Do not list files, classes, methods, database columns, or internal implementation details unless they are essential to understanding the change.
- Do not list routine test additions or documentation updates unless they are useful to the reader.
- Explain new concepts in simple terms when necessary.
- Preserve important limitations, compatibility considerations, and changes in behavior.
- Only use headings when several distinct areas genuinely need grouping.
- Headings MUST be two or three words.
- Never make unsupported claims about performance, security, usability, compatibility, or reliability.
- Avoid marketing language, exaggeration, and generic AI phrasing.

### Description examples

Bad:

- Implement a new endpoint that streams contact field file content.
- Serialize layout fields with the `stores_value` property set to false.
- Reuse the reminder presentation logic across API resources.

Good:

- Apps can now download files attached to contacts.
- Mobile apps can display headings, help texts and dividers.
- Reminders show the same information on the web and through the API.

Bad:

- Implement validation logic for duplicate email addresses.
- Enhance error handling in the contact creation form.

Good:

- Prevent contacts from being created with duplicate email addresses.
- Show a clear error when a contact cannot be created.

Bad:

- Introduce a configurable notification delivery scheduling mechanism.
- Persist notification preferences at the account level.

Good:

- Choose when to receive notifications.
- Remember notification preferences across sessions.

### Writing style

Prefer simple words and expressions:

| Avoid | Prefer |
| --- | --- |
| Implement | Add |
| Introduce | Add |
| Enable the ability to | Allow |
| Utilize | Use |
| Enhance | Improve |
| Leverage | Use |
| Expose a new endpoint | Allow apps to |
| Resolve an issue where | Fix |
| Persist preferences | Remember preferences |
| Render | Display |
| Propagate changes | Update |
| Provide support for | Support |
| Hydrate contact resources | Load contact details |

Technical vocabulary is acceptable when necessary, particularly for infrastructure, security, API contracts, and internal changes. Do not simplify technical information to the point of making it inaccurate.

## General requirements

- You MUST indicate the issue the PR closes, if applicable, using a bullet such as `- Closes #1234`.
- Do not mention issues otherwise.
- You MUST NOT mention Claude Code or the AI tools used to produce the changes.
- You MUST push the branch with `git push --set-upstream origin <branch>`, so the local branch tracks the remote one.
- Run it outside the Bash sandbox: inside it `.git/config` cannot be written, so the push succeeds but the upstream is not recorded.

## Scope

- You MUST add one scope to every commit message and every PR title, chosen from the list below: `type(scope): sentence`.
- Choose the scope that names the area of the application the change is about.
- When a change touches several areas, choose the one the reader of the commit would look for.
- Do NOT invent a scope. When none of the scopes fits, ask before you add one to this list.
- Write the scope in lowercase, exactly as listed.

| Scope | Area |
| --- | --- |
| `reminders` | Reminders, dates, occurrences, the reminder detail page |
| `notifications` | Notification channels, notification settings, the in-app notifications, quiet hours and the daily summary |
| `contacts` | Contact record, contact list, timeline, duplicates, relationships, favourites |
| `templates` | Templates, pages, sections, fields, entity types, value lists |
| `vaults` | Vaults, vault dashboard, vault settings, vault navigation |
| `i18n` | Locales, translations, pluralization, number and date formats, time zone |
| `api` | The JSON API, the OpenAPI document, API keys, CardDAV and CalDAV |
| `mcp` | The MCP server, its OAuth flow and its tools |
| `auth` | Sign in, passkeys, passwords, two factor authentication, magic link, security emails |
| `ui` | Design system, layout, header, buttons, Tailwind, empty states, print stylesheet |
| `docs` | Documentation portal, product guide, constitution, specifications, project rules |
| `billing` | Stripe, paywall, subscription and purchase, storage quota |
| `admin` | The administrator space and the configuration of the instance |
| `marketplace` | The marketplace, and the sharing of a template or a section |
| `locations` | Locations: the places of an account, their tree and their addresses |
| `possessions` | Possessions: what an account owns, the possession types and their fields |
| `tests` | The test suite and its fixtures, when no area of the application changes |

A change with no area of the application, such as a dependency update or a build or CI change, takes the scope `deps`, `build` or `ci`.

## Screenshots for a user interface change

- A pull request that changes anything a person sees MUST carry a screenshot. That covers a new screen, a changed layout, spacing, a component, wording drawn on a page, a state (empty, error, loading), and anything else visible in a browser.
- The API reference portal at `/docs/api` is the one exception, and a change to its generated API documentation MUST NOT carry a screenshot. Its pages are generated from the definition files in `resources/docs/api`, so a shot of one shows the portal rendering exactly as it always renders, and the endpoints and their wording are what a reviewer has to read. Describe them in a bullet instead. A change to the components or the layout the portal is drawn with is a user interface change like any other and still needs one.
- You MUST take screenshots with the [take-screenshot skill](../take-screenshot/SKILL.md), which uses Iris. Capture from the address your local server gives the application, and check that the page answers there before capturing it, since `APP_URL` can name another host.
- A screenshot MUST show the screen as the branch draws it, and nothing else. Never capture the screen as it stood before the change: a reviewer reads the diff for that.
- Capture from your own branch, with the front end built from it (`bun run build`), so the styles match the markup.
- Screenshots are temporary review artifacts and MUST stay outside the repository. Write them to `/tmp/<feature>.png`.

### Putting them in the pull request

- Screenshots MUST NOT be added to Git or stored anywhere in the repository.
- Use GitHub CLI 2.99.0 or newer, which uploads images directly to GitHub with the repeatable `--attach` flag.
- If `gh pr create --help` does not list `--attach`, upgrade GitHub CLI before creating the pull request. Never fall back to committing the screenshots.
- Put the alt text after `#` in the same argument:

```bash
gh pr create \
  --title "feat(templates): improve the field type picker" \
  --body-file /tmp/pr-body.md \
  --attach '/tmp/field-type-picker.png#The field type picker showing a preview of the chosen type'
```

- The alt text MUST say what the image shows. That is what a reviewer reads, and it keeps working when the image does not load.
- Where a change touches several screens or several states, attach one shot per screen or per state, each with its own alt text.
- An image is a line of its own, which the description rules above already allow. Do not introduce it with a sentence.
- After creating the pull request, read it with `gh pr view --json body,url` and verify that every screenshot appears as a GitHub attachment. A pull request is not complete while an attachment is missing.

## Final review

Before creating the PR, review the title and description.

Ask yourself:

- Would someone unfamiliar with the code understand the change?
- Is it clear what this PR actually brings?
- Does it sound like something a human would naturally write?
- Is the title specific enough to be useful?
- Can any word be replaced with a simpler one?
- Is every claim supported by the actual changes?
- Are important limitations and compatibility considerations preserved?
- Is the correct scope used?
- Are all required screenshots included?
- Is the issue being closed referenced, if applicable?

If any answer is unsatisfactory, rewrite the title or description, or complete the missing requirements before creating the PR.

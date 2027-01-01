---
name: changelog
description: Write a What's new entry for every change a user will notice (feature, improvement, behaviour change, visible fix). Use before opening the pull request that carries it.
---

# Changelog

What's new (`/changelog`) reads one Markdown file per entry from `changelog/`. Comments, votes and seen marks hang on the entry's `id`, never on its file name.

## When

One entry per change a user notices: not per commit, not per pull request. None for copy or styling tweaks, refactoring, tests, invisible dependency updates, CI or tooling. When unsure, leave it out. Never derive entries from commit messages.

## Steps

1. Read the 10 most recent changelog entries to understand their tone, vocabulary and narrative structures. Avoid repeating them. Entries published before 2027-01-02 follow an older style: when they conflict with the guidelines below, the guidelines win.
2. ULID: `php artisan tinker --execute 'echo Str::ulid();'`. `grep -r "<ulid>" changelog/` must find nothing.
3. File: `changelog/<YYYY-MM-DD>-<ulid>-<slug>.md`, dated today in UTC.
4. Content, in English, following the editorial guidelines below:

```markdown
---
id: 01KB1J7XY8M4NPQ2RST6VW9ABC
title: No more birthday maths
type: feature
area: Contacts
published_at: 2026-11-17T10:00:00Z
link: /vaults
---
Wondering how old someone is turning on their next birthday?
Monica shows their upcoming age alongside the birthday on
their contact page and includes it in the reminder email.
```

   - `type`: `feature`, `improvement` or `fix`.
   - `published_at`: `date -u +%Y-%m-%dT%H:%M:%SZ`, same day as the file name.
   - Optional: `area` (as the reader names it), `link` (a path starting with `/`, never a full URL), `screenshot_1` to `screenshot_6`.
   - Every front matter value on one line.
5. Review the entry for accuracy, concision, natural language and editorial variety. Verify that every claim matches the implemented behaviour.
6. Screenshots when the change can be seen, see below.
7. `php artisan monica:localize`, then translate what it reports, per the [translations skill](../translations/SKILL.md) (Sonnet subagents). Title, area, body and screenshot descriptions are translation keys. Preserve the meaning and personality of the entry in each language rather than translating word for word. Add no joke or image the English does not have.
8. `php artisan test --compact tests/Unit/Helpers/ChangelogEntriesTest.php`. It validates fields, ULID, type, dates, link and screenshots.
9. Commit the entry, its screenshots and its translations in the pull request of the change.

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

## Editorial guidelines

### Voice and personality

Write like a small team of passionate developers talking directly to the people who use Monica.

The changelog should be:

- Human: sound like a real person wrote it.
- Warm: Monica is about people's lives and relationships.
- Concise: every sentence should earn its place.
- Informative: readers should understand what changed, why it matters and how to use it when relevant.
- Occasionally playful: a little wit or personality is welcome.
- Honest: never oversell a change or exaggerate its impact.

The changelog is not a technical report, a marketing campaign or a collection of commit summaries. It should be enjoyable to read even when the reader is not looking for a specific feature.

### Titles

- Keep titles short, typically 4–10 words.
- Focus on the change, its benefit or a relatable situation.
- Prefer active voice and concrete language.
- Make titles understandable without reading the body.
- Vary sentence structures across entries.
- Use playful titles occasionally, provided they remain understandable.
- Do not systematically use "now", "can now" or "you can".
- Do not force every title to follow the same grammatical structure.
- Use sentence case.
- Do not add a period at the end of a title.

The reader already knows the change is new. This is a changelog.

### Body

- Lead with the most interesting or useful information.
- Use short, natural sentences and paragraphs.
- Address the reader as "you".
- Occasionally use "we" to reflect the people behind Monica.
- Use natural contractions.
- Explain the benefit when it is not obvious.
- Explain where to find or how to use a feature when useful.
- Use concrete examples whenever they improve understanding.
- Mention the previous behaviour only when it provides meaningful context.
- Preserve important limitations, configuration requirements and consequences.
- Explain what happens to existing data when relevant.
- Avoid internal implementation details unless they matter to the intended audience.
- Do not repeat the title in the body.
- Do not end every entry with a summary or a statement about how the change improves the experience.

### Narrative variety

Choose the narrative approach that best fits the change. Possible approaches include:

- A straightforward announcement.
- A practical instruction.
- A concrete user benefit.
- A relatable everyday situation.
- A short question.
- A playful observation.
- An explanation of a useful distinction.
- A direct description of a fixed problem.
- A personal message from the Monica team.

These are possibilities, not templates. Do not follow a fixed rotation or systematically use all of them.

A simple fix often needs nothing more than a clear title and one sentence.

### Everyday examples

Monica helps people document their lives. Whenever appropriate, use examples that reflect real human experiences:

- Remembering someone's birthday.
- Reconnecting with a friend.
- Recording memories from a holiday.
- Keeping track of a pet's appointments.
- Remembering the last time you saw a relative.
- Finding a warranty for something you own.
- Keeping family information organised.

Prefer these situations over abstract descriptions of contacts, entities, fields and records when the example makes the change easier to understand.

Use fictional examples or the example account. Never expose real user data.

Do not invent customer stories, feedback, requests or motivations behind a change.

### Humor

Understated humor and occasional playful wording are welcome.

Humor must never come at the expense of clarity, accuracy or the reader.

Do not force a joke into every entry. Avoid exaggerated enthusiasm, sarcasm, memes, excessive exclamation marks and emojis.

Use a sober and respectful tone for sensitive subjects, including death, personal information, privacy, security, billing and data loss.

### Length

Adapt the length to the significance and complexity of the change.

| Type of change | Target length |
| --- | --- |
| Minor fix | 10–25 words |
| Important fix | 20–50 words |
| Improvement | 25–60 words |
| Feature | 40–90 words |
| Major feature | 90–150 words |

These are guidelines, not strict limits.

Keep an entry shorter when the title already communicates most of the information. Use more words when necessary to explain an important behaviour, limitation or consequence.

Never add filler to reach a target length.

### Avoid

Avoid repetitive constructions, particularly:

- "Until now..."
- "You can now..."
- "Now you can..."
- "We've added the ability to..."
- "This allows you to..."
- "We're excited to announce..."
- "We've made it easier than ever..."
- "Designed to help you..."

Avoid generic marketing vocabulary:

- Seamless
- Effortless
- Powerful
- Robust
- Intuitive
- Enhanced experience
- Game-changing
- Better than ever

These words and expressions are not universally forbidden, but they must never become default writing patterns or substitutes for meaningful information.

Prefer precise descriptions over vague claims.

Write in plain words. Someone who has never written code should understand the entry on first read. Replace a technical term with what the reader sees or does, or explain it in a few words. Entries for developers or people who host Monica themselves may use the terms those readers know.

Avoid the habits of generated text:

- Dashes used as punctuation.
- "Not just X, but Y" and similar contrasts.
- Lists of three adjectives or benefits added for rhythm.
- A question as the opening, unless no recent entry has one.
- A closing sentence that sums up or celebrates the change.

### Examples

The following examples illustrate different approaches to writing changelog entries.

**Direct and practical**

Title: Export knowledge notes as PDF

Body: Open a knowledge note and select **Export as PDF** to print it or share a copy with someone outside Monica.

**Relatable situation**

Title: A birthday without a birth year

Body: Know someone's birthday but not their age? Enter the day and month without making up a year.

**User benefit**

Title: Find the friends you've been meaning to call

Body: Create a smart list of friends you haven't spoken to in three months. Monica keeps it up to date for you.

**Playful**

Title: Even your toaster deserves a photo

Body: Add up to ten photos to each possession. Choose a main picture to make it easier to recognise in your inventory.

**A useful distinction**

Title: Talking isn't the same as meeting

Body: You might call someone every week without having seen them in years. Last seen tracks your in-person meetings separately from Last in touch.

**Team announcement**

Title: Meet our official AI plugins

Body: We've simplified connecting ChatGPT and Claude to our hosted version of Monica. Sign in and connect your account without creating an API key.

**Straightforward bug fix**

Title: Search understands hyphenated names

Body: Searching for Jean Pierre also finds Jean-Pierre. Apostrophes are handled more gracefully too.

**Sensitive and factual**

Title: Remembering someone who has passed away

Body: Mark a contact as deceased to pause birthday reminders and Keep in touch suggestions while preserving their profile, relationships and memories. You can choose which reminders to keep.

**Technical, for the appropriate audience**

Title: Laravel Octane support for self-hosted instances

Body: Self-hosted instances can use the `octane-frankenphp` Docker image to keep Monica in memory between requests. The installation guide explains how to switch and how to switch back.

These examples illustrate different writing approaches. Do not treat them as reusable templates or systematically reproduce their structures. Each entry must reflect the actual change and preserve any material limitations.

### Editorial review

Before finalising an entry, review it alongside the 10 most recent changelog entries.

Check that:

- The title communicates something specific.
- The content accurately reflects the implemented behaviour.
- The opening does not unnecessarily repeat an existing pattern.
- The title uses a natural grammatical structure.
- The body adds information rather than repeating the title.
- Every sentence provides something useful.
- Important limitations and consequences are preserved.
- The length matches the importance and complexity of the change.
- The tone is appropriate for the subject.
- The wording can be translated naturally into other languages.
- It sounds like something a human developer would genuinely write.

If several recent entries use similar opening phrases, sentence structures, questions, jokes or rhetorical devices, choose a different approach.

Maintain a consistent personality without producing uniform prose.

The goal is a changelog that feels like a collection of small stories about Monica getting better, not a series of automatically generated technical reports.

## Never

- Change the `id` of an entry in `main`: comments and votes hang on it.
- Delete an entry to hide it. Correct its text; `monica:localize` then asks for its translations again.
- Invent features, benefits, user feedback, performance gains or implementation details.
- Sacrifice accuracy for concision, personality or humor.

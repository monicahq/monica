# Implementation Plan: Monica Web Clipper V1, Facebook Contact Capture

**Branch**: `001-facebook-contact-capture` | **Date**: 2027-01-01 | **Spec**: [spec.md](./spec.md)

Every path below is relative to the folder of the extension, so the plan stays true after the move described in [EXTRACTION.md](../../EXTRACTION.md).

## Summary

A Manifest V3 extension with no content script. The background script receives a selection or a toolbar click, asks the adapter of the page for a draft, and opens a review window. The window compares the draft with Monica and saves it through the JSON API, with a token obtained by OAuth. The reasons behind each choice are in [research.md](./research.md).

## Technical Context

| Area | Choice |
| --- | --- |
| Language | TypeScript, strict, no framework |
| Runtime dependencies | None |
| Development dependencies | TypeScript, Biome, `web-ext`, `@types/firefox-webext-browser`, happy-dom |
| Tooling | Bun installs, bundles and runs the tests, like Monica's front end |
| Storage | `storage.local` for the connection, `storage.session` for the draft |
| Browsers | Chrome 148 and Firefox 142, or later, on desktop |
| Tests | `bun test` with a fake browser and a fake Monica. Both real browsers by hand, with [quickstart.md](./quickstart.md) |
| Performance | The review window shows the draft in under one second. Nothing waits for the network before it does |
| Constraints | The permissions of FR-016, the instance as only destination, WCAG 2.2 AA |
| Size | Two pages (review and settings), one adapter, about ten API calls |

## Constitution Check

The extension has no constitution yet. Monica's applies where it is not about PHP.

| Gate | Before research | After design |
| --- | --- | --- |
| II. Simplicity | Pass | Pass. No framework, no runtime dependency, one adapter interface because FR-014 asks for it |
| III. Tested before merged | Pass | Pass. Every rule has one owner in the table below |
| V. Localized | Exception | Exception, see Complexity Tracking |
| VI, VIII. Nothing changes or disappears silently | Pass | Pass. Values are compared before a write, and read again just before it |
| IX. Accessible | Pass | Pass. Native controls, and a keyboard and screen reader pass in the quickstart |
| X. The API is the way in | Pass | Pass. M-1 to M-4 go to Monica first |
| XI. Short record | Exception | Exception, see Complexity Tracking |

## Project Structure

```text
src/
├── background.ts            # Menu, toolbar button, opening the window
├── manifest.ts              # The manifest of each browser
├── adapters/
│   ├── adapter.ts           # The interface
│   ├── registry.ts          # The list of adapters
│   ├── patterns.ts          # Email, phone and birthday patterns, shared by adapters
│   └── facebook.ts
├── api/
│   ├── oauth.ts             # Sign-in, renewal, revocation
│   ├── client.ts            # One function per endpoint used
│   └── types.ts
├── core/
│   ├── connection.ts        # Instance, tokens, vault, browser permission
│   ├── draft.ts             # The draft and its storage
│   ├── field-mapping.ts     # Draft fields to the fields of a template
│   ├── comparison.ts        # Current values beside proposed ones
│   └── save.ts              # The steps of a save and their recovery
├── pages/                   # review.html, settings.html, their script and style
└── _locales/en/messages.json
scripts/build.ts             # Writes dist/chrome and dist/firefox
tests/                       # Mirrors src, plus fixtures/monica and fake-browser.ts
```

| Part | Owns | Must not |
| --- | --- | --- |
| `adapters/` | Addresses and text of one platform | Import `api/` or `core/`, or call `fetch` or `browser` |
| `api/` | Requests, tokens, errors | Know a platform or the draft |
| `core/` | Draft, comparison, order of the writes | Know a platform |
| `pages/` | Display and events | Hold a rule |

**Structure Decision**: one package with three folders, since FR-013 asks for separate parts and nothing else uses them. A test reads the imports and fails when a folder breaks the last column.

## Delivery Order

1. Fix the two extension identifiers, then ship M-1 in Monica. Development can go on meanwhile against the fake Monica.
2. Connection, then new contact, then existing contact: the three P1 stories.
3. Typing and recovery, then the accessibility pass, the privacy policy, the legal review and the stores.

## Complexity Tracking

| Exception | Why | Simpler alternative rejected because |
| --- | --- | --- |
| English only at first, where principle V asks for every locale | FR-017 says so. Every string is in the catalogue from the start | Translating before the wording settles means doing it twice |
| `spec.md` is longer than 120 lines | It also holds the changes in Monica and the CI, both requested | A second file would separate M-1 from the requirement it blocks |

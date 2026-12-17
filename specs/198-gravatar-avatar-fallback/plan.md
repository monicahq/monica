# Implementation Plan: Show a contact's Gravatar when they have no photo

**Branch**: `198-gravatar-avatar-fallback` | **Date**: 2026-12-17 | **Spec**: [spec.md](spec.md)

## Summary

Add a `uses_gravatar` preference, off by default, saved with the other preferences from a switch below
Links, through the API and through two new MCP tools. When it is on, a contact without a photo is drawn
with a Gravatar the instance fetches and caches by hash, over the initials that stay underneath. The API
avatar of a contact always answers an image, photo, Gravatar or an SVG of the initials, and the contact
says which. Every decision and its reason is in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel 13, Blade with Alpine

**Primary Dependencies**: Laravel's HTTP client and cache; no new package

**Storage**: one boolean column on `users`; picture bytes in the application cache (R3)

**Testing**: PHPUnit, `Http::fake()` for Gravatar, `Cache` assertions

**Target Platform**: Linux server, responsive web

**Project Type**: web application

**Performance Goals**: no page waits on Gravatar (R2); at most one request per address a week (R3)

**Constraints**: Gravatar receives only a SHA-256 hash, never the reader's IP (R1, FR-007)

**Scale/Scope**: 1 migration, 1 action, 4 controllers, 1 helper replacing 24 copies, 1 enum, 1 SVG view,
1 component, 1 partial, 2 MCP tools, docs in every portal locale

## Constitution Check

| Principle | Status |
| --- | --- |
| I. Actions | Pass: `UpdatePreferences` gains `usesGravatar`; reading a picture is not a user operation and lives in a helper |
| II. Simplicity | Pass: no job and no stored state per contact (R2, R3); one helper removes 24 copies (R4) |
| III. Tested | Pass: see Tests below |
| IV. Laravel conventions | Pass: HTTP client, cache, route model binding with `ResolvesModelInVault` |
| V. Localized | Pass: new strings through `monica:localize`; docs in every portal locale |
| VI. Nothing changes under anybody's feet | Pass: off by default; turning it on changes only that user's own screens |
| VII, VIII | Not affected |
| IX. Accessible | Pass: the switch is labelled; the picture keeps the contact's name as `alt`, and the initials stay for a failed load |
| X. API | Pass: `PUT me/preferences`, `UserResource`, `GetMe`, `UpdateMyPreferences`, the avatar route and `ContactResource` (R6 to R8) |
| XI. Short record | Pass: spec at 120 lines, `data-model.md` and `contracts/` omitted |
| Third-party services | Pass: no package, no account (R7) |
| Shares closed by default | Pass: `shared/contact.blade.php` draws initials only and is left alone |

Re-checked after design: unchanged.

## Design

| Piece | Change |
| --- | --- |
| Migration | `uses_gravatar` boolean, default false, after `shows_vault_list`, with a column comment |
| `User` | fillable, cast, default `false`, `@property` |
| `UpdatePreferences` | `bool $usesGravatar = false`, saved with the rest, journalled as today |
| `PreferenceController::update` | `uses_gravatar` required boolean |
| `MePreferencesController::update` | `uses_gravatar` `sometimes` boolean, kept when left out |
| `UserResource` | `preferences.uses_gravatar` beside `uses_readable_addresses` |
| `_carried-values` | carries `uses_gravatar` for every other row's form |
| `_gravatar.blade.php` | a row below `_readable-addresses`: switch, `x-help` linking `account.preferences#gravatar` |
| `AvatarSourceEnum` | `photo`, `gravatar`, `initials` in app/Enums |
| `ContactAvatar` | `webUrl()`: photo route, else `contacts.gravatar.show` when on, else null; `gravatar()` for both routes (R4) |
| `ContactGravatarController::show` | 404 when the setting is off or the contact has a photo; else first cached or fetched picture of R5's addresses, `Cache-Control: private, max-age=86400`; 404 when none |
| `Gravatar` helper | hash, cache lookup, fetch with a 3 second timeout, cache rules of R3 |
| `Api\ContactAvatarController::show` | photo, else Gravatar, else the initials SVG; `X-Avatar-Source`; never 404 for a reachable contact (R7) |
| `resources/views/avatars/initials.blade.php` | the SVG of R7: a square of `avatar_colour`, the escaped initials centred |
| `ContactResource` | `avatar_url`, never a source, never a call to Gravatar; `avatar` unchanged (R6, R8) |
| `x-contact-avatar` | with a `url`, initials underneath and the image over them, removed on `error` (R2) |
| MCP | `GetMe`, `UpdateMyPreferences` in `app/Mcp/Tools`, registered in `MonicaServer` |
| Docs | `## Gravatar` section in `15-preferences.md` per locale; `03-profile.php` and the contacts and avatar pages of `resources/docs/api`; an API changelog entry; a product changelog entry |

## Tests

| Layer | Proves |
| --- | --- |
| `UpdatePreferencesTest` | the setting is saved and the default is off |
| `MePreferencesControllerTest` | `uses_gravatar` is changed alone, kept when left out, refused when not a boolean, returned by `GET me` |
| `PreferenceControllerTest` | the screen saves it; the row and its help render |
| `ContactGravatarControllerTest` | 404 when off, when a photo exists, with no address, when Gravatar says 404; the picture for the second address when only it has one; a sensitive address is never hashed; a cached answer sends no request; a timeout pauses new lookups for one minute; the wrong vault is not found |
| `ContactAvatarTest` | photo wins; Gravatar route only when on; null otherwise |
| `Api\ContactAvatarControllerTest` | photo; Gravatar when on; the SVG when off, with no address, on a Gravatar 404 and on a timeout; the header; initials with `<` escaped |
| `Api\ContactControllerTest` | `avatar_url` on show and index, `avatar` unchanged; listing contacts with the setting on sends no request to Gravatar |
| MCP walk and catalogue | already cover the two tools; no file of their own (rule `mcp.md`) |

## Project Structure

`spec.md`, `plan.md`, `research.md`, `quickstart.md` and `tasks.md`. `data-model.md` and `contracts/` are omitted:
the column, the API fields and the avatar's answers are in Design.

## Complexity Tracking

None.

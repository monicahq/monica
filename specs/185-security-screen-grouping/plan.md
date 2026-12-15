# Implementation Plan: Security screen grouping

**Branch**: `2026-12-10-security-screen-grouping` | **Date**: 2026-12-10 | **Spec**: [spec.md](spec.md)

## Summary

Regroup Security and access into three groups of folding rows (design variant 1c), with a notice when a password is the only protection. Nothing about what can be done changes: the existing partials move inside rows, the view model describes the groups, and the controllers' redirects name the row they return to. Decisions are in [research.md](research.md).

## Technical Context

**Language/Version**: PHP 8.5, Laravel (latest), Blade, Alpine.js, Tailwind CSS
**Primary Dependencies**: none added
**Storage**: N/A, no migration
**Testing**: PHPUnit, `composer test:parallel`
**Target Platform**: the web application, `settings/account/security`
**Project Type**: web application (server-rendered)
**Performance Goals**: no query added to the screen; `groups()` reuses what the view model already loads
**Constraints**: WCAG 2.2 AA; JavaScript required, as every control of the screen already is
**Scale/Scope**: one screen, 8 rows, about 30 redirects

## Constitution Check

| Principle | Verdict |
| --- | --- |
| I. Actions hold the logic | Pass. No action changes. |
| II. Simplicity | Pass. No component until a second file needs the disclosure (R2). |
| III. Tested before merged | Pass. View model and controller tests below. |
| IV. Laravel conventions | Pass. `withFragment()`, `old()`, inline validation unchanged. |
| V. Localized | Pass. New strings through `__()`, translated by Sonnet subagents. |
| VI, VII | Not concerned. |
| VIII. Nothing disappears silently | Pass. FR-004 keeps every control; refused controls keep their reason. |
| IX. Accessible | Pass by design: button with `aria-expanded` and `aria-controls`, region labelled by its button, no animation. Accessibility review before commit. |
| X. Through the API | Pass. No capability added or changed. |
| XI. Short record | Pass. No data model, no contract file: the spec carries the anchors. |

Re-checked after design: unchanged.

## Project Structure

### Documentation

```text
specs/185-security-screen-grouping/
├── spec.md
├── plan.md
├── research.md
├── quickstart.md
└── checklists/requirements.md
```

### Source Code

```text
app/ViewModels/Settings/Account/Security/SecurityViewModel.php   # + groups(), showsProtectionNotice()
app/Http/Controllers/App/Settings/Account/Security/*.php          # redirects gain ->withFragment()
app/Http/Controllers/App/Auth/SsoController.php                   # same, two redirects
app/Http/Responses/PasskeyConfirmationResponse.php, PasskeyDeletedResponse.php
resources/views/app/settings/account/security/
├── index.blade.php            # notice + loop over groups, one disclosure contract
├── _row-password.blade.php    # _change-password + _remove-password
├── _row-passkeys.blade.php    # _passkeys
├── _row-two-factor.blade.php  # _two-factor-on|off + _security-keys + _recovery-codes, help bubble
├── _row-providers.blade.php   # _sso
├── _row-devices.blade.php     # _sessions + _sign-out-other-devices
├── _row-connected-apps.blade.php  # notice, _connected-apps, integration activity link, help bubble
├── _row-api-keys.blade.php    # _api-keys
└── _row-dav.blade.php         # _dav-address, help bubble
   (each form in the existing partials gains <input type="hidden" name="section">)
resources/js/security-rows.js  # Alpine data: open row from server, else fragment; hashchange; focus
lang/*.json, docs/portal/en/10-your-account-and-security/*.md, changelog/
tests/Unit/ViewModels/Settings/Account/Security/SecurityViewModelTest.php
tests/Feature/Controllers/App/Settings/Account/Security/*ControllerTest.php
```

**Structure Decision**: existing Laravel layout; no new folder.

## Tests

| Layer | Proves |
| --- | --- |
| `SecurityViewModelTest` | groups and row order; `dav` absent when DAV is off; each state wording (Set, Not set, None, count, On, Off, Not offered, Unavailable, Needs a key); notice shown only for password without passkey or second step |
| `SecurityControllerTest` | screen renders the three group titles; `old('section')` and a flashed `apiKey` name the open row in the Alpine hook |
| Each security controller test | existing `assertRedirect()` updated to the URL with its fragment |

No view test of the disclosure's look. The ARIA contract (`aria-expanded`, `aria-controls`) is asserted once in `SecurityControllerTest`.

## Complexity Tracking

None.

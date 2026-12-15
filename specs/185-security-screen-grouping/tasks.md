# Tasks: Security screen grouping

**Input**: [spec.md](spec.md), [plan.md](plan.md), [research.md](research.md), [quickstart.md](quickstart.md)

**Tests**: included, because constitution principle III requires them and the plan's Tests table names them.

## Format: `[ID] [P?] [Story] Description`

## Phase 1: Setup

- [X] T001 Read the design variant 1c in claude.ai/design project `b421096a` (`Security options.dc.html`, block `<!-- 1c GUIDED ACCORDION -->`) and the components it maps to (`x-page-section`, `x-panel`, `x-badge`, `x-notice`, `x-icon`, `x-help`) under resources/views/components before writing markup

## Phase 2: Foundational

- [X] T002 Add `groups()` to app/ViewModels/Settings/Account/Security/SecurityViewModel.php returning the three groups (title, note, rows) and each row's `key`, `title`, `summary`, `state`, `icon`, `partial`, in the spec's order, leaving `dav` out when `davIsOn()` is false (research R3)
- [X] T003 Add `openSection(?string $oldSection, bool $hasNewApiKey): ?string` to app/ViewModels/Settings/Account/Security/SecurityViewModel.php returning the row the server names, or null, and refusing any key not returned by `groups()` (research R1)
- [X] T004 [P] Create resources/js/security-rows.js: Alpine data taking the server's open row, else reading `location.hash`, keeping one open row, reacting to `hashchange`, exposing `toggle(key)` and `reveal(key)` (unfold, scroll into view, focus the row's button); register it as `securityRows` in resources/js/app.js
- [X] T005 Test `groups()` and `openSection()` in tests/Unit/ViewModels/Settings/Account/Security/SecurityViewModelTest.php: group and row order, `dav` absent when DAV is off, an unknown key gives null, a new API key names `api-keys`

## Phase 3: User Story 1, see the state of every protection (P1)

**Goal**: three groups of folded rows, each stating its state and holding every control of today. **Independent test**: open the screen and read every state without unfolding.

- [X] T006 [US1] Compute each row's `state` in `groups()` in app/ViewModels/Settings/Account/Security/SecurityViewModel.php: password Set or Not set; passkeys count or None or Unavailable; two-factor On or Off; providers count connected or Not offered; devices count or Unavailable; connected apps count or None; API keys count or None; dav Needs a key when no API key exists, otherwise no state
- [X] T007 [P] [US1] Test each state wording from T006 in tests/Unit/ViewModels/Settings/Account/Security/SecurityViewModelTest.php, with The Office data
- [X] T008 [P] [US1] Create resources/views/app/settings/account/security/_row-password.blade.php including `_change-password` and `_remove-password`, opened by today's Password explanation
- [X] T009 [P] [US1] Create resources/views/app/settings/account/security/_row-passkeys.blade.php including `_passkeys`, opened by today's Passkeys description
- [X] T010 [P] [US1] Create resources/views/app/settings/account/security/_row-two-factor.blade.php carrying the two-factor `x-help` bubble, `_two-factor-on` or `_two-factor-off`, `_security-keys`, and `_recovery-codes` when two-factor is used, as index.blade.php does today
- [X] T011 [P] [US1] Create resources/views/app/settings/account/security/_row-providers.blade.php including `_sso`
- [X] T012 [P] [US1] Create resources/views/app/settings/account/security/_row-devices.blade.php including `_sessions` and, when `canSignOutOtherDevices()`, `_sign-out-other-devices`
- [X] T013 [P] [US1] Create resources/views/app/settings/account/security/_row-connected-apps.blade.php with `connectionsDescription()`, the `x-help` bubble, `connectionsNotice()`, `_connected-apps` and the "View integration activity" link
- [X] T014 [P] [US1] Create resources/views/app/settings/account/security/_row-api-keys.blade.php including `_api-keys`
- [X] T015 [P] [US1] Create resources/views/app/settings/account/security/_row-dav.blade.php with the contacts and calendar `x-help` bubble and `_dav-address`
- [X] T016 [US1] Rewrite resources/views/app/settings/account/security/index.blade.php: keep `x-settings.page` and `x-modal.confirm-password`, then loop over `groups()` with one `x-page-section` per group and one panel of rows; write the disclosure contract once in the loop (a `button` with `aria-expanded`, `aria-controls`, the row title, summary and `x-badge` state; a region `id="{key}"` labelled by its button, hidden with `x-show` and `x-cloak`, holding `@include($row['partial'])`), all under `x-data="securityRows(...)"` fed by `openSection(old('section'), session()->has('apiKey'))`
- [X] T017 [US2] Add `<input type="hidden" name="section" value="{key}">` to the forms that can come back with a validation error: `_change-password`, `_remove-password` (set a password), the rename forms of `_passkey-row` and `_security-key-row`, and the create form of `_api-keys` under resources/views/app/settings/account/security/ (research R5)
- [X] T018 [P] [US2] Append `->withFragment()` naming the row to every redirect to `settings.security.index` in app/Http/Controllers/App/Settings/Account/Security/{Password,ApiKey,TwoFactor,Session,OtherSession,OAuthConnection,Passkey,RecoveryCode,SecurityKey,Sso}Controller.php
- [X] T019 [P] [US2] Do the same in app/Http/Controllers/App/Auth/SsoController.php, app/Http/Responses/PasskeyConfirmationResponse.php and app/Http/Responses/PasskeyDeletedResponse.php, leaving the `intended()` fallbacks of ConfirmPasswordController and PasswordConfirmationLinkController unchanged
- [X] T020 [US2] Update the `assertRedirect()` of every test in tests/Feature/Controllers/App/Settings/Account/Security/ and tests/Feature/Controllers/App/Auth/ that targets the screen to the URL with its fragment
- [X] T021 [US2] In tests/Feature/Controllers/App/Settings/Account/Security/SecurityControllerTest.php assert the screen renders the three group titles, the disclosure contract (`aria-expanded`, `aria-controls`), and that `old('section')` and a flashed `apiKey` reach the `securityRows(` hook; drop assertions that described the old markup

## Phase 5: User Story 3, be told what is missing (P2)

**Goal**: the protection notice. **Independent test**: password only shows it; adding a passkey hides it.

- [X] T022 [US3] Add `showsProtectionNotice()` to app/ViewModels/Settings/Account/Security/SecurityViewModel.php: true when a password is set, no passkey exists and `usesTwoFactorAuthentication()` is false
- [X] T023 [P] [US3] Test `showsProtectionNotice()` in tests/Unit/ViewModels/Settings/Account/Security/SecurityViewModelTest.php: password only, with a passkey, with two-factor, without a password
- [X] T024 [US3] Render the notice in resources/views/app/settings/account/security/index.blade.php with `x-notice` and two buttons calling `reveal('passkeys')` and `reveal('two-factor')`

## Phase 6: Polish

- [X] T025 [P] Update docs/portal/en/10-your-account-and-security/10-your-password.md ("the **Password** section" becomes the line) and read the other pages of that folder for wording the regrouping makes wrong
- [X] T026 [P] Write the changelog entry under changelog/ with the changelog skill
- [X] T027 Run `php artisan monica:localize`, then have Sonnet subagents translate the new strings into every locale under lang/, then `php artisan monica:localize --check`
- [X] T028 Run the accessibility-reviewer agent on the changed views and resources/js/security-rows.js and fix what it confirms
- [ ] T029 Walk through every row of quickstart.md at https://monica.test/settings/account/security, then run the definition-of-done skill (Pint, PHPStan, `composer test:parallel`, `reuse lint`)

## Dependencies

- T002, T003 → T005; T002 → T006 → T007; T003, T004, T008 to T015 → T016.
- US1 (T006 to T016) → US2 (T017 to T021) → US3 (T022 to T024) → Polish. US3 needs T004's `reveal()` and T016's layout.
- T017 → T021; T018, T019 → T020.

## Parallel examples

- Phase 2: T004 beside T002 and T003.
- US1: T008 to T015 together (one file each).
- US2: T018 and T019 together.
- Polish: T025 and T026 together.

## Implementation Strategy

MVP is US1 plus US2: the regrouped screen with nothing lost. US3 is a separate increment. Commit after each phase passes its tests.

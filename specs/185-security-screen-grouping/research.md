# Research: Security screen grouping

## R1. How the right row is open when somebody comes back

**Decision**: one client rule, two server inputs. The Alpine component opens, in order: the row the server names, else the row the URL fragment names, else none.

- The server names a row in two cases only, because only these put something inside a row that must not stay folded:
  - a form on this screen failed validation and came back through `back()`: every form carries a hidden `section` field, so `old('section')` names its row (validation flashes input, and `section` is not in `dontFlash`);
  - an API key was just created: `session('apiKey')` names `api-keys`, since the key is shown once.
- Every `redirect()->route('settings.security.index')` in the security controllers, `SsoController` (auth) and the passkey responses gains `->withFragment('<row>')`. The status and error flashes are already shown by the global toaster, so the fragment is what satisfies FR-006, not what makes the message visible.

**Rationale**: `back()` returns to the Referer, which never carries a fragment, so fragments alone miss validation errors. A map from error keys to rows in the view model would restate each form's field names a second time.

**Alternatives rejected**: flashing `section` from every controller (touches 30 redirects for a value the URL already carries); one URL per row (that is variant 1b).

## R2. Where the disclosure markup lives

**Decision**: the row header (button, `aria-expanded`, `aria-controls`, state badge) and its region are written once, in `index.blade.php`, inside a `@foreach` over the groups the view model returns. Each row's body is its own partial, `_row-{key}.blade.php`, composing the partials that exist today.

**Rationale**: `.claude/rules/components.md` extracts contract markup at the second file. This screen is the only file using it, so no component yet. A loop keeps one copy of the ARIA contract rather than eight.

## R3. What the view model adds

`SecurityViewModel::groups()` returns the three groups, each with its rows: `key`, `title`, `summary`, `state`, `icon`, `partial`. Row presence (DAV off removes `dav`) and state wording are presentation logic and belong there. `showsProtectionNotice()` answers FR-008: password set, no passkey, `usesTwoFactorAuthentication()` false. Counted states (`2` devices, `3` API keys) are bare numbers, so they need no `trans_choice()`.

## R4. Behaviour without JavaScript and with reduced motion

Regions are hidden with `x-show` plus `x-cloak`, so rows are folded before Alpine starts. The screen needed JavaScript already (every change goes through the confirm-password dialog), so no fallback is built. No transition is used, so reduced motion needs nothing.

## R5. What Alpine Ajax already does

The password form and the API key forms submit with `x-target`, so their errors and a new key replace the element in place and the open row stays open. `old('section')` matters for the forms that reload the page: setting a password, and renaming a passkey or a security key. `passkey.js` navigates to its redirect itself, and a target that differs from the current address only by its fragment would only scroll, so it reloads in that case.

## R6. Copy

Group titles and notes, row summaries and the notice come from the design. Section descriptions of today become the explanation sentence at the top of each unfolded row, so most strings stay. The help centre pages under `docs/portal/en/10-your-account-and-security/` say "under **Two-factor authentication**", which still holds; `10-your-password.md` says "the **Password** section", which becomes "the **Password** line". Each is checked during implementation.

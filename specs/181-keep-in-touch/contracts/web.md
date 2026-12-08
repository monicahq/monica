# Contract: screens

## Routes (`routes/web.php`, one per line, camelCase names)

| Method | Path | Name | Controller |
| --- | --- | --- | --- |
| GET | `vaults/{vault}/keep-in-touch` | `keepInTouch.index` | `VaultKeepInTouchController@index` (needs attention) |
| GET | `vaults/{vault}/keep-in-touch/upcoming` | `keepInTouch.upcoming` | `@upcoming` |
| GET | `vaults/{vault}/keep-in-touch/all` | `keepInTouch.all` | `@all` |
| POST, PUT, DELETE | `vaults/{vault}/contacts/{contact}/rhythm` | `contacts.rhythm.create\|update\|destroy` | `ContactRhythmController` |
| PUT, DELETE | `vaults/{vault}/contacts/{contact}/rhythm/snooze` | `contacts.rhythm.snooze.update\|destroy` | `ContactRhythmSnoozeController` |
| GET, PUT | `settings/account/last-in-touch` | `settings.lastInTouch.index\|update` | `Settings\Account\LastInTouch\LastInTouchController` |

The contact routes are declared before `contacts.show` (its `{page?}` would swallow them). A form sent
from the Keep in touch page carries `return` set to the view it came from (`needs_attention`, `upcoming`, `all`), and the controller redirects there instead of
the contact page; both flash `status`.

## Alpine Ajax targets

| Screen | Target | Replaced after |
| --- | --- | --- |
| Contact | `contact-keep-in-touch` (strip and the Undo notice), `contact-rhythm-button` (header button) | every rhythm form |
| Keep in touch page | `keep-in-touch-tabs keep-in-touch-list` | quick actions, Load more |
| Settings | `last-in-touch-preview` | changing the radio (Alpine only, no request) |

## Contract a view test asserts

- The dialog: a `fieldset` with a `legend`, seven radios named `frequency`, the days input with
  `aria-label`, the live “Next suggested moment” in an `aria-live="polite"` region.
- The strip: a `section` named by its heading; the collapse control carries `aria-expanded` and
  `aria-controls`; the Snooze trigger `aria-haspopup="menu"`, its items `role="menuitem"` with their date.
- The page: `x-tabs` with counts, each row’s name and avatar in one link to `contacts.show`, Turn off
  behind `x-delete-action`.
- A refused control (the user’s own contact) renders `aria-disabled="true"` with `aria-describedby`
  pointing at the policy’s reason (`.claude/rules/policies.md`).
- Settings: three radios named `keep_in_touch_digest`, “Suggested” on weekly, the preview.

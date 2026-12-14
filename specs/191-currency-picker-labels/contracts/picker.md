# Contract: Shared Possessions currency picker

| Option field | Meaning |
| --- | --- |
| `value: string` | Existing lowercase value submitted by the form |
| `code: string` | Uppercase ISO code shown to the user |
| `name: ?string` | Localized name without the ISO code, or `null` when the code is the only label |

The option's accessible name comes from its visible text: code and optional name. Keep the check icon out of that name and expose the selected state through `aria-selected`. Preserve the listbox relationship, active descendant, and focus return on selection or Escape.

Keep the existing hidden field, `currency-chosen` event payload and error association. The placeholder and the empty list link behave as before. The open list can wrap the name without clipping the code or checkmark.

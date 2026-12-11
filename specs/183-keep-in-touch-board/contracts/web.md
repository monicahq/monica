# Web contract: Keep in touch board

| Method | URL | Name | Controller |
| --- | --- | --- | --- |
| GET | `vaults/{vault}/keep-in-touch` | `vaults.keepInTouch.index` | `VaultKeepInTouchController@index` |
| GET | `vaults/{vault}/keep-in-touch/lanes/{lane}` | `vaults.keepInTouch.lanes.show` | `KeepInTouchLaneController@show` (Show more) |
| PUT | `vaults/{vault}/contacts/{contact}/keep-in-touch` | `contacts.keepInTouch.update` | `ContactKeepInTouchController@update` |
| PUT | `vaults/{vault}/keep-in-touch/undo` | `vaults.keepInTouch.undo` | `KeepInTouchUndoController@update` |

`query` filters every lane. A move takes `lane` (a `KeepInTouchLaneEnum` value except `days`) and
answers with the board and the status line; a refusal comes back as an error on the status line.
Wrong vault: 404.

## Accessibility contract (asserted by view tests)

- Each lane is a `<section aria-labelledby>` naming its heading; the count follows the heading.
- Each card has a Move `<button aria-haspopup="menu" aria-expanded>` labelled “Move :name to another
  column”, opening a `role="menu"` of `menuitemradio` with `aria-checked` on the current lane, and a
  `menuitem` link to the contact page. Escape closes it and returns focus to the button.
- Another rhythm, while a card is held over it, shows the refusal sentence in text, not only a style.
- The status line is `role="status" aria-live="polite"`; Undo is a real button.
- The confirmation is `x-modal.warning` with `aria-modal`, its title as label, Keep the rhythm focused first; it opens only for a move from a rhythm to Not decided yet.
- After a move, focus goes to the moved card’s Move button in its new lane.

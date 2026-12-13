# Contract: web

## Routes (`routes/web.php`, next to `contacts.partial.update`)

| Method | Path | Name | Controller |
| --- | --- | --- | --- |
| POST | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.create` | `ContactDeceasedController@create` |
| PUT | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.update` | `@update` |
| DELETE | `vaults/{vault}/contacts/{contact}/deceased` | `contacts.deceased.destroy` | `@destroy` |
| PUT | `vaults/{vault}/contacts/{contact}/reminders/{reminder}/activation` | `contacts.reminders.activation.update` | `ContactReminderActivationController@update` |

Each redirects to `contacts.show` with the flash of spec story 1 or 2; a refusal reopens its dialog with
the errors (`:open`), as `_rhythm-button.blade.php` does.

## Dialogs

Three `x-modal.form` in a new `_deceased.blade.php`, opened from `<button role="menuitem">` items of the
existing `x-actions-menu` (living: Mark as deceased; deceased: Edit death information, Remove deceased
status). Copy is the design’s, Mike replaced by the contact’s name.

| Part | Contract |
| --- | --- |
| Date | a `<fieldset>` with legend “Date of death”, Day and Month `x-select`, Year `x-input` (`inputmode="numeric"`); error linked by `aria-describedby`, `aria-invalid` on the fieldset |
| Preview | `role="status"` line: “4 March 2024 · aged 65”, or “No date. :name will be shown as “Deceased”.” |
| Reminders | one `role="group"` per reminder labelled “What happens to :title”, two `aria-pressed` buttons Keep and Suspend writing a hidden `reminders[uuid]`; Keep all and Suspend all |
| Life event, remembrance | `x-checkbox`; when refused, `disabled` with the reason as its description, not hidden |
| Remove | one checkbox per reminder stopped by the death, “Reactivate “:title””; the remembrance checkbox |

Escape closes and returns focus to the menu trigger; the date controls stay usable at 200% zoom.

## Contact page

The badge `Deceased · 1958–2024 · Aged 66` next to the name (`x-badge`, neutral), a Died fact in
`headerFacts()`, no countdown in `_facts.blade.php`, no `_rhythm-button.blade.php`, and the reminders
block listing stopped reminders after active ones with their reason and a Reactivate form.

## Indicator elsewhere

`isDeceased` beside `isArchived` in `ContactsViewModel::rowFor()`, `SearchViewModel::row()`,
`RelationshipsBlock::row()`, `ImmediateFamilyBlock::rows()`, `FamilyTreeBlock::nodes()` and `subject()`
(with `years`), `RelationshipFormViewModel::candidateNote()` and the life event candidate controllers.
“Current partner” reads “Partner” when every current partner is deceased.

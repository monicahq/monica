# Research: Reminders on the dates of an entity

What the code does on 2026-12-03, and the decisions taken from it.

## What already accepts an entity

| Piece | State |
| --- | --- |
| `Reminder::remindable` morph | Accepts `Contact`, `Entity`, `Group` |
| `SetFieldValues` | Takes an `Entity` record, `reminders` and `keptReminderFieldIds` |
| `DestroyEntity`, `RestoreEntity`, `DestroyTrashItem` | Silence, wake and erase an entity's reminders |
| `NotifyReminderOccurrence` | Reads `remindable?->name`, so the email names any record |
| `WriteAccountExport` | Maps an entity reminder to its uuid |

## What does not

| Piece | Gap |
| --- | --- |
| `Entity` model | No `reminders()` relation |
| `entities/form.blade.php` | Passes `:reminder="null"` |
| `EntityFormViewModel`, `EntityViewModel` | Supply no reminder state |
| Web `EntityController` create and update | Validate no `reminders`, pass none to the action |
| `CreateEntity`, `UpdateEntity` | Take no `reminders` and no `keptReminderFieldIds` |
| `ReminderRow` | `record()` keeps only `Contact|Group`, so an entity row has no name and no link |
| Api `VaultReminderController` | `about` accepts `contact`, `group`; entities filtered out |
| `ReminderResource` | Describes a contact or a group, never an entity |
| MCP `CreateEntity`, `UpdateEntity` | Schema has no `reminders` |

## R1. One reminder block for contacts and entities

Decision: rename `ContactReminderBlock` to `FieldReminderBlock` and type its record `Contact|Entity`.
The only contact specific line is the placeholder, which reads `name`, present on both.

Rationale: it is the object `x-field-reminder` renders, so its name should follow the component, not
the first record that used it.

Rejected: a second `EntityReminderBlock` (two copies of about 200 lines); widening the type and
keeping the old name (the name would lie).

## R2. Web input goes through the same normalisation as contacts

Decision: the web `EntityController` validates `reminders` inline with the rules of
`SaveFieldValuesRequest`, and splits `repeat` into `recurs`, `cadence`, `interval` in one private
method shared by `create` and `update`.

Rationale: the control posts `repeat` as one value (`once`, `yearly:2`); the action reads three.
Rejected: reusing `SaveFieldValuesRequest`, whose field rules are bound to the section in the route.

## R3. The API keeps a reminder it was not told about

Decision: Api `EntityController` copies the `reminders` handling of Api `ContactSectionController`:
same rules, `null` switches a reminder off, and every date absent from `reminders` goes in
`keptReminderFieldIds`. `CreateEntity` and `UpdateEntity` gain both parameters and pass them on.

Rationale: without `keptReminderFieldIds`, `SetFieldValues` deletes the reminder of any date it may
change and was not asked about, so an API update of the name would silently remove a birthday
reminder set on the screen.

## R4. Reading an entity's reminder through the API

Decision: `ReminderResource` gains an `entity` attribute (`id`, `name`) beside `contact` and
`group`; `links.self` stays null for it. `about=entity` narrows the vault list.

Rationale: a field reminder is set and removed through the entity update, so no per entity reminder
endpoint is needed. Rejected: `api/v1/vaults/{vault}/entities/{entity}/reminders` routes (no screen
equivalent, since an entity has no Reminders tab).

## R5. The vault reminder list

Decision: `ReminderRow::record()` returns `Contact|Entity|Group|null`; `recordUrl()` links an entity
to `entities.show`; edit and delete URLs stay null for an entity, as for every field reminder.

# Research: Mark a contact as deceased

## R1. Storing the date

Decision: four columns on `contacts`: `is_deceased`, `deceased_on` (date), `deceased_date_precision`
(`DatePrecisionEnum`: day, month, year) and `deceased_year_is_unknown`. A date without a year is stored
the way a birthday is, with `FieldValue::PLACEHOLDER_YEAR`, precision day and the flag set.

Rationale: `DatePrecisionEnum` is what a life event uses, so the death life event copies the date as is;
the year flag is what a birthday uses, so the remembrance reminder can recur on a day and month alone.
Rejected: three integer columns (a third date convention); a new `DayAndMonth` precision (would appear in
every group and life event precision select). A month alone is refused: “Add a year to go with the month.”

## R2. Suspending reminders

Decision: a fifth `ReminderInactiveReasonEnum` case, `ContactDeceased`, and a matching reversible
`ReminderOccurrenceCancelledReasonEnum` case. Marking runs `DeactivateReminders` once per reminder the user
chose to suspend (subject: the reminder). Removing runs `ReactivateReminders` with that reason for each
reminder the user ticked. Reactivate on the contact page does the same for one reminder.

Rationale: `ReactivateReminders` already filters on the reason, so “do not restore reminders suspended
independently” holds by construction. Reasons do not stack: a rule already stopped keeps its first reason.

## R3. Keep in touch and birthdays

Decision: `ContactPolicy::keepInTouch()` refuses a deceased contact; `KeepInTouchList::schedules()` and
`KeepInTouchBoard::lanes()` add `is_deceased = false`; the rhythm row is not touched, so removal brings it
back. `VaultReminderDates::birthdaysWithoutAReminder()` leaves deceased contacts out, and
`ContactViewModel::birthdayLine()` shows no countdown for them.

Rationale: no birthday wish exists outside reminders; delivery already stops on an inactive rule through
`ReminderOccurrence::isStillWarranted()`, so a kept reminder still fires and a suspended one cannot.
Rejected: deleting or snoozing the rhythm (loses or invents data).

## R4. Remembrance reminder, and one operation

Decision: a manual yearly reminder named “Anniversary of :name’s death”, created by the mark action;
the contact keeps its id in `remembrance_reminder_id` (null on delete). Editing the date moves its
`starts_on` through `UpdateReminder`; clearing day or month deactivates it with reason `ContactDeceased`
and says so in the edit dialog.

Rationale: the brief asks that the dedicated reminder follow the date, which needs to know which one it
is; guessing from its name is what the brief forbids. Each of the three actions wraps its work, the
existing actions included, in one `DB::transaction()` (FR-003).

## R5. Death life event

Decision: the mark action calls `CreateLifeEvent` for the contact with the chosen or newly created type
(`CreateLifeEventType`) and `userWasThere: false`, which is what keeps Last in touch still
(`CreateLifeEvent.php:195`), then sets `date_precision` as the Monica 4 importer does. Linking an existing
event writes nothing. Offered only when a year is known, since a life event needs one.

## R6. Contact list filter

Decision: a query string parameter `deceased` (`living`, `deceased`, absent for all), orthogonal to the
grouping, the way `categories[]` is. Rejected: a grouping case (would be exclusive with Favourites).

## R7. Export and import

Decision: the export writes the four contact columns and each reminder’s `inactive_reason`. The import
writes them back through a new `deceased` item ranked after `archive`, which sets the columns and
deactivates the reminders whose reason was `contact_deceased`. The Monica 4 reader adds the same item
from `is_dead` (with or without `deceased_date`), next to the death life event it already writes.

## R8. Accounts already imported

Decision: a backfill migration marks a contact deceased when an import ledger row of kind `life_event`
with no `source_uuid` points at an imported life event (`created_from = import`) whose type has no `key`
and is named as the importer names death in any shipped locale (`MonicaFourVocabulary::natureName('death')`);
the event’s date becomes the date of death. Nothing else marks anybody.

Rationale: the ledger keeps no nature (`payload` is cleared once written), and those rows are only ever
death or first meeting; the type name tells them apart. A type renamed since the import is missed, which
errs on the side the brief asks for. `is_dead` without a date left no trace and cannot be recovered.

## R9. Flag

Decision: none, since the feature ships in one pull request. If it is split, the first part adds a
`deceased-contacts` flag shipping off (`.claude/rules/flags.md`).

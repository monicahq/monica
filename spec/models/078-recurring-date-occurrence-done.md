# 078. RecurringDateOccurrence

**Status:** exists (`app/Models/RecurringDateOccurrence.php`), written when a value is saved and moved on every night
**Spec:** 13, specs/199-alternative-calendar-systems

## What it is

One Gregorian day on which a recurring date written in another calendar comes round. A lunar birthday on the 15th day of the first month falls on 20 February 2027 and on 9 February 2028; each of those days is one row.

The database can read the month and the day of a Gregorian date straight from its column, which is how a smart list finds "birthdays this month". It cannot work out a lunar, Hebrew, Islamic or Persian day, so those days are written down ahead of time and a filter reads them like any other column.

## Fields

```
id                          int                             primary key
account_id                  int                             account of the value
vault_id                    int                             vault of the value, so a filter stays inside it without a join
field_value_id              int                             the recurring date written in another calendar
occurs_on                   date                            one Gregorian day it falls on
```

## Relationships

- `belongsTo` [Account](001-account-in-progress.md), [Vault](007-vault-in-progress.md)
- `belongsTo` [FieldValue](022-field-value-done.md)

## Rules

- Only a recurring date in another calendar than the Gregorian one, holding a month and a day, has rows. A Gregorian date is filtered from its own column.
- The rows cover the first day of yesterday's month to 400 days ahead (a reader west of the server can still be on yesterday), so "occurs this month" also finds the days of the month already gone, and "in month M" reaches the next month M to come.
- Saving the value replaces all its rows (`ProjectRecurringDateOccurrences`). The job `ExtendRecurringDateOccurrences` projects every such value again each night at 02:40, which moves the window on.
- Deleting the value or its vault deletes its rows.
- The rows are derived and never edited: nothing reads them but the filters, and they can always be rebuilt from the value.

## Decisions taken while building it

- **A projection rather than a calculation at read time.** A smart list pages and counts in SQL; working out the days in PHP would mean loading every value of the vault to show twenty contacts.
- **Independent of reminders.** A date nobody asked to be reminded of still has to show up in "birthdays this month", so the projection does not reuse `reminder_occurrences`.

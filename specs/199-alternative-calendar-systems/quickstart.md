# Quickstart: proving it works

Prerequisites: the branch checked out, `composer install`, `bun install`. Dates below assume today is 17 December 2026.

## Automated

```bash
php artisan test --compact --filter=Calendar      # every calendar against its reference fixture, both ways
php artisan test --compact --filter=ReminderSchedule
php artisan test --compact --filter=FilterDates
composer test:parallel                            # whole suite, Gregorian non-regression
```

The suite runs on SQLite, MySQL, MariaDB and PostgreSQL in CI; the occurrence filters must pass on all four.

## By hand

1. Open a contact, edit Personal information, choose Use another calendar under Birthday, pick Chinese, tick I do not know the year, pick the 1st month and day 15. The line under the control reads next on 20 February 2027 (Hong Kong Observatory). Save: the page shows “15th day of the 1st month”, “Chinese calendar”, “Next birthday 20 February 2027”.
2. Same contact, Hebrew instead, year 5784, month Adar I, day 30: saved. Year 5785 (no Adar I): the form refuses with a sentence.
3. Add a yearly reminder to the Chinese birthday. The contact's reminders panel lists 20 February 2027 as the next deadline; `reminder_occurrences` holds it when it is inside the 90 day window.
4. Change the calendar of that birthday to Hebrew: the form asks for the date again (the year was unknown). Enter it; the old deadline is cancelled, a new one appears, past answers stay.
5. Put a weekly reminder on a Gregorian date, then switch that date to Persian: the rule is shown quiet with its reason. Switch back to Gregorian: it fires again.
6. Smart list with Birthday occurs within the next 90 days: the Chinese birthday is listed, the count includes it, the page paginates as before.
7. Subscribe a phone to the vault's dates calendar: the birthday appears on 20 February 2027 and on each following year's day up to 2030, not on a Gregorian yearly rule.
8. Sync the card over CardDAV: no `BDAY` for the yearless lunar date, one `X-MONICA-CALENDAR-DATE`. Edit the phone number on the device and sync back: the birthday is unchanged.
9. Export the account, import it into a new account: the value, its calendar, its leap flag and its reminder are back.
10. Through the API: `GET api/v1/calendars/chinese/years/2025` lists twelve months and a leap 6th; `GET api/v1/calendars/chinese/occurrences?month=1&day=15` answers `2027-02-20`.

Expected: every step as written, with no Gregorian date anywhere in the vault changed.

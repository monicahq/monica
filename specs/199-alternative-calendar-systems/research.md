# Research: Alternative calendar systems for recurring dates

Each entry: decision, rationale, alternatives rejected. Prototype scripts ran on PHP 8.5.11 and ICU 78.1 on 2026-12-17.

## R1. ICU is not an authority for the Chinese calendar

**Finding**: every day of the Hong Kong Observatory conversion tables 1901 to 2100 (`T{year}e.txt`, 2474 month starts) against ICU 78 `@calendar=chinese`: 15 month starts differ. Three leap months are misplaced (1917, 1922, 1987, ICU puts the leap after the wrong month) and twelve months start a day apart, among them 2027-02-06 (New Year), 2030-02-03, 2057-09-28 and 2070-03-12. ICU also changed what its Chinese extended year means between versions, and the Docker images build against whatever ICU the distribution ships.
**Decision**: the Chinese, Korean and Umm al-Qura calendars read their own table (R2), never ICU. ICU stays for the arithmetic calendars (R3).
**Rejected**: ICU with a list of corrections (a correction list is only as complete as the last comparison, and moves with ICU); a lunar library from Packagist (astronomical code at run time, where a table is checked once).

## R2. The tables and where they come from

**Decision**: a table calendar stores, per year, the day it starts, which months have 30 days and which is doubled; a script writes it once from the fixture and the test walks the fixture end to end. Every source is reusable by an AGPL project run as a paid service, and declared in `REUSE.toml`.

| Calendar | Table source (licence) | Range | Cross-check | Agreement |
| --- | --- | --- | --- | --- |
| Chinese | sxtwl, 寿星天文历 (BSD-3-Clause) | lunar 1901 to 2100 | Hong Kong Observatory tables, locally | 2474 of 2474 month starts |
| Korean | korean_lunar_calendar, KASI data (MIT) | lunar 1900 to 2050 | ICU dangi | ICU differs on 2017-02-26 |
| Islamic Umm al-Qura | hijridate, official publications and KACST (MIT) | 1365 to 1500 AH, 1945-12-05 to 2077-11-16 (the table holds 1343 on, but 1343 to 1364 have months of 28 and 31 days) | ICU | ICU differs on 740 of 1896 months, all outside 1420 to 1449 AH |

The Observatory forbids commercial reuse of its tables without written authorisation, so its files are never committed; they only confirmed sxtwl. KASI's own open data is labelled “no restriction” with attribution.
**Rejected**: the Observatory's tables as fixtures (their terms); extending Korean past 2050 from Chinese data (Chinese and Korean differ on some days in about 80 years of 1900 to 2100).

## R3. The ICU calendars

| Calendar | Reference fixture (licence) | Range | Agreement with ICU 78 |
| --- | --- | --- | --- |
| Hebrew | convertdate, *Calendrical Calculations* (MIT), 216 dates | 1900 to 2100 | 216 of 216 |
| Islamic civil | convertdate (MIT), 216 dates | 1900 to 2100 | 216 of 216 |
| Persian | Center for Calendar and Geophysics, University of Tehran, via persiancalendar (CC0) | 1206 to 1498 SH | 293 of 293 New Years |

## R4. Numbering, independent of ICU

**Decision**: a month is its ordinal among the calendar's ordinary months plus a leap flag; a year is the calendar's conventional number.
- Chinese and Korean: the Gregorian year the lunar year starts in, which is how a lunar birth date is written in both countries. Leap 4th month is month 4, leap.
- Hebrew: Tishri is 1, Adar 6, Elul 12; Adar I is month 6, leap, and Adar II is the ordinary 6. ICU's thirteen indices are converted at the boundary.
- Islamic and Persian: 1 to 12, never leap.
**Rejected**: storing ICU's fields (the Chinese extended year changed meaning in a recent ICU release, and Hebrew has thirteen slots).

## R5. Recurrence customs (spec FR-025)

| Calendar | Leap month missing that year | Day missing that month |
| --- | --- | --- |
| Chinese, Korean | the ordinary month of the same number | 30 becomes 29 |
| Hebrew | Adar (ordinary year) is kept in Adar II of a leap year; Adar I and Adar II fall in Adar of an ordinary year | 30 Heshvan, 30 Kislev, 30 Adar I become the next month's 1st |
| Islamic, Persian | none | 30 becomes 29 (Esfand 30 in an ordinary year included) |

The original date keeps its leap month. In later Chinese and Korean years, the anniversary falls in the ordinary month even if that year has both. There is one occurrence per calendar year.

## R6. Where the calendar layer lives

**Decision**: `app/Contracts/CalendarSystem.php` declares the operations; `CalendarSystemEnum` is the registry (`->system()`); the classes are flat in `app/Helpers`, next to `Birthday`, `ReminderSchedule` and `FilterDates`, which call them. Adding a calendar is an enum case, a class, its translations and its tests (spec FR-036).
**Rejected**: `app/Calendars` (a new top-level folder needs a constitution amendment); a separate `CalendarRegistry` (the enum already enumerates and resolves).

## R7. Filtering occurrences in SQL

**Decision**: a table of the coming days of each non-Gregorian value, from the first day of yesterday’s month to 400 days ahead, written when the value is saved and extended by a daily job; filters keep today's month and day SQL for Gregorian values and ask this table for the others. Four hundred days covers the longest lunisolar year (385 days) plus the furthest “next month M” (spec FR-030), so a wider window matches every value with a known day and month, as it does for Gregorian ones today.
**Rejected**: reading reminder occurrences (the spec forbids it, and only dates with a rule have them); computing in PHP and paginating by hand (breaks counts and the time budget of spec 186); a stored next date per value (one day cannot answer “in month M”).

## R8. CalDAV

**Decision**: a non-Gregorian value is exported as one all-day event per occurrence, from the start of last year to the end of four years ahead, each with its own `UID` (`{contact}-{value}-{calendar}-{calendarYear}`). A corrected day keeps its event. Two Islamic dates in one Gregorian year have distinct calendar years and event IDs. The collection's sync token is never older than 1 January of the current year, so a device holding last year's token is sent those events again and told which years left.
**Rejected**: `RSCALE` (RFC 7529; no evidence any client used with Monica supports it, and a client that ignores it shows a Gregorian yearly event on the wrong day); one event with `RDATE` (all-day `RDATE` support across clients is unverified, and the separate events need no client feature at all).

## R9. vCard

**Decision**: `BDAY` or `X-ABDATE` keep the Gregorian equivalent when it exists and are left out otherwise; each non-Gregorian value adds `X-MONICA-CALENDAR-DATE;X-MONICA-FIELD=<key>:<calendar>,<year>,<month>,<leap>,<day>`, with empty parts for an unknown year or an unknown month and day. On a card coming back, a changed Gregorian date is converted into the stored calendar, an unchanged one changes nothing, and the extension restores a value the card holds no date for.
**Rejected**: `CALSCALE` on `BDAY` (RFC 6350 registers only `gregorian`, and clients would read the date as Gregorian). No real Apple Contacts card with a lunar birthday was available for T003. The Apple-specific format remains unsupported.

## R10. Wording

**Decision**: calendar names, month names and the date pattern are Monica's translation keys, in all 33 locales, never ICU's output (English CLDR names the Chinese leap 2nd month “Second Monthbis”, and its text changes with ICU versions, which tests would chase). The Chinese locale writes 正月 and 腊月 through those keys.
**Rejected**: `IntlDateFormatter` per locale.

## R11. Smaller points

- `IntlCalendar::set()` with more than two arguments is deprecated on PHP 8.4: use `setDate()`.
- The reminder's `inactive_reason` is a string column, so the new reason needs no migration.
- A yearless Gregorian 29 February currently becomes 1 March over CalDAV in an ordinary year (`ICalendarWriter::dateOf`); fixed in the same change, since that method is rewritten anyway.
- Life events drop the unknown year flag outside repeaters (`CreateLifeEvent`, `UpdateLifeEvent`); the calendar keys travel the same plumbing, so both are fixed together.

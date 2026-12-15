# Quickstart: Save a date whose year is unknown

Run `bun run build`, sign in, and open a contact whose template has a birthday.

| # | Do | Expect |
| --- | --- | --- |
| 1 | Edit the birthday, tick **I do not know the year** | Month and day appear, the date disappears |
| 2 | Pick January and 20, save | Saved; the page shows 20 January, no age |
| 3 | Edit again | Box ticked, January and 20 chosen, no year anywhere |
| 4 | Save unchanged | Still 20 January, no year |
| 5 | Pick April, try 31 | 31 cannot be chosen |
| 6 | Pick February | 29 is offered, saves |
| 7 | Pick a month, leave the day empty, save | The browser asks for the day |
| 8 | Make the field required, tick the box, give month and day, save | Saved |
| 9 | Type 12/03/1980, tick the box | March and 12 chosen |
| 10 | Type 12/03/1980, tick, pick April, untick | 12/04/1980; on a date saved without a year, unticking leaves it empty |
| 11 | Turn on a yearly reminder with the box ticked | The next date is announced in the coming year |
| 12 | Repeat 1 to 4 on one row of a repeatable list of dates, an entity, a life event | Same |
| 13 | Keyboard only, then a screen reader | Box, month and day reachable and announced with their labels |

Then `php artisan test --compact tests/Feature/Views/Components/FieldInputTest.php`, and
`composer test:parallel` since a shared component changes.

# Quickstart: check life events that last several days

## Automated

```bash
php artisan test --compact tests/Unit/Actions/CreateLifeEventTest.php tests/Unit/Actions/UpdateLifeEventTest.php \
  tests/Unit/Actions/RecountsLifeEventsTest.php tests/Unit/Jobs/RecordLastInTouchOfTheDayTest.php
php artisan test --compact --filter 'LifeEventController|TimelineBlock|GroupHistory|ContactMarkdown|LifeEventFormBlock|McpToolListSize'
composer test:parallel
php artisan monica:localize --check
```

## In the browser

Sign in to a vault holding Jan and a group with two members. Do steps 1 to 3 with the keyboard alone as well.

1. **Record.** On the dashboard, on Jan's page and on the group page, choose **Add an end date** and pick a day three days after the start. Expect "4 calendar days", then one entry with both dates and "4 days".
2. **Refuse.** Set the end before the start and save. Expect the error under the end date and everything typed still there.
3. **Correct.** Edit the event: the end date is open. Choose **Remove**: the focus goes to **Add an end date**. Save: the event is on a single day.
4. **Under way.** Record a period from yesterday to tomorrow. The dashboard lists it under Past, with "Happening now".
5. **Across years.** Record December 30 to January 2. Both years are written, under the first.
6. **Duration.** Add 3 days to a period of 5 days. Jan's timeline shows "5 days" and "Duration: 3 days". Edit: the form shows 3 and days.
7. **Widths and direction.** Repeat the reading on a phone width, at 200% zoom and in Arabic.

## Last in touch

In `php artisan tinker`, travel day by day over a trip recorded ahead of time and run `new RecordLastInTouchOfTheDay()->handle()` each day. Expect the dates of [User Story 3](./spec.md).

## API

Send the body of [the contract](./contracts/interfaces.md) with a type and a participant, then update with only `title`, with `"ended_on": null`, and with only `happened_on` set after the end. Expect the end kept, removed, and a 422 on `ended_on`.

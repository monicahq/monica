# Quickstart: proving smart lists work

## Automated

```bash
php artisan test --compact tests/Unit/Helpers/FilterQueryTest.php      # semantics per criterion, R5
php artisan test --compact tests/Unit/Helpers/FieldIdentityTest.php    # brief §18, one test per row
php artisan test --compact --filter=SmartList
composer test:parallel                                                  # the whole suite, three drivers in CI
```

## By hand, in a seeded vault (Dunder Mifflin)

| # | Do | Expect |
| --- | --- | --- |
| 1 | Smart lists, New, name “Reconnect”, Template is any of Friend, Family; Last in touch more than 90 days ago | Preview counts as you type; Save puts it in the sidebar with its count |
| 2 | Leave a condition without a value | Preview says one unfinished condition is left out; Save is refused with the reason |
| 3 | In the Friend template, rename Birthday to Date of birth and publish | “Upcoming birthdays” still lists Pam, still on the older version |
| 4 | Change the type of a field a list uses, publish, move every contact | The list is on hold and names the field and the change |
| 5 | Address city is not Scranton, for Dwight with Scranton and Stamford | Dwight is not listed |
| 6 | Birthday occurs within the next 30 days, Kevin born 12 December, year unknown | Kevin is listed; Birthday is before 2000 does not list him |
| 7 | Relationship has, type Colleague, contact Michael, status current | Only contacts with that one relationship |
| 8 | Keyboard only: build a group of two conditions, move one up, save | Every control reachable, focus visible, counts announced |
| 9 | API key without `sensitive-fields`: `GET …/smart-list-criteria` | No sensitive field listed; reading a list using one answers 403 |
| 10 | Delete the list after the confirmation | Contacts unchanged |

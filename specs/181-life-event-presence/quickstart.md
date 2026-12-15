# Quickstart: Make “I was there” decide whether the user took part

## Tests

```bash
php artisan test --compact tests/Unit/Actions/CreateLifeEventTest.php tests/Unit/Actions/UpdateLifeEventTest.php
php artisan test --compact tests/Unit/Policies/ContactPolicyTest.php tests/Unit/Policies/PolicyCoverageTest.php
php artisan test --compact tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php
php artisan test --compact --filter=LifeEvent tests/Feature
composer test:parallel
```

## By hand, as Michael in a vault with Jim and Pam

1. On Jim’s page, record a lunch with the switch on: Michael’s page lists it, “With Jim”; the dashboard
   reads “With Jim and you”.
2. Edit it, switch off: it leaves Michael’s page; the dashboard reads “With Jim”.
3. On Jim’s page, search Michael in **Who else was there**: not offered. Same on the dashboard.
4. On Michael’s page, open the form: the switch is on and unavailable, with its reason.
5. On the dashboard, choose nobody, switch on, save: “With you”, and the event is on Michael’s page.
6. Send the API a create on Michael’s own contact with `user_was_there: false`: 422.
7. Run the rows of the table in [spec.md](spec.md), User Story 2, and compare each line.

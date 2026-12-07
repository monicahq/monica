# Quickstart: Name the user last on a timeline when they were there

## Automated

```bash
php artisan test --compact tests/Unit/ViewModels/Vaults/ContactTimelineBlockTest.php tests/Unit/ViewModels/Vaults/DashboardTimelineBlockTest.php tests/Unit/ViewModels/Vaults/DashboardTimelineBlockBenchmarkTest.php
```

```bash
php artisan test --compact tests/Feature/Controllers/App/Vaults/ContactLifeEventControllerTest.php tests/Feature/Controllers/App/Vaults/VaultControllerTest.php
```

```bash
php artisan monica:localize --check
```

## By hand

In a vault with Jim, Dwight and your own contact:

| Recorded on | People | I was there | Jim’s timeline | Dashboard |
| --- | --- | --- | --- | --- |
| Jim | Dwight | on | With Dwight and you | With Jim, Dwight and you |
| Jim | Dwight | off | With Dwight | With Jim, Dwight |
| Jim | nobody else | on | With you | With Jim and you |
| Jim | nobody else | off | no line | With Jim |
| Jim | your own contact | on | With you (once) | With Jim and you |
| Jim | your own contact | off | With (your name) | With Jim, (your name) |

On your own contact’s page, an event with the switch on does not name you a second time.
Switch the locale to German and French and read the same lines.

# Quickstart: Security screen grouping

## Automated

```bash
php artisan test --compact tests/Unit/ViewModels/Settings/Account/Security tests/Feature/Controllers/App/Settings/Account/Security
composer test:parallel
```

## By hand, at https://monica.test/settings/account/security

| Do | Expect |
| --- | --- |
| Open the screen as an account with a password, no passkey, two-factor off | Three groups, every row folded, the protection notice at the top |
| Choose "Add a passkey" in the notice | Passkeys row unfolds and takes focus |
| Submit the password form with a wrong current password | Password row unfolded, error under the field |
| Create an API key | API keys row unfolded, the new key shown |
| Open `/settings/account/security#api-keys` | API keys row unfolded and in view |
| Sign out another device | Toast shown, URL ends in `#devices`, devices row unfolded |
| Tab through the rows, Enter and Space on each | Each toggles; a screen reader announces expanded or collapsed |
| Zoom to 200% | No row content clipped or overlapping |

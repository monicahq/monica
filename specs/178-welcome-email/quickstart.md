# Quickstart: Welcome email after sign up

## Automated

```bash
php artisan test --compact tests/Unit/Notifications/WelcomeTest.php tests/Unit/Actions/CreateAccountTest.php
php artisan monica:localize --check
```

## By hand

With a queue worker running and mail going to a local catcher or the log:

1. Sign up with French as the language. After five minutes, the mail catcher holds one email,
   “Bienvenue dans Monica !”, and `/settings/account/logs/emails` lists it.
2. Follow the guide link: it opens `/docs/en` on the same instance.
3. With `MONICA_SUPPORT_ENABLED=true` and an active administrator, the support link opens
   `/support/requests/new`. With support off, the email has no support paragraph.
4. Sign up again and delete the account within five minutes: nothing arrives.

# Quickstart: Thank you email after paying for full access

## Automated

```bash
php artisan test --compact tests/Unit/Notifications/AccessUnlockedTest.php tests/Unit/Actions/RestoreAccessTest.php tests/Unit/Actions/RecordSubscriptionTest.php tests/Unit/Actions/SettleOrderTest.php
```

```bash
php artisan monica:localize --check
```

## By hand, with Stripe in test mode

Prerequisites: Stripe test keys in `.env`, `stripe listen --forward-to` pointing at the Cashier
webhook route, a queue worker running, and mail caught locally.

1. On an account on the free offer, with English as its language, subscribe monthly with a Stripe
   test card. Expect one email, subject “Thank you for supporting Monica!”, with the thanks, the line
   saying the subscription has started, the billing button, the support sentence and the sign off.
2. On another free account, with French as its language, buy lifetime access.
   Expect one email, subject “Merci de soutenir Monica !”, saying access is yours for good.
3. In the Stripe dashboard, resend the `checkout.session.completed` event for step 2. Expect no
   second email.
4. Change the subscription from step 1 between monthly and annual. Expect no email.
5. Open the account's list of emails sent: each email from steps 1 and 2 appears once, as the full
   access email.

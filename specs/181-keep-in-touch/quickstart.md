# Quickstart: validate Keep in touch

## Automated

```bash
php artisan test --compact --filter='Rhythm|KeepInTouch|NotificationPreference|ContactPolicy|McpCatalogue|McpCompartment|ApiDocsViewModel|RouteProtection'
php artisan test --compact
php artisan monica:localize --check
vendor/bin/phpstan analyse --memory-limit=2G
```

## By hand, in a seeded vault (`composer run dev`)

1. Open a contact with a past qualifying life event. Press **Keep in touch**, pick **Every month**: the
   dialog shows Last in touch and the next date before saving. Confirm. Compare with `design/Flow2` and
   `design/Flow3`. Collapse the strip, reload: it stays collapsed (`design/Flow4`).
2. Pick **Every N days** with 0, then with 45: the first is refused, the second gives Last in touch + 45.
3. Open the user’s own contact: the button is disabled, its reason announced.
4. Set a contact’s Last in touch two months back (record a life event dated then, **I was there** on).
   It reads “It’s been a while”, the Snooze menu shows four choices with dates (`design/Snooze2`).
   Snooze one week: “Snoozed until …”, an Undo notice (`design/Snooze3`). Undo.
5. Open **Keep in touch** in the vault navigation: check the three tabs, their counts, their order, the
   empty states, and each quick action, Turn off asking first.
6. Open the dashboard: the Keep in touch tab lists at most five, the total and the link. Turn every rhythm
   off: the tab disappears.
7. In **Settings › Last in touch** pick Weekly: the preview updates. Then run:

   ```bash
   php artisan tinker --execute 'App\Models\NotificationPreference::query()->update(["keep_in_touch_digest" => "daily", "digest_time" => now()->format("H:00")]);'
   php artisan schedule:test --name='App\Jobs\SendKeepInTouchDigests'
   ```

   One email in the mail log, grouped by vault; the account’s Emails sent lists it. Run again: nothing.
8. Repeat 1, 4 and 5 through the API (`contracts/api.md`) and through an MCP client: same contacts, order
   and dates.
9. Check every screen in dark mode, at 375 px wide, with the keyboard alone and VoiceOver.

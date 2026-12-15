# Quickstart: check Sentry metrics and profiling

## In the suite

```bash
PAO_DISABLE=1 php artisan test --parallel --compact
```

Expected: green, including `MeasurementTest` and the count assertions added to the tests of each site in [research.md](research.md) R4.

## By hand, against a Sentry project

Needs a Sentry project address and the project's image, which carries the profiler.

1. Set in the environment:

   ```text
   SENTRY_LARAVEL_DSN=<the project address>
   SENTRY_TRACES_SAMPLE_RATE=1
   SENTRY_PROFILES_SAMPLE_RATE=1
   ```

2. Build and start the image, then sign in and load any page.
3. In Sentry, open the request under Traces. Expected: a profile is attached (SC-004).
4. In Sentry, open Metrics. Expected: `sign_in` shows one unit with `outcome: accepted`.
5. Do each remaining thing of FR-001 once: create an account, send yourself a magic link, call one MCP tool, export the account, export a contact as vCard, delete the account. Expected: one more unit on each measurement.
6. Open any metric and list its attributes. Expected: no address, name, identifier or text somebody wrote (FR-003).

## Without Sentry

1. Remove `SENTRY_LARAVEL_DSN` and repeat step 5.
2. Expected: every action succeeds and Sentry receives nothing (FR-005).

## Without the profiler

1. Run on a PHP without Excimer, with both shares set to 1.
2. Expected: pages load normally and no profile reaches Sentry (story 2, scenario 3).

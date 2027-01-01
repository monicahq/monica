# Quickstart: Getting started checklist

Run the suite with `php artisan test --compact --filter=GettingStarted`, then the whole suite, since two shared layouts change. The scenarios below need a person looking at the screen.

## Prepare

Start the application and a queue worker, and register a new account. Keep a second account created before the migration, with contacts and a relationship.

## Scenarios

| # | Do | Expect |
| --- | --- | --- |
| 1 | Press Let me in on the new account | The dashboard of the Personal vault, panel expanded, "0 of 8 completed" |
| 2 | Complete the eight steps from the panel | The count rises after each, without a reload, then "You're all set!" |
| 3 | Pick step 4 with no contact but Me | The new contact form, then the Keep in touch board once saved |
| 4 | Pick step 3 with the queue worker stopped, on another new account | The screen saying the types are being prepared |
| 5 | Create an empty note, then write in it | Step 6 open, then completed |
| 6 | Publish the default contact template unchanged, then with a new field | Step 8 open, then completed |
| 7 | Minimize, then sign in from another browser | Still minimized |
| 8 | Close, open several screens, then Preferences | No panel anywhere, and the switch is off |
| 9 | Open the older account | No panel, and the list of vaults as before |
| 10 | Turn the guide on there | Steps 1 and 2 completed |

## Look

Check the panel expanded, minimized and completed, in light and dark, at 1280 and 390 pixels, at 200 per cent zoom and in Arabic:

- a screen with a save bar (a contact being edited) and the contact list with its bulk actions: every control stays reachable;
- a message appearing and a dialog open: both are above the panel;
- keyboard alone: every step, Minimize, Expand and Close are reached, and focus is never lost;
- the admin space, the marketplace, the documentation and a printed page: no panel.

# Quickstart: Keep in touch board

1. `php artisan migrate`, sign in, open a vault that shows people with about thirty contacts.
2. Navigation: Keep in touch sits above People and opens the board; compare it with
   `design/Main.dc.html` side by side.
3. Drag a person from Not decided yet to Every month: the badge, the status line and Undo appear;
   their contact page shows Every month. Undo: they are back, unchanged.
4. Snooze someone on their page, then drag them to Every week: the snooze is gone.
5. Drag someone with a rhythm to Not decided yet: the dialog of `design/States.dc.html` (4)
   appears. Keep the rhythm changes nothing; Stop keeping in touch moves them. Undo restores the
   rhythm, its start and its snooze.
6. Hold a card over Another rhythm: the refusal sentence shows; dropping changes nothing.
7. Keyboard only: Tab to a Move button, pick a lane, Escape closes the menu, focus follows the card.
8. At 390 px: chips per lane, Move per card (`design/Phone.dc.html`).
9. Type in Filter people: every lane and count narrows. Show more on Not decided yet adds 20.
10. API: read `…/keep-in-touch/lanes/monthly` and its `meta.counts`; ask an assistant to list the
    Every month lane.
11. `php artisan test --compact` for the files in the plan, then the `definition-of-done` skill.

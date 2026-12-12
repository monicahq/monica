# Quickstart: Mark a contact as deceased

## Run

```bash
php artisan migrate
php artisan test --compact --filter=Deceased
php artisan test --compact
bun run build
```

## Check by hand, against `design/Mark as Deceased.dc.html`

1. A contact with a birthday reminder, a manual reminder, a reminder on another date field and a rhythm.
   **Mark as deceased** with 4 March 2024: the birthday row reads Suspend, the others Keep.
2. Tick the life event (type Death) and the remembrance, confirm. The flash, the badge “Deceased ·
   1958–2024 · Aged 65”, no countdown, no Keep in touch button, the event on the timeline, Last in touch
   unchanged, the birthday reminder listed as suspended with its reason.
3. The board, the dashboard and the vault reminders no longer show the contact or the birthday; the
   remembrance and the kept reminders still appear.
4. **Edit death information** to 5 March: the remembrance moves. Clear the day: the dialog warns it will
   no longer recur.
5. **Remove deceased status**: only reminders stopped by the death are offered; the rhythm is back.
6. Relationships, immediate family, family tree, contact list (filter All, Living, Deceased), search and
   the relationship picker show the indicator.
7. The same three transitions through the API and through MCP; export, import into a new account,
   compare.
8. Keyboard only, then VoiceOver, through the three dialogs.

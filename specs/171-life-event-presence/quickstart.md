# Quickstart: validate the feature

## Automated

```bash
php artisan test --compact --filter='LifeEvent|LastInTouch|RecordLastInTouchOfTheDay|Switch|FieldInput'
```

Then the whole suite, since `x-switch`, `x-field-input`, `x-input`, `x-select`, `x-textarea` and
`x-label` change (`.claude/rules/components.md`):

```bash
php artisan test --compact
```

```bash
php artisan monica:localize --check
```

## By hand, in the browser

Seed a vault with Jim, Dwight and Pam, all with no life event.

1. **The reporter's case (US1).** Jim's page, **Add a life event**, type Argument, add Dwight. **I was
   there** is off and reads “No, someone told me about it”. Save. Last in touch on Jim and Dwight:
   unchanged.
2. **Counting (US1).** Jim's page, type Meal, turn **I was there** on: the row turns green and reads
   “Yes, I took part in this meal”. Save. Last in touch on Jim: today.
3. **A type that does not count (US1).** Type Move, switch on. Save. Last in touch: unchanged.
4. **Correcting (US2).** Edit the Meal, switch off, save. Last in touch on Jim goes back to nothing.
5. **Dashboard (US4).** Vault dashboard, **Add a life event**: choose a type, then **Add yourself**
   or **Add someone** in **Who was there**; nobody is chosen before.
6. **Refused form.** Submit with an empty date after turning the switch on: the panel comes back with
   the switch on.
7. **Design (US3).** Open block 3a of `design/meal-entry-options.dc.html` next to the details step,
   light and dark, at 1280px and at 375px. The only accepted differences: the switch starts off, the
   tile's tint (research R7), and product labels instead of the Meal sample text.
8. **Keyboard.** Tab to the switch, press Space: it changes, and the screen reader says “I was there,
   switch, on”.

## API

```bash
curl -s -X POST "$APP_URL/api/v1/vaults/$VAULT/life-events" \
  -H "Authorization: Bearer $TOKEN" -H 'Content-Type: application/json' \
  -d '{"life_event_type":"'$TYPE'","happened_on":"2026-11-11","participants":["'$JIM'","'$DWIGHT'"],"user_was_there":false}'
```

Expect `201` with `data.attributes.user_was_there` false, and Last in touch unchanged. The same body
without `user_was_there` returns true and moves Last in touch.

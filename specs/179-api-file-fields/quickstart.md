# Quickstart: proving file fields across the API

## Automated

```bash
php artisan test --compact tests/Unit/Actions/SetFieldValuesTest.php \
  tests/Feature/Controllers/Api/ContactSectionControllerTest.php \
  tests/Feature/Controllers/Api/LifeEventControllerTest.php \
  tests/Feature/Controllers/Api/GroupLifeEventControllerTest.php \
  tests/Feature/Controllers/Api/EntityControllerTest.php \
  tests/Feature/Controllers/Api/LifeEventFileContentControllerTest.php \
  tests/Feature/Controllers/Api/EntityFileContentControllerTest.php
composer test:parallel
```

## By hand, against a local instance

Prerequisites: an API key of the example account, a vault with a contact whose template has a section
holding an image field, and a life event type with an image field. Read the field ids from
`GET vaults/{vault}/contacts/{contact}/pages` and `GET life-event-types/{type}/fields`.

1. **Section, upload** (US1): send the photo, then read the pages.

   ```bash
   curl -s -H "Authorization: Bearer $KEY" -H "Accept: application/json" \
     -F _method=PUT -F "fields[$FIELD]=@dwight.jpg" \
     "$APP/api/v1/vaults/$VAULT/contacts/$CONTACT/sections/$SECTION"
   ```

   Expected: 200; on the pages the field's `file.content` downloads a WebP when the instance shrinks
   photos, the original otherwise.

2. **Section, keep then remove**: repeat with another field only, then with `-F "fields[$FIELD]="`.
   Expected: the file is still there, then `file` is `null`.

3. **Life event** (US2): create with `-F "fields[$FIELD]=@party.jpg"` and the other fields; update with
   `-F _method=PUT -F title=Dinner`. Expected: the file is kept; `file.content` downloads it.

4. **Entity** (US3): `POST` with an image, then `-F _method=PUT` with another image, then with an empty
   value. Expected: replaced, then removed.

5. **Refusals**: send `{"fields": {"$FIELD": "dwight.jpg"}}` as JSON. Expected: 422 on `fields.$FIELD`.
   Switch the flag off with `php artisan monica:switch-flag file-upload off --email=...` and repeat
   step 1. Expected: 422, nothing written.

6. **MCP**: call `update-contact-section` with a string for the image field. Expected: the same
   message as step 5.

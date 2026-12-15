# Contact Resolution Validation

Run these checks after implementation on a local test instance with seeded test data. Create two vaults and credentials with and without access to the first vault. Populate a contact with a secondary email `thomas@example.com` and a secondary phone `+14165550123`. Use test identifiers and disposable tokens only.

## Existing installations

During rollout, pause writers that still run the previous version, including queue workers. Apply both migrations and resume writes with the new code. The previous version can write contact values without filling the derived key. The backfill can safely retry a batch.

## REST and CLI

Set `MONICA_URL` to the test instance, `VAULT` to the first vault's public UUID, and `MONICA_API_TOKEN` to an authorized test credential.

```sh
curl -sS -X POST "$MONICA_URL/api/v1/vaults/$VAULT/contacts/resolve" \
  -H "Authorization: Bearer $MONICA_API_TOKEN" \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  --data '{"type":"email","value":" THOMAS@example.com "}'
printf '%s\n' '{"type":"phone","value":"4165550123","country":"CA"}' |
  php artisan monica:resolve-contact --url="$MONICA_URL" --vault="$VAULT"
```

Repeat REST at the unversioned alias. Each command should return `matched` with the same contact UUID and name. Call MCP `resolve-contact` with the same vault and request properties and compare the decoded result with REST.

## Regression checks

| Fixture or action | Expected result |
| --- | --- |
| Add a second active contact with the same normalized value. Repeat that value on the first contact. | `ambiguous`, two contacts exactly once each |
| Delete the second contact, then restore it. | `matched`, then `ambiguous` |
| Search for an identifier present only in the other vault. | `not_found` with an empty list |
| Call with a credential that cannot access the selected vault. | Existing access failure with no contact data or index lookup |
| Search for an identifier present only in a sensitive field with a restricted credential. | `not_found` with an empty list |
| Omit the phone country for a national number. | Validation error |
| Backfill pre-existing values, then change a supported value. | The legacy value resolves after backfill. Only the new value resolves after the edit. |
| Run success, denied, invalid and simulated failure calls on all channels. | No retained lookup calls, no contact mutation, and no identifiers or payloads in application logs or diagnostic capture |
| Inspect query plans on representative vault data with many unrelated records. | Indexed vault-and-key probe without a full field-value scan |

Run focused tests with `php artisan test --filter=ContactResolution` after adding the test classes. Include SQLite, MySQL, MariaDB and PostgreSQL in the database verification and run the usual localization, Pint and PHPStan checks.

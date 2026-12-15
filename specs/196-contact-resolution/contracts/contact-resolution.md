# Contact Resolution Contract

## REST

`POST /api/vaults/{vault}/contacts/resolve` is the requested entry point. The canonical versioned route is `POST /api/v1/vaults/{vault}/contacts/resolve`. Both accept the same credentials and share policy, throttling, privacy and response behavior.

```json
{"type":"email","value":"thomas@example.com"}
```

For a national phone number, supply `country`, an ISO 3166-1 alpha-2 region. International numbers carry their own context. Invalid values, unsupported types, unsupported countries, ambiguous national numbers, and conflicting country hints produce validation errors. Country is accepted only for phone requests. Validate with generic error messages that omit submitted data.

A completed lookup returns HTTP 200, with the same body for either route.

```json
{"status":"matched","contacts":[{"id":"123e4567-e89b-42d3-a456-426614174000","name":"Thomas Martin"}]}
```

`ambiguous` contains every distinct eligible match in stable public-ID order. `not_found` contains `contacts: []`. Authentication, access denial, missing vault, validation and throttling use the API's existing error conventions. The response uses public UUIDs, consistent with the Contacts API. Mark responses `Cache-Control: no-store`.

## MCP

Expose `resolve-contact` with required string `vault`, enum `type`, required string `value` and optional string `country` for phones. Mirror the versioned REST controller through the existing MCP capability bridge. Return the same object on success and the channel's standard tool error on failure. Advertise the operation as read-only. Register the tool in the public MCP catalogue.

## CLI

Expose `php artisan monica:resolve-contact --url=<instance> --vault=<uuid>`. Read the REST request object from stdin and the API credential from `MONICA_API_TOKEN`. Use the versioned REST route with the supplied credential. Write the JSON result to stdout and sanitized errors to stderr. Exit zero for each completed resolution status and nonzero for validation, auth, transport or service errors. Suppress body and token capture on failures.

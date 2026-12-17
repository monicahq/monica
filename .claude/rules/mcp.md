---
paths:
  - "app/Mcp/**"
---

# MCP tools

A tool in `app/Mcp/Tools` exposes one API endpoint and answers exactly as it does (principle X; reasoning in `specs/087-location-api-mcp/research.md`, R9).

## The controller is the one implementation

A tool holds no rule of its own: validation, paging, update semantics and the response belong to the API controller method its `$mirrors` route names. Look the record up through the trait first (it gives the translated "does not exist" and records the subject in the MCP history; the controller's `firstOrFail()` would reach the assistant as a server error), then pass its identifier on:

```php
public function handle(Request $request): Response
{
    $validated = $request->validate([
        'location' => ['required', 'string'],
    ]);

    $location = $this->location($request, $validated['location']);

    return $this->answerThroughApi($request, $location->uuid);
}
```

## What follows

- An update keeps what is left out and clears what is sent as null; a field that cannot be empty refuses null. The schema marks as required what the endpoint requires; the server instructions state the rule, so descriptions do not repeat it.
- A list takes `page` and `per_page` and answers `{data, meta}`.
- A single record comes back without its `data` wrapper.
- A validation refusal reaches the assistant word for word and is recorded as invalid parameters.
- A body-less answer (204) comes back empty; a delete tool returns its own short sentence.

## Middleware

`answerThroughApi()` calls the controller in process, after the `/mcp` route already ran authentication, the flag and the rate limit, so the account log still records an assistant. The adapter applies `TrimStrings` and `ConvertEmptyStringsToNull`. Before moving a tool over, check whether its controller reads anything else a middleware sets (a bound route parameter, `abort_unless` on the vault, `currentAccessToken()`).

## Tests

What the endpoint does is proven in its controller test. The wiring is proven once:

- `MirrorsAnApiCapability` has its own test: body passed on, `data` removed, refusals relayed, empty answers, another account's record not found.
- One test walks every tool, sends another account's record in the first parameter that addresses one, and expects "does not exist".
- `McpCatalogueTest` checks every tool names an existing route and is registered.

A tool gets its own test file only for what it adds beyond the lookup and `answerThroughApi()`.

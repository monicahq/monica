# Research: Show a contact's Gravatar when they have no photo

## R1. The instance fetches the picture, the browser never talks to Gravatar

- **Decision**: a vault-scoped route, `contacts.gravatar.show`, answers the picture. It asks
  `https://gravatar.com/avatar/{sha256}?s=256&d=404` from the server and caches the answer per hash.
- **Rationale**: FR-007 keeps the reader's IP address away from Gravatar, and `d=404` makes "no
  Gravatar" an answer instead of Gravatar's generated placeholder. SHA-256 of the trimmed, lowercased
  address is Gravatar's current hash, so the address never leaves in clear.
- **Rejected**: an `<img>` pointing at gravatar.com (leaks the reader's IP); MD5 (kept for compatibility).

## R2. The page never waits on Gravatar

- **Decision**: the page draws the initials with the picture's `<img>` over them, and the image hides
  itself on error, through Alpine in `x-contact-avatar`. The route answers 404 when nothing is found.
- **Rationale**: the lookup happens on the image request, after the page, so a slow Gravatar delays a
  picture, never the page (SC-003), and a list runs no email query per row.
- **Rejected**: looking it up while building the page (a blocking call per contact); a job storing
  who has one (state to keep in step with every email edit).

## R3. What is cached, and for how long

- **Decision**: Laravel's cache, key `gravatar:{sha256}`, holds the image bytes and content type for 7
  days, or a "none" marker for 1 day. A timeout (3 seconds) or connection failure pauses all uncached lookups
  for one minute. Other HTTP errors and invalid image responses delay retries for that hash for five minutes.
- **Rationale**: Gravatar is asked at most once a week per address; a new Gravatar appears within a
  day; a passing outage is not remembered as "no picture". The cache key is the hash, never the
  address, so nothing readable is stored (FR-008: nothing is attached to the contact).
- **Rejected**: storing the picture as a File (it would become the contact's photo, against FR-008).

## R4. One class decides a contact's avatar, for the web and the API

- **Decision**: `App\Helpers\ContactAvatar` holds the order photo, Gravatar, initials (FR-017).
  `webUrl(Contact, Vault, ?int $size)` returns the photo's route, else the Gravatar route when the
  setting is on, else null; the 24 view models that build `files.show` / `files.variants.show` by
  hand call it instead. `gravatar(Contact, Vault)` returns the picture itself, for both routes (R7).
- **Rationale**: FR-003 and FR-017 ask for one answer everywhere; one class avoids a 25th copy. The
  preference is read from `$vault->account->user`, which needs no signed-in session.
- **Out of scope**: the call sites that draw initials only today (record pickers, relationship forms,
  group headers, the settings keep-in-touch list) show no uploaded photo either, and stay as they are.

## R5. Which addresses, in which order

- **Decision**: the contact's non-detached `FieldValue`s whose field has type `Email` and is not
  sensitive, in the order `ContactListCells` already uses (field position, row position, id).
- **Rationale**: it is the order the contact shows them; a sensitive field never leaves the instance.

## R6. API and MCP

- **Decision**: `uses_gravatar` joins `PUT me/preferences` (`sometimes`, `boolean`) and
  `UserResource`. MCP gains `GetMe` (mirrors `api.v1.me`) and `UpdateMyPreferences` (mirrors
  `api.v1.me.preferences.update`), both through `answerThroughApi()`. `ContactResource` gains
  `avatar_url`, always the API avatar route; the contact tools mirror the API, so MCP carries it
  with no change.
- **Rationale**: no MCP tool reads or changes the user today, and FR-012 asks for both. `avatar`
  stays the photo's file or null (FR-016), so no existing client breaks.
- **Rejected**: an endpoint of its own like `me/vault-list` (the row is saved with the preferences form).

## R7. The initials are an SVG drawn by the instance

- **Decision**: `GET vaults/{vault}/contacts/{contact}/avatar` answers the photo, else the cached or
  fetched Gravatar, else a square SVG of `initials` on `avatar_colour` from a Blade view, as
  `image/svg+xml` with `nosniff` and `Content-Security-Policy: default-src 'none'; style-src
  'unsafe-inline'`. It sends `X-Avatar-Source`. A contact the token cannot reach stays not found.
- **Rationale**: SC-006 forbids a 404 for a reachable contact; an SVG needs no image library and
  scales to any size. The initials are escaped by Blade, so a name cannot inject markup.
- **Rejected**: a PNG through GD or Imagick (a dependency for a square and two letters).

## R8. The source is told by the image only

- **Decision**: only the avatar route's `X-Avatar-Source` header says photo, Gravatar or initials.
  `ContactResource` carries `avatar_url` and no source.
- **Rationale**: reading a contact or a list never reaches Gravatar, so it never waits on it
  (FR-016); a client that draws the image does not need to know where it came from.
- **Rejected**: `avatar_source` on the record, resolved with pooled lookups (a page could wait 3
  seconds) or from a queued job warming the cache (the first answer could be wrong).

## R9. Third-party services

Gravatar needs no package and no account, so the constitution's outbound-channel rule does not apply.

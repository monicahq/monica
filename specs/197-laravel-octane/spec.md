# Feature Specification: Serve Monica from a long lived application server

**Created**: 2026-12-15

**Status**: Draft

**Input**: User description: "add Laravel Octane, based on https://laravel.com/php/docs/octane"

## Clarifications

### Session 2026-12-15

- Q: Which server runs the application? → A: FrankenPHP.
- Q: Does the long lived server replace the Apache and FPM ways of serving, or sit next to them? →
  A: Next to them, as one more published image; the existing images stay as they are.
- Q: Does the new image also run the queue worker and the scheduler? → A: No, it answers web
  requests only; the queue and the scheduler keep running from an apache or fpm image beside it.
- Q: Does the development environment also offer the FrankenPHP server? → A: No, development keeps
  Apache only; the new server is exercised by the tests and by the image checks in CI.
- Q: Is a speed gain a condition of delivery? → A: No, no speed measurement is part of this
  delivery; the success criterion on response time is removed.
- Q: Can the number of processes and the requests each one serves be set through the image's
  environment? → A: No, the image keeps the package's defaults and exposes no variable for them.

## User Scenarios & Testing *(mandatory)*

### User Story 1 - Nobody sees what belongs to the previous request (Priority: P1)

Monica is served by a process that stays loaded in memory and answers request after request, instead
of starting afresh for each one. Jim and Dwight use the same instance, and their requests land on the
same process one after the other. Neither ever sees anything that belongs to the other: not a name,
not a vault, not a language, not a message left on the screen after a save.

**Why this priority**: a process that keeps the application loaded is only worth having if it is
exactly as private as one that starts afresh. A single leak between two accounts is a breach of the
promise that an account reaches only its own records, which no speed gain can pay for.

**Independent Test**: send requests from two accounts with different languages, time zones and
flags, alternately, to one process, and check every response carries only the data, the language and
the settings of the account that sent it.

1. **Given** Jim reads Monica in French and Dwight in English, **When** Dwight's request is answered
   right after Jim's by the same process, **Then** Dwight's page is entirely in English.
2. **Given** Jim has just saved a contact and sees "Contact saved", **When** Dwight's next request is
   answered by the same process, **Then** Dwight sees no such message.
3. **Given** Jim's account has a flag switched on that Dwight's has not, **When** both use the product
   in turn on the same process, **Then** Jim reaches the capability and Dwight gets not found.
4. **Given** a signed in request from Jim followed by a request with nobody signed in, **When** the
   second request is answered, **Then** it is treated as a visitor and sees nothing of Jim's.
5. **Given** an API token of Pam's account followed by an MCP request from Angela's assistant,
   **When** the second request is answered, **Then** it reaches only Angela's records and the account
   log records it as arriving from an assistant for Angela.

---

### User Story 2 - Every surface works the same way (Priority: P2)

Somebody who runs an instance serves it with the long lived server, and every part of Monica behaves
as it does today: the screens, the JSON API, the MCP server, CardDAV synchronisation, the admin
space, the documentation portal, private links, sign in with a password, a passkey or a magic link,
and payment notifications.

**Why this priority**: once nothing leaks, the next risk is a surface that works under the current
server and quietly breaks under the new one, because it relied on something a fresh start used to
give it for free.

**Independent Test**: run the existing test suite, then walk each surface once against an instance
served by the long lived server and compare with the same walk against the current server.

1. **Given** an instance served by the long lived server, **When** a phone synchronises its address
   book over CardDAV, **Then** the contacts it receives are the same as under the current server.
2. **Given** the same instance, **When** Oscar uploads a photo of the largest size the instance
   accepts today, **Then** the upload succeeds.
3. **Given** the same instance, **When** Kevin downloads the export of his account, **Then** the file
   is complete and identical to what the current server produces.
4. **Given** the same instance behind a proxy that terminates HTTPS, **When** Monica writes a link in
   a page or an email, **Then** the link uses `https`, and the account log records the visitor's own
   address rather than the proxy's.
5. **Given** the same instance, **When** the health check is asked, **Then** it answers healthy only
   once the database answers, as it does today.

---

### User Story 3 - Somebody running an instance can choose the long lived server (Priority: P3)

Somebody hosting Monica reads the installation documentation, finds how to serve the instance with
the long lived server, and does so without reading the source.

**Why this priority**: the capability is worth nothing to a self hosted instance if only the people
who wrote it know how to switch it on.

**Independent Test**: follow the installation documentation alone on a clean machine and reach a
working instance served by the long lived server.

1. **Given** the installation documentation, **When** somebody follows the section on the long lived
   server, **Then** they reach a working instance with no step taken from elsewhere.
2. **Given** an instance served by the long lived server, **When** its operator changes a setting in
   the environment and restarts the server, **Then** the new setting takes effect.

---

### Edge Cases

- A request that runs longer than a typical page, such as an import or a large export: it is not cut
  short sooner than it is today.
- Memory that grows a little with every request: a process is replaced after a bounded number of
  requests, so growth cannot exhaust the machine.
- A request that fails with an error halfway: the next request on the same process starts clean,
  with no half built state from the failed one.
- A queued job or a scheduled command: these keep running as they do today and are not served by the
  long lived server.
- An account switches language or time zone in its settings: the very next request, on whichever
  process answers it, uses the new setting.
- The administrator switches a flag for one account: the very next request of that account, on
  whichever process answers it, sees the new answer.
- Markdown rendered for one knowledge note: the settings used to render it do not carry over into the
  rendering of another account's note.

## Requirements *(mandatory)*

### Functional Requirements

- **FR-001**: The application MUST be able to be served by a long lived application server that keeps
  it loaded in memory between requests, using FrankenPHP.
- **FR-002**: The long lived server MUST be offered next to the Apache and FPM ways of serving that
  ship today, as one more published image. The `apache`, `fpm` and `fpm-alpine` images MUST keep
  working unchanged.
- **FR-003**: No state from one request MUST be visible to a later request: the signed in user, the
  account, the vault, the API token or OAuth client, the language, the time zone, the date and number
  formats, flashed messages, validation errors, flag answers, the MCP request, instance settings
  changed by the administrator, and anything else the application keeps between calls.
- **FR-004**: Every surface MUST behave under the long lived server exactly as under the current one:
  the web screens, the JSON API, the MCP server, CardDAV, the admin space, the documentation portal,
  private links, every sign in method, and the webhooks Monica receives.
- **FR-005**: Uploads, downloads, exports and streamed responses MUST accept and produce the same
  sizes as today.
- **FR-006**: A request MUST NOT be cut short sooner than the current server cuts it.
- **FR-007**: Each process MUST be replaced after a bounded number of requests, so memory growth over
  many requests stays bounded. The image uses the package's defaults for the number of processes and
  for that bound, and offers no setting to change them.
- **FR-008**: Behind a proxy, generated links MUST use the scheme the visitor used, and the recorded
  address of a request (account log, rate limits, sessions list) MUST be the visitor's.
- **FR-009**: Queued jobs and scheduled commands MUST keep running exactly as they do today, from the
  apache or fpm images. The new image answers web requests only and does not offer the queue or
  scheduler roles.
- **FR-010**: The capability MUST be available identically to hosted and self hosted instances, and
  the installation documentation MUST describe how to serve an instance with it.
- **FR-011**: The product MUST NOT depend on a capability that only one server provides (concurrent
  tasks, an in memory cache shared between processes, shared tables, timers inside the server), so
  that serving it the current way remains complete.
- **FR-012**: The test suite MUST prove, for each piece of state the application keeps between calls,
  that it is reset before the next request.
- **FR-013**: Every pull request that touches the images MUST build the new image and check that it
  starts and that its health check answers healthy. The development environment (`compose.yaml`)
  keeps serving through Apache only.

## Success Criteria *(mandatory)*

- **SC-001**: The whole existing test suite passes with no test weakened or removed.
- **SC-002**: Over 10,000 consecutive requests alternating between accounts of different languages,
  time zones and flags, answered by a single process, zero responses carry anything of another
  account.
- **SC-003**: With a single process whose replacement is postponed for the measurement, the memory
  held after 5,000 requests is no more than 25% above what it was after the first 100.
- **SC-004**: Somebody following the installation documentation alone reaches a working instance
  served by the long lived server, with every surface of FR-004 answering.

## Assumptions

- The long lived server is provided by Laravel Octane, as the request names, kept as the package
  ships it (principle IV).
- The features Octane offers only under Swoole (concurrent tasks, ticks and intervals, the Octane
  cache, tables) are out of scope. FrankenPHP does not offer them, and FR-011 keeps the product free
  of them.
- The new image runs on the same PHP version and the same PHP extensions as the existing images, so
  the four images serve one product.
- Static files keep being served as they are today, and HTTPS keeps being terminated in front of the
  application, as the Octane documentation recommends.
- The state that outlives a request is inventoried in `research.md` (R6).
- The suite keeps running under PHPUnit in a single process per test, so isolation is proven by
  tests that run two requests in turn against one application instance.

# Testing rules

## Philosophy

Test a rule once, in the layer that owns it. A second copy one layer up proves nothing more.

| Layer | Owns |
| --- | --- |
| Action | Business rules, refusals, the account check, what it writes to the journal |
| View model | What a screen shows: grouping, ordering, labels, empty states, what is left out |
| Controller | The HTTP around the action: the route answers, inline validation, the response shape, the wrong vault |
| `tests/Feature/RouteProtectionTest.php` | Every route asks who is signed in; every bound model is looked up inside the account |

Cover the main behaviour and the important edge cases, not every line. A class with nothing of its own to prove gets no test file. Example data comes from The Office (US). PHPUnit only: no Pest, no browser tests.

## Every test

- `declare(strict_types=1);`, namespace mirroring the app under `Tests\Unit\` (`App\Actions` → `Tests\Unit\Actions`).
- `#[Test]`, snake_case names usually starting with `it_`.
- Named arguments when building classes and calling actions.
- `use RefreshDatabase;` only when the database is touched.
- `factory()->create()` for persisted records, `make()` for in-memory ones.
- A user for an existing account (one with nobody in it yet: an account holds one user): `assignUserToAccount(user: $user, account: $account)`.

## Models

No test of a plain relationship or a cast; test a relationship only for its own condition (filter, ordering, pivot column). Test accessors, scopes, computed attributes and model events, with their null and fallback cases.

## Actions

- `Queue::fake()`, `Queue::assertPushedOn()`. The `LogUserAction` is asserted inside the test of what the action does.
- `assertDatabaseHas()` for values, `assertInstanceOf()` for the return; `assertModelExists()`, `assertModelMissing()`, `assertSoftDeleted()` when only existence matters.
- Another account's record: expect `ModelNotFoundException`. There are no roles or vault memberships to test.
- Important edge cases (an auto-incrementing position).

## Jobs

Dispatch, then assert the database. `assertEqualsWithDelta()` for timestamps.

## Notifications

Build it, call `toMail($user)`, assert `subject`, `panel`, `actionUrl`, `outroLines`, and cast `render()` to a string for the copy. Assert `emailType()`. Fake with `Notification::fake()`, assert with `assertSentTo()`, `assertNothingSent()`, and `$notification->queue`. `Queue::assertNothingPushed()` needs `Notification::fake()` too, since a faked queue only sees `SendQueuedNotifications`.

## Helpers

Normal input, edge cases, null and empty.

## Controllers (Feature)

- Under `Tests\Feature\Controllers`, mirroring `App` and `Api`.
- Web: `actingAs($user)`, `get()`/`post()`/`put()`/`delete()`, `assertStatus()`, `assertRedirect()`, `assertSessionHas('status', ...)`, `refresh()` for changes, `assertModelMissing()` for deletions.
- API: `Sanctum::actingAs($user)`, `$this->json(METHOD, url, payload)`, `assertOk()`, `assertCreated()`, `assertNoContent()`, `assertNotFound()`, `assertUnprocessable()` with `assertJsonValidationErrors()`. A shared `$jsonStructure` with `assertJsonStructure()`, values with `assertJsonPath()` and `assertJsonCount()`.
- Per route: it answers, its inline validation refuses what it should, the response has its shape. One action refusal per controller, to prove it reaches the reader; the others belong to the action test.
- A screen: one test asserting the copy that identifies it. Its content is the view model's test.
- No "visitor is sent to sign in" test: `RouteProtectionTest` covers every route; add a public route to its list.
- Test the wrong vault of the same account (not found, from `abort_unless`). Another account needs no test when the route binds a typed model using `ResolvesModelInAccount` or `ResolvesModelInVault`; a controller taking a `string` and querying itself (most API controllers) proves its scoping.
- A list endpoint proves another account's records are left out.
- `Queue::fake()` when jobs are dispatched.
- Administrator: `Administrator::factory()->create(['user_id' => $user->id])`. Test the admin space as `AdminAccessTest` does: a visitor, a regular user and a deactivated administrator all get not found on every URL, through a `#[DataProvider]`.

## Views (Feature)

Assert what a screen does, never how it looks.

- Never a class string, a bare tag, SVG path data, a CSS variable, a breakpoint or any other property of the drawing, however meaningful the class seems.
- Allowed: the copy, a route or form `action`, a field `name` or `value`, the accessibility contract (`aria-*`, `role`, `for`/`id`), the Alpine hooks binding markup to a JavaScript component (`x-data="someComponent("`, `x-target`, `x-merge`), whether a block is present, and which element a component resolves to when that changes behaviour (`<a>` or `<button>`).
- A component with only its look to assert gets no test. One with a contract gets one file under `tests/Feature/Views/Components` (the shell under `tests/Feature/Views/Layouts`), rendered with `$this->blade('<x-badge tone="danger">Bounced</x-badge>')`.
- In `$this->blade()`, put named slots after the default content (as `ButtonSplitTest` does), or `@endslot` leaks into the output.
- Prefer comparing two renderings to naming what is inside one (`IconTest`: an unknown glyph renders like the default).

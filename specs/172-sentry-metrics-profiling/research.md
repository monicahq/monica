# Research: Sentry metrics and profiling

Installed: `sentry/sentry-laravel` 4.31.0 over `sentry/sentry` 4.38.0. No Excimer on the development machine or in the `Dockerfile`.

## R1. How a measurement is sent

**Decision**: `\Sentry\traceMetrics()->count($name, 1, $attributes)`. `metrics()` and `trace_metrics()` are deprecated in the installed SDK. The SDK buffers and flushes at the end of the request or the job, so recording costs an array append. `Integration::flushEvents()` flushes metrics after a request, a queue job and a console command, so the counts made in workers leave too.

**Rejected**: `distribution()` and `gauge()`, since every measurement of FR-001 is a count.

## R2. One helper, and why it exists

**Decision**: `App\Helpers\Measurement::count(MeasurementEnum $measurement, array $attributes = [])`. It carries four rules that would otherwise be written at every call site:

| Rule | How |
| --- | --- |
| FR-005, nothing without an address | returns at once when `config('sentry.dsn')` is empty |
| Rolled back work is not counted | records inside `DB::afterCommit()`, which runs immediately outside a transaction |
| FR-006, never changes the outcome | the SDK call is inside `try`, and a `Throwable` is dropped |
| Testable | the last step, inside the `afterCommit` callback, either sends or, after `Measurement::fake()`, collects. The address check and the wait for the commit run in both cases, so a faked test still proves them |

**Rejected**: calling the SDK inline at each site (four rules repeated a dozen times); an event and a listener per measurement (six classes for six lines).

## R3. Names and attributes

`MeasurementEnum` holds the six names. Every attribute value comes from an enum that exists or from a literal.

| Case | Metric name | Attributes |
| --- | --- | --- |
| `AccountCreated` | `account.created` | `method`: `password`, `passkey`, `provider` |
| `AccountDeleted` | `account.deleted` | `requested_by`: `owner`, `administrator` |
| `SignIn` | `sign_in` | `method`: `password`, `email_link`, `passkey`, `provider`; `outcome`: `accepted`, `refused` |
| `EmailSent` | `email.sent` | `type`: `EmailType`, or `other` |
| `McpToolCalled` | `mcp.tool_called` | `tool`: a registered tool name, or `unknown`; `outcome`: `McpCallResultEnum` |
| `DataTransferred` | `data.transferred` | `kind`: `account_import`, `account_export`, `vcard_export`; `outcome`: `succeeded`, `failed`, `refused` |

`SignInMethodEnum` is not reused: it names the three methods of the new sign-in email and has no password case, while `AttemptLogin` signs somebody in with a password.

## R4. Where each one is recorded

| Measurement | Site | Note |
| --- | --- | --- |
| Accounts created | `CreateAccount::execute()` | gains a promoted `method`; its four callers pass it |
| Accounts deleted | `DestroyAccount::execute()` | gains `byAdministrator: bool = false`; `DestroyAccountAsAdministrator` passes `true` |
| Sign-ins, accepted | `AttemptLogin`, `ConsumeMagicLink`, `HandlePasskeyLogin`, `SignInWithProvider`, and `TwoFactorChallengeController::signIn()` | the first four count only when no second factor is pending, so one sign-in is one unit |
| Sign-ins, refused | the refusal branches of the same four, `RefusePasskeyLogin`, and a failed challenge | `AttemptLogin` also serves the API sign-in of the mobile app, a person with a password, so it counts |
| Emails sent | `RecordEmailSent::handle()`, before its `HasEmailType` check | an email with no type counts as `other` |
| MCP tool calls | `RecordedCallTool`, at each of its exits | a name matching no tool is `unknown`, since the caller wrote it (FR-003). That exit throws before the row is closed, and the row can be absent, so the count depends on neither |
| Account export | `BuildAccountExport`, at `Ready` and at `Failed` | |
| Account import | `WriteAccountImportBatch` at `Completed`, `ReadAccountImport` at `Refused` | a rollback is not counted: a completed import can be rolled back later, and would then count twice |
| vCard export | `ExportContactVCard`, `ExportGroupVCard` | `ExportGroupVCard` counts once per card (spec edge case) |

`ImportVCard` is not counted: its one caller is the CardDAV backend, so it would count device synchronisation, not somebody importing (decided 2026-12-01).

## R5. Profiling

**Decision**: `pecl install excimer` and its `docker-php-ext-enable` line in the `Dockerfile`, next to APCu, memcached and redis. `config/sentry.php` already reads `SENTRY_PROFILES_SAMPLE_RATE` and `SENTRY_TRACES_SAMPLE_RATE`, both null by default, and already ignores `/up`. The SDK takes a profile only inside a sampled transaction and logs, without failing, when Excimer is missing. So FR-007 and FR-009 need no code, and FR-008 is two lines.

**Rejected**: a `profiles_sampler` callback (nothing asks for per route shares).

## R6. Documentation

`.env.example` has no Sentry key. It gains `SENTRY_LARAVEL_DSN`, `SENTRY_TRACES_SAMPLE_RATE`, `SENTRY_PROFILES_SAMPLE_RATE` and `SENTRY_ENABLE_METRICS`, empty.

`docs/portal/ROADMAP.md` names the page `hosting.monitoring`, but `docs/portal/en` holds no hosting section yet. This feature writes that one page, with the `writer` skill, and nothing else of the section.

# Research: A tool list small enough for the Claude directory

All figures are bytes of `json_encode(tool->toArray())` with unescaped slashes and unicode, summed over the 312 tools
on `main`, 292,037 in all. Caps are in [spec.md](./spec.md) FR-001 to FR-004.

## R1. Where the bytes go, and what each lever saves

| Lever | Saves | Risk |
| --- | --- | --- |
| Drop `annotations.title`, keep the top level `title` | about 10 KB | none, MCP reads either |
| Id sentences become `The id from list-vaults.` (513 sentences) | 13.3 KB | none, still names the tool |
| Drop `The change is written to the account log.` (164 tools) | 6.7 KB | none, the server instructions say it once |
| Rewrite descriptions over 200 bytes (139 of them, 43 KB) | 15 to 25 KB | meaning lost; reviewed by hand |
| Tighten every other tool and parameter description | the rest | same |

Decision: apply the first three mechanically, measure, then rewrite prose from the largest tool down until both caps
hold. Measured after them: 264 KB full, 246 KB ordinary. The ordinary cap binds: prose must give up about 51 KB of
its roughly 117 KB, about 40%. Caps of 200 and 170 KB were dropped on 2026-12-17: they needed a 65% cut and would
have cost rules an assistant relies on.

Rejected: removing or hiding tools (spec forbids it); splitting the server into several endpoints (the plugin ships one).

## R2. Dropping the duplicate title

`Laravel\Mcp\Server\Tool::toArray()` writes `title` at the top level and again inside `annotations`. Every tool uses
`App\Mcp\Tools\MirrorsAnApiCapability` (the four testimonial review tools through `HandlesTestimonialReview`), so a
`toArray()` in that trait that calls the parent and unsets `annotations.title` reaches all 312 tools with no vendor
change. Rejected: patching the vendor; a custom `tools/list` method (more code, same effect).

## R3. How depth is counted

The first measurement counted JSON nesting, `enum` and `required` arrays included, and reported 7. Counted as nested
schemas (root object 1, each `items` or object property schema one more), the deepest is `set-contact-categories` at 4 (object, array, object, array).
FR-004 now uses that count; nothing needs flattening.

## R4. Where the caps are enforced

`tests/Feature/Mcp/McpCatalogueTest.php` already lists tools over HTTP as an administrator with every scope. A new
`tests/Feature/Mcp/McpToolListSizeTest.php` does the same twice: administrator with every scope and the `groups` flag on
(the full list), and an ordinary user with a default key (the ordinary list). It measures `result.tools` re-encoded the
way R1 does, each tool, and each schema depth, and fails naming the value, the cap and the five largest tools.

## R5. Tests and pages that read descriptions

- `every_parameter_taking_an_id_names_the_tool_that_gives_it` needs id descriptions to start with `The id` and contain
  the tool name. `The id from list-vaults.` satisfies it.
- No other test asserts description wording (searched `tests/` for description text and `gives it`).
- `App\ViewModels\Docs\McpDocsViewModel::catalogue()` renders the same descriptions on the public MCP reference page.
  It changes with them, which is intended: one text, one source.

## R6. Translations

Tool and parameter descriptions are plain English strings in `#[Description]` attributes and `->description()` calls,
not passed through `__()`. `php artisan monica:localize` still runs as a gate but should report nothing new.

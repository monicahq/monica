# API and MCP contract: Keep in touch board

| Method | URL | Name | MCP tool |
| --- | --- | --- | --- |
| GET, QUERY | `vaults/{vault}/keep-in-touch/lanes/{lane}` | `keepInTouch.lanes.show` | `list-keep-in-touch-lane` |

Paged (`page`, `per_page`); `query` filters by name and nickname. Body `{data, meta}`; each item
`{id, name, links, last_in_touch_on, rhythm|null, status|null, next_on|null}`; `meta.counts` gives the
count of every lane under the same filter. Unknown lane: 404. Another vault or account: 404.

A move is the existing `POST`, `PUT`, `DELETE …/contacts/{contact}/rhythm` and
`DELETE …/rhythm/snooze`, and their tools. Nothing changes in them.

Documented in `resources/docs/api` on the Keep in touch page; the tool follows `.claude/rules/mcp.md`.

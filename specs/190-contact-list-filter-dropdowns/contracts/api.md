# Contract: API and MCP

## `GET /api/v1/vaults/{vault}/contacts` (`api.v1.contacts`)

New query parameter:

| Name | Type | Rule |
| --- | --- | --- |
| `groups[]` | uuid | A group of this vault, not deleted. Narrows to the current members of any of them, together with every other filter. Any other value answers 422 under `groups.N`. Dropped when the `groups` flag is off for the account. |

The answer is unchanged.

## MCP `list-contacts`

Schema gains `groups`: an array of strings, the ids of groups as `list-groups` gives them; only the current members of any of them. The description names groups among the ways to narrow the list. The tool still answers through the endpoint.

## Documentation

`resources/docs/api/06-contacts.php` gains the `groups[]` parameter after `categories[]`.

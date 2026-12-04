# Contract: API, MCP and web routes

## Administrator API (`support`, `administrator`, `administration` group)

| Method | Path | Name | Answer |
| --- | --- | --- | --- |
| `POST` | `admin/support-requests/{supportRequest}/issue-links` | `admin.supportRequests.issueLinks.create` | 201, the link |
| `DELETE` | `admin/support-requests/{supportRequest}/issue-links/{issueLink}` | `admin.supportRequests.issueLinks.destroy` | 204 |

`POST` body: `{"reference": "monicahq/erica#1287"}` or a GitHub address. 422 on `reference` when it is
missing, malformed or already linked. 404 for an unknown request, or a link that is inactive or belongs
to another request.

A link:

```json
{"type": "support_issue_link", "id": "uuid", "attributes": {"reference": "monicahq/erica#1287",
 "url": "https://github.com/monicahq/erica/issues/1287", "linked_by": "Michael Scott", "linked_at": 1796333829}}
```

`GET admin/support-requests/{supportRequest}` gains `attributes.issue_links`, the active links in that
shape, oldest first. `GET admin/support-requests` accepts `linked` = `yes` or `no`; anything else is
ignored, as the other filters are.

The user's own `support-requests` endpoints are unchanged.

## MCP tools (administrators only, `administers()`)

| Tool | Mirrors | Parameters |
| --- | --- | --- |
| `link-support-issue` | `issueLinks.create` | `support_request`, `reference` |
| `unlink-support-issue` | `issueLinks.destroy` | `support_request`, `issue_link`; answers “Issue unlinked.” |
| `list-support-queue` | existing | gains `linked` |
| `get-support-queue-request` | existing | answer gains `issue_links` |

## Web (admin, `support` group)

| Method | Path | Name |
| --- | --- | --- |
| `GET` | `admin/support/{supportRequest}` | `admin.support.show`, now its own screen |
| `POST` | `admin/support/{supportRequest}/issue-links` | `admin.support.issueLinks.create` |
| `DELETE` | `admin/support/{supportRequest}/issue-links/{issueLink}` | `admin.support.issueLinks.destroy` |

Both redirect to the request with a flash, as the reply, note and status routes do: “Issue linked.”,
“Issue unlinked.”. A refusal comes back under the field, which keeps what was typed.
`GET admin/support` reads `linked` and no longer offers `user` on screen.

# Contract: API, MCP and web routes

## Administrator API (`support`, `administrator`, `administration` group)

| Method | Path | Name | Answer |
| --- | --- | --- | --- |
| `PUT` | `admin/support-requests/{supportRequest}/draft` | `admin.supportRequests.draft.update` | 200, the draft |
| `DELETE` | `admin/support-requests/{supportRequest}/draft` | `admin.supportRequests.draft.destroy` | 204 |
| `POST` | `admin/support-requests/{supportRequest}/draft/send` | `admin.supportRequests.draft.send.create` | 201, the reply, as `replies.create` |

`PUT` body: `{"body": "..."}`, required, string, at most 20 000. `POST .../send` body: `{"status": "solved"}`,
optional, as `replies.create`. 404 for an unknown request, and for `DELETE` and `send` when there is no
draft.

A draft:

```json
{"type": "support_reply_draft", "id": "uuid", "attributes": {"body": "...",
 "saved_by": "Michael Scott", "saved_at": 1796333829}}
```

`GET admin/support-requests/{supportRequest}` gains `attributes.reply_draft`, the draft or null.
`GET admin/support-requests` gains `attributes.has_draft` on every row.

The user's own `support-requests` endpoints are unchanged.

## MCP tools (administrators only, `administers()`)

| Tool | Mirrors | Parameters |
| --- | --- | --- |
| `save-support-reply-draft` | `draft.update` | `support_request`, `body` |
| `discard-support-reply-draft` | `draft.destroy` | `support_request`; answers “Draft discarded.” |
| `send-support-reply-draft` | `draft.send.create` | `support_request`, `status` |
| `get-support-queue-request` | existing | answer gains `reply_draft` |
| `list-support-queue` | existing | rows gain `has_draft` |

`send-support-reply-draft` carries `IsDestructive` and `IsOpenWorld`, as `send-support-reply`; saving
reaches nobody and carries neither.

## Web (admin, `support` group)

| Method | Path | Name |
| --- | --- | --- |
| `PUT` | `admin/support/{supportRequest}/draft` | `admin.support.draft.update` |
| `DELETE` | `admin/support/{supportRequest}/draft` | `admin.support.draft.destroy` |
| `POST` | `admin/support/{supportRequest}/replies` | existing; now clears the draft it sent |

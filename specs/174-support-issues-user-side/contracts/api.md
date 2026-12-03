# Contract: the author's support request gains its GitHub issues

`GET /api/v1/support-requests/{id}` and the `201` of `POST /api/v1/support-requests` add
`attributes.issue_links`. The list endpoint does not load it, so it is absent there.

```json
"issue_links": [
  {
    "type": "support_issue_link",
    "id": "9b1d…",
    "attributes": {
      "reference": "monicahq/monica#1287",
      "url": "https://github.com/monicahq/monica/issues/1287",
      "linked_at": 1796336782
    }
  }
]
```

- Active links only, oldest first; an empty list when none.
- No `linked_by`, unlike the administrator resource of spec 173.
- `get-support-request` over MCP returns the same, through the API.

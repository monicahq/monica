# API contract: file fields

## Writing

| Endpoint | Method | Files today | After |
| --- | --- | --- | --- |
| `vaults/{vault}/contacts/{contact}/sections/{section}` | `PUT`, or `POST` + `_method=PUT` | refused | accepted |
| `vaults/{vault}/life-events` | `POST` | refused | accepted |
| `vaults/{vault}/life-events/{lifeEvent}` | `PUT`, or `POST` + `_method=PUT` | refused | accepted |
| `vaults/{vault}/groups/{group}/life-events` | `POST` | refused | accepted |
| `vaults/{vault}/entity-types/{entityType}/entities` | `POST` | accepted | unchanged |
| `vaults/{vault}/entities/{entity}` | `PUT`, or `POST` + `_method=PUT` | unreachable | accepted |

A file travels as `multipart/form-data` under `fields[<id>]`, or `fields[<id>][<n>][values][<child id>]`
inside a repetition. On an update:

| Sent for a file field | Result |
| --- | --- |
| nothing | the file is kept |
| an empty value | the file is removed (refused when the field is required) |
| a file | the file replaces the one held |
| anything that is not a file | 422 on that field |

The refusals are those of the interface: file upload switched off for the account, storage full, a kind
the field does not accept, a file over the instance's maximum size. All answer 422; nothing is written.

## Reading

Each entry of `attributes.fields` of a life event and of an entity gains `file`:

```json
{
  "field_id": "41",
  "type": "image",
  "value": "beet-harvest.jpg",
  "file": {
    "id": "9b1c5c3e-…",
    "name": "beet-harvest.jpg",
    "url": "https://…/vaults/…/files/9b1c5c3e-…",
    "mime_type": "image/webp",
    "size": 48213,
    "content": "https://…/api/v1/vaults/…/life-events/…/files/9b1c5c3e-…/content"
  }
}
```

`file` is `null` for a field that holds no file, and for a sensitive field the key cannot read.

## Downloading

| Route | Name |
| --- | --- |
| `GET vaults/{vault}/life-events/{lifeEvent}/files/{file}/content` | `api.v1.lifeEvents.files.content.show` |
| `GET vaults/{vault}/entities/{entity}/files/{file}/content` | `api.v1.entities.files.content.show` |

Both answer as `vaults/{vault}/contacts/{contact}/files/{file}/content` does: the bytes with the file's
type and name, or 404 for a file the record does not hold, a hidden sensitive field, missing bytes, or
file upload switched off.

# API contract: Photos of a possession

Under `/api/v1`, Sanctum, in `app/Http/Controllers/Api/Possessions`, scoped like the possession's other routes.
`{photo}` is the file's `id` (UUID). Only the upload carries `flag:file-upload`, as on the web: existing photos can still be read, promoted and removed.

| Method | Path | Controller | Answer |
| --- | --- | --- | --- |
| GET, QUERY | `vaults/{vault}/possessions/{possession}/photos` | `PossessionPhotoController@index` | 200, `{data: [photo]}` |
| POST | `vaults/{vault}/possessions/{possession}/photos` | `PossessionPhotoController@create` | 201, `{data: [photo]}`, every photo |
| PUT | `.../photos/{photo}/main` | `PossessionMainPhotoController@update` | 200, `{data: [photo]}` |
| DELETE | `.../photos/{photo}` | `PossessionPhotoController@destroy` | 204 |
| GET, QUERY | `.../photos/{photo}/content` | `PossessionPhotoContentController@show` | 200, the WebP, inline |
| GET, QUERY | `.../photos/{photo}/preview` | `PossessionPhotoPreviewController@show` | 200, the 256 pixel WebP |

## Photo (`PossessionPhotoResource`)

```json
{
  "type": "possession_photo",
  "id": "9b2f…",
  "attributes": {
    "is_main": true,
    "width": 2048,
    "height": 1536,
    "size_in_bytes": 412337,
    "mime_type": "image/webp",
    "created_at": 1797465600
  },
  "links": {
    "content": ".../photos/9b2f…/content",
    "preview": ".../photos/9b2f…/preview"
  }
}
```

`PossessionResource` gains `photos`, the same objects in page order (main first). `get-possession` over MCP returns
it unchanged; no tool is added.

## Upload

`multipart/form-data`, field `photos[]`, one to ten files.

| Refusal | Status | Field |
| --- | --- | --- |
| missing, not a file, over `max_file_size_in_kilobytes` | 422 | `photos.N` |
| not JPEG, PNG or WebP | 422 | `photos.N` |
| would take the possession past ten (policy or action) | 422 | `photos` |
| too large to decode, over 8,192 pixels, storage ceiling | 422 | `photos` |
| possession or photo of another vault or account | 404 | |

The sentences are the web's, word for word.

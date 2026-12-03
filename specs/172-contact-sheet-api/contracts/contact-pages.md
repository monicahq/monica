# Contract: `GET /api/v1/vaults/{vault}/contacts/{contact}/pages`

Route name `api.v1.contacts.pages.show`, also answering `QUERY`. MCP tool `get-contact-pages` with `vault` and `contact`, answering the same body without the `data` wrapper. 200 on success, 404 for a vault or contact the key cannot reach.

```json
{
  "data": {
    "type": "contact_pages",
    "id": "<contact uuid>",
    "attributes": {
      "structure_version_id": 41,
      "pages": [{
        "id": "<page uuid>", "key": "personal", "label": "Personal", "position": 1,
        "sections": [{
          "id": "118", "title": "Contact information", "position": 1,
          "fields": [{
            "id": "502", "key": "phone", "label": "Phone", "type": "repeater",
            "is_required": false, "is_sensitive": false, "is_hidden": false,
            "value": null, "input": null, "file": null,
            "rows": [{ "id": 77, "position": 1, "fields": [{
              "id": "503", "key": "number", "label": "Number", "type": "phone",
              "is_required": false, "is_sensitive": false, "is_hidden": false,
              "value": "+1 570 555 0100",
              "input": { "value": "+1 570 555 0100", "label_id": 4, "label_wording": null,
                         "year_is_unknown": false, "month_is_unknown": false },
              "file": null, "rows": null
            }]}]
          }]
        }]}]
    },
    "links": { "self": "<this route>", "web": "<contact page>" }
  }
}
```

## `input.value` by field type

| Type | `input.value` |
| --- | --- |
| text, textarea, url, email, phone | string |
| number, duration | number (duration in minutes) |
| boolean | true or false |
| date, recurring_date | `Y-m-d`; `year_is_unknown` and `month_is_unknown` say which part is unknown |
| select, radio | value list item id |
| multiselect | array of value list item ids |
| address | object of `po_box`, `extended`, `street`, `city`, `region`, `postal_code`, `country` (two letter code), or `country_name` when the country is not on the list |
| relation | uuid of the related contact or entity |
| file, image, avatar | `input` is null; `file` is `{id, name, url}` |
| repeater | `input` and `value` are null; `rows` lists each row, in `position` order, with its child fields |

An empty field has `value`, `input` and `file` null. `label_id` and `label_wording` are set only for email, phone and address. Dividers, headings and help texts are left out.

## Writing back through `PUT …/sections/{section}`

| Read | Sent as |
| --- | --- |
| `input.value` | `fields[{field id}]` |
| `input.label_id`, `input.label_wording` | `labels[{field id}]`, `label_wordings[{field id}]` |
| `input.year_is_unknown`, `input.month_is_unknown` | `year_is_unknown[{field id}]`, `month_is_unknown[{field id}]` |
| a row | `fields[{repeater id}][] = {id, values, labels, label_wordings, unknown_year}`, keyed by child field id |

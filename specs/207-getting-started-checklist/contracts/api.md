# API contract: Getting started checklist

## `GET api/v1/me`

`data.attributes` gains:

| Field | Type | Meaning |
| --- | --- | --- |
| `shows_getting_started_guide` | boolean | Whether the guide is shown |
| `is_getting_started_guide_minimized` | boolean or null | Null until the person chooses |
| `getting_started_steps` | object | The eight steps, each with its completion as a Unix timestamp, or null |

```json
{
  "shows_getting_started_guide": true,
  "is_getting_started_guide_minimized": null,
  "getting_started_steps": {
    "first_contact": 1798828800,
    "first_relationship": null,
    "first_life_event": null,
    "first_keep_in_touch": null,
    "first_manual_reminder": null,
    "first_knowledge_note": null,
    "custom_life_event_type": null,
    "custom_contact_template": null
  }
}
```

Every endpoint answering with the same user resource gains the same fields.

`shows_vault_list` is now false for an account created after this change, including through the registration endpoint.

## `PUT api/v1/me/getting-started`

| Field | Rule |
| --- | --- |
| `shows_getting_started_guide` | sometimes, required, boolean |
| `is_getting_started_guide_minimized` | sometimes, required, boolean |

- **200**: the user resource. A field left out keeps its value. Turning the guide on completes the steps the account already proves.
- **422**: a value that is not a boolean.

`getting_started_steps` is not accepted: a step is completed by its action only.

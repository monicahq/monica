# Data model: Contact list filters in dropdowns

No table, column or migration changes. The feature reads what exists.

| Filter | Stored in | Address parameter | Values |
| --- | --- | --- | --- |
| Who is listed | the route segment `{filter}`, remembered on the user | `filter` | `all`, `favourites`, `names-only` |
| Living or deceased | `contacts.is_deceased` | `deceased` | absent, `living`, `deceased` |
| Category | `field_values.value_list_item_ids` | `categories[]` | ids of the account's contact categories |
| Group | `group_members` (`group_id`, `contact_id`, `left_on`, `deleted_at`) and `groups` (`vault_id`, `deleted_at`) | `groups[]` | uuids of groups of the vault |

## Rules

- A contact matches the group filter when it has at least one membership with `left_on` null, not deleted, in a chosen group that is not deleted.
- Filters combine with AND between kinds and OR within categories and within groups.
- A chosen category or group nobody in the current grouping holds stays chosen and matches nobody.
- Validation: `groups` is an array; each value a uuid of a group of this vault, not deleted. With the `groups` flag off, the parameter is dropped before validation.

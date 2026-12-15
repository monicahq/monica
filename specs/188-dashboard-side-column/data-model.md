# Data model: Dashboard with a side column

## `users.dashboard_expanded_sections`

| Property | Value |
| --- | --- |
| Type | JSON, nullable, after `contact_list_direction` |
| Cast | `AsEnumCollection` of `DashboardSectionEnum`, or `array` mapped in the model |
| Meaning | the sections the user keeps expanded; null or empty means all collapsed |
| Written by | `UpdateDashboardSections`, from the web toggle and the API |

## `DashboardSectionEnum`

| Case | Value | Section | View all |
| --- | --- | --- | --- |
| `Attention` | `attention` | Needs your attention | `reminders.index` |
| `KeepInTouch` | `keep_in_touch` | Keep in touch | `vaults.keepInTouch.index` |
| `Favourites` | `favourites` | Favourite people | `contacts.index` with `filter=favourites` |
| `RecentlyViewed` | `recently_viewed` | Recently viewed | none |

Implements `Translatable` for its labels. Order of the cases is the order on screen.

## Rules

- Values outside the enum are refused (web 404 on the route parameter, API 422).
- The stored list is unique and in enum order, so the same choice is always stored the same way.

# Contract: dashboard sections

## Web

`PUT vaults/{vault}/dashboard/sections/{section}`, name `vaults.dashboard.sections.update`

| Input | Rule |
| --- | --- |
| `section` (route) | a `DashboardSectionEnum` value, else 404 |
| `expanded` | required boolean |

An Alpine Ajax request targeting the section receives only its updated HTML. A regular form submission redirects back to `vaults.show`. The vault is scoped as every vault route is.

## API

`PUT /api/v1/me/dashboard-sections`, name `api.v1.me.dashboardSections.update`

```json
{ "expanded": ["attention", "favourites"] }
```

| Input | Rule |
| --- | --- |
| `expanded` | present array, may be empty |
| `expanded.*` | distinct, a `DashboardSectionEnum` value |

Answers `200` with the `UserResource`, whose `attributes` now carry `"dashboard_expanded_sections": ["attention", "favourites"]`. `GET /api/v1/me` returns the same field. Invalid input answers `422`.

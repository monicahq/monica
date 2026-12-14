# Contract: People screen

`GET vaults/{vault}/contacts/{filter}` (`contacts.index`), unchanged except for `groups[]`.

## Parameters

Existing: `query`, `sort`, `direction`, `size`, `categories[]`, `deceased`, `template`, `version`, `change`. New: `groups[]`, uuids of groups of the vault. A uuid outside the vault is refused by validation. Without `{filter}`, the redirect keeps `groups[]` with the others.

## Filter row

| Dropdown | Caption | Trigger reads | Entries | Shown |
| --- | --- | --- | --- | --- |
| Who is listed | Show | the current grouping | Everybody, Favourites, Partial contacts, each with its count when not zero | always |
| Living or deceased | Status | Living and deceased, Living or Deceased | the three | always |
| Category | Category | Any category, the name, or `:count categories` | Any category, then each category held with its count | when somebody in the grouping holds one |
| Group | Group | Any group, the name, or `:count groups` | Any group, then each group by name with its current members in the grouping | when the `groups` flag is on and the vault holds a group |

Then **Clear**, when one dropdown differs from its default, then **Customise view** and the search.

Each entry is a `menuitemradio` link with `aria-checked`, reloaded into `#contacts`. A category or group entry toggles it; the **Any** entry empties the list. **Clear** keeps `query`, `sort`, `direction`, `size` and the template parameters.

## Header

**Add somebody** and **More actions**. **More actions** offers **Statistics**, **Manage duplicates**, **Import a vCard file**, in that order, at every width.

## Narrow screens

The row wraps; the search takes a line of its own under the dropdowns; a menu opens anchored to its trigger, shifted inside the screen, at most the screen less 2 rem wide, and scrolls inside when long.

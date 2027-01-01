# Data Model: Monica Web Clipper V1

Nothing here is stored in Monica. What is sent to it is in [contracts/monica-api.md](./contracts/monica-api.md).

## Connection (`storage.local`)

| Field | Rule |
| --- | --- |
| `instance` | Origin and path, without query, fragment or user information. HTTPS, or HTTP on `localhost` and `127.0.0.1` |
| `clientId` | As given by the instance |
| `accessToken`, `accessTokenExpiresAt` | Renewed one minute before it expires |
| `refreshToken` | Replaced at every renewal, in the same write as the access token |
| `vaultId` | UUID of the default vault |
| `templateIds` | The template chosen for each vault, until M-4 |

States: none → connected → expired (renewal refused) → connected, or none. Expired keeps `instance`, `vaultId` and the draft, and erases the tokens.

## Draft (`storage.session`)

| Field | Rule |
| --- | --- |
| `platform` | Identifier of an adapter |
| `sourceUrl` | Address of the page |
| `profileUrl` | Proposed by the adapter, or null. Saved only when `profileUrlConfirmed` is true |
| `originalText` | Every passage, in order, separated by an empty line. Never modified by an edit |
| `fields` | First name, last name, job title, employer, email, phone, city, country, birthday, note |
| `fields[].origin` | `proposed`, `edited` or `removed`. A new passage never changes an `edited` or `removed` field |
| `birthday` | Day and month, year optional. 29 February is valid without a year |
| `target` | Vault, and either a new contact with a template or an existing contact |
| `progress` | See Save |

One draft at a time. Erased on success, cancellation and disconnection.

## Comparison

One line for each accepted field: current value, proposed value, and a decision.

| Current value | Decisions | Default |
| --- | --- | --- |
| Empty | add, ignore | add |
| Same after trimming, ignoring case for an email | none, shown as already there | none |
| Different, single value | keep, replace | keep |
| Repeated field | add, ignore | add |
| Hidden because sensitive, or no such field | to the note, ignore | to the note |

## Save

| Step | Before it | When the answer is lost |
| --- | --- | --- |
| 1. Create the contact, or update the name | For a name, read the contact again | Creation becomes `unknown`: the next try searches the vault by name, shows what it found and asks |
| 2. Save each section, one request for each | Read the pages again. Stop and show the comparison when a compared value changed | The next try reads the section and skips what is already there |
| 3. Erase the draft, show the link | | |

`progress` holds `contactId`, `creation` (`none`, `unknown`, `done`) and the sections already saved. It is written before and after every request, so a closed window resumes at the right step.

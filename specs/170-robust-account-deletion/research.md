# Research: Reliable account deletion

## R1. Why the deletion refused

`DestroyAccount::destroy()` runs one `delete from accounts`. The database removes the rows that
reference the account by cascade. Nine foreign keys in `database/migrations` have no delete rule
and so refuse a delete of the row they point at:

| Table and column | Points at |
| --- | --- |
| `contacts.structure_version_id` | `structure_versions` |
| `entities.structure_version_id` | `structure_versions` |
| `record_snapshots.structure_version_id` | `structure_versions` |
| `vault_default_templates.structure_version_id` | `structure_versions` |
| `entities.entity_type_id` | `entity_types` |
| `field_values.related_contact_id` | `contacts` |
| `field_values.related_entity_id` | `entities` |
| `marketplace_installations.marketplace_listing_version_id` | `marketplace_listing_versions` |
| `marketplace_listings.marketplace_category_id` | `marketplace_categories` |

The cascade reaches both sides of each of the first eight, and the refusal depends on which side it
removes first. The installation key was found by the test of R6, not by the first search: another account's
installation points at a version of a listing this account published. The last points at a table no
account owns.

MySQL (InnoDB) checks a foreign key row by row, at once. SQLite and PostgreSQL check a rule with no
action at the end of the statement. So the cascade passes there whatever its order, and only MySQL
refuses. This is from the vendors' documentation, not run here. It is why no test in the suite saw it:
the sqlite run cannot, and no test builds an account holding these links.

MySQL documents no order. MY-MONICA-2G is the observed case, and the others have the same shape.

## R2. Cascades in a migration, or explicit order in the action

**Decision**: explicit, ordered removal in `DestroyAccount`. No migration.

The restricting keys are on purpose. `.specify/memory/constitution.md` principles VI and VIII say a
record points at a precise version and nothing deletes records silently. With a cascade on
`contacts.structure_version_id`, deleting a structure version anywhere in the product would delete its
contacts. The account deletion is the one place where that is wanted, so the rule belongs there.

Rejected: cascades on the seven keys (weakens the protection everywhere), and `nullOnDelete` (the
columns are not nullable).

## R3. What the action removes first

Before `delete from accounts`, in one transaction, by the query builder (no model events, and soft
deleted rows included), in this order: the installations of the account's own listings, then
`field_values`, `vault_default_templates`, `record_snapshots`, `contacts`, `entities`, all by
`account_id`. After that no refusing key has a row left to refuse. The cascade does the rest and its
order no longer matters.

`field_values` first, since it points at contacts and entities. `contacts` and `entities` last, since
the cascade removes `structure_versions` and `entity_types` after them.

## R4. What is a transaction and what is not

Stripe first, unchanged and not undone (FR-007). Then, in the transaction, the removals above, the
API keys, the sessions, the flags and `delete from accounts`. The files on disk after the commit. The
disks and photo paths are read before the transaction, since the rows that name them go with the
account. `stopTheSubscription()` returns at once for a subscription already ended, so a second
attempt is safe.

## R5. How a failure reaches the person

The controllers catch only `ProviderUnreachable`, so any other failure is an error page. Decision: a
new `AccountDeletionFailed` exception, thrown by the action when the transaction fails, carrying a translated sentence saying nothing was deleted. The
action calls `report()` with the original exception first, because the controllers catch the new one
and Laravel would not report it (FR-010). Both controllers catch it next to `ProviderUnreachable`.

A file that cannot be removed after the commit is `report()`ed with the account number and the disk,
and does not stop the others (FR-009).

## R6. A test that fails when a tenth key appears

`Schema::getForeignKeys()` returns the delete rule on all three databases. One test compares every key
whose rule is `no action` or `restrict` with the nine above. A tenth fails it and names itself, and
its author decides in `DestroyAccount` whether it needs removing first.

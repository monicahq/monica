# Data Model: Contact Resolution V1

| Entity | Relevant attributes and rules |
| --- | --- |
| Vault | Existing internal key and public address. Resolve the address through the caller's current scope before probing the index. |
| Contact | Existing public UUID and display name, vault ownership, and live deletion and visibility state. Serialize only UUID and name. |
| Field value | Existing `field_values` row for a contact-owned, attached Email or Phone field. Ordinary and repeating-section values participate while visible through the active contact structure. Exclude detached and hidden values. |
| Derived key | Nullable 64-character lowercase hexadecimal SHA-256 digest of the identifier type, a separator and the complete canonical value. Index `(vault_id, resolution_key)`. Permit duplicates. Null denotes a value without a usable canonical identifier. |
| Request | Ephemeral vault, identifier type, raw value and optional request phone country. Authorization context comes from the authenticated actor and credential. |
| Result | Ephemeral status and distinct contacts. Choose status after visibility checks and deduplication. Stable order by public ID. |

## Lookup

Scope to the authorized vault and digest before joining the source field and contact. Require current attachment, ownership, field type, active contact state and effective field access. Compare the full normalized value for candidate rows, then deduplicate by contact and build the public response. Pass only the derived key as the lookup binding. A digest is an indexing aid and should receive the same handling as other derived contact data.

## Source lifecycle

- Generate or clear the key in the same transaction as a change to a source value or its interpretation.
- Audit standard saves, imports and CardDAV writes, vault copies, contact merges, structure changes, snapshots and restoration, and direct bulk writes. Start with `SetFieldValue::write`, used by ordinary writes and import paths. Check direct writes and the bulk lifecycle paths in `MoveRecordToStructureVersion`, `MergeContacts`, and `UndoContactMerge`.
- Keep visibility checks live so deletions, restores, detachments, and permissions take effect even when the underlying value is retained. Treat changes to type, owner, source value or region as key invalidation events.
- Add the nullable column and index first. Enable key maintenance before the backfill. Backfill in bounded primary-key batches with a retry-safe write that skips rows modified since they were read. Reread or reconcile changed rows before exposing the feature. Verify that deployment and fresh installation both converge without an unindexed fallback.

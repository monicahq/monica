# Smart Lists (brief as given, 2026-12-10)

Kept verbatim as the input of `spec.md`. The spec decides; this file holds the operator tables it points at.

## 1. Overview

Smart Lists are dynamic collections of contacts based on user-defined conditions. Unlike static groups, their membership is automatically determined by the data stored in Monica.

A contact enters or leaves a Smart List whenever its data, relationships, activity or time-dependent conditions change.

Smart Lists are scoped to a vault and support contacts across any number of templates, including historical template versions.

The underlying filtering engine is a foundational Monica capability, independent of Smart Lists, intended to support future features such as automations, custom views, reports, advanced search and other record types.

## 2. Smart List management

Users can:

- Create, edit, rename, duplicate, reorder and delete Smart Lists.
- Assign an optional description, icon and color.
- View the number of matching contacts.
- Preview results before saving.

Smart Lists are accessible from the Contacts area of a vault.

Deleting a Smart List never deletes or modifies its contacts.

Contacts cannot be manually added to or removed from a Smart List. Membership is exclusively determined by its saved conditions.

## 3. Template scope

A Smart List can target:

- All contact templates within the vault, including templates introduced later.
- A specific selection of contact templates.

Native contact properties are available regardless of the selected templates.

Custom field availability depends on the selected template scope.

A contact is always evaluated against its actual applied template version, not necessarily the latest published version.

Smart Lists cannot query contacts across multiple vaults.

## 4. Condition model

A condition consists of:

- A criterion.
- An operator.
- A value, when required by the operator.
- Optional criterion-specific parameters.

Available operators and value inputs depend on the selected criterion and its underlying data type.

Users can add, edit, duplicate, reorder and remove conditions.

A Smart List must contain at least one valid condition before it can be saved.

## 5. Logical groups

Conditions are organized into groups.

Each group has one matching mode:

- **Match all conditions (AND):** every child must match.
- **Match any condition (OR):** at least one child must match.

A group can contain individual conditions or other groups.

Users can add, duplicate, reorder and remove groups, and independently change their matching mode.

A maximum nesting depth of five levels is supported.

Empty groups are invalid.

Example:

```text
Match ALL
  Match ANY
    Template is Friend
    Template is Family
  Match ANY
    City is Montreal
    City is Laval
  Last in touch is more than 90 days ago
```

Logical evaluation must preserve group boundaries and must not produce duplicate contacts.

## 6. Native contact criteria

These criteria are available independently of the contact's template.

| Criterion | Operators |
|---|---|
| Name | Is, is not, contains, does not contain, starts with, ends with |
| Template | Is, is not, is any of, is none of |
| Favourite | Yes, no |
| Partial contact | Yes, no |
| Creation date | Date operators |
| Last modification | Date operators |
| Last in touch | Date operators, never |
| Profile picture | Exists, does not exist |

Native criteria must reuse existing Monica behavior and definitions.

## 7. Custom template fields

### 7.1 Fundamental requirements

Monica does not have a fixed contact schema.

Users can create arbitrary templates, sections and fields, with different configurations and versions.

Smart Lists must support every existing data-bearing custom field type, including fields created after the feature is released.

Creating a new field of a supported type must make it available for filtering without additional configuration.

No field name, label, section name or template name may be hardcoded.

Semantic Fields, automatic semantic mappings and AI-based field matching are not introduced.

### 7.2 Field discovery

The field selector dynamically discovers fields within the selected template scope.

Discovery includes:

- Fields from current published template versions.
- Fields from historical versions still applied to existing contacts.
- Shared sections used by multiple templates.
- Fields within repeatable structures.

Unpublished draft fields are excluded.

For each field, expose:

- Field label.
- Field type.
- Section name.
- Parent field or repeater path, when applicable.
- Templates using the field.
- Historical availability, when relevant.
- Supported operators.

Fields inaccessible to the current user must not appear.

### 7.3 Field identity

Conditions reference the stable logical identity of a field, not its display label or physical version identifier.

Field identity must rely on Monica's existing stable section and field identifiers, including the parent path where necessary.

A field appearing in multiple versions of the same section must be resolved across all applicable versions.

A shared field used by multiple templates appears only once in the field selector.

Independent fields remain distinct even when they have identical labels, keys or types.

Renaming a field or section must not break existing Smart Lists.

A newly created field must never inherit an existing condition merely because it reuses a previously deleted field's label or key.

### 7.4 Historical versions

Each contact is evaluated using the field definitions applicable to its own template version.

The same logical field may have different physical identifiers across section versions.

For example:

| Contact | Template | Version | Field label |
|---|---|---|---|
| Alice | Friend | V1 | Birthday |
| Bob | Friend | V2 | Date of birth |
| Charles | Friend | V3 | Birthday |
| David | Professional | V1 | Date of birth |

If the first three fields share the same logical identity, one condition must evaluate all three.

David's field remains independent unless it is explicitly selected.

Field resolution must respect historical field types, configurations and value lists.

Historical versions with incompatible field configurations must not be silently evaluated using the latest configuration.

### 7.5 Multiple field selection

Users can select multiple compatible fields within a single condition.

Example:

- Birthday — Friend template.
- Date of birth — Professional template.
- Born on — School template.

Combined condition:

```text
Any of these 3 fields
  Is in month
  December
```

This is an ergonomic shortcut for an OR group containing individual field conditions.

Each selected field is evaluated independently according to its own applicability, values and configuration.

Fields can only be combined when they share:

- A compatible data type.
- A compatible operator.
- Compatible value input requirements.
- Compatible value domains, when applicable.

Fields with incompatible configurations must be expressed as separate conditions.

For negative comparisons, the interface must clearly communicate that the shortcut matches when any selected field satisfies the negative condition. Users wanting none of the fields to match must use an explicit AND group of negative conditions.

### 7.6 Value Lists

Choice fields use Monica's existing Value Lists and Value List items.

Conditions reference stable item identifiers, never display labels.

Renaming an item must not invalidate a condition.

Two independent Value Lists containing an identically named item are not considered equivalent.

Multiple choice fields can be combined into one condition only when the selected operator and values are compatible across all selected fields and applicable versions.

For the initial release, fields referencing different Value Lists must use separate conditions when filtering by specific items.

Operators that do not depend on specific items, such as `Is empty`, may still be combined.

Deleted or inaccessible referenced items must be handled as invalid references rather than silently replaced.

## 8. Custom field operators

Operators are determined by the actual field type and configuration.

| Field type | Operators |
|---|---|
| Text | Is, is not, contains, does not contain, starts with, ends with |
| Long text | Contains, does not contain |
| Number | Equals, does not equal, greater than, greater than or equal to, less than, less than or equal to, between |
| Date | Date operators |
| Date and time | Date operators |
| Boolean | Is true, is false |
| Single choice | Is, is not, is any of, is none of |
| Multiple choice | Contains any, contains all, contains none |
| Email | Is, is not, contains, domain is |
| Phone | Is, is not, contains, starts with |
| URL | Is, is not, contains, domain is |
| Address | Filter by individual address components |
| Contact relation | Is linked to, is not linked to |
| Entity relation | Is linked to, is not linked to |
| File / Image | Has file, has no file |

The definitive field type inventory must follow Monica's existing field types.

Every existing data-bearing field type must have an explicitly defined filtering behavior. Unsupported operators must not be presented as available.

### 8.1 Structured fields

Structured fields expose individually filterable components where applicable.

For addresses:

- Street.
- City.
- Region.
- Postal code.
- Country.
- Other existing address components.

Each component uses operators appropriate to its data type.

Filtering by an address component must not search unrelated components.

### 8.2 Comparison semantics

- Text comparisons are case-insensitive and support Unicode.
- Numeric comparisons use numeric values, not string representations.
- Boolean false and numeric zero are valid values, not empty values.
- Choice comparisons use item identities.
- Relation comparisons use record identities.
- Date comparisons respect the field's precision.
- Between comparisons include both boundaries.
- File conditions evaluate attachment presence and accessible metadata, not file contents.

Comparisons must use stored structured values rather than formatted display strings.

## 9. Date operators

Date-based criteria support:

- Is on.
- Is before.
- Is after.
- Is between.
- Is in month.
- Is today.
- Is in the past.
- Is in the future.
- Within the last N days.
- Within the next N days.
- More than N days ago.
- More than N days from now.

Relative conditions are evaluated against the current date using the applicable user timezone.

Calendar-day comparisons must remain consistent regardless of the underlying storage timezone.

### 9.1 Recurring dates

Date fields support occurrence-based filtering independently of their original year.

Examples:

- Anniversary occurs within the next 30 days.
- Birthday occurs this month.
- Birthday occurs today.

Occurrence-based operators must be distinguishable from chronological date operators.

A generic date field must not automatically be interpreted as a birthday or anniversary based on its name.

### 9.2 Partial dates

Monica supports dates with unknown components.

- A date with an unknown year may match month-based and recurring occurrence conditions.
- A date with an unknown year must not match chronological comparisons requiring a known year.
- A date with an unknown month must not match a specific month or occurrence requiring that month.
- Placeholder values used internally to represent unknown date components must never be interpreted as real values.

When a comparison cannot be determined from the available date components, the condition does not match.

Recurring leap-day occurrences must follow a consistent, documented convention.

## 10. Missing and unavailable values

Monica distinguishes three field states:

- The field exists and contains a value.
- The field exists but is empty.
- The field does not exist in the contact's applied template.

Custom fields support:

| Operator | Meaning |
|---|---|
| Is empty | Applicable field without a value |
| Is not empty | Applicable field containing a value |
| Exists in template | Field is applicable |
| Does not exist in template | Field is not applicable |
| Has no known value | Field is empty or not applicable |

Standard positive and negative comparisons only match applicable fields containing a value that can be evaluated.

For example:

- `City is Montreal` does not match an unknown city.
- `City is not Montreal` does not match an unknown city.
- `City has no known value` matches an empty or unavailable city.

Detached field values are excluded from all evaluations.

Empty strings, empty collections and structured values without meaningful content follow the existing field type's empty-value semantics.

## 11. Repeatable fields and multiple values

All supported fields remain filterable when they belong to repeatable structures.

### 11.1 Positive comparisons

A contact matches when at least one applicable stored value satisfies the condition.

Example:

```text
Company contains Google
```

The contact matches if any professional experience contains Google.

### 11.2 Negative comparisons

A contact matches when:

- At least one comparable known value exists.
- None of its known values satisfy the corresponding positive comparison.
- No unknown value prevents the negative comparison from being determined.

A contact with both Montreal and Paris addresses must not match `City is not Montreal`.

Collection-specific operators such as `Contains all` and `Contains none` retain their own explicitly defined semantics.

### 11.3 Independent conditions

Multiple independent conditions may match different repeater rows.

Given:

| Company | Position |
|---|---|
| Google | Developer |
| Microsoft | Director |

The following query matches the contact:

```text
Match ALL
  Company is Google
  Position is Director
```

The conditions do not imply that both values belong to the same professional experience.

This behavior must be communicated when users combine criteria from repeatable structures.

Correlated conditions requiring multiple fields to match within the same repeater row are outside the initial scope.

## 12. Groups and tags

| Criterion | Operators |
|---|---|
| Group membership | Belongs to any, belongs to all, belongs to none |
| Groups | Has any, has none |
| Tags | Has any, has all, has none |

Conditions reference existing group and tag identities.

Renaming a group or tag must not invalidate a condition.

## 13. Relationships

| Criterion | Operators |
|---|---|
| Relationship type | Has, does not have |
| Related contact | Is related to, is not related to |
| Relationship status | Active, ended |
| Relationships | Has any, has none |

Relationship criteria must respect:

- Relationship direction.
- Reciprocal relationship types.
- Existing relationship status behavior.
- Full and partial contacts.
- Existing access restrictions.

A relationship condition may combine a relationship type, related contact and status.

When multiple attributes are specified within a single relationship condition, they must match the same relationship.

For example:

```text
Has an active relationship
  Type: Colleague
  Contact: Alice
```

Independent relationship conditions may match different relationships.

## 14. Life events

| Criterion | Operators |
|---|---|
| Life events | Has any, has none |
| Life event type | Has, does not have |
| Life event category | Has, does not have |
| Last life event | Date operators, never |
| Life event participation | Participated within a period, did not participate within a period |

Users can restrict activity criteria to specific life event types or categories.

When multiple attributes are specified within one life event condition, they must match the same event.

Life event criteria must respect existing participation semantics.

The Last in touch criterion must use Monica's existing Last in touch behavior rather than introducing a separate calculation.

## 15. Smart List results

A Smart List reuses Monica's existing contact list experience:

- Contact table.
- Sorting.
- Pagination.
- Column customization.
- Contact search.
- Bulk actions.

Search within a Smart List further restricts its results without modifying its saved definition.

Sorting and column preferences can be saved independently for each Smart List.

When a column is unavailable for a contact's applied template, its value is displayed as unavailable.

Each contact appears only once, regardless of the number of matching conditions, relationships or field values.

The interface displays the current matching contact count.

Existing bulk actions operate on the selected matching contacts using Monica's existing selection behavior.

## 16. Live preview

While creating or editing a Smart List, users can preview matching contacts and their total count.

Results update as valid conditions change.

The interface distinguishes:

- No conditions defined.
- No matching contacts.
- Incomplete conditions.
- Invalid conditions.
- Results being updated.

Incomplete or invalid conditions must not be silently omitted from the query.

The last valid preview may remain visible while a new query is evaluated, provided it is clearly identified as outdated.

Changes only become permanent when the user saves them.

Cancelling an edit preserves the previous definition.

## 17. Dynamic membership

Smart List membership is always derived from its saved definition and current data.

Membership reflects:

- Contact creation, modification, deletion and restoration.
- Contact template changes.
- Custom field changes.
- Group and tag changes.
- Relationship changes.
- Life event changes.
- Changes to Last in touch.
- Template and section evolution.
- The passage of time.

Time-dependent conditions must remain accurate even when no contact data has changed.

Smart Lists do not create static copies of contacts or require manual membership refreshes.

Deleted contacts are excluded.

## 18. Template and field lifecycle

Smart Lists must remain functional as the underlying data model evolves.

| Change | Expected behavior |
|---|---|
| Field renamed | Condition remains valid |
| Section renamed | Condition remains valid |
| Template renamed | Condition remains valid |
| New section version | Compatible logical field is resolved |
| Shared field added to another template | Automatically included when within scope |
| Independent equivalent field created | Not automatically included |
| Contact changes template | Membership is reevaluated |
| Field removed from the latest version | Historical applicable versions remain queryable |
| Field unavailable in every applicable version | Condition becomes invalid |
| Field recreated with the same label | Existing condition is not redirected |
| Field configuration becomes incompatible | Affected condition becomes invalid |
| Value List item renamed | Condition remains valid |
| Referenced Value List item deleted | Affected condition becomes invalid if no longer resolvable |
| Referenced group or template deleted | Affected condition becomes invalid if no longer resolvable |

Historical values that are still valid and attached must remain queryable.

An incompatible field version must never be silently interpreted using another version's configuration.

An invalid condition must never be silently ignored, removed or redirected.

A Smart List containing an invalid condition displays an error and requires correction before valid results can be presented.

## 19. Privacy and access

Smart Lists inherit Monica's existing account, vault, record and field access rules.

Access restrictions apply to:

- Smart List definitions.
- Criterion discovery.
- Field selection.
- Condition values.
- Query evaluation.
- Matching contacts.
- Matching counts.
- Live previews.
- API and MCP responses.

Users must not be able to filter on data they are not authorized to access.

Sensitive fields must not be discoverable or queryable by unauthorized users.

Hiding sensitive values from the results is insufficient: matching contacts and counts must not allow unauthorized users to infer protected information.

If a previously accessible criterion becomes inaccessible, the affected Smart List must not expose results derived from that criterion.

Smart Lists must never expose contacts or information from another account or vault.

Smart Lists are private and are not publicly shareable in the initial release.

## 20. API and MCP

Smart Lists are available through the REST API and MCP.

Supported operations:

- List Smart Lists within a vault.
- Retrieve a Smart List and its definition.
- Create a Smart List.
- Update a Smart List.
- Duplicate a Smart List.
- Delete a Smart List.
- Retrieve matching contacts with pagination.
- Retrieve the matching contact count.
- Discover available criteria and operators.
- Discover applicable custom fields and their identities.
- Discover compatible field configurations and value domains.
- Preview an unsaved filter definition.

Criterion discovery must provide enough information for agents to construct valid conditions without guessing field identities, types, versions or supported operators.

The web interface, REST API and MCP must share identical filtering semantics, validation and access restrictions.

## 21. Initial Smart List suggestions

Monica can offer predefined suggestions to help users discover the feature.

Examples:

- Upcoming birthdays.
- People to reconnect with.
- Recently added contacts.
- Contacts never contacted.
- Incomplete contacts.
- Contacts without a group.
- Contacts without tags.
- Professional network.

Suggestions involving custom fields require users to explicitly select the relevant fields before saving.

Monica must not assume that independently defined fields have equivalent meanings.

Suggestions become regular editable Smart Lists once created.

## 22. Performance and scalability

Smart Lists must remain usable in vaults containing large numbers of contacts, templates, historical versions, custom fields and repeatable values.

The feature must support:

- Paginated results without loading the entire matching collection.
- Efficient matching contact counts.
- Nested logical conditions.
- Multiple selected fields across template versions.
- Large field discovery inventories.
- Responsive live previews.

The same contact must not be counted multiple times because of matching field values or relationships.

Expensive queries must fail gracefully rather than returning incomplete or misleading results.

Performance optimizations must not change filtering semantics or weaken access restrictions.

## 23. Reusable filtering capabilities

The filtering engine must remain independent of Smart Lists.

It must support the following reusable capabilities:

- Recursive logical groups.
- Extensible criterion discovery.
- Type-specific operators.
- Stable field identity resolution.
- Historical field version resolution.
- Field configuration compatibility.
- Value domain compatibility.
- Permission-aware filtering.
- Consistent query validation and evaluation.

New Monica features should be able to introduce additional criteria without changing the fundamental condition and group model.

Future consumers may include:

- Automations.
- Advanced search.
- Custom views.
- Reports and statistics.
- Dashboards.
- AI agents.
- Other record types, including entities and life events.

## 24. Out of scope

The initial release excludes:

- Semantic Fields.
- Automatic semantic field mapping.
- Cross-vault Smart Lists.
- Smart Lists targeting entities or life events directly.
- Reminder and possession criteria.
- Advanced aggregations and calculated fields.
- Correlated repeater row conditions.
- Multi-level relationship traversal.
- Custom formulas and SQL.
- Manual membership overrides.
- Smart Lists referencing other Smart Lists.
- Public sharing.
- Marketplace distribution.
- Automation triggers.
- AI-generated conditions.
- Alternative views such as Kanban, calendar and map.
- Full-text search inside attached files.

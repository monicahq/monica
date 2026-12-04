# Research: Read a contact's sheet through the API and MCP

## R1. One document, not a list

- **Decision**: `GET /vaults/{vault}/contacts/{contact}/pages`, a `show` returning one `contact_pages` document holding every template page.
- **Rationale**: an `index` must be paginated (api-writer skill), and paging the pages would cost the one request SC-004 asks for. `contacts.markdown.show` is the precedent for a second read of one contact.
- **Alternatives**: adding the pages to `contacts.show` (every contact read and list would pay for it); one request per page (breaks SC-004).

## R2. The noun is "page"

- **Decision**: the route, the resource type and the tool say `pages`, the word the template API already uses (`StructureVersionPageResource`, `get-template-version`). "Sheet" stays a word of the spec, not of the API.
- **Alternatives**: `sheet`, `field-values` (not in the glossary, and the second hides the pages and sections).

## R3. `value` keeps its meaning, `input` is new

- **Decision**: each field carries `value`, the formatted wording, exactly as `EntityResource` and `LifeEventResource` give it, and `input`, the shape `update-contact-section` accepts.
- **Rationale**: `value` already means the formatted wording in two API reads; giving it the typed meaning here would make one word mean two things.
- **Alternative**: a typed `value` and a `formatted_value` (contradicts the two existing reads).

## R4. Where the input shape is computed

- **Decision**: a new `App\Helpers\FieldValueInput` mapping one `FieldValue` to its input, per field type. It is the inverse of `FieldValueRules` and of what `SetFieldValues` stores. Today the inverse lives only in `resources/views/components/field-input.blade.php`, which a resource cannot call.
- **Rationale**: about fifteen type branches, each worth a unit test, which `tests/Unit/Helpers` gives directly.
- **Alternative**: a private method in the resource (testable only through HTTP, one request per type).

## R5. Repeater rows are all returned, in stored order

- **Decision**: every row, ordered by `position` then `id`, each carrying its `position`, with no paging.
- **Rationale**: the section update replaces a repeater with the rows it is sent and renumbers them in that order, so a client writing back needs all of them, in stored order, or every round trip would reshuffle positions. A notes repeater the page shows newest first therefore reads oldest first here.

## R6. Sensitive fields

- **Decision**: `is_hidden` true and `value`, `input`, `file` and `rows` null, as `EntityResource` marks it. The scope check is the private `reachesSensitiveFields()` every API controller repeats.

## R7. Files and relations

- **Decision**: a file, image or avatar field has `input` null (the API refuses files on write) and `file` as `{id, name, url}`. A relation's `input` is the related record's uuid and its `value` the name.

## R8. No visit, no journal entry

- **Decision**: the read dispatches neither `RecordContactVisit` nor `LogUserAction`, so the MCP tool is `IsReadOnly`, unlike `get-contact` and `get-contact-markdown`.

## R9. String route parameters

- **Decision**: the controller takes `string $vault, string $contact` and looks them up inside the account, as `ContactController` does, not bound models as `ContactMarkdownController` does.
- **Rationale**: `answerThroughApi()` calls the controller with the identifiers as strings, so a bound model would never reach it.

## R10. Left out

Reminders on date fields (`list-contact-reminders` covers them), values set aside by a template change, and the Overview and Relationships tabs (FR-007).

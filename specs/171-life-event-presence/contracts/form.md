# Contract: the life event form

## Fields the panel submits

To `contacts.lifeEvents.create`, `contacts.lifeEvents.update` and `vaults.lifeEvents.create`, in
addition to what it sends today:

| Field | Sent when | Value |
| --- | --- | --- |
| `user_was_there` | The switch is on | `1` |

An unchecked switch sends nothing, which the controllers read as `false`
(`$request->boolean('user_was_there')`). `SaveLifeEventRequest` adds `'user_was_there' =>
['nullable', 'boolean']`.

`duration_in_minutes` keeps its name and its rules. It is now a hidden input filled from the visible
number and unit (research R10).

## What a view test may assert

From `.claude/rules/testing.md`, the markup contract of the details step:

- an `input` of type `checkbox` with `role="switch"`, `id="user-was-there"`, `name="user_was_there"`;
- a `label` with `for="user-was-there"` reading “I was there”;
- the switch unchecked when adding, and checked when editing a life event stored with `true`;
- after a refused submit, the switch at the value sent;
- on the vault dashboard, the projection's `step` is `pick`, its `subject` is null and it carries `me`;
- a radio custom field rendered inside `role="radiogroup"` with `aria-labelledby` pointing at its
  label;
- the Duration detail's hidden `name="duration_in_minutes"` and its `role="radiogroup"` of two units.

Nothing about classes, colours or sizes is asserted.

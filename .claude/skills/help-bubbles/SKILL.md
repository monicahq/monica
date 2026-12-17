---
name: help-bubbles
description: When and how to add a help bubble (x-help) and the help centre page it points at. Use when creating or changing a form, a setting or a concept a reader may not understand, or when help, a question mark or a guide link is mentioned.
---

# Help bubbles

A question mark beside something on a screen. Opened, it explains it in a few sentences and links to the full guide in the help centre (`docs/portal`).

## When

Only when the label alone does not show the consequence:

- a step that cannot be undone, or that locks something;
- something sent elsewhere (an email, a device, another person);
- a term Monica gives its own meaning (vault, partial contact, template version, sensitive field);
- a choice between two modes whose difference shows later.

Never for a self-explanatory label, a validation message, or a sentence the screen already prints. At most one per section; a section needing two has the wrong wording, fix that instead. Most sections need none.

## How

```blade
<x-help
  :label="__('Help about the email address')"
  :title="__('What does this address do?')"
  guide="account.profile#your-email-address"
>{{ __('Sign in links, password resets and security warnings all go to this address.') }}</x-help>
```

- `label`: "Help about" plus the thing, one translated string. Never a bare "Help".
- `title`: the reader's question, ending with `?`.
- Body: three sentences at most, what happens, not what the screen looks like.
- Optional `example` slot, after the explanation, set in the reader's world (a person, a relative, a phone), only when one sentence still leaves them guessing.
- `align="right"` near the right edge.

## Which guide

`guide` is a page `id:` from the frontmatter (`grep -rh "^id:" docs/portal/en`), never a URL, written as a plain attribute, not bound. Point at the page that explains the thing, not an index. When one `##` section answers the question, append `#` and the heading in lower case joined by dashes. Never a `###` heading.

No page or no section answers it: write it in the same change with the `writer` skill, in `docs/portal/en`, with today's `last_updated`. `HelpGuideCoverageTest` fails on a missing guide, page or section.

## Where

- Beside a section title: the `help` slot of `x-page-section`.
- Beside a control: right after it or its label, same row.
- Never inside a heading or a `<label>`: its name would join theirs.

`x-help` already handles opening, closing, one bubble at a time, the new tab and narrow screens. Do not rebuild any of it.

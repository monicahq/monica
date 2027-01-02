# Research: First polish pass on the shared components

Measured on 2027-01-01 in Chromium, on the example account, with the six screens of FR-002.

## R1. Preventing a second submission

- **Finding**: pressing "Create the contact" five times on a server slowed by 1.5 s sent five requests and created **five
  contacts**. Of 271 forms, 89 go through Alpine Ajax, which already refuses a second press; nearly all of the other 182 have no guard.
- **Decision**: one `submit` listener on `window`, for every form whose method is not GET. It marks the form as sent and
  cancels any further submission. `pageshow` clears the mark, for the Back button.
- **Evidence**: a prototype sent one request and created one contact; a refused save and the Back button left the form usable.
- **Why there**: Alpine Ajax listens on `document` and stops the event, so `window` only sees forms the browser sends itself.
  A form cancelled by its own code is skipped through `defaultPrevented`. Downloads are links or GET forms. The screen that
  authorizes an application is left out: its answer can open that application and leave the page in place.
- **Stop button**: the browser reports the interrupted request with `navigateerror`, which releases the form. A browser without the Navigation API keeps the form blocked until the page is reloaded.
- **Rejected**: disabling the button on click, which drops its name and value from the request; a guard in `x-form`, which
  misses the forms written without it.

## R2. Showing that a save is under way

- **Decision**: after 150 ms, the pressed button gets `aria-busy="true"`. `x-button` then hides its label without removing it
  and centres a spinner over it, so its width does not change. A live region added to the form says "Working…", a text read from `partials/meta`.
- **Why in the form**: an open dialog hides the rest of the page from screen readers, and many forms are in dialogs.
- **Why 150 ms**: a fast answer shows the pressed state only, with no flash. The guard of R1 is immediate.
- **Alpine Ajax**: `ajax:send` starts it, and it ends when the library gives the button back. `ajax:sent` is not sent when the
  connection fails.
- **Rejected**: replacing the label with "Saving…", which changes the width and is wrong for a deletion.

## R3. The pressed state

- **Finding**: no shared component has one. The existing colours cannot supply it: in the dark theme, the hover and hairline
  colours are the same.
- **Decision**: one utility, `pressed-overlay`, lays 10% of the text colour over the background on `:active`. It works on
  every fill and both themes without a new colour, and appears without a transition.
- **Contrast**: computed on the button fills, text stays at 4.65:1 or more. Muted text in the light theme would fall to
  4.27:1, so controls with muted text switch to the ink colour while pressed.
- **Rejected**: shrinking the control, which is motion and looks wrong on a full-width row.

## R4. Reduced motion

- **Finding**: with the setting on, 3 to 30 elements per screen keep a 150 ms transition. They use a transition class without a
  duration, which ignores the `--duration-*` variables set to zero.
- **Decision**: in the existing media query, one rule sets every transition to zero and every animation to none. Tried on
  the contact record, it left none.
- **Rejected**: adding a duration to each class, which the next one written would miss.

## R5. One transition for menus

- **Finding**: `x-actions-menu` (47 uses) and `x-multi-select` have none, the language and currency pickers and the
  notification panel fade in 120 ms, the searchable list in 150 ms both ways, and the others in 170 ms in, 150 ms out.
- **Decision**: the fade of `x-dropdown` everywhere. It is the most common and uses the existing variables.

## R6. Confirmation countdown

- **Finding**: a fixed `setTimeout` of 4.5 s, whatever the pointer or the focus does. The dismiss button has no focus ring.
- **Decision**: keep the time left in the component, stop it on hover or focus, resume on leaving, and pause the bar with it.
- **Rejected**: reading the end of the bar's animation, which never comes with reduced motion.

## R7. Refreshing a list

- **Decision**: add `dim-when-busy` to the contact list, which lacks it, and delay the dimming by 150 ms everywhere.

## R8. Changing the theme

- **Finding**: the background changes at once while controls fade for 150 ms, so they pass through intermediate greys.
- **Decision**: suspend transitions while the theme changes, in the existing theme store.

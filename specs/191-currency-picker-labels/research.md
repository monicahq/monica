# Research: Currency picker labels

## Use the existing localized name lookup

**Decision**: Read `CurrencyCodes::nameOf()` in the current app locale for every picker option. Treat a missing result or a result equal to the uppercase code as no separate name.

**Rationale**: The existing lookup reads the currency name from ICU and already caches results by locale. A local probe produced `Roupie indonésienne` after capitalization in French for IDR, and current helper tests cover XAD falling back to its code in English. The public API calls `CurrencyCodes::label()` separately, so no translated label needs to be split or changed for API callers.

**Alternatives**: Do not parse translated labels containing a code. Currency symbols can repeat the code. Flags require a mapping that does not fit currencies shared by several countries.

## Change the shared picker at its source

**Decision**: Keep `x-currency-picker` and edit its rows and trigger in place. Remove the gradient method that supplied those rows.

**Rationale**: All six forms get their options from `pickerOptions()` and render the same picker. The gradient method has no other production caller. The settings code picker and locale flags are separate surfaces.

**Alternative**: Replacing the listbox with the settings code picker would change interaction and go beyond the requested presentation change.

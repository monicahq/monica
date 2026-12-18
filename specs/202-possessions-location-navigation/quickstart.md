# Quickstart: Moving through the possessions screens without reloading

Prerequisites: a vault with possessions in at least three nested locations, one possession with a transaction, an
insurance record, a loan and two photos. Open the browser's network panel, filtered on documents.

| # | Do | Expect |
| --- | --- | --- |
| 1 | All possessions, pick three locations | one fetch each, no document load; the marked entry follows; the vault navigation does not flash |
| 2 | Scroll down, pick the last location | the page does not jump to the top |
| 3 | On the possession, pick each of the nine sections | the header and photo stay; the tab's title follows ("Loans of …") |
| 4 | In Transactions, Loans, Insurance reached this way | add, edit and delete one entry each; open the photo viewer on Overview |
| 5 | Pick two sections, back, forward, reload | the right section every time; back to the first page shows it |
| 6 | Keyboard only, Tab to a location, Enter, then a section, Enter | focus is on the picked entry; the screen reader says its name and "current page" |
| 7 | Ctrl or Cmd click an entry; then disable JavaScript and click | a new tab; then a full page load |
| 8 | Network throttled to Slow 3G, pick A then B quickly | the screen and the address bar end on B |
| 9 | Network offline, pick an entry | the region dims and stays; reload once back online |
| 10 | Delete the location in another tab, then pick it | the same not found page as a full load |
| 11 | Switch the account to Arabic and repeat 1 and 3 | same behaviour, layout mirrored |

Automated: `php artisan test --filter=Possession`.

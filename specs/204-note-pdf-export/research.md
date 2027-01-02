# Research: Export a note as PDF

## R1. Does this need a new library?

**Decision**: no. The browser prints the note page, styled for paper.

**Evidence**: one note with headings, tasks, a quote, a table and thirteen scripts was rendered through
each candidate on 2026-12-25. TCPDF was not rendered: it ships no fonts, so its row rests on its source.

| Candidate | Licence | Scripts | Verdict |
| --- | --- | --- | --- |
| Browser print | none needed | All correct, emoji included | Chosen |
| dompdf 3.1 | LGPL 2.1 | Arabic reversed. Hindi, Tamil, Bengali, Sinhala, Thai, Chinese, Japanese and Korean come out as empty boxes with its own fonts. Shaping is an [open issue](https://github.com/dompdf/dompdf/issues/2619) | Rejected |
| mPDF 8.3 | GPL 2.0 only | All correct except emoji | Rejected: declared `GPL-2.0-only`, which is incompatible with AGPL 3.0, and adds 95 MB of packages |
| TCPDF 7.1 | LGPL 3.0 or later | Substitution code for Devanagari, Thai and Hangul, none found for Tamil, Bengali or Sinhala | Rejected |
| Headless Chrome (Browsershot, Gotenberg) | varies | Not tested | Rejected: every self hosted instance would have to install and run a browser |

**Cost of the choice**: the reader confirms in the browser's window, and the API cannot return a PDF.

## R2. What must change on paper?

**Decision**: `print:` utilities on the note screen and its folder column. `resources/css/print.css` stays as it is.

**Evidence**: a 60 section note printed from Chromium, before and after the same rules were injected in the page.

| | Today | With the rules |
| --- | --- | --- |
| Folder column, buttons, folder name, edit date | Printed | Gone |
| End of a long code line, a long address and a 12 column table | Cut off, missing from the PDF | Present |
| Dark theme with the Markdown source on display | Not tested | Light page, formatted note |
| Last line of the note | Present | Present, 35 pages |
| Headings alone at the foot of a page | None | None |

- `print.css` already sets the margin and the page breaks, and the shell already hides its top bar.
- The page title is the note's title, which browsers use to propose a file name.
- A narrow column breaks inside words ("Colu mn1") when a table has many columns. Accepted: the alternative is losing the last columns.
- Rejected: a separate print page, a second rendering of the same note to maintain.

## R3. Where does the action go?

**Decision**: its own button beside the Markdown menu, labelled Export as PDF.

- Rejected: a line in the Markdown menu, whose name does not announce a PDF.
- Rejected: the label Print, which says less, and whose existing string is the artwork ("Estampe" in French).

## R4. How is a browser that cannot print detected?

**Decision**: by the absence of `window.print`. A browser embedded in another application may have the
function and do nothing; no reliable sign of that exists, so the reader gets no message there.

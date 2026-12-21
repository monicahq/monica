---
id: 01M9RQZ2QVZ0D0GSMWZ889XZDQ
title: Imported notes now keep leading indentation and trailing blank lines
type: fix
area: Contacts
published_at: 2026-12-21T07:19:38Z
link: /vaults
---
Until now, a note brought over with an import lost the spaces and blank lines at its very start and end, so a note opening with an indented code block lost its indentation. Now an imported note keeps its leading indentation and trailing blank lines. Windows line endings become Unix line endings, and HTML tags are still removed.

---
id: 01M9TQRBAJ3ZX265MWS8JEGHFX
title: Large imports now start instead of failing with an error
type: fix
area: Import
published_at: 2026-12-14T16:56:42Z
link: /settings/account/imports
---
Until now, starting an import of a big file could fail with an error page, because Monica ran out of memory while checking the file against your plan’s limits. Nothing was written, and you could not go any further. Now Monica checks the file in small batches, so a large import starts as it should.

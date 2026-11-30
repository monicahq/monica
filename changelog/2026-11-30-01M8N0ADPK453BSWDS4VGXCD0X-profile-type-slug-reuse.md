---
id: 01M8N0ADPK453BSWDS4VGXCD0X
title: The slug of a deleted profile type can be used again
type: fix
area: Account settings
published_at: 2026-11-30T01:15:14Z
link: /settings/account/entity-types
---
Until now, once you deleted a profile type, its slug stayed taken for good. Creating a new type with the same slug was refused, saying another type already used it.

Now, when you create a type and ask for the slug of a type you deleted, the new type gets it.

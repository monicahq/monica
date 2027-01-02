---
id: 01MAJF17M9695XJ8MN18BZ3HAS
title: Sensitive fields can now be changed only by connections allowed to read them
type: fix
area: API
published_at: 2026-12-24T15:25:55Z
---
Until now, an API key or an assistant that was not allowed to read your sensitive fields could still
change them, or change a template in a way that made them readable. Now Monica refuses both, unless you gave
the key access to sensitive fields. Nothing changes when you edit them yourself in Monica.

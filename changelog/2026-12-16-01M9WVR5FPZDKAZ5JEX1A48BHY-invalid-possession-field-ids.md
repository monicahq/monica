---
id: 01M9WVR5FPZDKAZ5JEX1A48BHY
title: Invalid possession field IDs now return a validation error
type: fix
area: Possessions
published_at: 2026-12-16T21:58:03Z
---
Until now, if you sent an invalid field ID when saving a possession’s field values through the API or MCP, you could get a server error on PostgreSQL. Now Monica tells you that the field does not belong to that possession type and leaves the values unchanged.

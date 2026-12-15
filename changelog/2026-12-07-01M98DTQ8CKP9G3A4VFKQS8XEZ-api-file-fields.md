---
id: 01M98DTQ8CKP9G3A4VFKQS8XEZ
title: Apps can now send and download the files of contacts, life events and records
type: improvement
area: API
published_at: 2026-12-07T14:16:53Z
link: /docs/api/changelog
---
Until now, an app connected to Monica could not add a photo or a document to a contact, a life event or a record, apart from creating a record, and could only read the name of a file held by a life event or a record. Now the API takes a file in every field that holds one, keeps it when an update leaves it out, replaces it with a new one and removes it when it is sent empty. The files of life events and records can also be downloaded, as the files of contacts already could. Assistants connected through MCP still cannot send a file.

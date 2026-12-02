---
id: 01M8PBRXW60NT81TC22CTAGFH3
title: Number fields now enforce their smallest and largest values
type: fix
area: Contacts
published_at: 2026-12-02T13:54:33Z
---
Until now, a number field with a smallest and largest value accepted numbers outside that range, whether you typed them on a contact page or wrote them through the API.

Now the field refuses those numbers and explains the limit instead, so the value you configured is the value Monica keeps.

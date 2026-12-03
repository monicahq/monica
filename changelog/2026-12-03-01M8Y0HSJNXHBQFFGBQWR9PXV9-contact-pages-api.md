---
id: 01M8Y0HSJNXHBQFFGBQWR9PXV9
title: Apps and assistants can read everything written on a contact
type: feature
area: API
published_at: 2026-12-03T13:12:25Z
link: /docs/api/changelog
---
Until now, an app or an assistant connected to Monica could change a section of a contact but could not read what that section held, except by reading the whole contact as one Markdown document. Now the API and the MCP server give every page of a contact, its sections and each field with its value, the way the contact page shows them. Each value comes in the shape it is saved in, so an assistant can read a phone number, correct it and save it back. Values of sensitive fields stay out of reach unless the key was created to see them.

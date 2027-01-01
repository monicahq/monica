<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/github/app_dark_mode.webp">
    <img alt="The Monica dashboard of a vault, showing its timeline, favourite people and recently viewed contacts, surrounded by pandas." src="docs/github/app_light_mode.webp">
  </picture>
</p>

<h1 align="center">Monica</h1>

<p align="center">
  <em>Monica is your open-source personal database for life.</em>
</p>

<p align="center">
  <a href="https://trendshift.io/repositories/697?utm_source=repository-badge&amp;utm_medium=badge&amp;utm_campaign=badge-repository-697" target="_blank" rel="noopener noreferrer"><img src="https://trendshift.io/api/badge/repositories/697" alt="monicahq%2Fmonica | Trendshift" width="250" height="55"/></a>
</p>

<p align="center">
  <img src="https://img.shields.io/github/stars/monicahq/monica?style=flat-square&color=111111&label=stars" alt="Stars">
  <img src="https://img.shields.io/github/v/release/monicahq/monica?style=flat-square&color=111111&label=release" alt="Release">
  <img src="https://img.shields.io/docker/pulls/library/monica?style=flat-square&color=111111&label=docker%20pulls" alt="Docker pulls">
  <img src="https://img.shields.io/badge/MCP-supported-blue" alt="Supports MCP">
  <img src="https://img.shields.io/badge/LICENSE-AGPL-blue" alt="AGPL license">
</p>

## Introduction

Monica is an open-source personal database for documenting your life. It helps you remember the people you care about, the things you own, the experiences you live, and the knowledge you accumulate, while keeping you in control of your information.

Monica started as a personal CRM. Remembering the people you care about is still at its heart. Write down a dinner with a friend once and you can find it on your vault's timeline and on their page. Keep the recipe in a note, too, so you can make it again next year.

### Is Monica for you?

You can start with one birthday you keep forgetting, a list of books you lend to friends or the repair history of your bike. You don't need to design a database or connect an AI assistant.

Each account belongs to one person. Adding a friend doesn't notify them. You can share a contact by link and choose what the recipient can read. They can't edit the record.

We also want couples, families, households and small organizations and communities to keep records together without giving up their private notes. Shared editing is a [goal for the people we build for](docs/STRATEGY.md#who-we-build-for), not a feature available today.

### Where to start

Use [the hosted service](https://my.monicahq.com) or run Monica on your own server for free. The [user guide](https://my.monicahq.com/docs) covers both options.

## Main features

- **Vaults** keep separate parts of your life apart, such as family, friends and work.
- **Contacts** hold what you know about each person, laid out by templates you design.
- **Life events** appear on the vault's timeline and on the timeline of each participant.
- **Relationships and groups** describe how the people you know are connected.
- **Reminders** bring back the dates that matter, by email or through another notification channel.
- **Possessions and locations** track the things you own and the places in your life.
- **Knowledge** keeps your notes and lists in folders.
- **A JSON API and an MCP server** let your own scripts and AI assistants work with your data.

## Documentation

A running instance serves its own documentation:

| Address | What it holds |
| --- | --- |
| `/docs` | The product guide, for people using Monica |
| `/docs/api` | The reference of the JSON API |
| `/docs/mcp` | The tools the MCP server offers to AI assistants |

The [documentation index](docs/README.md) connects the user guide, product specification and engineering rules.

## Contribute

Do you want to lend a hand? That’s great! We accept contributions from everyone, regardless of form.

Here are some of the things you can do to help.

### Contribute as a community

- Unlike Fight Club, the best way to help is **to actually talk about Monica** as much as you can in blog posts and articles, or on social media.
- You can answer questions in [the issue tracker](https://github.com/monicahq/monica/issues) to help other community members.
- You can financially support Monica’s development [on Patreon](https://www.patreon.com/monicahq) or by subscribing to [a paid account](https://monicahq.com/pricing).

### Contribute as a developer

- [The contributing guide](CONTRIBUTING.md) explains how to report a problem, suggest a feature and send a change.
- [The developer setup guide](docs/contributing/developer-setup.md) gives every command to run to get Monica working on your machine, and to check a change before you send it.

## Product strategy

We want what you record today to remain useful decades from now, even if you change tools. Before proposing a feature, read [Monica's strategy](docs/STRATEGY.md) for the problems we want to solve and [where we draw the line](docs/STRATEGY.md#where-we-draw-the-line).

### Why open source?

You should be able to check how Monica handles your information. You can inspect the code yourself or ask someone you trust to review it. You can also run your own copy, independently of our hosted service.

The memories you keep may outlast the people who built the software. An open licence lets others maintain Monica over time. Our community already shapes it by translating the guide, fixing bugs and contributing ideas from lives different from our own.

### Patreon

You can support the development of Monica [on Patreon](https://www.patreon.com/monicahq). Thanks for your help.

## Team

Our team is made of two core members:

- [Regis (djaiss)](https://github.com/djaiss)
- [Alexis Saettler (asbiin)](https://github.com/asbiin)

We are also fortunate to have an amazing [community of developers](https://github.com/monicahq/monica/graphs/contributors) who help us greatly.

## Thank you, open source

Monica makes use of numerous open-source projects and we are deeply grateful. We hope that by offering Monica as a free, open-source project, we can help others in the same way these programs have helped us.

## License

Copyright © 2016–2027

Licensed under [the AGPL License](/LICENSE.md).

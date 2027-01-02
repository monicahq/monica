<!--
SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Monica strategy

**Version:** 1.1 · **Last reviewed:** 2027-01-01 · **Maintained by:** Monica project maintainers

**Monica is your open-source personal database for life.**

This strategy guides product decisions across the application, marketing website, mobile applications, CLI, integrations, and documentation. It describes what we want Monica to become. For what you can do today, see the [user guide](https://my.monicahq.com/docs).

## Mission

Help people remember what matters in their lives, preserve what they know together, and stay in control of their personal information.

We believe technology should help people live richer lives, maintain meaningful relationships, and preserve the information that matters to them, without exploiting their attention or their data.

## Vision

Become the most trusted personal database for documenting a lifetime and passing on shared knowledge across generations.

We want information documented today to remain useful decades from now, accessible to people and the AI assistants they choose, regardless of how technology evolves.

## Positioning

Monica is an open-source personal database for documenting your life. It helps you remember the people you care about, the things you own, the experiences you live, and the knowledge you accumulate, while keeping you in control of your information.

Unlike traditional note-taking applications, Monica organizes personal information into structured, interconnected records that become more valuable over time.

Monica pioneered the personal CRM category. Personal relationship management remains a fundamental part of the product, but our ambition extends beyond relationships to the documentation of life itself.

Monica works on its own and connects to external applications, scripts, and AI assistants. Our ambition is to make it just as natural for a family or a small community to keep a common record as it is for one person to keep a private one.

## Strategic pillars

### 1. Personal relationship management

Help people remember the details that matter about the people they care about.

Monica provides tools to document relationships, interactions, conversations, important dates, shared experiences, and personal details.

We help people maintain meaningful relationships. We do not automate the human effort that makes those relationships meaningful.

### 2. Life documentation

Give people a place to document the information that matters throughout their lives.

This includes personal and shared knowledge, possessions, places, experiences, memories, important events, and the connections between them.

It also includes what people intend to do about them, such as calling a friend back, renewing the home insurance or returning a borrowed book. A task keeps that intention next to the people and things it concerns, then stays as a record of what was done. We explain [where tasks stop](#where-tasks-stop).

Everyone's life is different. Monica should provide enough flexibility to accommodate these differences without imposing unnecessary complexity.

### 3. Independent memory for AI

Give people and groups a lasting, structured source of context for the assistants they choose. The people who maintain that knowledge should control it, independently of any AI provider.

People should be able to change assistants without losing years of accumulated knowledge about themselves and their lives.

Monica should be as useful to external agents and applications as it is to humans using its interface.

Monica must remain fully useful without AI. Personal knowledge must outlive the tools used to access it.

People choose whether to connect an assistant, what it can access, and when to revoke that access. Before granting access, they should understand what the assistant can read or change. No particular provider should be required.

### 4. Data ownership

People control their private records. For shared records, everyone involved should know who can read, change, export, or delete them and what happens when someone leaves.

Users should be able to access, export, move, and self-host their data without unnecessary restrictions.

Open source, interoperability, portability, and transparency are fundamental characteristics of Monica, not optional selling points.

People should stay because they love Monica, not because leaving is difficult.

### 5. Shared memory and continuity

Help people build a common record without giving up a private one. People should be able to choose what they share, with whom, and under what conditions.

A family history should outlast its first author. An association should be able to hand its records to the next committee without handing over a volunteer's personal account. Shared knowledge should never depend on one person staying in the group.

## Product principles

- **Simplicity.** Powerful features should be easy to understand and use.
- **Privacy.** Monica will never sell personal information, use it for advertising, or track people for commercial profiling. We must explain what operational data we collect and limit it to what we need to run and protect the service.
- **Independence.** Users should not depend on a particular company, platform, or AI provider to access their personal knowledge.
- **Longevity.** Build for decades, not technology cycles.
- **Interoperability.** Personal information should be accessible through documented APIs and open protocols.
- **Flexibility.** Monica should adapt to people's lives, not the other way around.
- **Collaboration.** Keep participation optional and private information private by default. Joining a shared space should never expose someone's personal records.
- **Accessibility.** The product should be usable by people regardless of their abilities, language, or technical expertise.
- **Transparency.** Be honest about what we build, why we build it, and how the product works.
- **Respect.** Respect people's time, intelligence, attention, privacy, and money.
- **Personality.** Build software that feels human, thoughtful, and enjoyable to use.

## Who we build for

Monica is for individuals and small groups who deliberately document the people, relationships, knowledge, and experiences that matter to them. Some need a private record, others need a shared one, and many need both.

### Primary audiences

#### Individuals

People who want to maintain meaningful relationships, organize personal knowledge, and remember important details. They might keep track of a friend's preferences, the places they have lived, or the history of a possession.

This includes personal CRM users and people who enjoy managing their own knowledge. Someone who never shares a record or learns how databases work should feel equally at home.

#### Couples, families, and households

People who share parts of their lives and want a common record of family ties, friendships, possessions, experiences, important documents, or responsibilities.

A couple should be able to maintain one home inventory together while keeping their personal notes private. Relatives should be able to add their memories to a family history without each maintaining a separate copy.

#### Small organizations and communities

Charities, nonprofits, community organizations, clubs, associations, volunteer groups, and small professional networks whose work depends on lasting relationships.

A charity may want to remember how volunteers and supporters have contributed. A club's next committee may need to understand why earlier members made a decision. They need continuity without the complexity of enterprise software.

### Cross-cutting audience: AI power users

People in any of these audiences may want an assistant to understand their context without explaining it again every time they change tools. They need [independent memory](#3-independent-memory-for-ai) they can use with their chosen provider.

An assistant may only access what the person using it can access and has chosen to delegate. Connecting an assistant to a club's records must never give it access to other members' private notes. Nobody needs an interest in AI to use Monica.

### What our audiences have in common

Their information often sits in several tools. They want to connect related facts, retrieve them years later, and decide who can see them. They value simple, flexible tools, privacy, portability, and long-term control over personal and shared knowledge.

### Who we do not primarily build for

We do not design Monica around sales pipelines, marketing campaigns, complex enterprise workflows, project management, or real-time team communication. Employee surveillance and performance management are outside our purpose. People who only need file storage or document editing are better served by dedicated tools.

The problem matters more than the organization's label. A charity's need to remember a volunteer's contributions fits. Its need to run a marketing campaign does not.

### The role of collaboration

Collaboration should help people maintain one reliable record together without duplicating information or giving up privacy. Monica should be as natural to use alone as it is to use together.

Shared editing is a direction for the product. [Today's personal accounts and read-only links](../.specify/memory/constitution.md#current-account-and-sharing-rules) do not provide it.

## What Monica is not

Monica is not:

- A social network.
- A sales CRM or marketing automation platform.
- A general-purpose productivity suite.
- A project management application.
- A general-purpose workplace collaboration platform.
- A replacement for every application someone uses.
- A general-purpose file storage service.
- An AI assistant.
- A surveillance tool.
- A system for scoring, ranking, or optimizing friendships.
- An advertising platform.
- A product designed to maximize screen time, engagement, or addiction.

A feature being useful does not necessarily mean it belongs in Monica.

## How we make product decisions

Before introducing a feature, ask:

1. Which [primary audience](#primary-audiences) needs this, and what personal or shared knowledge will it help them preserve or use?
2. Does it strengthen one of our strategic pillars?
3. Does it solve a real problem?
4. Can we make it simple to use?
5. Who controls the information, who can access it, and what happens if someone leaves?
6. Will it remain relevant in ten years?
7. Are we willing and able to maintain it over the long term?
8. Does it make Monica a better personal database rather than simply a bigger application?

If a feature does not align with our strategy, we should be comfortable saying no.

### How we resolve trade-offs

When two desirable outcomes conflict, we generally favour:

- Data ownership over customer retention.
- Privacy over convenience.
- Long-term usefulness over short-term engagement.
- Simple defaults over exposing every possibility up front.
- User choice over dependence on a vendor.
- Interoperability over proprietary advantages.
- Sustainable maintenance over shipping features faster.
- Explicit user intent over automatic decisions.
- Meaningful human relationships over automated interactions.

When we depart from a preference, record what we chose and why in the feature specification. A preference cannot override a product boundary.

### Where we draw the line

**Monica documents life. It does not need to manage every activity in it.** Ask what someone will want to remember later and where our responsibility should end. These examples illustrate decisions, not a roadmap.

| We would consider | We would decline | Why |
| --- | --- | --- |
| Remind me of a friend's birthday | Send birthday wishes on my behalf automatically | I decide how to reach out. |
| Show when I last saw a friend | Score the quality of our friendship | Memories help me reflect without ranking people. |
| Record repairs and what I spent on my bicycle | Run my household accounts | Costs tell the history of a possession. |
| Keep health information I choose to record | Diagnose a medical condition | I can recall what happened without relying on Monica for medical advice. |
| Remember a trip, the places I visited and the people I met | Book flights | I want to revisit the experience. |
| Save a recipe and a friend's food preferences | Manage weekly meals and grocery orders | I want to remember what my guests enjoy. |
| Keep my employment history and remember former colleagues | Manage my team's workload | My work history belongs to me. |
| Remember that we must renew the home insurance, and which of us will do it | Plan a project with milestones, boards and time tracking | The intention belongs next to what it concerns. Running a project needs a dedicated tool. |
| Preserve a club's decisions for its next committee | Monitor volunteer performance | The group needs continuity without scoring its members. |
| Attach a receipt to a bicycle | Store arbitrary files as a cloud drive | The file gives context to something I own. |
| Let an assistant I choose retrieve a memory | Require one AI provider to read my notes | I keep access when I change tools. |
| Export my records in an open format | Make me renew my subscription to get them back | My data stays mine when I leave. |
| Remind me about a date I chose | Reward me for opening Monica every day | My time matters more than daily engagement. |

### Where tasks stop

A task is one action somebody intends to do. It can stand alone or point at the records it concerns. It can have a due date, and it can say that another task should come first. That order is information: Monica never enforces it and never moves a date because of it.

A task can name the people who will do it, among those who already have access to the vault. Being named grants no access. Who completed a task is part of its history. We never use it to count, compare or rank people.

We decline projects, milestones, boards, workload views, time tracking and productivity statistics. A household or a small association can share out what it has to do. A workplace that needs to manage its staff needs another tool.

## Business philosophy

We want Monica to remain an independent, sustainable, open-source project.

We believe building a profitable business around open-source software is compatible with protecting users' interests.

We prioritize long-term sustainability over short-term growth, unnecessary expansion, or decisions driven by external investors.

We do not need to become a large company to build an extraordinary product.

## What success looks like

Success is not measured by how much time people spend in Monica, how many features we release, or how much information we persuade people to store.

Monica succeeds when:

- Someone remembers something important they would otherwise have forgotten.
- Someone better understands or maintains a meaningful relationship.
- A family passes its history to the next generation without losing the stories behind it.
- New volunteers can continue an association's work after its founders leave.
- Someone retrieves information they documented many years ago.
- Someone's personal knowledge remains accessible despite changes in technology.
- Someone can use their personal information with the tools and assistants of their choice.
- People trust Monica enough to document increasingly meaningful parts of their lives.

Ultimately, Monica should help people be more present in their lives, not spend more time managing them.

## Governance

This document is the authoritative reference for Monica's product strategy. Other Monica projects should link to the [canonical strategy](https://github.com/monicahq/monica/blob/main/docs/STRATEGY.md) rather than keep their own copies.

| Question | Authoritative source |
| --- | --- |
| Should we build this? | [Product strategy](#how-we-make-product-decisions) |
| What should it do? | [Product invariants](../.specify/memory/constitution.md#product-invariants) and the latest [feature specification](../specs/) of the area |
| How should we build it? | [Constitution](../.specify/memory/constitution.md) |
| What did we decide for a particular feature? | [Feature specifications](../specs/) at the time of the decision |
| What can people do today? | Behaviour verified in the version they use |
| How should an agent work in this repository? | [Agent instructions](../AGENTS.md) |

If a proposal crosses a boundary, cite it, recommend declining the proposal as written and pause for a maintainer's decision. If current guidance conflicts with the strategy, correct the guidance. Preserve the history of earlier decisions. When the product falls short, describe the limitation in the guide rather than presenting the goal as a feature. See [how to contribute](../README.md#contribute).

Only the project maintainers can approve a change in strategy. Propose it explicitly in a pull request, explain the decision and its consequences, and identify the documents that need to change. A feature implementation or a change in marketing copy cannot silently change the strategy.

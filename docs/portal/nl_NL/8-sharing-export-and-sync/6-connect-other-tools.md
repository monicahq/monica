---
id: integrations.overview
title: Monica koppelen aan andere hulpmiddelen
description: Kies tussen synchronisatie met je telefoon, de API en een AI-assistent om andere software bij je gegevens te laten.
slug: andere-hulpmiddelen-koppelen
section: delen-exporteren-en-synchroniseren
last_updated: 2026-09-29
---

# Monica koppelen aan andere hulpmiddelen

Monica biedt drie manieren waarop andere software bij je gegevens kan. Ze verschillen in wie ze gebruikt en wat ze kunnen. De hieronder gelinkte handleidingen bevatten de details; deze pagina helpt je kiezen.

## Je telefoon en computer: CardDAV en CalDAV

Gebruik dit om je Monica-contacten te zien in de contacten- en agenda-apps die je al gebruikt.

- **Contacten** synchroniseren in beide richtingen. Elke kluis verschijnt als adresboek. Een persoon die je op je telefoon toevoegt, verschijnt in Monica, en een wijziging in Monica bereikt je telefoon.
- **Agenda’s** zijn alleen om te lezen. Elke kluis biedt een agenda met de terugkerende datums, zoals verjaardagen, en een lijst met de herinneringen die op een antwoord wachten, voor apps die takenlijsten ondersteunen.

Stel het in met [CardDAV en CalDAV](/docs/carddav).

## Je eigen scripts: de API

Gebruik dit wanneer je een programma schrijft dat je gegevens leest of wijzigt, bijvoorbeeld om personen uit een ander systeem te importeren. De API antwoordt in JSON, en een script meldt zich aan met een API-sleutel die je in je instellingen maakt. Een sleutel krijgt alleen toegang tot velden die als gevoelig zijn gemarkeerd als je bij het maken **Deze sleutel de waarden van als gevoelig gemarkeerde velden laten lezen** aanvinkt, zoals @doc(security.api-keys) laat zien.

Lees de [API-referentie](/docs/api).

## Een AI-assistent: MCP

Gebruik dit om een assistent zoals Claude of ChatGPT in een gesprek personen te laten opzoeken, toe te voegen, of je sjablonen vorm te laten geven. De assistent maakt verbinding met een API-sleutel, of door namens jou aan te melden bij Monica. Je kunt een assistent op elk moment loskoppelen via je instellingen.

Volg de [MCP-handleiding](/docs/mcp).

## Wat alle drie gemeen hebben

- **Ze handelen namens jou.** Alles wat een telefoon, een script of een assistent doet, gebeurt in jouw naam, met dezelfde regels als de schermen die je gebruikt.
- **Ze bereiken alleen jouw account.** Een sleutel of een verbinding bereikt nooit de gegevens van een ander.
- **Ze hebben limieten voor verzoeken.** De API en CardDAV accepteren samen 60 verzoeken per minuut per persoon. Op monicahq.com heeft een assistent een eigen limiet van 60 verzoeken per minuut. Een instantie die iemand op een eigen server draait, stelt geen limiet in voor assistenten.

## Welke je kiest

| Je wilt | Gebruik |
| --- | --- |
| Monica-contacten op je telefoon zien | CardDAV |
| Verjaardagen in je agenda-app zien | CalDAV |
| Eenmalig personen uit een ander systeem importeren | De API |
| In gewone woorden vragen stellen over je contacten | MCP |
| Eén contact aan iemand geven | Geen van beide: @doc(export.vcard, "exporteer een vCard") of @doc(sharing.create-link, "deel een link") |

---
id: export.markdown
title: Een contact exporteren als Markdown
description: Download of kopieer alles wat je over één contact hebt vastgelegd als tekstdocument, om het te bewaren of aan een AI-assistent te geven.
slug: exporteren-als-markdown
section: delen-exporteren-en-synchroniseren
last_updated: 2026-11-20
---

# Een contact exporteren als Markdown

Markdown is platte tekst met een paar tekens voor kopjes en opsommingen, zodat het zoals het is goed leest en elke AI-assistent het begrijpt. Exporteer een contact op deze manier wanneer je een assistent iets over iemand wilt vragen, zoals wat je Jim voor zijn verjaardag kunt geven, of om een leesbare kopie te bewaren van alles wat je over die persoon hebt geschreven.

## Een contact downloaden of kopiëren

::::steps
:::step title="Het contact openen"
Open de pagina van de persoon die je wilt exporteren, zoals Pam Beesly.
:::

:::step title="Het bestand downloaden"
Open het menu naast **Contact bewerken** en kies **Exporteren als Markdown**. Je browser downloadt een bestand met de naam van het contact, zoals `pam-beesly.md`.

::screenshot{label="De bovenkant van Phoebe Buffay’s pagina, met de knop Contact bewerken en de menuknop ernaast" src="1-contacts.show.webp"}
:::

:::step title="Of de tekst kopiëren"
Kies in plaats daarvan **Kopiëren als Markdown**. Dezelfde tekst komt op je klembord, klaar om in een gesprek met een assistent te plakken. De pagina meldt **Gekopieerd** zodra hij er staat.
:::
::::

## Wat het document bevat

Het document bevat alles wat de contactpagina toont, in dezelfde volgorde:

- de naam, de bijnaam en de andere manieren waarop de naam wordt geschreven;
- elk veld met een waarde, onder de pagina en de sectie waartoe het behoort;
- de relaties, per categorie;
- de activiteiten, de nieuwste eerst, met wie er verder bij was;
- de groepen, de actieve herinneringen en de uitleningen.

Een onderdeel zonder inhoud wordt weggelaten. Kopjes worden in jouw taal geschreven, en wat je zelf hebt geschreven blijft precies zoals je het schreef. Het document wordt gemaakt wanneer je erom vraagt en wordt nooit opgeslagen.

:::warning
Het document bevat velden die je als gevoelig hebt gemarkeerd. Iedereen en alles wat je het geeft, kan ze lezen, ook het bedrijf achter een assistent. Verwijder wat je niet wilt delen voordat je het plakt.
:::

## Vanuit een programma of een assistent

Hetzelfde document is beschikbaar via de API en de MCP-server, zodat een assistent die je hebt gekoppeld een heel contact in één stap kan lezen. Via de API en MCP worden gevoelige waarden alleen opgenomen wanneer de sleutel het bereik voor gevoelige velden heeft. Zie de [API-referentie](/docs/api) en de [MCP-server](/docs/mcp).

Elke export, of die nu is gedownload, gekopieerd of opgehaald, wordt vastgelegd in het logboek van je account.

## Volgende stappen

- @doc(export.vcard, "Exporteer het contact als vCard") om het in plaats daarvan in een adresboek te zetten.
- @doc(integrations.overview, "Monica koppelen aan andere hulpmiddelen") om een assistent je kluizen rechtstreeks te laten lezen.

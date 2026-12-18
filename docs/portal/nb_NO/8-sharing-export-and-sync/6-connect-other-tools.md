---
id: integrations.overview
title: Koble Monica til andre verktøy
description: Velg mellom telefonsynkronisering, API-et og en KI-assistent for å la annen programvare nå postene dine.
slug: koble-monica-til-andre-verktoy
section: deling-eksport-og-synkronisering
last_updated: 2026-12-18
---

# Koble Monica til andre verktøy

Monica tilbyr tre måter for annen programvare å nå det du har registrert. De skiller seg fra hverandre i hvem som bruker dem og hva de kan gjøre. Veiledningene nedenfor har detaljene, og denne siden hjelper deg å velge.

## Telefonen og datamaskinen din: CardDAV og CalDAV

Bruk dette for å se Monica-kontaktene dine i kontakt- og kalenderappene du allerede bruker.

- **Kontakter** synkroniseres i begge retninger. Hvert hvelv vises som en adressebok. En person du legger til på telefonen, dukker opp i Monica, og en endring i Monica når telefonen.
- **Kalendere** er skrivebeskyttet. Hvert hvelv tilbyr en kalender med de tilbakevendende datoene sine, for eksempel fødselsdager, og en liste over påminnelsene som venter på svar, for apper som støtter oppgavelister.

Sett det opp med [CardDAV og CalDAV](/docs/carddav).

## Dine egne skript: API-et

Bruk dette når du skriver et program som leser eller endrer postene dine, for eksempel for å importere personer fra et annet system. API-et svarer i JSON, og et skript logger inn med en API-nøkkel du oppretter i innstillingene dine. En nøkkel når felter merket som følsomme bare hvis du krysser av for **La denne nøkkelen lese verdiene i felt merket som sensitive** når du oppretter den, slik @doc(security.api-keys) viser.

Les [API-referansen](/docs/api).

## En KI-assistent: MCP

Bruk dette for å la en assistent som Claude eller ChatGPT slå opp personer, legge dem til eller forme malene dine i en samtale. Assistenten kobler til med en API-nøkkel, eller ved å logge inn på Monica på dine vegne. Du kan koble fra en assistent i innstillingene dine når som helst.

På monicahq.com har Claude og ChatGPT hver sin offisielle Monica-plugin: åpne [pluginen for Claude](https://claude.ai/customize/plugins/id/20fe9e77-9efa-4905-a06c-85f6b847be8b%40anthropic-plugin-directory?via=directory) eller [pluginen for ChatGPT](https://chatgpt.com/plugins/plugin_asdk_app_6b133941a42c8191b2519b88fc0dfd25), koble den til og logg inn på Monica-kontoen din. Du trenger ingen API-nøkkel. Pluginene når bare monicahq.com. På en instans noen kjører på sin egen server, legger du Monica til assistenten som en egendefinert kobling, slik MCP-veiledningen viser.

Følg [MCP-veiledningen](/docs/mcp).

## Hva alle tre har til felles

- **De handler som deg.** Alt en telefon, et skript eller en assistent gjør, gjøres i ditt navn, med de samme reglene som skjermene du bruker.
- **De når bare kontoen din.** En nøkkel eller en tilkobling når aldri andres poster.
- **De har grenser for forespørsler.** API-et og CardDAV tar til sammen imot 60 forespørsler i minuttet per person. På monicahq.com har en assistent sin egen grense på 60 forespørsler i minuttet. En instans noen kjører på sin egen server, setter ingen grense for assistenter.

## Hvilken du skal velge

| Du vil | Bruk |
| --- | --- |
| Se Monica-kontakter på telefonen | CardDAV |
| Se fødselsdager i kalenderappen | CalDAV |
| Importere personer fra et annet system én gang | API-et |
| Stille spørsmål om kontaktene dine med vanlige ord | MCP |
| Gi én kontakt til noen | Ingen av dem: @doc(export.vcard, "eksporter et vCard") eller @doc(sharing.create-link, "del en lenke") |

---
id: export.markdown
title: Eksporter en kontakt som Markdown
description: Last ned eller kopier alt du har registrert om én kontakt som et tekstdokument, for å ta vare på det eller gi det til en KI-assistent.
slug: eksporter-som-markdown
section: deling-eksport-og-synkronisering
last_updated: 2026-11-20
---

# Eksporter en kontakt som Markdown

Markdown er ren tekst med noen få tegn for overskrifter og lister, så det leses godt som det er, og alle KI-assistenter forstår det. Eksporter en kontakt på denne måten når du vil spørre en assistent om noen, for eksempel hva du skal gi Jim til bursdagen, eller for å ta vare på en lesbar kopi av alt du skrev om dem.

## Last ned eller kopier en kontakt

::::steps
:::step title="Åpne kontakten"
Åpne siden til personen du vil eksportere, for eksempel Pam Beesly.
:::

:::step title="Last ned filen"
Åpne menyen ved siden av **Rediger kontakt** og velg **Eksporter som Markdown**. Nettleseren laster ned en fil oppkalt etter kontakten, for eksempel `pam-beesly.md`.

::screenshot{label="Øverst på siden til Phoebe Buffay, med knappen Rediger kontakt og menyknappen ved siden av" src="1-contacts.show.webp"}
:::

:::step title="Eller kopier teksten"
Velg **Kopier som Markdown** i stedet. Den samme teksten legges på utklippstavlen, klar til å limes inn i en samtale med en assistent. Siden sier **Kopiert** når den er der.
:::
::::

## Hva dokumentet inneholder

Dokumentet inneholder alt kontaktsiden viser, i samme rekkefølge:

- navnet, kallenavnet og de andre måtene navnet skrives på;
- hvert felt som har en verdi, under siden og seksjonen det hører til;
- relasjonene, etter kategori;
- aktivitetene, nyeste først, med hvem andre som var der;
- gruppene, de aktive påminnelsene og lånene.

En del uten innhold utelates. Overskriftene skrives på språket ditt, og det du skrev, blir stående nøyaktig slik du skrev det. Dokumentet lages når du ber om det og lagres aldri.

:::warning
Dokumentet inneholder felter du har merket som følsomme. Alle og alt du gir det til, kan lese dem, også selskapet bak en assistent. Fjern det du ikke vil dele, før du limer det inn.
:::

## Fra et program eller en assistent

Det samme dokumentet er tilgjengelig via API-et og MCP-serveren, så en assistent du har koblet til, kan lese en hel kontakt i ett steg. Over API og MCP tas følsomme verdier bare med når nøkkelen har omfanget for følsomme felter. Se [API-referansen](/docs/api) og [MCP-serveren](/docs/mcp).

Hver eksport, enten den er lastet ned, kopiert eller hentet, skrives til kontologgen din.

## Neste steg

- @doc(export.vcard, "Eksporter kontakten som vCard") for å legge den i en adressebok i stedet.
- @doc(integrations.overview, "Koble Monica til andre verktøy") for å la en assistent lese hvelvene dine direkte.

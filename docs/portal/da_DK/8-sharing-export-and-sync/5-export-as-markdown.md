---
id: export.markdown
title: Eksportér en kontakt som Markdown
description: Download eller kopiér alt, du har registreret om én kontakt, som et tekstdokument, så du kan gemme det eller give det til en AI-assistent.
slug: eksporter-en-kontakt-som-markdown
section: deling-eksport-og-synkronisering
last_updated: 2026-11-20
---

# Eksportér en kontakt som Markdown

Markdown er almindelig tekst med nogle få tegn til overskrifter og lister, så det læses godt, som det er, og enhver AI-assistent forstår det. Eksportér en kontakt på denne måde, når du vil spørge en assistent om nogen, for eksempel hvad du skal give Jim i fødselsdagsgave, eller når du vil gemme en læsbar kopi af alt, du skrev om vedkommende.

## Download eller kopiér en kontakt

::::steps
:::step title="Åbn kontakten"
Åbn siden for den person, du vil eksportere, for eksempel Pam Beesly.
:::

:::step title="Download filen"
Åbn menuen ved siden af **Rediger kontakt**, og vælg **Eksportér som Markdown**. Din browser downloader en fil opkaldt efter kontakten, for eksempel `pam-beesly.md`.

::screenshot{label="Toppen af Phoebe Buffays side med knappen Rediger kontakt og menuknappen ved siden af" src="1-contacts.show.webp"}
:::

:::step title="Eller kopiér teksten"
Vælg i stedet **Kopiér som Markdown**. Den samme tekst lægges på din udklipsholder, klar til at blive indsat i en samtale med en assistent. Siden siger **Kopieret**, når den er der.
:::
::::

## Hvad dokumentet rummer

Dokumentet rummer alt, hvad kontaktens side viser, i samme rækkefølge:

- navnet, kælenavnet og de andre måder, navnet skrives på
- hvert felt, der har en værdi, under den side og det afsnit, det hører til
- relationerne, efter kategori
- aktiviteterne, de nyeste først, med hvem andre der var med
- grupperne, de aktive påmindelser og lånene

En del uden indhold udelades. Overskrifterne skrives på dit sprog, og det, du skrev, står præcis, som du skrev det. Dokumentet laves, når du beder om det, og gemmes aldrig.

:::warning
Dokumentet indeholder felter, du markerede som følsomme. Alle og alt, du giver det til, kan læse dem, også firmaet bag en assistent. Fjern det, du ikke vil dele, før du indsætter det.
:::

## Fra et program eller en assistent

Det samme dokument er tilgængeligt gennem API’et og MCP-serveren, så en assistent, du har forbundet, kan læse en hel kontakt i ét trin. Over API og MCP medtages følsomme værdier kun, når nøglen har rettigheden til følsomme felter. Se [API-referencen](/docs/api) og [MCP-serveren](/docs/mcp).

Hver eksport, uanset om den downloades, kopieres eller hentes, skrives i din kontos journal.

## Næste skridt

- @doc(export.vcard, "Eksportér kontakten som vCard") for i stedet at lægge den i en adressebog.
- @doc(integrations.overview, "Forbind Monica med andre værktøjer") for at lade en assistent læse dine bokse direkte.

---
id: export.markdown
title: Exportera en kontakt som Markdown
description: Ladda ner eller kopiera allt du har registrerat om en kontakt som ett textdokument, för att spara det eller ge det till en AI-assistent.
slug: exportera-som-markdown
section: delning-export-och-synkronisering
last_updated: 2026-11-20
---

# Exportera en kontakt som Markdown

Markdown är vanlig text med några tecken för rubriker och listor, så den går att läsa som den är och alla AI-assistenter förstår den. Exportera en kontakt på det här sättet när du vill fråga en assistent om någon, till exempel vad du ska ge Jim i födelsedagspresent, eller för att spara en läsbar kopia av allt du skrev om dem.

## Ladda ner eller kopiera en kontakt

::::steps
:::step title="Öppna kontakten"
Öppna sidan för personen du vill exportera, till exempel Pam Beesly.
:::

:::step title="Ladda ner filen"
Öppna menyn bredvid **Redigera kontakt** och välj **Exportera som Markdown**. Webbläsaren laddar ner en fil uppkallad efter kontakten, till exempel `pam-beesly.md`.

::screenshot{label="Överst på Phoebe Buffays sida, med knappen Redigera kontakt och menyknappen bredvid" src="1-contacts.show.webp"}
:::

:::step title="Eller kopiera texten"
Välj **Kopiera som Markdown** i stället. Samma text läggs i urklipp, redo att klistras in i ett samtal med en assistent. Sidan säger **Kopierad** när den finns där.
:::
::::

## Vad dokumentet innehåller

Dokumentet innehåller allt kontaktsidan visar, i samma ordning:

- namnet, smeknamnet och de andra sätten att skriva namnet;
- varje fält som har ett värde, under sidan och avsnittet det hör till;
- relationerna, per kategori;
- aktiviteterna, de nyaste först, med vilka andra som var där;
- grupperna, de aktiva påminnelserna och utlåningarna.

En del utan innehåll utelämnas. Rubrikerna skrivs på ditt språk, och det du skrev står precis som du skrev det. Dokumentet skapas när du ber om det och sparas aldrig.

:::warning
Dokumentet innehåller fält du märkt som känsliga. Alla och allt du ger det till kan läsa dem, inklusive företaget bakom en assistent. Ta bort det du inte vill dela innan du klistrar in det.
:::

## Från ett program eller en assistent

Samma dokument finns tillgängligt via API:et och MCP-servern, så en assistent du har anslutit kan läsa en hel kontakt i ett steg. Över API:et och MCP ingår känsliga värden bara när nyckeln har behörigheten för känsliga fält. Se [API-referensen](/docs/api) och [MCP-servern](/docs/mcp).

Varje export, oavsett om den laddas ner, kopieras eller hämtas, skrivs in i ditt kontos journal.

## Nästa steg

- @doc(export.vcard, "Exportera kontakten som vCard") för att lägga den i en adressbok i stället.
- @doc(integrations.overview, "Anslut Monica till andra verktyg") för att låta en assistent läsa dina valv direkt.

---
id: knowledge.notes
title: Skriv anteckningar
description: Skriv fri text i en mapp, med rubriker, punkter och uppgifter du kan bocka av medan du läser.
slug: anteckningar
section: kunskap
last_updated: 2026-12-25
---

# Skriv anteckningar

En anteckning är fri text som sparas i en @doc(knowledge.folders, "mapp"). Använd en för allt du skulle skriva på en lapp: var huvudkranen för vattnet finns, planen för en helg borta, vad du ska ta med till nästa spelkväll.

## Skriv en anteckning

::::steps
:::step title="Påbörja anteckningen"
Välj **Ny anteckning** i **+**-menyn i mappkolumnen, eller **Skriv en första anteckning** om Kunskap fortfarande är tomt. Anteckningen öppnas redo att redigeras.
:::

:::step title="Ge den en titel och en mapp"
Skriv en titel och välj mappen den hör hemma i.

::screenshot{label="Anteckningsredigeraren, som visar anteckningen Om mig med dess titel, dess mapp och dess text" src="1-knowledge.notes.edit.webp"}
:::

:::step title="Skriv texten"
Skriv din text i **Text** och klicka sedan på **Spara ändringar**. Anteckningen visas så som du kommer att läsa den framöver.
:::
::::

En anteckning du lämnar utan titel kallas **Namnlös anteckning**. Du kan byta namn på den när som helst genom att klicka på dess titel.

## Formatera texten

Texten använder Markdown, några enkla tecken som blir formatering när du sparar:

| Skriv | För att få |
| --- | --- |
| `## Packning` | en rubrik |
| `- Pass` | en punkt |
| `- [ ] Boka hotellet` | en uppgift att bocka av |
| `> Fråga Ross först` | ett citat |
| `**före fredag**` | fet text |

En webbadress du skriver, till exempel `https://www.example.com`, blir en länk av sig själv. För att länka ord i stället markerar du dem och klickar på **Lägg till en länk** (eller trycker Ctrl K, eller Command K på en Mac), skriver adressen och klickar sedan på **Lägg till länk**. Länkar öppnas i en ny flik.

## Bocka av uppgifter

Medan du läser en anteckning bockar du i en uppgifts ruta för att markera den som klar, och bockar ur den för att ta tillbaka den. Anteckningen sparas direkt, så du kan använda en anteckning som en checklista utan att öppna den för redigering.

## Kopiera, visa eller ladda ner Markdown

Menyn **Markdown** bredvid **Redigera** arbetar med anteckningens text så som du skrev den, med titeln som första rubrik:

- **Kopiera** lägger den i urklipp, redo att klistras in i en assistent eller en annan redigerare.
- **Visa som MD** visar den i stället för den formaterade anteckningen. Välj **Visa formaterad** i samma meny för att gå tillbaka.
- **Ladda ner som MD** sparar den som en `.md`-fil uppkallad efter anteckningen.

Menyn visas när en anteckning har någon text.

## Exportera en anteckning som PDF

Använd en PDF för att ge en anteckning till någon som inte använder Monica, eller för att skriva ut den. Klicka på **Exportera som PDF** bredvid menyn **Markdown**. Webbläsaren öppnar sitt utskriftsfönster: välj att spara som PDF där, eller välj en skrivare.

PDF-filen innehåller titeln och den formaterade texten, utan mapparna och knapparna runt omkring. Sidans storlek, och eventuellt datum eller adress som webbläsaren lägger till i kanterna, ställs in i samma fönster.

Knappen visas när en anteckning har någon text.

## Redigera eller radera en anteckning

Klicka på **Redigera** för att ändra titeln, mappen eller texten. Att flytta en anteckning till en annan mapp ändrar inget annat med den.

:::warning
Att klicka på **Radera** på en anteckning och sedan bekräfta raderar den för alltid. Den kan inte återfås.
:::

Nästa steg: @doc(knowledge.lists, "påbörja en lista") för sådant som får plats i en tabell.

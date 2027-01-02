---
id: templates.apply-new-version
title: Flytta en kontakt till en ny mallversion
description: Flytta en kontakt till en nyare mallversion när du vill att dess sida ska visa de nya avsnitten och fälten.
slug: tillampa-en-ny-version
section: mallar-och-anpassning
last_updated: 2026-12-20
---

# Flytta en kontakt till en ny mallversion

När en mall har en nyare version stannar kontakterna som redan använder den där de är tills du flyttar dem. Flytta en kontakt när du vill att dess sida ska visa de nya avsnitten och fälten, och låt den vara när du inte vill det. @doc(templates.versions) förklarar varför.

## Tillämpa den nya versionen

När en nyare version av en kontakts mall är publicerad står det på dess sida **Version 2 av mallen Vänner är klar**, med numret och namnet på din mall, och anteckningen som skrevs när den publicerades.

::::steps
:::step title="Läs bannern"
Öppna kontaktens sida. Bannern förklarar att inget ändras förrän du tillämpar den nya versionen, och att allt som redan är nedskrivet blir kvar.

::screenshot{label="Rachel Greens sida med en banner som säger att version 2 av mallen Enkel kontakt är klar, och en knapp Tillämpa version 2" src="1-contacts.show.webp"}
:::

:::step title="Tillämpa den"
Välj **Tillämpa version 2**.
:::
::::

Monica säger **Rachel Green ligger på version 2 nu.** och att inget nedskrivet har rörts. Sidan visar nu avsnitten och fälten i version 2.

För att låta en kontakt vara kvar på sin version gör du ingenting. Bannern blir kvar tills du tillämpar den nya versionen.

Varje kontakt flyttas för sig från sin sida. För att flytta alla kontakter som fortfarande ligger på en äldre version på en gång använder du **Uppdatera till v2…** i listans statistik, som @doc(templates.change-many) förklarar.

## Vad som händer med det du skrev

- **Före flytten** tar Monica en ögonblicksbild av kontakten, så att du kan gå tillbaka.
- **Svar i fält som version 2 fortfarande har** blir kvar precis där de är.
- **Svar i fält som version 2 inte längre har** läggs åt sidan, de raderas inte. De väntar under **Svar på frågor som inte längre ställs**, och kommer tillbaka av sig självt om en senare version har fältet igen. Påminnelser som bygger på ett sådant datum upphör, och börjar igen när fältet kommer tillbaka.

## Gå tillbaka till en tidigare version

::::steps
:::step title="Öppna kontaktens versionshistorik"
På kontaktens sida öppnar du menyn bredvid **Redigera kontakt** och väljer **Versionshistorik**. Den listar varje version som kontakten har använt, markerar den som används med **Pågående** och säger hur länge var och en var i bruk.
:::

:::step title="Återgå"
Välj **Återgå** på den tidigare versionen. Monica frågar **Återgå till version 1?** och förklarar att svar i fält som den versionen inte har döljs, de raderas inte.
:::

:::step title="Bekräfta"
Välj **Återgå** för att gå tillbaka, eller **Stanna på version 2** för att behålla den nuvarande.
:::
::::

Du kan bara återgå till en publicerad version, av den här mallen eller av en annan mall som kontakten använde tidigare och som fortfarande är påslagen. Flytten registreras i versionshistoriken, som alla andra.

Under historiken säger en rad hur många värden som skrivits under andra versioner som är dolda, med en länk till **Oanvända svar**.

## Nästa steg

- @doc(templates.change, "Ändra mallen") igen.
- @doc(contacts.edit, "Ändra det du vet") om kontakten på sin nya version.

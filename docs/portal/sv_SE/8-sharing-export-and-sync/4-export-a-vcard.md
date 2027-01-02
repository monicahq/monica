---
id: export.vcard
title: Exportera en kontakt som vCard
description: Ladda ner en kontakt som en .vcf-fil som vilken adressbok som helst kan importera, för att lämna över den en gång.
slug: exportera-en-vcard
section: delning-export-och-synkronisering
last_updated: 2026-12-20
---

# Exportera en kontakt som vCard

Ett vCard är en liten fil som slutar på `.vcf` och som vilken adressbok som helst kan läsa: kontaktappen på en telefon, ett e-postprogram eller en annan kopia av Monica. Exportera en när du vill lämna över en kontakt en gång, eller spara en kopia av någon innan du raderar dem.

## Exportera en kontakt

::::steps
:::step title="Öppna kontakten"
Öppna sidan för personen du vill exportera, till exempel Joey Tribbiani.
:::

:::step title="Exportera"
Öppna menyn bredvid **Redigera kontakt** och välj **Exportera som vCard**. Webbläsaren laddar ner en fil uppkallad efter kontakten, till exempel `joey-tribbiani.vcf`.

::screenshot{label="Överst på Joey Tribbianis sida, med knappen Redigera kontakt och menyknappen bredvid" src="1-contacts.show.webp"}
:::

:::step title="Öppna den någon annanstans"
Öppna filen på enheten eller i programmet som ska ta emot kontakten. De flesta adressböcker importerar den direkt.
:::
::::

## Vad filen innehåller

Filen innehåller det en adressbok förstår: namnet, smeknamnet, födelsedagen och de andra årliga datumen, e-postadresserna, telefonnumren, postadresserna, webbplatsen, kategorierna och fotot. Allt annat du skrev i Monica, till exempel anteckningar, relationer och aktiviteter, stannar i Monica.

:::warning
Filen innehåller fält du märkt som känsliga. Alla som tar emot den kan läsa dem. För att dela bara vissa uppgifter använder du @doc(sharing.create-link, "en delningslänk") i stället.
:::

## Fler än en kontakt

- **En grupp.** På en grupps sida öppnar du menyn bredvid **Lägg till någon** och väljer **Exportera som vCard**. Filen innehåller gruppens eget kort och sedan ett kort för varje person i den.
- **Ett helt valv eller hela ditt konto.** **Exportera** i dina inställningar, eller **Exportera det här valvet** i valvets inställningar, förbereder en Monica-export, en `.json`-fil i stället för ett vCard, som du kan ladda ner i sju dagar.

För att hämta in en fil med kontakter följer du @doc(import.vcard). För att hämta in kontakter från en telefon, eller hålla en telefon och ett valv i takt hela tiden, ställer du in [CardDAV och CalDAV](/docs/carddav). Det fungerar åt båda hållen.

## Nästa steg

- @doc(integrations.overview, "Anslut Monica till andra verktyg") för kontinuerlig synkronisering.

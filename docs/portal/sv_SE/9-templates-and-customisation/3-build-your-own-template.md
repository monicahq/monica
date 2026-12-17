---
id: templates.build-your-own
title: Bygg din egen kontaktmall
description: Kopiera Enkel kontakt, lägg till ett avsnitt Hur vi träffades, publicera din mall och lägg till en vän med den, steg för steg.
slug: bygg-din-egen-kontaktmall
section: mallar-och-anpassning
last_updated: 2026-11-20
---

# Bygg din egen kontaktmall

Gör en egen mall för dina vänner, med ett avsnitt **Hur vi träffades**, publicera den och lägg till någon med den.

**Enkel kontakt**, mallen som Monica ger dig från början, täcker det de flesta vill spara. I den här handledningen kopierar du den, lägger till ett avsnitt om hur du träffade varje vän, med en textrad och ett datum, och använder den för Mike Hannigan.

## Det här lär du dig

Hur en mall kopieras, ändras som utkast, publiceras och sedan används för en ny kontakt. @doc(templates.versions) förklarar varför mallar fungerar i versioner, och är värd att läsa först.

## Innan du börjar

Du behöver ingenting utom ditt konto. Inget i den här handledningen ändrar en kontakt du redan har.

## Steg 1: Kopiera Enkel kontakt och ge kopian ett namn

Du arbetar med en kopia, så **Enkel kontakt** och varje kontakt som använder den förblir som de är. Du ger kopian ett namn innan den skapas, eftersom dess slugg, det korta namnet i adressen, inte går att ändra efteråt.

::::steps
:::step title="Öppna dina mallar"
Öppna dina inställningar och välj **Mallar** under **Kontakter och typer**. **Enkel kontakt** finns under **Följer med Monica**.
:::

:::step title="Kopiera den"
Välj **Kopiera** på **Enkel kontakt**.

::screenshot{label="Skärmen Mallar, med Enkel kontakt och Enkelt djur under Följer med Monica, var och en med Kopiera och Öppen" src="1-settings.templates.index.webp"}
:::

:::step title="Ge kopian ett namn"
Ersätt **Kopia av Enkel kontakt** i **Namn** med `Vänner`. **Slugg** följer med medan du skriver och blir `vanner`. Välj **Skapa kopian**.

::screenshot{label="Formuläret för att kopiera Enkel kontakt, med Kopia av Enkel kontakt som namn och kopia-av-enkel-kontakt som slugg" src="2-settings.templateCopy.new.webp"}
:::
::::

**Kontrollera ditt arbete.** Monica säger **Mallen är kopierad.** och öppnar byggaren för **Vänner**, märkt **Utkast**, med `vanner` i adressen. Kopian finns bland **Dina mallar**.

## Steg 2: Lägg till avsnittet Hur vi träffades

::::steps
:::step title="Öppna fliken Allmänt"
Välj fliken **Allmänt** i byggaren.
:::

:::step title="Lägg till ett avsnitt"
Välj **Lägg till ett avsnitt i Allmänt**. Välj ett märke för det, skriv `Hur vi träffades` i **Avsnittets namn** och välj sedan **Lägg till den**.
:::

:::step title="Lägg till en textrad"
Välj **Lägg till ett fält** i **Hur vi träffades**. Skriv `Var` i **Etikett**, välj **Kort text** och välj sedan **Lägg till fältet**.
:::

:::step title="Lägg till ett datum"
Välj **Lägg till ett fält** igen. Skriv `När` i **Etikett**, välj **Datum** och välj sedan **Lägg till fältet**.

::screenshot{label="Avsnittet Hur vi träffades i byggaren för utkastet Vänner, med ett fält Var av typen kort text och ett fält När av typen datum" src="3-settings.templateBuilder.index--draft.webp"}
:::
::::

**Kontrollera ditt arbete.** **Hur vi träffades** finns på fliken **Allmänt** i utkastet, med sina två fält. Välj ett fält för att se dess inställningar i panelen bredvid, till exempel **Obligatoriskt** eller **Känsligt**.

## Steg 3: Publicera den

Ett utkast är osynligt för dina kontakter. Genom att publicera det blir det en version som de kan använda.

::::steps
:::step title="Publicera"
Välj **Publicera den här versionen**.
:::
::::

**Kontrollera ditt arbete.** Monica säger **Version 1 är publicerad.** Byggaren säger nu **Den här versionen är publicerad, så den går inte att ändra**: en senare ändring startar en ny version bredvid.

::screenshot{label="Huvudet för mallen Vänner efter publiceringen, med version 1 markerad som publicerad och en knapp för att skapa en ny version" src="4-settings.templateBuilder.index--published.webp"}

## Steg 4: Lägg till Mike med den

::::steps
:::step title="Öppna formuläret för en ny person"
Välj **Personer** i ditt valv **Privat** och sedan **Lägg till någon**.
:::

:::step title="Välj mallen"
Under **Vad den här kontakten utgår från** väljer du **Vänner** i **Mall**. Listan visas eftersom ditt konto nu har fler än en kontaktmall.
:::

:::step title="Ange namnet"
Skriv `Mike` i **Förnamn** och `Hannigan` i **Efternamn** och välj sedan **Skapa kontakten**.
:::
::::

**Kontrollera ditt arbete.** Mikes sida öppnas. På fliken **Allmänt** väntar **Hur vi träffades** på att fyllas i. Välj **Redigera** i det, skriv `Central Perk` och datumet och välj **Spara det här avsnittet**.

::screenshot{label="Avsnittet Hur vi träffades på fliken Allmänt för Mike Hannigan, med Central Perk som var och 6 mars 2003 som när" src="5-contacts.show.webp"}

## Det här gjorde du

Du kopierade en mall, ändrade den som utkast, publicerade den och gav en ny kontakt dess form. **Enkel kontakt**, och varje kontakt som använder den, ändrades inte.

Om ett steg inte stämde med det du ser:

- **Ingen lista Mall i formuläret för en ny kontakt.** Den visas bara när du har mer än en publicerad kontaktmall. Kontrollera att du publicerade **Vänner** i steg 3.
- **Lägg till ett fält avvisas.** Byggaren visar en publicerad version. Välj **Skapa en ny version** för att starta ett utkast först.

## Nästa steg

- @doc(templates.change, "Ändra mallen") igen: din nästa ändring blir version 2.
- @doc(templates.apply-new-version, "Flytta en kontakt till version 2") när du har publicerat den.
- För att använda **Vänner** för varje ny kontakt i ett valv väljer du den som standardmall i @doc(vaults.settings, "valvets inställningar").

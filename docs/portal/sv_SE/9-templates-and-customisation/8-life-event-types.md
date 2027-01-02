---
id: customise.life-event-types
title: Lägg till egna aktivitetstyper
description: Lägg till de aktivitetstyper du behöver, till exempel en julmiddag, med en ikon, en färg och en kategori.
slug: aktivitetstyper
section: mallar-och-anpassning
last_updated: 2026-12-29
---

# Lägg till egna aktivitetstyper

En aktivitetstyp anger vilken sorts sak som hände, till exempel en flytt, ett nytt jobb eller en måltid. Monica ger dig 40 från början, i 8 kategorier som **Relationer och familj** och **Fritid och kultur**. Lägg till egna för det du ofta antecknar, till exempel **Julmiddag**, och ge den de fält du vill fylla i varje gång. @doc(life-events.record) visar hur typerna används.

Öppna dina inställningar och välj **Aktivitetstyper** under **Kontakter och typer**. Kategorierna listas till vänster.

## Lägg till en typ

::::steps
:::step title="Öppna formuläret"
Välj **Lägg till en typ**.
:::

:::step title="Ge den ett namn"
Välj ett märke, ikonen och färgen den visas med på tidslinjen. Skriv `Julmiddag` i **Namn** och välj **Hem och vardag** i **Kategori**. En **Beskrivning** hjälper när två typer kan förväxlas.

::screenshot{label="Formuläret för den levererade typen Samtal, med dess märke, Namn, Kategori och dess fält Kanal, Riktning och Anteckning" src="1-settings.lifeEventTypes.edit.webp"}
:::

:::step title="Lägg till dess fält"
Lägg till det du vill bli tillfrågad om varje gång under **Fält**, till exempel `Vem som var värd`, med **Kort text** som **Sorts svar det tar emot**, eller `Rätten du tog med`, med **Rullgardinsmeny**. För ett val lägger du till dess alternativ under **Val som erbjuds**. Kryssa i **Obligatoriskt** när ett fält alltid måste fyllas i. Gruppera fält med **Lägg till ett block** när de är många.
:::

:::step title="Lägg till den"
Välj **Lägg till typen**.
:::
::::

Monica säger **Typen är tillagd.** Den erbjuds nästa gång du antecknar en aktivitet.

## Ändra en typ

Välj **Redigera** på en typ för att ändra dess namn, kategori, märke eller fält. Du kan ändra de levererade typerna också.

Att ändra dess fält ändrar aldrig de aktiviteter som redan är antecknade: de behåller fälten de skrevs med. Bara aktiviteter du antecknar därefter ställer de nya frågorna.

## Senaste kontakt

Varje kontaktsida visar **Senaste kontakt**: dagen för den senaste aktivitet du var med om tillsammans med den personen. En aktivitet räknas bara när två saker stämmer:

- Du var där. När du antecknar den säger reglaget **Jag var där** det, och det börjar avstängt. Säg att Pam berättar för dig att Jim och Dwight hade ett gräl: du antecknar det med båda, låter reglaget vara avstängt, och ingen av sidorna flyttas, eftersom du inte såg dem.
- Dess typ säger det. På en typ avgör reglaget **Uppdaterar ”Senaste kontakt”** det.

- En stund du delar med någon, till exempel ett **Samtal**, en **Måltid** eller ett **Möte**, uppdaterar den. De typer som följde med ditt konto börjar så.
- Nyheter om en person, till exempel en **Flytt**, ett **Nytt jobb** eller en **Sjukdom**, gör det inte. Att anteckna att Jim har flyttat betyder inte att du har träffat Jim.
- En typ du lägger till uppdaterar den tills du stänger av det.

En aktivitet med datum i framtiden räknas från sin dag, och en som varar flera dagar räknas till och med sin sista dag, så långt den har kommit. När du ändrar **Jag var där** på en aktivitet du antecknat räknar Monica ut datumet på nytt för alla som ingår i den. När du ändrar reglaget på en typ räknar Monica ut datumet på nytt för alla som deltog i en aktivitet av den typen, vilket tar en stund.

## Sluta erbjuda en typ, eller radera den

- **Sluta erbjuda den.** Ställ typen på **Erbjuds inte vid anteckning**. Den försvinner från väljaren, och aktiviteterna som antecknats med den behåller sin typ, sitt märke och sina fält.
- **Radera den.** Välj **Radera den här typen**. Det fungerar bara för en typ som du lagt till och som ingen aktivitet använder. Monica vägrar de andra: **Typen följde med ditt konto och blir kvar.** eller **Det finns aktiviteter registrerade med denna typ, så den stannar.**

## Kategorier

Välj **Lägg till en kategori** för att lägga till en, till exempel `Musik och kör`. En kategori ordnar bara listan och väljaren: den ändrar aldrig vad en typ gör.

- **Stäng av** en kategori för att sluta erbjuda alla dess typer på en gång. De aktiviteter som redan är antecknade behåller sin typ. **Slå på igen** erbjuder dem igen.
- En kategori du lagt till kan raderas när den inte innehåller någon typ. De kategorier som följde med ditt konto kan inte raderas, bara stängas av.

## Nästa steg

- @doc(life-events.record, "Anteckna en aktivitet") med den nya typen.

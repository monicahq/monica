---
id: contacts.edit
title: Ändra det du vet om någon
description: Redigera ett avsnitt i taget på en kontakts sida, lägg till ett andra telefonnummer eller rätta ett namn, och lär dig hur flikarna är ordnade.
slug: andra-det-du-vet
section: personer
last_updated: 2026-11-25
---

# Ändra det du vet om någon

Fyll i ett avsnitt på en kontakts sida, lägg till ett andra telefonnummer eller rätta ett namn.

Säg att Chandler Bing har fått en ny jobbtelefon, och att du vill ha den bredvid hans mobil. Du öppnar hans sida, redigerar ett avsnitt och sparar det.

## Så är en kontakts sida ordnad

En kontakts sida är indelad i flikar, som visas under namnet:

- **Översikt** kommer alltid först. Den visar tidslinjen, den närmaste familjen och påminnelserna.
- Flikarna i mitten kommer från kontaktens mall. Med **Enkel kontakt**, mallen som Monica ger dig från början, är de **Allmänt**, **Sätt att nå varandra** och **Information**.
- **Relationer** kommer alltid sist. Den listar hur kontakten är länkad till andra personer.

Varje mallflik innehåller avsnitt, som **Kontaktuppgifter** eller **Adresser**, och varje avsnitt innehåller fält. Siffran bredvid en flik räknar posterna som är skrivna på den. @doc(concepts.model) förklarar mallar, och varför två kontakter kan visa olika flikar.

## Redigera ett avsnitt

Du redigerar ett avsnitt i taget. När du sparar skrivs bara det avsnittet, så resten av sidan förblir precis som den var.

::::steps
:::step title="Öppna fliken"
På Chandlers sida väljer du **Sätt att nå varandra**.
:::

:::step title="Redigera avsnittet"
I **Kontaktuppgifter** väljer du **Redigera**. Avsnittet växlar till redigeringsläge och visar **Redigerar** i hörnet.
:::

:::step title="Lägg till det andra telefonnumret"
Under **Telefoner** väljer du **Lägg till en till**. Välj **Jobb** i listan bredvid den nya raden och skriv sedan numret.

::screenshot{label="Chandler Bings avsnitt Kontaktuppgifter i redigeringsläge, med hans e-postadress, hans mobilnummer, en knapp Lägg till en till under var och en, och Spara det här avsnittet" src="1-contacts.sections.edit.webp"}
:::

:::step title="Spara avsnittet"
Välj **Spara det här avsnittet**.
:::
::::

Monica säger **Sparat.**, och **Kontaktuppgifter** listar nu båda numren. För att lämna redigeringsläget utan att spara väljer du **Avbryta**.

## Listor med värden

Vissa fält rymmer flera värden, som **E-postadresser** och **Telefoner**. Varje värde har en egen rad, och de flesta har en etikett som säger vad det används till, till exempel **Hem**, **Jobb** eller **Mobil**.

- Välj **Lägg till en till** för att lägga till en tom rad.
- Välj **Ta bort** på en rad för att ta bort den. Monica säger **Det här försvinner när du sparar avsnittet.**, och **Behåll den** tar tillbaka raden om du ångrar dig.

Ett fält kan ange egna gränser, till exempel det minsta eller största antalet rader. När du överskrider en säger Monica det och sparar ingenting.

## När ett avsnitt inte går att spara

Monica behåller det du skrev och pekar ut det fält som behöver uppmärksamhet:

- **… måste fyllas i.** Mallen markerar det här fältet som obligatoriskt. Fyll i det, eller välj **Avbryta**.
- **En annan post i det här valvet har redan det här ….** Fältet måste vara unikt i valvet, och en annan kontakt har redan det här värdet. Kontrollera om du redigerar rätt person, eller leta efter en dubblett.

## Ändra namnet

Namnet ingår inte i något avsnitt, eftersom varje kontakt har ett namn oavsett mall.

::::steps
:::step title="Öppna Redigera kontakt"
På kontaktens sida väljer du **Redigera kontakt**.
:::

:::step title="Rätta namnet"
Under **Ändra namnet** rättar du valfri del av det: **Förnamn**, **Efternamn**, **Smeknamn** och resten. **Läses som** avgör om förnamnet eller efternamnet kommer först.

::screenshot{label="Panelen Ändra namnet i Redigera kontakt för Chandler Bing, med hans förnamn, efternamn och smeknamn ifyllda" src="2-contacts.edit.webp"}
:::

:::step title="Spara namnet"
Välj **Spara namnet**.
:::
::::

Monica säger **Sparat.** och sedan **De heter Chandler Bing nu**, med det nya namnet.

Adressen till en kontakts sida byggs av namnet, så den ändras med namnet. Ett bokmärke till den gamla adressen slutar fungera. Öppna kontakten från **Personer** och bokmärk den nya adressen i stället.

## Svar på frågor som inte längre ställs

En mall kan ändras. Om ett fält försvinner från den version av mallen som en kontakt använder raderas inte det du skrev i det. Monica döljer det och behåller det.

För att se de här svaren öppnar du menyn bredvid **Redigera kontakt**, väljer **Versionshistorik** och sedan **Oanvända svar**. Skärmen, **Svar på frågor som inte längre ställs**, listar varje dolt svar och när det slutade användas. Lägg tillbaka fältet på mallen, så kommer svaren tillbaka på kontaktens sida av sig själva. Att flytta någon till en annan mall lägger svar åt sidan på samma sätt, som @doc(contacts.change-template) förklarar.

## När en ny version av mallen är klar

När mallen som en kontakt använder har en nyare version visar kontaktens sida **Version 2 av mallen Enkel kontakt är klar**, med numret och namnet på din egen mall. Ingenting ändras på sidan förrän du väljer **Tillämpa version 2**. Att tillämpa den ändrar vilka avsnitt och fält kontakten visar, och allt som redan är nedskrivet finns kvar.

## Gör någon till ofullständig kontakt

En ofullständig kontakt är till för någon du bara behöver känna till genom en annan person, som en kollegas partner eller en väns barn. För att göra en fullständig kontakt ofullständig:

1. Öppna personens sida och välj **Redigera kontakt**.
2. Ovanför **Radera kontakt** väljer du **Gör till ofullständig kontakt**.
3. Läs vad som ändras och välj sedan **Gör till ofullständig kontakt** igen.

Därefter gäller att personen:

- lämnar listorna **Alla** och **Favoriter**, och visas under **Ofullständiga kontakter**;
- inte längre räknas mot gratisplanen på monicahq.com;
- lämnar de adressböcker och den födelsedagskalender som dina telefoner synkroniserar, tills personen är en fullständig kontakt igen;
- behåller allt som är skrivet om personen, inklusive relationer, aktiviteter och påminnelser, och hittas fortfarande vid sökning.

När ingen är länkad till personen säger bekräftelsen att du bara hittar personen under **Ofullständiga kontakter** eller genom sökning.

Kontakten som står för dig är alltid en fullständig kontakt, så knappen förblir otillgänglig där. För att göra någon till en fullständig kontakt igen använder du bandet högst upp på personens sida. @doc(contacts.add) förklarar ofullständiga kontakter.

## Nästa steg

- @doc(contacts.photo, "Lägg till ett foto") för kontakten.
- @doc(contacts.list, "Hitta personer i ett valv") när din lista växer.

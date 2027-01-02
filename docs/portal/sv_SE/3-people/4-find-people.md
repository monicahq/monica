---
id: contacts.list
title: Hitta personer i ett valv
description: Sök bland personerna i ett valv på namn eller smeknamn, filtrera listan, sortera den, välj vilka kolumner den visar och agera på flera personer samtidigt.
slug: hitta-personer
section: personer
last_updated: 2026-12-20
---

# Hitta personer i ett valv

Hitta någon snabbt, och ställ in listan över personer som du vill ha den.

Listan finns i varje valv. I valvets sidofält väljer du **Personer**. Siffran bredvid räknar personerna i valvet.

::screenshot{label="Listan Personer i valvet Privat, med filtren Alla, Favoriter och Ofullständiga kontakter, sökrutan, en ruta att kryssa i på varje rad, och Chandler Bing, Ross Geller och Rachel Green under Favoriter" src="1-contacts.index.webp"}

## Sök på namn

Skriv i **Sök bland namn och smeknamn** och tryck sedan på Retur. Några bokstäver räcker: `chan` hittar Chandler Bing, och det gör `Chan Chan Man`, hans smeknamn, också.

Sökningen tittar bara på namn och smeknamn, i det valv du befinner dig i. Den tittar inte inuti avsnitt, så den hittar ingen på e-postadress eller hemstad, och den söker inte i dina andra valv.

## Filtrera listan

Menyerna ovanför listan väljer vem den visar. Öppna en och välj sedan det du vill ha: listan ändras direkt, och menyn visar ditt val.

- **Visa** väljer mellan **Alla**, **Favoriter** och **Ofullständiga kontakter**. **Alla** visar varje fullständig kontakt i valvet, favoriterna först under en egen rubrik och sedan **Alla andra**. **Ofullständiga kontakter** visar de personer du känner genom någon annan och håller utanför huvudlistan. @doc(contacts.add) förklarar ofullständiga kontakter.
- **Status** väljer mellan **Levande och avlidna**, **Levande** och **Avliden**.
- **Kategori** visas när någon i listan har en kategori. Välj en kategori för att visa de personer som har den, och välj en till för att lägga till den: listan visar då de personer som har någon av dem. Välj en vald kategori igen för att ta bort den, eller **Valfri kategori** för att ta bort alla.
- **Grupp** visas när valvet innehåller en grupp. Den fungerar som **Kategori**, och visar de personer som är medlemmar i gruppen i dag. Den som har lämnat en grupp visas inte.

Menyerna avgränsar listan tillsammans: en grupp och en kategori visar bara de personer som finns i båda. När du har valt något återställer **Rensa** varje meny till hur den var och behåller din sökning.

Sökningen fungerar inom de filter du har valt. För att hitta en ofullständig kontakt på namn väljer du först **Ofullständiga kontakter**.

**Statistik** om personerna i valvet finns i menyn bredvid **Lägg till någon**.

## Sortera listan

Välj en kolumnrubrik för att sortera efter den: **Namn**, **Smeknamn**, **Talades vid senast** eller **Datum tillagd**, när de kolumnerna visas. Välj samma rubrik igen för att vända ordningen. Rubriken du sorterade efter markeras med en pil.

Sortering efter **Namn** följer det språk du läser Monica på. De flesta språk listar personer efter efternamn. Isländska, singalesiska, tamil och vietnamesiska listar dem efter förnamn. Nederländska, tyska, franska, spanska och portugisiska listar ett efternamn som van Gogh eller de la Cruz under dess första ord som inte är ett litet ord som van, de eller la. Japanska listar någon efter uttalet av namnet, när det är skrivet i hiragana eller katakana. @doc(account.preferences) förklarar hur du ändrar språk.

Monica kommer ihåg ditt filter och din sortering, och öppnar listan på samma sätt nästa gång.

## Välj kolumnerna

Listan visar namnet och några uppgifter bredvid. Som standard är de **E-post**, **Telefonnummer** och **Talades vid senast**. Du kan välja andra uppgifter, ändra ordning på dem och byta namn på deras rubriker.

::::steps
:::step title="Öppna kolumnredigeraren"
Bredvid sökrutan väljer du **Anpassa vyn**. Skärmen **Anpassa kontaktlistan** öppnas.

::screenshot{label="Skärmen Anpassa kontaktlistan, med kolumnen Namn låst först, E-post, Telefonnummer och Talades vid senast ikryssade, och Mall inte ikryssad" src="2-contactListColumns.edit.webp"}
:::

:::step title="Välj kolumnerna"
Kryssa i en kolumn för att visa den och kryssa ur den för att dölja den. Välj **Lägg till en kolumn** för att lägga till en annan uppgift, till exempel en födelsedag, datumet då någon lades till, eller vilket fält som helst från dina mallar.
:::

:::step title="Ordna dem"
Dra en kolumn i dess handtag för att flytta den, eller fokusera handtaget och använd piltangenterna. Skriv över en rubrik för att byta namn på den. **Namn** förblir alltid synlig och först.
:::

:::step title="Spara"
Välj **Spara ändringar**.
:::
::::

Kolumnerna hör till valvet, så varje valv kan visa olika uppgifter. Att ändra dem ändrar aldrig dina mallar eller det som står på någons sida. För att gå tillbaka till de kolumner som Monica började med väljer du **Återställ standard**.

## Agera på flera personer samtidigt

Kryssa i rutan i början av en rad för att markera den personen. Rutan i rubriken markerar alla på sidan, eller ingen när alla redan är markerade. Medan någon är markerad markeras en rad när du väljer den, i stället för att öppnas.

Filtren och sökningen gör plats för en rad som säger hur många personer som är markerade och vad du kan göra med dem:

- **Ändra kategori** lägger alla markerade under den kategori du väljer, i stället för de kategorier de hade. **Ta bort kategori** tar bort deras kategori. Ett meddelande säger hur många personer som ändrades, och **Ångra** återställer deras kategorier som de var. En person vars mall saknar kategorifält lämnas som den var, och meddelandet säger det.
- **Radera** frågar först, och nämner de personer som kommer att raderas. Allt som är skrivet på deras poster raderas med dem, och det går inte att ångra. Kontakten som representerar dig raderas aldrig, och de andra raderas ändå.

För att avmarkera allt väljer du krysset i slutet av raden, eller trycker på Escape. Att ändra filtret, sökningen, sorteringen eller sidan avmarkerar också. Du kan agera på upp till 500 personer samtidigt.

## Långa listor

Listan visar personer en sida i taget. Längst ned väljer du **Visa fler** för att se nästa. När alla visas säger Monica att det är slutet på listan.

## Nästa steg

- @doc(contacts.add, "Lägg till en person") som inte finns i listan.
- @doc(contacts.edit, "Ändra det du vet") om någon du hittade.

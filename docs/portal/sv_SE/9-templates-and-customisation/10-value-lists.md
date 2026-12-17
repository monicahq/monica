---
id: customise.value-lists
title: Ändra de val en lista erbjuder
description: Lägg till, byt namn på eller dra tillbaka de val ett fält erbjuder, till exempel kontaktkategorier och telefonetiketter.
slug: varden-i-listor
section: mallar-och-anpassning
last_updated: 2026-12-14
---

# Ändra de val en lista erbjuder

En värdelista innehåller de val ett fält erbjuder. En kontakts **Kategori** väljer bland **Kontaktkategorier**, ett telefonnummers etikett bland **Telefonetiketter**, och så vidare. Byt namn på värdena till de ord du faktiskt använder, lägg till egna och ordna dem i den ordning du vill se dem.

Öppna dina inställningar och välj **Värdelistor** under **Kontakter och typer**.

::screenshot{label="Skärmen Värdelistor, med de levererade listorna som Kön, Kontaktkategorier och Telefonetiketter, var och en med sina värden" src="1-settings.valueLists.index.webp"}

## Lägg till ett värde

Säg att du vill ha en kategori för de du känner från Central Perk. Välj **Lägg till ett värde** i **Kontaktkategorier**, skriv `Stamgäster på Central Perk` i **Värdets namn** och välj **Lägg till**. Monica säger **Värdet är tillagt.**, sist i listan. Dra det dit du vill ha det: värdena erbjuds i den ordning du lagt dem.

## Byt namn på ett värde

Välj **Redigera** på värdet och skriv det nya namnet. Allt som erbjuder det, och varje kontakt som redan har det, visar det nya namnet direkt.

## Välj dina favoritländer

Landet i en adress väljs från en lista över alla världens länder, var och en med namn på ditt språk. Din lista **Länder** avgör vilka som kommer först: det är dina favoriter, så de länder du använder mest ligger alltid ett tangenttryck bort. När du skriver i rutan smalnar listan av, så `jap` hittar Japan oavsett om det är en favorit eller inte.

För att lägga till en favorit väljer du **Lägg till ett värde** i **Länder**, väljer landet i **Land** och väljer **Lägg till**. Det får namn på språket hos den som läser, så Monica visar Litauen för dig och Lituanie för någon som läser på franska. Ett land som redan finns i listan kan inte läggas till två gånger.

Monica använder också landet för att lägga ut adressen så som det landet skriver den: postnumret före orten i Frankrike, orten, delstaten och postnumret på en rad i USA.

För en plats som inte är ett land, till exempel en region du vill behandla som ett, skriver du dess namn i **Land** och väljer **Lägg till** följt av det namnet, sist i listan. Det visas exakt som du skrev det, och en adress där behåller sina delar i den ordning du skrev dem. Landet i en adress fungerar på samma sätt: ett namn som inte matchar något land kan ändå registreras, så som det skrevs.

:::note
En adress som sparades innan du kunde välja bland alla länder behåller det land den innehåller, visat som det skrevs, tills du väljer ett annat.
:::

## Välj de valutor du räknar i

Varje belopp du registrerar på en @doc(customise.possessions, "ägodel"), från dess angivna värde till en lånedeposition, räknas i en valuta. Din lista **Valutor** avgör vilka du erbjuds, i dess ordning, så att de valutor du använder varje dag ligger överst och de du aldrig använder är ur vägen.

Säg att Ross köpte en mask i rupie på en utgrävning i Indonesien. Välj **Lägg till ett värde** i **Valutor**, börja skriva `rupie` i **Valuta**, välj **Indonesisk rupie** och välj **Lägg till**. Från och med då kan varje belopp för en ägodel räknas i den. Varje valuta som används i dag kan läggas till, och var och en bara en gång.

En valuta väljs i stället för att skrivas eftersom Monica måste veta vilken valuta ett värde står för: den namnger valutan på språket hos den som läser och skriver belopp så som den valutan skrivs. Ett värde som du skrev som ett namn innan du kunde välja en valuta säger det när du redigerar det, och frågar vilken valuta det står för. Tills du väljer en kan ägodelar inte räknas i den.

Att välja **Sluta erbjuda** på en valuta håller den utanför nya belopp. Varje belopp som redan räknas i den behåller den, och att redigera den posten erbjuder den fortfarande.

:::note
Belopp räknas aldrig om. Ett valv med euro och dollar visar en summa i varje.
:::

## Ta ett värde ur bruk

Vad du kan göra beror på om något använder värdet. Varje värde säger **inte använd än**, **använd en gång**, eller hur många gånger det används.

- **Ett värde som ingenting använder** kan raderas. Välj **Radera** och sedan **Radera värdet**.
- **Ett värde som används** kan inte raderas, så att inget som redan är skrivet förlorar sitt svar. Välj **Sluta erbjuda** i stället. Det slutar erbjudas i nya svar, och varje kontakt som redan har det behåller det. **Erbjud igen** för tillbaka det dit det var.

## Egna listor

Välj **Lägg till en lista** för att göra en egen lista, till exempel hur du träffade någon. Ett fält i en mall kan sedan hämta sina val från den, som @doc(templates.change) visar.

En lista du gjort kan få nytt namn eller raderas, och att radera den raderar dess värden. Kontrollera innan du raderar en att inget fält i dina mallar hämtar från den: Monica kontrollerar inte det åt dig. De listor som följde med ditt konto kan inte raderas, eftersom Monica själv läser från dem.

## Nästa steg

- @doc(templates.change, "Lägg till ett fält") som hämtar från din lista.

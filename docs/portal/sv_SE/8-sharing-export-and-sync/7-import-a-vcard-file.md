---
id: import.vcard
title: Importera en vCard-fil
description: Hämta in kontakterna i en .vcf-fil till ett valv, se vad filen innehåller först och välj vad som händer med personer som valvet redan har.
slug: importera-en-vcard-fil
section: delning-export-och-synkronisering
last_updated: 2026-12-20
---

# Importera en vCard-fil

En vCard-fil, som slutar på `.vcf`, är det en telefon, en e-postleverantör eller ett annat kontaktprogram exporterar. Den innehåller en kontakt eller många. Monica läser den, visar vad den innehåller och lägger till kontakterna i ett valv när du bekräftar.

Du kan starta importen på två ställen:

- **Från sidan Personer i ett valv.** Kontakterna hamnar i det valvet, och ingen frågar var.
- **Från skärmen Importera i dina inställningar.** Du väljer valvet, eller namnger ett nytt, när filen har lästs.

## Innan du börjar

- **Ett sätt att bekräfta att det är du.** När du väljer **Läs den här filen** ber Monica dig bekräfta att det är du, med ditt lösenord, en passnyckel eller en länk som skickas till din e-postadress.
- **Ett valv för kontakterna, eller plats för ett nytt.** Gratisplanen begränsar hur många kontakter och valv ett konto rymmer, som @doc(reference.limits) listar. Om filen skulle passera en gräns vägrar Monica att starta och säger vilken.

## Importera filen till ett valv

::::steps
:::step title="Öppna importen från valvet"
Öppna valvet och sedan **Personer**. I menyn bredvid **Lägg till någon** väljer du **Importera en vCard-fil**. Skärmen anger valvet som kontakterna hamnar i.
:::

:::step title="Välj filen"
Välj din `.vcf`-fil och välj **Läs den här filen**. Ingenting skrivs än. Monica listar hur många kontakter filen innehåller och hur många e-postadresser, telefonnummer, adresser och foton de har.
:::

:::step title="Starta importen"
Valvet visas och kan inte ändras. Välj **Starta importen**. När den är klar får du ett e-postmeddelande, och skärmen visar hur många kontakter som kom med och vilka kort som lämnades utanför.
:::
::::

Det här sättet tar bara en vCard-fil. En export av Monica som skickas från ett valv nekas när den har lästs, och orsaken hänvisar dig till skärmen Importera i dina inställningar.

## Importera filen från inställningarna

::::steps
:::step title="Öppna importskärmen"
Öppna **inställningar** och sedan **Importera**. Skärmen listar varje sorts fil den tar emot: en export av Monica 4 och en export av Monica, båda med ändelsen `.json`, och en vCard-fil med ändelsen `.vcf`.
:::

:::step title="Välj filen"
Välj din `.vcf`-fil och välj **Läs den här filen**. Ingenting skrivs än, och Monica listar vad filen innehåller.
:::

:::step title="Välj valvet"
Välj ett befintligt valv, eller namnge ett nytt. En vCard-fil frågar aldrig vilken kontakt som är du, eftersom den inte nämner någon.
:::

:::step title="Starta importen"
Välj **Starta importen**. När den är klar får du ett e-postmeddelande, och skärmen visar hur många kontakter som kom med och vilka kort som lämnades utanför.
:::
::::

## När personer redan finns i valvet

Varje importerad kontakt minns identifieraren för kortet den kom från. När valvet redan har kontakter som skapats från kort i den här filen säger Monica hur många och frågar en gång för alla:

- **Lämna dem utanför.** Det här är valet som redan är markerat.
- **Lägg till dem igen som nya kontakter.** Varje par visas då på skärmen Dubbletter, där du kan slå samman dem.

En import lägger bara till kontakter. Den ändrar aldrig, slås aldrig samman med och ersätter aldrig en kontakt som valvet redan har.

## Vad som kommer med

Varje namn, e-postadress, telefonnummer, postadress, födelsedag och inbäddat foto kommer med. Det som kontaktmallen inte har något fält för stannar på kontaktens kort, och rapporten räknar det. Ett foto som anges som en webbadress laddas inte ner, och rapporten räknar det som inte medtaget.

Vissa kort lämnas utanför, och rapporten listar var och en med dess plats i filen och namnet det hade:

- ett kort som är skadat eller ofullständigt;
- ett kort utan namn, organisation, smeknamn, e-postadress eller telefonnummer;
- ett gruppkort, som listar andra kort som medlemmar.

Varje kort i filen importeras eller listas, så inget försvinner i det tysta.

## Ångra en import

Medan importen skriver väljer du **Stoppa importen** och sedan **Stoppa och ångra den** för att ta bort allt den skrev. Ditt konto lämnas som det var innan den startade.

## Nästa steg

- @doc(export.vcard) för att ta ut en kontakt som en fil.
- @doc(import.monica-classic) för att flytta från Monica Classic.

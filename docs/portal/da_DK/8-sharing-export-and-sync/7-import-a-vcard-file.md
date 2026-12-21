---
id: import.vcard
title: Importér en vCard-fil
description: Hent kontakterne fra en .vcf-fil ind i en boks, se først, hvad filen rummer, og vælg, hvad der sker med de personer, boksen allerede har.
slug: importer-en-vcard-fil
section: deling-eksport-og-synkronisering
last_updated: 2026-12-20
---

# Importér en vCard-fil

En vCard-fil, der slutter på `.vcf`, er det, en telefon, en mailudbyder eller et andet kontaktprogram eksporterer. Den rummer én kontakt eller mange. Monica læser den, viser, hvad den rummer, og tilføjer kontakterne til en boks, når du bekræfter.

Du kan starte importen to steder:

- **Fra siden Personer i en boks.** Kontakterne kommer ind i den boks, og intet spørger, hvor de skal hen.
- **Fra skærmen Import i dine indstillinger.** Du vælger boksen, eller giver en ny et navn, når filen er læst.

## Før du starter

- **En måde at bekræfte, at det er dig.** Når du vælger **Læs denne fil**, beder Monica dig om at bekræfte, at det er dig, med din adgangskode, en adgangsnøgle eller et link sendt til din e-mailadresse.
- **En boks til kontakterne eller plads til en ny.** Den gratis plan begrænser, hvor mange kontakter og bokse en konto rummer, som @doc(reference.limits) opregner. Hvis filen ville overskride en grænse, nægter Monica at starte og siger, hvilken.

## Importér filen til en boks

::::steps
:::step title="Åbn importen fra boksen"
Åbn boksen og derefter **Personer**. Vælg **Importér en vCard-fil** i menuen ved siden af **Tilføj nogen**. Skærmen nævner den boks, kontakterne kommer ind i.
:::

:::step title="Vælg filen"
Vælg din `.vcf`-fil, og vælg **Læs denne fil**. Der er endnu intet skrevet. Monica opregner, hvor mange kontakter filen rummer, og hvor mange e-mails, telefonnumre, adresser og fotos de har.
:::

:::step title="Start importen"
Boksen vises og kan ikke ændres. Vælg **Start importen**. Når den er færdig, får du en e-mail, og skærmen viser, hvor mange kontakter der kom med over, og hvilke kort der blev udeladt.
:::
::::

På denne måde kan du kun importere en vCard-fil. En eksport af Monica sendt fra en boks afvises, når den er læst, og begrundelsen sender dig til skærmen Import i dine indstillinger.

## Importér filen fra indstillingerne

::::steps
:::step title="Åbn importskærmen"
Åbn **Indstillinger** og derefter **Importere**. Skærmen opregner hver slags fil, den accepterer: en eksport af Monica 4 og en eksport af Monica, begge med endelsen `.json`, og en vCard-fil med endelsen `.vcf`.
:::

:::step title="Vælg filen"
Vælg din `.vcf`-fil, og vælg **Læs denne fil**. Der er endnu intet skrevet, og Monica opregner, hvad filen rummer.
:::

:::step title="Vælg boksen"
Vælg en eksisterende boks, eller giv en ny et navn. En vCard-fil spørger aldrig, hvilken kontakt der er dig, da den ikke nævner nogen.
:::

:::step title="Start importen"
Vælg **Start importen**. Når den er færdig, får du en e-mail, og skærmen viser, hvor mange kontakter der kom med over, og hvilke kort der blev udeladt.
:::
::::

## Når personer allerede er i boksen

Hver importeret kontakt husker identifikatoren for det kort, den kom fra. Når boksen allerede rummer kontakter lavet fra kort i denne fil, siger Monica, hvor mange, og spørger én gang for dem alle:

- **Udelad dem**. Dette er det valg, der allerede er markeret.
- **Tilføj dem igen som nye kontakter**. Hvert par vises så på skærmen Dubletter, hvor du kan slå dem sammen.

En import tilføjer kun kontakter. Den ændrer, slår sammen med eller erstatter aldrig en kontakt, boksen allerede har.

## Hvad der kommer med over

Hvert navn, hver e-mailadresse, hvert telefonnummer, hver postadresse, hver fødselsdag og hvert indlejret foto kommer med over. Det, som kontaktskabelonen ikke har noget felt til, bliver på kontaktens kort, og rapporten tæller det med. Et foto givet som en webadresse hentes ikke, og rapporten tæller det som ikke kommet med over.

Nogle kort udelades, og rapporten opregner hvert af dem med dets placering i filen og det navn, det havde:

- et kort, der er beskadiget eller afskåret
- et kort uden navn, organisation, kælenavn, e-mailadresse eller telefonnummer
- et gruppekort, der opregner andre kort som medlemmer

Hvert kort i filen bliver enten importeret eller opregnet, så ingen forsvinder i det skjulte.

## Fortryd en import

Mens importen skriver, kan du vælge **Stop importen** og derefter **Stop og fortryd den** for at fjerne alt, den skrev. Din konto står, som den var, før importen startede.

## Næste skridt

- @doc(export.vcard) for at tage en kontakt ud som en fil.
- @doc(import.monica-classic) for at flytte fra Monica Classic.

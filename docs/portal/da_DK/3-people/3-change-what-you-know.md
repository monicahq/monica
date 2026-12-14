---
id: contacts.edit
title: Ændr, hvad du ved om nogen
description: Redigér ét afsnit af en kontakts side ad gangen, tilføj et andet telefonnummer eller ret et navn, og lær, hvordan fanerne er arrangeret.
slug: andr-hvad-du-ved
section: mennesker
last_updated: 2026-11-25
---

# Ændr, hvad du ved om nogen

Udfyld et afsnit af en kontakts side, tilføj et andet telefonnummer, eller ret et navn.

Lad os sige, at Chandler Bing har fået en ny arbejdstelefon, og at du vil beholde den ved siden af hans mobil. Du åbner hans side, redigerer ét afsnit og gemmer det.

## Sådan er en kontakts side arrangeret

En kontakts side er delt i faner, som vises under navnet:

- **Overblik** er altid først. Den viser tidslinjen, den nærmeste familie og påmindelserne.
- Fanerne i midten kommer fra kontaktens skabelon. Med **Enkel kontakt**, den skabelon Monica starter dig med, er de **Generelt**, **Måder at få fat i hinanden på** og **Oplysninger**.
- **Relationer** er altid sidst. Den viser, hvordan kontakten hænger sammen med andre mennesker.

Hver skabelonfane rummer afsnit, som **Kontaktoplysninger** eller **Adresser**, og hvert afsnit rummer felter. Tallet ved siden af en fane tæller de poster, der er skrevet på den. @doc(concepts.model) forklarer skabeloner og hvorfor to kontakter kan vise forskellige faner.

## Redigér et afsnit

Du redigerer ét afsnit ad gangen. Når du gemmer, skrives kun det afsnit, så resten af siden forbliver præcis, som den var.

::::steps
:::step title="Åbn fanen"
Vælg **Måder at få fat i hinanden på** på Chandlers side.
:::

:::step title="Redigér afsnittet"
Vælg **Redigér** i **Kontaktoplysninger**. Afsnittet skifter til redigeringstilstand og viser **Redigerer** i hjørnet.
:::

:::step title="Tilføj det andet telefonnummer"
Vælg **Tilføj en mere** under **Telefoner**. Vælg **Arbejde** i listen ved siden af den nye linje, og skriv derefter nummeret.

::screenshot{label="Chandler Bings afsnit Kontaktoplysninger i redigeringstilstand, med hans e-mailadresse, hans mobilnummer, en knap Tilføj en mere under hver og Gem dette afsnit" src="1-contacts.sections.edit.webp"}
:::

:::step title="Gem afsnittet"
Vælg **Gem dette afsnit**.
:::
::::

Monica siger **Gemt**, og **Kontaktoplysninger** viser nu begge numre. For at forlade redigeringstilstand uden at gemme skal du vælge **Annuller**.

## Lister med værdier

Nogle felter rummer flere værdier, som **E-mails** og **Telefoner**. Hver værdi har sin egen linje, og de fleste har en etiket, der siger, hvad den bruges til, som **Hjem**, **Arbejde** eller **Mobil**.

- Vælg **Tilføj en mere** for at tilføje en tom linje.
- Vælg **Fjern** på en linje for at tage den ud. Monica siger **Den her forsvinder, når du gemmer afsnittet**, og **Behold den** henter linjen tilbage, hvis du ombestemmer dig.

Et felt kan have sine egne grænser, for eksempel et mindste eller et højeste antal linjer. Når du overskrider en, siger Monica det og gemmer ingenting.

## Når et afsnit ikke vil gemme

Monica beholder det, du skrev, og nævner det felt, der kræver opmærksomhed:

- **… skal udfyldes.** Skabelonen markerer dette felt som påkrævet. Udfyld det, eller vælg **Annuller**.
- **En anden post i denne boks har allerede denne ….** Feltet skal være unikt i boksen, og en anden kontakt har allerede denne værdi. Tjek, om du redigerer den rigtige person, eller se efter en dublet.

## Ændr navnet

Navnet er ikke en del af noget afsnit, fordi hver kontakt har et, uanset skabelon.

::::steps
:::step title="Åbn Rediger kontakt"
Vælg **Rediger kontakt** på kontaktens side.
:::

:::step title="Ret navnet"
Ret en hvilken som helst del af det under **Ændr navnet**: **Fornavn**, **Efternavn**, **Kaldenavn** og resten. **Læses som** afgør, om fornavnet eller efternavnet kommer først.

::screenshot{label="Panelet Ændr navnet i Rediger kontakt for Chandler Bing, med hans fornavn, efternavn og kaldenavn udfyldt" src="2-contacts.edit.webp"}
:::

:::step title="Gem navnet"
Vælg **Gem navnet**.
:::
::::

Monica siger **Gemt** og derefter **De hedder Chandler Bing nu**, med det nye navn.

Adressen på en kontakts side er bygget af vedkommendes navn, så den ændrer sig med navnet. Et bogmærke til den gamle adresse holder op med at virke. Åbn kontakten fra **Personer**, og sæt et bogmærke på den nye adresse i stedet.

## Svar på spørgsmål, der ikke længere stilles

En skabelon kan ændre sig. Hvis et felt forsvinder fra den version af skabelonen, en kontakt bruger, bliver det, du skrev i det, ikke slettet. Monica skjuler det og beholder det.

For at se disse svar skal du åbne menuen ved siden af **Rediger kontakt**, vælge **Versionshistorik** og derefter **Ubrugte svar**. Skærmen, **Svar på spørgsmål, der ikke længere stilles**, viser hvert skjult svar og hvornår det holdt op med at blive brugt. Læg feltet tilbage på skabelonen, så kommer svarene af sig selv tilbage på kontaktens side. Når nogen flyttes til en anden skabelon, sættes svar til side på samme måde, som @doc(contacts.change-template) forklarer.

## Når en ny version af skabelonen er klar

Når den skabelon, en kontakt bruger, har en nyere version, viser kontaktens side **Version 2 af skabelonen Enkel kontakt er klar**, med nummeret og navnet på din egen skabelon. Intet ændres på siden, før du vælger **Anvend version 2**. Når du anvender den, ændres det, hvilke afsnit og felter kontakten viser, og alt, der allerede er skrevet ned, bliver.

## Gør nogen til en ufuldstændig kontakt

En ufuldstændig kontakt er til en person, du kun skal kende gennem en anden, som en kollegas partner eller en vens barn. Sådan gør du en fuld kontakt ufuldstændig:

1. Åbn kontaktens side, og vælg **Rediger kontakt**.
2. Vælg **Gør til ufuldstændig kontakt** over **Slet kontakt**.
3. Læs, hvad der ændrer sig, og vælg derefter **Gør til ufuldstændig kontakt** igen.

Personen:

- forlader listerne **Alle** og **Favoritter** og vises under **Ufuldstændige kontakter**;
- tæller ikke længere med på den gratis plan på monicahq.com;
- forlader de adressebøger og den fødselsdagskalender, dine telefoner synkroniserer, indtil vedkommende igen er en fuld kontakt;
- beholder alt, hvad der er skrevet om vedkommende, herunder relationer, aktiviteter og påmindelser, og kan stadig findes ved søgning.

Når ingen er forbundet med vedkommende, siger bekræftelsen, at du kun finder vedkommende under **Ufuldstændige kontakter** eller ved søgning.

Kontakten, der står for dig, er altid en fuld kontakt, så knappen er utilgængelig på den. For at gøre nogen til en fuld kontakt igen skal du bruge båndet øverst på vedkommendes side. @doc(contacts.add) forklarer ufuldstændige kontakter.

## Næste skridt

- @doc(contacts.photo, "Tilføj et foto") til kontakten.
- @doc(contacts.list, "Find personer i en boks"), når din liste vokser.

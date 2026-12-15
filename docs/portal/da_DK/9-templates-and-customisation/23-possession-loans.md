---
id: customise.possession-loans
title: Registrer, hvem der har en ejendel
description: Registrer en ejendel, der er lånt ud til nogen eller lånt fra dem, se, hvem der har den nu, og markér den som tilbageleveret.
slug: registrer-hvem-der-har-en-ejendel
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvem der har en ejendel

Ting forlader dine hænder uden at skifte ejer. Et kamera er med en ven på ferie, et maleri er på museum til en udstilling, en boremaskine er lånt hos naboen en weekend. Afsnittet **Udlån** for en af dine @doc(customise.possessions, "ejendele") svarer på to spørgsmål: hvem har den nu, og hvornår skal den tilbage?

Ross lånte sit keyboard ud til Phoebe den 2. maj til en koncert, og hun lovede at levere det tilbage senest den 10. Det er ét lån: lånt ud til Phoebe, aktivt, skal tilbage den 10. maj.

Åbn en ejendel, og vælg **Udlån** i listen over dens afsnit. Tallet ved siden af viser, hvor mange lån den har.

## Lån og ejerskab

Et lån ændrer aldrig, hvem der ejer ejendelen, så det tilføjer intet til dens @doc(customise.possession-transactions, "transaktioner"). Det registrerer en person, en retning og nogle dage.

- **Udlånt** betyder, at ejendelen forlod dine hænder. **Lånt ind** betyder, at den kom i dem fra en anden.
- Et lån er **Planlagt**, **Aktiv** eller **Tilbageleveret**. En ejendel har højst ét aktivt lån, da den ikke kan være to steder på én gang.
- Personen er en af dine kontakter i samme boks, så lånet vises også på deres side.

## Se, hvem der har den

Når et lån er aktivt, siger et panel øverst i afsnittet, hvem der har haft ejendelen siden hvornår, og hvornår den skal tilbage. Når den dag er passeret, siger det, hvor mange dage siden det var. Uden et aktivt lån siger afsnittet, at den ikke er udlånt til nogen lige nu.

**Alle lån** følger, de nyeste først, med hvor mange lån der er, og hvor mange af dem der var udlånt. Hvert lån giver personen, en status, sin periode, sit formål og den stand, den forlod stedet i, den stand, den kom tilbage i, eller dens dag for tilbagelevering, og et eventuelt depositum. Status står som **Hos dem nu** for et aktivt lån, **Forsinket**, når dagen for tilbagelevering er passeret, **Planlagt** eller **Tilbageleveret**.

## Lån den ud til nogen

::::steps
:::step title="Åbn formularen"
Vælg **Tilføj et lån** i **Udlån**.

::screenshot{label="Siden Udlån for forlovelsesringen med knappen Tilføj et lån og lånet til Rachel Green i listen som tilbageleveret" src="1-possessions.loans.index.webp"}
:::

:::step title="Angiv, hvilken vej den går"
Vælg **Udlånt** eller **Lånt ind** under **Retning**, og **Status**. Et nyt lån starter som aktivt.
:::

:::step title="Vælg personen"
Skriv et navn under **Kontakt**, og vælg personen blandt dine kontakter i denne boks. Når ingen passer, vælger du **Opret** for at skrive en ny kontakt ned sammen med lånet. Kun et fornavn er nødvendigt. Resten af deres side kan udfyldes senere.
:::

:::step title="Tilføj oplysningerne"
**Begyndte** står som standard på i dag. Tilføj den dag, den **Skal tilbage**, den stand, den forlod stedet i, et depositum og dets valuta, og et **Formål**, hvis de er værd at huske. En linje under formularen opsummerer, hvad lånet registrerer.

::screenshot{label="Formularen til lånet udfyldt med udlånet af forlovelsesringen til Rachel Green med dets datoer, stande og formål" src="2-possessions.loans.edit.webp"}
:::

:::step title="Gem lånet"
Vælg **Tilføj lån**.
:::
::::

Et lån afvises, når et andet lån af samme ejendel allerede er aktivt. Markér først det andet som tilbageleveret.

## Markér det som tilbageleveret

Når ejendelen kommer tilbage, vælger du **Markér som tilbageleveret** på panelet eller på lånet. Formularen åbner med status sat til **Tilbageleveret** og **Tilbageleveret den** sat til i dag. Tilføj den stand, den kom tilbage i, og vælg derefter **Gem ændringer**.

## Behold det i proveniensen

Nogle lån hører til en ejendels historie: et maleri vist på en udstilling, et ur fotograferet til en bog. Sæt flueben ved **Føj til proveniensen**, og lånet registrerer et skifte af besiddelse i @doc(customise.possession-provenance, "proveniensen"), når det begynder, og et til, når det slutter. Når du redigerer lånet, holdes begge i takt, og når du fjerner fluebenet, fjernes de. Personlige lån kan udelades.

## Redigér eller slet et lån

Vælg **Redigér** på et lån for at ændre noget af det. Vælg **Slet** på et lån, der er registreret ved en fejl.

:::warning
Sletning af et lån kan ikke fortrydes. Dets begivenheder i proveniensen slettes med det.
:::

Vælg **Slet** igen for at bekræfte, eller **Behold den** for at lade den være, som den var. Personen bliver i dine kontakter. Når du sletter en ejendel, slettes dens lån med den.

## På personens side

Den, der har haft eller lånt en af dine ejendele, har et panel **Udlån** på sin side, hvor hvert lån fører til ejendelen. Når du sletter den kontakt, bliver lånet, og det nævner så en slettet kontakt. Når to kontakter slås sammen, samles deres lån, og når du fortryder sammenlægningen, får de dem tilbage.

## Fra API’et eller en assistent

Lån kan også vises i en liste, registreres, ændres og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.

---
id: export.vcard
title: Eksporter en kontakt som vCard
description: Last ned én kontakt som en .vcf-fil som alle adressebøker kan importere, for å levere den over én gang.
slug: eksporter-som-vcard
section: deling-eksport-og-synkronisering
last_updated: 2026-11-20
---

# Eksporter en kontakt som vCard

Et vCard er en liten fil som ender på `.vcf`, og som alle adressebøker kan lese: kontaktappen på en telefon, et e-postprogram eller en annen kopi av Monica. Eksporter en når du vil gi fra deg en kontakt én gang, eller ta vare på en kopi av noen før du sletter dem.

## Eksporter en kontakt

::::steps
:::step title="Åpne kontakten"
Åpne siden til personen du vil eksportere, for eksempel Joey Tribbiani.
:::

:::step title="Eksporter"
Åpne menyen ved siden av **Rediger kontakt** og velg **Eksporter som vCard**. Nettleseren laster ned en fil oppkalt etter kontakten, for eksempel `joey-tribbiani.vcf`.

::screenshot{label="Øverst på siden til Joey Tribbiani, med knappen Rediger kontakt og menyknappen ved siden av" src="1-contacts.show.webp"}
:::

:::step title="Åpne den et annet sted"
Åpne filen på enheten eller i programmet som skal motta kontakten. De fleste adressebøker importerer den med en gang.
:::
::::

## Hva filen inneholder

Filen inneholder det en adressebok forstår: navnet, kallenavnet, fødselsdagen, e-postadressene, telefonnumrene, postadressene, nettstedet og bildet. Alt annet du skrev i Monica, som notater, relasjoner og aktiviteter, blir værende i Monica.

:::warning
Filen inneholder felter du har merket som følsomme. Alle som mottar den, kan lese dem. For å dele bare noen opplysninger bruker du @doc(sharing.create-link, "en delingslenke") i stedet.
:::

## Hva som ikke er tilgjengelig

- **Én kontakt om gangen.** Det finnes ennå ingen måte å eksportere et helt hvelv eller hele kontoen din fra nettet.

For å hente inn en fil med kontakter følger du @doc(import.vcard). For å hente inn kontakter fra en telefon, eller holde en telefon og et hvelv i takt hele tiden, setter du opp [CardDAV og CalDAV](/docs/carddav). Det virker i begge retninger.

## Neste steg

- @doc(integrations.overview, "Koble Monica til andre verktøy") for kontinuerlig synkronisering.

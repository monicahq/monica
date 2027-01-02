---
id: export.vcard
title: Eksportér en kontakt som vCard
description: Download én kontakt som en .vcf-fil, som enhver adressebog kan importere, så du kan give den videre én gang.
slug: eksporter-en-kontakt-som-vcard
section: deling-eksport-og-synkronisering
last_updated: 2026-12-20
---

# Eksportér en kontakt som vCard

Et vCard er en lille fil, der slutter på `.vcf`, og som enhver adressebog kan læse: kontaktappen på en telefon, et e-mailprogram eller en anden kopi af Monica. Eksportér et, når du vil give en kontakt videre én gang, eller gemme en kopi af nogen, før du sletter dem.

## Eksportér en kontakt

::::steps
:::step title="Åbn kontakten"
Åbn siden for den person, du vil eksportere, for eksempel Joey Tribbiani.
:::

:::step title="Eksportér"
Åbn menuen ved siden af **Rediger kontakt**, og vælg **Eksportér som vCard**. Din browser downloader en fil opkaldt efter kontakten, for eksempel `joey-tribbiani.vcf`.

::screenshot{label="Toppen af Joey Tribbianis side med knappen Rediger kontakt og menuknappen ved siden af" src="1-contacts.show.webp"}
:::

:::step title="Åbn den et andet sted"
Åbn filen på den enhed eller i det program, der skal modtage kontakten. De fleste adressebøger importerer den med det samme.
:::
::::

## Hvad filen rummer

Filen rummer det, en adressebog forstår: navnet, kælenavnet, fødselsdagen og de andre årlige datoer, e-mailadresserne, telefonnumrene, postadresserne, hjemmesiden, kategorierne og fotoet. Alt andet, du skrev i Monica, som noter, relationer og aktiviteter, bliver i Monica.

:::warning
Filen indeholder felter, du markerede som følsomme. Enhver, der modtager den, kan læse dem. Hvis du kun vil dele nogle oplysninger, så brug i stedet @doc(sharing.create-link, "et delingslink").
:::

## Mere end én kontakt

- **En gruppe.** Åbn menuen ved siden af **Tilføj nogen** på gruppens side, og vælg **Eksportér som vCard**. Filen rummer gruppens eget kort og derefter et kort for hver person i den.
- **En hel boks eller hele din konto.** **Eksport** i dine indstillinger eller **Eksportér denne boks** i boksens indstillinger klargør en Monica-eksport, en `.json`-fil frem for et vCard, som du kan downloade i syv dage.

Følg @doc(import.vcard) for at hente en fil med kontakter ind. For at hente kontakter ind fra en telefon eller holde en telefon og en boks i takt hele tiden skal du sætte [CardDAV og CalDAV](/docs/carddav) op. Det virker begge veje.

## Næste skridt

- @doc(integrations.overview, "Forbind Monica med andre værktøjer") for løbende synkronisering.

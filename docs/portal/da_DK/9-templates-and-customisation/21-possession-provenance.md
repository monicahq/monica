---
id: customise.possession-provenance
title: Registrer, hvor en ejendel kommer fra
description: Registrer, hvor en ejendel blev lavet, hvem der har ejet eller haft den, og hvad der beviser det, i den rækkefølge det skete.
slug: registrer-hvor-en-ejendel-kommer-fra
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvor en ejendel kommer fra

Proveniensen for en af dine @doc(customise.possessions, "ejendele") er dens historie: hvor den blev lavet, hvem der har ejet den, hvem der har haft den en tid, og hvad der beviser det. Hvert øjeblik i den historie er en begivenhed, og begivenhederne læses i den rækkefølge, de skete.

Monica Geller har sin bedstemors ring. Den blev lavet i New York omkring 1940, hendes bedstemor efterlod den til hendes mor i 1985, og hendes mor gav den til hende til hendes bryllup i 2001. En juveler certificerede den i 2026. Det er fire begivenheder: en oprindelse, en arv, en gave og en ægthedsbekræftelse.

Åbn en ejendel, og vælg **Proveniens** i listen over dens afsnit. Tallet ved siden af viser, hvor mange begivenheder den indeholder.

## Hvad der hører hjemme her, og hvad der ikke gør

Proveniens registrerer, hvem der havde ejendelen, og hvordan det vides. Den rummer ingen penge. Når et øjeblik kostede noget, for eksempel et køb, registrerer du prisen som en @doc(customise.possession-transactions, "transaktion") og knytter begivenheden til den. Begivenheden viser så transaktionens total, og en pris skrives aldrig to gange.

Brug en begivenhed til alt, der fortæller historien: oprindelsen, et køb, en gave, en arv, et salg, et ophold hos en anden, et tab og en genfindelse, et certifikat, en udstilling, en omtale i et katalog.

## Læs historien

Øverst i afsnittet er begivenhederne opsummeret:

- **Oprindelse**: hvor ejendelen blev lavet, læst fra dens oprindelsesbegivenhed, med dens dato og om den er verificeret.
- **Ejerkæde**: hvor mange ejere der er kendt, nævnt i rækkefølge. De kommer fra **Til** i ejerskabsbegivenhederne.
- **Verificeret**: hvor mange begivenheder der er understøttet af en registrering, og hvor mange der kun hviler på hukommelsen.

Begivenhederne følger, de ældste først. En begivenhed med ukendt dato kommer sidst. Hver giver sin dato, sin type, om den er verificeret, sin titel, hvem den gik fra og til og hvor, og sin beskrivelse, sin reference og sit kildelink, når der er nogen. En tilknyttet begivenhed viser også sin transaktion og hvad den kostede. Vælg den for at åbne **Transaktioner**.

Vælg **Alle begivenheder**, **Ejerskab**, **Besiddelse** eller **Ægthed** over listen for at se én slags ad gangen.

## Tilføj en begivenhed

::::steps
:::step title="Åbn formularen"
Vælg **Tilføj en begivenhed** i **Proveniens**.

::screenshot{label="Siden Proveniens for forlovelsesringen med knappen Tilføj en begivenhed og tre begivenheder i listen" src="1-possessions.provenance.index.webp"}
:::

:::step title="Angiv, hvad der skete"
Vælg en **Type**, og giv den, hvis du vil, en **Titel**. Hvis den står tom, får begivenheden navnet på sin type.
:::

:::step title="Angiv hvornår, så præcist du ved det"
Vælg en **Datopræcision**: en nøjagtig dato, en måned og et år, et år, omkring et år eller ukendt. Datofeltet ændrer sig, så det passer, og en begivenhed omkring et år står som »Omkring 1940«.

::screenshot{label="Formularen til begivenheden i proveniensen udfyldt med forlovelsesringens oprindelse, håndindfattet i New York omkring år 2000" src="2-possessions.provenance.edit.webp"}
:::

:::step title="Angiv hvem og hvor"
Udfyld **Fra**, **Til** og **Beliggenhed**, en beskrivelse af, hvad der skete, og hvordan det vides, et referencenummer og et kildelink.
:::

:::step title="Knyt den, og gem den"
Vælg en **Tilknyttet transaktion**, når øjeblikket kostede noget, sæt flueben ved **Denne begivenhed er verificeret**, når et dokument, en registrering eller en ekspert bekræfter den, og vælg derefter **Tilføj begivenhed**.
:::
::::

Kun typen og datopræcisionen er påkrævet. Familiens erindring alene forbliver uverificeret: sæt flueben i feltet, når en registrering understøtter den.

## Ændr eller slet en begivenhed

Vælg **Redigér** på en begivenhed for at rette den. Den flytter til sin nye plads i listen, når dens dato ændres.

Vælg **Slet** for at fjerne en begivenhed, der er registreret ved en fejl. Den transaktion, den er knyttet til, bliver i **Transaktioner**.

:::warning
Sletning af en begivenhed kan ikke fortrydes.
:::

Vælg **Slet** igen for at bekræfte, eller **Behold den** for at lade den være, som den var. Når du sletter en transaktion, bliver de begivenheder, der er knyttet til den, men uden tilknytningen. Når du sletter en ejendel, slettes dens begivenheder med den.

## Fra API’et eller en assistent

Begivenheder kan også vises i en liste, registreres, ændres og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.

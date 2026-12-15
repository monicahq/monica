---
id: customise.possession-insurance
title: Registrer, hvordan en ejendel er forsikret
description: Registrer, hvem der forsikrer en ejendel, for hvor meget og indtil hvornår, én post pr. policeperiode.
slug: registrer-hvordan-en-ejendel-er-forsikret
section: skabeloner-og-tilpasning
last_updated: 2026-11-20
---

# Registrer, hvordan en ejendel er forsikret

En forsikringspost siger, hvem der forsikrer en af dine @doc(customise.possessions, "ejendele"), for hvor meget og indtil hvornår. Hver post dækker én policeperiode, så listen over poster er historien om, hvordan ejendelen har været dækket.

Monica Geller forsikrer sin bedstemors ring med sin indboforsikring for 1.900 $, opført enkeltvis, indtil 1. januar 2027. Når policen fornyes til en ny værdi, tilføjer hun en ny post og markerer den gamle som udløbet.

Åbn en ejendel, og vælg **Forsikring** i listen over dens afsnit, lige under **Transaktioner**. Tallet ved siden af viser, hvor mange poster den indeholder.

## Hvorfor det betyder noget

Øverst i afsnittet læses dækningen tilbage:

- **Forsikret lige nu**: forsikringssummen på den aktive post, forsikringsselskabet, og om ejendelen er opført enkeltvis eller under det almindelige indbo i hjemmet.
- **Nuværende anslåede værdi**: ejendelens seneste @doc(customise.possession-valuations, "vurdering"), eller dens angivne værdi, så længe den ikke har nogen, og hvordan den forholder sig til forsikringssummen.
- **Næste fornyelse**: den dag, den aktive post slutter eller fornyes, og hvor langt væk den er.

Når ejendelen er forsikret for mindre end den værdi, siger en advarsel, hvor meget, og foreslår, at du beder forsikringsselskabet om at opdatere forsikringssummen før fornyelsen. De to værdier sammenlignes kun, når de er i samme valuta. Der bliver aldrig omregnet.

Ejendelens **Overblik** læser sin linje **Forsikret** fra den samme post.

## Tilføj en post

::::steps
:::step title="Åbn formularen"
Vælg **Tilføj en forsikringspost** i **Forsikring**.

::screenshot{label="Siden Forsikring for forlovelsesringen med knappen Tilføj en forsikringspost og Chubb-policen i listen" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Angiv forsikringsselskabet og status"
Skriv **Forsikringsselskab**, og vælg en **Status**: aktiv, afventende, udløbet eller opsagt. Status er den, du vælger. Den skifter ikke af sig selv, når slutdatoen er passeret.
:::

:::step title="Indtast værdien og datoerne"
Udfyld **Forsikringssum** og dens **Valuta**, og **Selvrisiko**, hvis der er en. Tilføj den dag, perioden **Starter**, og den dag, den **Slutter eller fornyes**, eller lad slutdatoen stå tom for en police uden slutdato.

::screenshot{label="Formularen til forsikringsposten udfyldt med Chubb-policen for forlovelsesringen, dens forsikringssum, valuta, selvrisiko og startdato" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Gem den"
Sæt flueben ved **Opført enkeltvis på policen**, når policen nævner denne ejendel. Tilføj, hvis du vil, et policenummer, hvad den dækker, hvem du skal ringe til hos forsikringsselskabet eller en note, og vælg derefter **Tilføj post**.
:::
::::

Forsikringsselskabet, status og forsikringssummen med dens valuta er påkrævet.

## Læs listen

Aktive poster kommer først, derefter afventende, udløbne og opsagte, inden for hver gruppe med den seneste start først. Hver post giver sit forsikringsselskab og sin status, hvad den dækker, sin forsikringssum, sit policenummer, sin periode, sin selvrisiko, om den er opført enkeltvis, hvem du skal ringe til, sin note, og hvornår den blev tilføjet og sidst ændret.

## Ret eller slet en

Når en police fornyes med en ny forsikringssum, eller du skifter forsikringsselskab, tilføjer du en ny post i stedet for at redigere den gamle. For at rette en fejl i en post vælger du **Redigér**, ændrer det, du skal ændre, og vælger **Gem ændringer**. De andre poster røres ikke.

:::warning
Sletning af en post kan ikke fortrydes, og dækningens historie mister den policeperiode.
:::

Vælg **Slet**, læs advarslen, og vælg derefter **Slet** igen, eller **Behold den** for at lade den være, som den var. Når du sletter en ejendel, slettes dens forsikringsposter med den.

## Fra API’et eller en assistent

Forsikringsposter kan også vises i en liste, tilføjes, ændres og slettes gennem [API-referencen](/docs/api) og af en assistent, der er tilsluttet, som [MCP-vejledningen](/docs/mcp) forklarer.

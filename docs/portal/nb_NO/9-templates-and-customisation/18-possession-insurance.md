---
id: customise.possession-insurance
title: Registrer hvordan en eiendel er forsikret
description: Registrer hvem som forsikrer en eiendel, for hvor mye og til når, én oppføring per polisperiode.
slug: registrer-hvordan-en-eiendel-er-forsikret
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hvordan en eiendel er forsikret

En forsikringsoppføring sier hvem som forsikrer en av @doc(customise.possessions, "eiendelene") dine, for hvor mye og til når. Hver oppføring dekker én polisperiode, så listen over oppføringer er historien om hvordan eiendelen har vært dekket.

Monica Geller forsikrer bestemorens ring gjennom innboforsikringen sin for 1 900 dollar, oppført enkeltvis, til 1. januar 2027. Når polisen fornyes med ny verdi, legger hun til en ny oppføring og markerer den gamle som utløpt.

Åpne en eiendel og velg **Forsikring** i listen over delene, rett under **Transaksjoner**. Tallet ved siden av sier hvor mange oppføringer den har.

## Hvorfor det betyr noe

Øverst i delen leses dekningen tilbake:

- **Forsikret akkurat nå**: forsikringssummen i den aktive oppføringen, forsikringsselskapet, og om eiendelen er oppført enkeltvis eller under det generelle innboet.
- **Nåværende anslåtte verdi**: den siste @doc(customise.possession-valuations, "verdivurderingen") av eiendelen, eller den oppgitte verdien så lenge det ikke finnes noen, og hvordan den står mot forsikringssummen.
- **Neste fornyelse**: dagen den aktive oppføringen slutter eller fornyes, og hvor langt unna den er.

Når eiendelen er forsikret for mindre enn den verdien, sier en advarsel hvor mye, og foreslår at du ber forsikringsselskapet oppdatere forsikringssummen før fornyelsen. De to verdiene sammenlignes bare når de er i samme valuta. Ingenting regnes noen gang om.

**Oversikt** for eiendelen leser linjen **Forsikret** fra den samme oppføringen.

## Legg til en oppføring

::::steps
:::step title="Åpne skjemaet"
I **Forsikring** velger du **Legg til en forsikringsoppføring**.

::screenshot{label="Siden Forsikring for forlovelsesringen, med knappen Legg til en forsikringsoppføring og polisen hos Chubb i listen" src="1-possessions.insuranceRecords.index.webp"}
:::

:::step title="Oppgi forsikringsselskap og status"
Skriv **Forsikringsselskap** og velg en **Status**: aktiv, ventende, utløpt eller kansellert. Statusen er den du velger. Den endres ikke av seg selv når sluttdatoen passerer.
:::

:::step title="Skriv inn verdi og datoer"
Fyll ut **Forsikringssum** og **Valuta**, og **Egenandel** hvis det er en. Legg til dagen perioden **Starter** og dagen den **Slutter eller fornyes**, eller la slutten stå tom for en polise uten sluttdato.

::screenshot{label="Skjemaet for forsikringsoppføring, utfylt med polisen hos Chubb for forlovelsesringen, med forsikringssum, valuta, egenandel og startdato" src="2-possessions.insuranceRecords.edit.webp"}
:::

:::step title="Lagre den"
Kryss av for **Oppført enkeltvis på polisen** når polisen nevner denne eiendelen. Legg til et polisenummer, hva den dekker, hvem du skal ringe hos forsikringsselskapet eller et notat hvis du vil, og velg deretter **Legg til oppføring**.
:::
::::

Forsikringsselskap, status og forsikringssum med valuta er påkrevd.

## Les listen

Aktive oppføringer kommer først, deretter ventende, utløpte og kansellerte, med den nyeste starten først innenfor hver gruppe. Hver oppføring gir forsikringsselskapet og statusen, hva den dekker, forsikringssummen, polisenummeret, perioden, egenandelen, om den er oppført enkeltvis, hvem du skal ringe, notatet, og når den ble lagt til og sist endret.

## Rett eller slett en

Når en polise fornyes med ny forsikringssum, eller du bytter forsikringsselskap, legger du til en ny oppføring i stedet for å endre den gamle. Velg **Endre** for å rette en feil i en oppføring, endre det du trenger, og velg **Lagre endringer**. De andre oppføringene røres ikke.

:::warning
Å slette en oppføring kan ikke angres, og dekningshistorikken mister den polisperioden.
:::

Velg **Slett**, les advarselen, og velg deretter **Slett** igjen, eller **Behold den** for å la den stå som den var. Når du sletter en eiendel, slettes forsikringsoppføringene sammen med den.

## Fra API-et eller en assistent

Forsikringsoppføringer kan også listes, legges til, endres og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.

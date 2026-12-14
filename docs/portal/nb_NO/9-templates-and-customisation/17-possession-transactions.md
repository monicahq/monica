---
id: customise.possession-transactions
title: Registrer hva som har skiftet hender
description: Registrer hver gang penger eller eierskap skiftet hender for en eiendel, og se hvordan ervervelsen leses av dem.
slug: registrer-hva-som-har-skiftet-hender
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hva som har skiftet hender

En transaksjon er et øyeblikk da penger eller eierskap skiftet hender for en av @doc(customise.possessions, "eiendelene") dine: dagen du kjøpte den, frakten du betalte, arven som brakte den til deg, salget som tok den bort.

Monica Geller kjøpte en kjøkkenmaskin for 299 dollar pluss 24 dollar i skatt, betalte 15 dollar for å få den sendt, og betalte senere 40 dollar for en reparasjon. Når dette er registrert som transaksjoner, forteller eiendelens side henne når hun fikk den, hva den kostet henne, og hva den har kostet siden.

Åpne en eiendel og velg **Transaksjoner** i listen over delene. Tallet ved siden av sier hvor mange den har.

## Hvorfor det betyr noe

Det første kjøpet, byttet, den mottatte gaven eller arven er eiendelens **ervervelse**. Øverst i delen leses den tilbake:

- **Ervervet**: dagen, og hvordan og fra hvem.
- **Ervervspris**: summen av den transaksjonen, i valutaen den har.
- **Kostnader siden**: gebyrene, skatten, frakten og andre penger brukt fra den dagen, minus eventuelle refusjoner.

Ingenting kopieres over til selve eiendelen, så når du retter transaksjonen, rettes alle tre. **Oversikt** for eiendelen leser linjene **Ervervet** og **Fra** fra den samme transaksjonen.

Beløp regnes aldri om. Kostnader i en annen valuta enn ervervelsen utelates fra **Kostnader siden**, og linjen under sier hvor mange som ble utelatt.

## Registrer en transaksjon

::::steps
:::step title="Åpne skjemaet"
I **Transaksjoner** velger du **Legg til en transaksjon**.

::screenshot{label="Siden Transaksjoner for forlovelsesringen, med knappen Legg til en transaksjon og kjøpet hos Tiffany i listen" src="1-possessions.transactions.index.webp"}
:::

:::step title="Si hva som skjedde"
Velg en **Type**. Kjøp, salg, bytte, mottatt gave, gitt gave og arv endrer hvem som eier den. Refusjon, gebyr, skatt, frakt og annet flytter bare penger. Det neste feltet tar et navn som passer, for eksempel **Selger** for et kjøp.
:::

:::step title="Skriv inn tallene"
Fyll ut **Beløp**, **Skatt**, **Gebyrer** og **Frakt** som du kjenner til, og velg **Valuta** de er i. Linjen under legger dem sammen mens du skriver. Fyll ut **Totalt** bare når den faktiske summen avviker fra den.
:::

:::step title="Lagre den"
Legg til en dato, et referansenummer, en lenke der det kan kontrolleres eller et notat hvis du vil, og velg deretter **Legg til transaksjon**.
:::
::::

Bare typen er påkrevd, og en valuta så snart du skriver inn et tall. En arv du husker uten dato eller pris, er likevel verdt å registrere: den står som **Ukjent dato** og regnes som den eldste.

## Les listen

Listen viser den nyeste transaksjonen først. **Eierskifter** viser kjøp, salg, gaver, bytter og arv. **Alle transaksjoner** tar også med gebyrer, skatt, frakt og refusjoner. Hver transaksjon gir totalen og hvordan den ble nådd, de fire tallene, notatet, referansen og lenken, og når den ble lagt til og sist endret. Ervervelsen har et merke **Ervervelse**.

## Ta vare på fakturaen eller kvitteringen

Velg en fil under **Faktura eller kvittering** mens du legger til en transaksjon, eller under **Legg ved en faktura eller en kvittering** på en transaksjon som allerede er registrert, og velg deretter **Legg til**. Hvert dokument viser navnet, typen og størrelsen, og åpnes når du velger det. Et dokument teller mot lagringsplassen til kontoen din.

For å ta ett bort velger du **Fjern** ved siden av det og bekrefter. Når du sletter en transaksjon, fjernes dokumentene sammen med den.

## Rett eller slett en

Velg **Endre** på en transaksjon for å åpne den i skjemaet, endre det du trenger, og velg **Lagre endringer**.

:::warning
Å slette en transaksjon kan ikke angres. Når det var ervervelsen, overtar det nest tidligste kjøpet, byttet, den mottatte gaven eller arven plassen, og advarselen nevner den før du bekrefter.
:::

Velg **Slett**, les advarselen, og velg deretter **Slett** igjen, eller **Behold den** for å la den stå som den var. Når du sletter en eiendel, slettes transaksjonene sammen med den. En @doc(customise.possession-provenance, "provenienshendelse") som er knyttet til en slettet transaksjon, blir værende, uten lenken.

## Eiendeler registrert før transaksjoner

En eiendel som tidligere ble registrert som kjøpt, gitt, arvet eller laget, har nå én transaksjon som sier det, på datoen den hadde, med navnet på personen den kom fra. Den har ingen tall, siden ingen ble registrert: endre den for å legge til prisen.

## Fra API-et eller en assistent

Transaksjoner kan også listes, registreres, endres og slettes, og dokumentene deres kan legges ved og fjernes, gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.

---
id: customise.possession-locations
title: Registrer hvor en eiendel oppbevares
description: Registrer hvor en eiendel oppbevares nå, flytt den et annet sted, og hold rede på alle stedene den har vært.
slug: registrer-hvor-en-eiendel-oppbevares
section: maler-og-tilpasning
last_updated: 2026-11-20
---

# Registrer hvor en eiendel oppbevares

Ting flytter på seg. En klokke går til urmakeren i en uke, et maleri forlater gangen for arbeidsrommet, en eske med brev settes på lager mens du er borte. Delen **Plasseringer** for en av @doc(customise.possessions, "eiendelene") dine svarer på to spørsmål: hvor er den nå, og hvor har den vært?

Chandlers og Joeys fotballbord sto i stuen deres fra 1996, kom på lagerrommet i 2004 da de flyttet ut, og kom tilbake til Joeys nye sted i 2005. Det er tre opphold: ett i stuen, ett på lagerrommet og ett hos Joey, som er der bordet er nå.

Åpne en eiendel og velg **Plasseringer** i listen over delene. Tallet ved siden av sier hvor mange opphold den har.

## Opphold og plasseringer

Et opphold er ett sted og dagene eiendelen tilbrakte der. Stedet er en av @doc(customise.locations, "plasseringene") dine, satt opp én gang i innstillingene og delt av alle eiendeler. **Administrer plasseringer** øverst i delen åpner dem.

Oppholdet uten dagen den dro, er det åpne oppholdet: der eiendelen er nå. En eiendel har høyst ett. Det er også plasseringen som vises i **Alle eiendeler** og på eiendelens side, så de to er aldri uenige.

## Les hvor den er og hvor den har vært

Når eiendelen har et åpent opphold, viser **Oppbevares nå i** plasseringen med stedene rundt, for eksempel `Central Perk › Bakrom`, og adressen til det nærmeste stedet som har en. Under gir **Siden** dagen den kom dit, **Tid der** hvor lenge den har vært der, og **Hvorfor den er der** årsaken du oppga.

Når ingen opphold er åpent, sier delen at eiendelen ikke oppbevares noe sted akkurat nå.

**Alle opphold** følger, de nyeste først, med hvor mange opphold det er og i hvor mange plasseringer. Hvert opphold gir plasseringen, perioden, hvor lenge det varte, årsaken og notatet. Det åpne står som **Her nå**. Når ingenting ble registrert mellom to opphold, sier en linje mellom dem hvor lenge.

## Flytt den et annet sted

Å flytte en eiendel lukker oppholdet der den er nå og åpner det neste, samme dag.

::::steps
:::step title="Åpne skjemaet"
I **Plasseringer** velger du **Flytt et annet sted**.

::screenshot{label="Siden Plasseringer for forlovelsesringen, med knappen Flytt et annet sted og oppholdet i Soverom i Hjem" src="1-possessions.locationStays.index.webp"}
:::

:::step title="Velg hvor den skal"
Velg en plassering under **Flytt til**. Hver vises med stedene den ligger inni, så to hyller med samme navn kan skilles fra hverandre.
:::

:::step title="Si når og hvorfor"
**Flyttet** starter på i dag. Endre den hvis flyttingen skjedde tidligere. Legg til en **Årsak** og et **Notat** hvis de er verdt å huske. En linje under skjemaet sier hvilket opphold som lukkes og hvilket som åpnes.
:::

:::step title="Lagre flyttingen"
Velg **Flytt den**.
:::
::::

En flytting avvises når eiendelen allerede er i den plasseringen, og når dagen kommer før dagen det åpne oppholdet begynte. I det andre tilfellet retter du det åpne oppholdet i stedet.

Når du velger en plassering mens du @doc(customise.possessions, "legger til en eiendel"), åpnes det første oppholdet, den dagen du legger den til. Å endre plasseringen i redigeringsskjemaet til eiendelen er en flytting datert den dagen, og å tømme den lukker det åpne oppholdet den dagen.

## Rett et opphold

Hukommelsen er ikke alltid riktig. Velg **Rett** på et opphold for å endre plasseringen, dagen den kom, dagen den dro, årsaken eller notatet. La **Ankom** stå tom når du ikke kjenner dagen.

Å rette et opphold endrer bare det oppholdet. Oppholdene før og etter beholder datoene sine, så rett dem også hvis de ble endret. Et tidligere opphold beholder alltid en dag den dro. Det åpne har ingen: flytt eiendelen for å lukke det.

## Slett et opphold

Velg **Slett** på et opphold som er registrert ved en feil. Perioden står da som uregistrert, og selve plasseringen blir stående i plasseringene dine. Når du sletter det åpne oppholdet, står eiendelen uten nåværende plassering til du flytter den.

:::warning
Å slette et opphold kan ikke angres.
:::

Velg **Slett** igjen for å bekrefte, eller **Behold den** for å la den stå som den var. Når du sletter en eiendel, slettes oppholdene sammen med den.

## En plassering med historikk kan ikke slettes

En plassering som et opphold viser til, den nåværende eller et tidligere, kan ikke slettes fra plasseringene dine, så historikken til eiendelene dine aldri går tapt ved et uhell. Innstillingene sier hvor mange opphold som finnes der. Rett eller slett de oppholdene først.

## Fra API-et eller en assistent

Opphold kan også listes, flyttes, rettes og slettes gjennom [API-referansen](/docs/api) og av en assistent som er koblet til slik [MCP-veiledningen](/docs/mcp) forklarer.

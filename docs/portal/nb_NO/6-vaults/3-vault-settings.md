---
id: vaults.settings
title: Endre navn, farge, standardmal og seksjoner for et hvelv
description: Gi et hvelv nytt navn, endre fargen og beskrivelsen, velg malen nye kontakter i det starter fra, og velg hvilke seksjoner det viser.
slug: hvelvinnstillinger
section: hvelv
last_updated: 2026-11-25
---

# Endre navn, farge, standardmal og seksjoner for et hvelv

Hvert hvelv har sine egne innstillinger: hva det heter, fargen, malen nye kontakter i det starter fra, og hvilke seksjoner det viser.

Disse innstillingene ligger under fanen **Generelt**. Fanen **Papirkurv** ved siden av rommer det du har slettet fra hvelvet: @doc(vaults.trash) forklarer den.

For å åpne dem går du til hvelvet og velger **Hvelvinnstillinger** i sidefeltet.

::screenshot{label="Skjermen Hvelvinnstillinger for hvelvet Privat, med Hva dette hvelvet heter, Hva en ny kontakt tar utgangspunkt i, Hva dette hvelvet viser og Slett dette hvelvet" src="1-vaults.settings.index.webp"}

## Gi det nytt navn eller endre fargen

::::steps
:::step title="Endre detaljene"
Under **Hva dette hvelvet heter** endrer du **Navn**, **Beskrivelse** eller **Farge**.
:::

:::step title="Lagre"
Velg **Lagre endringer** under det panelet.
:::
::::

Monica sier **Hvelvet er lagret.** Det nye navnet og den nye fargen vises med en gang i hvelvvelgeren og på **Hvelvene dine**. Ingenting inni hvelvet endres.

## Velg hva en ny kontakt starter fra

En mal bestemmer hvilke faner, seksjoner og felt siden til en kontakt rommer. Hvert hvelv har én standardmal for nye kontakter, og **Legg til noen** bruker den med mindre du velger en annen i skjemaet. @doc(concepts.model) forklarer maler.

::::steps
:::step title="Velg malen"
Under **Hva en ny kontakt tar utgangspunkt i** åpner du **Standardmal**. Listen grupperer de publiserte versjonene av hver av kontaktmalene dine, og merker den nyeste **(nyeste)**.
:::

:::step title="Lagre"
Velg **Lagre endringer** under det panelet.
:::
::::

Monica sier **Malen er lagret.** Bare kontakter du legger til fra nå av, starter fra den: kontakter som allerede er i hvelvet, beholder malen de ble skrevet på. For å flytte en av dem til en annen versjon, se @doc(contacts.edit).

Bare publiserte versjoner vises i listen. Et utkast du fortsatt jobber med, tilbys ikke før du publiserer det.

Hvis du sletter en mal som et hvelv bruker som standard, blir hvelvet stående uten. Skjemaet for en ny kontakt sier da **Dette hvelvet har ingen mal nye kontakter kan ta utgangspunkt i.** til du velger en annen standard her.

## Velg hvilke seksjoner hvelvet viser

Sidefeltet i et hvelv har tre seksjoner under **Oversikt**, **Påminnelser** og **Hvelvinnstillinger**:

| Seksjon | Hva den rommer |
| --- | --- |
| **Personer** | Kontaktene i hvelvet, postene du selv har funnet på, og gruppene |
| **Ting** | Eiendelene i hvelvet. Den vises først når kontoen din har en eiendelstype |
| **Kunnskap** | Notatene og listene i hvelvet |

Hvis du aldri bruker en av dem i dette hvelvet, kan du skjule den.

::::steps
:::step title="Slå bryterne"
Under **Hva dette hvelvet viser** slår du av hver seksjon du ikke bruker. Ordet ved siden av hver bryter sier **Vist** eller **Skjult**.
:::

:::step title="Lagre"
Velg **Lagre endringer** under det panelet.
:::
::::

Monica sier **Hvelvet er lagret.** De skjulte seksjonene forsvinner fra sidefeltet i dette hvelvet, og en skjult **Personer**-seksjon forsvinner også fra søket: personene i dette hvelvet finnes ikke fra søket i det, heller ikke når du søker i alle hvelv. Sidefeltene i de andre hvelvene dine påvirkes ikke.

Å skjule en seksjon sletter ingenting, og er aldri en måte å holde noe privat på:

- En kontakt, en eiendel eller et notat åpnes fortsatt fra en lenke, en påminnelse eller et bokmerke.
- API-et og assistentene du kobler til, leser og endrer fortsatt alt i seksjonen.
- Å slå bryteren på igjen og lagre henter seksjonen tilbake som den var.

## Neste steg

- @doc(vaults.delete, "Slett et hvelv") du ikke trenger lenger.
- @doc(contacts.add, "Legg til en person") med den nye standarden.

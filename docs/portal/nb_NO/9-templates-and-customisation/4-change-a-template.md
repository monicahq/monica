---
id: templates.change
title: Endre en mal
description: Legg til, flytt, gi nytt navn til eller fjern sider, seksjoner og felt i et utkast, og publiser resultatet som en ny versjon.
slug: endre-en-mal
section: maler-og-tilpasning
last_updated: 2026-11-25
---

# Endre en mal

Legg til, flytt, gi nytt navn til eller fjern sidene, seksjonene og feltene i en mal, og publiser så resultatet som en ny versjon. Kontakter som allerede ligger på malen, beholder det de viser til du flytter dem, slik @doc(templates.versions) forklarer.

Åpne innstillingene dine, velg **Maler**, og så **Åpen** på malen, eller **Fortsett med utkastet** hvis et utkast allerede er i gang.

## Start et utkast

En publisert versjon kan ikke endres. Byggeren sier **Denne versjonen er publisert, så den kan ikke endres**, og kontrollene er utilgjengelige.

::screenshot{label="Byggeren for Enkel kontakt, publisert som v1, med beskjeden om at den ikke kan endres og knappen Opprett en ny versjon" src="1-settings.templateBuilder.index.webp"}

Velg **Opprett en ny versjon**. Monica sier **Et utkast er påbegynt** og kopierer den publiserte versjonen inn i det. Den publiserte versjonen er uendret, og alle kontakter på den fungerer som før. En mal har høyst ett utkast: hvis det finnes ett, åpner **Fortsett med utkastet** det.

For å forkaste et utkast velger du **Slett utkastet**, og så **Slett den**. Det som var publisert, er uendret.

## Sider

En side er en fane på kontaktens side.

- **Legg til en side** og gi den et navn på ett eller to ord, for eksempel `Jobb`.
- I **Denne siden** velger du **Gi nytt navn**, **Endre rekkefølge** for å flytte faner til venstre og høyre, eller **Fjern**.

En side kan bare fjernes når den ikke inneholder noen seksjon, og en mal beholder alltid minst én side.

## Seksjoner

- **Legg til en seksjon i Generelt**, med navnet på fanen du er på, legger til en seksjon. Velg merket, gi den et navn, og velg **Legg den til**.
- **Gi nytt navn** endrer overskriften på denne malen.
- **Flytt til** legger den på en annen side.
- Dra den i håndtaket for å endre plassen på siden.
- **Fjern** tar den av denne malen. Selve seksjonen er urørt, og alle andre maler som har den, er uendret.

En seksjon kan brukes av mer enn én mal. Når du endrer et felt i en delt eller publisert seksjon, gir Monica seksjonen en ny versjon, og de andre malene blir akkurat som de er.

## Felt

- **Legg til et felt** åpner en side som spør **Hva heter det?** og **Og hva slags ting er det?** Skriv en **Etikett**, velg en type, og velg **Legg til feltet**. En type som tilbyr valg, spør også hvilken verdiliste valgene kommer fra, slik @doc(customise.value-lists) forklarer.
- Velg et felt for å åpne innstillingene: **Etikett**, **Hjelpetekst** og **Plassholder**, og om det er **Påkrevd**, **Følsomt** eller **Framhevet**. Velg **Lagre feltet**.
- Dra et felt i håndtaket for å flytte det innenfor seksjonen.
- For å slette et felt åpner du det og velger **Slett feltet**, og bekrefter. Det fjernes bare fra utkastet. Den publiserte versjonen beholder det.

Typen til et felt er fast når det er lagt til. For å endre den fjerner du feltet og legger til det du vil ha.

### Felt i en gjentatt blokk

En **Gjentakelse** rommer felt som spørres om igjen for hver oppføring, som personen og rollen til hver av et kjæledyrs omsorgspersoner. Åpne gjentakelsen og velg **Legg til et felt inni**. En gjentakelse kan ikke ligge inni en annen gjentakelse.

### Følsomme og framhevede felt

- **Følsomt** skjuler verdien på skjermen til du viser den, og utelater den fra en delingslenke med mindre du tar med følsomme felt. Det er ikke en lås: alle som er logget inn på kontoen din, kan vise den.
- **Framhevet** viser verdien øverst på kontaktens side, i tillegg til i seksjonen.

Monica bruker også noen felt til å oppdage duplikater, for eksempel e-post- og telefonfeltene i **Enkel kontakt**. Denne innstillingen kan ikke endres fra byggeren i dag.

## Publiser utkastet

Velg **Publiser denne versjonen**. Monica sier at versjonen er publisert, og den kan ikke endres fra da av.

:::note
Når en mal har flere sider, må hver side inneholde minst én seksjon før du publiserer. Fjern en tom side, eller legg til en seksjon på den, først.
:::

Publiseringen endrer ingen kontakt. For å flytte kontakter til den nye versjonen, se @doc(templates.apply-new-version). For at nye kontakter skal starte fra den, velger du den som standardmal i @doc(vaults.settings, "hvelvinnstillingene").

## Hva en mal beskriver

Når du oppretter en mal, sier **Hva den beskriver** om den er for kontakter eller for én slags post du har laget, for eksempel **Dyr**. Det avgjør hvor malen tilbys: en mal for kontakter vises bare når noen legger til en kontakt, og en mal for dyr bare når noen legger til et dyr.

Dette valget kan ikke endres senere, fordi hver post som er laget med malen, da ville vise felt ment for noe annet. Hvis du valgte feil, oppretter du en annen mal og sletter denne mens ingenting bruker den.

## Gi en mal nytt navn eller slett den

På malen velger du **Endre** for å endre **Navn** og **Beskrivelse**. Sluggen, det korte navnet i adressen, endres aldri, så gamle lenker fortsetter å virke.

For å slette en mal velger du **Slett malen** på samme skjerm, og bekrefter. Monica avviser det så lenge en kontakt fortsatt bruker en av versjonene, og sier **Malen viser fortsatt poster og blir**. Flytt de kontaktene til en annen mal først, én etter én slik @doc(contacts.change-template) forklarer, eller alle på en gang fra statistikken i listen, slik @doc(templates.change-many) forklarer. Sluggen til en slettet mal forblir tatt, så en gammel lenke aldri kan nå noe annet.

Den siste malen din for kontakter kan ikke slettes, fordi et nytt hvelv starter din egen kontakt fra den. Skjermen sier det i stedet for knappen. Når du sletter en mal et hvelv starter nye poster fra, flyttes hvelvet til **Enkel kontakt**, eller til den neste malen Monica leverte når Enkel kontakt er borte, og så til en av dine egne.

Skjermene nevner å slå av en mal i stedet for å slette den. Det finnes ingen kontroll for det på nettet ennå.

## Maler som følger med

Malene Monica leverer, som **Enkel kontakt**, **Enkelt dyr** og **Dyr**, står under **Følger med Monica**. De fungerer som de er, og listen foreslår å kopiere en før du endrer den. Følg @doc(templates.build-your-own) for å lage en egen kopi.

## Neste steg

- @doc(templates.apply-new-version, "Flytt kontakter til den nye versjonen").
- @doc(templates.import-export, "Del malen som en fil").

---
id: templates.change-many
title: Se hvordan postene dine bruker maler, og endre mange samtidig
description: Tell personene, dyrene eller andre poster i et hvelv etter mal og versjon, se hvilke felt som er fylt ut, og flytt mange poster til en annen mal i én omgang.
slug: statistikk-og-malendringer
section: maler-og-tilpasning
last_updated: 2026-11-25
---

# Se hvordan postene dine bruker maler, og endre mange samtidig

Hver person, hvert dyr og hver annen post i et hvelv følger en mal, og en bestemt versjon av den. Over tid ender et hvelv opp med poster spredt over flere maler og flere versjoner. Siden **Statistikk** viser deg den fordelingen med et blikk, forteller hvilke felt folk faktisk fyller ut, og lar deg flytte mange poster til en annen mal i én avgjørelse.

Hvis du ikke har møtt maler ennå, forklarer @doc(templates.introduction) hva de er, og @doc(templates.versions) forklarer hvorfor en post blir på versjonen den ble laget med.

## Åpne statistikken

Hver liste over poster har en knapp **Statistikk** ved siden av knappen for å legge til: **Legg til noen** på listen over personer, **Legg til dyr** på listen over dyr, og tilsvarende for alle slags poster du har opprettet. På en smal skjerm flytter knappen seg inn i menyen øverst i listen.

Siden teller alle poster av den typen i hvelvet du er i. Et søk, et filter eller en side du valgte på listen, endrer ikke tallene. Linjen under tittelen, for eksempel **Familiehvelvet · Ikke-arkiverte dyr**, minner deg om hva som telles.

## Hva siden viser

### Oversikt

Tallene øverst:

- **Antall poster**, for eksempel **Dyr 18**. Arkiverte poster er ikke med.
- **Maler i bruk**: hvor mange maler minst én av postene følger.
- **På eldre versjoner**: hvor mange poster som følger en annen versjon av malen sin enn den den publiserer nå. Dette tallet skjules når det er null.
- **Arkivert**, for eksempel **Arkiverte dyr 2**. Arkiverte poster telles her og ingen andre steder.

For personer vises også et tall for **Ufullstendige kontakter**. Ufullstendige kontakter teller med i totalen, vises for seg, og utelates fra feltutfyllingen, siden de ikke er utfylt ennå.

### Maler

Én rad per mal av den typen:

- navnet på malen, merket **Standard** når nye poster av den typen starter fra den i dette hvelvet, og **Inaktiv** når den er slått av, men fortsatt følges av noen poster;
- hvor mange poster som følger den, og andelen av totalen, for eksempel **14 dyr · 78 %**;
- versjonene postene er på, for eksempel **v3 · 11 poster** og **v2 · 3 poster**.

Velg en versjon for å åpne listen filtrert på den malen og den versjonen. Velg **Vis 14 dyr** for å åpne listen filtrert på malen alene. Listen viser filtrene øverst, for eksempel **Mal: Kjæledyr** og **Versjon: v2**. Fjern ett ved å velge det, eller velg **Fjern filtre**.

En mal ingen følger, har fortsatt sin rad, med **0**, så du ser at den er tilgjengelig.

### Feltutfylling

Velg en mal, og eventuelt en av versjonene dens. Monica lister alle feltene i den malen, gruppert etter seksjon, med hvor mange poster som fyller dem ut, for eksempel **Mikrochipnummer: 5 av 11 · 45 %**.

- Det andre tallet teller postene som får tilbud om feltet. Et felt som ble lagt til i versjon 3, tilbys bare postene på versjon 3, og Monica sier **Tilgjengelig fra v3** under det.
- En post teller én gang per felt, selv om den har flere verdier i det.
- En verdi som er lagt til side av en tidligere malendring, teller ikke.
- Velg **Lavest utfylling først** for å se feltene folk forsømmer øverst, eller **Rekkefølge i skjemaet** for å lese dem slik skjemaet viser dem.

Når ingen følger malen du valgte, sier Monica **Ingen poster bruker denne malen ennå.**

## Flytt mange poster til en annen mal

Å endre malen til én person er forklart i @doc(contacts.change-template). Når mange poster trenger den samme endringen, gjør du det fra statistikken i stedet.

::::steps
:::step title="Velg malen du vil forlate"
På raden i **Maler** for malen postene dine forlater, for eksempel **Hest**, åpner du menyen og velger **Bytt mal…**. Menyen tilbyr det bare når raden har poster og en annen mal kan ta imot dem.
:::

:::step title="Kontroller hvilke poster som flyttes"
Monica viser utvalget, for eksempel **Hest · 4 dyr · Familiehvelvet**. Den tar alle poster av den malen i dette hvelvet som ikke er arkivert. For å ta bare postene på én versjon velger du den versjonen over tallet. Velg **Vis disse 4 dyrene** for å se dem i listen.
:::

:::step title="Velg hvor de skal"
Under **Flytt til** velger du malen postene skal følge. Alle andre maler som er slått på og har en publisert versjon, tilbys. Postene går til versjonen den publiserer nå. Velg deretter **Forhåndsvis endringer**.
:::

:::step title="Les forhåndsvisningen"
Monica regner ut hva flyttingen ville gjort, uten å endre noe ennå, som beskrevet nedenfor. Velg **Tilbake** for å endre valget ditt.
:::

:::step title="Bekreft"
Velg **Flytt 4 dyr**. Tallet er antallet poster forhåndsvisningen sier kan flyttes.
:::
::::

Monica viser deretter resultatet. Et stort utvalg tar et øyeblikk: siden viser hvor langt den har kommet og oppdaterer seg selv. Du kan forlate den og komme tilbake.

### Oppdater poster til den nyeste versjonen av malen deres

Når noen poster av en mal er på en eldre versjon, tilbyr raden **Oppdater til v3…**, som navngir versjonen malen publiserer nå. Det er de samme tre trinnene, med målet allerede satt og bare postene på eldre versjoner tatt med. Selv et hvelv med bare én mal kan bruke det.

### Hva forhåndsvisningen forteller deg

Forhåndsvisningen navngir flyttingen, for eksempel **Hest → Kjæledyr v3**, sier hvor mange poster som kan flyttes, og teller:

- **Poster klare til å flyttes**;
- **Poster uten feltverdier lagt til side eller gjenopprettet**: siden deres endrer rett og slett form;
- **Poster med feltverdier lagt til side**: noen av verdiene deres har ikke noe tilsvarende felt i den nye malen;
- **Poster med gjenopprettede feltverdier**: verdier som en tidligere endring la til side, kommer tilbake, fordi den nye malen igjen har et felt for dem;
- **Påminnelser satt på pause** og **Påminnelser gjenopptatt**.

Velg **Detaljer per felt** for å se hvert felt som berøres og hvor mange poster det gjelder, for eksempel **Stallnavn · 2 dyr**.

**Lagt til side** betyr at Monica beholder verdien, men ikke viser den lenger, fordi siden ikke spør etter den lenger. Ingenting slettes. En verdi som er lagt til side, kommer tilbake av seg selv så snart posten følger en mal med et tilsvarende felt igjen. For en person kan du lese disse verdiene under **Ubrukte svar**, som @doc(contacts.change-template) forklarer.

Hvis en annen malendring allerede flytter noen av postene, lister forhåndsvisningen dem og sier hvor mange som gjenstår i dette utvalget. Disse postene utelates.

### Hva som skjer under flyttingen

Hver post flyttes nøyaktig som en enkelt kontakt: Monica tar først vare på dens nåværende tilstand i versjonshistorikken, flytter deretter hver verdi til det tilsvarende feltet, legger til side det som ikke har noen plass, og setter påminnelsene på det den la til side, på pause. Du kan tilbakestille hver post fra versjonshistorikken.

En post som endret seg etter forhåndsvisningen, for eksempel fordi noen flyttet den for hånd, hoppes over i stedet for å flyttes til noe ingen har forhåndsvist. Det samme gjelder en post som er arkivert eller slettet i mellomtiden. De andre flyttes likevel.

### Resultatet

Resultatet sier hvor mange poster som ble flyttet, hoppet over eller mislyktes, for eksempel **3 dyr flyttet · 1 hoppet over**, og gir årsaken for hver post som ikke ble flyttet, for eksempel **Dette dyrets mal ble endret etter forhåndsvisningen.** Statistikken teller bare postene som faktisk ble flyttet.

Velg **Vis berørte dyr** for å åpne listen med bare postene denne endringen flyttet, eller **Tilbake til statistikk**. Filteret vises over listen, og du kan fjerne det som alle andre.

## Hva du ikke kan gjøre

- Flytte poster fra ett hvelv til et annet, eller gjøre en person om til et dyr. En malendring lar posten bli der den er og være av den typen den er.
- Velge poster én og én. Et utvalg er en mal, eller én versjon av den, i ett hvelv. En type post kan romme tusenvis av poster, og å velge blant dem er det den filtrerte listen er til for.
- Flytte poster til en eldre versjon av en annen mal. Et utvalg går alltid til versjonen malen publiserer nå.

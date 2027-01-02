---
id: tasks.overview
title: Hold oversikt over det du må gjøre
description: Ta vare på oppgaver ved siden av personene og tingene de handler om, gjennom en assistent eller API-et, og la en påminnelse opprette dem for deg.
slug: oppgaver
section: hvelv
last_updated: 2027-01-01
---

# Hold oversikt over det du må gjøre

En oppgave er én ting du har tenkt å gjøre: bestille bord til Monicas bursdag, sende Ross boken hans tilbake, ringe dyrlegen om Marcel. Den ligger i et hvelv, ved siden av personene og tingene den handler om.

:::note
Oppgaver har ingen skjerm ennå. Du oppretter og fullfører dem gjennom en assistent som er koblet til Monica, eller gjennom [API-et](/docs/api). Siden **Hvelv** teller oppgavene som gjenstår i hvert hvelv, og påminnelsene om en oppgave vises sammen med de andre påminnelsene dine.
:::

## Hva en oppgave rommer

- **En tittel**, og en lengre beskrivelse hvis du vil.
- **En dag** den bør være gjort innen, eller ingen. Den har ikke noe klokkeslett.
- **Hva den handler om**: personer, profiler, grupper, aktiviteter, eiendeler, notater eller lister i samme hvelv. Én oppgave kan handle om flere av dem.
- **Hvem som gjør den.** Det er deg, med mindre du ber om en oppgave som ikke er tildelt noen.
- **Andre oppgaver.** En oppgave kan komme før en annen, eller bare ha en relasjon til den. Monica sier fra når en oppgave venter på en annen, og lar deg fortsatt fullføre den.

## Spør en assistent

Når en assistent er koblet til, slik @doc(integrations.overview) viser, sier du hva du vil med helt vanlige ord:

- «Legg til en oppgave om å bestille bord til Monicas bursdag innen fredag, om Monica.»
- «Hva må jeg gjøre denne uken i hvelvet Venner?»
- «Jeg har bestilt bordet. Merk det som gjort.»

## Fullfør, avbryt eller slett

**Fullfør** en oppgave når den er gjort. **Avbryt** den når du har gitt den opp og vil beholde et spor av den. Begge kan åpnes på nytt.

:::warning
En slettet oppgave havner ikke i papirkurven. Den er borte for godt, sammen med påminnelsene sine. Det den handlet om, blir værende.
:::

## Bli minnet om en oppgave

En oppgave kan ha så mange påminnelser du vil, hver på sin egen dag. De når deg på de vanlige kanalene dine, slik @doc(reminders.how-they-work) forklarer. Å fullføre eller avbryte oppgaven gjør dem stille. Å åpne den på nytt henter tilbake datoene som ennå ikke har kommet.

## La en påminnelse opprette oppgaven

Noen påminnelser ber deg gjøre noe hver gang de kommer. Si at Chandlers husleie forfaller den første i hver måned: be en assistent få påminnelsen til å opprette en oppgave, så finner du en ny hver måned, oppkalt etter påminnelsen, med frist den dagen og knyttet til Chandler.

Bare datoene som ennå ikke har kommet, oppretter en oppgave, og aldri to for samme dag. Å endre eller slette påminnelsen lar oppgavene som allerede er opprettet, stå som de er.

Påminnelsens dato og oppgaven den opprettet, lukkes hver for seg. Å fullføre oppgaven svarer ikke på datoen, og @doc(reminders.answer, "å svare på datoen") fullfører ikke oppgaven.

En påminnelse som leser et felt merket som følsomt, oppretter oppgaver som sier like mye som feltet gjør. En assistent ser dem aldri, og et skript ser dem bare med en API-nøkkel som har lov til å lese følsomme felt.

## Oppgaver i en eksport

Når du eksporterer kontoen din, følger oppgavene med: tilstanden deres, historikken, hva de handler om, rekkefølgen og påminnelsene. Å importere filen henter dem tilbake, med noen få unntak som importen lister opp for deg:

- Koblingene til eiendeler, notater og lister utelates, fordi en eksport ikke tar med disse ennå.
- Andre som en oppgave var tildelt, utelates. Det som var tildelt deg, er fortsatt ditt.
- En påminnelse satt til én enkelt dag som allerede har passert, utelates.

## Neste steg

- @doc(integrations.overview, "Koble til en assistent eller et skript").
- @doc(reminders.create) om en person.

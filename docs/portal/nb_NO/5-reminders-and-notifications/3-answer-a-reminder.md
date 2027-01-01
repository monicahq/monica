---
id: reminders.answer
title: Svar på en påminnelse
description: Si til Monica om du husket eller glemte det når dagen for en påminnelse kommer, og finn det som er forfalt eller kommer.
slug: svar-pa-en-paminnelse
section: paminnelser-og-varsler
last_updated: 2027-01-01
---

# Svar på en påminnelse

Når dagen for en påminnelse kommer, forteller du Monica om du gjorde det påminnelsen handlet om. Svaret ditt lukker den datoen, stopper alt som fortsatt venter på å bli sendt for den, og beholdes slik at du over tid kan se hvem du holder kontakten med.

## Hvor påminnelser venter

Hver dato en påminnelse faller på, venter på svaret ditt på tre steder:

- **På kontaktens side.** Panelet **Påminnelser** på fanen **Oversikt** lister datoene deres, under **Alle**, **Forfalt**, **I dag** og **Kommende**.
- **På kontaktens påminnelsesside.** Velg **Alle Chandlers påminnelser** nederst i det panelet. Den legger til en **Historikk** over datoene som allerede er besvart, og viser hvor mange av dem du husket og glemte de siste 12 månedene.
- **I hvelvet.** I hvelvets sidefelt velger du **Påminnelser**. **På vei** lister alle datoer som ennå ikke har kommet i hvelvet, med de forfalte først. Under **Gruppert etter** velger du **Når den sendes** eller **Kontakt**.

::screenshot{label="Hvelvets skjerm Påminnelser på fanen På vei, med én forfalt påminnelse om Chandler Bing som viser Jeg husket det og Jeg glemte det, deretter de kommende påminnelsene" src="1-reminders.index.webp"}

Hvelvets **Påminnelser** har også to andre faner. **Sendt** lister påminnelsene som allerede er levert, og på hvilken kanal. **Historikk** lister svarene du har gitt.

## Spør en assistent hva som kommer

En assistent som er koblet til Monica, kan svare på det samme spørsmålet som hvelvets oversikt i én omgang: «Hva må jeg huske i dag og denne uken i hvelvet Venner?» Den lister hva som er forfalt, hva som faller i dag og hva som kommer de neste sju dagene, for hver kontakt og gruppe i hvelvet. Be om en lengre periode, opptil et år, så ser den lenger fram.

For å spørre bare om fødselsdager sier du det: «Hvem har fødselsdag i dag, og hvem har snart?» Assistenten finner da også fødselsdagene ingen har bedt om påminnelse for, og forteller hvilken alder hver person fyller når fødselsåret er kjent. En fødselsdag skrevet i et felt merket som følsomt, forblir skjult for en assistent.

Les @doc(integrations.overview) for å koble til en assistent. Et skript kan spørre om det samme gjennom [API-et](/docs/api).

## Svar på en dato

På datoen velger du ett av de to svarene:

- **Jeg husket det**, hvis du gjorde det påminnelsen handlet om. Du kan velge det fra selve dagen.
- **Jeg glemte det**, hvis dagen gikk forbi. Du kan velge det fra dagen etter.

Monica sier **Lagret som husket.** eller **Lagret som glemt.**, og flytter datoen til historikken.

Et svar er endelig. Når du har svart på en dato, kan du ikke endre svaret, og ingenting som ennå venter på å bli sendt for den datoen, går ut. Selve påminnelsen fortsetter: en årlig fødselsdag kommer tilbake neste år, med en ny dato å svare på.

En dato du lar stå ubesvart, blir stående under **Forfalt**. Den hindrer ikke de neste datoene i å komme.

En påminnelse kan også opprette en oppgave hver gang den kommer, slik @doc(tasks.overview) forklarer. Datoen og oppgaven lukkes hver for seg: å svare på datoen fullfører ikke oppgaven, og å fullføre oppgaven svarer ikke på datoen.

## Når en påminnelse stopper

En påminnelse kan stoppe av seg selv, og siden den forklarer da hvorfor:

- **Ingenting sendes mens posten er slettet.** Kontakten den handler om, ble slettet.
- **Denne påminnelsen har ingen dato å følge.** Den leste en dato fra et felt, og datoen ble tømt. Skriv datoen på nytt på kontakten, med **Minn meg på denne datoen** avkrysset, for å bygge en ny påminnelse.
- **Denne påminnelsen har ikke noe felt å lese.** Feltet den leste, ble tatt bort fra kontaktens mal. Sett feltet tilbake, så starter påminnelsen igjen av seg selv.
- **Ingenting sendes mens oppgaven er lukket.** Åpne oppgaven på nytt, så kommer datoene som ennå ikke har kommet, tilbake.

## Neste steg

- Les @doc(reminders.how-they-work) for å vite nøyaktig når en påminnelse når deg.
- @doc(reminders.create, "Opprett en ny påminnelse").

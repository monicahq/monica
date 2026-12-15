---
id: reminders.how-they-work
title: Hvordan påminnelser når deg
description: Lær når en påminnelse sendes, hvorfor den beholder sin egen tidssone, og hva som kan holde den tilbake.
slug: hvordan-paminnelser-nar-deg
section: paminnelser-og-varsler
last_updated: 2026-09-29
---

# Hvordan påminnelser når deg

Nøyaktig når du får beskjed, på hvilken kanal, og hva som kan holde en påminnelse tilbake.

## En påminnelse og datoene den har

En påminnelse er en regel: «Chandlers fødselsdag, hvert år 8. april, klokken 9:00 New York-tid». Hver dag regelen faller på, er en egen dato, som du svarer på hver for seg. En påminnelse som gjentas, har mange datoer, og en påminnelse som skjer én gang, har én enkelt dato.

Monica beholder ikke alle framtidige datoer samtidig. Hver natt planlegger den datoene som faller i månedene framover, 90 dager som standard, og legger til flere etter hvert som tiden går. Derfor viser hvelvets **Påminnelser** de neste månedene i stedet for de neste ti årene.

Når du endrer planen til en påminnelse, avbryter Monica datoene den hadde planlagt, og planlegger nye ut fra den nye regelen. Datoer du allerede har svart på, blir som de var.

## På dagen

En dato forfaller på sin lokale tid, i påminnelsens egen tidssone. Med noen minutters mellomrom sender Monica alt som har forfalt, én gang på hver kanal du har slått på. En påminnelse for 9:00 kommer derfor klokken 9:00, eller noen minutter etter.

Ingenting sendes i forkant av dagen. Monica varsler deg aldri en uke før en fødselsdag: hvis du vil ha tid til å kjøpe en gave, legger du til en andre påminnelse en uke tidligere.

## Hvorfor en påminnelse beholder sin egen tidssone

Hver påminnelse settes i tidssonen du valgte da du la den til, og beholder den. Hvis du flytter fra New York til London, kommer Chandlers fødselsdagspåminnelse fortsatt klokken 9:00 New York-tid, som er 14:00 i London. Monica gjør dette slik at en dato knyttet til et sted aldri forskyver seg fordi du reiste eller endret en innstilling. Rediger påminnelsen for å gi den en annen sone.

## Når en kanal svikter

Hvis en kanal ikke tar imot et varsel, prøver Monica på nytt, opptil tre forsøk til sammen som standard. Hvis ingenting kommer gjennom på den kanalen flere ganger på rad, fem som standard, slår Monica kanalen av og sender deg en e-post med emnet **Telegram er slått av**, eller navnet på den kanalen som sviktet, og sier hva som kom tilbake. Ingenting går tapt: rett opp innstillingene, slå kanalen på igjen, så formidler den varsler igjen. @doc(notifications.channels) viser hvor.

Tallene på denne siden er standardverdier. Den som drifter Monica du bruker, kan endre dem.

## Stille timer og en daglig oppsummering

Monica kan holde varsler tilbake i stille timer, for eksempel om natten, og sende dem når timene er over. Den kan også samle en dags varsler i én oppsummering, sendt på timen du velger, i stedet for én melding hver.

Begge settes i dag gjennom [API-et](/docs/api). Ingen skjerm i appen endrer dem ennå.

## Hva som stopper en påminnelse

- **Du svarer på datoen.** Alt som fortsatt venter på å bli sendt for den datoen, fjernes. @doc(reminders.answer) forklarer svar.
- **Du sletter påminnelsen.** Ingenting mer sendes.
- **Kontakten er slettet.** Påminnelsene deres stopper med dem.
- **Datoen den leste, forsvinner.** En fødselsdagspåminnelse stopper når fødselsdagen tømmes, og en ny kan bygges når du skriver datoen på nytt. Den stopper også når feltet forlater kontaktens mal, og starter igjen av seg selv når feltet kommer tilbake.
- **Ingen kanal er slått på.** Monica fortsetter å registrere påminnelsene dine, og du ser dem bare når du åpner appen.

## Neste steg

- @doc(notifications.channels, "Velg hvordan du får varsler").
- @doc(reminders.create, "Opprett en påminnelse").

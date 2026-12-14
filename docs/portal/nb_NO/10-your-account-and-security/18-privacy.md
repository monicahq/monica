---
id: concepts.privacy
title: Hva Monica oppbevarer og hvem som kan se det
description: Se hva Monica lagrer om deg og kontaktene dine, hva administratorer kan og ikke kan se, og hva som forlater kontoen din.
slug: personvern
section: kontoen-din-og-sikkerhet
last_updated: 2026-11-27
---

# Hva Monica oppbevarer og hvem som kan se det

Hva som er lagret om deg og menneskene du registrerer, og hvem som kan nå det.

## Kontoen din er bare din

En konto rommer én person. Ingen andre logger inn på den, og ingen blir med i hvelvene dine. Menneskene du skriver om, får aldri beskjed, og har ingen tilgang til det du skrev. @doc(concepts.model) forklarer tanken.

## Hva administratoren av din Monica ser

Hver instans av Monica, monicahq.com inkludert, har administratorer som passer på den: kontoene, lagringen og innstillingene. Skjermene deres viser hva en konto er, aldri hva som ligger inne i hvelvene dens:

- **De ser:** navnet og e-postadressen din, når kontoen ble opprettet og sist logget inn på, hvordan du logger inn og om tofaktorautentisering er på, hvor mange hvelv og kontakter du har, og hvor mye lagring du bruker.
- **De ser aldri gjennom skjermene sine:** kontaktene dine, det du skrev om dem, påminnelsene dine eller filene dine.

En assistent som er koblet til kontoen din, kan også sende administratorene en rapport om et verktøy som ikke virket. Den blir bedt om å utelate detaljene fra hvelvene dine, men hva den skriver, er opp til assistenten. Se @doc(security.assistants).

Det en administrator gjør med en konto, for eksempel å slå den av, registreres under navnet deres. En administrator kan også slette en konto og alt i den, vanligvis fordi eieren ba support om det. Registreringen av det beholder kontonummeret og ingenting annet om deg.

## Hva som forlater kontoen din, og bare når du velger det

- **En delingslenke** viser én kontakt, med det du valgte, til den som har den. @doc(sharing.what-a-link-shows) viser nøyaktig hva.
- **En vCard-fil** inneholder én kontakt, inkludert felt merket som følsomme. Se @doc(export.vcard).
- **En API-nøkkel eller en tilkoblet assistent** handler som deg, med din tilgang. Se @doc(integrations.overview).

## Felt merket som følsomme

Et felt merket som følsomt i en mal er skjult på skjermen til du avslører det. Det utelates fra delingslenker med mindre du tar det med, utelates fra telefonens adressebok med mindre nøkkelen tillater det, og utelates fra kolonnene i listen over personer. Det er ikke en lås: alle som er logget inn på kontoen din, kan avsløre det.

## Hvordan hemmeligheter oppbevares

- **Passordet ditt** lagres uleselig, så det ikke kan leses tilbake, selv av en administrator.
- **Tofaktorparingen og gjenopprettingskodene dine** lagres kryptert.
- **Innloggingslenker, delingslenker og API-nøkler** lagres uleselige. Derfor viser Monica hver nøkkel og hver delingslenke bare én gang.

## Hva Monica registrerer om deg

@doc(account.logs, "Loggene") dine oppbevarer hver handling på kontoen din, med klokkeslett og internettadresse, og en kopi av hver e-post sendt til deg, uten lenkene. Du kan lese dem når som helst. De slettes sammen med kontoen din.

## Hvem som er ansvarlig

På monicahq.com driver vi tjenesten, og våre [vilkår](https://monicahq.com/terms) og vår [personvernerklæring](https://monicahq.com/privacy) gjelder. På en instans noen driver på sin egen server, har de dataene dine og bestemmer hvordan de oppbevares og sikkerhetskopieres.

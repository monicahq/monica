---
id: admin.overview
title: Hva administratorområdet er til for
description: Forstå hva en administrator kan gjøre i administratorområdet, hva hvert område inneholder, hva som er utenfor rekkevidde, og hvordan hver handling registreres.
slug: administratoromradet
section: kjor-din-egen-instans
last_updated: 2026-12-20
---

# Hva administratorområdet er til for

Administratorområdet er stedet der du passer på instansen som helhet: kontoene på den, det folk sender inn, innstillingene og loggen over avgjørelser. Denne siden forklarer hva hvert område gjør, og hva en administrator aldri kan gjøre.

*For administratorer av en instans.*

## Instansen, ikke hvelvene

Alle på Monica har en egen konto, og det de oppbevarer i den, er deres alene. En administrator har én ekstra rolle ved siden av sin egen konto: å styre instansen. Det er den eneste utvidede rollen Monica har.

Du kommer inn med knappen **Administratorområdet** i toppfeltet, og tilbake til din egen konto med **Forlat administratorområdet**. Mens du er inne, minner et banner deg på det: «Du ser på instansen, ikke på din egen konto. Alt du endrer her, gjelder for hver konto på instansen.»

For å komme inn første gang, se @doc(admin.first-administrator).

## Områdene

Administratorområdet åpner på **Oversikt**. Den teller hva instansen inneholder siden den ble installert (kontoer, personer, hvelv, kontakter, lagring og sendte e-poster), hvor mange innsendinger til markedsplassen som venter på en avgjørelse, hvor mange som nylig logget inn eller registrerte seg, og hva som skjedde med e-postene instansen sendte: levert, avvist, merket som søppelpost eller fortsatt på vei. **Tell på nytt** oppdaterer tallene.

De andre områdene er gruppert etter hva du gjør der.

**Å behandle** inneholder det som venter på en avgjørelse:

- **Gjennomgang av markedsplass**: malene folk sendte inn til @doc(marketplace.overview, "markedsplassen"), som du godkjenner eller avviser. Se @doc(admin.moderation).
- **Agentrapporter**: problemer KI-agenter møtte mens de arbeidet i noens konto, hver med det som ble bedt om og rettingen agenten foreslår.
- **Venteliste**: adressene besøkende har lagt igjen for å vente på en konto mens registreringen er stengt. Når du slipper en inn, får personen en e-post med en lenke for å opprette kontoen sin.

**Personer** inneholder hvem som er på instansen:

- **Kontoer**: slå opp en konto, endre grensene for den, deaktiver den eller slett den. Se @doc(admin.accounts).
- **Administratorer**: alle som kan nå administratorområdet, og stedet der du gir eller trekker tilbake den tilgangen.

**Instans** inneholder hvordan instansen kjører:

- **Instansinnstillinger**: det som styrer instansen, endret uten å røre serveren. Se @doc(admin.configuration).
- **Søkemotor**: hvilken søkemotor instansen bruker, om den svarer, og hva hver indeks inneholder.
- **Betaling**: om instansen kan ta imot en betaling via Stripe, og hva fakturering har gitt inn. En selvhostet instans tar ikke imot betaling, så skjermbildet har ingenting å vise der.
- **Funksjonsflagg**: funksjoner som fortsatt er under bygging, slått på for alle kontoer eller for én. Se @doc(admin.flags).
- **Administratorlogg**: oversikten over alt som er gjort i administratorområdet.

@doc(admin.other-areas) tar for seg områdene som ikke har noen egen side.

## Områder som bare vises når de er slått på

To områder er borte til funksjonen bak dem er på. Begge er av som standard.

- **Supporthenvendelser** vises under **Å behandle** når folk kan skrive til administratorene fra Monica. Du leser hver henvendelse der og svarer på den. Den slås på med `MONICA_SUPPORT_ENABLED`.
- **Tilbakemeldinger på endringslogg** vises når instansen viser Nyheter. Det inneholder kommentarene og stemmene folk la igjen der. Det slås på med `MONICA_CHANGELOG_ENABLED`, eller fra **Instansinnstillinger**.

Mens en av dem er av, svarer skjermbildene deres «Ikke funnet», selv til en administrator. @doc(hosting.configuration) lister begge innstillingene.

## Hva en administrator aldri kan gjøre

Monica lover folk at det de registrerer om livene sine, forblir deres. Administratorområdet er bygget rundt det løftet.

- Lese hva som ligger inne i et hvelv. Du ser hva en konto er: hvem som er på den, hvordan de logger inn, hvor mange hvelv og kontakter den har, hvor mye lagring den bruker. Du ser aldri en kontakt, et notat, et felt eller en fil som er oppbevart i et hvelv, og ingen skjerm lenker til en. Det som når deg, er det en person valgte å sende: teksten og filene i en supporthenvendelse, og en agentrapport, som agenten formulerer uten navn eller detaljer fra hvelvet.
- Logge inn som en annen. Administratorområdet har ingen måte å opptre som en annen person eller åpne kontoen deres på.
- Gi deg selv tilgang, eller ta den fra deg selv. Tilgang kommer fra en annen administrator eller fra kommandolinjen, og bare en annen administrator kan trekke den tilbake.
- Deaktivere eller slette din egen konto herfra. Det hindrer en administrator i å låse seg selv ute ved et uhell.
- Endre oversikten. Ingenting i administratorloggen kan redigeres eller fjernes.

@doc(concepts.privacy) forklarer den samme grensen sett fra de som bruker instansen din.

## Hvem som kan nå det

Bare en administrator som kan logge inn. For alle andre svarer hver adresse i administratorområdet «Ikke funnet», som om den ikke fantes: en besøkende, en person med en vanlig konto, og en administrator hvis konto er deaktivert.

Noen endringer ber deg først bekrefte at det er deg, med passordet ditt, en passnøkkel eller en lenke sendt på e-post, fordi de påvirker hver konto: å endre en instansinnstilling, å slå et flagg av eller på for alle kontoer, og å bygge en søkeindeks på nytt.

## Administratorloggen

Hver handling i administratorområdet skrives i **Administratorlogg**, de nyeste først, med hvem som gjorde den og når. Oppføringene er gruppert etter dag. Du kan begrense oversikten til én administrator, og siden til en konto har en knapp, **Se loggen for denne kontoen**, som begrenser den til den kontoen.

Loggen registrerer:

- godkjenning eller avvisning av en innsending til markedsplassen;
- deaktivering, ny aktivering eller sletting av en konto, og endring av lagringsgrensen eller livstidstilgangen for den;
- tildeling eller tilbaketrekking av administratortilgang, også fra kommandolinjen;
- endring av en instansinnstilling eller tilbakestilling av den, og registrering av Telegram-boten;
- å slå et flagg av eller på, for én konto eller for alle kontoer;
- oppstart av ombyggingen av en søkeindeks, og ny lesing av Stripe-katalogen;
- svar på en supporthenvendelse, endring av statusen, eller et notat på den;
- gjennomgang, skjuling eller besvarelse av en kommentar på Nyheter;
- endring av statusen til en agentrapport, eller et notat på den.

Når en konto slettes, beholder loggen kontonummeret og ingenting annet om hvem den tilhørte.

:::note
Oppføringene skrives i bakgrunnen, av køarbeideren. Hvis en ny handling ikke dukker opp i loggen, sjekk at arbeideren kjører.
:::

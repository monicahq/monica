---
id: admin.overview
title: Hvad administratorområdet er til
description: Forstå, hvad en administrator kan gøre i administratorområdet, hvad hvert område rummer, hvad der forbliver uden for rækkevidde, og hvordan hver handling registreres.
slug: administratoromradet
section: kor-din-egen-instans
last_updated: 2026-12-20
---

# Hvad administratorområdet er til

Administratorområdet er stedet, hvor du passer instansen som helhed: kontiene på den, det folk indsender, dens indstillinger og dens optegnelse over beslutninger. Denne side forklarer, hvad hvert område gør, og hvad en administrator aldrig kan.

*Til administratorer af en instans.*

## Instansen, ikke boksene

Alle på Monica har en konto for sig selv, og det, de gemmer i den, er alene deres. En administrator har én ekstra beføjelse oven på sin egen konto: at styre instansen. Det er den eneste forhøjede beføjelse, Monica har.

Du kommer ind med knappen **Administratorområdet** i den øverste bjælke og vender tilbage til din egen konto med **Forlad administratorområdet**. Mens du er indenfor, minder et banner dig om det: »Du kigger på instansen, ikke på din egen konto. Alt, hvad du ændrer her, gælder for hver konto på instansen.«

Den første gang du skal ind, kan du se @doc(admin.first-administrator).

## Områderne

Administratorområdet åbner på **Overblik**. Det tæller, hvad instansen rummer, siden den blev installeret (konti, personer, bokse, kontakter, lagerplads og sendte e-mails), hvor mange indsendelser til markedspladsen der venter på en beslutning, hvor mange der er logget ind eller har tilmeldt sig for nylig, og hvad der blev af de e-mails, instansen sendte: leveret, afvist, markeret som spam eller stadig på vej. **Tæl igen** opdaterer tallene.

De øvrige områder er grupperet efter det, du gør dér.

**At håndtere** rummer det, der venter på en beslutning:

- **Gennemgang af markedsplads**: de skabeloner, folk har indsendt til @doc(marketplace.overview, "markedspladsen"), som du godkender eller afviser. Se @doc(admin.moderation).
- **Agentrapporter**: problemer, som AI-agenter er stødt på, mens de arbejdede i nogens konto, hver med det, der blev spurgt om, og den løsning, agenten foreslår.
- **Venteliste**: de adresser, besøgende har efterladt for at vente på en konto, mens registreringen er lukket. Når du optager en, får personen en e-mail med et link til at oprette sin konto.

**Personer** rummer, hvem der er på instansen:

- **Konti**: slå en konto op, ændr dens grænser, deaktivér den eller slet den. Se @doc(admin.accounts).
- **Administratorer**: alle, der kan nå administratorområdet, og stedet, hvor du giver eller trækker den adgang tilbage.

**Instans** rummer, hvordan instansen kører:

- **Instansindstillinger**: det, der styrer instansen, ændret uden at røre serveren. Se @doc(admin.configuration).
- **Søgemaskine**: hvilken søgemaskine instansen bruger, om den svarer, og hvad hvert indeks rummer.
- **Betaling**: om instansen kan tage imod en betaling gennem Stripe, og hvad betalingen har indbragt. En selvhostet instans tager ikke imod betaling, så skærmen har intet at vise dér.
- **Funktionsflag**: funktioner, der stadig er under udvikling, slået til for hver konto eller for én. Se @doc(admin.flags).
- **Administratorlog**: optegnelsen over alt, der er gjort i administratorområdet.

@doc(admin.other-areas) dækker de områder, der ikke har en side for sig.

## Områder, der kun vises, når de er slået til

To områder er fraværende, indtil den funktion, der ligger bag, er slået til. Begge er slået fra som standard.

- **Supportanmodninger** vises under **At håndtere**, når folk må skrive til administratorerne inde fra Monica. Du læser hver anmodning dér og svarer på den. Den slås til med `MONICA_SUPPORT_ENABLED`.
- **Feedback på ændringslog** vises, når instansen viser Nyheder. Det rummer de kommentarer og stemmer, folk har efterladt dér. Det slås til med `MONICA_CHANGELOG_ENABLED` eller fra **Instansindstillinger**.

Mens et af dem er slået fra, svarer dets skærme »ikke fundet«, også til en administrator. @doc(hosting.configuration) opregner begge indstillinger.

## Hvad en administrator aldrig kan

Monica lover folk, at det, de registrerer om deres liv, forbliver deres. Administratorområdet er bygget op omkring det løfte.

- Læse, hvad der er inde i en boks. Du ser, hvad en konto er: hvem der er på den, hvordan de logger ind, hvor mange bokse og kontakter den rummer, hvor meget lagerplads den bruger. Du ser aldrig en kontakt, en note, et felt eller en fil i en boks, og ingen skærm linker til en. Det, der når dig, er det, en person valgte at sende: teksten og filerne i en supportanmodning og en agentrapport, som agenten formulerer uden navne eller detaljer fra boksen.
- Logge ind som en anden. Administratorområdet har ingen måde at handle som en anden person eller åbne deres konto.
- Give dig selv adgang eller tage den fra dig selv. Adgang kommer fra en anden administrator eller fra kommandolinjen, og kun en anden administrator kan trække den tilbage.
- Deaktivere eller slette din egen konto herfra. Det forhindrer en administrator i ved et uheld at låse sig selv ude.
- Ændre optegnelsen. Intet i administratorloggen kan redigeres eller fjernes.

@doc(concepts.privacy) forklarer den samme grænse set fra de personer, der bruger din instans.

## Hvem der kan nå det

Kun en administrator, der kan logge ind. For alle andre svarer hver adresse i administratorområdet »ikke fundet«, som om den ikke fandtes: en besøgende, en person med en almindelig konto og en administrator, hvis konto blev deaktiveret.

Nogle ændringer beder dig først bekræfte, at det er dig, med din adgangskode, en adgangsnøgle eller et link sendt på e-mail, fordi de når hver konto: at ændre en instansindstilling, at slå et flag til eller fra for hver konto og at genopbygge et søgeindeks.

## Administratorloggen

Hver handling i administratorområdet skrives i **Administratorlog**, nyeste først, med hvem der gjorde den, og hvornår. Posterne er grupperet efter dag. Du kan indsnævre optegnelsen til én administrator, og en kontos side har en knap, **Se loggen for denne konto**, der indsnævrer den til den konto.

Loggen registrerer:

- godkendelse eller afvisning af en indsendelse til markedspladsen;
- deaktivering, genaktivering eller sletning af en konto og ændring af dens lagergrænse eller livstidsadgang;
- tildeling eller tilbagetrækning af administratoradgang, også fra kommandolinjen;
- ændring af en instansindstilling eller gendannelse af den og registrering af Telegram-botten;
- at slå et flag til eller fra, for én konto eller for hver konto;
- start på genopbygningen af et søgeindeks og ny indlæsning af Stripe-kataloget;
- svar på en supportanmodning, ændring af dens status eller en note til den;
- gennemgang, skjulning eller besvarelse af en kommentar i Nyheder;
- ændring af status på en agentrapport eller en note til den.

Når en konto slettes, beholder loggen dens kontonummer og intet andet om, hvis den var.

:::note
Poster skrives i baggrunden af kø-workeren. Hvis en ny handling ikke vises i loggen, skal du kontrollere, at workeren kører.
:::

---
id: reference.limits
title: Grenser og standardverdier
description: Slå opp alle tall Monica arbeider med, for eksempel passordlengde, levetid på lenker og lagring, og hvem som kan endre hvert av dem.
slug: grenser
section: referanse
last_updated: 2026-12-20
---

# Grenser og standardverdier

Alle tall Monica arbeider med. **Hvem kan endre det** sier om det er det samme overalt, eller satt av den som driver din Monica, enten på administratorens konfigurasjonsskjerm eller i konfigurasjonen av instansen. Når en skjerm eller en e-post oppgir et tall, er det tallet som gjelder for deg.

## Innlogging

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Passord | Minst 12 tegn, med store og små bokstaver, et tall og et symbol, og ikke et som er kjent fra en datalekkasje. Minst 8 tegn på en instans som ikke kjører i produksjon | Fast |
| Husk meg | 400 dager | Administrator |
| Innloggingslenke | Virker én gang, i 5 minutter | Administrator, som også kan slå lenker av |
| Lenke for å velge et nytt passord | Virker i 60 minutter, én ny lenke i minuttet | Fast |
| Lenke for å bekrefte e-postadressen din | Virker i 60 minutter | Fast |
| Feil passord før en pause | 5 for samme adresse fra samme sted | Fast |
| Forespørsler om en lenke, et nytt passord, en bekreftelse eller en tofaktorkode | 6 i minuttet | Fast |
| Gjenopprettingskoder | 8 koder på 10 tegn, hver én gang | Fast |
| Bekrefte at det er deg, før en følsom endring | Varer i 3 timer | Konfigurasjon av instansen |

## Gratisplanen på monicahq.com

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Hvelv | 1 | Administrator |
| Kontakter, på tvers av alle hvelv | 30, uten ufullstendige kontakter og kontakten som står for deg | Administrator |
| Lagring | 100 MB | Administrator |
| Lagring med full tilgang | 10 GB | Administrator |

En instans noen driver på sin egen server, har ingen av disse grensene.

## Filer og bilder

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Én fil | Opptil 10 MB | Administrator |
| Et bilde av en person, eller av deg selv | JPEG, PNG eller WebP, opptil 5 MB | Fast |
| Et bilde lagt til i et bildefelt | Beholdes slik det ble lastet opp. Det kan skaleres ned til en bestemt størrelse og lagres som WebP | Konfigurasjon av instansen |
| En fil løsrevet fra posten sin | Beholdes i 30 dager før den fjernes | Administrator |

## Påminnelser og varsler

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Datoer planlagt i forveien | 90 dager | Administrator |
| Sjekk av hva som forfaller | Hvert 5. minutt | Fast |
| Forsøk på å levere et varsel | 3 | Administrator |
| Feil før en kanal slås av | 5 på rad | Administrator |
| Kode for å bevise et telefonnummer | 6 sifre, varer i 10 minutter, 5 forsøk, 3 utsendinger | Konfigurasjon av instansen |
| Varsler oppbevart i appen | 12 måneder | Administrator |
| Avstanden mellom gjentakelser av en påminnelse | Opptil 99 uker, måneder eller år | Fast |

## Deling

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Når en delingslenke slutter å virke | Om 7 dager, om 30 dager, om 3 måneder, eller aldri | Fast |
| Besøk på en delingslenke | Oppbevares for alltid | Konfigurasjon av instansen |

## Skript, telefoner og assistenter

| Hva | Standard | Hvem kan endre det |
| --- | --- | --- |
| Forespørsler til API-et og telefonsynkronisering | 60 i minuttet per person, delt | Fast |
| Forespørsler fra KI-assistenter | 60 i minuttet for hver API-nøkkel eller tilkoblede assistent på monicahq.com, ingen på en instans som noen andre driver | Konfigurasjon av instansen |
| Elementer per side i API-et | 25, og høyst 100 | Administrator |
| API-nøkler | Utløper aldri | Fast |

## Språk

Monica finnes på 33 språk. Se @doc(account.preferences).

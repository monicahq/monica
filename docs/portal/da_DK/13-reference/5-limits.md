---
id: reference.limits
title: Grænser og standardværdier
description: Slå hvert tal op, Monica arbejder med, for eksempel adgangskodens længde, linkenes levetid og lager, og hvem der kan ændre hver af dem.
slug: graenser
section: reference
last_updated: 2026-12-20
---

# Grænser og standardværdier

Hvert tal, Monica arbejder med. **Hvem kan ændre den** siger, om den er den samme overalt, eller om den er angivet af den, der driver din Monica, enten på administratorens konfigurationsskærm eller i instansens konfiguration. Når en skærm eller en e-mail oplyser et tal, er det tal det, der gælder for dig.

## Login

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| Adgangskode | Mindst 12 tegn, med store og små bogstaver, et tal og et symbol, og ikke en, der kendes fra et datalæk. Mindst 8 tegn på en instans, der ikke kører i produktion | Fast |
| Husk mig | 400 dage | Administrator |
| Login-link | Virker én gang, i 5 minutter | Administrator, som også kan slå links fra |
| Link til at vælge en ny adgangskode | Virker i 60 minutter, ét nyt link i minuttet | Fast |
| Link til at bekræfte din e-mailadresse | Virker i 60 minutter | Fast |
| Forkerte adgangskoder før en pause | 5 for den samme adresse fra det samme sted | Fast |
| Anmodninger om et link, en ny adgangskode, en bekræftelse eller en tofaktorkode | 6 i minuttet | Fast |
| Gendannelseskoder | 8 koder på 10 tegn, hver én gang | Fast |
| Bekræftelse af, at det er dig, før en følsom ændring | Gælder i 3 timer | Instansens konfiguration |

## Den gratis plan på monicahq.com

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| Bokse | 1 | Administrator |
| Kontakter, på tværs af alle bokse | 30, uden ufuldstændige kontakter og den kontakt, der står for dig | Administrator |
| Lager | 100 MB | Administrator |
| Lager med fuld adgang | 10 GB | Administrator |

En instans, nogen driver på sin egen server, har ingen af disse grænser.

## Filer og fotos

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| Én fil | Op til 10 MB | Administrator |
| Et foto af en person eller af dig selv | JPEG, PNG eller WebP, op til 5 MB | Fast |
| Et foto føjet til et billedfelt | Gemmes, som det blev uploadet. Det kan skaleres ned til en bestemt størrelse og gemmes som WebP | Instansens konfiguration |
| En fil, der er løsnet fra sin post | Gemmes i 30 dage, før den fjernes | Administrator |

## Påmindelser og notifikationer

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| Datoer planlagt forud | 90 dage | Administrator |
| Kontrol af, hvad der forfalder | Hvert 5. minut | Fast |
| Forsøg på at levere en notifikation | 3 | Administrator |
| Fejl, før en kanal slås fra | 5 i træk | Administrator |
| Kode til at bevise et telefonnummer | 6 cifre, gælder i 10 minutter, 5 forsøg, 3 afsendelser | Instansens konfiguration |
| Notifikationer gemt i appen | 12 måneder | Administrator |
| Mellemrummet i en gentagen påmindelse | Op til 99 uger, måneder eller år | Fast |

## Deling

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| Hvornår et delingslink holder op med at virke | Om 7 dage, om 30 dage, om 3 måneder eller aldrig | Fast |
| Besøg på et delingslink | Gemmes for altid | Instansens konfiguration |

## Scripts, telefoner og assistenter

| Hvad | Standard | Hvem kan ændre den |
| --- | --- | --- |
| API- og telefonsynkroniseringsanmodninger | 60 i minuttet pr. person, delt | Fast |
| Anmodninger fra AI-assistenter | 60 i minuttet for hver API-nøgle eller forbundet assistent på monicahq.com, ingen på en instans, nogen andre driver | Instansens konfiguration |
| Poster pr. side i API’en | 25, og højst 100 | Administrator |
| API-nøgler | Udløber aldrig | Fast |

## Sprog

Monica findes på 33 sprog. Se @doc(account.preferences).

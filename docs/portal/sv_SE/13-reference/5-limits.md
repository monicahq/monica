---
id: reference.limits
title: Gränser och standardvärden
description: Slå upp varje tal som Monica arbetar med, till exempel lösenordets längd, länkarnas livslängd och lagring, och vem som kan ändra vart och ett.
slug: granser-och-standardvarden
section: referens
last_updated: 2026-12-20
---

# Gränser och standardvärden

Varje tal som Monica arbetar med. **Vem som kan ändra det** säger om det är detsamma överallt, eller anges av den som driver din Monica, antingen på administratörens konfigurationsskärm eller i instansens konfiguration. När en skärm eller ett e-postmeddelande anger ett tal är det talet det som gäller för dig.

## Inloggning

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| Lösenord | Minst 12 tecken, med stora och små bokstäver, en siffra och en symbol, och inte ett som är känt från ett dataläckage. Minst 8 tecken på en instans som inte körs i produktion | Fast |
| Kom ihåg mig | 400 dagar | Administratör |
| Inloggningslänk | Fungerar en gång, i 5 minuter | Administratör, som också kan stänga av länkar |
| Länk för att välja ett nytt lösenord | Fungerar i 60 minuter, en ny länk per minut | Fast |
| Länk för att bekräfta din e-postadress | Fungerar i 60 minuter | Fast |
| Felaktiga lösenord före en paus | 5 för samma adress från samma plats | Fast |
| Förfrågningar om en länk, ett nytt lösenord, en bekräftelse eller en tvåfaktorskod | 6 per minut | Fast |
| Återställningskoder | 8 koder på 10 tecken, var och en en gång | Fast |
| Bekräfta att det är du, före en känslig ändring | Gäller i 3 timmar | Instansens konfiguration |

## Gratisplanen på monicahq.com

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| Valv | 1 | Administratör |
| Kontakter, i alla valv sammanlagt | 30, utan att räkna ofullständiga kontakter och kontakten som står för dig | Administratör |
| Lagring | 100 MB | Administratör |
| Lagring med full åtkomst | 10 GB | Administratör |

En instans som någon driver på sin egen server har inga av de här gränserna.

## Filer och foton

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| En fil | Upp till 10 MB | Administratör |
| Ett foto av en person, eller ditt eget | JPEG, PNG eller WebP, upp till 5 MB | Fast |
| Ett foto som läggs till i ett bildfält | Sparas som det laddades upp. Det kan skalas ned till en angiven storlek och sparas som WebP | Instansens konfiguration |
| En fil som kopplats loss från sin post | Sparas i 30 dagar innan den tas bort | Administratör |

## Påminnelser och aviseringar

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| Datum som planeras i förväg | 90 dagar | Administratör |
| Kontroll av vad som förfaller | Var 5:e minut | Fast |
| Försök att leverera en avisering | 3 | Administratör |
| Misslyckanden innan en kanal stängs av | 5 i rad | Administratör |
| Kod för att bevisa ett telefonnummer | 6 siffror, gäller i 10 minuter, 5 försök, 3 sändningar | Instansens konfiguration |
| Aviseringar som sparas i appen | 12 månader | Administratör |
| Mellanrummet för en återkommande påminnelse | Upp till 99 veckor, månader eller år | Fast |

## Delning

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| När en delningslänk slutar fungera | Om 7 dagar, om 30 dagar, om 3 månader eller aldrig | Fast |
| Besök på en delningslänk | Sparas för alltid | Instansens konfiguration |

## Skript, mobiler och assistenter

| Vad | Standard | Vem som kan ändra det |
| --- | --- | --- |
| API- och mobilsynkroniseringsförfrågningar | 60 per minut och person, delat | Fast |
| Förfrågningar från AI-assistenter | 60 per minut för varje API-nyckel eller ansluten assistent på monicahq.com, inga på en instans som någon annan driver | Instansens konfiguration |
| Poster per sida i API:et | 25, och högst 100 | Administratör |
| API-nycklar | Går aldrig ut | Fast |

## Språk

Monica finns på 33 språk. Se @doc(account.preferences).

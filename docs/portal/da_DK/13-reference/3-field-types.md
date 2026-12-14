---
id: reference.field-types
title: Felttyper
description: Se alle slags felter, en skabelon kan rumme, fra kort tekst til e-mails og telefonnumre, og hvad hver af dem gemmer.
slug: felttyper
section: reference
last_updated: 2026-12-05
---

# Felttyper

Alle slags felter, du kan føje til en skabelon, under det navn, byggeren viser. @doc(templates.change) forklarer, hvordan du tilføjer et.

## Felter, der rummer et svar

| Type | Hvad den rummer | Noter |
| --- | --- | --- |
| **Kort tekst** | Én linje tekst, op til en længde, du angiver | |
| **Lang tekst** | Flere linjer, til alt, der kræver et afsnit | |
| **Tal** | Et tal, med eget minimum, maksimum og eget antal decimaler | |
| **Varighed** | Et tidsrum, skrevet i minutter og vist i uger, dage, timer og minutter | Fra ét minut til ét år. Noget, der vender tilbage, for eksempel et besøg hver tredje måned, er en påmindelse |
| **Ja eller nej** | Ét afkrydsningsfelt | |
| **Webadresse** | En webadresse | Kontrolleres, før den gemmes |
| **E-mail** | En e-mailadresse og hvad den bruges til, for eksempel **Hjem** eller **Arbejde** | Kontrolleres, før den gemmes. Kan identificere nogen, for at finde dubletter |
| **Telefon** | Et telefonnummer, gemt som skrevet, og hvad det bruges til | Kan identificere nogen, for at finde dubletter |
| **Adresse** | Gade, by, postnummer og land i én blok og hvad den bruges til | |
| **Rullemenu** | Én mulighed fra en værdiliste, i en lukket menu | Kræver en værdiliste |
| **Radioknapper** | Én mulighed fra en værdiliste, alle synlige på én gang | Kræver en værdiliste. Bedst under fem muligheder |
| **Flere valg** | Flere muligheder fra den samme værdiliste | Kræver en værdiliste |
| **Dato** | En præcis dag | Kan styre en påmindelse |
| **Tilbagevendende dato** | En dag, der vender tilbage hvert år, for eksempel en fødselsdag | Året kan være ukendt. Kan styre en påmindelse |
| **Postrelation** | En henvisning til en anden post, for eksempel et kæledyrs omsorgsperson | Du vælger, hvilken slags post den må pege på |
| **Fil** | Enhver upload, begrænset til de filtyper, du accepterer | Tæller med i lageret |
| **Billede** | En upload, der vises som et billede på posten. Det gemmes, som det blev uploadet, medmindre den, der driver din Monica, har angivet en størrelse: et JPEG-, PNG- eller WebP-foto, der er større end den, skaleres så ned til den og gemmes som WebP, uden sine EXIF-data | Tæller med i lageret |
| **Profilfoto** | Det ene foto, der vises øverst på posten | Tæller med i lageret |

## Felter, der grupperer eller former siden

| Type | Hvad den gør |
| --- | --- |
| **Gentagelse** | En gruppe felter, der udfyldes igen og igen, for eksempel flere e-mails eller flere omsorgspersoner. En gentagelse kan ikke ligge inde i en anden gentagelse |
| **Overskrift** | En titel inde i et afsnit |
| **Skillelinje** | En streg mellem to grupper felter |
| **Hjælpetekst** | En note til den, der udfylder afsnittet |

## Valg, alle felter har

- **Påkrævet**: afsnittet kan ikke gemmes uden det.
- **Følsomt**: skjult på skærmen, indtil det vises, og udeladt fra delingslinks, medmindre det tages med. Se @doc(concepts.privacy).
- **Fremhævet**: vises i postens overskrift, ud over i sit afsnit.
- **Hjælpetekst** og **Pladsholder**: vejledning, der vises for den, der udfylder det.

Et felts type er fast, når det er tilføjet. For at ændre den, fjern feltet og tilføj et andet.

## Ikke tilgængelige endnu

Byggeren viser også typer markeret **Senere**, som endnu ikke kan vælges: **Frie etiketter**, **Præciseret relation**, **Penge**, **Fulde navn**, **Bedømmelse**, **Formateret tekst**, **Farve**, **Geografisk placering** og **Beregnet værdi**.

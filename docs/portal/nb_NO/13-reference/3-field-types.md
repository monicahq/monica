---
id: reference.field-types
title: Felttyper
description: Se alle slags felt en mal kan inneholde, fra kort tekst til e-poster og telefonnumre, og hva hver av dem lagrer.
slug: felttyper
section: referanse
last_updated: 2026-12-05
---

# Felttyper

Alle slags felt du kan legge til i en mal, med navnet byggeren viser. @doc(templates.change) forklarer hvordan du legger til ett.

## Felt som rommer et svar

| Type | Hva det rommer | Merknader |
| --- | --- | --- |
| **Kort tekst** | Én tekstlinje, opptil en lengde du bestemmer | |
| **Lang tekst** | Flere linjer, til alt som trenger et avsnitt | |
| **Tall** | Et tall, med eget minimum, maksimum og eget antall desimaler | |
| **Varighet** | Et tidsrom, skrevet i minutter og vist i uker, dager, timer og minutter | Fra ett minutt til ett år. Noe som kommer tilbake, for eksempel et besøk hver tredje måned, er en påminnelse |
| **Ja eller nei** | Én avkrysningsboks | |
| **Nettadresse** | En nettadresse | Kontrolleres før den lagres |
| **E-post** | En e-postadresse, og hva den er til, for eksempel **Hjem** eller **Jobb** | Kontrolleres før den lagres. Kan identifisere noen, for å oppdage duplikater |
| **Telefon** | Et telefonnummer, lagret slik det er skrevet, og hva det er til | Kan identifisere noen, for å oppdage duplikater |
| **Adresse** | Gate, by, postnummer og land i én blokk, og hva den er til | |
| **Nedtrekksmeny** | Ett valg fra en verdiliste, i en lukket meny | Trenger en verdiliste |
| **Radioknapper** | Ett valg fra en verdiliste, alle synlige samtidig | Trenger en verdiliste. Best under fem valg |
| **Flervalg** | Flere valg fra den samme verdilisten | Trenger en verdiliste |
| **Dato** | En nøyaktig dag | Kan styre en påminnelse |
| **Tilbakevendende dato** | En dag som kommer tilbake hvert år, for eksempel en fødselsdag | Året kan være ukjent. Kan styre en påminnelse |
| **Postrelasjon** | En peker til en annen post, for eksempel den som passer et kjæledyr | Du velger hva slags post den kan peke på |
| **Fil** | Enhver opplasting, begrenset til filtypene du godtar | Teller mot lagringen |
| **Bilde** | En opplasting som vises som et bilde på posten. Den beholdes slik den ble lastet opp, med mindre den som driver din Monica har satt en størrelse: et JPEG-, PNG- eller WebP-bilde som er større enn det, skaleres da ned til den og lagres som WebP, uten EXIF-dataene | Teller mot lagringen |
| **Profilbilde** | Det ene bildet som vises øverst på posten | Teller mot lagringen |

## Felt som grupperer eller setter opp

| Type | Hva det gjør |
| --- | --- |
| **Gjentakelse** | En gruppe felt som fylles ut om og om igjen, for eksempel flere e-poster eller flere som passer dyret. En gjentakelse kan ikke ligge inne i en annen gjentakelse |
| **Overskrift** | En tittel inne i en seksjon |
| **Skillelinje** | En linje mellom to grupper felt |
| **Hjelpetekst** | En merknad til den som fyller ut seksjonen |

## Valg alle felt har

- **Påkrevd**: seksjonen kan ikke lagres uten det.
- **Følsomt**: skjult på skjermen til det avsløres, og utelatt fra delingslenker med mindre det tas med. Se @doc(concepts.privacy).
- **Framhevet**: vises i toppen av posten, i tillegg til i seksjonen sin.
- **Hjelpetekst** og **Plassholder**: veiledning til den som fyller det ut.

Typen til et felt er fast når det er lagt til. For å endre den fjerner du feltet og legger til et annet.

## Ikke tilgjengelig ennå

Byggeren lister også typer merket **Senere**, som ikke kan velges ennå: **Frie etiketter**, **Presisert relasjon**, **Penger**, **Fullt navn**, **Vurdering**, **Formatert tekst**, **Farge**, **Geografisk plassering** og **Beregnet verdi**.

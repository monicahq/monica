---
id: contacts.edit
title: Endre det du vet om noen
description: Rediger én seksjon av en kontakts side om gangen, legg til et ekstra telefonnummer eller rett et navn, og lær hvordan fanene er ordnet.
slug: endre-det-du-vet
section: personer
last_updated: 2026-11-25
---

# Endre det du vet om noen

Fyll ut en seksjon på siden til en kontakt, legg til et ekstra telefonnummer, eller rett et navn.

La oss si at Chandler Bing har fått en ny jobbtelefon, og du vil ha den ved siden av mobilnummeret hans. Du åpner siden hans, redigerer én seksjon og lagrer den.

## Hvordan siden til en kontakt er ordnet

Siden til en kontakt er delt inn i faner, vist under navnet:

- **Oversikt** er alltid først. Den viser tidslinjen, den nærmeste familien og påminnelsene.
- Fanene i midten kommer fra malen til kontakten. Med **Enkel kontakt**, malen Monica starter deg med, er de **Generelt**, **Måter å få tak i hverandre på** og **Opplysninger**.
- **Relasjoner** er alltid sist. Den viser hvordan kontakten er knyttet til andre personer.

Hver malfane inneholder seksjoner, som **Kontaktopplysninger** eller **Adresser**, og hver seksjon inneholder felt. Tallet ved siden av en fane teller oppføringene som er skrevet der. @doc(concepts.model) forklarer maler, og hvorfor to kontakter kan vise ulike faner.

## Rediger en seksjon

Du redigerer én seksjon om gangen. Lagring skriver bare den seksjonen, så resten av siden forblir nøyaktig som den var.

::::steps
:::step title="Åpne fanen"
Velg **Måter å få tak i hverandre på** på Chandlers side.
:::

:::step title="Rediger seksjonen"
Velg **Endre** i **Kontaktopplysninger**. Seksjonen går over i redigeringsmodus og viser **Redigerer** i hjørnet.
:::

:::step title="Legg til det andre telefonnummeret"
Under **Telefoner**, velg **Legg til en til**. Velg **Jobb** i listen ved siden av den nye linjen, og skriv deretter nummeret.

::screenshot{label="Chandler Bings seksjon Kontaktopplysninger i redigeringsmodus, med e-postadressen og mobilnummeret hans, en knapp Legg til en til under hver, og Lagre denne seksjonen" src="1-contacts.sections.edit.webp"}
:::

:::step title="Lagre seksjonen"
Velg **Lagre denne seksjonen**.
:::
::::

Monica sier **Lagret.**, og **Kontaktopplysninger** viser nå begge numrene. For å forlate redigeringsmodus uten å lagre, velg **Avbryt**.

## Lister med verdier

Noen felt rommer flere verdier, som **E-poster** og **Telefoner**. Hver verdi har sin egen linje, og de fleste har en etikett som sier hva den er til for, som **Hjem**, **Jobb** eller **Mobil**.

- Velg **Legg til en til** for å legge til en tom linje.
- Velg **Fjern** på en linje for å ta den bort. Monica sier **Denne forsvinner når du lagrer seksjonen.**, og **Behold den** henter linjen tilbake hvis du ombestemmer deg.

Et felt kan sette sine egne grenser, for eksempel et minste eller største antall linjer. Når du går over en grense, sier Monica fra og lagrer ingenting.

## Når en seksjon nekter å lagre

Monica beholder det du skrev, og navngir feltet som trenger oppmerksomhet:

- **… må fylles ut.** Malen markerer dette feltet som påkrevd. Fyll det ut, eller velg **Avbryt**.
- **En annen post i dette hvelvet har allerede denne ….** Feltet må være unikt i hvelvet, og en annen kontakt har allerede denne verdien. Kontroller om du redigerer riktig person, eller se etter et duplikat.

## Endre navnet

Navnet er ikke en del av noen seksjon, fordi hver kontakt har ett, uansett mal.

::::steps
:::step title="Åpne Rediger kontakt"
Velg **Rediger kontakt** på siden til kontakten.
:::

:::step title="Rett navnet"
Under **Endre navnet**, rett hvilken som helst del av det: **Fornavn**, **Etternavn**, **Kallenavn** og resten. **Leses som** bestemmer om fornavnet eller etternavnet kommer først.

::screenshot{label="Panelet Endre navnet i Rediger kontakt for Chandler Bing, med fornavn, etternavn og kallenavn utfylt" src="2-contacts.edit.webp"}
:::

:::step title="Lagre navnet"
Velg **Lagre navnet**.
:::
::::

Monica sier **Lagret.**, og deretter **De heter Chandler Bing nå.**, med det nye navnet.

Adressen til en kontakts side bygges av navnet, så den endres sammen med navnet. Et bokmerke til den gamle adressen slutter å virke. Åpne kontakten fra **Personer** og lag et bokmerke til den nye adressen i stedet.

## Svar på spørsmål som ikke lenger stilles

En mal kan endres. Hvis et felt forsvinner fra versjonen av malen en kontakt bruker, blir ikke det du skrev i det slettet. Monica skjuler det, og beholder det.

For å se disse svarene, åpne menyen ved siden av **Rediger kontakt**, velg **Versjonshistorikk**, og deretter **Ubrukte svar**. Skjermen, **Svar på spørsmål som ikke lenger stilles**, lister hvert skjulte svar og når det sluttet å bli brukt. Sett feltet tilbake på malen, så kommer svarene tilbake på kontaktens side av seg selv. Å flytte noen til en annen mal legger svar til side på samme måte, slik @doc(contacts.change-template) forklarer.

## Når en ny versjon av malen er klar

Når malen en kontakt bruker, har en nyere versjon, viser siden deres **Versjon 2 av malen Enkel kontakt er klar**, med nummeret og navnet på din egen mal. Ingenting endres på siden før du velger **Bruk versjon 2**. Å ta den i bruk endrer hvilke seksjoner og felt kontakten viser, og alt som allerede er skrevet ned, blir stående.

## Gjør noen til en ufullstendig kontakt

En ufullstendig kontakt er for noen du bare trenger å kjenne gjennom en annen person, som partneren til en kollega eller barnet til en venn. For å gjøre en fullstendig kontakt ufullstendig:

1. Åpne siden deres og velg **Rediger kontakt**.
2. Over **Slett kontakt**, velg **Gjør til ufullstendig kontakt**.
3. Les hva som endres, og velg deretter **Gjør til ufullstendig kontakt** igjen.

Da vil personen:

- forlate listene **Alle** og **Favoritter**, og vises under **Ufullstendige kontakter**;
- ikke lenger telle med på gratisplanen på monicahq.com;
- forsvinne fra adressebøkene og fødselsdagskalenderen telefonene dine synkroniserer, til de er en fullstendig kontakt igjen;
- beholde alt som er skrevet om dem, inkludert relasjoner, aktiviteter og påminnelser, og fortsatt bli funnet av søk.

Når ingen er knyttet til dem, sier bekreftelsen at du bare finner dem under **Ufullstendige kontakter** eller gjennom søk.

Kontakten som står for deg, er alltid en fullstendig kontakt, så knappen forblir utilgjengelig på den. For å gjøre noen til en fullstendig kontakt igjen, bruk båndet øverst på siden deres. @doc(contacts.add) forklarer ufullstendige kontakter.

## Neste steg

- @doc(contacts.photo, "Legg til et bilde") til kontakten.
- @doc(contacts.list, "Finn personer i et hvelv") når listen din vokser.

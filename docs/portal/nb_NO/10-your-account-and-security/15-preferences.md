---
id: account.preferences
title: Velg språk, formater og tidssone
description: Angi språk, tids- og datoformater, tallskilletegn, tidssone og listen over hvelv Monica bruker for deg på alle enheter.
slug: innstillinger
section: kontoen-din-og-sikkerhet
last_updated: 2026-12-17
---

# Velg språk, formater og tidssone

Åpne innstillingene dine og velg **Innstillinger**. Hvert valg lagres så snart du velger det, og følger deg til alle enheter du logger inn fra.

::screenshot{label="Skjermen Innstillinger, med Språk, Tidsformat, Datoformat, Tallformat, Lenker og tidssonevelgeren" src="1-settings.preferences.index.webp"}

## Språk og formater

- **Språk** er språket Monica vises på. Monica finnes på 31 språk. Navnene på kontaktene dine sorteres også slik det språket sorterer dem.
- **Tidsformat** er **24-timers**, som i 14:00, eller **12-timers**, som i 2:00 PM.
- **Datoformat** bestemmer rekkefølgen på dag, måned og år. Listen viser hvert valg som en eksempeldato, for eksempel 21/09/2026. Det første følger den vanlige rekkefølgen i språket ditt.
- **Tallformat** bestemmer skilletegnene i et tall. Listen viser hvert valg som et eksempel, for eksempel 1,234.56. Det første følger språket ditt.
- **Lenker** bestemmer hva adressen til et hvelv eller en person skrives med: **Lesbare navn**, som `/vaults/personal/contacts/rachel-green`, eller **Identifikatorer**, en rekke bokstaver og sifre som aldri endres med et navn. Adresser du allerede har lagret, fortsetter å virke uansett.

Linjen nederst i delen viser klokkeslettet og datoen slik Monica vil skrive dem.

## Gravatar

Gravatar, på gravatar.com, er en gratis tjeneste der folk knytter et bilde til e-postadressen sin. Mange nettsteder bruker den til å vise et ansikt ved siden av et navn. Hvis Rachel Green har en Gravatar for `rachel@friends.example`, kan alle nettsteder som kjenner den adressen, vise bildet hennes.

Slå på **Bruk Gravatar for kontakter uten bilde** for å la Monica gjøre det samme. En person du ikke har gitt et bilde, vises da med bildet personen har valgt på Gravatar, i stedet for initialene sine, overalt der Monica viser personen: i lister, på siden til personen, i søk og på oversikten. Monica prøver e-postadressene i den rekkefølgen siden viser dem, og bruker den første som har et bilde. En person uten Gravatar beholder initialene sine.

Innstillingen er av til du slår den på. Et bilde du laster opp, kommer alltid først, så når du slår den på, erstatter det aldri et bilde du har valgt.

### Hva Gravatar får vite

Monica spør Gravatar på dine vegne, fra sin egen server, aldri fra nettleseren din. Gravatar mottar en forvrengt form av e-postadressen, som den ikke kan gjøre om til adressen igjen. Den mottar aldri selve adressen, navnet på personen, navnet ditt eller IP-adressen din, og den får aldri vite at forespørselen kom fra deg.

Monica beholder bildet den mottar i opptil en uke, så Gravatar blir sjelden spurt. Bildet blir bare vist: det lagres ikke som bildet til personen, og det er ikke med i en eksport eller i det telefonen din synkroniserer.

:::note
En e-postadresse som er merket som følsom, sendes aldri til Gravatar.
:::

## Tidssone

Søk etter byen du er i, eller landet, og velg den fra listen. Du kan også klikke på kartet, eller velge **Bruk enheten min** for å bruke tidssonen nettleseren melder.

Tidssonen din bestemmer hvordan datoer og klokkeslett skrives for deg. Den flytter ikke påminnelsene du allerede har laget: hver beholder tidssonen den ble laget med, slik @doc(reminders.how-they-work) forklarer.

## Listen over hvelv

Når du logger inn, viser Monica **Hvelvene dine**, med ett kort for hvert av hvelvene dine. Hvis du har alt i ett hvelv, har listen ett enkelt kort du åpner hver gang.

Under **Hvelv** slår du av **Vis listen over hvelv** for å hoppe over den. Når du logger inn, klikker på logoen og forlater innstillingene, kommer du da rett til standardhvelvet ditt. For å åpne et annet hvelv bruker du hvelvvelgeren øverst på skjermen, som også tilbyr **Nytt hvelv**.

Mens listen er av, kan ikke standardhvelvet ditt slettes, siden det er dit Monica tar deg. Knappen **Slett dette hvelvet** er nedtonet og sier hvorfor. For å slette det slår du først **Vis listen over hvelv** på igjen. De andre hvelvene dine kan fortsatt slettes. @doc(vaults.delete) forklarer hva som fjernes når du sletter et hvelv.

Hvis du ikke har noe hvelv i det hele tatt, viser Monica **Hvelvene dine** likevel, slik at du kan lage ditt første.

## Språket på innloggingsskjermen

Språket du velger på innloggingsskjermen, gjelder for den skjermen og resten av det besøket, selv foran det som er lagret her. For å endre det for godt, endrer du det her.

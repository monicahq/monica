---
id: security.suspicious-activity
title: En e-post sier at noen logget inn
description: Finn emnet på en sikkerhets-e-post fra Monica, lær hva den betyr, og se hva du bør gjøre hvis innloggingen ikke var deg.
slug: nar-noe-ser-galt-ut
section: kontoen-din-og-sikkerhet
last_updated: 2026-10-29
---

# En e-post sier at noen logget inn

Monica sender deg en e-post når noe skjer med veien inn til kontoen din. For det meste var det deg. Denne siden hjelper deg å se forskjell, og sier hva du gjør når det ikke var deg. Finn emnet på e-posten du fikk nedenfor.

## Mislykket innloggingsforsøk på Monica-kontoen din

Noen skrev adressen din og feil passord. Var det deg, kan du se bort fra den. Hvis ikke, kjenner noen adressen din og gjetter: @doc(security.password, "endre passordet ditt") til et du ikke bruker noe annet sted, og @doc(security.two-factor, "slå på tofaktorautentisering").

## Du logget inn på Monica uten passord

Noen brukte en innloggingslenke sendt til adressen din. Hvis det ikke var deg, kan den som gjorde det ha tilgang til postkassen din. Sikre først e-postkontoen din, og endre deretter Monica-passordet ditt.

## Du logget inn på Monica med en passnøkkel

En passnøkkel logget inn. Hvis det ikke var deg, fjern passnøklene du ikke kjenner igjen, slik @doc(security.passkeys) viser, og endre passordet ditt.

## Du logget inn på Monica med Google

Navnet på tjenesten varierer: GitHub, Google, Apple, Microsoft, Facebook eller en annen tjeneste din Monica tilbyr. Hvis det ikke var deg, sikre kontoen din hos den tjenesten, og koble den deretter fra Monica, slik @doc(signin.provider) viser.

## En innlogging fra et nytt sted på Monica-kontoen din

Kontoen din ble logget inn på fra en internettadresse Monica ikke hadde sett ved forrige innlogging. Monica sammenligner bare den adressen med den forrige: den vet ingenting om enheten eller landet. Reiser, en VPN, en ny telefon eller at internettleverandøren bytter adressen din, kan alle forårsake det, så det er ofte ingenting. Hvis du ikke kjenner igjen tidspunktet, endre passordet ditt.

## En passnøkkel ble lagt til på, eller fjernet fra, Monica-kontoen din

Hvis du ikke gjorde det, kan noen andre ha fått tilgang til kontoen din. Endre passordet ditt nå, og fjern alle passnøkler du ikke kjenner igjen.

## Et passord ble opprettet, endret eller fjernet

Emnene er **Et passord ble opprettet på Monica-kontoen din**, **Monica-passordet ditt ble endret** og **Monica-passordet ditt ble fjernet**. Hvis du ikke gjorde det, @doc(signin.forgot-password, "be om en lenke for å velge et nytt passord") med én gang, og sjekk passnøklene og de tilkoblede tjenestene dine.

## Google ble koblet fra Monica-kontoen din

En tjeneste logger deg ikke lenger inn. Ingenting annet er endret. Hvis du ikke gjorde det, koble den til igjen fra sikkerhetsinnstillingene dine.

## Sikre kontoen din

Hvis du tror noen andre har fått tilgang til kontoen din:

1. @doc(security.password, "Endre passordet ditt") til et du ikke bruker noe annet sted.
2. Under **Sikkerhet og tilgang** åpner du **Enheter** under **Hvor du er logget inn**, og fjerner enhver enhet du ikke kjenner igjen. Den blir bedt om å logge inn på nytt ved neste forespørsel. For å avslutte alle økter unntatt den du bruker, velger du **Logg ut alle andre steder** og skriver passordet ditt.
3. Fjern alle passnøkler, API-nøkler og tilkoblede assistenter du ikke kjenner igjen, på samme sted.
4. @doc(security.two-factor, "Slå på tofaktorautentisering").
5. Les @doc(account.logs, "aktivitetsloggen din") for å se hva som ble gjort.

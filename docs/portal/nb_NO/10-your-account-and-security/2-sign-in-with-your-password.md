---
id: signin.password
title: Logg inn med passordet ditt
description: Logg inn med e-postadressen og passordet ditt, velg om du vil bli værende innlogget, og forstå hva Monica sier når den avviser deg.
slug: logg-inn-med-passordet-ditt
section: kontoen-din-og-sikkerhet
last_updated: 2026-12-20
---

# Logg inn med passordet ditt

Logg inn med e-postadressen og passordet du valgte da du opprettet kontoen.

::::steps
:::step title="Åpne innloggingsskjermen"
Gå til din Monica, for eksempel monicahq.com. Skjermen **Velkommen tilbake** åpnes.

::screenshot{label="Innloggingsskjemaet, med E-postadresse, Passord, Husk meg i 30 dager, Glemt passordet? og Fortsette" src="1-auth.login.new.webp"}
:::

:::step title="Skriv inn opplysningene dine"
Skriv inn **E-postadresse** og **Passord**.
:::

:::step title="Velg om du vil bli værende innlogget"
**Husk meg i … dager** er avkrysset fra start. Den viser hvor mange dager Monica holder deg innlogget, 400 hvis ikke den som driver den, har valgt et annet tall. La den stå avkrysset på en datamaskin som bare du bruker, og fjern krysset på en delt eller offentlig datamaskin.
:::

:::step title="Fortsett"
Velg **Fortsette**. Hvis du har slått på tofaktorautentisering, ber Monica deretter om en kode, slik @doc(security.two-factor) forklarer.
:::
::::

## Når Monica avviser deg

Monica sier **Disse opplysningene stemmer ikke med det vi har registrert.** Den sier det samme enten adressen er ukjent, passordet er feil eller kontoen ikke kan brukes. Det er med vilje: en annen melding ville fortalt en fremmed hvilke adresser som har en konto.

Hver gang noen oppgir feil passord på en eksisterende konto, sender Monica en e-post til eieren med emnet **Mislykket innloggingsforsøk på Monica-kontoen din**. Var det deg, kan du se bort fra den. Hvis ikke, se @doc(security.suspicious-activity).

Etter fem mislykkede forsøk fra samme sted for samme adresse slutter Monica å ta imot forsøk en liten stund og sier **For mange innloggingsforsøk. Prøv igjen om … sekunder.** Vent, og prøv så igjen.

## Andre måter å komme inn på

- @doc(signin.magic-link) hvis du helst slipper å skrive et passord.
- @doc(signin.passkey) hvis du har lagt til en.
- @doc(signin.forgot-password) hvis du ikke husker det lenger.

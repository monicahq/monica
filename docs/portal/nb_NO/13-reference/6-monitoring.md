---
id: hosting.monitoring
title: Overvåk instansen din med Sentry
description: Koble din egen Monica til Sentry for å se feilene, telle hva den gjør og finne ut hvor en treg side bruker tiden.
slug: overvaking
section: referanse
last_updated: 2026-12-04
---

# Overvåk instansen din med Sentry

Denne siden er for den som driver sin egen Monica. Hvis du bruker Monica på monicahq.com, er det ingenting du trenger å sette opp her.

[Sentry](https://sentry.io) er en overvåkingstjeneste. Når din Monica kjenner adressen til et Sentry-prosjekt, sender den tre slags informasjon dit:

- **Feil**, hver med det som ledet til den, slik at du hører om et problem før de som bruker instansen din forteller deg det.
- **Målinger**, tellinger av hva instansen gjør: hvor mange som logget inn denne uken, hvor mange e-poster som gikk ut, hvor ofte en assistent kalte et verktøy.
- **Profiler**, som viser hvor en treg side eller en treg bakgrunnsjobb bruker tiden, funksjon for funksjon.

Du trenger ingenting av dette for å drive Monica. Bruk det når du vil vite at instansen din er frisk uten å lese loggene, eller når noe er tregt og du vil vite hvorfor.

## Koble til instansen din

Opprett et prosjekt i Sentry, av typen Laravel, og kopier adressen Sentry gir det (den begynner med `https://` og slutter med et tall). Sett den deretter i konfigurasjonen av instansen din:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Fra da av når feil og målinger Sentry. Lar du adressen stå tom, forlater ingenting instansen din i det hele tatt.

## Innstillingene

| Innstilling | Hva den gjør | Standard |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Adressen til Sentry-prosjektet ditt. Ingenting sendes mens den er tom. | Tom |
| `SENTRY_ENABLE_METRICS` | Sender målingene nedenfor. Sett den til `false` for å beholde feilene og stoppe tellingene. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Andelen forespørsler og jobber Sentry følger fra start til slutt, fra `0` til `1`. | Av |
| `SENTRY_PROFILES_SAMPLE_RATE` | Andelen av de fulgte forespørslene og jobbene som også profileres, fra `0` til `1`. | Av |

`0.1` betyr én av ti. `1` betyr alle, som er riktig mens du prøver det ut og dyrt på en travel instans.

## Hva som måles

Hver måling er en telling. Sentry viser hvor mange ganger det skjedde i perioden du velger, og lar deg dele opp tellingen etter attributtene.

| Måling | Telles når | Attributter |
| --- | --- | --- |
| `account.created` | Noen oppretter en konto | `method`: `password`, `passkey` eller `provider` |
| `account.deleted` | En konto slettes | `requested_by`: `owner` eller `administrator` |
| `sign_in` | En person logger inn, eller avvises | `method`: `password`, `email_link`, `passkey` eller `provider`. `outcome`: `accepted` eller `refused` |
| `email.sent` | En e-post går ut | `type`: slags e-post, for eksempel `login_failed` eller `new_login`, eller `other` for en e-post Monica ikke fører i journalen til kontoen |
| `mcp.tool_called` | En assistent koblet til over MCP kaller et verktøy | `tool`: navnet på verktøyet, eller `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` eller `error` |
| `data.transferred` | En kontoeksport, en kontoimport eller en vCard-eksport er ferdig | `kind`: `account_export`, `account_import` eller `vcard_export`. `outcome`: `succeeded`, `failed` eller `refused` |

Noen detaljer gjør tellingene lettere å lese:

- En innlogging med tofaktorautentisering telles én gang, når det andre trinnet er ferdig.
- En app eller en assistent som bruker nøkkelen eller tilkoblingen sin, er ikke en innlogging, så den telles ikke.
- Å eksportere en gruppe som vCard-er teller én for hvert kort i filen.
- Noe som ble angret før det ble ferdig, på grunn av en feil, telles ikke som gjort.

Forespørsler, databasespørringer og jobber måles ikke her: varigheten deres når allerede Sentry når du setter en sporingsandel.

## Finn hvor en treg side bruker tiden

Profilering trenger to ting.

For det første må sporing være på, fordi Monica bare profilerer en forespørsel eller en jobb som Sentry allerede følger. Sett begge andelene:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Med disse verdiene følger Sentry én forespørsel av ti, og profilerer hver eneste den følger. En profileringsandel uten en sporingsandel profilerer ingenting.

For det andre trenger PHP utvidelsen Excimer, som registrerer hva koden gjør mens den kjører. Docker-imaget til Monica har den allerede med. Hvis du installerer Monica på din egen server, installerer du den med `pecl install excimer` og slår den på, og starter deretter PHP på nytt. Uten den virker hver side fortsatt, og Sentry får bare ingen profil.

I Sentry åpner du en treg forespørsel under **Traces**. Profilen er festet til den, og viser hvilke funksjoner som tok tiden.

:::note
Helsesjekken på `/up` følges eller profileres aldri, så en overvåkingstjeneste som sjekker den hvert minutt, fyller ikke Sentry-prosjektet ditt.
:::

## Hva som forlater instansen din

Monica sender aldri innholdet i en adressebok til Sentry. En måling inneholder bare verdiene som er listet ovenfor, alle valgt fra en fast liste: aldri en konto, en person, et hvelv, en e-postadresse eller noe noen har skrevet. Monica holder også Sentrys innsamling av personopplysninger, for eksempel adressene til dem som sender forespørsler, slått av.

En feilrapport inneholder stedet i koden der det skjedde, og en profil inneholder navnene på funksjonene som kjørte.

## Neste steg

- Sjekk tallene Monica arbeider med i @doc(reference.limits).
- Se hvilke e-poster instansen din sender i @doc(reference.emails).

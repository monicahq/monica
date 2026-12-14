---
id: hosting.monitoring
title: Overvåg din instans med Sentry
description: Forbind din egen Monica til Sentry for at se dens fejl, tælle, hvad den gør, og finde ud af, hvor en langsom side bruger sin tid.
slug: overvaagning
section: reference
last_updated: 2026-12-04
---

# Overvåg din instans med Sentry

Denne side er til den, der driver sin egen Monica. Hvis du bruger Monica på monicahq.com, er der intet at sætte op her.

[Sentry](https://sentry.io) er en overvågningstjeneste. Når din Monica kender adressen på et Sentry-projekt, sender den tre slags oplysninger dertil:

- **Fejl**, hver med det, der førte til den, så du hører om et problem, før de, der bruger din instans, fortæller dig det.
- **Målinger**, optællinger af, hvad instansen gør: hvor mange der loggede ind i denne uge, hvor mange e-mails der forlod den, hvor ofte en assistent kaldte et værktøj.
- **Profiler**, som viser, hvor en langsom side eller et langsomt baggrundsjob bruger sin tid, funktion for funktion.

Du behøver intet af dette for at køre Monica. Brug det, når du vil vide, at din instans er sund, uden at læse dens logge, eller når noget er langsomt, og du vil vide hvorfor.

## Forbind din instans

Opret et projekt i Sentry, af typen Laravel, og kopiér den adresse, Sentry giver det (den begynder med `https://` og slutter med et tal). Angiv den derefter i din instans’ konfiguration:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Fra da af når fejl og målinger Sentry. Lad adressen stå tom, så forlader intet din instans.

## Indstillingerne

| Indstilling | Hvad den gør | Standard |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Adressen på dit Sentry-projekt. Intet sendes, mens den er tom. | Tom |
| `SENTRY_ENABLE_METRICS` | Sender målingerne nedenfor. Sæt den til `false` for at beholde fejl og stoppe optællingerne. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Den andel af anmodninger og jobs, Sentry følger fra start til slut, fra `0` til `1`. | Fra |
| `SENTRY_PROFILES_SAMPLE_RATE` | Den andel af de fulgte anmodninger og jobs, der også profileres, fra `0` til `1`. | Fra |

`0.1` betyder én ud af ti. `1` betyder alle, hvilket er rigtigt, mens du prøver det af, og dyrt på en travl instans.

## Hvad der måles

Hver måling er en optælling. Sentry viser, hvor mange gange det skete i den periode, du vælger, og lader dig dele optællingen op efter dens attributter.

| Måling | Tælles når | Attributter |
| --- | --- | --- |
| `account.created` | Nogen opretter en konto | `method`: `password`, `passkey` eller `provider` |
| `account.deleted` | En konto slettes | `requested_by`: `owner` eller `administrator` |
| `sign_in` | En person logger ind eller afvises | `method`: `password`, `email_link`, `passkey` eller `provider`. `outcome`: `accepted` eller `refused` |
| `email.sent` | En e-mail forlader instansen | `type`: slags e-mail, for eksempel `login_failed` eller `new_login`, eller `other` for en e-mail, Monica ikke gemmer i kontoens journal |
| `mcp.tool_called` | En assistent forbundet over MCP kalder et værktøj | `tool`: værktøjets navn eller `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` eller `error` |
| `data.transferred` | En kontoeksport, en kontoimport eller en vCard-eksport afsluttes | `kind`: `account_export`, `account_import` eller `vcard_export`. `outcome`: `succeeded`, `failed` eller `refused` |

Nogle detaljer gør optællingerne lettere at læse:

- Et login med tofaktorgodkendelse tælles én gang, når andet trin slutter.
- En app eller en assistent, der bruger sin nøgle eller sin forbindelse, er ikke et login og tælles derfor ikke.
- Eksport af en gruppe som vCards tæller én for hvert kort i filen.
- Noget, der blev fortrudt, før det blev færdigt, på grund af en fejl, tælles ikke som udført.

Anmodninger, databaseforespørgsler og jobs måles ikke her: deres varigheder når allerede Sentry, når du angiver en sporingsandel.

## Find ud af, hvor en langsom side bruger sin tid

Profilering kræver to ting.

For det første skal sporing være slået til, fordi Monica kun profilerer en anmodning eller et job, som Sentry allerede følger. Angiv begge andele:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Med disse værdier følger Sentry én anmodning ud af ti og profilerer hver af dem, den følger. En profileringsandel uden en sporingsandel profilerer ingenting.

For det andet har PHP brug for udvidelsen Excimer, som registrerer, hvad koden laver, mens den kører. Monicas Docker-image indeholder den allerede. Hvis du installerer Monica på din egen server, så installér den med `pecl install excimer` og aktivér den, og genstart derefter PHP. Uden den virker hver side stadig, og Sentry modtager blot ingen profil.

I Sentry, åbn en langsom anmodning under **Traces**. Dens profil er knyttet til den og viser, hvilke funktioner der tog tiden.

:::note
Sundhedstjekket på `/up` følges og profileres aldrig, så en overvågningstjeneste, der tjekker det hvert minut, ikke fylder dit Sentry-projekt.
:::

## Hvad der forlader din instans

Monica sender aldrig indholdet af en adressebog til Sentry. En måling rummer kun de værdier, der er nævnt ovenfor, alle valgt fra en fast liste: aldrig en konto, en person, en boks, en e-mailadresse eller noget, nogen har skrevet. Monica holder også Sentrys indsamling af personoplysninger, for eksempel adresserne på dem, der sender anmodninger, slået fra.

En fejlrapport indeholder stedet i koden, hvor den opstod, og en profil indeholder navnene på de funktioner, der kørte.

## Næste skridt

- Tjek de tal, Monica arbejder med, i @doc(reference.limits).
- Se, hvilke e-mails din instans sender, i @doc(reference.emails).

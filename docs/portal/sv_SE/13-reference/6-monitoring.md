---
id: hosting.monitoring
title: Övervaka din instans med Sentry
description: Anslut din egen Monica till Sentry för att se dess fel, räkna vad den gör och hitta var en långsam sida spenderar sin tid.
slug: overvakning
section: referens
last_updated: 2026-12-04
---

# Övervaka din instans med Sentry

Den här sidan är för den som driver sin egen Monica. Om du använder Monica på monicahq.com finns det inget för dig att ställa in här.

[Sentry](https://sentry.io) är en övervakningstjänst. När din Monica känner till adressen till ett Sentry-projekt skickar den tre sorters information dit:

- **Fel**, vart och ett med det som ledde till det, så att du hör om ett problem innan de som använder din instans berättar det för dig.
- **Mätvärden**, räknare för vad instansen gör: hur många som loggade in den här veckan, hur många e-postmeddelanden som skickades, hur ofta en assistent anropade ett verktyg.
- **Profiler**, som visar var en långsam sida eller ett långsamt bakgrundsjobb lägger sin tid, funktion för funktion.

Du behöver inget av det här för att köra Monica. Använd det när du vill veta att din instans mår bra utan att läsa dess loggar, eller när något är långsamt och du vill veta varför.

## Anslut din instans

Skapa ett projekt i Sentry, av typen Laravel, och kopiera adressen som Sentry ger det (den börjar med `https://` och slutar med ett tal). Ange den sedan i konfigurationen för din instans:

```
SENTRY_LARAVEL_DSN=https://examplekey@o0.ingest.sentry.io/0
```

Från och med då når fel och mätvärden Sentry. Lämna adressen tom och ingenting lämnar din instans alls.

## Inställningarna

| Inställning | Vad den gör | Standard |
| --- | --- | --- |
| `SENTRY_LARAVEL_DSN` | Adressen till ditt Sentry-projekt. Ingenting skickas medan den är tom. | Tom |
| `SENTRY_ENABLE_METRICS` | Skickar mätvärdena nedan. Sätt den till `false` för att behålla felen och stoppa räknarna. | `true` |
| `SENTRY_TRACES_SAMPLE_RATE` | Andelen förfrågningar och jobb som Sentry följer från början till slut, från `0` till `1`. | Av |
| `SENTRY_PROFILES_SAMPLE_RATE` | Andelen av de följda förfrågningarna och jobben som också profileras, från `0` till `1`. | Av |

`0.1` betyder en av tio. `1` betyder alla, vilket är rätt medan du provar och dyrt på en upptagen instans.

## Vad som mäts

Varje mätvärde är en räknare. Sentry visar hur många gånger det hände under perioden du väljer och låter dig dela upp räknaren efter dess attribut.

| Mätvärde | Räknas när | Attribut |
| --- | --- | --- |
| `account.created` | Någon skapar ett konto | `method`: `password`, `passkey` eller `provider` |
| `account.deleted` | Ett konto raderas | `requested_by`: `owner` eller `administrator` |
| `sign_in` | En person loggar in, eller nekas | `method`: `password`, `email_link`, `passkey` eller `provider`. `outcome`: `accepted` eller `refused` |
| `email.sent` | Ett e-postmeddelande skickas | `type`: sortens e-postmeddelande, till exempel `login_failed` eller `new_login`, eller `other` för ett e-postmeddelande som Monica inte sparar i kontots journal |
| `mcp.tool_called` | En assistent som är ansluten över MCP anropar ett verktyg | `tool`: verktygets namn, eller `unknown`. `outcome`: `succeeded`, `refused`, `invalid_parameters` eller `error` |
| `data.transferred` | En kontoexport, en kontoimport eller en vCard-export slutförs | `kind`: `account_export`, `account_import` eller `vcard_export`. `outcome`: `succeeded`, `failed` eller `refused` |

Några detaljer gör räknarna lättare att läsa:

- En inloggning med tvåfaktorsautentisering räknas en gång, när det andra steget är klart.
- En app eller en assistent som använder sin nyckel eller sin anslutning är inte en inloggning, så den räknas inte.
- Att exportera en grupp som vCards räknar ett för varje kort i filen.
- Något som ångrades innan det blev klart, på grund av ett fel, räknas inte som gjort.

Förfrågningar, databasfrågor och jobb mäts inte här: deras varaktigheter når redan Sentry när du anger en spårningsandel.

## Hitta var en långsam sida lägger sin tid

Profilering kräver två saker.

Först måste spårning vara på, eftersom Monica bara profilerar en förfrågan eller ett jobb som Sentry redan följer. Ange båda andelarna:

```
SENTRY_TRACES_SAMPLE_RATE=0.1
SENTRY_PROFILES_SAMPLE_RATE=1
```

Med de här värdena följer Sentry en förfrågan av tio och profilerar varje förfrågan den följer. En profileringsandel utan en spårningsandel profilerar ingenting.

För det andra behöver PHP tillägget Excimer, som registrerar vad koden gör medan den körs. Dockerbilden för Monica innehåller det redan. Om du installerar Monica på din egen server, installera det med `pecl install excimer` och aktivera det, och starta sedan om PHP. Utan det fungerar varje sida ändå, och Sentry får helt enkelt ingen profil.

I Sentry, öppna en långsam förfrågan under **Traces**. Dess profil är bifogad och visar vilka funktioner som tog tiden.

:::note
Hälsokontrollen på `/up` följs eller profileras aldrig, så en övervakningstjänst som kontrollerar den varje minut fyller inte ditt Sentry-projekt.
:::

## Vad som lämnar din instans

Monica skickar aldrig innehållet i en adressbok till Sentry. Ett mätvärde bär bara de värden som listas ovan, alla valda från en fast lista: aldrig ett konto, en person, ett valv, en e-postadress eller något någon skrev. Monica håller också Sentrys insamling av personuppgifter, till exempel adresserna till dem som gör förfrågningar, avstängd.

En felrapport innehåller däremot platsen i koden där det hände, och en profil innehåller namnen på funktionerna som kördes.

## Nästa steg

- Kontrollera talen som Monica arbetar med i @doc(reference.limits).
- Se vilka e-postmeddelanden din instans skickar i @doc(reference.emails).

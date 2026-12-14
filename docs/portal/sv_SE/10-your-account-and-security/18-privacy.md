---
id: concepts.privacy
title: Vad Monica sparar och vem som kan se det
description: Se vad Monica lagrar om dig och dina kontakter, vad administratörer kan och inte kan se och vad som lämnar ditt konto.
slug: integritet
section: ditt-konto-och-din-sakerhet
last_updated: 2026-11-27
---

# Vad Monica sparar och vem som kan se det

Vad som lagras om dig och människorna du antecknar om, och vem som kan nå det.

## Ditt konto är bara ditt

Ett konto rymmer en person. Ingen annan loggar in på det och ingen går med i dina valv. Människorna du skriver om får aldrig veta det och har ingen åtkomst till vad du skrev. @doc(concepts.model) förklarar tanken.

## Vad administratören för din Monica ser

Varje instans av Monica, monicahq.com inräknat, har administratörer som sköter den: dess konton, dess lagring och dess inställningar. Deras skärmar visar vad ett konto är, aldrig vad som finns i dess valv:

- **De ser:** ditt namn och din e-postadress, när kontot skapades och senast loggades in på, hur du loggar in och om tvåfaktorsautentisering är på, hur många valv och kontakter du har och hur mycket lagring du använder.
- **De ser aldrig genom sina skärmar:** dina kontakter, vad du skrev om dem, dina påminnelser eller dina filer.

En assistent som är ansluten till ditt konto kan också skicka administratörerna en rapport om ett verktyg som inte fungerade. Den ombeds utelämna detaljerna från dina valv, men vad den skriver är upp till assistenten. Se @doc(security.assistants).

Vad en administratör gör med ett konto, till exempel att stänga av det, registreras under administratörens namn. En administratör kan också radera ett konto och allt i det, vanligtvis eftersom ägaren bad supporten om det. Registret över det behåller kontonumret och inget annat om dig.

## Vad som lämnar ditt konto, och bara när du väljer det

- **En delningslänk** visar en kontakt, med det du valde, för den som har den. @doc(sharing.what-a-link-shows) listar exakt vad.
- **En vCard-fil** innehåller en kontakt, inklusive fält som är märkta som känsliga. Se @doc(export.vcard).
- **En API-nyckel eller en ansluten assistent** agerar som du, med din åtkomst. Se @doc(integrations.overview).

## Fält som är märkta som känsliga

Ett fält som är märkt som känsligt i en mall är dolt på skärmen tills du visar det. Det lämnas utanför delningslänkar om du inte tar med det, utanför mobilens adressbok om inte nyckeln tillåter det och utanför kolumnerna i listan över personer. Det är inget lås: den som är inloggad på ditt konto kan visa det.

## Hur hemligheter förvaras

- **Ditt lösenord** lagras förvrängt, så det inte kan läsas tillbaka, inte ens av en administratör.
- **Din tvåfaktorsihopparning och dina återställningskoder** lagras krypterade.
- **Inloggningslänkar, delningslänkar och API-nycklar** lagras förvrängda. Det är därför Monica visar varje nyckel och varje delningslänk bara en gång.

## Vad Monica registrerar om dig

Dina @doc(account.logs, "loggar") sparar varje åtgärd på ditt konto, med tid och internetadress, och en kopia av varje e-postmeddelande som skickats till dig, utan dess länkar. Du kan läsa dem när som helst. De raderas med ditt konto.

## Vem som ansvarar

På monicahq.com driver vi tjänsten, och våra [villkor](https://monicahq.com/terms) och vår [integritetspolicy](https://monicahq.com/privacy) gäller. På en instans som någon driver på sin egen server har den personen dina data och bestämmer hur de sparas och säkerhetskopieras.

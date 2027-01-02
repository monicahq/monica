---
id: signin.password
title: Logga in med ditt lösenord
description: Logga in med din e-postadress och ditt lösenord, välj om du vill stå kvar som inloggad och förstå vad Monica säger när det nekar.
slug: logga-in-med-ditt-losenord
section: ditt-konto-och-din-sakerhet
last_updated: 2026-12-20
---

# Logga in med ditt lösenord

Logga in med den e-postadress och det lösenord du valde när du skapade ditt konto.

::::steps
:::step title="Öppna inloggningsskärmen"
Gå till din Monica, till exempel monicahq.com. Skärmen **Välkommen tillbaka** öppnas.

::screenshot{label="Inloggningsformuläret med E-postadress, Lösenord, Kom ihåg mig i 30 dagar, Glömt lösenordet? och Fortsätta" src="1-auth.login.new.webp"}
:::

:::step title="Ange dina uppgifter"
Skriv din **E-postadress** och ditt **Lösenord**.
:::

:::step title="Välj om du vill stå kvar som inloggad"
**Kom ihåg mig i … dagar** är ikryssad från början. Den visar hur många dagar din Monica låter dig stå kvar som inloggad, 400 om inte den som driver den har valt ett annat antal. Låt den vara ikryssad på en dator som bara du använder, och kryssa ur den på en delad eller offentlig dator.
:::

:::step title="Fortsätt"
Välj **Fortsätta**. Om du har slagit på tvåfaktorsautentisering frågar Monica efter en kod härnäst, som @doc(security.two-factor) förklarar.
:::
::::

## När Monica nekar

Monica säger **De här uppgifterna stämmer inte med våra register.** Monica säger samma sak oavsett om adressen är okänd, lösenordet är fel eller kontot inte kan användas. Det är avsiktligt: ett annat meddelande skulle avslöja för en främling vilka adresser som har ett konto.

Varje gång någon anger fel lösenord för ett befintligt konto skickar Monica e-post till kontots ägare med ämnet **Misslyckat inloggningsförsök på ditt Monica-konto**. Om det var du kan du bortse från det. Om inte, se @doc(security.suspicious-activity).

Efter fem misslyckade försök från samma plats för samma adress slutar Monica ta emot försök en stund och säger **För många inloggningsförsök. Försök igen om … sekunder.** Vänta och försök sedan igen.

## Andra sätt att logga in

- @doc(signin.magic-link) om du hellre slipper skriva ett lösenord.
- @doc(signin.passkey) om du har lagt till en.
- @doc(signin.forgot-password) om du inte längre minns det.

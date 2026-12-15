---
id: admin.accounts
title: Hantera konton
description: Hitta ett konto i administratörsytan, ändra dess lagringsgräns eller livstidsåtkomst, hindra dess ägare från att logga in, slå om en flagga för det eller radera det för gott.
slug: hantera-konton
section: kora-din-egen-instans
last_updated: 2026-12-05
---

# Hantera konton

Från administratörsytan kan du hitta vilket konto som helst på din instans och agera på det. Den här sidan går igenom allt du kan göra och vad det ändrar för den person som kontot tillhör.

*För administratörer av en instans.*

Du ser vad ett konto är, aldrig vad som finns i dess valv. @doc(admin.overview) förklarar den gränsen. Allt du gör här skrivs i administratörsloggen, under ditt namn.

## Hitta ett konto

Välj **Konton** i administratörsytan. Listan visar varje konto, de nyaste först, 20 per sida som standard. Varje rad ger personens namn och adress, dagen då de registrerade sig och ”inaktiverad” eller ”raderad” när det gäller.

Skriv en del av en adress eller ett namn i **Adress eller namn** och välj sedan **Slå upp**. Du kan avgränsa listan ytterligare:

- **Tillstånd**: konton som kan logga in, inaktiverade, sådana där personen har raderats eller sådana utan någon på sig.
- **Registrerade sig**: de senaste 7 dagarna, 30 dagarna eller 12 månaderna.
- **Flagga**: konton som en viss flagga är påslagen för.
- **Åtkomst**: hur kontot har den fullständiga produkten. Det här filtret saknas på en egen driftad instans, som inte fakturerar någon.

**Rensa** tar tillbaka hela listan. Välj ett namn för att öppna kontot.

## Läs kontots sida

**Kontot** visar när det skapades, hur många valv och kontakter det innehåller och var det körs. **Personen** visar deras namn, deras adress och om den är bekräftad, hur de loggar in, om tvåfaktorsautentisering är på och när de senast loggade in.

På en instans som fakturerar människor lägger panelen **Betalning** till vad kontot betalar för. En egen driftad instans visar den inte.

:::note
En instans räknas som egen driftad först när `MONICA_SELF_HOSTED` är på, och standardvärdet är av. Tills du slår på den mäter din instans lagring och visar betalningsskärmarna. Se @doc(hosting.configuration).
:::

När kontot är ditt eget säger en notering det. Du kan ändra din egen lagringsgräns och livstidsåtkomst, men du kan inte inaktivera eller radera dig själv härifrån.

## Ändra lagringsgränsen

Under **Gränser och åtkomst** visar raden **Lagring** hur mycket kontot innehåller och dess gräns om det har någon.

::::steps
:::step title="Öppna formuläret"
Välj **Ändra gränsen**.
:::

:::step title="Skriv gränsen"
Skriv den nya gränsen i **Gräns i byte**. Lämna fältet tomt för ingen gräns alls.
:::

:::step title="Spara"
Välj **Spara gränsen**.
:::
::::

En gräns under det som kontot redan innehåller raderar ingenting. Den avvisar nästa uppladdning tills kontot ligger under gränsen igen. @doc(reference.limits) listar de gränser som ett konto börjar med.

På en egen driftad instans mäts inget konto. Raden säger ”ingen gräns”, och även om knappen finns tillämpas inte en siffra som du sparar.

## Ge eller återkalla livstidsåtkomst

Livstidsåtkomst ger ett konto den fullständiga produkten, utan betalning och utan faktura, som om engångsköpet hade gjorts.

Välj **Ge livstidsåtkomst** på raden **Livstidsåtkomst** och sedan **Ge den**. Den gäller direkt.

För att ta tillbaka den väljer du **Återkalla livstidsåtkomsten** och sedan **Återkalla den**. Kontot går tillbaka till gratisplanen. Om åtkomsten hade köpts finns ordern kvar i registret, markerad som återbetald. Ingenting raderas.

På en egen driftad instans gäller gratisplanens gränser för ingen, så knapparna finns där men att ge åtkomst ändrar ingenting för personen.

## Inaktivera ett konto

Att inaktivera hindrar en person från att använda Monica utan att något raderas. Använd det när du behöver stänga ute någon och kanske vill släppa in dem igen.

:::warning
Att inaktivera stänger ute personen direkt, på varje enhet och genom varje nyckel. Ingenting raderas, och du kan ångra det när som helst.
:::

Välj **Inaktivera kontot** under **Inaktivera det här kontot** och sedan **Inaktivera personen**. Från och med det ögonblicket:

- De kan inte logga in, vare sig med ett lösenord, en länk som skickas via e-post, en passnyckel eller en leverantör som Google.
- En session som de har öppen stannar vid nästa klick och skickar dem till inloggningssidan.
- Deras @doc(security.api-keys, "API-nycklar") avvisas. Det gäller även enheter som synkroniserar kontakter över CardDAV, eftersom de använder en API-nyckel.
- Deras @doc(security.assistants, "anslutna assistenter") och @doc(security.mobile-app, "mobilappen") avvisas.

Deras valv, kontakter, API-nycklar och anslutningar finns kvar där de är. Ingen av dem återkallas.

För att ångra det öppnar du kontot och väljer **Återaktivera kontot** och sedan **Återaktivera personen**. De kan logga in igen, och deras nycklar och anslutningar fungerar som förut.

## Slå om en flagga för ett konto

Avsnittet **Funktionsflaggor** på kontots sida listar varje flagga med **Slå på** eller **Stäng av**. En flagga som slås om här gäller bara det här kontot, tills någon slår om den för alla konton. @doc(admin.flags) förklarar vad flaggor är till för.

## Radera ett konto

Att radera tar bort kontot och allt i det: varje valv, varje kontakt, varje fil som det lagrade, varje API-nyckel och varje session. På en instans som fakturerar människor stoppas en pågående prenumeration först, och de dagar som redan är betalda återbetalas inte.

Du kan radera vilket konto som helst utom ditt eget. För att radera ditt, se @doc(account.delete).

:::warning
Att radera ett konto kan inte ångras. Ingenting kan återskapas efteråt, varken av dig eller av personen. Om du bara behöver stänga ute någon kan du i stället inaktivera kontot.
:::

::::steps
:::step title="Öppna bekräftelsen"
Längst ned på kontots sida, under **Radera det här kontot**, väljer du **Radera konto**.
:::

:::step title="Skriv adressen"
Skriv kontots adress i **E-postadress** exakt som dialogrutan visar den, till exempel `rachel.green@fortunata.example`. Versaler spelar ingen roll. När ingen finns på kontot ber dialogrutan i stället om **Kontonummer**.
:::

:::step title="Bekräfta"
Välj **Radera kontot**. Du förs tillbaka till listan med meddelandet ”Kontot är raderat.”
:::
::::

Administratörsloggen behåller kontots nummer och ingenting annat om vems det var. Om något går fel, till exempel att Stripe inte kan nås för att stoppa prenumerationen, raderas ingenting och dialogrutan säger åt dig att försöka igen.

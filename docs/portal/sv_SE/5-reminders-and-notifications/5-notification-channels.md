---
id: notifications.channels
title: Välj hur du får aviseringar
description: Slå på eller av kanalerna i appen, e-post, Telegram och sms, och skicka ett test för att se vad som kommer fram.
slug: valj-hur-du-far-aviseringar
section: paminnelser-och-notiser
last_updated: 2026-10-29
---

# Välj hur du får aviseringar

En kanal är ett sätt för Monica att nå dig. Varje påminnelse som förfaller skickas en gång på varje kanal som du har slagit på, så du väljer dina kanaler en gång, inte för varje påminnelse.

För att se dem öppnar du dina inställningar och väljer **Aviseringar**.

::screenshot{label="Inställningsskärmen Aviseringar, med I appen och E-post båda påslagna, var och en med en knapp Skicka ett test och en förhandsvisning av det som kommer fram" src="1-settings.notifications.index.webp"}

## Kanalerna

- **I appen.** Ett kort glider in nere till höger på den sida du är på och ligger kvar tills du avfärdar det. Det når dig bara medan du använder Monica. Kanalen är påslagen från början.
- **E-post.** Ett e-postmeddelande per avisering, skickat till adressen du loggar in med. Kanalen är påslagen från början.
- **Telegram.** Ett meddelande i ett samtal med Monicas bot.
- **Sms.** Ett kort textmeddelande till ett telefonnummer som du anger.

Telegram och sms visas bara när den som driver din Monica har ställt in dem. Om du inte ser dem erbjuder din instans dem inte.

Varje kanal förmedlar de påminnelser som förfaller, och den dagliga sammanfattningen om du har bett om en.

## Slå på eller av en kanal

Använd reglaget bredvid kanalens namn. Monica sparar ändringen direkt.

När en kanal är den enda som fortfarande fungerar säger en anteckning under den det, eftersom att slå av den innebär att ingenting når dig alls. Du kan fortfarande slå av den: Monica fortsätter registrera dina påminnelser, och du ser dem när du öppnar appen.

## Vad avstängd e-post inte stoppar

Kanalen E-post förmedlar bara påminnelser och den dagliga sammanfattningen. E-postmeddelanden om ditt konto går alltid till adressen du loggar in med, oavsett vad den här skärmen säger: inloggningslänkar, lösenordsändringar, säkerhetsvarningar och meddelandet om att Monica stängde av en kanal.

## Kontrollera att en kanal fungerar

Välj **Skicka ett test** på kanalen. Monica säger **Ett testmeddelande är på väg** och skickar ett på just den kanalen. Om kanalen vägrar det visar Monica vad som kom tillbaka.

## Anslut Telegram

::::steps
:::step title="Starta anslutningen"
Under **Telegram** väljer du **Anslut Telegram**. Telegram öppnar ett samtal med Monicas bot.
:::

:::step title="Starta samtalet"
I Telegram startar du samtalet med boten. Boten talar om för Monica vart den ska skicka, så du behöver inte skriva något.
:::

:::step title="Kontrollera anslutningen"
Tillbaka under **Aviseringar** säger Telegram **Ansluten** och är påslaget för dig. Välj **Skicka ett test**.
:::
::::

För att skicka till ett annat Telegram-samtal senare väljer du **Anslut ett annat samtal**.

## Anslut en telefon för sms

En leverantör av sms tar emot vilket nummer som helst, även ett felaktigt, så Monica ber dig bevisa att numret är ditt innan något skickas.

::::steps
:::step title="Ange numret"
Under **Sms** skriver du ditt nummer i **Telefonnummer**, med landskod, till exempel `+1 212 555 0120`.
:::

:::step title="Be om en kod"
Välj **Skicka mig en kod**. Monica skickar en sexsiffrig kod som sms till numret.
:::

:::step title="Skriv in koden"
Skriv koden i **Koden** och välj sedan **Bekräfta**. Som standard gäller koden i 10 minuter, och du har fem försök. Om den har gått ut eller du har använt dina försök väljer du **Skicka en ny kod**: den nya koden ersätter den gamla. Du kan be om en kod en gång i minuten, och tre koder sammanlagt för ett nummer.
:::

:::step title="Slå på den"
Slå på kanalen och välj sedan **Skicka ett test**.
:::
::::

:::warning
Använd ett nummer som bara är ditt. Alla som kan läsa meddelandena på det läser allt som Monica berättar för dig.
:::

## Ta bort ett nummer eller ett Telegram-samtal

När du byter telefon eller slutar använda Telegram väljer du **Ta bort inställningen** under kanalen. Monica ber dig bekräfta, raderar sedan numret eller glömmer samtalet och slår av kanalen. Inget mer skickas dit, inte ens en avisering som väntade. För att använda kanalen igen ställer du in den från början.

Om sms inte längre erbjuds på ditt konto erbjuder meddelandet som säger att ditt nummer behålls **Ta bort numret**.

## När Monica slår av en kanal

Om inget går fram på en kanal flera gånger i rad slår Monica av den och skickar e-post till dig om det. Kanalen säger då **Avstängd efter att den slutade fungera**, med det som kom tillbaka. Åtgärda orsaken, till exempel ett telefonnummer som har ändrats, och slå sedan på den igen. @doc(reminders.how-they-work) förklarar försöken.

## Tysta timmar och en daglig sammanfattning

Att hålla tillbaka aviseringar på natten, eller vika ihop ett dygns aviseringar till en sammanfattning, ställs i dag in via [API:et](/docs/api). Den här skärmen ändrar dem inte ännu.

## Nästa steg

- @doc(notifications.inbox, "Läs aviseringar i appen").
- @doc(reminders.create, "Skapa en påminnelse") för att prova dina kanaler.

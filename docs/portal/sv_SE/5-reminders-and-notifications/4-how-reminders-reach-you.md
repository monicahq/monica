---
id: reminders.how-they-work
title: Så når påminnelser dig
description: Lär dig när en påminnelse skickas, varför den behåller sin egen tidszon och vad som kan hålla tillbaka den.
slug: sa-nar-paminnelser-dig
section: paminnelser-och-notiser
last_updated: 2026-09-29
---

# Så når påminnelser dig

Exakt när du får veta, på vilken kanal, och vad som kan hålla tillbaka en påminnelse.

## En påminnelse och dess datum

En påminnelse är en regel: ”Chandlers födelsedag, varje år den 8 april, klockan 9:00 New York-tid”. Varje dag som regeln infaller på är ett eget datum, som du besvarar separat. En påminnelse som upprepas har många datum, och en påminnelse som inträffar en gång har ett enda datum.

Monica behåller inte alla framtida datum på en gång. Varje natt planerar den de datum som infaller under de kommande månaderna, som standard 90 dagar, och lägger till fler allteftersom tiden går. Det är därför valvets **Påminnelser** visar de närmaste månaderna i stället för de närmaste tio åren.

När du ändrar en påminnelses schema avbryter Monica de datum den planerat och planerar nya utifrån den nya regeln. Datum som du redan besvarat förblir som de var.

## På dagen

Ett datum förfaller vid sin lokala tid, i påminnelsens egen tidszon. Med några minuters mellanrum skickar Monica allt som har förfallit, en gång på varje kanal som du har slagit på. En påminnelse för 9:00 kommer därför klockan 9:00, eller några minuter efter.

Inget skickas före dagen. Monica varnar dig aldrig en vecka före en födelsedag: om du vill ha tid att köpa en present lägger du till en andra påminnelse en vecka tidigare.

## Varför en påminnelse behåller sin egen tidszon

Varje påminnelse är inställd i den tidszon som du valde när du lade till den, och behåller den. Om du flyttar från New York till London kommer Chandlers födelsedagspåminnelse fortfarande klockan 9:00 New York-tid, vilket är 14:00 i London. Monica gör så för att ett datum knutet till en plats aldrig ska glida iväg för att du reste eller ändrade en inställning. Redigera påminnelsen för att ge den en annan zon.

## När en kanal misslyckas

Om en kanal inte tar emot en avisering försöker Monica igen, som standard högst tre försök sammanlagt. Om inget går fram på den kanalen flera gånger i rad, som standard fem, stänger Monica av kanalen och skickar e-post till dig med ämnet **Telegram har stängts av**, eller namnet på den kanal som misslyckades, och berättar vad som kom tillbaka. Inget går förlorat: rätta inställningarna, slå på kanalen igen, så skickar den aviseringar på nytt. @doc(notifications.channels) visar var.

Talen på den här sidan är standardvärden. Den som driver den Monica du använder kan ändra dem.

## Tysta timmar och en daglig sammanfattning

Monica kan hålla tillbaka aviseringar under tysta timmar, till exempel natten, och skicka dem när de timmarna tar slut. Den kan också vika ihop ett dygns aviseringar till en enda sammanfattning, skickad vid den timme du väljer, i stället för ett meddelande var.

Båda ställs i dag in via [API:et](/docs/api). Ingen skärm i appen ändrar dem ännu.

## Vad som stoppar en påminnelse

- **Du besvarar datumet.** Allt som fortfarande väntar på att skickas för det datumet tas bort. @doc(reminders.answer) förklarar svar.
- **Du raderar påminnelsen.** Inget mer skickas.
- **Kontakten är raderad.** Dess påminnelser upphör med den.
- **Datumet som den läste försvinner.** En födelsedagspåminnelse upphör när födelsedagen rensas, och en ny kan byggas när du skriver datumet igen. Den upphör också när fältet lämnar kontaktens mall, och börjar om av sig själv när fältet kommer tillbaka.
- **Ingen kanal är påslagen.** Monica fortsätter registrera dina påminnelser, och du ser dem först när du öppnar appen.

## Nästa steg

- @doc(notifications.channels, "Välj hur du får aviseringar").
- @doc(reminders.create, "Skapa en påminnelse").

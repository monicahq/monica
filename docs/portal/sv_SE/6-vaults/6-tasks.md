---
id: tasks.overview
title: Håll koll på det du har att göra
description: Spara uppgifter intill de människor och saker de gäller, via en assistent eller API:et, och låt en påminnelse skapa dem åt dig.
slug: uppgifter
section: valv
last_updated: 2027-01-01
---

# Håll koll på det du har att göra

En uppgift är en sak du tänker göra: boka bord till Monicas födelsedag, skicka tillbaka Ross bok till honom, ringa veterinären om Marcel. Den finns i ett valv, intill de människor och saker den gäller.

:::note
Uppgifter har ingen egen skärm än. Du skapar och slutför dem via en assistent som är ansluten till Monica, eller via [API:et](/docs/api). Sidan **Valv** räknar de uppgifter som återstår i varje valv, och påminnelserna om en uppgift visas tillsammans med dina andra påminnelser.
:::

## Vad en uppgift innehåller

- **En titel**, och en längre beskrivning om du vill.
- **En dag** då den ska vara klar, eller ingen. Den har inget klockslag.
- **Vad den gäller**: personer, profiler, grupper, aktiviteter, ägodelar, anteckningar eller listor i samma valv. En uppgift kan gälla flera av dem.
- **Vem som gör den.** Det är du, om du inte ber om en uppgift som inte är tilldelad någon.
- **Andra uppgifter.** En uppgift kan komma före en annan, eller bara ha en relation till den. Monica säger till när en uppgift väntar på en annan, och låter dig ändå slutföra den.

## Be en assistent

När en assistent är ansluten, som @doc(integrations.overview) visar, säger du vad du vill med vanliga ord:

- ”Lägg till en uppgift om att boka bord till Monicas födelsedag senast på fredag, om Monica.”
- ”Vad har jag att göra den här veckan i mitt valv Vänner?”
- ”Jag har bokat bordet. Markera det som gjort.”

## Slutför, avbryt eller radera

**Slutför** en uppgift när den är gjord. **Avbryt** den när du har gett upp den och vill behålla ett spår av den. Båda kan öppnas igen.

:::warning
En raderad uppgift hamnar inte i papperskorgen. Den är borta för gott, tillsammans med sina påminnelser. Det den gällde finns kvar.
:::

## Bli påmind om en uppgift

En uppgift kan ha hur många påminnelser du vill, var och en på sin egen dag. De når dig på dina vanliga kanaler, som @doc(reminders.how-they-work) förklarar. När du slutför eller avbryter uppgiften tystnar de. När du öppnar den igen kommer de datum som ännu återstår tillbaka.

## Låt en påminnelse skapa uppgiften

Vissa påminnelser ber dig göra något varje gång de kommer. Säg att Chandlers hyra ska betalas den första varje månad: be en assistent att låta påminnelsen skapa en uppgift, så hittar du en ny varje månad, uppkallad efter påminnelsen, som ska göras den dagen och gäller Chandler.

Bara de datum som ännu återstår skapar en uppgift, och aldrig två för samma dag. Att ändra eller radera påminnelsen lämnar de uppgifter som redan skapats som de är.

Påminnelsens datum och dess uppgift stängs var för sig. Att slutföra uppgiften svarar inte på datumet, och @doc(reminders.answer, "att svara på datumet") slutför inte uppgiften.

En påminnelse som läser ett fält markerat som känsligt skapar uppgifter som säger lika mycket som fältet gör. En assistent ser dem aldrig, och ett skript ser dem bara med en API-nyckel som får läsa känsliga fält.

## Uppgifter i en export

När du exporterar ditt konto följer dess uppgifter med: deras status, deras historik, vad de gäller, deras ordning och deras påminnelser. Att importera filen tar tillbaka dem, med några få undantag som importen listar för dig:

- Kopplingarna till ägodelar, anteckningar och listor utelämnas, eftersom en export inte har med dem ännu.
- Andra personer som en uppgift var tilldelad utelämnas. Det som var tilldelat dig förblir ditt.
- En påminnelse inställd på en enda dag som redan har passerat utelämnas.

## Nästa steg

- @doc(integrations.overview, "Anslut en assistent eller ett skript").
- @doc(reminders.create) om en person.

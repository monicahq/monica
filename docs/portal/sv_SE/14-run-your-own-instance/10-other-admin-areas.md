---
id: admin.other-areas
title: Andra områden i administratörsytan
description: Slå upp vad områdena support, agentrapporter, återkoppling på ändringsloggen och betalning är till för, vad som slår på var och en och vad du kan göra där.
slug: andra-omraden-i-administratorsytan
section: kora-din-egen-instans
last_updated: 2026-12-06
---

# Andra områden i administratörsytan

Fyra områden i administratörsytan spelar bara roll på vissa instanser. För vart och ett säger den här sidan vad det är till för, vad som slår på det och vad du kan göra där.

*För administratörer av en instans.*

@doc(admin.overview) presenterar administratörsytan som helhet. Varje ändring som du gör i områdena nedan skrivs i **Administratörslogg**.

## Supportärenden

**För:** att läsa och besvara det som människor skickar från **Hjälp och support**, i menyn under deras bild. Användbart på varje instans där administratören inte är den enda som använder den.

**Slås på av:** `MONICA_SUPPORT_ENABLED=true` i miljön. Den är av som standard och kan inte ändras från **Instansinställningar**. Medan den är av saknas det här området och varje supportskärm, och ärenden som redan skrivits sparas. Människor ser posten bara när instansen har minst en aktiv administratör, så att ett ärende aldrig väntar på ingen.

**Vad du kan göra:**

- **Läs kön.** Vyerna är **Att hantera**, **Väntar på användaren**, **Löst** och **Alla**. Nya ärenden, och svar från personer som du väntade på, hamnar i **Att hantera**. Du kan söka och filtrera efter **Kategori**, **GitHub** och **Ålder**.
- **Svara.** Öppna ett ärende och skriv under **Svara**. Svaret skickas till personen via e-post och visas bland deras ärenden, signerat med ditt namn. **Flytta det sedan till** väljer vilken status ärendet får när du väljer **Skicka svar**.
- **Lämna en intern anteckning.** Välj **Intern anteckning**, skriv och välj sedan **Lägg till anteckning**. Bara administratörer ser den, och personen får aldrig veta att den finns.
- **Ändra status.** Välj en under **Status** och välj **Flytt**. **Statushistorik** sparar vem som flyttade det och när.
- **Länka ett GitHub-ärende.** Under **Länkade GitHub-issues** skriver du ärendet som `owner/repository#number` eller klistrar in dess adress och väljer sedan **Länk**. Det behöver inget GitHub-konto eller token: Monica lagrar referensen och kontaktar aldrig GitHub. Personen ser de länkade ärendena på sitt ärende. **Ta bort länk** tar bort ett.
- **Läs bilagor.** Filer som personen skickade visas under deras meddelande, och du kan hämta dem. Ett svar kan inte bära en fil.

**Om det här ärendet** visar kontot, dess åtkomst, dess språk, versionen av Monica, hur mycket kontot innehåller och när det registrerade sig, med **Öppna det här kontot**.

## Agentrapporter

**För:** att läsa de problem som en AI-assistent stötte på när den arbetade i någons konto. När ett verktyg i Monica misslyckas, saknas eller är dåligt beskrivet kan assistenten skicka en rapport med verktyget `submit-feedback`.

**Slås på av:** ingenting. Området finns alltid där och förblir tomt tills en assistent skickar en rapport. Rapporter stannar på din instans och skickas ingen annanstans, så området är användbart överallt där människor ansluter en assistent.

**Vad en rapport innehåller:** en sort (**Fel**, **Saknat verktyg**, **Oklar beskrivning** eller **Förbättring**), en allvarlighetsgrad (**Blockerar uppgiften**, **Kräver en lösning** eller **Mindre**), **Vad personen bad om** (omskrivet av assistenten, utan namn eller detaljer från valvet), **Vad agenten försökte**, **Vad som gick fel** och en **Föreslagen åtgärd** som ingen har kontrollerat. Personen som assistenten arbetade för ser en rad om det i sin egen logg.

**Vad du kan göra:** filtrera efter status, **Sort** och **Allvarlighetsgrad**. En rapport som är **Ny** kan flyttas med **Acceptera** eller **Avfärda**, en accepterad med **Markera som åtgärdad** eller **Avfärda**, och en åtgärdad eller avfärdad med **Öppna igen**. **Lägg till anteckning** lämnar en anteckning till de andra administratörerna. **Kopiera som Markdown** kopierar hela rapporten, till exempel för att klistra in den i ett ärende.

## Återkoppling på ändringsloggen

**För:** att läsa de kommentarer och röster som människor lämnar på Nyheter, listan över ändringar som gjorts i Monica.

**Slås på av:** `MONICA_CHANGELOG_ENABLED=true`, av som standard, eller samma inställning under **Nyheter** i **Instansinställningar** (se @doc(admin.configuration)). Medan den är av saknas Nyheter, dess länk och det här området. Kommentarer och röster sparas. De stannar på din instans, så det är rimligt att slå på det bara om du vill höra från de människor som använder den.

**Vad du kan göra:**

- **Granska.** Nya kommentarer väntar under **Att granska** tills du väljer **Markera som granskad**. De andra vyerna är **Privat**, **Dold** och **Alla kommentarer**.
- **Svara.** Ett svar på en offentlig kommentar visas under den för alla, signerat med ditt namn och ett märke **Administratör**. Ett svar på en privat kommentar skickas till dess upphovsperson via e-post, och ingen annan ser det. Att svara markerar också kommentaren som granskad.
- **Dölj.** **Dölj från Nyheter** tar en offentlig kommentar bort från sidan för alla utom dess upphovsperson. **Visa den igen** sätter tillbaka den. Att dölja en kommentar markerar den också som granskad. En privat kommentar kan inte döljas, eftersom ingen annan ser den.
- **Läs rösterna.** **Röster** listar de ändringar som publicerats de senaste 30 dagarna med hur många som gillar eller ogillar var och en.

## Betalning

**För:** att kontrollera att en instans som säljer åtkomst kan ta emot en betalning via Stripe. Det är rimligt på monicahq.com och på ingen vanlig egen driftad instans.

**Slås på av:** området visas alltid. När `MONICA_SELF_HOSTED` är sant, vilket är vad exempelfilen för miljön sätter, säger skärmen bara **Den här instansen tar inte emot betalningar, så det finns inget att visa om Stripe.** Det värdet sätts i miljön och är skrivskyddat i **Instansinställningar**. Utan variabeln beter sig Monica som en instans som säljer åtkomst.

**Vad den visar annars:**

- **Vad som är till salu.** Varje erbjudande och dess belopp i varje valuta, läst från Stripe. Instansen läser den här katalogen igen en gång i timmen. **Läs katalogen igen** läser den direkt, så att ett pris som ändrats i Stripe når varje prisskärm utan att vänta.
- **Bekräftelser från Stripe.** Om Stripe har en aktiverad slutpunkt för den här instansen, vilka bekräftelser det inte skickar och hur många som kom de senaste 7 och 30 dagarna.
- **Vad faktureringen ger.** Hur många konton som har full åtkomst och genom vad, tillståndet för prenumerationer, återbetalningar och tvister de senaste 30 dagarna samt betalningar per månad.

**Kontrollera igen** kör hela kontrollen en gång till.

## Nästa steg

- @doc(admin.moderation)
- @doc(admin.configuration)
- @doc(hosting.configuration)

---
id: templates.versions
title: Varför mallar har versioner
description: Lär dig varför en ny mallversion lämnar dina kontakter som de är, och hur de hinner ikapp när du väljer det.
slug: varfor-mallar-har-versioner
section: mallar-och-anpassning
last_updated: 2026-09-29
---

# Varför mallar har versioner

Varför en ändrad mall inte ändrar dina kontakter, och hur de hinner ikapp när du vill.

## En mall publiceras i versioner

En mall är formen på en kontakts sida: dess flikar, avsnitten på varje flik och fälten i varje avsnitt. @doc(concepts.model) förklarar tanken.

Du ändrar aldrig en mall på plats. Du arbetar i ett **utkast** som ingen kontakt använder, och när det är klart **publicerar** du det. Publiceringen fryser versionen precis som den är. Nästa ändring startar ett nytt utkast bredvid, som blir nästa version när du publicerar det.

En mall har högst ett utkast åt gången. Dess **Versionshistorik** listar varje version, när den publicerades, vad den innehåller och vad som ändrades från den förra.

## Kontakter stannar på sin version

Varje kontakt pekar på en version av en mall. När du publicerar version 2 stannar kontakterna på version 1 kvar på version 1. Deras sidor ser ut precis som förut, och inget du har skrivit flyttas.

En ny kontakt utgår från den version som dess valv anger som standard, och den ändras inte när du publicerar en nyare. För att nya kontakter ska utgå från version 2 väljer du den i valvets inställningar, som @doc(vaults.settings) visar. Kontakter som redan är skrivna hinner ikapp först när du flyttar dem, en i taget, med **Tillämpa version 2** på deras sida. @doc(templates.apply-new-version) visar hur.

Säg att du publicerar en version 2 av din mall för vänner, med ett nytt avsnitt **Hur vi träffades**. Rachel, som lades till förra året, visar fortfarande version 1 tills du tillämpar version 2 för henne. När du har valt version 2 i valvets inställningar utgår de du lägger till därefter från den.

## Varför det fungerar så

Vi tycker att inget ska ändras under fötterna på dig. En mall delas av många kontakter, och en ändring av den skulle annars ordna om alla deras sidor på en gång, kanske så att något du litade på döljs. Versioner gör varje ändring medveten, och låter dig se effekten på en person innan du flyttar de andra.

## Inget du har skrivit går förlorat

Att flytta en kontakt till en annan version raderar aldrig ett svar:

- **Före flytten** tar Monica en ögonblicksbild av kontakten, så att kontaktens **Versionshistorik** kan visa vilka versioner den har använt och föra tillbaka den till en tidigare.
- **Ett svar i ett fält som den nya versionen inte längre har** läggs åt sidan, det raderas inte. Det väntar under **Svar på frågor som inte längre ställs**, och kommer tillbaka av sig självt om fältet återkommer. @doc(contacts.edit) visar var du hittar de här svaren.

## Nästa steg

- @doc(templates.build-your-own, "Bygg din egen kontaktmall").
- @doc(templates.apply-new-version, "Flytta en kontakt till en ny version").

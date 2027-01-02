---
id: reminders.answer
title: Svara på en påminnelse
description: Tala om för Monica om du kom ihåg eller glömde när en påminnelses dag kommer, och hitta vad som är försenat eller på väg.
slug: svara-pa-en-paminnelse
section: paminnelser-och-notiser
last_updated: 2027-01-01
---

# Svara på en påminnelse

När en påminnelses dag kommer talar du om för Monica om du gjorde det som den handlade om. Ditt svar stänger det datumet, stoppar allt som fortfarande väntar på att skickas för det och sparas så att du över tid kan se vem du håller kontakten med.

## Var påminnelser väntar

Varje datum som en påminnelse infaller på väntar på ditt svar på tre ställen:

- **På kontaktens sida.** Panelen **Påminnelser** på fliken **Översikt** listar kontaktens datum, under **Alla**, **Försenad**, **I dag** och **Kommande**.
- **På kontaktens påminnelsesida.** Välj **Alla påminnelser om Chandler** längst ned i den panelen. Den lägger till en **Historik** över datum som redan besvarats och visar hur många av dem du kom ihåg och glömde under de senaste 12 månaderna.
- **I valvet.** I valvets sidofält väljer du **Påminnelser**. **På väg** listar alla datum som ännu återstår i valvet, med de försenade först. Under **Grupperad efter** väljer du **När den skickas** eller **Kontakt**.

::screenshot{label="Valvets skärm Påminnelser på fliken På väg, med en försenad påminnelse om Chandler Bing som visar Jag kom ihåg och Jag glömde, följd av de kommande påminnelserna" src="1-reminders.index.webp"}

Valvets **Påminnelser** har också två andra flikar. **Skickad** listar de påminnelser som redan levererats, och på vilken kanal. **Historik** listar de svar du gav.

## Fråga en assistent vad som är på väg

En assistent som är ansluten till Monica kan svara på samma fråga som valvets översikt i ett svep: ”Vad måste jag komma ihåg i dag och den här veckan i mitt valv Vänner?” Den listar vad som är försenat, vad som infaller i dag och vad som kommer de närmaste sju dagarna, för varje kontakt och grupp i valvet. Be om en längre period, upp till ett år, så tittar den längre fram.

För att bara fråga om födelsedagar säger du det: ”Vem fyller år i dag, och vem fyller snart år?” Assistenten hittar då också de födelsedagar som ingen bad om påminnelse för, och talar om vilken ålder varje person fyller när födelseåret är känt. En födelsedag som skrivits i ett fält markerat som känsligt förblir dold för en assistent.

Läs @doc(integrations.overview) för att ansluta en assistent. Ett skript kan ställa samma fråga via [API:et](/docs/api).

## Svara på ett datum

På datumet väljer du ett av de två svaren:

- **Jag kom ihåg**, om du gjorde det som påminnelsen handlade om. Du kan välja det från själva dagen.
- **Jag glömde**, om dagen gick förbi. Du kan välja det från dagen efter.

Monica säger **Sparat som ihågkommet** eller **Sparat som glömt** och flyttar datumet till historiken.

Ett svar är slutgiltigt. När du har besvarat ett datum kan du inte ändra svaret, och inget som fortfarande väntar på att skickas för det datumet går ut. Själva påminnelsen fortsätter: en årlig födelsedag kommer tillbaka nästa år, med ett nytt datum att svara på.

Ett datum som du lämnar obesvarat blir kvar under **Försenad**. Det hindrar inte de nästa datumen från att komma.

En påminnelse kan också skapa en uppgift varje gång den infaller, som @doc(tasks.overview) förklarar. Datumet och uppgiften stängs var för sig: att svara på datumet slutför inte uppgiften, och att slutföra uppgiften svarar inte på datumet.

## När en påminnelse upphör

En påminnelse kan upphöra av sig själv, och dess sida säger då varför:

- **Inget skickas medan posten är raderad.** Kontakten som den handlar om raderades.
- **Den här påminnelsen har inget datum att följa.** Den läste ett datum från ett fält, och datumet rensades. Skriv datumet igen på kontakten, med **Påminn mig om det här datumet** ikryssat, för att bygga en ny påminnelse.
- **Den här påminnelsen har inget fält att läsa.** Fältet som den läste togs bort från kontaktens mall. Sätt tillbaka fältet, så börjar påminnelsen om av sig själv.
- **Inget skickas medan uppgiften är stängd.** Öppna uppgiften igen, så kommer de datum som ännu återstår tillbaka.

## Nästa steg

- Läs @doc(reminders.how-they-work) för att veta exakt när en påminnelse når dig.
- @doc(reminders.create, "Skapa ytterligare en påminnelse").

---
id: troubleshoot.reminder-not-received
title: En påminnelse kom inte fram
description: Gå igenom kontrollerna i ordning, från påminnelsens datum och tidszon till dina kanaler, för att hitta varför den inte kom fram.
slug: en-paminnelse-kom-inte-fram
section: felsokning
last_updated: 2026-09-29
---

# En påminnelse kom inte fram

Gå igenom de här kontrollerna i ordning. Var och en säger var du ska titta. @doc(reminders.how-they-work) förklarar hela vägen från en påminnelse till din inkorg.

## 1. Finns påminnelsen och är den aktiv?

Öppna kontaktens sida och sedan **Alla påminnelser om …** längst ned i panelen **Påminnelser**. Öppna påminnelsen.

- **Dess sida säger att den är stoppad**, till exempel **Inget skickas medan posten är raderad** eller **Den här påminnelsen har inget datum att följa**. Dess kontakt raderades, eller datumet den läste rensades eller togs bort från mallen. @doc(reminders.answer) listar varje fall och vad du ska göra.
- **Datumet är inte listat än.** Monica planerar datumen för de kommande månaderna varje natt. En påminnelse du just lade till för en dag långt fram kanske inte visar sitt datum än.

## 2. Besvarades datumet redan?

När ett datum är markerat som **Jag kom ihåg** eller **Jag glömde** skickas ingenting mer för det. Titta i påminnelsens **Historik**.

## 3. Var det rätt dag och tid?

En påminnelse kommer fram på sin dag, vid sin lokala tid, i sin egen tidszon, och aldrig före. En påminnelse inställd på 09:00 i New York kommer fram 15:00 i Paris. Öppna påminnelsen med **Redigera** för att se dess **Tidszon**, som @doc(reminders.create) förklarar.

## 4. Är en kanal påslagen och fungerar den?

Öppna dina inställningar och välj **Aviseringar**.

- **Alla kanaler är avstängda.** Monica registrerar påminnelsen men skickar ingenting. Slå på en.
- **En kanal säger att den stängdes av.** Ingenting kom fram på den flera gånger i rad, så Monica slutade använda den och skickade e-post till dig. Åtgärda orsaken och slå på den igen. Se @doc(notifications.channels).
- **Välj Skicka ett test** på en kanal. Om testet kommer fram fungerar kanalen.

## 5. Skickades den?

Välj **Loggar** i dina inställningar och sedan **Skickade e-postmeddelanden**. Ett påminnelsemeddelande listas under påminnelsens formulering. Om det finns där ligger problemet mellan Monica och din inkorg: se @doc(troubleshoot.no-email).

Du kan också skicka en kopia till dig själv nu: välj **Mer** på påminnelsen i valvets **Påminnelser** och sedan **Skicka ett test till mig**.

## 6. Tysta timmar och en daglig sammanfattning

Om du ställde in tysta timmar eller en daglig sammanfattning via API:et kan en påminnelse vänta tills de tysta timmarna är över, eller komma fram i sammanfattningen vid den timme du valde.

## För den som driver instansen

Påminnelser kräver två saker som körs hela tiden:

- **Schemaläggaren**, varje minut. Den planerar datumen varje natt och skickar det som är aktuellt var femte minut.
- **En kökörare** som betjänar köerna `high` och `low`.

Om schemaläggaren inte körs skickas aldrig någon påminnelse, och testmeddelanden fungerar fortfarande, vilket gör det lätt att missa.

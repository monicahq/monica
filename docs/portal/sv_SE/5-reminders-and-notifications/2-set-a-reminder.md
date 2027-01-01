---
id: reminders.create
title: Skapa en påminnelse
description: Be Monica berätta om en person en dag och en tid du väljer, en gång eller enligt ett återkommande schema.
slug: skapa-en-paminnelse
section: paminnelser-och-notiser
last_updated: 2027-01-01
---

# Skapa en påminnelse

Be Monica berätta om något som rör en person, en dag du väljer, en gång eller om och om igen.

Säg att Joey har en audition nästa vecka och att du vill komma ihåg att fråga hur det gick. Du lägger till en påminnelse på Joeys sida, och Monica berättar det för dig på dagen.

En påminnelse som du lägger till här hör till en kontakt. En påminnelse om en uppgift läggs till av en assistent eller ett skript, som @doc(tasks.overview) förklarar. Monica berättar för dig på själva dagen, vid den tid du väljer, en gång på varje kanal som du har slagit på. Den skickar aldrig något i förväg.

## Födelsedagar och andra datum

Du behöver inte den här sidan för en födelsedag. När du skriver ett datum i en kontakts avsnitt, till exempel **Födelsedag**, kryssar du i **Påminn mig om det här datumet**, så bygger Monica påminnelsen utifrån själva datumet. @doc(start.first-contact) visar hur. En påminnelse som byggs så följer datumet: ändra födelsedagen, så flyttas påminnelsen med. Samma ruta finns under varje datum i en profil, till exempel ett husdjurs födelsedag: @doc(profiles.add) visar var.

Använd stegen nedan för allt annat.

## Lägg till en påminnelse

::::steps
:::step title="Öppna formuläret"
På Joeys sida väljer du fliken **Översikt**. I panelen **Påminnelser** väljer du **Lägg till**. Ett kort formulär öppnas i panelen.

För det fullständiga formuläret väljer du **Alla påminnelser om Joey** längst ned i panelen och sedan **Lägg till en påminnelse**.
:::

:::step title="Ange vad den handlar om"
Under **Vad det borde stå** (**Vad ska vi påminna dig om?** i det korta formuläret) skriver du `Fråga Joey hur provspelningen gick`. Det är texten i aviseringen du får.

::screenshot{label="Formuläret Lägg till en påminnelse, med Vad det borde stå, Datum, Lokal tid, Hur ofta och Tidszon" src="1-contacts.reminders.new.webp"}
:::

:::step title="Välj dag"
Under **Datum** väljer du den första dagen du vill få veta. Den kan inte ligga i det förflutna, och om du väljer i dag måste tiden du anger fortfarande ligga i framtiden.
:::

:::step title="Välj hur ofta"
Under **Hur ofta** (**Upprepa** i det korta formuläret) väljer du **En gång och inte mer**, **Varje vecka**, **Varje månad** eller **Varje år**. För en återkommande påminnelse anger **Med jämna mellanrum** intervallet: **Varje månad** med `3` ger besked var tredje månad.
:::

:::step title="Välj tid"
Under **Lokal tid** väljer du timmen då du vill få veta. Standardvärdet är 9:00. I det korta formuläret väljer du **Ändra** bredvid **Tid för avisering** för att se **Tid** och tidszonen.
:::

:::step title="Lägg till den"
Välj **Lägg till påminnelsen**, eller **Lägg till påminnelse** i det korta formuläret.
:::
::::

Monica säger **Påminnelsen har lagts till** och listar den i kontaktens panel **Påminnelser** och i valvets **Påminnelser**.

## Tidszoner

Varje påminnelse har en egen tidszon, satt till din när du lägger till den. Den behåller den zonen efteråt, även om du senare ändrar din egen tidszon eller reser. En påminnelse för 9:00 i New York kommer klockan 9:00 i New York, var du än befinner dig.

Välj en annan zon under **Tidszon** när dagen hör hemma någon annanstans, till exempel en väns födelsedag på andra sidan jorden.

## Ändra eller radera en påminnelse

På kontaktens påminnelsesida öppnar du påminnelsens meny och väljer **Redigera**. Du kan ändra allt i formuläret. Om du ändrar datumet, tiden, tidszonen eller hur ofta avbryts de datum som ännu återstår, och nya planeras utifrån det nya schemat. Svar som du redan gett behålls.

En påminnelse som byggts från ett datumfält har inget eget datum att redigera. Ändra i stället datumet i kontaktens avsnitt, eller kryssa ur **Påminn mig om det här datumet** för att stoppa den.

:::warning
Att radera en påminnelse stoppar den. Inget mer skickas, och datum som fortfarande väntar på svar tas bort. Svaren som du redan gett behålls. Påminnelsen väntar i 30 dagar i valvets papperskorg, där den kan återställas.
:::

För att radera den öppnar du påminnelsens meny och väljer **Radera** och sedan **Radera påminnelsen**.

## Prova innan dagen

För att se hur en påminnelse ser ut när den kommer öppnar du valvets **Påminnelser**, väljer **Mer** på påminnelsen och sedan **Skicka ett test till mig** och **Skicka den**. Monica skickar den till dig som e-post direkt. Inget annat ändras, och den riktiga kommer fortfarande på dagen.

## Nästa steg

- @doc(reminders.answer, "Svara på påminnelsen") när dagen kommer.
- @doc(notifications.channels, "Välj hur du får aviseringar").

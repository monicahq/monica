---
id: admin.configuration
title: Ändra instansinställningar från administratörsytan
description: Ändra en inställning på din instans från administratörsytan, återställ den till driftsättningens värde, läs varningarna och registrera Telegram-boten.
slug: andra-instansinstallningar
section: kora-din-egen-instans
last_updated: 2026-12-20
---

# Ändra instansinställningar från administratörsytan

Skärmen **Instansinställningar** låter dig ändra hur din instans beter sig utan terminal och utan omstart. Den här sidan visar hur du ändrar en inställning, hur du återställer den och vad skärmen berättar på vägen.

*För administratörer av en instans.*

Varje inställning på den här skärmen har också en miljövariabel. @doc(hosting.configuration) listar dem alla, med deras standardvärden. Använd skärmen när du vill ha en ändring nu, och miljön när du vill ha den nedskriven tillsammans med resten av din driftsättning.

## Öppna skärmen

Välj **Administratörsytan** i den övre listen och sedan **Instansinställningar**, under **Instans** i sidofältet. Om du inte ser **Administratörsytan** är du inte administratör än: se @doc(admin.first-administrator).

Inställningarna är sorterade i grupper: **Den här instansen**, **Konton**, **Inloggning**, **Inloggning via en extern leverantör**, **Påminnelser och aviseringar**, **Filer**, **API**, **Nyheter** och **Utgående tjänster**. Under dem kommer panelen **Telegram-bot** och, när det finns något i den, **Används inte längre**.

## Vad varje inställning visar

Varje inställning är en rad, med en mening som säger vad den avgör och ett fält med det värde som din instans följer nu. Bredvid dem finns:

- **Miljövariabel**: namnet på den variabel som ger värdet när ingen har ändrat det här, till exempel `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Återställ**: den här knappen finns bara när värdet har ändrats på den här skärmen. En inställning utan den körs fortfarande på driftsättningens värde.
- En mening som ”Den här instansen driftsattes med 5. Det värdet gäller inte längre.”, när det värde som sparats här skiljer sig från det i miljön.

## Ändra en inställning

Säg att inloggningslänkar går ut för fort för människorna på din instans. Som standard fungerar en länk i 5 minuter, och du vill ha 15.

::::steps
:::step title="Hitta inställningen"
Under **Inloggning** hittar du ”Hur länge en inloggningslänk går att använda.”
:::

:::step title="Skriv det nya värdet"
Ersätt värdet med `15` och välj sedan **Spara**. En inställning som är på eller av erbjuder **Ja** och **Nej** i stället för ett fält.
:::

:::step title="Bekräfta att det är du"
Ett kort som heter **Bekräfta att det är du** ber om ditt lösenord. Du kan också använda en passnyckel om du har en, eller välja **Skicka en länk för att bekräfta** för att få en länk via e-post. När du har bekräftat sparar Monica inställningen. Du får inte frågan igen på en liten stund.
:::
::::

Ändringen gäller för alla konton. Den styr från nästa sida som någon öppnar, och arbete i bakgrunden plockar upp den inom ungefär en minut. Arbete som redan pågick avslutas med det gamla värdet.

Monica avvisar ett värde som inte är rimligt och säger varför under fältet. Ett tal måste vara ett heltal på minst 1. Standardstorleken på en API-sida får inte vara större än dess största sida, och den kostnadsfria lagringsgränsen får inte vara större än den betalda.

## Återställ en inställning

Ett värde som sparats här går före miljövariabeln så länge det är lagrat. Att redigera miljön har ingen effekt på den inställningen förrän du tar bort det lagrade värdet.

För att ta bort det väljer du **Återställ**, sedan **Återställ den** och bekräftar att det är du. Instansen går tillbaka till det värde som dess driftsättning ger, och knappen **Återställ** försvinner.

## Hemligheter

En hemlighet, till exempel lösenordet till din e-postserver, visas aldrig igen. Fältet förblir tomt, och skärmen säger bara ”En hemlighet är angiven. Den visas aldrig igen.” eller ”Ingen hemlighet är angiven.”

För att byta en hemlighet skriver du den nya, till exempel `your-new-secret`, och sparar. Att spara ett tomt fält behåller hemligheten som den är. För att ta bort en hemlighet som är lagrad här väljer du **Rensa**, sedan **Rensa**. Om miljön ger en hemlighet använder instansen den igen.

## Inställningar du inte kan ändra här

En inställning som du inte kan ändra finns kvar på skärmen, med skälet under sig:

- ”Bestäms av driftsättningen av den här instansen.” Inställningen beskriver själva driftsättningen. Om instansen är egen driftad är den enda inställningen av det slaget, och bara miljön avgör den.
- ”Inte tillgänglig på den här servern, eftersom paketet inte är installerat.” Inställningen hör till något som kräver ett valfritt paket: Telegram, sms eller en av de externa inloggningsleverantörerna. Installera paketet först.

## Varningar före en riskfylld ändring

Några ändringar tar något ifrån någon. För dem visar det första klicket på **Spara** en varning, och du väljer **Spara** igen för att gå vidare.

| Ändring | Vad som händer |
| --- | --- |
| Att stänga av inloggningslänkar | Länkar som redan skickats via e-post slutar fungera, och den som har en behöver ett annat sätt att komma in. |
| Att öppna registreringen | Vem som helst som når instansen kan skapa ett konto tills du stänger den igen. |
| Att stänga av omdömen | Ingen kan längre dela eller ändra ett omdöme. |
| Att spara aviseringar i färre månader | Äldre aviseringar tas bort vid nästa städning, för gott. |
| Att spara obundna filer i färre dagar | Filer som lossades för längre sedan kan tas bort, och att återställa en post får dem inte längre tillbaka. |
| Att byta Telegram-botens token eller hemlighet | Telegram slutar nå instansen tills du registrerar boten igen. |

Telegram-varningen visas bara medan boten är registrerad och uppdaterad.

## Panelen Telegram-bot

Människor ansluter Telegram genom att prata med en bot, och Telegram för bara vidare vad de säger när det känner till adressen till din instans. Panelen **Telegram-bot** talar om den adressen för Telegram.

Panelen visar om boten är registrerad och sedan när, och **Adress som lämnats till Telegram**. Om något har ändrats sedan registreringen (instansens adress, botens token eller hemligheten) säger den att registreringen är föråldrad och ber dig registrera igen.

:::note
Telegram kräver paketet `laravel-notification-channels/telegram`, som Docker-avbilden inte innehåller. Utan det är de tre Telegram-inställningarna skrivskyddade och panelens knappar gör ingenting.
:::

1. Spara din bots token under **Utgående tjänster**.
2. Välj **Generera en hemlighet**. Monica lagrar en ny slumpmässig hemlighet, som Telegram använder för att bevisa sina anrop. Du ser den aldrig. Om en registrering bygger på den nuvarande hemligheten ber en varning dig välja **Generera en hemlighet** en andra gång.
3. Välj **Registrera hos Telegram** och bekräfta att det är du.

När **Registrera hos Telegram** inte är tillgängligt säger panelen vad som saknas: ”Ange bottens token först.”, ”Ange hemligheten först.”, eller att Telegram bara anropar en HTTPS-adress som går att nå från internet. Om botens adress är tom fyller registreringen i den utifrån vad Telegram rapporterar.

**Kontrollera hos Telegram** ändrar ingenting och behöver bara token. Den talar om vart Telegram skickar meddelanden nu (till den här instansen, någon annanstans eller ingenstans) och om den senaste leveransen misslyckades. Den kan inte bekräfta hemligheten, eftersom Telegram inte säger vilken det har.

## Värden som inte längre används

När en nyare version av Monica tar bort en inställning ligger ett värde som du sparade för den kvar, och ingenting läser det längre. Monica behåller det och listar det under **Används inte längre** med dess namn, så att en uppgradering aldrig tyst tar bort ett av dina beslut.

För att städa upp skärmen väljer du **Ta bort**, sedan **Ta bort den** och bekräftar att det är du. Det ändrar ingenting i hur instansen beter sig.

## Vad som registreras

Varje ändring, varje värde som återställs, varje värde som tas bort och varje registrering av boten skrivs i **Administratörslogg**. För en hemlighet säger loggen att den ändrades och aldrig vad den innehåller.

## Nästa steg

- @doc(hosting.configuration) för varje inställning och dess standardvärde.
- @doc(admin.flags) för att släppa en funktion som fortfarande byggs.
- @doc(admin.overview) för resten av administratörsytan.

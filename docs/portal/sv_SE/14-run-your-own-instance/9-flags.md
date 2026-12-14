---
id: admin.flags
title: Slå på och av flaggor
description: Lär dig vad en flagga är och slå på eller av en för alla konton eller för ett enskilt konto, från administratörsytan eller från kommandoraden.
slug: flaggor
section: kora-din-egen-instans
last_updated: 2026-12-05
---

# Slå på och av flaggor

En flagga håller en funktion som fortfarande byggs utom synhåll tills du slår på den. Den här sidan förklarar vad flaggor är och hur du slår om en för alla eller för ett konto.

*För administratörer av en instans.*

## Vad en flagga är

Vissa delar av Monica levereras innan de är färdiga. Var och en ligger bakom en flagga, och en flagga är av tills en administratör slår på den. Du kan pröva en funktion på ditt eget konto först och sedan ge den till alla när du litar på den.

:::note
På en ny instans är varje flagga utom `mcp-server` av för alla konton. De funktioner som ligger bakom de andra saknas för alla på din instans tills du slår på dem.
:::

En flagga handlar om beredskap och ingenting annat. Den beror aldrig på en plan, och den fungerar likadant på en egen driftad instans som överallt annars.

Flaggor är tillfälliga. När en funktion är färdig ger en ny version av Monica den till alla och dess flagga försvinner. Listan ändras därför från en version till nästa och kan vara tom. I skrivande stund innehåller den namn som `groups`, `carddav` och `vcard-export`. Ta dem bara som exempel.

## Vad människor ser när en flagga är av

Den vars flagga är av ser ingenting av funktionen: ingen menypost, ingen knapp, ingen sida. Monica visar den inte nedtonad.

Att stänga av en flagga raderar ingenting. Det som människor gjorde med funktionen sparas, och det kommer tillbaka när flaggan slås på igen.

## Öppna skärmen Funktionsflaggor

Välj **Administratörsytan** i den övre listen och sedan **Funktionsflaggor**, under **Instans** i sidofältet.

Skärmen listar varje flagga med dess namn. Under namnet säger en rad som ”På för 3 av 12 konton” hur många konton som har den. Ett märke säger **På för alla konton** eller **Av för alla konton**. Om skärmen säger **Ingen funktionsflagga är deklarerad** är varje funktion på din instans redan tillgänglig för alla.

## Slå om en flagga för alla konton

::::steps
:::step title="Välj flaggan"
Välj **Aktivera för alla konton** bredvid flaggan.
:::

:::step title="Läs vad det gör"
Ett kort säger vad som är på väg att hända. Välj **Aktivera den**.
:::

:::step title="Bekräfta att det är du"
Ange ditt lösenord, använd en passnyckel om du har en eller välj **Skicka en länk för att bekräfta**. Du får inte frågan igen på en liten stund.
:::
::::

Funktionen visas för alla konton från nästa sida som var och en öppnar. Konton som skapas senare har den också.

För att ta tillbaka den väljer du **Inaktivera för alla konton** och sedan **Inaktivera den**.

:::warning
Att inaktivera en flagga för alla konton tar bort funktionen för alla på en gång, från nästa sida de öppnar. Deras data sparas, men de kan inte nå den förrän flaggan är på igen.
:::

## Slå om en flagga för ett konto

Säg att Rachel Green bad om att få pröva en funktion före alla andra.

Öppna **Konton** i sidofältet och välj hennes konto (se @doc(admin.accounts)). I avsnittet **Funktionsflaggor** visar varje flagga **På** eller **Av** för det här kontot. Välj **Slå på** eller **Stäng av**. Ändringen gäller direkt, och den här ber inte om något lösenord.

Länken **Funktionsflaggor för alla konton** i det avsnittet tar dig tillbaka till huvudskärmen.

## Den senaste ändringen gäller

En flagga som slås om för ett konto gäller bara det kontot, tills någon slår om flaggan för alla konton. Att slå om för alla konton ersätter varje val som gjorts för ett enskilt konto, i båda riktningarna.

Till exempel slår du på `groups` för Rachel och sedan av för alla konton. Då förlorar Rachel den också. Slå på den för henne igen och bara hon har den.

## Från kommandoraden

Två kommandon gör detsamma från en terminal på servern. De ber inte om något lösenord.

`monica:list-flags` visar varje flagga, om den är på för alla konton och hur många konton som har den:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

En verklig instans listar fler flaggor än det här förkortade exemplet. Utan någon flagga alls svarar kommandot `No flag is declared.`

`monica:switch-flag` tar flaggans namn, sedan `on` eller `off` och sedan exakt ett av två alternativ: `--email=` med adressen till den person vars konto du menar, eller `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Kommandot vägrar en flagga som inte finns, en adress som ingen på instansen använder, ett annat tillstånd än `on` eller `off` och ett anrop med båda alternativen eller med inget av dem. Adressen matchas oavsett versaler.

## Omkopplaren för MCP-servern

En flagga är annorlunda: `mcp-server`. Den väntar inte på att bli färdig. Den är på från början och förblir i listan för gott. Det är ditt sätt att dra tillbaka MCP-servern, som låter AI-assistenter nå ett konto (se @doc(security.assistants)), från ett konto eller från alla.

När den är av för ett konto kan assistenter inte längre nå det kontot, ingen ny assistent kan anslutas och sidorna om MCP-servern är borta. De assistenter som redan är anslutna sparas, och personen kan läsa i sina säkerhetsinställningar att MCP-servern inte är tillgänglig just nu.

## Vad som registreras

Varje ändring skrivs i **Administratörslogg**, med flaggans namn och, för ett enskilt konto, personens namn. En ändring som görs från kommandoraden skrivs också där.

## Nästa steg

- @doc(admin.accounts) för att öppna ett konto och se dess flaggor.
- @doc(admin.configuration) för de inställningar som inte är flaggor.
- @doc(admin.overview) för resten av administratörsytan.

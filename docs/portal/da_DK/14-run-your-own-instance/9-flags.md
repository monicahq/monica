---
id: admin.flags
title: Slå flag til og fra
description: Lær, hvad et flag er, og slå et til eller fra for hver konto eller for én enkelt konto, fra administratorområdet eller fra kommandolinjen.
slug: flag
section: kor-din-egen-instans
last_updated: 2026-12-05
---

# Slå flag til og fra

Et flag holder en funktion, der stadig er under udvikling, ude af syne, indtil du slår den til. Denne side forklarer, hvad flag er, og hvordan du slår et til eller fra for alle eller for én konto.

*Til administratorer af en instans.*

## Hvad et flag er

Nogle dele af Monica udkommer, før de er færdige. Hver af dem ligger bag et flag, og et flag er slået fra, indtil en administrator slår det til. Du kan prøve en funktion på din egen konto først og derefter give den til alle, når du stoler på den.

:::note
På en ny instans er hvert flag undtagen `mcp-server` slået fra for hver konto. De funktioner, der ligger bag de andre, er fraværende for alle på din instans, indtil du slår dem til.
:::

Et flag handler om parathed og intet andet. Det afhænger aldrig af en plan, og det virker på en selvhostet instans på samme måde som alle andre steder.

Flag er midlertidige. Når en funktion er færdig, giver en ny version af Monica den til alle, og dens flag forsvinder. Listen ændrer sig derfor fra version til version, og den kan være tom. I skrivende stund rummer den navne som `groups`, `carddav` og `vcard-export`. Tag dem kun som eksempler.

## Hvad folk ser, når et flag er slået fra

Den, hvis flag er slået fra, ser intet af funktionen: intet menupunkt, ingen knap, ingen side. Monica viser den ikke nedtonet.

At slå et flag fra sletter intet. Alt, folk har lavet med funktionen, bevares, og det kommer tilbage, når flaget slås til igen.

## Åbn skærmen Funktionsflag

Vælg **Administratorområdet** i den øverste bjælke og derefter **Funktionsflag** under **Instans** i sidebjælken.

Skærmen opregner hvert flag ved dets navn. Under navnet siger en linje som »Til for 3 af 12 konti«, hvor mange konti der har det. Et mærke siger **Til for alle konti** eller **Fra for alle konti**. Hvis skærmen siger **Intet funktionsflag er erklæret**, er hver funktion på din instans allerede tilgængelig for alle.

## Slå et flag til for hver konto

::::steps
:::step title="Vælg flaget"
Vælg **Aktiver for alle konti** ud for flaget.
:::

:::step title="Læs, hvad det gør"
Et kort siger, hvad der er ved at ske. Vælg **Aktiver det**.
:::

:::step title="Bekræft, at det er dig"
Angiv din adgangskode, brug en adgangsnøgle, hvis du har en, eller vælg **Send mig et link til bekræftelse**. Du bliver ikke spurgt igen et stykke tid.
:::
::::

Funktionen vises for hver konto fra den næste side, hver person åbner. Konti, der oprettes senere, har den også.

For at tage den tilbage skal du vælge **Deaktiver for alle konti** og derefter **Deaktiver det**.

:::warning
At deaktivere et flag for hver konto fjerner funktionen for alle på én gang, fra den næste side de åbner. Deres data bevares, men de kan ikke nå dem, før flaget er slået til igen.
:::

## Slå et flag til for én konto

Sig, at Rachel Green bad om at prøve en funktion før alle andre.

Åbn **Konti** i sidebjælken, og vælg hendes konto (se @doc(admin.accounts)). I afsnittet **Funktionsflag** viser hvert flag **Til** eller **Fra** for denne konto. Vælg **Slå til** eller **Slå fra**. Ændringen gælder med det samme, og denne beder ikke om en adgangskode.

Linket **Funktionsflag for alle konti** i det afsnit fører dig tilbage til hovedskærmen.

## Den seneste omstilling gælder

Et flag, der er slået til eller fra for én konto, gælder kun for den konto, indtil nogen slår flaget til eller fra for hver konto. At slå til eller fra for hver konto erstatter hvert valg, der er truffet for en enkelt konto, i begge retninger.

For eksempel slår du `groups` til for Rachel og derefter fra for hver konto. Rachel mister det også. Slå det til for hende igen, og hun alene har det.

## Fra kommandolinjen

To kommandoer gør det samme fra en terminal på serveren. De beder ikke om en adgangskode.

`monica:list-flags` viser hvert flag, om det er slået til for hver konto, og hvor mange konti der har det:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

En rigtig instans opregner flere flag end dette forkortede eksempel. Uden noget flag overhovedet svarer kommandoen `No flag is declared.`

`monica:switch-flag` tager flagets navn, derefter `on` eller `off`, derefter præcis én af to indstillinger: `--email=` med adressen på den person, hvis konto du mener, eller `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Kommandoen afviser et flag, der ikke findes, en adresse, ingen bruger på instansen, en anden tilstand end `on` eller `off` og et kald med begge indstillinger eller ingen af dem. Adressen matches uanset store og små bogstaver.

## Omskifteren for MCP-serveren

Ét flag er anderledes: `mcp-server`. Det venter ikke på at blive færdigt. Det er slået til fra begyndelsen og bliver på listen for altid. Det er din måde at trække MCP-serveren tilbage på, som lader AI-assistenter nå en konto (se @doc(security.assistants)), fra én konto eller fra alle.

Når det er slået fra for en konto, kan assistenter ikke længere nå den konto, ingen ny assistent kan forbindes, og siderne om MCP-serveren er væk. De assistenter, der allerede er forbundet, bevares, og personen læser i sine sikkerhedsindstillinger, at MCP-serveren er utilgængelig for nu.

## Hvad der registreres

Hver omstilling skrives i **Administratorlog** med flagets navn og, for en enkelt konto, personens navn. En omstilling, der er foretaget fra kommandolinjen, skrives også dér.

## Næste skridt

- @doc(admin.accounts) for at åbne en konto og se dens flag.
- @doc(admin.configuration) for de indstillinger, der ikke er flag.
- @doc(admin.overview) for resten af administratorområdet.

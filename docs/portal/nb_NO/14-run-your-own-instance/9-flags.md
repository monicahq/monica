---
id: admin.flags
title: Slå funksjonsflagg av og på
description: Lær hva et funksjonsflagg er, og slå ett av eller på for alle kontoer eller for én enkelt konto, fra administratorområdet eller fra kommandolinjen.
slug: funksjonsflagg
section: kjor-din-egen-instans
last_updated: 2026-12-05
---

# Slå funksjonsflagg av og på

Et funksjonsflagg holder en funksjon som fortsatt er under bygging, ute av syne helt til du slår den på. Denne siden forklarer hva funksjonsflagg er, og hvordan du slår ett om for alle eller for én konto.

*For administratorer av en instans.*

## Hva et funksjonsflagg er

Noen deler av Monica leveres før de er ferdige. Hver av dem ligger bak et flagg, og et flagg er av helt til en administrator slår det på. Du kan prøve en funksjon på din egen konto først, og deretter gi den til alle når du stoler på den.

:::note
På en ny instans er hvert flagg unntatt `mcp-server` av for hver konto. Funksjonene bak de andre er borte for alle på instansen din helt til du slår dem på.
:::

Et flagg handler om modenhet og ingenting annet. Det avhenger aldri av en plan, og det virker likt på en selvhostet instans som overalt ellers.

Flagg er midlertidige. Når en funksjon er ferdig, gir en ny versjon av Monica den til alle, og flagget forsvinner. Listen endrer seg derfor fra versjon til versjon, og den kan være tom. Når dette skrives, inneholder den navn som `groups`, `carddav` og `vcard-export`. Ta dem bare som eksempler.

## Hva folk ser når et flagg er av

Den som har flagget av, ser ingenting av funksjonen: ingen menyoppføring, ingen knapp, ingen side. Monica viser den ikke nedtonet.

Å slå et flagg av sletter ingenting. Alt folk har laget med funksjonen, beholdes, og det kommer tilbake når flagget slås på igjen.

## Åpne skjermbildet Funksjonsflagg

Velg **Administratorområdet** i toppfeltet, og deretter **Funksjonsflagg**, under **Instans** i sidefeltet.

Skjermbildet lister hvert flagg med navnet. Under navnet sier en linje som «På for 3 av 12 kontoer» hvor mange kontoer som har det. Et merke sier **På for alle kontoer** eller **Av for alle kontoer**. Hvis skjermbildet sier **Ingen funksjonsflagg er deklarert**, er hver funksjon på instansen din allerede tilgjengelig for alle.

## Slå et flagg på for alle kontoer

::::steps
:::step title="Velg flagget"
Velg **Aktiver for alle kontoer** ved siden av flagget.
:::

:::step title="Les hva det gjør"
Et kort sier hva som er i ferd med å skje. Velg **Aktiver det**.
:::

:::step title="Bekreft at det er deg"
Oppgi passordet ditt, bruk en passnøkkel hvis du har en, eller velg **Send meg en lenke for å bekrefte**. Du blir ikke spurt igjen på en liten stund.
:::
::::

Funksjonen vises for hver konto fra neste side hver person åpner. Kontoer som opprettes senere, har den også.

For å ta den tilbake velger du **Deaktiver for alle kontoer**, deretter **Deaktiver det**.

:::warning
Å deaktivere et flagg for alle kontoer fjerner funksjonen for alle på en gang, fra neste side de åpner. Dataene deres beholdes, men de kommer ikke til dem før flagget er på igjen.
:::

## Slå et flagg om for én konto

La oss si at Rachel Green ba om å få prøve en funksjon før alle andre.

Åpne **Kontoer** i sidefeltet og velg kontoen hennes (se @doc(admin.accounts)). I delen **Funksjonsflagg** viser hvert flagg **På** eller **Av** for denne kontoen. Velg **Slå på** eller **Slå av**. Endringen er umiddelbar, og denne ber ikke om passord.

Lenken **Funksjonsflagg for alle kontoer** i den delen tar deg tilbake til hovedskjermbildet.

## Den siste endringen gjelder

Et flagg som er slått om for én konto, gjelder bare den kontoen, helt til noen slår flagget om for alle kontoer. Å slå om for alle kontoer erstatter hvert valg som er gjort for en enkelt konto, i begge retninger.

For eksempel slår du `groups` på for Rachel, og deretter av for alle kontoer. Rachel mister det også. Slå det på for henne igjen, og bare hun har det.

## Fra kommandolinjen

To kommandoer gjør det samme fra en terminal på serveren. De ber ikke om passord.

`monica:list-flags` viser hvert flagg, om det er på for alle kontoer, og hvor mange kontoer som har det:

```
$ php artisan monica:list-flags
groups: off for every account, on for 1 of 12 accounts
mcp-server: on for every account, on for 12 of 12 accounts
Flags declared: 2.
```

En ekte instans lister flere flagg enn dette forkortede eksempelet. Uten noe flagg i det hele tatt svarer kommandoen `No flag is declared.`

`monica:switch-flag` tar navnet på flagget, deretter `on` eller `off`, og deretter nøyaktig ett av to valg: `--email=` med adressen til personen du mener kontoen til, eller `--every-account`.

```
$ php artisan monica:switch-flag groups on --email=rachel.green@fortunata.example
groups is now on for Rachel Green.

$ php artisan monica:switch-flag groups off --every-account
groups is now off for every account.
```

Kommandoen avviser et flagg som ikke finnes, en adresse ingen bruker på instansen, en annen tilstand enn `on` eller `off`, og et kall med begge valgene eller med ingen. Adressen sammenlignes uavhengig av store og små bokstaver.

## Bryteren for MCP-serveren

Ett flagg er annerledes: `mcp-server`. Det venter ikke på å bli ferdig. Det er på fra starten, og det blir stående i listen for godt. Det er din måte å trekke tilbake MCP-serveren, som lar KI-assistenter nå en konto (se @doc(security.assistants)), fra én konto eller fra alle.

Når det er av for en konto, kan ikke assistenter lenger nå den kontoen, ingen ny assistent kan kobles til, og sidene om MCP-serveren er borte. Assistentene som allerede er tilkoblet, beholdes, og personen leser i sikkerhetsinnstillingene sine at MCP-serveren er utilgjengelig for øyeblikket.

## Hva som registreres

Hver endring av et flagg skrives i **Administratorlogg**, med navnet på flagget og, for en enkelt konto, navnet på personen. En endring gjort fra kommandolinjen skrives der også.

## Neste steg

- @doc(admin.accounts) for å åpne en konto og se flaggene dens.
- @doc(admin.configuration) for innstillingene som ikke er flagg.
- @doc(admin.overview) for resten av administratorområdet.

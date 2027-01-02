---
id: admin.configuration
title: Endre instansinnstillinger fra administratorområdet
description: Endre en innstilling på instansen din fra administratorområdet, sett den tilbake til verdien fra utrullingen, les advarslene og registrer Telegram-boten.
slug: endre-instansinnstillinger
section: kjor-din-egen-instans
last_updated: 2026-12-20
---

# Endre instansinnstillinger fra administratorområdet

Skjermbildet **Instansinnstillinger** lar deg endre hvordan instansen din oppfører seg, uten terminal og uten omstart. Denne siden viser hvordan du endrer en innstilling, hvordan du setter den tilbake, og hva skjermbildet forteller deg underveis.

*For administratorer av en instans.*

Hver innstilling på dette skjermbildet har også en miljøvariabel. @doc(hosting.configuration) lister dem alle, med standardverdiene. Bruk skjermbildet når du vil ha en endring nå, og miljøet når du vil ha den skrevet ned sammen med resten av utrullingen din.

## Åpne skjermbildet

Velg **Administratorområdet** i toppfeltet, og deretter **Instansinnstillinger**, under **Instans** i sidefeltet. Hvis du ikke ser **Administratorområdet**, er du ikke administrator ennå: se @doc(admin.first-administrator).

Innstillingene er sortert i grupper: **Denne instansen**, **Kontoer**, **Innlogging**, **Innlogging via en ekstern leverandør**, **Påminnelser og varsler**, **Filer**, **API**, **Nyheter** og **Utgående tjenester**. Under dem kommer panelet **Telegram-bot** og, når det er noe i den, **Ikke lenger i bruk**.

## Hva hver innstilling viser

Hver innstilling er én linje, med en setning som sier hva den bestemmer, og et felt med verdien instansen følger nå. Ved siden av dem står:

- **Miljøvariabel**: navnet på variabelen som gir verdien når ingen har endret den her, for eksempel `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Tilbakestill**: denne knappen er der bare når verdien ble endret på dette skjermbildet. En innstilling uten den kjører fortsatt på verdien fra utrullingen.
- En setning som «Denne instansen ble rullet ut med 5. Den verdien gjelder ikke lenger.», når verdien som er lagret her, avviker fra den i miljøet.

## Endre en innstilling

La oss si at innloggingslenker utløper for fort for folk på instansen din. Som standard virker en lenke i 5 minutter, og du vil ha 15.

::::steps
:::step title="Finn innstillingen"
Under **Innlogging** finner du «Hvor lenge en innloggingslenke kan brukes.»
:::

:::step title="Skriv den nye verdien"
Bytt ut verdien med `15`, og velg deretter **Lagre**. En innstilling som er på eller av, tilbyr **Ja** og **Nei** i stedet for et felt.
:::

:::step title="Bekreft at det er deg"
Et kort som heter **Bekreft at det er deg** ber om passordet ditt. Du kan også bruke en passnøkkel hvis du har en, eller velge **Send meg en lenke for å bekrefte** for å få en lenke på e-post. Når du har bekreftet, lagrer Monica innstillingen. Du blir ikke spurt igjen på en liten stund.
:::
::::

Endringen gjelder for hver konto. Den styrer fra neste side noen åpner, og bakgrunnsarbeid fanger den opp innen omtrent ett minutt. Arbeid som allerede kjørte, blir ferdig med den gamle verdien.

Monica avviser en verdi som ikke gir mening, og sier hvorfor under feltet. Et tall må være et helt tall på minst 1. Standard sidestørrelse for API-et kan ikke være større enn den største siden, og den gratis lagringsgrensen kan ikke være høyere enn den betalte.

## Sett en innstilling tilbake

En verdi som er lagret her, går foran miljøvariabelen så lenge den er lagret. Å redigere miljøet har ingen virkning på den innstillingen før du fjerner den lagrede verdien.

For å fjerne den velger du **Tilbakestill**, deretter **Tilbakestill den**, og bekrefter at det er deg. Instansen går tilbake til verdien utrullingen gir, og knappen **Tilbakestill** forsvinner.

## Hemmeligheter

En hemmelighet, for eksempel passordet til e-postserveren din, vises aldri igjen. Feltet blir stående tomt, og skjermbildet sier bare «En hemmelighet er angitt. Den vises aldri igjen.» eller «Ingen hemmelighet er angitt.»

For å bytte ut en hemmelighet skriver du den nye, for eksempel `your-new-secret`, og lagrer. Å lagre et tomt felt beholder hemmeligheten som den er. For å fjerne en hemmelighet som er lagret her, velger du **Tøm**, deretter **Tøm** en gang til. Hvis miljøet gir en hemmelighet, bruker instansen den igjen.

## Innstillinger du ikke kan endre her

En innstilling du ikke kan endre, blir stående på skjermbildet, med grunnen under:

- «Fastsatt av utrullingen av denne instansen.» Innstillingen beskriver selve utrullingen. Om instansen er selvhostet, er den eneste innstillingen av denne typen, og bare miljøet avgjør den.
- «Ikke tilgjengelig på denne serveren, fordi pakken ikke er installert.» Innstillingen hører til noe som trenger en valgfri pakke: Telegram, tekstmeldinger eller en av de eksterne innloggingsleverandørene. Installer pakken først.

## Advarsler før en risikabel endring

Noen få endringer tar noe bort. For dem viser første klikk på **Lagre** en advarsel, og du velger **Lagre** igjen for å gå videre.

| Endring | Hva som skjer |
| --- | --- |
| Å slå av innloggingslenker | Lenker som allerede er sendt på e-post, slutter å virke, og den som har en, trenger en annen måte inn. |
| Å åpne registrering | Alle som når instansen, kan opprette en konto helt til du stenger den igjen. |
| Å slå av omtaler | Ingen kan lenger dele eller endre en omtale. |
| Å beholde varsler i færre måneder | Eldre varsler fjernes ved neste opprydding, for godt. |
| Å beholde frakoblede filer i færre dager | Filer som ble frakoblet for lenger siden, kan fjernes, og å gjenopprette en post henter dem ikke lenger tilbake. |
| Å bytte token eller hemmelighet for Telegram-boten | Telegram når ikke lenger instansen før du registrerer boten på nytt. |

Telegram-advarselen vises bare mens boten er registrert og oppdatert.

## Panelet Telegram-bot

Folk kobler til Telegram ved å snakke med en bot, og Telegram sender bare videre det de sier når det kjenner adressen til instansen din. Panelet **Telegram-bot** forteller Telegram den adressen.

Panelet viser om boten er registrert og siden når, og **Adresse oppgitt til Telegram**. Hvis noe har endret seg siden registreringen (adressen til instansen, bot-tokenet eller hemmeligheten), sier det at registreringen er utdatert og ber deg registrere på nytt.

:::note
Telegram trenger pakken `laravel-notification-channels/telegram`, som Docker-imaget ikke har med. Uten den er de tre Telegram-innstillingene skrivebeskyttet, og knappene i panelet gjør ingenting.
:::

1. Under **Utgående tjenester** lagrer du tokenet til boten din.
2. Velg **Generer en hemmelighet**. Monica lagrer en ny tilfeldig hemmelighet, som Telegram bruker for å bevise kallene sine. Du ser den aldri. Hvis en registrering bygger på den gjeldende hemmeligheten, ber en advarsel deg velge **Generer en hemmelighet** én gang til.
3. Velg **Registrer hos Telegram** og bekreft at det er deg.

Når **Registrer hos Telegram** ikke er tilgjengelig, sier panelet hva som mangler: «Angi tokenet til boten først.», «Angi hemmeligheten først.», eller at Telegram bare kaller en HTTPS-adresse det kan nå fra internett. Hvis adressen til boten er tom, fyller registreringen den ut fra det Telegram melder.

**Sjekk hos Telegram** endrer ingenting og trenger bare tokenet. Den forteller deg hvor Telegram sender meldinger nå (til denne instansen, et annet sted eller ingen steder) og om den siste leveringen mislyktes. Den kan ikke bekrefte hemmeligheten, fordi Telegram ikke sier hvilken det har.

## Verdier som ikke lenger er i bruk

Når en nyere versjon av Monica fjerner en innstilling, blir en verdi du lagret for den, liggende, og ingenting leser den lenger. Monica beholder den og lister den under **Ikke lenger i bruk** med navnet, slik at en oppgradering aldri fjerner en av avgjørelsene dine i det stille.

For å rydde opp på skjermbildet velger du **Fjern**, deretter **Fjern den**, og bekrefter at det er deg. Det endrer ingenting i hvordan instansen oppfører seg.

## Hva som registreres

Hver endring, hver verdi som settes tilbake, hver verdi som fjernes og hver registrering av boten skrives i **Administratorlogg**. For en hemmelighet sier loggen at den ble endret, og aldri hva den inneholder.

## Neste steg

- @doc(hosting.configuration) for hver innstilling og standardverdien.
- @doc(admin.flags) for å frigi en funksjon som fortsatt er under bygging.
- @doc(admin.overview) for resten av administratorområdet.

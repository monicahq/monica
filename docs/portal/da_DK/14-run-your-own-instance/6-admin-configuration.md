---
id: admin.configuration
title: Ændr instansindstillinger fra administratorområdet
description: Ændr en indstilling på din instans fra administratorområdet, gendan den til installationens værdi, læs advarslerne, og registrér Telegram-botten.
slug: andr-instansindstillinger
section: kor-din-egen-instans
last_updated: 2026-12-20
---

# Ændr instansindstillinger fra administratorområdet

Skærmen **Instansindstillinger** lader dig ændre, hvordan din instans opfører sig, uden en terminal og uden en genstart. Denne side viser, hvordan du ændrer en indstilling, hvordan du gendanner den, og hvad skærmen fortæller dig undervejs.

*Til administratorer af en instans.*

Hver indstilling på denne skærm har også en miljøvariabel. @doc(hosting.configuration) opregner dem alle med deres standardværdier. Brug skærmen, når du vil have en ændring nu, og miljøet, når du vil have den skrevet ned sammen med resten af din installation.

## Åbn skærmen

Vælg **Administratorområdet** i den øverste bjælke og derefter **Instansindstillinger** under **Instans** i sidebjælken. Hvis du ikke ser **Administratorområdet**, er du ikke administrator endnu: se @doc(admin.first-administrator).

Indstillingerne er sorteret i grupper: **Denne instans**, **Konti**, **Login**, **Login via en ekstern udbyder**, **Påmindelser og notifikationer**, **Filer**, **API**, **Nyheder** og **Udgående tjenester**. Under dem kommer panelet **Telegram-bot** og, når der er noget i det, **Bruges ikke længere**.

## Hvad hver indstilling viser

Hver indstilling er én linje med en sætning, der siger, hvad den afgør, og et felt med den værdi, din instans følger nu. Ved siden af dem:

- **Miljøvariabel**: navnet på den variabel, der leverer værdien, når ingen har ændret den her, for eksempel `MONICA_MAGIC_LINK_DURATION_MINUTES`.
- **Gendan**: denne knap er der kun, når værdien blev ændret på denne skærm. En indstilling uden den kører stadig på installationens værdi.
- En sætning som »Denne instans blev installeret med 5. Den værdi gælder ikke længere.«, når den værdi, der er gemt her, adskiller sig fra den i miljøet.

## Ændr en indstilling

Sig, at login-links udløber for hurtigt for de personer, der er på din instans. Som standard virker et link i 5 minutter, og du vil have 15.

::::steps
:::step title="Find indstillingen"
Find »Hvor længe et loginlink kan bruges.« under **Login**.
:::

:::step title="Skriv den nye værdi"
Erstat værdien med `15`, og vælg derefter **Gem**. En indstilling, der er slået til eller fra, tilbyder **Ja** og **Nej** i stedet for et felt.
:::

:::step title="Bekræft, at det er dig"
Et kort med navnet **Bekræft, at det er dig** beder om din adgangskode. Du kan også bruge en adgangsnøgle, hvis du har en, eller vælge **Send mig et link til bekræftelse** for at få et link på e-mail. Når du har bekræftet, gemmer Monica indstillingen. Du bliver ikke spurgt igen et stykke tid.
:::
::::

Ændringen gælder for hver konto. Den styrer fra den næste side, nogen åbner, og arbejde i baggrunden henter den inden for omkring et minut. Arbejde, der allerede kørte, bliver færdigt med den gamle værdi.

Monica afviser en værdi, der ikke giver mening, og siger hvorfor under feltet. Et tal skal være et helt tal på mindst 1. API’ets standardsidestørrelse kan ikke være over dets største side, og den gratis lagergrænse kan ikke være over den betalte.

## Gendan en indstilling

En værdi, der er gemt her, går forud for miljøvariablen, så længe den er gemt. At redigere miljøet har ingen virkning på den indstilling, før du fjerner den gemte værdi.

For at fjerne den skal du vælge **Gendan** og derefter **Gendan den** og bekræfte, at det er dig. Instansen vender tilbage til den værdi, dens installation leverer, og knappen **Gendan** forsvinder.

## Hemmeligheder

En hemmelighed, for eksempel din mailservers adgangskode, vises aldrig igen. Feltet forbliver tomt, og skærmen siger kun »En hemmelighed er angivet. Den vises aldrig igen.« eller »Der er ikke angivet nogen hemmelighed.«

For at erstatte en hemmelighed skal du skrive den nye, for eksempel `your-new-secret`, og gemme. At gemme et tomt felt lader hemmeligheden være, som den er. For at fjerne en hemmelighed, der er gemt her, skal du vælge **Ryd** og derefter **Ryd**. Hvis miljøet leverer en hemmelighed, bruger instansen igen den.

## Indstillinger, du ikke kan ændre her

En indstilling, du ikke kan ændre, bliver stående på skærmen med årsagen under sig:

- »Fastlagt af installationen af denne instans.« Indstillingen beskriver selve installationen. Om instansen er selvhostet, er den ene indstilling af den slags, og kun miljøet afgør den.
- »Ikke tilgængelig på denne server, fordi pakken ikke er installeret.« Indstillingen hører til noget, der kræver en valgfri pakke: Telegram, sms’er eller en af de eksterne loginudbydere. Installér pakken først.

## Advarsler før en risikabel ændring

Nogle få ændringer tager noget væk. For dem viser det første klik på **Gem** en advarsel, og du vælger **Gem** igen for at fortsætte.

| Ændring | Hvad der sker |
| --- | --- |
| At slå login-links fra | Links, der allerede er sendt på e-mail, holder op med at virke, og den, der har et, har brug for en anden vej ind. |
| At åbne registrering | Enhver, der kan nå instansen, kan oprette en konto, indtil du lukker den igen. |
| At slå udtalelser fra | Ingen kan længere dele eller redigere en udtalelse. |
| At beholde notifikationer i færre måneder | Ældre notifikationer fjernes ved næste oprydning, for altid. |
| At beholde ikke-tilknyttede filer i færre dage | Filer, der blev frigjort for længere tid siden, kan fjernes, og at gendanne en post henter dem ikke længere tilbage. |
| At udskifte Telegram-bottens token eller hemmelighed | Telegram holder op med at nå instansen, indtil du registrerer botten igen. |

Telegram-advarslen vises kun, mens botten er registreret og ajour.

## Panelet Telegram-bot

Folk forbinder Telegram ved at tale med en bot, og Telegram giver kun det, de siger, videre, når det kender din instans’ adresse. Panelet **Telegram-bot** fortæller Telegram den adresse.

Panelet viser, om botten er registreret og siden hvornår, og **Adresse opgivet til Telegram**. Hvis noget er ændret siden registreringen (instansens adresse, bottens token eller hemmeligheden), siger det, at registreringen er forældet, og beder dig registrere igen.

:::note
Telegram kræver pakken `laravel-notification-channels/telegram`, som Docker-billedet ikke indeholder. Uden den er de tre Telegram-indstillinger skrivebeskyttede, og panelets knapper gør intet.
:::

1. Gem tokenet til din bot under **Udgående tjenester**.
2. Vælg **Generér en hemmelighed**. Monica gemmer en ny tilfældig hemmelighed, som Telegram bruger til at bevise sine kald. Du ser den aldrig. Hvis en registrering bygger på den nuværende hemmelighed, beder en advarsel dig vælge **Generér en hemmelighed** en gang til.
3. Vælg **Registrér hos Telegram**, og bekræft, at det er dig.

Når **Registrér hos Telegram** ikke er tilgængelig, siger panelet, hvad der mangler: »Angiv bottens token først.«, »Angiv hemmeligheden først.«, eller at Telegram kun kalder en HTTPS-adresse, det kan nå fra internettet. Hvis bottens adresse er tom, udfylder registreringen den ud fra det, Telegram melder tilbage.

**Tjek hos Telegram** ændrer intet og kræver kun tokenet. Det fortæller dig, hvor Telegram sender beskeder nu (til denne instans, et andet sted eller ingen steder), og om den seneste levering mislykkedes. Det kan ikke bekræfte hemmeligheden, fordi Telegram ikke siger, hvilken det har.

## Værdier, der ikke længere bruges

Når en nyere version af Monica opgiver en indstilling, bliver en værdi, du gemte for den, stående, og intet læser den mere. Monica beholder den og opregner den under **Bruges ikke længere** med sit navn, så en opgradering aldrig stiltiende fjerner en af dine beslutninger.

For at rydde op på skærmen skal du vælge **Fjern** og derefter **Fjern den** og bekræfte, at det er dig. Det ændrer intet i, hvordan instansen opfører sig.

## Hvad der registreres

Hver ændring, hver gendannet værdi, hver fjernet værdi og hver registrering af botten skrives i **Administratorlog**. For en hemmelighed siger loggen, at den ændrede sig, og aldrig hvad den rummer.

## Næste skridt

- @doc(hosting.configuration) for hver indstilling og dens standardværdi.
- @doc(admin.flags) for at frigive en funktion, der stadig er under udvikling.
- @doc(admin.overview) for resten af administratorområdet.

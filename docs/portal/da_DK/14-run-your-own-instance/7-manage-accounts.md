---
id: admin.accounts
title: Administrer konti
description: Find en konto fra administratorområdet, ændr dens lagergrænse eller livstidsadgang, stop dens ejers login, slå et flag til for den, eller slet den for altid.
slug: administrer-konti
section: kor-din-egen-instans
last_updated: 2026-12-05
---

# Administrer konti

Fra administratorområdet kan du finde enhver konto på din instans og handle på den. Denne side gennemgår, hvad du kan gøre, og hvad det ændrer for den person, kontoen tilhører.

*Til administratorer af en instans.*

Du ser, hvad en konto er, aldrig hvad der er i dens bokse. @doc(admin.overview) forklarer den grænse. Alt, hvad du gør her, skrives i administratorloggen under dit navn.

## Find en konto

Vælg **Konti** i administratorområdet. Listen viser hver konto, nyeste først, 20 på en side som standard. Hver række angiver personens navn og adresse, den dag de tilmeldte sig, og »deaktiveret« eller »slettet«, når det gælder.

Skriv en del af en adresse eller et navn i **Adresse eller navn**, og vælg derefter **Slå op**. Du kan indsnævre listen yderligere:

- **Tilstand**: konti, der kan logge ind, deaktiverede, dem hvis person blev slettet, eller dem uden nogen på.
- **Tilmeldt**: de seneste 7 dage, 30 dage eller 12 måneder.
- **Funktionsflag**: konti, et givet flag er slået til for.
- **Adgang**: hvordan kontoen har det fulde produkt. Dette filter findes ikke på en selvhostet instans, som ikke fakturerer nogen.

**Ryd** henter hele listen tilbage. Vælg et navn for at åbne kontoen.

## Læs kontoens side

**Kontoen** viser, hvornår den blev oprettet, hvor mange bokse og kontakter den rummer, og hvor den kører. **Personen** viser deres navn, deres adresse og om den er bekræftet, hvordan de logger ind, om tofaktorgodkendelse er slået til, og hvornår de sidst loggede ind.

På en instans, der fakturerer folk, tilføjer et panel **Betaling**, hvad kontoen betaler for. En selvhostet instans viser det ikke.

:::note
En instans regnes kun som selvhostet, når `MONICA_SELF_HOSTED` er slået til, og som standard er den slået fra. Indtil du slår den til, måler din instans lagerplads og viser betalingsskærmene. Se @doc(hosting.configuration).
:::

Når kontoen er din egen, siger en meddelelse det. Du kan ændre din egen lagergrænse og livstidsadgang, men du kan ikke deaktivere eller slette dig selv herfra.

## Ændr lagergrænsen

Under **Grænser og adgang** viser rækken **Lagerplads**, hvor meget kontoen rummer, og dens grænse, hvis den har en.

::::steps
:::step title="Åbn formularen"
Vælg **Skift grænse**.
:::

:::step title="Skriv grænsen"
Skriv den nye grænse i **Grænse i byte**. Lad feltet stå tomt for slet ingen grænse.
:::

:::step title="Gem"
Vælg **Gem grænsen**.
:::
::::

En grænse under det, kontoen allerede rummer, sletter intet. Den afviser den næste upload, indtil kontoen igen er under grænsen. @doc(reference.limits) opregner de grænser, en konto starter med.

På en selvhostet instans måles ingen konto. Rækken viser »ingen grænse«, og selvom knappen er der, bliver et tal, du gemmer, ikke anvendt.

## Giv eller træk livstidsadgang tilbage

Livstidsadgang giver en konto det fulde produkt uden betaling og uden faktura, som om engangskøbet var foretaget.

Vælg **Giv livstidsadgang** i rækken **Livstidsadgang** og derefter **Giv den**. Det gælder med det samme.

For at tage den tilbage skal du vælge **Træk livstidsadgangen tilbage** og derefter **Træk den tilbage**. Kontoen vender tilbage til den gratis plan. Hvis adgangen var købt, bliver ordren stående i optegnelsen, markeret som refunderet. Intet slettes.

På en selvhostet instans gælder den gratis plans grænser for ingen, så knapperne er der, men at give adgang ændrer intet for personen.

## Deaktivér en konto

At deaktivere stopper en persons brug af Monica uden at slette noget. Brug det, når du skal lukke nogen ude og måske vil lukke dem ind igen.

:::warning
At deaktivere lukker personen ude med det samme, på hver enhed og gennem hver nøgle. Intet slettes, og du kan fortryde det når som helst.
:::

Vælg **Deaktiver kontoen** under **Deaktiver denne konto** og derefter **Deaktiver personen**. Fra det øjeblik gælder:

- De kan ikke logge ind, hverken med en adgangskode, et link sendt på e-mail, en adgangsnøgle eller en udbyder som Google.
- En session, de har åben, stopper ved deres næste klik og sender dem til loginsiden.
- Deres @doc(security.api-keys, "API-nøgler") afvises. Det gælder også enheder, der synkroniserer kontakter over CardDAV, da de bruger en API-nøgle.
- Deres @doc(security.assistants, "forbundne assistenter") og @doc(security.mobile-app, "mobilappen") afvises.

Deres bokse, kontakter, API-nøgler og forbindelser bliver alle, hvor de er. Ingen af dem tilbagekaldes.

For at fortryde det skal du åbne kontoen og vælge **Aktiver kontoen igen** og derefter **Aktiver personen igen**. De kan logge ind igen, og deres nøgler og forbindelser virker som før.

## Slå et flag til for én konto

Afsnittet **Funktionsflag** på kontoens side opregner hvert flag med **Slå til** eller **Slå fra**. Et flag, der slås til her, gælder kun for denne konto, indtil nogen slår det til for hver konto. @doc(admin.flags) forklarer, hvad flag er til.

## Slet en konto

At slette fjerner kontoen og alt i den: hver boks, hver kontakt, hver fil, den har gemt, hver API-nøgle og hver session. På en instans, der fakturerer folk, stoppes et løbende abonnement først, og de dage, der allerede er betalt for, refunderes ikke.

Du kan slette enhver konto undtagen din egen. For at slette din skal du se @doc(account.delete).

:::warning
At slette en konto kan ikke fortrydes. Intet kan genskabes bagefter, hverken af dig eller af personen. Hvis du kun har brug for at lukke nogen ude, skal du deaktivere kontoen i stedet.
:::

::::steps
:::step title="Åbn bekræftelsen"
Vælg **Slet konto** nederst på kontoens side under **Slet denne konto**.
:::

:::step title="Skriv adressen"
Skriv kontoens adresse i **E-mailadresse** præcis, som dialogen viser den, for eksempel `rachel.green@fortunata.example`. Store bogstaver har ingen betydning. Når ingen er på kontoen, beder dialogen om **Kontonummer** i stedet.
:::

:::step title="Bekræft"
Vælg **Slet kontoen**. Du føres tilbage til listen med beskeden »Kontoen er slettet.«
:::
::::

Administratorloggen beholder kontoens nummer og intet andet om, hvis den var. Hvis noget går galt, for eksempel at Stripe ikke kan nås for at stoppe abonnementet, slettes intet, og dialogen siger, at du skal prøve igen.

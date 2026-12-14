---
id: admin.accounts
title: Administrer kontoer
description: Finn en konto fra administratorområdet, endre lagringsgrensen eller livstidstilgangen, hindre eieren i å logge inn, slå et flagg av eller på for den, eller slett den for godt.
slug: administrer-kontoer
section: kjor-din-egen-instans
last_updated: 2026-12-05
---

# Administrer kontoer

Fra administratorområdet kan du finne en hvilken som helst konto på instansen din og handle på den. Denne siden går gjennom hver ting du kan gjøre, og hva den endrer for personen kontoen tilhører.

*For administratorer av en instans.*

Du ser hva en konto er, aldri hva som ligger inne i hvelvene dens. @doc(admin.overview) forklarer den grensen. Alt du gjør her, skrives i administratorloggen, under ditt navn.

## Finn en konto

Velg **Kontoer** i administratorområdet. Listen viser hver konto, de nyeste først, 20 per side som standard. Hver rad gir navnet og adressen til personen, dagen de ble med, og «deaktivert» eller «slettet» når det gjelder.

Skriv en del av en adresse eller et navn i **Adresse eller navn**, og velg deretter **Slå opp**. Du kan begrense listen videre:

- **Tilstand**: kontoer som kan logge inn, deaktiverte, de der personen ble slettet, eller de uten noen på seg.
- **Ble med**: de siste 7 dagene, 30 dagene eller 12 månedene.
- **Funksjonsflagg**: kontoer et gitt flagg er slått på for.
- **Tilgang**: hvordan kontoen har det fulle produktet. Dette filteret er borte på en selvhostet instans, som ikke fakturerer noen.

**Tøm** henter hele listen tilbake. Velg et navn for å åpne kontoen.

## Les siden til kontoen

**Kontoen** viser når den ble opprettet, hvor mange hvelv og kontakter den har, og hvor den kjører. **Personen** viser navnet deres, adressen deres og om den er bekreftet, hvordan de logger inn, om tofaktorautentisering er på, og når de sist logget inn.

På en instans som fakturerer folk, legger panelet **Betaling** til hva kontoen betaler for. En selvhostet instans viser det ikke.

:::note
En instans regnes som selvhostet bare når `MONICA_SELF_HOSTED` er på, og standarden er av. Helt til du slår den på, måler instansen din lagring og viser faktureringsskjermbildene. Se @doc(hosting.configuration).
:::

Når kontoen er din egen, sier et varsel det. Du kan endre din egen lagringsgrense og livstidstilgang, men du kan ikke deaktivere eller slette deg selv herfra.

## Endre lagringsgrensen

Under **Grenser og tilgang** viser raden **Lagring** hvor mye kontoen har, og grensen hvis den har en.

::::steps
:::step title="Åpne skjemaet"
Velg **Endre grensen**.
:::

:::step title="Skriv grensen"
Skriv den nye grensen i **Grense i byte**. La feltet stå tomt for ingen grense i det hele tatt.
:::

:::step title="Lagre"
Velg **Lagre grensen**.
:::
::::

En grense under det kontoen allerede har, sletter ingenting. Den avviser neste opplasting helt til kontoen er under grensen igjen. @doc(reference.limits) lister grensene en konto starter med.

På en selvhostet instans måles ingen konto. Raden sier «ingen grense», og selv om knappen er der, brukes ikke et tall du lagrer.

## Gi eller trekk tilbake livstidstilgang

Livstidstilgang gir en konto det fulle produktet, uten betaling og uten faktura, som om engangskjøpet var gjort.

I raden **Livstidstilgang** velger du **Gi livstidstilgang**, deretter **Gi den**. Det trer i kraft med en gang.

For å ta den tilbake velger du **Trekk tilbake livstidstilgangen**, deretter **Trekk den tilbake**. Kontoen går tilbake til gratisplanen. Hvis tilgangen var kjøpt, blir bestillingen stående i oversikten, merket som refundert. Ingenting slettes.

På en selvhostet instans gjelder ikke grensene i gratisplanen for noen, så knappene er der, men å gi tilgang endrer ingenting for personen.

## Deaktiver en konto

Å deaktivere hindrer en person i å bruke Monica uten å slette noe. Bruk det når du må stenge noen ute og kanskje vil slippe dem inn igjen.

:::warning
Å deaktivere stenger personen ute med en gang, på hver enhet og gjennom hver nøkkel. Ingenting slettes, og du kan angre når som helst.
:::

Under **Deaktiver denne kontoen** velger du **Deaktiver kontoen**, deretter **Deaktiver personen**. Fra det øyeblikket:

- De kan ikke logge inn, verken med passord, en lenke sendt på e-post, en passnøkkel eller en leverandør som Google.
- En økt de har åpen, stopper ved neste klikk og sender dem til innloggingssiden.
- @doc(security.api-keys, "API-nøklene") deres avvises. Det gjelder også enheter som synkroniserer kontakter over CardDAV, siden de bruker en API-nøkkel.
- @doc(security.assistants, "Tilkoblede assistenter") og @doc(security.mobile-app, "mobilappen") avvises.

Hvelvene, kontaktene, API-nøklene og tilkoblingene deres blir alle liggende der de er. Ingen av dem trekkes tilbake.

For å angre åpner du kontoen og velger **Aktiver kontoen igjen**, deretter **Aktiver personen igjen**. De kan logge inn igjen, og nøklene og tilkoblingene deres virker som før.

## Slå et flagg av eller på for én konto

Delen **Funksjonsflagg** på siden til kontoen lister hvert flagg med **Slå på** eller **Slå av**. Et flagg som slås om her, gjelder bare denne kontoen, helt til noen slår det om for alle kontoer. @doc(admin.flags) forklarer hva flagg er til for.

## Slett en konto

Å slette fjerner kontoen og alt i den: hvert hvelv, hver kontakt, hver fil den lagret, hver API-nøkkel og hver økt. På en instans som fakturerer folk, stoppes et løpende abonnement først, og dagene som allerede er betalt for, refunderes ikke.

Du kan slette en hvilken som helst konto unntatt din egen. For å slette din egen, se @doc(account.delete).

:::warning
Å slette en konto kan ikke angres. Ingenting kan gjenopprettes etterpå, verken av deg eller av personen. Hvis du bare trenger å stenge noen ute, deaktiverer du kontoen i stedet.
:::

::::steps
:::step title="Åpne bekreftelsen"
Nederst på siden til kontoen, under **Slett denne kontoen**, velger du **Slett konto**.
:::

:::step title="Skriv adressen"
I **E-postadresse** skriver du adressen til kontoen nøyaktig slik dialogen viser den, for eksempel `rachel.green@fortunata.example`. Store bokstaver spiller ingen rolle. Når ingen er på kontoen, ber dialogen om **Kontonummer** i stedet.
:::

:::step title="Bekreft"
Velg **Slett kontoen**. Du føres tilbake til listen, med meldingen «Kontoen er slettet.»
:::
::::

Administratorloggen beholder kontonummeret og ingenting annet om hvem den tilhørte. Hvis noe går galt, for eksempel at Stripe ikke kan nås for å stoppe abonnementet, slettes ingenting, og dialogen ber deg prøve på nytt.

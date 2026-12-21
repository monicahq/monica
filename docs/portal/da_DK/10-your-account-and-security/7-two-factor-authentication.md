---
id: security.two-factor
title: Slå tofaktorgodkendelse til
description: Føj en sekscifret kode fra en godkendelsesapp til dit login, så en stjålet adgangskode alene ikke kan åbne din konto.
slug: tofaktorgodkendelse
section: din-konto-og-sikkerhed
last_updated: 2026-12-20
---

# Slå tofaktorgodkendelse til

En adgangskode kan gættes, genbruges eller stjæles. Når tofaktorgodkendelse er slået til, beder Monica også om en sekscifret kode fra en app på din telefon, en kode der skifter hvert tredivte sekund og ikke kan tages på afstand. Den, der får fat i din adgangskode, kan stadig ikke logge ind uden din telefon.

Du skal bruge en godkendelsesapp på din telefon, og enhver app dur. En sikkerhedsnøgle gør det samme uden en kode, som forklaret nedenfor.

## Slå den til

::::steps
:::step title="Åbn dine sikkerhedsindstillinger"
Åbn dine indstillinger, og vælg **Sikkerhed og adgang**. Under **Login**, åbn **Tofaktorgodkendelse**, og vælg **Slå den til** ud for **Godkendelsesapp**. Monica beder dig først bekræfte, at det er dig.

::screenshot{label="Afsnittet Tofaktorgodkendelse i sikkerhedsindstillingerne, med en række Godkendelsesapp og knappen Slå den til" src="1-settings.security.index.webp"}
:::

:::step title="Par din app"
Tilføj en konto i din godkendelsesapp, og ret kameraet mod den firkant, Monica viser. Uden kamera kan du skrive den nøgle, der står under **Intet kamera? Skriv dette ind i appen i stedet.**
:::

:::step title="Bevis, at det virkede"
Skriv de seks cifre, din app viser, i **Sekscifret kode**, og vælg derefter **Slå den til**.
:::

:::step title="Gem dine gendannelseskoder"
Monica viser otte gendannelseskoder. Gem dem nu: de vises kun én gang. @doc(security.recovery-codes) forklarer dem.
:::
::::

Der ændres ikke noget på din konto, før koden er accepteret, så du kan ikke låse dig selv ude, mens du sætter den op. Hvis Monica siger **Den kode passer ikke.**, så kontrollér, at appen viser den aktuelle kode, og prøv igen.

## Log ind, når den er slået til

Efter din adgangskode, et login-link eller en ekstern tjeneste viser Monica **Et skridt mere**. Skriv den kode, din app viser, i **Sekscifret kode**, og vælg **Bekræft**.

Monica beder ikke om en kode efter en adgangsnøgle, fordi en adgangsnøgle allerede beviser både, at du har enheden, og at du kan låse den op.

Hvis du har mistet din telefon, så skriv i stedet en af dine gendannelseskoder i det samme felt. Hver kode virker én gang.

## Brug en sikkerhedsnøgle i stedet for en kode

En sikkerhedsnøgle er noget, du rører ved, i stedet for en kode, du skriver: en lille USB- eller NFC-nøgle eller fingeraftrykslæseren eller skærmlåsen på din computer eller telefon. Den er et ekstra trin efter din adgangskode, præcis som appen, og du kan bruge den ene, den anden eller begge.

Under **Sikkerhed og adgang**, åbn **Tofaktorgodkendelse**, og vælg **Tilføj en sikkerhedsnøgle** ud for **Sikkerhedsnøgler**, og følg derefter, hvad din browser beder om. Den første nøgle, du tilføjer, slår tofaktorgodkendelse til og giver dig gendannelseskoder, på samme måde som appen.

Når du logger ind, tilbyder **Et skridt mere** **Brug en sikkerhedsnøgle eller adgangsnøgle**. Rør ved din nøgle, eller lås din enhed op, når din browser beder om det.

Hvis du fjerner din sidste nøgle, og ingen app er parret, bliver tofaktorgodkendelse slået fra, og dine gendannelseskoder holder op med at virke.

En sikkerhedsnøgle tilføjer kun et trin efter din adgangskode. En adgangsnøgle erstatter adgangskoden og logger dig ind helt af sig selv: @doc(security.passkeys) forklarer den.

## Slå den fra

Under **Sikkerhed og adgang**, åbn **Tofaktorgodkendelse**, vælg **Slå den fra**, og bekræft derefter.

:::warning
Når du slår den fra, glemmer Monica parringen med din app og dine gendannelseskoder. Din adgangskode alene logger dig ind igen, medmindre du har tilføjet en sikkerhedsnøgle: den bliver ved med at spørge efter den nøgle, og dine gendannelseskoder virker stadig. For at slå den til igen skal du parre din app forfra.
:::

Monica sender ingen e-mail, når du slår tofaktorgodkendelse til eller fra.
